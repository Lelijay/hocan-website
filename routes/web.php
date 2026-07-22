<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MpesaController;
use App\Http\Controllers\PaystackController;

Route::post('/paystack/initialize', [PaystackController::class, 'initialize'])
    ->middleware('throttle:6,1')
    ->name('paystack.initialize');

Route::get('/paystack/callback', [PaystackController::class, 'callback'])
    ->name('paystack.callback');

Route::post('/paystack/webhook', [PaystackController::class, 'webhook'])
    ->name('paystack.webhook');

Route::get('/', function () {
    return view('welcome');
});

Route::view('/about', 'pages.about');

Route::get('/projects', function () {
    return view('pages.projects', [
        'projects' => config('hocan.projects'),
    ]);
});

Route::get('/projects/{slug}', function (string $slug) {
    $project = collect(config('hocan.projects'))->firstWhere('slug', $slug);

    abort_unless($project, 404);

    return view('pages.project-show', [
        'project' => $project,
        'projects' => config('hocan.projects'),
    ]);
});

Route::view('/news', 'pages.news');
Route::view('/contact', 'pages.contact');
Route::view('/donations/donation-form', 'pages.donate');

Route::post('/contact', function () {
    request()->validate([
        'name' => ['required', 'string', 'max:120'],
        'email' => ['required', 'email', 'max:160'],
        'subject' => ['required', 'string', 'max:180'],
        'message' => ['required', 'string', 'max:2000'],
    ]);

    return back()->with('status', 'Thank you. Your message has been received by HOCAN.');
});

Route::post('/donations/donation-form', function () {
    request()->validate([
        'name' => ['required', 'string', 'max:120'],
        'email' => ['required', 'email', 'max:160'],
        'amount' => ['required', 'string', 'max:80'],
        'purpose' => ['required', 'string', 'max:120'],
        'note' => ['nullable', 'string', 'max:1000'],
    ]);

    return back()->with('status', 'Thank you for supporting HOCAN. We will follow up with donation instructions.');
});
// routes/web.php
Route::post('/mpesa/stkpush', [MpesaController::class, 'stkPush'])
    ->middleware('throttle:6,1') // rate limit: 6 attempts per minute per IP
    ->name('mpesa.stkpush');

Route::get('/mpesa/status/{donation}', [MpesaController::class, 'status'])
    ->name('mpesa.status');

// Callback must be exempt from CSRF (Safaricom can't send a CSRF token)
Route::post('/mpesa/callback', [MpesaController::class, 'callback'])
    ->name('mpesa.callback');
