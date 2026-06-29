<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\VerifyCustomAccess;
use App\Http\Middleware\HandleNonSuccessResponses;
use App\Http\Middleware\UniversityMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware): void {

        // 🔑 aliases
        $middleware->alias([
        'role' => \App\Http\Middleware\RoleMiddleware::class,
    ]);

        // 🌍 global middleware
        $middleware->append(HandleNonSuccessResponses::class);

        // 🛡️ CSRF exceptions
        $middleware->validateCsrfTokens(except: [
            'zoom/webhook',
        ]);
		
		 $middleware->append(\App\Http\Middleware\SetTimezone::class);
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
