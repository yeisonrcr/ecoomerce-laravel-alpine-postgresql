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
        Schema::create('user_negocio', function (Blueprint $table) {
            $table->id(); // bigint, primary key, autoincrement
            
            // Llaves foráneas
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('negocio_id')->constrained('negocios')->onDelete('cascade');
            
            $table->integer('puntos')->default(0);
            $table->integer('pedidos_completados')->default(0);
            $table->enum('nivel', ['bronce', 'plata', 'oro'])->default('bronce');
            
            $table->timestamps(); // created_at y updated_at

            // Índice Único Compuesto (Paso 0.6)
            // Un usuario solo puede tener un registro de nivel por negocio
            $table->unique(['user_id', 'negocio_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_negocio');
    }
};