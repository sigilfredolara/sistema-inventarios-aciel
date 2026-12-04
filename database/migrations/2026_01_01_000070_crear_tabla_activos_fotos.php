<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activos_fotos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_activo')->constrained('activos')->cascadeOnDelete();
            $table->string('nombre_original', 200);
            $table->string('nombre_archivo', 200);
            $table->string('ruta', 500);
            $table->string('descripcion', 200)->nullable();
            $table->boolean('es_principal')->default(false);
            $table->foreignId('id_usuario_subio')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->timestamps();

            $table->index(['id_activo', 'es_principal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activos_fotos');
    }
};
