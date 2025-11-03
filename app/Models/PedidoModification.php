<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PedidoModification extends Model
{
    use HasFactory;

    /**
     * Define el nombre de la tabla
     */
    protected $table = 'pedido_modifications';

    /**
     * Los atributos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'pedido_id',
        'version',
        'items',
        'total',
        'modificado_por',
        'razon',
        'timestamp',
    ];

    /**
     * Los atributos que deben castearse.
     */
    protected $casts = [
        'items' => 'json',
        'total' => 'decimal:2',
        'timestamp' => 'datetime',
    ];

    // --- RELACIONES ELOQUENT ---

    /**
     * Relación Inversa (1 a N): La modificación pertenece a un pedido.
     */
    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }
}