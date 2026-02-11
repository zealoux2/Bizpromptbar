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
    ->booted(function () {
        require base_path('routes/staff.php');
        require base_path('routes/store.php');
    })
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'staff.guest' => \App\Http\Middleware\EnsureStaffGuest::class,
        ]);
        $middleware->redirectGuestsTo(function ($request) {
            if ($request->is('staff/*')) {
                return route('staff.login');
            }
            return route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
