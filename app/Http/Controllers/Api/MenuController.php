<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MenuItem; // Importamos el modelo del menú

class MenuController extends Controller
{
    /**
     * Devuelve el menú público del negocio actual.
     */
    public function getMenuPublico(Request $request)
    {
        // 1. ¡Aquí ocurre la magia!
        //    Nuestro Global Scope (Paso 1.8) filtra automáticamente
        //    los MenuItems por el 'negocio_id' correcto.
        
        // 2. Solo devolvemos los items que están 'disponibles'
        $menu = MenuItem::where('disponible', true)
                        ->orderBy('categoria')
                        ->orderBy('nombre')
                        ->get();
        
        return response()->json($menu);
    }
}