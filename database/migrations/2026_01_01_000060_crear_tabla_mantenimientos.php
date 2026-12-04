<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mantenimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_activo')->constrained('activos')->restrictOnDelete();
            $table->foreignId('id_tecnico')->nullable()->constrained('tecnicos')->nullOnDelete();
            $table->string('tipo', 50)->default('Preventivo');
            $table->text('descripcion')->nullable();
            $table->date('fecha_programada')->nullable();
            $table->date('fecha_realizacion')->nullable();
            $table->decimal('costo', 18, 2)->nullable();
            $table->string('proveedor', 200)->nullable();
            $table->string('estado', 20)->default('Pendiente')->index();
            $table->foreignId('id_usuario_registra')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->timestamps();

            $table->index(['id_activo', 'estado']);
            $table->index('fecha_programada');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mantenimientos');
    }
};
