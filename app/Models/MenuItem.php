<?php

namespace App\Models;

use App\Models\Scopes\NegocioScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MenuItem extends Model
{
    use HasFactory;

    protected $table = 'menu_items';

    protected $fillable = [
        'negocio_id',
        'nombre',
        'descripcion',
        'precio',
        'imagen',
        'categoria',
        'disponible',
        'version',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'disponible' => 'boolean',
    ];

    protected $appends = ['imagen_url'];

    public function negocio()
    {
        return $this->belongsTo(Negocio::class);
    }

    public function history()
    {
        return $this->hasMany(MenuItemHistory::class);
    }

    public function pedidoItems()
    {
        return $this->hasMany(PedidoItem::class);
    }

    /**
     * ACCESOR (Attributo Mágico)
     * Devuelve la URL pública completa de la imagen.
     * (CORREGIDO)
     */
    public function getImagenUrlAttribute(): string
    {
        // --- ¡ESTA ES LA LÓGICA CORREGIDA! ---
        // Si el campo 'imagen' tiene CUALQUIER valor (incluyendo 'menu_images/default.png')
        if ($this->imagen) {
            // Genera la URL pública para esa imagen.
            // Ej: /storage/menu_images/default.png o /storage/menu_images/pizza.jpg
            return Storage::disk('public')->url($this->imagen);
        }
        // --- FIN DE LA CORRECCIÓN ---

        // Si el campo 'imagen' es null, muestra un placeholder.
        return 'https://via.placeholder.com/150/0f1419/2d3748?text=Sin+Imagen';
    }
}