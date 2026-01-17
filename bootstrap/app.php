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
        // Register Module 1 (UP) middleware aliases
        $middleware->alias([
            'account.active' => \App\Modules\Module1_UP\Middleware\EnsureAccountActive::class,
            'password.changed' => \App\Modules\Module1_UP\Middleware\EnsurePasswordChanged::class,
            'manager' => \App\Modules\Module1_UP\Middleware\EnsureManager::class,
            'prevent.back' => \App\Modules\Module1_UP\Middleware\PreventBackHistory::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
