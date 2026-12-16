<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Services\MpesaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MpesaController extends Controller
{
    public function __construct(protected MpesaService $mpesa) {}

    /**
     * Send an STK push so the donor can approve the payment on their phone.
     */
    public function stkPush(Request $request): JsonResponse
    {
        if (! $this->mpesa->isStkEnabled()) {
            return response()->json([
                'message' => 'The M-Pesa prompt is not available right now. Please pay using the Paybill details on the page.',
            ], 503);
        }

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:20'],
            'amount' => ['required', 'numeric', 'min:10', 'max:150000'],
            'frequency' => ['nullable', 'in:one_time,monthly'],
            'purpose' => ['nullable', 'string', 'max:100'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $phone = MpesaService::normalizePhone($validated['phone']);

        if (! preg_match('/^254(7|1)\d{8}$/', $phone)) {
            return response()->json(['message' => 'Enter a valid Safaricom number, e.g. 07XXXXXXXX.'], 422);
        }

        $donation = Donation::create([
            'name' => $validated['name'] ?? null,
            'email' => $validated['email'] ?? null,
            'phone' => $phone,
            'amount' => $validated['amount'],
            'currency' => 'KES',
            'frequency' => $validated['frequency'] ?? Donation::FREQUENCY_ONE_TIME,
            'is_recurring' => ($validated['frequency'] ?? '') === Donation::FREQUENCY_MONTHLY,
            'purpose' => $validated['purpose'] ?? null,
            'note' => $validated['note'] ?? null,
            'payment_method' => Donation::METHOD_MPESA,
            'status' => Donation::STATUS_PENDING,
        ]);

        try {
            $result = $this->mpesa->stkPush(
                $phone,
                (int) round((float) $donation->amount),
                $donation->reference,
                'Donation to HOCAN'
            );
        } catch (\Throwable $e) {
            $donation->markFailed($e->getMessage());

            return response()->json(['message' => 'We could not start the payment. Please try again.'], 502);
        }

        $donation->update([
            'merchant_request_id' => $result['MerchantRequestID'] ?? null,
            'checkout_request_id' => $result['CheckoutRequestID'] ?? null,
            'status' => Donation::STATUS_PROCESSING,
        ]);

        return response()->json([
            'message' => 'Check your phone to complete the payment.',
            'donation_id' => $donation->id,
        ]);
    }

    /**
     * Safaricom posts the result here. The endpoint is public, so it must
     * prove it really came from Safaricom before anything is marked paid.
     */
    public function callback(Request $request): JsonResponse
    {
        if (! $this->isTrustedCaller($request)) {
            Log::warning('Mpesa callback rejected: untrusted origin', [
                'ip' => $request->ip(),
            ]);

            return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Rejected'], 403);
        }

        $body = $request->input('Body.stkCallback');

        if (! is_array($body) || empty($body['CheckoutRequestID'])) {
            return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Invalid payload']);
        }

        $donation = Donation::where('checkout_request_id', $body['CheckoutRequestID'])->first();

        if (! $donation) {
            Log::warning('Mpesa callback for unknown donation', ['checkout_request_id' => $body['CheckoutRequestID']]);

            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
        }

        // Safaricom retries the callback; the first final result wins.
        if ($donation->status === Donation::STATUS_COMPLETED || $donation->status === Donation::STATUS_FAILED) {
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Already processed']);
        }

        if ((int) ($body['ResultCode'] ?? -1) === 0) {
            $items = collect($body['CallbackMetadata']['Item'] ?? []);
            $receipt = $items->firstWhere('Name', 'MpesaReceiptNumber')['Value'] ?? null;

            $donation->markCompleted($receipt, $body['ResultDesc'] ?? null);
        } else {
            $donation->markFailed($body['ResultDesc'] ?? 'Payment failed');
        }

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }

    /**
     * The donate page polls this while the donor completes the prompt.
     * Only the payment status is exposed, never donor details.
     */
    public function status(Donation $donation): JsonResponse
    {
        return response()->json([
            'status' => $donation->status,
            'mpesa_receipt' => $donation->isCompleted() ? $donation->provider_reference : null,
        ]);
    }

    /**
     * Accept a callback only from a configured shared secret and/or a list of
     * allowed Safaricom addresses. Configure in services.mpesa.callback_secret
     * and services.mpesa.callback_ips. With neither configured the callback is
     * refused, because an unverified callback could mark a donation paid.
     */
    protected function isTrustedCaller(Request $request): bool
    {
        $secret = (string) config('services.mpesa.callback_secret');
        $allowedIps = array_filter((array) config('services.mpesa.callback_ips', []));

        if ($secret !== '') {
            $provided = (string) $request->query('token', '');

            if (! hash_equals($secret, $provided)) {
                return false;
            }
        }

        if ($allowedIps !== []) {
            $ip = (string) $request->ip();

            if (! in_array($ip, $allowedIps, true)) {
                return false;
            }
        }

        return $secret !== '' || $allowedIps !== [];
    }
}
