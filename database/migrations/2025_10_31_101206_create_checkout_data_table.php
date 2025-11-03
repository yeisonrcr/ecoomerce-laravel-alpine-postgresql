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
        Schema::create('checkout_data', function (Blueprint $table) {
            $table->id(); // bigint, primary key, autoincrement
            
            // Usamos constrained() para la llave foránea
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            $table->string('telefono', 8); // not null
            $table->decimal('ultima_ubicacion_lat', 10, 8)->nullable();
            $table->decimal('ultima_ubicacion_long', 11, 8)->nullable();
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('checkout_data');
    }
};