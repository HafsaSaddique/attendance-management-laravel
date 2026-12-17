<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Not logged in -> send to the login page
        $middleware->redirectGuestsTo(fn () => route('login'));

        // Already logged in and opening the login page -> send to the right dashboard
        $middleware->redirectUsersTo(fn () => auth('admin')->check()
            ? route('admin.dashboard')
            : route('teacher.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
