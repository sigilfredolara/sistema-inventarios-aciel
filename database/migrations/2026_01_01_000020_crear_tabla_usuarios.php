<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('sam_account_name', 100)->unique();
            $table->string('nombre_completo', 200)->nullable();
            $table->string('email', 200)->nullable()->unique();
            $table->foreignId('id_perfil')
                ->nullable()
                ->constrained('perfiles')
                ->nullOnDelete();
            $table->string('grupo_ad', 200)->nullable();
            $table->timestamp('ultimo_acceso')->nullable();
            $table->boolean('activo')->default(true);
            // Solo se usa para el acceso local de desarrollo; con LDAP no se valida.
            $table->string('password')->nullable();
            $table->rememberToken();
            $table->timestamps();

            $table->index(['activo', 'id_perfil']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
