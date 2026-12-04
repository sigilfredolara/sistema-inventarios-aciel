<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activos', function (Blueprint $table) {
            $table->id();
            $table->string('numero_placa', 50)->index();
            $table->string('serial', 100)->unique();
            $table->string('modelo', 100)->nullable();
            $table->string('marca', 100)->nullable();
            $table->foreignId('id_tipo')->constrained('tipos_activo')->restrictOnDelete();
            $table->foreignId('id_empleado_asignado')
                ->nullable()
                ->constrained('empleados')
                ->nullOnDelete();
            $table->string('estado', 20)->default('Disponible')->index();
            $table->string('ubicacion_fisica', 200)->nullable();
            $table->date('fecha_compra')->nullable();
            $table->date('fecha_fin_garantia')->nullable()->index();
            $table->decimal('valor', 18, 2)->nullable();
            $table->string('observaciones', 500)->nullable();
            $table->string('procesador', 200)->nullable();
            $table->string('memoria_ram', 100)->nullable();
            $table->string('disco_duro', 200)->nullable();
            $table->string('sistema_operativo', 100)->nullable();
            $table->string('mac', 50)->nullable();
            $table->string('paquete_office', 100)->nullable();
            $table->string('antivirus', 100)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->index(['activo', 'estado']);
            $table->index(['activo', 'id_tipo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activos');
    }
};
