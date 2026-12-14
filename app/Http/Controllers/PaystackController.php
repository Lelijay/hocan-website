<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Services\PaystackService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaystackController extends Controller
{
    public function __construct(protected PaystackService $paystack) {}

    /**
     * Start a Paystack transaction for a donor.
     */
    public function initialize(Request $request): JsonResponse
    {
        if (! $this->paystack->isEnabled()) {
            return response()->json([
                'message' => 'Card payments are not available at the moment. Please use M-Pesa.',
            ], 503);
        }

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'amount' => ['required', 'numeric', 'min:10', 'max:150000'],
            'frequency' => ['nullable', 'in:one_time,monthly'],
            'purpose' => ['nullable', 'string', 'max:100'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $donation = Donation::create([
            'name' => $validated['name'] ?? null,
            'email' => $validated['email'],
            'phone' => null,
            'amount' => $validated['amount'],
            'currency' => 'KES',
            'frequency' => $validated['frequency'] ?? Donation::FREQUENCY_ONE_TIME,
            'is_recurring' => ($validated['frequency'] ?? '') === Donation::FREQUENCY_MONTHLY,
            'purpose' => $validated['purpose'] ?? null,
            'note' => $validated['note'] ?? null,
            'payment_method' => Donation::METHOD_PAYSTACK,
            'status' => Donation::STATUS_PENDING,
            'gateway_reference' => Donation::newReference(),
        ]);

        try {
            $result = $this->paystack->initializeTransaction(
                $donation->email,
                (int) round($donation->amount * 100),
                $donation->gateway_reference,
                ['donation_id' => $donation->id, 'purpose' => $donation->purpose]
            );
        } catch (\Throwable $e) {
            $donation->markFailed($e->getMessage());

            return response()->json([
                'message' => 'We could not start the payment. Please try again later.',
            ], 502);
        }

        return response()->json([
            'authorization_url' => $result['authorization_url'] ?? null,
            'reference' => $donation->gateway_reference,
            'donation_id' => $donation->id,
        ]);
    }

    /**
     * Paystack redirects the donor back here after payment.
     */
    public function callback(Request $request)
    {
        $reference = (string) $request->query('reference');

        if ($reference === '') {
            return redirect()->route('donations.donation-form')
                ->with('status', 'That payment link is not valid.');
        }

        $donation = Donation::where('gateway_reference', $reference)->first();

        if (! $donation) {
            abort(404);
        }

        // Only chase the gateway while the donation is still open.
        if ($donation->status === Donation::STATUS_PENDING) {
            try {
                $result = $this->paystack->verifyTransaction($reference);
            } catch (\Throwable $e) {
                Log::warning('Paystack verification failed', ['reference' => $reference, 'error' => $e->getMessage()]);

                return redirect()->route('donations.donation-form')
                    ->with('status', 'We could not confirm that payment yet. Our team will follow up.');
            }

            $paidKobo = (int) ($result['amount'] ?? 0);
            $expectedKobo = (int) round($donation->amount * 100);

            if (($result['status'] ?? '') === 'success' && $paidKobo >= $expectedKobo) {
                $donation->markCompleted($result['reference'] ?? $reference, $result['gateway_response'] ?? 'Success');
            } else {
                $donation->markFailed($result['gateway_response'] ?? 'Payment was not successful');
            }
        }

        // The donate page reads this to show the thank-you state (or an error)
        // without a second round trip to the gateway.
        return redirect()->route('donations.donation-form')
            ->with('paystack_result', [
                'status' => $donation->status,
                'receipt' => $donation->isCompleted() ? $donation->provider_reference : null,
                'reference' => $donation->gateway_reference,
                'amount' => $donation->amount,
                'currency' => $donation->currency ?: 'KES',
            ]);
    }

    /**
     * Server-to-server confirmation from Paystack.
     */
    public function webhook(Request $request): JsonResponse
    {
        $secret = (string) config('services.paystack.secret_key');

        if ($secret === '') {
            Log::error('Paystack webhook received but no secret key is configured');

            return response()->json(['status' => 'not configured'], 503);
        }

        $payload = $request->getContent();
        $expected = hash_hmac('sha512', $payload, $secret);
        $signature = (string) $request->header('x-paystack-signature', '');

        if ($signature === '' || ! hash_equals($expected, $signature)) {
            Log::warning('Paystack webhook signature mismatch');

            return response()->json(['status' => 'invalid signature'], 401);
        }

        $event = (string) $request->input('event');
        $data = (array) $request->input('data', []);
        $reference = $data['reference'] ?? null;

        if ($reference) {
            $donation = Donation::where('gateway_reference', $reference)->first();

            if ($donation && $donation->status === Donation::STATUS_PENDING) {
                $paidKobo = (int) ($data['amount'] ?? 0);
                $expectedKobo = (int) round($donation->amount * 100);

                if ($event === 'charge.success' && $paidKobo >= $expectedKobo) {
                    $donation->markCompleted($data['reference'] ?? null, $data['gateway_response'] ?? 'Success');
                } elseif ($event === 'charge.failed') {
                    $donation->markFailed($data['gateway_response'] ?? 'Payment failed');
                }
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
