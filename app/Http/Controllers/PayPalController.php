<?php

namespace App\Http\Controllers;

use App\Exceptions\PayPalUnavailable;
use App\Models\Donation;
use App\Services\PayPalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PayPalController extends Controller
{
    /**
     * PayPal is written as a bare string, not Donation::METHOD_PAYPAL, because
     * the production checkout of this app predates that constant and receives
     * this controller on its own. The same goes for frequency: PayPal only
     * sells one-time gifts here, so no frequency column is written at all.
     */
    private const METHOD = 'paypal';

    public function __construct(protected PayPalService $paypal) {}

    /**
     * Open a PayPal order for a donor.
     *
     * The browser calls this before showing the PayPal popup, so the donation
     * is recorded as pending with PayPal's order id attached. Nothing is paid
     * until capture() or the webhook confirms it.
     */
    public function initialize(Request $request): JsonResponse
    {
        if (! $this->paypal->isConfigured()) {
            return response()->json([
                'message' => 'PayPal is not available at the moment. Please use M-Pesa or card.',
            ], 503);
        }

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:160'],
            'amount' => ['required', 'numeric', 'min:1', 'max:10000'],
            'frequency' => ['nullable', 'string', 'max:20'],
            'purpose' => ['nullable', 'string', 'max:120'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        if (($validated['frequency'] ?? '') === 'monthly') {
            return response()->json([
                'message' => 'Monthly giving is not available through PayPal yet. Please choose card or M-Pesa for a monthly pledge.',
            ], 422);
        }

        $donation = Donation::create([
            'name' => $validated['name'] ?? null,
            'email' => $validated['email'] ?? null,
            'phone' => null,
            'amount' => $validated['amount'],
            'currency' => $this->paypal->currency(),
            'purpose' => $validated['purpose'] ?? null,
            'note' => $validated['note'] ?? null,
            'payment_method' => self::METHOD,
            'status' => Donation::STATUS_PENDING,
            'gateway_reference' => Donation::newReference(),
        ]);

        try {
            $order = $this->paypal->createOrder(
                $donation->gateway_reference,
                number_format((float) $donation->amount, 2, '.', ''),
                'Donation to HOCAN - '.($donation->purpose ?: 'where it is needed most')
            );
        } catch (PayPalUnavailable $e) {
            // The merchant account cannot receive payments: not the donor's fault.
            $donation->markFailed($e->getMessage());

            return response()->json(['message' => $e->donorMessage], 503);
        } catch (\Throwable $e) {
            $donation->markFailed($e->getMessage());

            return response()->json([
                'message' => 'We could not start the PayPal payment. Please try again.',
            ], 502);
        }

        if (blank($order['id'] ?? null)) {
            $donation->markFailed('PayPal returned no order id');

            return response()->json([
                'message' => 'We could not start the PayPal payment. Please try again.',
            ], 502);
        }

        $donation->update(['provider_reference' => (string) $order['id']]);

        Log::info('PayPal order created', [
            'reference' => $donation->gateway_reference,
            'order' => $order['id'],
        ]);

        return response()->json([
            'id' => (string) $order['id'],
            'reference' => $donation->gateway_reference,
            'donation_id' => $donation->id,
            'currency' => $donation->currency,
            'amount' => number_format((float) $donation->amount, 2, '.', ''),
        ]);
    }

    /**
     * Capture the order the donor just approved in the PayPal popup.
     */
    public function capture(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order_id' => ['required', 'string', 'max:64'],
            'reference' => ['required', 'string', 'max:64'],
        ]);

        $donation = Donation::where('gateway_reference', $validated['reference'])
            ->where('payment_method', self::METHOD)
            ->first();

        if (! $donation) {
            abort(404);
        }

        // Capture is not idempotent on PayPal's side; a second call on a paid
        // donation is answered from our own row instead of charging again.
        if ($donation->status === Donation::STATUS_COMPLETED) {
            return $this->paidResponse($donation, 'already paid');
        }

        try {
            $capture = $this->paypal->captureOrder($validated['order_id']);
        } catch (PayPalUnavailable $e) {
            Log::warning('PayPal capture refused: account restricted', [
                'reference' => $donation->gateway_reference,
            ]);

            return response()->json(['message' => $e->donorMessage], 503);
        } catch (\Throwable $e) {
            Log::warning('PayPal capture failed', [
                'reference' => $donation->gateway_reference,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'We could not confirm that payment yet. Our team will follow up.',
            ], 502);
        }

        $unit = $capture['purchase_units'][0] ?? [];
        $payment = $unit['payments']['captures'][0] ?? [];
        $paid = (string) ($payment['amount']['value'] ?? '0.00');
        $paidCurrency = (string) ($payment['amount']['currency_code'] ?? '');

        $settled = ($capture['status'] ?? '') === 'COMPLETED'
            && ($payment['status'] ?? '') === 'COMPLETED'
            && $paidCurrency === $donation->currency
            && bccomp($paid, number_format((float) $donation->amount, 2, '.', ''), 2) >= 0;

        if (! $settled) {
            $donation->markFailed('PayPal reported '.($capture['status'] ?? 'no status').' '.$paid.' '.$paidCurrency);

            return response()->json([
                'message' => 'PayPal did not confirm that payment. Please try again or contact us.',
            ], 422);
        }

        $donation->markCompleted((string) ($payment['id'] ?? $validated['order_id']), 'PayPal capture');

        $payer = $capture['payer'] ?? [];

        $donation->update(array_filter([
            'name' => $donation->name ?: ($payer['name']['given_name'] ?? null),
            'email' => $donation->email ?: ($payer['email_address'] ?? null),
        ]));

        Log::info('PayPal donation completed', [
            'reference' => $donation->gateway_reference,
            'capture' => $payment['id'] ?? null,
            'amount' => $paid.' '.$paidCurrency,
        ]);

        return $this->paidResponse($donation, (string) ($payment['id'] ?? ''));
    }

    /**
     * Server-to-server confirmation from PayPal.
     *
     * This exists so a donor who closes the tab after approving still gets a
     * completed donation: PayPal calls us even when the browser never returns.
     */
    public function webhook(Request $request): JsonResponse
    {
        $body = $request->getContent();

        $headers = [
            'paypal-auth-algo' => (string) $request->header('paypal-auth-algo', ''),
            'paypal-cert-url' => (string) $request->header('paypal-cert-url', ''),
            'paypal-transmission-id' => (string) $request->header('paypal-transmission-id', ''),
            'paypal-transmission-sig' => (string) $request->header('paypal-transmission-sig', ''),
            'paypal-transmission-time' => (string) $request->header('paypal-transmission-time', ''),
        ];

        if (! $this->paypal->isConfigured()) {
            Log::error('PayPal webhook received but PayPal is not configured');

            return response()->json(['status' => 'not configured'], 503);
        }

        if (! $this->paypal->verifyWebhookSignature($headers, $body)) {
            Log::warning('PayPal webhook signature rejected');

            return response()->json(['status' => 'invalid signature'], 401);
        }

        $event = (array) $request->json()->all();
        $type = (string) ($event['event_type'] ?? '');
        $resource = (array) ($event['resource'] ?? []);

        if ($type === 'PAYMENT.CAPTURE.COMPLETED') {
            $orderId = (string) ($resource['supplementary_data']['related_ids']['order_id'] ?? '');
            $reference = (string) ($resource['custom_id'] ?? '');
            $paid = (string) ($resource['amount']['value'] ?? '0.00');
            $paidCurrency = (string) ($resource['amount']['currency_code'] ?? '');

            $donation = Donation::where('payment_method', self::METHOD)
                ->when($reference !== '', fn ($q) => $q->where('gateway_reference', $reference),
                    fn ($q) => $q->where('provider_reference', $orderId))
                ->first();

            if ($donation && $donation->status !== Donation::STATUS_COMPLETED) {
                $matches = $paidCurrency === $donation->currency
                    && bccomp($paid, number_format((float) $donation->amount, 2, '.', ''), 2) >= 0;

                if ($matches) {
                    $donation->markCompleted((string) ($resource['id'] ?? $orderId), 'PayPal webhook');
                } else {
                    Log::warning('PayPal webhook amount mismatch', [
                        'reference' => $donation->gateway_reference,
                        'paid' => $paid.' '.$paidCurrency,
                        'expected' => $donation->amount.' '.$donation->currency,
                    ]);
                }
            }
        }

        return response()->json(['status' => 'ok']);
    }

    private function paidResponse(Donation $donation, string $receipt): JsonResponse
    {
        return response()->json([
            'status' => 'completed',
            'reference' => $donation->gateway_reference,
            'receipt' => $receipt,
            'amount' => number_format((float) $donation->amount, 2, '.', ''),
            'currency' => $donation->currency,
        ]);
    }
}
