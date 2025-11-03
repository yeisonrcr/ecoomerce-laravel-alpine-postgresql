<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Define el nombre de la tabla
     */
    protected $table = 'users';

    /**
     * Los atributos que se pueden asignar masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'usuario',
        'password',
        'role', // ¡AQUÍ ESTÁ LA CORRECCIÓN!
        'cancelaciones_tempranas',
        'bloqueado_globalmente',
        'pedidos_exitosos_globales',
    ];

    /**
     * Los atributos que deben ocultarse para la serialización.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Los atributos que deben castearse.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'password' => 'hashed',
        'bloqueado_globalmente' => 'boolean',
    ];

    // --- RELACIONES ELOQUENT ---

    /**
     * Relación 1 a 1: Un usuario tiene un registro de checkout.
     */
    public function checkoutData()
    {
        return $this->hasOne(CheckoutData::class);
    }

    /**
     * Relación 1 a N: Un usuario puede tener muchos pedidos.
     */
    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }

    /**
     * Relación N a N: Los negocios a los que pertenece un usuario (niveles).
     */
    public function negocios()
    {
        return $this->belongsToMany(Negocio::class, 'user_negocio')
            ->withPivot('puntos', 'pedidos_completados', 'nivel')
            ->withTimestamps();
    }

    /**
     * Relación 1 a N: Un usuario puede estar en múltiples blacklists.
     */
    public function blacklists()
    {
        return $this->hasMany(Blacklist::class);
    }
}