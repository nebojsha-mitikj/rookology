<?php

use App\Http\Controllers\UsernameCheckController;
use App\Http\Controllers\UsernameSuggestionController;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', fn (Request $request) => UserResource::make($request->user()))->middleware('auth:sanctum');

Route::middleware('throttle:60,1')->group(function () {
    Route::get('/username-suggestions', UsernameSuggestionController::class);
    Route::get('/username-check', UsernameCheckController::class);
});
