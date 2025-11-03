<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Índice en checkout_data (Guía: users.telefono)
        Schema::table('checkout_data', function (Blueprint $table) {
            $table->index('telefono'); // Búsquedas frecuentes por teléfono
        });

        // Índices en pedidos (Guía: pedidos)
        Schema::table('pedidos', function (Blueprint $table) {
            // Índice compuesto para el Kanban
            $table->index(['negocio_id', 'estado']); 
            $table->index('user_id'); // Historial del cliente
            $table->index('created_at'); // Ordenamiento temporal
        });

        // Índices en pedido_items (Guía: pedido_items)
        Schema::table('pedido_items', function (Blueprint $table) {
            $table->index('pedido_id'); // Join frecuente
            $table->index('menu_item_id'); // Reportes de productos
        });

        // Índices en menu_items (Guía: menu_items)
        Schema::table('menu_items', function (Blueprint $table) {
            $table->index('negocio_id'); // Filtro de menú
            $table->index('disponible'); // Filtro de productos activos
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Hacemos el reverso en el orden opuesto
        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropIndex(['negocio_id']);
            $table->dropIndex(['disponible']);
        });

        Schema::table('pedido_items', function (Blueprint $table) {
            $table->dropIndex(['pedido_id']);
            $table->dropIndex(['menu_item_id']);
        });

        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropIndex(['negocio_id', 'estado']);
            $table->dropIndex(['user_id']);
            $table->dropIndex(['created_at']);
        });
        
        Schema::table('checkout_data', function (Blueprint $table) {
            $table->dropIndex(['telefono']);
        });
    }
};