<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->statefulApi();

        // Ends a user's other sessions when their password changes.
        $middleware->authenticateSessions();

        $middleware->redirectGuestsTo(
            fn (Request $request) => route('login', ['redirect' => $request->getRequestUri()]),
        );
        $middleware->redirectUsersTo('/dashboard');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // A verification link that expired, or that belongs to another account.
        $exceptions->render(
            fn (HttpException $exception, Request $request) => $exception->getStatusCode() === Response::HTTP_FORBIDDEN
                && $request->routeIs('verification.verify')
                    ? redirect('/dashboard?verified=0')
                    : null,
        );
    })->create();
