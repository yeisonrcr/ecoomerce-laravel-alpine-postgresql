<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// Importar los middlewares
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\IdentificarNegocio;
use App\Http\Middleware\CheckAdminRole;
// ¡IMPORTANTE! Importar el middleware de Sanctum
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        // --- Middleware para rutas WEB ---
        $middleware->web(append: [
            HandleInertiaRequests::class,
        ]);

        // --- Middleware para rutas API ---
        $middleware->api(prepend: [
            // ¡ESTE ES EL CAMBIO!
            // Le dice a Sanctum que revise las cookies de sesión en peticiones API
            EnsureFrontendRequestsAreStateful::class,
            IdentificarNegocio::class,
        ]);

        // --- Alias ---
        $middleware->alias([
            'admin' => CheckAdminRole::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();