<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asignaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_activo')->constrained('activos')->restrictOnDelete();
            $table->foreignId('id_empleado')->constrained('empleados')->restrictOnDelete();
            $table->dateTime('fecha_asignacion')->useCurrent();
            $table->dateTime('fecha_devolucion')->nullable();
            $table->string('motivo', 500)->nullable();
            $table->foreignId('id_usuario_asigna')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->foreignId('id_usuario_recibe')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->timestamps();

            $table->index(['id_activo', 'fecha_devolucion']);
            $table->index(['id_empleado', 'fecha_devolucion']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asignaciones');
    }
};
