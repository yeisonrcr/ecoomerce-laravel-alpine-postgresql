<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Negocio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class NegocioConfigController extends Controller
{
    public function show(Negocio $negocio)
    {
        return response()->json($negocio);
    }

    public function update(Request $request, Negocio $negocio)
    {
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'permite_delivery' => 'required|boolean',
            'permite_pickup' => 'required|boolean',
            'permite_mesa_qr' => 'required|boolean',
            'horario_apertura' => 'required|date_format:H:i',
            'horario_cierre' => 'required|date_format:H:i',
        ]);

        if ($request->hasFile('logo')) {
            if ($negocio->logo && $negocio->logo !== 'default.png') {
                Storage::disk('public')->delete($negocio->logo);
            }
            $path = $request->file('logo')->store('negocio_logos', 'public');
            $validatedData['logo'] = $path;
        }

        $negocio->update($validatedData);

        return response()->json($negocio);
    }
}