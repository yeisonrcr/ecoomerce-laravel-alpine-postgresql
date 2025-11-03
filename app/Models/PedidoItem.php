<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PedidoItem extends Model
{
    use HasFactory;

    /**
     * Define el nombre de la tabla
     */
    protected $table = 'pedido_items';

    /**
     * Los atributos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'pedido_id',
        'menu_item_id',
        'nombre_snapshot',
        'precio_snapshot',
        'cantidad',
        'subtotal',
    ];

    /**
     * Los atributos que deben castearse.
     */
    protected $casts = [
        'precio_snapshot' => 'decimal:2',
        'cantidad' => 'integer',
        'subtotal' => 'decimal:2',
    ];

    // --- RELACIONES ELOQUENT ---

    /**
     * Relación Inversa (1 a N): El item pertenece a un pedido.
     */
    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }

    /**
     * Relación Inversa (1 a N): El item se basa en un producto del menú.
     */
    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }
}