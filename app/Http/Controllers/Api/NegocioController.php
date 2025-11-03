<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Negocio;
use App\Models\Pedido;
use Carbon\Carbon;

class NegocioController extends Controller
{
    /**
     * Devuelve la configuración pública del negocio actual.
     */
    public function getConfiguracion(Negocio $negocio)
    {
        return response()->json(
            $negocio->only([
                'nombre',
                'permite_delivery',
                'permite_pickup',
                'permite_mesa_qr',
                'metodos_pago'
            ])
        );
    }

    /**
     * Devuelve las estadísticas para el Dashboard.
     * (¡CORREGIDO con la nueva lógica de 'totalPedidosListos'!)
     */
    public function stats(Negocio $negocio)
    {
        // El NegocioScope ya filtra los pedidos por el admin logueado
        
        $hoy = Carbon::today();

        // --- 1. Tarjeta Azul: Pedidos Hoy ---
        // Cuenta pedidos creados HOY, sin importar el estado (excepto cancelado)
        $pedidosHoy = Pedido::whereDate('created_at', $hoy)
                            ->where('estado', '!=', 'cancelado')
                            ->count();
        
        // --- 2. Tarjeta Amarilla: Pedidos Activos ---
        // Cuenta TODOS los pedidos en el Kanban, sin importar la FECHA
        $pedidosActivos = Pedido::whereIn('estado', [
                                    'entrante', 
                                    'preparando', 
                                    'preparado', 
                                    'en_camino'
                                ])
                                ->count();
        
        // --- 3. Tarjeta Verde (NUEVA): Dinero en Tránsito ---
        // Suma el total de pedidos en 'preparado' y 'en_camino', sin importar la FECHA
        $totalPedidosListos = Pedido::whereIn('estado', ['preparado', 'en_camino'])
                                     ->sum('total_final');

        // --- 4. Tarjeta Morada (NUEVA): Ingresos Reales de Hoy ---
        // Suma el total de pedidos creados HOY Y que ya fueron 'entregados'
        $ingresosHoy = Pedido::whereDate('created_at', $hoy)
                             ->where('estado', 'entregado')
                             ->sum('total_final');


        return response()->json([
            'pedidosHoy' => $pedidosHoy,         // Para la Tarjeta Azul
            'pedidosActivos' => $pedidosActivos, // Para la Tarjeta Amarilla
            'totalPedidosListos' => (float) $totalPedidosListos, // Para la Tarjeta Verde
            'ingresosHoy' => (float) $ingresosHoy,         // Para la Tarjeta Morada
            // 'ticketPromedio' ya no se usa en esta nueva lógica
        ]);
    }


    /**
     * Devuelve los pedidos activos agrupados por estado para el Kanban.
     */
    public function kanban(Negocio $negocio)
    {
        $kanbanStates = [
            'entrante', 
            'preparando', 
            'preparado', 
            'en_camino'
        ];

        $pedidos = Pedido::whereIn('estado', $kanbanStates)
                          ->with('items')
                          ->orderBy('created_at', 'asc')
                          ->get();

        $pedidosAgrupados = $pedidos->groupBy('estado');

        $resultadoFinal = [
            'entrante' => $pedidosAgrupados->get('entrante', []),
            'preparando' => $pedidosAgrupados->get('preparando', []),
            'preparado' => $pedidosAgrupados->get('preparado', []),
            'en_camino' => $pedidosAgrupados->get('en_camino', []),
        ];

        return response()->json($resultadoFinal);
    }

    public function pedidosActivos(Negocio $negocio)
    {
        // Lógica futura
    }
}