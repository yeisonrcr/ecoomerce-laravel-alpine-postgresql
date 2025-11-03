<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Paso 2.12: Actualiza el perfil del usuario (teléfono)
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $checkoutData = $user->checkoutData; // Carga la relación

        // Validación
        $validator = Validator::make($request->all(), [
            // El teléfono debe ser de 8 dígitos y único,
            // pero ignorando el registro del propio usuario
            'telefono' => [
                'required',
                'string',
                'digits:8',
                Rule::unique('checkout_data')->ignore($checkoutData->id),
            ],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Actualizar y guardar
        $checkoutData->telefono = $request->telefono;
        $checkoutData->save();

        // Actualizar el 'user' en localStorage
        // Recargamos la relación para devolver los datos actualizados
        $user->load('checkoutData');

        return response()->json([
            'message' => 'Perfil actualizado correctamente.',
            'user' => $user
        ]);
    }


    public function bloquear($id)
    {
        // Lógica futura (Fase 3)
    }

    public function desbloquear($id)
    {
        // Lógica futura (Fase 3)
    }
}