<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Importar Auth
use Symfony\Component\HttpFoundation\Response;

class CheckAdminRole
{
    /**
     * Handle an incoming request.
     * Este es el "guardia" de las rutas web del admin.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. ¿El usuario ha iniciado sesión? (Comprueba la cookie de sesión)
        if (!Auth::check()) {
            // Si no, redirigir a la página de login del admin.
            return redirect()->route('admin.login');
        }

        // 2. Si ha iniciado sesión, obtener el usuario
        $user = Auth::user();

        // 3. ¿El usuario es un 'admin'?
        if ($user->role === 'admin') {
            // Si es 'admin', dejarlo pasar a la siguiente ruta (ej. /admin/dashboard).
            return $next($request);
        }

        // 4. Si es 'cliente', sacarlo de la zona de admin.
        // Lo redirigimos a la raíz (el menú de cliente).
        return redirect('/');
    }
}