<?php

namespace App\Models;

use App\Models\Scopes\NegocioScope; // <-- ¡LA CORRECCIÓN ESTÁ AQUÍ!
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserNegocio extends Model
{
    use HasFactory;

    /**
     * El "boot" method del modelo.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new NegocioScope);
    }

    protected $table = 'user_negocio';

    protected $fillable = [
        'user_id',
        'negocio_id',
        'puntos',
        'pedidos_completados',
        'nivel',
    ];

    protected $casts = [
        'puntos' => 'integer',
        'pedidos_completados' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function negocio()
    {
        return $this->belongsTo(Negocio::class);
    }
}