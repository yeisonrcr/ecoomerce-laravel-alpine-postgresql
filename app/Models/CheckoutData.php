<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CheckoutData extends Model
{
    use HasFactory;

    /**
     * Define el nombre de la tabla
     */
    protected $table = 'checkout_data';

    /**
     * Los atributos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'user_id',
        'telefono',
        'ultima_ubicacion_lat',
        'ultima_ubicacion_long',
    ];

    /**
     * Los atributos que deben castearse.
     */
    protected $casts = [
        'ultima_ubicacion_lat' => 'decimal:8',
        'ultima_ubicacion_long' => 'decimal:8',
    ];

    // --- RELACIONES ELOQUENT ---

    /**
     * Relación Inversa (1 a 1): Estos datos pertenecen a un usuario.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}