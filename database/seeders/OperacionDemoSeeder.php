<?php

namespace Database\Seeders;

use App\Enums\EstadoActivo;
use App\Enums\EstadoMantenimiento;
use App\Enums\TipoMantenimiento;
use App\Models\Activo;
use App\Models\Asignacion;
use App\Models\Empleado;
use App\Models\Mantenimiento;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class OperacionDemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Usuario::where('sam_account_name', 'admin')->first();
        $activos = Activo::orderBy('id')->get();
        $empleados = Empleado::orderBy('id')->get();

        if ($activos->isEmpty() || $empleados->isEmpty()) {
            return;
        }

        // Asignaciones vigentes para los activos marcados como asignados.
        $asignados = $activos->filter(fn (Activo $activo) => $activo->estado === EstadoActivo::Asignado);

        foreach ($asignados->values() as $indice => $activo) {
            if ($activo->id_empleado_asignado === null) {
                continue;
            }

            Asignacion::firstOrCreate(
                [
                    'id_activo' => $activo->id,
                    'fecha_devolucion' => null,
                ],
                [
                    'id_empleado' => $activo->id_empleado_asignado,
                    'fecha_asignacion' => now()->subDays(45 + $indice * 5)->startOfDay(),
                    'motivo' => 'Asignación de equipo para labores operativas.',
                    'id_usuario_asigna' => $admin?->id,
                ]
            );
        }

        // Una asignación histórica ya devuelta, para mostrar el historial.
        $disponible = $activos->first(fn (Activo $activo) => $activo->estado === EstadoActivo::Disponible);
        $empleado = $empleados->first();

        if ($disponible && $empleado) {
            Asignacion::firstOrCreate(
                [
                    'id_activo' => $disponible->id,
                    'fecha_asignacion' => now()->subDays(90)->startOfDay(),
                ],
                [
                    'id_empleado' => $empleado->id,
                    'fecha_devolucion' => now()->subDays(60)->startOfDay(),
                    'motivo' => 'Asignación temporal. Devolución: reemplazo por equipo nuevo.',
                    'id_usuario_asigna' => $admin?->id,
                    'id_usuario_recibe' => $admin?->id,
                ]
            );
        }

        // Mantenimiento pendiente para los activos que están en mantenimiento.
        $enMantenimiento = $activos->filter(fn (Activo $activo) => $activo->estado === EstadoActivo::Mantenimiento);

        foreach ($enMantenimiento as $activo) {
            Mantenimiento::firstOrCreate(
                [
                    'id_activo' => $activo->id,
                    'estado' => EstadoMantenimiento::Pendiente->value,
                ],
                [
                    'tipo' => TipoMantenimiento::Preventivo->value,
                    'descripcion' => 'Revisión general, limpieza y cambio de consumibles.',
                    'fecha_programada' => now()->addDays(12)->startOfDay(),
                    'proveedor' => 'Servicio Técnico Autorizado',
                    'id_usuario_registra' => $admin?->id,
                ]
            );
        }

        // Un mantenimiento histórico completado.
        $laptop = $activos->first(fn (Activo $activo) => $activo->estado === EstadoActivo::Disponible
            && $activo->tipo?->nombre === 'Laptop');

        if ($laptop) {
            Mantenimiento::firstOrCreate(
                [
                    'id_activo' => $laptop->id,
                    'estado' => EstadoMantenimiento::Completado->value,
                ],
                [
                    'tipo' => TipoMantenimiento::Preventivo->value,
                    'descripcion' => 'Mantenimiento preventivo anual.',
                    'fecha_programada' => now()->subMonths(2)->startOfDay(),
                    'fecha_realizacion' => now()->subMonths(2)->addDays(2)->startOfDay(),
                    'costo' => 180000,
                    'proveedor' => 'Servicio Técnico Autorizado',
                    'id_usuario_registra' => $admin?->id,
                ]
            );
        }
    }
}
