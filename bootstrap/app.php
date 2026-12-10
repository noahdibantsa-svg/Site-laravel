<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Middleware web standard de Laravel.
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Configuration des erreurs par défaut de Laravel.
    })
    ->create();
