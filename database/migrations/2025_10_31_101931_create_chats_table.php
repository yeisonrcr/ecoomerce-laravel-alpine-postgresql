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
        Schema::create('chats', function (Blueprint $table) {
            $table->id(); // bigint, primary key, autoincrement
            
            // Llave foránea. Solo un chat por pedido.
            $table->foreignId('pedido_id')->unique()->constrained('pedidos')->onDelete('cascade');
            
            $table->json('mensajes')->default('[]'); // not null
            $table->boolean('cerrado')->default(false);
            $table->timestamp('tiempo_ultimo_mensaje')->nullable();
            
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chats');
    }
};