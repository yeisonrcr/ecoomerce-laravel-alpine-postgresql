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
        Schema::create('negocios', function (Blueprint $table) {
            $table->id(); // bigint, primary key, autoincrement
            $table->string('nombre', 255); // not null
            $table->string('slug', 100)->unique(); // not null
            $table->string('dominio_personalizado', 255)->unique()->nullable();
            $table->string('logo', 255)->default('default.png');
            
            // Zona de entrega
            $table->decimal('zona_entrega_lat_min', 10, 8)->nullable();
            $table->decimal('zona_entrega_lat_max', 10, 8)->nullable();
            $table->decimal('zona_entrega_long_min', 11, 8)->nullable();
            $table->decimal('zona_entrega_long_max', 11, 8)->nullable();

            $table->time('horario_apertura'); // not null
            $table->time('horario_cierre'); // not null
            
            $table->json('metodos_pago'); // not null
            
            $table->integer('alerta_pedidos_activos')->default(20);

            // Módulos
            $table->boolean('permite_delivery')->default(true);
            $table->boolean('permite_pickup')->default(false);
            $table->boolean('permite_mesa_qr')->default(false);

            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('negocios');
    }
};