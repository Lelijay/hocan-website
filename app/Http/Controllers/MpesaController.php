<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Services\MpesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MpesaController extends Controller
{
    public function __construct(protected MpesaService $mpesa) {}

    public function stkPush(Request $request)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:120',
            'email' => 'nullable|email|max:150',
            'phone' => 'required|string',
            'amount' => 'required|numeric|min:10|max:150000',
            'purpose' => 'nullable|string|max:100',
            'note' => 'nullable|string|max:500',
        ]);

        $phone = MpesaService::normalizePhone($validated['phone']);

        if (! preg_match('/^254(7|1)\d{8}$/', $phone)) {
            return response()->json(['message' => 'Enter a valid Safaricom number, e.g. 07XXXXXXXX.'], 422);
        }

        $donation = Donation::create([
    'reference' => Str::uuid(),
    'payment_method' => 'mpesa',

    'name' => $validated['name'] ?? null,
    'email' => $validated['email'] ?? null,
    'phone' => $phone,
    'amount' => $validated['amount'],
    'purpose' => $validated['purpose'] ?? null,
    'note' => $validated['note'] ?? null,

    'status' => 'pending',
]);

try {
    $result = $this->mpesa->stkPush(
        $phone,
        (int) $validated['amount'],
        'HOCAN-' . $donation->id,
        'Donation to HOCAN'
    );
        } catch (\Throwable $e) {
            $donation->update(['status' => 'failed', 'result_desc' => $e->getMessage()]);
            return response()->json(['message' => 'We could not start the payment. Please try again.'], 500);
        }

        $donation->update([
            'merchant_request_id' => $result['MerchantRequestID'] ?? null,
            'checkout_request_id' => $result['CheckoutRequestID'] ?? null,
        ]);

        return response()->json([
            'message' => 'Check your phone to complete the payment.',
            'donation_id' => $donation->id,
        ]);
    }

    // Safaricom hits this. It's a public endpoint — never trust it blindly.
    public function callback(Request $request)
    {
        Log::info('Mpesa callback received', $request->all());

        $body = $request->input('Body.stkCallback');

        if (! $body || ! isset($body['CheckoutRequestID'])) {
            return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Invalid payload']);
        }

        $donation = Donation::where('checkout_request_id', $body['CheckoutRequestID'])->first();

        if (! $donation) {
            Log::warning('Mpesa callback for unknown donation', $body);
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
        }

        // Avoid double-processing if Safaricom retries the callback
        if ($donation->status !== 'pending') {
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Already processed']);
        }

        if ($body['ResultCode'] == 0) {
            $items = collect($body['CallbackMetadata']['Item'] ?? []);
            $receipt = $items->firstWhere('Name', 'MpesaReceiptNumber')['Value'] ?? null;

            $donation->update([
    'status'=>'completed',
    'provider_reference'=>$receipt,
    'result_desc'=>$body['ResultDesc'],
    'paid_at'=>now(),
]);
        } else {
            $donation->update([
                'status' => 'failed',
                'result_desc' => $body['ResultDesc'],
            ]);
        }

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }

    // Frontend polls this to check if the donor has completed payment yet
    // MpesaController.php
public function status(Donation $donation)
{
    return response()->json([
        'status' => $donation->status,
        'mpesa_receipt' => $donation->mpesa_receipt,
    ]);
}
    
}