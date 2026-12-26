<?php

use App\Http\Controllers\GoogleAuthController;
use Illuminate\Support\Facades\Route;

Route::middleware(['guest', 'throttle:auth'])->controller(GoogleAuthController::class)->group(function () {
    Route::get('/auth/google', 'redirect');
    Route::get('/auth/google/callback', 'callback');
    Route::get('/register/google', 'chooseUsername')->name('register.google');
    Route::post('/auth/google/register', 'register');
    Route::delete('/auth/google/register', 'cancelRegistration');
});

/*
 * Every other page is drawn by the Vue app. These two have names because Laravel looks them up: "login" to
 * redirect guests, and "password.reset" for the link in the password reset email.
 */
Route::view('/login', 'app')->name('login');
Route::view('/reset-password/{token}', 'app')->name('password.reset');

/*
 * Matches last. Unknown API addresses and missing files stay 404s instead of returning the page.
 * File types are listed because a page address may contain a dot, such as a username.
 */
Route::fallback(fn () => view('app'))->where(
    'fallbackPlaceholder',
    '(?!(api|build|sanctum|storage)(/|$))'
    .'(?!.*\.(avif|css|gif|ico|jpe?g|js|json|map|mp3|ogg|png|svg|txt|wasm|wav|webmanifest|webp|woff2?|xml)$).*',
);
