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
        Schema::create('pedido_modifications', function (Blueprint $table) {
            $table->id(); // bigint, primary key, autoincrement
            
            // Llave foránea a pedidos
            $table->foreignId('pedido_id')->constrained('pedidos')->onDelete('cascade');
            
            $table->integer('version'); // not null
            $table->json('items'); // not null
            $table->decimal('total', 10, 2); // not null
            $table->enum('modificado_por', ['negocio', 'cliente', 'sistema']); // not null
            $table->text('razon')->nullable();
            $table->timestamp('timestamp'); // not null
            
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedido_modifications');
    }
};