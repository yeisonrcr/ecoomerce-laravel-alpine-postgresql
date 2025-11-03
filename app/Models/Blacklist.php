<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blacklist extends Model
{
    use HasFactory;

    /**
     * Define el nombre de la tabla
     */
    protected $table = 'blacklist';

    /**
     * Los atributos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'user_id',
        'negocio_id',
        'motivo',
        'tipo',
        'reversible',
    ];

    /**
     * Los atributos que deben castearse.
     */
    protected $casts = [
        'reversible' => 'boolean',
    ];

    // --- RELACIONES ELOQUENT ---

    /**
     * Relación Inversa: El registro pertenece a un usuario.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación Inversa: El registro pertenece a un negocio (o es global si es null).
     */
    public function negocio()
    {
        return $this->belongsTo(Negocio::class);
    }
}