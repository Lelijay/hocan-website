<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\HealthReportController;
use App\Http\Controllers\MpesaController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PayPalController;
use App\Http\Controllers\PaystackController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SitemapController;
use App\Models\News;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', function () {
    $latestNews = News::where('published_at', '<=', now())
        ->orderBy('published_at', 'desc')
        ->take(3)
        ->get();

    return view('welcome', compact('latestNews'));
});
Route::get('/run-migrate', function () {
    \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    return 'Database migrated successfully!';
});

// About
Route::view('/about', 'pages.about');

// Projects (content managed in the admin panel)
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

// News Routes (Handled by NewsController)
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');

// Search engines: one sitemap of everything public
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// Contact Page Routes
Route::view('/contact', 'pages.contact')->name('contact.show');
Route::post('/contact', [ContactController::class, 'submit'])
    ->middleware('throttle:6,1')
    ->name('contact.submit');

Route::post('/newsletter', [NewsletterController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('newsletter.store');

// Donations
Route::get('/donations/donation-form', [DonationController::class, 'create'])->name('donations.donation-form');
Route::post('/donations/donation-form', [DonationController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('donations.store');

// Payment Gateways (Paystack)
Route::post('/paystack/initialize', [PaystackController::class, 'initialize'])
    ->middleware('throttle:6,1')
    ->name('paystack.initialize');

Route::get('/paystack/callback', [PaystackController::class, 'callback'])
    ->name('paystack.callback');

Route::post('/paystack/webhook', [PaystackController::class, 'webhook'])
    ->name('paystack.webhook');

// Site monitor report (posted by the uptime monitor with a shared token)
Route::post('/health-report', [HealthReportController::class, 'store'])
    ->name('health.report');

// Payment Gateways (PayPal)
Route::post('/paypal/initialize', [PayPalController::class, 'initialize'])
    ->middleware('throttle:6,1')
    ->name('paypal.initialize');

Route::post('/paypal/capture', [PayPalController::class, 'capture'])
    ->middleware('throttle:10,1')
    ->name('paypal.capture');

Route::post('/paypal/webhook', [PayPalController::class, 'webhook'])
    ->name('paypal.webhook');

// Payment Gateways (Mpesa)
Route::post('/mpesa/stkpush', [MpesaController::class, 'stkPush'])
    ->middleware('throttle:6,1')
    ->name('mpesa.stkpush');

Route::get('/mpesa/status/{donation}', [MpesaController::class, 'status'])
    ->name('mpesa.status');

Route::post('/mpesa/callback', [MpesaController::class, 'callback'])
    ->name('mpesa.callback');
