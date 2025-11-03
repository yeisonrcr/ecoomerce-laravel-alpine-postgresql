<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\CheckoutData; // Importamos CheckoutData
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB; // Para la transacción

class AuthController extends Controller
{
    /**
     * Registro de nuevos usuarios.
     * La guía pide 'usuario' y 'password'.
     * Asumiremos que el 'telefono' se pide en el registro.
     */
    public function register(Request $request)
    {
        // Validación
        $validator = Validator::make($request->all(), [
            'usuario' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:8',
            'telefono' => 'required|string|digits:8|unique:checkout_data,telefono', // Teléfono de 8 dígitos único
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // Usamos una transacción para asegurar que ambos se creen
            $user = DB::transaction(function () use ($request) {
                // 1. Crear el Usuario
                $user = User::create([
                    'usuario' => $request->usuario,
                    'password' => $request->password, // El modelo User lo hasheará
                ]);

                // 2. Crear sus datos de checkout (teléfono)
                CheckoutData::create([
                    'user_id' => $user->id,
                    'telefono' => $request->telefono,
                ]);

                return $user;
            });

            // 3. Crear el token de API
            $token = $user->createToken('auth_token')->plainTextToken;

            // 4. Devolver respuesta
            return response()->json([
                'message' => 'Usuario registrado exitosamente.',
                'user' => $user,
                'token' => $token,
                'token_type' => 'Bearer',
            ], 201);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Error en el registro: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Login de usuarios.
     */
    public function login(Request $request)
    {
        // Validación
        $request->validate([
            'usuario' => 'required|string',
            'password' => 'required|string',
        ]);

        // 1. Buscar al usuario
        $user = User::where('usuario', $request->usuario)->first();

        // 2. Validar usuario y contraseña
        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'usuario' => ['Las credenciales proporcionadas son incorrectas.'],
            ]);
        }

        // 3. Crear y devolver el token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Inicio de sesión exitoso.',
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ], 200);
    }

    /**
     * Logout de usuarios.
     */
    public function logout(Request $request)
    {
        // Revoca el token que se usó para la autenticación
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Sesión cerrada exitosamente.'], 200);
    }
}