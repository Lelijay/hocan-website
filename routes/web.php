<?php

use Illuminate\Support\Facades\Route;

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
