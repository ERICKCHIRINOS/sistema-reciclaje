<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paquete_material', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paquete_id')
                  ->constrained('paquetes')
                  ->cascadeOnDelete();
            $table->foreignId('material_id')
                  ->constrained('materiales')
                  ->cascadeOnDelete();
            $table->unique(['paquete_id', 'material_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paquete_material');
    }
};
