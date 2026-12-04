<?php

namespace App\Http\Controllers;

use App\Enums\EstadoActivo;
use App\Models\Activo;
use App\Models\Asignacion;
use App\Models\Empleado;
use App\Services\AuditoriaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AsignacionController extends Controller
{
    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->query('buscar', ''));

        $asignaciones = Asignacion::with(['activo.tipo', 'empleado', 'usuarioAsigna'])
            ->when($busqueda !== '', function ($consulta) use ($busqueda) {
                $consulta->where(function ($filtro) use ($busqueda) {
                    $texto = "%{$busqueda}%";

                    $filtro->whereHas('activo', fn ($activo) => $activo
                        ->where('serial', 'like', $texto)
                        ->orWhere('numero_placa', 'like', $texto))
                        ->orWhereHas('empleado', fn ($empleado) => $empleado
                            ->where('documento', 'like', $texto)
                            ->orWhere('nombres', 'like', $texto)
                            ->orWhere('apellidos', 'like', $texto));
                });
            })
            ->latest('fecha_asignacion')
            ->paginate(20)
            ->withQueryString();

        return view('asignaciones.index', [
            'asignaciones' => $asignaciones,
            'busqueda' => $busqueda,
        ]);
    }

    public function create(): View
    {
        $activos = Activo::with('tipo')
            ->where('activo', true)
            ->where('estado', EstadoActivo::Disponible->value)
            ->orderBy('serial')
            ->get();

        $empleados = Empleado::where('activo', true)
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->get();

        return view('asignaciones.form', compact('activos', 'empleados'));
    }

    public function store(Request $request, AuditoriaService $auditoria): RedirectResponse
    {
        $datos = $request->validate([
            'id_activo' => ['required', 'integer', 'exists:activos,id'],
            'id_empleado' => ['required', 'integer', 'exists:empleados,id'],
            'motivo' => ['nullable', 'string', 'max:500'],
        ], [], [
            'id_activo' => 'activo',
            'id_empleado' => 'empleado',
            'motivo' => 'motivo',
        ]);

        $asignacion = DB::transaction(function () use ($datos, $request) {
            $activo = Activo::whereKey($datos['id_activo'])->lockForUpdate()->firstOrFail();

            if ($activo->estado !== EstadoActivo::Disponible) {
                return null;
            }

            $asignacion = Asignacion::create([
                'id_activo' => $activo->id,
                'id_empleado' => $datos['id_empleado'],
                'fecha_asignacion' => now(),
                'motivo' => $datos['motivo'] ?? null,
                'id_usuario_asigna' => $request->user()->id,
            ]);

            $activo->update([
                'estado' => EstadoActivo::Asignado->value,
                'id_empleado_asignado' => $datos['id_empleado'],
            ]);

            return $asignacion;
        });

        if (! $asignacion) {
            return back()
                ->withInput()
                ->with('error', 'El activo ya no está disponible. Actualice la lista e intente de nuevo.');
        }

        $auditoria->registrar('ASSIGN', 'asignaciones', $asignacion->id, [
            'id_activo' => $asignacion->id_activo,
            'id_empleado' => $asignacion->id_empleado,
            'motivo' => $asignacion->motivo,
        ]);

        return redirect()
            ->route('asignaciones.index')
            ->with('exito', 'Asignación registrada correctamente.');
    }

    public function devolverForm(Asignacion $asignacion): View
    {
        abort_unless($asignacion->fecha_devolucion === null, 404);

        $asignacion->load(['activo.tipo', 'empleado']);

        return view('asignaciones.devolver', compact('asignacion'));
    }

    public function devolver(Request $request, Asignacion $asignacion, AuditoriaService $auditoria): RedirectResponse
    {
        abort_unless($asignacion->fecha_devolucion === null, 404);

        $datos = $request->validate([
            'motivo' => ['nullable', 'string', 'max:500'],
            'estado_final' => ['required', 'in:Disponible,Mantenimiento,De baja'],
        ], [], [
            'motivo' => 'motivo de la devolución',
            'estado_final' => 'estado final del activo',
        ]);

        DB::transaction(function () use ($asignacion, $datos, $request) {
            $activo = Activo::whereKey($asignacion->id_activo)->lockForUpdate()->firstOrFail();

            $motivo = $asignacion->motivo;

            if (! empty($datos['motivo'])) {
                $motivo = trim(($motivo ? $motivo.' | ' : '').'Devolución: '.$datos['motivo']);
            }

            $asignacion->update([
                'fecha_devolucion' => now(),
                'motivo' => $motivo,
                'id_usuario_recibe' => $request->user()->id,
            ]);

            $activo->update([
                'estado' => $datos['estado_final'],
                'id_empleado_asignado' => null,
            ]);
        });

        $auditoria->registrar('RETURN', 'asignaciones', $asignacion->id, [
            'id_activo' => $asignacion->id_activo,
            'id_empleado' => $asignacion->id_empleado,
            'estado_final' => $datos['estado_final'],
        ]);

        return redirect()
            ->route('asignaciones.index')
            ->with('exito', 'Devolución registrada correctamente.');
    }

    public function acta(Asignacion $asignacion): View
    {
        $asignacion->load(['activo.tipo', 'empleado.area', 'empleado.cargo', 'empleado.sede', 'usuarioAsigna']);

        return view('asignaciones.acta', compact('asignacion'));
    }
}
