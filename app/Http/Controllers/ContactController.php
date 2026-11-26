<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function submit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $recipient = (string) config('hocan.contact.email');

        try {
            Mail::to($recipient)->send(new ContactFormMail($validated));
        } catch (\Throwable $e) {
            Log::error('Contact form mail failed', ['error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->with('status', 'We could not send your message right now. Please email '.$recipient.' directly.');
        }

        return back()->with(
            'status',
            'Thank you for reaching out. We have received your message and will respond shortly.'
        );
    }
}
