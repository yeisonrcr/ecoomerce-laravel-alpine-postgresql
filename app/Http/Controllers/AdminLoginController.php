<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Fachada de Autenticación de Laravel
use Illuminate\Validation\ValidationException; // Para manejar errores de login
use App\Models\User; // Importar el modelo User para chequear el rol

class AdminLoginController extends Controller
{
    /**
     * Maneja la solicitud de inicio de sesión del formulario de admin.
     * (Usando Sesiones, no Tokens)
     */
    public function store(Request $request)
    {
        // 1. Validar los datos que vienen del formulario de Vue
        $credentials = $request->validate([
            'usuario' => 'required|string',
            'password' => 'required|string',
        ]);

        // 2. Comprobar que el usuario sea 'admin' ANTES de intentar iniciar sesión
        // (Extra de seguridad: no intentes loguear clientes aquí)
        $userExists = User::where('usuario', $credentials['usuario'])
                                     ->where('role', 'admin') // Revisa la columna 'role'
                                     ->exists(); // Devuelve true o false

        // 3. Si no es un admin, rechazar
        if (!$userExists) {
            // Devuelve un error de validación a Inertia
            throw ValidationException::withMessages([
                'usuario' => 'No se encontró una cuenta de administrador con ese usuario.',
            ]);
        }

        // 4. Intentar iniciar sesión y crear la SESIÓN (cookie)
        // Auth::attempt hashea la 'password' y la compara con la BD
        if (Auth::attempt($credentials)) {
            
            // 5. Regenerar la sesión por seguridad (previene session fixation)
            $request->session()->regenerate();

            // 6. Redirigir al dashboard
            // Inertia recibirá esta redirección y cambiará de página automáticamente.
            return redirect()->intended(route('admin.dashboard'));
        }

        // 7. Si 'Auth::attempt' falla (ej. contraseña incorrecta), devolver error
        throw ValidationException::withMessages([
            'usuario' => 'Las credenciales proporcionadas son incorrectas.',
        ]);
    }

    /**
     * Maneja la solicitud de cierre de sesión del admin.
     */
    public function destroy(Request $request)
    {
        // Cierra la sesión web (destruye la cookie)
        Auth::guard('web')->logout();

        // Invalida los datos de la sesión
        $request->session()->invalidate();

        // Regenera el token CSRF
        $request->session()->regenerateToken();

        // Redirige al login de admin
        return redirect()->route('admin.login');
    }
}