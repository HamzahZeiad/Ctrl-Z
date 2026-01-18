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
            'account.active' => \App\Http\Middleware\UP\EnsureAccountActive::class,
            'password.changed' => \App\Http\Middleware\UP\EnsurePasswordChanged::class,
            'manager' => \App\Http\Middleware\UP\EnsureManager::class,
            'prevent.back' => \App\Http\Middleware\UP\PreventBackHistory::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
