<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Negocio;
use Illuminate\Support\Facades\Log;

class IdentificarNegocio
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $negocio = null;

        $negocio = Negocio::where('dominio_personalizado', $host)->first();

        if (!$negocio) {
            $slug = explode('.', $host)[0];
            $negocio = Negocio::where('slug', $slug)->first();
        }

        if (!$negocio) {
            Log::warning("Middleware Multi-Tenant: No se encontró negocio para el host: {$host}");
            return response()->json(['error' => 'Negocio no encontrado'], 404);
        }

        $request->attributes->add(['negocio' => $negocio]);
        
        app()->instance(Negocio::class, $negocio);

        return $next($request);
    }
}