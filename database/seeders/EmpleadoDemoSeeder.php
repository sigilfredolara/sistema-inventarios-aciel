<?php

namespace Database\Seeders;

use App\Enums\EstadoActivo;
use App\Models\Activo;
use App\Models\Area;
use App\Models\Cargo;
use App\Models\Empleado;
use App\Models\Proyecto;
use App\Models\Sede;
use App\Models\TipoActivo;
use Illuminate\Database\Seeder;

class EmpleadoDemoSeeder extends Seeder
{
    public function run(): void
    {
        $empleados = [
            ['nombres' => 'Ana María', 'apellidos' => 'Rodríguez', 'documento' => '10101010', 'email' => 'ana.rodriguez@aciel.com.co'],
            ['nombres' => 'Jorge', 'apellidos' => 'Martínez', 'documento' => '20202020', 'email' => 'jorge.martinez@aciel.com.co'],
            ['nombres' => 'Diana', 'apellidos' => 'Cárdenas', 'documento' => '30303030', 'email' => 'diana.cardenas@aciel.com.co'],
            ['nombres' => 'Luis', 'apellidos' => 'Peña', 'documento' => '40404040', 'email' => 'luis.pena@aciel.com.co'],
            ['nombres' => 'Sandra', 'apellidos' => 'Torres', 'documento' => '50505050', 'email' => 'sandra.torres@aciel.com.co'],
        ];

        $areas = Area::orderBy('id')->get();
        $cargos = Cargo::orderBy('id')->get();
        $sedes = Sede::orderBy('id')->get();
        $proyectos = Proyecto::orderBy('id')->get();

        foreach ($empleados as $indice => $empleado) {
            Empleado::firstOrCreate(
                ['documento' => $empleado['documento']],
                $empleado + [
                    'id_area' => $areas->get($indice % max($areas->count(), 1))?->id,
                    'id_cargo' => $cargos->get($indice % max($cargos->count(), 1))?->id,
                    'id_sede' => $sedes->get($indice % max($sedes->count(), 1))?->id,
                    'id_proyecto' => $proyectos->get($indice % max($proyectos->count(), 1))?->id,
                    'activo' => true,
                ]
            );
        }

        $this->crearActivosDemo();
    }

    private function crearActivosDemo(): void
    {
        $tipos = TipoActivo::orderBy('id')->get();
        $empleados = Empleado::orderBy('id')->get();

        $activos = [
            ['numero_placa' => 'ACIEL-0001', 'serial' => 'SN-LAP-0001', 'marca' => 'Lenovo', 'modelo' => 'ThinkPad E14', 'tipo' => 'Laptop', 'estado' => EstadoActivo::Asignado],
            ['numero_placa' => 'ACIEL-0002', 'serial' => 'SN-LAP-0002', 'marca' => 'Dell', 'modelo' => 'Latitude 5440', 'tipo' => 'Laptop', 'estado' => EstadoActivo::Disponible],
            ['numero_placa' => 'ACIEL-0003', 'serial' => 'SN-MON-0003', 'marca' => 'LG', 'modelo' => '24MP400', 'tipo' => 'Monitor', 'estado' => EstadoActivo::Asignado],
            ['numero_placa' => 'ACIEL-0004', 'serial' => 'SN-IMP-0004', 'marca' => 'HP', 'modelo' => 'LaserJet M404', 'tipo' => 'Impresora', 'estado' => EstadoActivo::Mantenimiento],
            ['numero_placa' => 'ACIEL-0005', 'serial' => 'SN-MON-0005', 'marca' => 'Samsung', 'modelo' => 'S24R350', 'tipo' => 'Monitor', 'estado' => EstadoActivo::Disponible],
            ['numero_placa' => 'ACIEL-0006', 'serial' => 'SN-UPS-0006', 'marca' => 'APC', 'modelo' => 'Back-UPS 600', 'tipo' => 'UPS', 'estado' => EstadoActivo::Disponible],
            ['numero_placa' => 'ACIEL-0007', 'serial' => 'SN-TEL-0007', 'marca' => 'Cisco', 'modelo' => 'IP Phone 7841', 'tipo' => 'Teléfono IP', 'estado' => EstadoActivo::Baja],
            ['numero_placa' => 'ACIEL-0008', 'serial' => 'SN-TAB-0008', 'marca' => 'Samsung', 'modelo' => 'Galaxy Tab A8', 'tipo' => 'Tablet', 'estado' => EstadoActivo::Disponible],
        ];

        foreach ($activos as $indice => $datos) {
            $tipo = $tipos->firstWhere('nombre', $datos['tipo']) ?? $tipos->first();
            $empleado = $empleados->get($indice % max($empleados->count(), 1));

            Activo::firstOrCreate(
                ['serial' => $datos['serial']],
                [
                    'numero_placa' => $datos['numero_placa'],
                    'serial' => $datos['serial'],
                    'modelo' => $datos['modelo'],
                    'marca' => $datos['marca'],
                    'id_tipo' => $tipo?->id,
                    'id_empleado_asignado' => $datos['estado'] === EstadoActivo::Asignado ? $empleado?->id : null,
                    'estado' => $datos['estado'],
                    'ubicacion_fisica' => 'Sede Principal',
                    'fecha_compra' => now()->subMonths(10)->toDateString(),
                    'fecha_fin_garantia' => now()->addMonths(2)->toDateString(),
                    'valor' => 2500000,
                    'procesador' => 'Intel Core i5',
                    'memoria_ram' => '16 GB',
                    'disco_duro' => 'SSD 512 GB',
                    'sistema_operativo' => 'Windows 11 Pro',
                    'activo' => true,
                ]
            );
        }
    }
}
