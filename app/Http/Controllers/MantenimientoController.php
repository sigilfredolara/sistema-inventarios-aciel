<?php

namespace App\Http\Controllers;

use App\Enums\EstadoActivo;
use App\Enums\EstadoMantenimiento;
use App\Enums\TipoMantenimiento;
use App\Models\Activo;
use App\Models\Mantenimiento;
use App\Models\Tecnico;
use App\Services\AuditoriaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MantenimientoController extends Controller
{
    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->query('buscar', ''));
        $filtro = (string) $request->query('filtro', 'todos');

        $mantenimientos = Mantenimiento::with(['activo.tipo', 'tecnico', 'usuarioRegistra'])
            ->when($busqueda !== '', function ($consulta) use ($busqueda) {
                $texto = "%{$busqueda}%";

                $consulta->where(function ($filtro) use ($texto) {
                    $filtro->whereHas('activo', fn ($activo) => $activo->where('serial', 'like', $texto))
                        ->orWhere('proveedor', 'like', $texto)
                        ->orWhere('descripcion', 'like', $texto);
                });
            })
            ->when($filtro === 'activos', fn ($q) => $q->where('estado', '!=', EstadoMantenimiento::Completado->value))
            ->when($filtro === 'completados', fn ($q) => $q->where('estado', EstadoMantenimiento::Completado->value))
            ->when($filtro === 'vencidos', fn ($q) => $q
                ->whereDate('fecha_programada', '<', now()->toDateString())
                ->where('estado', '!=', EstadoMantenimiento::Completado->value))
            ->when($filtro === 'proximos', fn ($q) => $q
                ->whereBetween('fecha_programada', [now()->toDateString(), now()->addDays(30)->toDateString()]))
            ->orderByDesc('fecha_programada')
            ->paginate(20)
            ->withQueryString();

        $alertas = Activo::with('tipo')
            ->where('activo', true)
            ->whereNotNull('fecha_fin_garantia')
            ->whereBetween('fecha_fin_garantia', [now()->toDateString(), now()->addMonths(2)->toDateString()])
            ->orderBy('fecha_fin_garantia')
            ->get();

        return view('mantenimientos.index', [
            'mantenimientos' => $mantenimientos,
            'alertas' => $alertas,
            'busqueda' => $busqueda,
            'filtro' => $filtro,
        ]);
    }

    public function create(): View
    {
        return view('mantenimientos.form', [
            'mantenimiento' => null,
            'activos' => Activo::with('tipo')->where('activo', true)->orderBy('serial')->get(),
            'tecnicos' => Tecnico::where('activo', true)->orderBy('nombre_completo')->get(),
            'tipos' => TipoMantenimiento::opciones(),
            'estados' => EstadoMantenimiento::opciones(),
        ]);
    }

    public function store(Request $request, AuditoriaService $auditoria): RedirectResponse
    {
        $datos = $request->validate($this->reglas(), [], $this->atributos());

        $mantenimiento = DB::transaction(function () use ($datos, $request) {
            $mantenimiento = Mantenimiento::create($datos + [
                'id_usuario_registra' => $request->user()->id,
            ]);

            $activo = Activo::whereKey($datos['id_activo'])->lockForUpdate()->firstOrFail();

            if ($datos['estado'] !== EstadoMantenimiento::Completado->value) {
                if ($activo->estado === EstadoActivo::Disponible) {
                    $activo->update(['estado' => EstadoActivo::Mantenimiento->value]);
                }
            } elseif (empty($datos['fecha_realizacion'])) {
                $mantenimiento->update(['fecha_realizacion' => now()->toDateString()]);
            }

            return $mantenimiento;
        });

        $auditoria->registrar('MAINT', 'mantenimientos', $mantenimiento->id, [
            'id_activo' => $mantenimiento->id_activo,
            'tipo' => $mantenimiento->etiquetaTipo(),
            'fecha_programada' => $mantenimiento->fecha_programada?->toDateString(),
        ]);

        return redirect()
            ->route('mantenimientos.index')
            ->with('exito', 'Mantenimiento registrado correctamente.');
    }

    public function realizarForm(Mantenimiento $mantenimiento): View
    {
        $mantenimiento->load(['activo.tipo', 'tecnico']);

        return view('mantenimientos.realizar', compact('mantenimiento'));
    }

    public function realizar(Request $request, Mantenimiento $mantenimiento, AuditoriaService $auditoria): RedirectResponse
    {
        $datos = $request->validate([
            'fecha_realizacion' => ['nullable', 'date'],
            'costo' => ['nullable', 'numeric', 'min:0'],
            'descripcion' => ['nullable', 'string'],
            'estado_final' => ['required', 'in:Disponible,Asignado,De baja'],
        ], [], [
            'fecha_realizacion' => 'fecha de realización',
            'costo' => 'costo',
            'descripcion' => 'descripción',
            'estado_final' => 'estado final del activo',
        ]);

        DB::transaction(function () use ($mantenimiento, $datos) {
            $activo = Activo::whereKey($mantenimiento->id_activo)->lockForUpdate()->firstOrFail();

            $mantenimiento->update([
                'fecha_realizacion' => $datos['fecha_realizacion'] ?? now()->toDateString(),
                'costo' => $datos['costo'] ?? null,
                'descripcion' => $datos['descripcion'] ?? $mantenimiento->descripcion,
                'estado' => EstadoMantenimiento::Completado->value,
            ]);

            $cambios = ['estado' => $datos['estado_final']];

            if ($datos['estado_final'] === EstadoActivo::Disponible->value
                || $datos['estado_final'] === EstadoActivo::Baja->value) {
                $cambios['id_empleado_asignado'] = null;
            }

            $activo->update($cambios);
        });

        $auditoria->registrar('MAINT_DONE', 'mantenimientos', $mantenimiento->id, [
            'id_activo' => $mantenimiento->id_activo,
            'estado_final' => $datos['estado_final'],
        ]);

        return redirect()
            ->route('mantenimientos.index')
            ->with('exito', 'Mantenimiento completado correctamente.');
    }

    public function completar(Mantenimiento $mantenimiento, AuditoriaService $auditoria): RedirectResponse
    {
        DB::transaction(function () use ($mantenimiento) {
            $activo = Activo::whereKey($mantenimiento->id_activo)->lockForUpdate()->firstOrFail();

            $mantenimiento->update([
                'estado' => EstadoMantenimiento::Completado->value,
                'fecha_realizacion' => now()->toDateString(),
            ]);

            $activo->update([
                'estado' => $activo->id_empleado_asignado
                    ? EstadoActivo::Asignado->value
                    : EstadoActivo::Disponible->value,
            ]);
        });

        $auditoria->registrar('MAINT_DONE', 'mantenimientos', $mantenimiento->id, ['completado' => true]);

        return redirect()
            ->route('mantenimientos.index')
            ->with('exito', 'Mantenimiento marcado como completado.');
    }

    /** @return array<string, array<int, mixed>> */
    private function reglas(): array
    {
        return [
            'id_activo' => ['required', 'integer', 'exists:activos,id'],
            'id_tecnico' => ['nullable', 'integer', 'exists:tecnicos,id'],
            'tipo' => ['required', Rule::enum(TipoMantenimiento::class)],
            'descripcion' => ['nullable', 'string'],
            'fecha_programada' => ['nullable', 'date'],
            'fecha_realizacion' => ['nullable', 'date', 'after_or_equal:fecha_programada'],
            'costo' => ['nullable', 'numeric', 'min:0'],
            'proveedor' => ['nullable', 'string', 'max:200'],
            'estado' => ['required', Rule::enum(EstadoMantenimiento::class)],
        ];
    }

    /** @return array<string, string> */
    private function atributos(): array
    {
        return [
            'id_activo' => 'activo',
            'id_tecnico' => 'técnico',
            'tipo' => 'tipo de mantenimiento',
            'fecha_programada' => 'fecha programada',
            'fecha_realizacion' => 'fecha de realización',
            'costo' => 'costo',
            'estado' => 'estado',
        ];
    }
}
