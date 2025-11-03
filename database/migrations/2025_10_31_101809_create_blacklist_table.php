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
        Schema::create('blacklist', function (Blueprint $table) {
            $table->id(); // bigint, primary key, autoincrement
            
            // Llaves foráneas
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Puede ser un bloqueo global (negocio_id=null) o específico
            $table->foreignId('negocio_id')->nullable()->constrained('negocios')->onDelete('cascade');
            
            $table->text('motivo'); // not null
            $table->enum('tipo', ['automatico', 'manual', 'global']); // not null
            $table->boolean('reversible')->default(true);
            
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blacklist');
    }
};