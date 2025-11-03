<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Negocio extends Model
{
    use HasFactory;

    protected $table = 'negocios';

    protected $fillable = [
        'nombre',
        'slug',
        'dominio_personalizado',
        'logo',
        'zona_entrega_lat_min', // (Eliminado en la simplificación)
        'zona_entrega_lat_max', // (Eliminado en la simplificación)
        'zona_entrega_long_min', // (Eliminado en la simplificación)
        'zona_entrega_long_max', // (Eliminado en la simplificación)
        'horario_apertura',
        'horario_cierre',
        'metodos_pago',
        'alerta_pedidos_activos',
        'permite_delivery',
        'permite_pickup',
        'permite_mesa_qr',
    ];

    protected $casts = [
        'metodos_pago' => 'array',
        'permite_delivery' => 'boolean',
        'permite_pickup' => 'boolean',
        'permite_mesa_qr' => 'boolean',
        // (Casts de zona eliminados)
    ];

    protected $appends = ['logo_url'];

    public function getLogoUrlAttribute(): string
    {
        // Si el logo existe Y NO es el default, usa la URL de storage
        if ($this->logo && $this->logo !== 'default.png') {
            return Storage::disk('public')->url($this->logo);
        }
        
        return Storage::disk('public')->url('menu_images/default.png');
    }

    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_negocio')
            ->withPivot('puntos', 'pedidos_completados', 'nivel')
            ->withTimestamps();
    }
}