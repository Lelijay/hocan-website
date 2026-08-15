<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MpesaController;
use App\Http\Controllers\PaystackController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ContactController;
use App\Models\News;
use Illuminate\Support\Facades\Artisan;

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

// Projects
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

// News Routes (Handled by NewsController)
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');

// Contact Page Routes
Route::view('/contact', 'pages.contact')->name('contact.show');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// Donations
Route::view('/donations/donation-form', 'pages.donate');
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

// Payment Gateways (Paystack)
Route::post('/paystack/initialize', [PaystackController::class, 'initialize'])
    ->middleware('throttle:6,1')
    ->name('paystack.initialize');

Route::get('/paystack/callback', [PaystackController::class, 'callback'])
    ->name('paystack.callback');

Route::post('/paystack/webhook', [PaystackController::class, 'webhook'])
    ->name('paystack.webhook');

// Payment Gateways (Mpesa)
Route::post('/mpesa/stkpush', [MpesaController::class, 'stkPush'])
    ->middleware('throttle:6,1')
    ->name('mpesa.stkpush');

Route::get('/mpesa/status/{donation}', [MpesaController::class, 'status'])
    ->name('mpesa.status');

Route::post('/mpesa/callback', [MpesaController::class, 'callback'])
    ->name('mpesa.callback');
    Route::get('/fix-composer', function () {
    // Re-optimize and rebuild cache
    Artisan::call('optimize:clear');
    Artisan::call('config:cache');
    Artisan::call('route:cache');
    
    return 'Caches cleared and autoloader refreshed successfully!';
});