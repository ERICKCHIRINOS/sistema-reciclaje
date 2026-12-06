<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->nullable()
                ->unique()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('nombre', 150);
            $table->string('tipo_cliente', 50); //Persona o Empresa
            $table->string('identidad', 50)->nullable();
            $table->string('telefono', 30);
            $table->string('correo_electronico', 150);
            $table->text('direccion');
            $table->string('nombre_empresa', 150)->nullable();
            $table->boolean('estado')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
