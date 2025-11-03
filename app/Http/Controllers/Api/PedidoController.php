<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\PedidoItem;
use App\Models\MenuItem;
use App\Models\User;
use App\Models\Negocio; // <-- IMPORTANTE: Añadir Negocio
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class PedidoController extends Controller
{
    /**
     * Lista todos los pedidos del usuario autenticado
     */
    public function index(Request $request, Negocio $negocio) // <-- Añadido $negocio
    {
        $user = $request->user();
        
        // El Global Scope se aplica automáticamente aquí
        $pedidos = Pedido::with(['items']) 
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return response()->json($pedidos);
    }

    /**
     * Muestra los detalles de un pedido específico (Paso 2.11)
     */
    public function show(Request $request, Negocio $negocio, $id) // <-- Añadido $negocio
    {
        try {
            $user = $request->user();
            
            Log::info('Solicitando pedido', [
                'pedido_id' => $id,
                'user_id' => $user->id,
            ]);
            
            // El Global Scope ya filtra por negocio_id
            $pedido = Pedido::with(['items', 'modifications'])
                ->where('id', $id)
                ->where('user_id', $user->id) // Solo pedidos del usuario autenticado
                ->firstOrFail();
            
            Log::info('Pedido encontrado exitosamente', ['pedido_id' => $pedido->id]);
            
            return response()->json($pedido);
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::warning('Pedido no encontrado', ['pedido_id' => $id, 'user_id' => $request->user()->id]);
            return response()->json(['message' => 'Pedido no encontrado o no tienes permiso para verlo.'], 404);
        } catch (\Exception $e) {
            Log::error('Error al cargar pedido', ['pedido_id' => $id, 'error' => $e->getMessage()]);
            return response()->json(['message' => 'Error al cargar el pedido.'], 500);
        }
    }

    /**
     * Simulación de creación de pedido (dry-run)
     */
    public function dryRun(Request $request, Negocio $negocio) // <-- Añadido $negocio
    {
        $validator = Validator::make($request->all(), [
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:menu_items,id',
            'items.*.cantidad' => 'required|integer|min:1',
            'tipo' => 'nullable|in:pickup,delivery',
            'metodo_pago' => 'nullable|string', // Acepta cualquier string por ahora
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        $itemsCarrito = $request->items;
        $subtotal = 0;
        $items = [];

        foreach ($itemsCarrito as $item) {
            // El Global Scope de MenuItem asegura que solo podamos
            // buscar items del negocio actual
            $menuItem = MenuItem::findOrFail($item['id']); 
            $cantidad = $item['cantidad'];
            $precio = $menuItem->precio;
            $subtotalItem = $precio * $cantidad;
            $subtotal += $subtotalItem;
            
            $items[] = [
                'menu_item_id' => $menuItem->id,
                'nombre' => $menuItem->nombre,
                'precio' => $precio,
                'cantidad' => $cantidad,
                'subtotal' => $subtotalItem,
            ];
        }

        $descuento = 0;
        $total = $subtotal - $descuento;
        
        return response()->json([
            'items' => $items,
            'subtotal' => $subtotal,
            'descuento' => $descuento,
            'total' => $total,
            'config' => [ // Configuración del negocio actual (inyectado)
                'permite_delivery' => $negocio->permite_delivery,
                'permite_pickup' => $negocio->permite_pickup,
                'direccion_negocio' => $negocio->direccion ?? 'Plaza Central, Local #5',
                'nombre_negocio' => $negocio->nombre,
                'metodos_pago' => $negocio->metodos_pago, // Del Seeder ['efectivo', 'sinpe', 'datafono']
            ],
        ]);
    }

    /**
     * Crear un nuevo pedido (Paso 2.9)
     */
    public function store(Request $request, Negocio $negocio) // <-- Añadido $negocio
    {
        $validator = Validator::make($request->all(), [
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:menu_items,id',
            'items.*.cantidad' => 'required|integer|min:1',
            'items.*.precio' => 'required|numeric', // Snapshots
            'items.*.nombre' => 'required|string', // Snapshots
            'tipo' => 'required|in:pickup,delivery,mesa',
            
            // ***** ¡LA CORRECCIÓN ESTÁ AQUÍ! *****
            // Acepta los valores del Seeder
            'metodo_pago' => 'required|in:efectivo,sinpe,datafono,tarjeta', 
            
            'telefono_cliente' => 'required|string|digits:8',
            'mesa_numero' => 'nullable|integer',
            'ubicacion_lat' => 'nullable|numeric',
            'ubicacion_long' => 'nullable|numeric',
            'descripcion_ubicacion' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            Log::warning('Validación de pedido fallida:', $validator->errors()->toArray());
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        
        DB::beginTransaction();
        try {
            $itemsCarrito = $request->items;
            $subtotal = 0;
            
            foreach ($itemsCarrito as $item) {
                // Usamos el precio del snapshot enviado por el cliente
                $subtotal += $item['precio'] * $item['cantidad'];
            }

            $descuento = 0; 
            $total = $subtotal - $descuento;

            // Obtener el último número de pedido (del negocio actual)
            $ultimoPedido = Pedido::latest('numero')->first(); // Global Scope se aplica
            $nuevoNumero = $ultimoPedido ? $ultimoPedido->numero + 1 : 1;

            // Crear el pedido
            $pedido = Pedido::create([
                'numero' => $nuevoNumero,
                'user_id' => $user->id,
                'negocio_id' => $negocio->id, // <-- CORREGIDO (usa el negocio inyectado)
                'tipo' => $request->tipo,
                'mesa_numero' => $request->mesa_numero,
                'estado' => 'entrante', // Estado correcto de la migración
                'total_original' => $subtotal,
                'total_final' => $total,
                'descuento_aplicado' => $descuento,
                'nivel_cliente' => $user->nivel ?? 'bronce',
                'metodo_pago' => $request->metodo_pago,
                'telefono_cliente' => $request->telefono_cliente,
                'ubicacion_lat' => $request->ubicacion_lat,
                'ubicacion_long' => $request->ubicacion_long,
                'descripcion_ubicacion' => $request->descripcion_ubicacion,
                'pedido_grande' => $total > 50000,
                'fue_modificado' => false,
                'cancelado_antes_2min' => false,
                'tiempo_entrada' => now(),
            ]);

            // Crear los items del pedido
            foreach ($itemsCarrito as $item) {
                PedidoItem::create([
                    'pedido_id' => $pedido->id,
                    'menu_item_id' => $item['id'],
                    'nombre_snapshot' => $item['nombre'],
                    'precio_snapshot' => $item['precio'],
                    'cantidad' => $item['cantidad'],
                    'subtotal' => $item['precio'] * $item['cantidad'],
                ]);
            }

            DB::commit();
            
            Log::info('Pedido creado exitosamente', ['pedido_id' => $pedido->id, 'user_id' => $user->id]);
            
            return response()->json([
                'message' => 'Pedido creado exitosamente',
                'pedido' => $pedido->load('items'),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al crear pedido', ['user_id' => $user->id, 'error' => $e->getMessage()]);
            return response()->json(['message' => 'Error al crear el pedido'], 500);
        }
    }

    /**
     * Cancelar un pedido (solo dentro de 2 minutos)
     */
    public function cancelar(Request $request, $id)
    {
        try {
            $user = $request->user();
            
            $pedido = Pedido::where('id', $id) // Global Scope se aplica
                ->where('user_id', $user->id)
                ->firstOrFail();
            
            // Estado 'entrante' (según migración)
            if ($pedido->estado !== 'entrante') {
                return response()->json(['message' => 'Solo puedes cancelar pedidos entrantes.'], 400);
            }
            
            $tiempoTranscurrido = now()->diffInMinutes($pedido->tiempo_entrada);
            
            if ($tiempoTranscurrido > 2) {
                return response()->json(['message' => 'Han pasado más de 2 minutos.'], 400);
            }
            
            $pedido->update([
                'estado' => 'cancelado',
                'cancelado_antes_2min' => true,
            ]);
            
            Log::info('Pedido cancelado por cliente', ['pedido_id' => $pedido->id, 'user_id' => $user->id]);
            
            return response()->json(['message' => 'Pedido cancelado exitosamente', 'pedido' => $pedido]);
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Pedido no encontrado.'], 404);
        } catch (\Exception $e) {
            Log::error('Error al cancelar pedido', ['pedido_id' => $id, 'error' => $e->getMessage()]);
            return response()->json(['message' => 'Error al cancelar el pedido.'], 500);
        }
    }

    /**
     * Aceptar un pedido (solo para negocio)
     */
    public function aceptar(Request $request, $id)
    {
        try {
            $pedido = Pedido::findOrFail($id); // Global Scope se aplica
            
            if ($pedido->estado !== 'entrante') {
                return response()->json(['message' => 'Este pedido ya no está entrante.'], 400);
            }
            
            $pedido->update([
                'estado' => 'preparando', // Estado según migración
                'tiempo_aceptado' => now(),
            ]);
            
            Log::info('Pedido aceptado por negocio', ['pedido_id' => $pedido->id]);
            return response()->json(['message' => 'Pedido aceptado exitosamente', 'pedido' => $pedido]);
            
        } catch (\Exception $e) {
            Log::error('Error al aceptar pedido: ' . $e->getMessage());
            return response()->json(['message' => 'Error al aceptar pedido'], 500);
        }
    }

    /**
     * Rechazar un pedido (solo para negocio)
     */
    public function rechazar(Request $request, $id)
    {
        try {
            $pedido = Pedido::findOrFail($id); // Global Scope se aplica
            
            if ($pedido->estado !== 'entrante') {
                return response()->json(['message' => 'Este pedido ya no está entrante.'], 400);
            }
            
            $pedido->update([
                'estado' => 'cancelado', // 'cancelado' en lugar de 'rechazado'
            ]);
            
            Log::info('Pedido rechazado por negocio', ['pedido_id' => $pedido->id]);
            return response()->json(['message' => 'Pedido rechazado', 'pedido' => $pedido]);
            
        } catch (\Exception $e) {
            Log::error('Error al rechazar pedido: ' . $e->getMessage());
            return response()->json(['message' => 'Error al rechazar pedido'], 500);
        }
    }

    /**
     * Cambiar el estado de un pedido (para negocio)
     */
    public function cambiarEstado(Request $request, $id)
    {
        // Estados según migración
        $validator = Validator::make($request->all(), [
            'estado' => 'required|in:preparando,preparado,en_camino,entregado'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $pedido = Pedido::findOrFail($id); // Global Scope se aplica
            $nuevoEstado = $request->estado;
            
            $pedido->estado = $nuevoEstado;
            
            switch ($nuevoEstado) {
                case 'preparando':
                    $pedido->tiempo_preparado = now();
                    break;
                case 'en_camino':
                    $pedido->tiempo_en_camino = now();
                    break;
                case 'entregado':
                    $pedido->tiempo_entregado = now();
                    break;
            }
            
            $pedido->save();
            
            Log::info('Estado de pedido actualizado', ['pedido_id' => $pedido->id, 'nuevo_estado' => $nuevoEstado]);
            return response()->json(['message' => 'Estado actualizado exitosamente', 'pedido' => $pedido]);
            
        } catch (\Exception $e) {
            Log::error('Error al cambiar estado: ' . $e->getMessage());
            return response()->json(['message' => 'Error al cambiar estado'], 500);
        }
    }

    /**
     * Modificar un pedido (para negocio)
     */
    public function modificar(Request $request, $id)
    {
        return response()->json(['message' => 'Funcionalidad en desarrollo'], 501);
    }
}