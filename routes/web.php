<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.sign-in');
})->name('index');

Route::get('/sign-up', function () {
    return view('auth.sign-up');
})->name('sign-up');

Route::view('/how-it-works', 'placeholder', [
    'title' => 'How It Works',
    'message' => 'A clear look at the employee meal experience is coming soon.',
])->name('how-it-works');

Route::view('/support', 'placeholder', [
    'title' => 'Help & Support',
    'message' => 'Support information and answers to common questions are coming soon.',
])->name('support');

Route::view('/login', 'auth')->name('login');

Route::view('/admin/dashboard', 'admin-dashboard')->name('admin.dashboard');

foreach (['employees', 'cards', 'departments', 'meals', 'transactions', 'live-monitor', 'reports', 'settings'] as $adminPage) {
    Route::view('/admin/'.$adminPage, 'admin-placeholder', ['page' => str($adminPage)->replace('-', ' ')->title()]);
}

Route::get('/assets/auth.css', function () {
    return response()->file(resource_path('css/auth.css'), [
        'Content-Type' => 'text/css; charset=UTF-8',
        'Cache-Control' => 'no-cache, must-revalidate',
    ]);
});

Route::get('/assets/auth.js', function () {
    return response()->file(resource_path('js/auth.js'), [
        'Content-Type' => 'text/javascript; charset=UTF-8',
        'Cache-Control' => 'no-cache, must-revalidate',
    ]);
});

Route::get('/assets/app.css', function () {
    return response()->file(resource_path('css/app.css'), [
        'Content-Type' => 'text/css; charset=UTF-8',
        'Cache-Control' => 'no-cache, must-revalidate',
    ]);
});

Route::get('/assets/app.js', function () {
    return response()->file(resource_path('js/app.js'), [
        'Content-Type' => 'text/javascript; charset=UTF-8',
        'Cache-Control' => 'no-cache, must-revalidate',
    ]);
});

Route::get('/assets/admin.css', fn () => response()->file(resource_path('css/admin.css'), ['Content-Type' => 'text/css; charset=UTF-8', 'Cache-Control' => 'no-cache, must-revalidate']));
Route::get('/assets/admin.js', fn () => response()->file(resource_path('js/admin.js'), ['Content-Type' => 'text/javascript; charset=UTF-8', 'Cache-Control' => 'no-cache, must-revalidate']));

Route::view('/privacy', 'placeholder', [
    'title' => 'Privacy',
    'message' => 'Privacy information is coming soon.',
])->name('privacy');
