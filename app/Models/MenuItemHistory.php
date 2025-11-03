<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuItemHistory extends Model
{
    use HasFactory;

    /**
     * Define el nombre de la tabla
     */
    protected $table = 'menu_items_history';

    /**
     * Los atributos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'menu_item_id',
        'version',
        'nombre',
        'precio',
        'descripcion',
        'imagen',
        'valid_from',
        'valid_until',
    ];

    /**
     * Los atributos que deben castearse.
     */
    protected $casts = [
        'precio' => 'decimal:2',
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
    ];

    // --- RELACIONES ELOQUENT ---

    /**
     * Relación Inversa (1 a N): El historial pertenece a un item de menú.
     */
    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }
}