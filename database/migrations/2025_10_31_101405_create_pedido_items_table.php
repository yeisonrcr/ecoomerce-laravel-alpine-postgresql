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
        Schema::create('pedido_items', function (Blueprint $table) {
            $table->id(); // bigint, primary key, autoincrement
            
            // Llave foránea a pedidos
            $table->foreignId('pedido_id')->constrained('pedidos')->onDelete('cascade');
            
            // Llave foránea a menu_items. La ponemos en 'set null'
            // por si el item del menú es borrado, no perdamos el historial del pedido.
            $table->foreignId('menu_item_id')->nullable()->constrained('menu_items')->onDelete('set null');
            
            $table->string('nombre_snapshot', 255); // not null
            $table->decimal('precio_snapshot', 10, 2); // not null
            $table->integer('cantidad'); // not null
            $table->decimal('subtotal', 10, 2); // not null
            
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedido_items');
    }
};