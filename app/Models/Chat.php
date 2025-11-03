<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    use HasFactory;

    /**
     * Define el nombre de la tabla
     */
    protected $table = 'chats';

    /**
     * Los atributos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'pedido_id',
        'mensajes',
        'cerrado',
        'tiempo_ultimo_mensaje',
    ];

    /**
     * Los atributos que deben castearse.
     */
    protected $casts = [
        'mensajes' => 'json',
        'cerrado' => 'boolean',
        'tiempo_ultimo_mensaje' => 'datetime',
    ];

    // --- RELACIONES ELOQUENT ---

    /**
     * Relación Inversa (1 a 1): El chat pertenece a un pedido.
     */
    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }
}