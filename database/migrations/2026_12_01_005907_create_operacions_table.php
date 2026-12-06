<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')
                ->constrained('clientes')
                ->restrictOnDelete();
            $table->foreignId('paquete_id')
                ->nullable()
                ->constrained('paquetes')
                ->nullOnDelete();
            $table->foreignId('empleado_id')
                ->nullable()
                ->constrained('empleados')
                ->nullOnDelete();
            $table->string('numero_operacion', 100)->unique();
            $table->date('fecha_solicitud');
            $table->date('fecha_recoleccion')->nullable();
            $table->text('ubicacion');
            $table->string('tipo_operacion', 50); //Recolección, Clasificación, Transporte, Procesamiento, Gestión integral
            $table->text('descripcion');
            $table->decimal('presupuesto_total', 10, 2)->default(0);
            $table->string('estado', 50)->default('Pendiente'); //Pendiente, Programada, En proceso, Finalizada, Cancelada
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operaciones');
    }
};
