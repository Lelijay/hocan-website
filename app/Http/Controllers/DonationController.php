<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Services\PayPalService;
use App\Services\PaystackService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DonationController extends Controller
{
    /**
     * Shown in the fund dropdown until an administrator edits the
     * "Donate: fund list" block under Page text.
     *
     * @var array<int, string>
     */
    private const DEFAULT_FUNDS = [
        'Where it is needed most',
        'Emergency shelter',
        'Education support',
        'SGBV Rescue Centre',
        'Community outreach',
    ];

    /**
     * The donation page. A gateway only appears once its credentials are set,
     * so a half-configured deployment never shows a button that cannot work.
     */
    public function create(PayPalService $paypal, PaystackService $paystack): View
    {
        return view('pages.donate', [
            'paystackEnabled' => $paystack->isEnabled(),
            'paypalEnabled' => $paypal->isEnabled(),
            'paypalClientId' => $paypal->clientId(),
            'paypalCurrency' => $paypal->currency(),
            'paypalSymbol' => config('services.paypal.symbol', '$'),
            'funds' => content_list('donate.funds.options', self::DEFAULT_FUNDS),
            // The M-Pesa tab shows the STK form only when Daraja is wired up;
            // until then it gives the Paybill instructions instead.
            'mpesaStkEnabled' => filled(config('services.mpesa.consumer_key'))
                && filled(config('services.mpesa.shortcode')),
            'mpesaPaybill' => content('donate.mpesa.paybill', '4009793'),
            'mpesaAccount' => content('donate.mpesa.account', 'HOCAN'),
        ]);
    }

    /**
     * Record a donation pledge from the public form.
     *
     * The donate page normally posts to the Paystack or M-Pesa endpoints via
     * JavaScript. This handler is the no-JavaScript fallback: it stores the
     * pledge so the organisation can follow up, and never marks anything paid.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:32'],
            'amount' => ['required', 'numeric', 'min:10', 'max:1000000'],
            'frequency' => ['nullable', 'in:one_time,monthly'],
            'purpose' => ['required', 'string', 'max:120'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $phone = $validated['phone'] ?? null;

        $donation = Donation::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $phone,
            'amount' => $validated['amount'],
            'currency' => 'KES',
            'frequency' => $validated['frequency'] ?? Donation::FREQUENCY_ONE_TIME,
            'is_recurring' => ($validated['frequency'] ?? '') === Donation::FREQUENCY_MONTHLY,
            'purpose' => $validated['purpose'],
            'note' => $validated['note'] ?? null,
            'payment_method' => filled($phone) ? Donation::METHOD_MPESA : Donation::METHOD_PAYSTACK,
            'status' => Donation::STATUS_PENDING,
        ]);

        Log::info('Donation pledge recorded', [
            'reference' => $donation->reference,
            'method' => $donation->payment_method,
        ]);

        return back()->with(
            'status',
            'Thank you for supporting HOCAN. Your pledge reference is '.$donation->reference
            .'. Our team will contact you with payment instructions.'
        );
    }
}
