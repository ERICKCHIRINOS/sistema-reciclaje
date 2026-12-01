<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
    {
        Schema::create('operacion_material', function (Blueprint $table) {
            $table->id();
            $table->foreignId('operacion_id')
                  ->constrained('operaciones')
                  ->cascadeOnDelete();
            $table->foreignId('material_id')
                  ->constrained('materiales')
                  ->restrictOnDelete();
            $table->decimal('cantidad_kg', 10, 2);
            $table->decimal('precio_unitario', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->unique(['operacion_id', 'material_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operacion_material');
    }
};
