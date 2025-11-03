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
        Schema::create('menu_items_history', function (Blueprint $table) {
            $table->id(); // bigint, primary key, autoincrement
            
            // Llave foránea a menu_items
            $table->foreignId('menu_item_id')->constrained('menu_items')->onDelete('cascade');
            
            $table->integer('version'); // not null
            $table->string('nombre', 255); // not null
            $table->decimal('precio', 10, 2); // not null
            $table->text('descripcion')->nullable();
            $table->string('imagen', 255)->nullable();
            $table->timestamp('valid_from'); // not null
            $table->timestamp('valid_until')->nullable();
            
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_items_history');
    }
};