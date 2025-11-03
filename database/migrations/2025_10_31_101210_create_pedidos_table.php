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
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id(); // bigint, primary key, autoincrement
            
            // La guía pide 'numero' como autoincrement y unique.
            // En PostgreSQL, 'id' ya es autoincrement. Haremos 'numero' unique.
            // Usaremos un 'sequence' o lo asignaremos en el código. Por ahora, lo creamos.
            $table->integer('numero')->unique(); 

            // Llaves foráneas
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('negocio_id')->constrained('negocios')->onDelete('cascade');

            $table->enum('tipo', ['delivery', 'pickup', 'mesa']); // not null
            $table->integer('mesa_numero')->nullable();
            
            $table->enum('estado', [
                'entrante', 
                'preparando', 
                'preparado', 
                'en_camino', 
                'entregado', 
                'cancelado'
            ])->default('entrante');

            $table->decimal('total_original', 10, 2); // not null
            $table->decimal('total_final', 10, 2); // not null
            $table->decimal('descuento_aplicado', 10, 2)->default(0);
            
            $table->enum('nivel_cliente', ['bronce', 'plata', 'oro'])->nullable();
            $table->enum('metodo_pago', ['efectivo', 'sinpe', 'datafono']); // not null

            $table->string('telefono_cliente', 8); // not null
            $table->decimal('ubicacion_lat', 10, 8)->nullable();
            $table->decimal('ubicacion_long', 11, 8)->nullable();
            $table->text('descripcion_ubicacion')->nullable();

            $table->boolean('pedido_grande')->default(false);
            $table->boolean('fue_modificado')->default(false);
            $table->boolean('cancelado_antes_2min')->default(false);

            // Timestamps del flujo
            $table->timestamp('tiempo_entrada'); // not null
            $table->timestamp('tiempo_aceptado')->nullable();
            $table->timestamp('tiempo_preparado')->nullable();
            $table->timestamp('tiempo_en_camino')->nullable();
            $table->timestamp('tiempo_entregado')->nullable();
            
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};