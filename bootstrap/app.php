<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: [
            __DIR__.'/../routes/web.php',
            __DIR__.'/../routes/store.php',
            __DIR__.'/../routes/staff.php',
            __DIR__.'/../routes/super-admin.php',
        ],
        api: [
            __DIR__.'/../routes/api.php', // <-- add this line
        ],
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'staff.guest' => \App\Http\Middleware\EnsureStaffGuest::class,
            'superadmin.guest' => \App\Http\Middleware\EnsureSuperAdminGuest::class,
        ]);
        $middleware->redirectGuestsTo(function ($request) {
            if ($request->is('staff/*')) {
                return route('staff.login');
            }
            if ($request->is('super-admin/*')) {
                return route('superadmin.login');
            }
            return route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
