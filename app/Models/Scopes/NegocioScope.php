<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use App\Models\Negocio;

class NegocioScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        // Solo aplicar si el usuario autenticado es del negocio
        $user = auth()->user();
        
        if ($user && $user->role === 'negocio') {
            // Obtener el negocio_id del usuario
            $negocioId = $user->negocios()->first()?->id;
            
            if ($negocioId) {
                $builder->where('negocio_id', $negocioId);
            }
        }
        // Si es cliente, NO aplicar filtro (puede ver sus propios pedidos)
    }
}