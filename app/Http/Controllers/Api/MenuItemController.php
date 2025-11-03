<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\Negocio;
use Illuminate\Support\Facades\Redirect; // <-- 1. Importar Redirect

class MenuItemController extends Controller
{
    /**
     * Muestra todos los items del menú para el negocio actual.
     * (Esta función está correcta)
     */
    public function index(Negocio $negocio)
    {
        $items = $negocio->menuItems() 
                        ->orderBy('categoria')
                        ->orderBy('nombre')
                        ->get();
        
        return response()->json($items);
    }

    /**
     * Almacena un nuevo item de menú.
     * (¡CORREGIDO!)
     */
    public function store(Request $request, Negocio $negocio)
    {
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'categoria' => 'required|string|max:100',
            'disponible' => 'required|boolean',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $validatedData['negocio_id'] = $negocio->id;
        $validatedData['version'] = 1;

        if ($request->hasFile('imagen')) {
            $path = $request->file('imagen')->store('menu_images', 'public');
            $validatedData['imagen'] = $path;
        } else {
            $validatedData['imagen'] = 'menu_images/default.png'; // Ruta corregida
        }

        $menuItem = MenuItem::create($validatedData);

        // --- 2. ¡ESTA ES LA CORRECCIÓN! ---
        // En lugar de JSON, devolvemos una redirección.
        // Inertia 'useForm' la interceptará y la manejará correctamente.
        return Redirect::back()->with('success', '¡Item creado exitosamente!');
    }

    /**
     * Actualiza un item de menú existente.
     * (¡CORREGIDO!)
     */
    public function update(Request $request, Negocio $negocio, MenuItem $menuItem)
    {
        if ($menuItem->negocio_id !== $negocio->id) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $validatedData = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'categoria' => 'required|string|max:100',
            'disponible' => 'required|boolean',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('imagen')) {
            if ($menuItem->imagen && $menuItem->imagen !== 'menu_images/default.png') {
                Storage::disk('public')->delete($menuItem->imagen);
            }
            $path = $request->file('imagen')->store('menu_images', 'public');
            $validatedData['imagen'] = $path;
        }

        $validatedData['version'] = $menuItem->version + 1;
        $menuItem->update($validatedData);

        // --- 3. ¡ESTA ES LA CORRECCIÓN! ---
        // También devolvemos una redirección aquí.
        return Redirect::back()->with('success', '¡Item actualizado!');
    }

    /**
     * Elimina un item de menú.
     * (¡CORREGIDO!)
     */
    public function destroy(Negocio $negocio, MenuItem $menuItem)
    {
        if ($menuItem->negocio_id !== $negocio->id) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        if ($menuItem->imagen && $menuItem->imagen !== 'menu_images/default.png') {
            Storage::disk('public')->delete($menuItem->imagen);
        }

        $menuItem->delete();

        return response()->json(['message' => 'Item eliminado exitosamente'], 200);
    }
}