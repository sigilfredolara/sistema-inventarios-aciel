<?php

namespace Database\Seeders;

use App\Enums\Perfil;
use App\Models\Perfil as PerfilModelo;
use Illuminate\Database\Seeder;

class PerfilSeeder extends Seeder
{
    public function run(): void
    {
        $perfiles = [
            Perfil::Administrador->value => 'Control total del sistema',
            Perfil::Operador->value => 'Gestión de activos, empleados y movimientos',
            Perfil::Consulta->value => 'Solo lectura',
        ];

        foreach ($perfiles as $id => $descripcion) {
            PerfilModelo::updateOrCreate(
                ['id' => $id],
                ['nombre' => Perfil::from($id)->etiqueta(), 'descripcion' => $descripcion]
            );
        }
    }
}
