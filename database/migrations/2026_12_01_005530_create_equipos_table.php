<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->string('categoria', 100);
            $table->text('descripcion');
            $table->string('codigo', 100)->unique();
            $table->integer('cantidad_total');
            $table->integer('cantidad_disponible');
            $table->date('fecha_adquisicion')->nullable();
            $table->string('estado', 50)->default('Activo'); //Activo, En mantenimiento, Fuera de servicio
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};
