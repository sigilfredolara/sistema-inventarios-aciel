<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Cargo;
use App\Models\Proyecto;
use App\Models\Sede;
use App\Models\Tecnico;
use Illuminate\Database\Seeder;

class CatalogoDemoSeeder extends Seeder
{
    public function run(): void
    {
        $areas = ['Administración', 'Contabilidad', 'Operaciones', 'Tecnología'];
        foreach ($areas as $nombre) {
            Area::firstOrCreate(['nombre' => $nombre], ['activo' => true]);
        }

        $cargos = ['Analista', 'Asistente', 'Coordinador', 'Gerente', 'Técnico'];
        foreach ($cargos as $nombre) {
            Cargo::firstOrCreate(['nombre' => $nombre], ['activo' => true]);
        }

        $sedes = [
            ['nombre' => 'Sede Principal', 'direccion' => 'Bogotá D.C.'],
            ['nombre' => 'Sede Norte', 'direccion' => 'Bogotá D.C.'],
        ];
        foreach ($sedes as $sede) {
            Sede::firstOrCreate(['nombre' => $sede['nombre']], $sede + ['activo' => true]);
        }

        $proyectos = ['Operación ACIEL', 'Transformación Digital', 'Soporte Interno'];
        foreach ($proyectos as $nombre) {
            Proyecto::firstOrCreate(['nombre' => $nombre], ['activo' => true]);
        }

        $tecnicos = [
            ['nombre_completo' => 'Carlos Ramírez', 'documento' => '80111222', 'email' => 'carlos.ramirez@aciel.com.co', 'empresa' => 'ACIEL'],
            ['nombre_completo' => 'Laura Gómez', 'documento' => '52999888', 'email' => 'laura.gomez@aciel.com.co', 'empresa' => 'Soporte externo'],
        ];
        foreach ($tecnicos as $tecnico) {
            Tecnico::firstOrCreate(
                ['documento' => $tecnico['documento']],
                $tecnico + ['activo' => true]
            );
        }
    }
}
