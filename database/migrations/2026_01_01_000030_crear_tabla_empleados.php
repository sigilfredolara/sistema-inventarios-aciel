<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empleados', function (Blueprint $table) {
            $table->id();
            $table->string('nombres', 150);
            $table->string('apellidos', 150);
            $table->string('documento', 50)->unique();
            $table->foreignId('id_area')->nullable()->constrained('areas')->nullOnDelete();
            $table->foreignId('id_cargo')->nullable()->constrained('cargos')->nullOnDelete();
            $table->foreignId('id_sede')->nullable()->constrained('sedes')->nullOnDelete();
            $table->foreignId('id_proyecto')->nullable()->constrained('proyectos')->nullOnDelete();
            $table->string('email', 200)->nullable();
            $table->string('telefono', 50)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->index(['apellidos', 'nombres']);
            $table->index('activo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};
