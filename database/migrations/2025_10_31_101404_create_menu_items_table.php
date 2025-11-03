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
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id(); // bigint, primary key, autoincrement
            
            // Llave foránea a negocios
            $table->foreignId('negocio_id')->constrained('negocios')->onDelete('cascade');
            
            $table->string('nombre', 255); // not null
            $table->text('descripcion')->nullable();
            $table->decimal('precio', 10, 2); // not null
            $table->string('imagen', 255)->default('default.png');
            $table->string('categoria', 100)->nullable();
            $table->boolean('disponible')->default(true);
            $table->integer('version')->default(1);
            
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};