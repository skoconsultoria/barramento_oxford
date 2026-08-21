<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Isso garante que o Laravel não tente redirecionar para uma página HTML de login
        // $middleware->statefulApi(); 
        $middleware->validateCsrfTokens(except: [
            'api/*', // Isso desativa o CSRF para todas as rotas que começam com /api
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();