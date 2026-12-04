<?php

namespace Database\Seeders;

use App\Enums\Perfil;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class UsuarioDemoSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            ['sam_account_name' => 'admin', 'nombre_completo' => 'Administrador Local', 'email' => 'admin@aciel.local', 'id_perfil' => Perfil::Administrador->value],
            ['sam_account_name' => 'operador', 'nombre_completo' => 'Operador Local', 'email' => 'operador@aciel.local', 'id_perfil' => Perfil::Operador->value],
            ['sam_account_name' => 'consulta', 'nombre_completo' => 'Consulta Local', 'email' => 'consulta@aciel.local', 'id_perfil' => Perfil::Consulta->value],
        ];

        foreach ($usuarios as $datos) {
            Usuario::updateOrCreate(
                ['sam_account_name' => $datos['sam_account_name']],
                $datos + ['activo' => true, 'password' => 'admin123']
            );
        }
    }
}
