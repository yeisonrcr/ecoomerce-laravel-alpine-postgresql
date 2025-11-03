<?php

use Laravel\Sanctum\Sanctum;

return [

    /*
    |--------------------------------------------------------------------------
    | Dominios "Stateful" (con estado)
    |--------------------------------------------------------------------------
    |
    | Aquí le decimos a Sanctum qué dominios de frontend (tu panel de Vue)
    | tienen permiso para autenticarse usando la cookie de sesión de Laravel.
    | Esta es la lista de dominios "de confianza".
    |
    */

    'stateful' => [
        // Dominios locales estándar
        'localhost',
        'localhost:8000',
        '127.0.0.1',
        '127.0.0.1:8000',
        
        // Dominios multi-tenant de prueba (¡IMPORTANTE!)
        // Añade aquí todos los subdominios que uses para probar.
        'app1.localhost',
        'app1.localhost:8000',
        'app2.localhost:8000',
        'app3.localhost:8000',
        'app4.localhost:8000',
        'app5.localhost:8000',

        // Línea por defecto para variables de entorno
        env('SANCTUM_STATEFUL_DOMAINS') ? explode(',', env('SANCTUM_STATEFUL_DOMAINS')) : [],
    ],

    /*
    |--------------------------------------------------------------------------
    | Guard de Autenticación de Sanctum
    |--------------------------------------------------------------------------
    |
    | Le decimos a Sanctum que use el 'guard' de 'web' (sesiones)
    | como método principal de autenticación.
    |
    */

    'guard' => ['web'],

    /*
    |--------------------------------------------------------------------------
    | Minutos de Expiración del Token
    |--------------------------------------------------------------------------
    |
    | Esto aplica solo a tokens de API (no a nuestras sesiones web).
    | 'null' significa que los tokens no expiran.
    |
    */

    'expiration' => null,

    /*
    |--------------------------------------------------------------------------
    | Prefijo del Token
    |--------------------------------------------------------------------------
    */

    'token_prefix' => env('SANCTUM_TOKEN_PREFIX', ''),

    /*
    |--------------------------------------------------------------------------
    | Middleware de Sanctum
    |--------------------------------------------------------------------------
    |
    | Middleware que usa Sanctum para procesar peticiones
    | de SPAs (Single Page Applications)
    |
    */

    'middleware' => [
        'authenticate_session' => Laravel\Sanctum\Http\Middleware\AuthenticateSession::class,
        'encrypt_cookies' => Illuminate\Cookie\Middleware\EncryptCookies::class,
        'validate_csrf_token' => Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
    ],

];