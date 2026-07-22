<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Services\PaystackService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaystackController extends Controller
{
    public function __construct(protected PaystackService $paystack) {}

    public function initialize(Request $request)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:120',
            'email' => 'required|email|max:150', // Paystack requires an email
            'amount' => 'required|numeric|min:10|max:150000',
            'purpose' => 'nullable|string|max:100',
            'note' => 'nullable|string|max:500',
        ]);

        $reference = 'HOCAN-' . Str::uuid();

        $donation = Donation::create([
            'name' => $validated['name'] ?? null,
            'email' => $validated['email'],
            // 'phone' => '', // not required for Paystack
            'phone'=>null,
            'amount' => $validated['amount'],
            'purpose' => $validated['purpose'] ?? null,
            'note' => $validated['note'] ?? null,
            'status' => 'pending',
            'payment_method' => 'paystack',
            'gateway_reference' => $reference,
        ]);

        $result = $this->paystack->initializeTransaction(
            $validated['email'],
            (int) ($validated['amount'] * 100),
            $reference,
            ['donation_id' => $donation->id, 'purpose' => $validated['purpose'] ?? null]
        );

        return response()->json([
            'authorization_url' => $result['authorization_url'],
            'donation_id' => $donation->id,
        ]);
    }

    // Paystack redirects the donor here after payment
    public function callback(Request $request)
    {
        $reference = $request->query('reference');

        $donation = Donation::where('gateway_reference', $reference)->first();

        if (! $donation) {
            abort(404);
        }

        if ($donation->status === 'pending') {
            $result = $this->paystack->verifyTransaction($reference);

            if ($result['status'] === 'success') {
                $donation->update([
                    'status' => 'completed',
                    // 
                    'provider_reference'=>$result['reference'],

'paid_at'=>now(),
                    'result_desc' => $result['gateway_response'] ?? 'Success',
                ]);
            } else {
                $donation->update([
                    'status' => 'failed',
                    'result_desc' => $result['gateway_response'] ?? 'Payment failed',
                ]);
            }
        }

        return redirect()->route('donations.donation-form')
            ->with('paystack_donation_id', $donation->id);
    }

    // Webhook — Paystack also POSTs here server-to-server, more reliable than the redirect alone
    public function webhook(Request $request)
    {
        $signature = $request->header('x-paystack-signature');
        $payload = $request->getContent();
        $expected = hash_hmac('sha512', $payload, config('services.paystack.secret_key'));

        if ($signature !== $expected) {
Log::warning('Paystack webhook signature mismatch');            abort(401);
        }

        $event = $request->input('event');
        $data = $request->input('data');

        if ($event === 'charge.success') {
            $donation = Donation::where('gateway_reference', $data['reference'])->first();

            if ($donation && $donation->status === 'pending') {
                $donation->update([
                    'status' => 'completed',
                    'mpesa_receipt' => $data['reference'],
                    'result_desc' => $data['gateway_response'] ?? 'Success',
                ]);
            }
        }

        return response()->json(['status' => 'ok']);
    }
}