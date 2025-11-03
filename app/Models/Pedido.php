<?php

namespace App\Models;

use App\Models\Scopes\NegocioScope; // <-- ¡LA CORRECCIÓN ESTÁ AQUÍ!
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    /**
     * El "boot" method del modelo.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new NegocioScope);
    }

    protected $table = 'pedidos';

    protected $fillable = [
        'numero',
        'user_id',
        'negocio_id',
        'tipo',
        'mesa_numero',
        'estado',
        'total_original',
        'total_final',
        'descuento_aplicado',
        'nivel_cliente',
        'metodo_pago',
        'telefono_cliente',
        'ubicacion_lat',
        'ubicacion_long',
        'descripcion_ubicacion',
        'pedido_grande',
        'fue_modificado',
        'cancelado_antes_2min',
        'tiempo_entrada',
        'tiempo_aceptado',
        'tiempo_preparado',
        'tiempo_en_camino',
        'tiempo_entregado',
    ];

    protected $casts = [
        'total_original' => 'decimal:2',
        'total_final' => 'decimal:2',
        'descuento_aplicado' => 'decimal:2',
        'ubicacion_lat' => 'decimal:8',
        'ubicacion_long' => 'decimal:8',
        'pedido_grande' => 'boolean',
        'fue_modificado' => 'boolean',
        'cancelado_antes_2min' => 'boolean',
        'tiempo_entrada' => 'datetime',
        'tiempo_aceptado' => 'datetime',
        'tiempo_preparado' => 'datetime',
        'tiempo_en_camino' => 'datetime',
        'tiempo_entregado' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function negocio()
    {
        return $this->belongsTo(Negocio::class);
    }

    public function items()
    {
        return $this->hasMany(PedidoItem::class);
    }

    public function modifications()
    {
        return $this->hasMany(PedidoModification::class);
    }

    public function chat()
    {
        return $this->hasOne(Chat::class);
    }
}