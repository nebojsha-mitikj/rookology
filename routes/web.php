<?php

use Illuminate\Support\Facades\Route;

/*
 * Every page is drawn by the Vue app. These two have names because Laravel looks them up: "login" to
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
