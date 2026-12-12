<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class NewsletterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        // Honeypot: a real visitor never fills a hidden "website" field.
        if (filled($request->input('website'))) {
            return back()->with('newsletter_status', 'Thank you. Check your inbox for our next update.');
        }

        $key = 'newsletter:'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['newsletter_email' => 'Too many attempts. Please try again in a few minutes.']);
        }

        RateLimiter::hit($key, 600);

        $validated = $request->validate([
            'newsletter_email' => ['required', 'email', 'max:190'],
            'newsletter_name' => ['nullable', 'string', 'max:120'],
        ]);

        NewsletterSubscriber::firstOrCreate(
            ['email' => strtolower($validated['newsletter_email'])],
            [
                'name' => $validated['newsletter_name'] ?? null,
                'source' => 'footer',
                'consented_at' => now(),
                'ip_address' => $request->ip(),
            ]
        );

        return back()->with('newsletter_status', 'You are on the list. We send one short update a month.');
    }
}
