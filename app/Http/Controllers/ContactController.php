<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormMail;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        // 1. Validate form fields
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // 2. Send email to info@hocan.org
        Mail::to('info@hocan.org')->send(new ContactFormMail($validated));

        // 3. Redirect back with success message
        return back()->with('status', 'Thank you! Your message has been sent successfully.');
    }
}