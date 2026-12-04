<?php

namespace App\Http\Controllers;

use App\Enums\EstadoActivo;
use App\Models\Activo;
use App\Models\ActivoFoto;
use App\Models\Empleado;
use App\Models\Sede;
use App\Models\TipoActivo;
use App\Services\AuditoriaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controlador del modulo de activos (CRUD, fotografias y auditoria).
 *
 * <p>Gestiona el listado con filtros, alta, consulta, edicion, baja logica
 * y gestion de fotografias de los activos, aplicando validacion, control
 * de acceso por perfil (middleware) y registro de auditoria. Las operaciones
 * de escritura son POST/PUT/DELETE y las de consulta GET.</p>
 */
class ActivoController extends Controller
{
    /** Lista activos activos con busqueda, filtros por estado/tipo/sede y paginacion. */
    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->query('buscar', ''));
        $estado = (string) $request->query('estado', '');
        $idTipo = $request->integer('id_tipo') ?: null;
        $idSede = $request->integer('id_sede') ?: null;

        $activos = Activo::with(['tipo', 'empleadoAsignado.sede'])
            ->where('activo', true)
            ->buscar($busqueda)
            ->when($estado !== '', fn ($q) => $q->where('estado', $estado))
            ->when($idTipo, fn ($q) => $q->where('id_tipo', $idTipo))
            ->when($idSede, fn ($q) => $q->whereHas(
                'empleadoAsignado',
                fn ($empleado) => $empleado->where('id_sede', $idSede)
            ))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('activos.index', [
            'activos' => $activos,
            'tipos' => TipoActivo::where('activo', true)->orderBy('nombre')->get(),
            'sedes' => Sede::where('activo', true)->orderBy('nombre')->get(),
            'estados' => EstadoActivo::opciones(),
            'busqueda' => $busqueda,
            'estado' => $estado,
            'idTipo' => $idTipo,
            'idSede' => $idSede,
        ]);
    }

    public function create(): View
    {
        return view('activos.form', $this->datosFormulario(null));
    }

    public function store(Request $request, AuditoriaService $auditoria): RedirectResponse
    {
        $datos = $request->validate($this->reglas(), [], $this->atributos());

        $activo = Activo::create($datos);

        $auditoria->registrar('INSERT', 'activos', $activo->id, [
            'serial' => $activo->serial,
            'numero_placa' => $activo->numero_placa,
            'modelo' => $activo->modelo,
            'marca' => $activo->marca,
        ]);

        return redirect()
            ->route('activos.show', $activo)
            ->with('exito', 'Activo registrado correctamente.');
    }

    public function show(Activo $activo): View
    {
        $activo->load(['tipo', 'empleadoAsignado.area', 'empleadoAsignado.sede', 'fotos']);

        $asignaciones = $activo->asignaciones()
            ->with('empleado')
            ->get()
            ->map(fn ($asignacion) => [
                'tipo' => 'Asignación',
                'color' => 'warning',
                'fecha' => $asignacion->fecha_asignacion,
                'descripcion' => 'Asignado a '.$asignacion->empleado?->nombre_completo,
            ]);

        $devoluciones = $activo->asignaciones()
            ->with('empleado')
            ->whereNotNull('fecha_devolucion')
            ->get()
            ->map(fn ($asignacion) => [
                'tipo' => 'Devolución',
                'color' => 'success',
                'fecha' => $asignacion->fecha_devolucion,
                'descripcion' => 'Devuelto por '.$asignacion->empleado?->nombre_completo,
            ]);

        $mantenimientos = $activo->mantenimientos()
            ->get()
            ->map(fn ($mantenimiento) => [
                'tipo' => 'Mantenimiento',
                'color' => 'info',
                'fecha' => $mantenimiento->fecha_realizacion ?? $mantenimiento->fecha_programada,
                'descripcion' => $mantenimiento->etiquetaTipo().': '.($mantenimiento->descripcion ?: 'Sin detalle'),
            ]);

        $timeline = collect()
            ->merge($asignaciones)
            ->merge($devoluciones)
            ->merge($mantenimientos)
            ->filter(fn ($evento) => $evento['fecha'] !== null)
            ->sortByDesc('fecha')
            ->values();

        return view('activos.show', compact('activo', 'timeline'));
    }

    public function edit(Activo $activo): View
    {
        return view('activos.form', $this->datosFormulario($activo));
    }

    public function update(Request $request, Activo $activo, AuditoriaService $auditoria): RedirectResponse
    {
        $datos = $request->validate($this->reglas($activo), [], $this->atributos());

        $activo->update($datos);

        $auditoria->registrar('UPDATE', 'activos', $activo->id, [
            'serial' => $activo->serial,
            'numero_placa' => $activo->numero_placa,
            'estado' => $activo->etiquetaEstado(),
        ]);

        return redirect()
            ->route('activos.show', $activo)
            ->with('exito', 'Activo actualizado correctamente.');
    }

    public function destroy(Activo $activo, AuditoriaService $auditoria): RedirectResponse
    {
        if ($activo->estado === EstadoActivo::Asignado) {
            return back()->with('error', 'No se puede dar de baja un activo asignado. Registre primero la devolución.');
        }

        $activo->update(['activo' => false, 'estado' => EstadoActivo::Baja->value]);

        $auditoria->registrar('DELETE', 'activos', $activo->id, ['desactivado' => true]);

        return redirect()
            ->route('activos.index')
            ->with('exito', 'Activo dado de baja. El histórico se conserva.');
    }

    public function storeFoto(Request $request, Activo $activo, AuditoriaService $auditoria): RedirectResponse
    {
        $datos = $request->validate([
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'descripcion' => ['nullable', 'string', 'max:200'],
            'es_principal' => ['nullable', 'boolean'],
        ], [], [
            'foto' => 'fotografía',
            'descripcion' => 'descripción',
        ]);

        $archivo = $request->file('foto');
        $carpeta = public_path('uploads/fotos');
        File::ensureDirectoryExists($carpeta);

        $nombreArchivo = Str::uuid()->toString().'.'.strtolower($archivo->getClientOriginalExtension());
        $archivo->move($carpeta, $nombreArchivo);

        $esPrincipal = $request->boolean('es_principal') || ! $activo->fotos()->exists();

        if ($esPrincipal) {
            $activo->fotos()->update(['es_principal' => false]);
        }

        $foto = ActivoFoto::create([
            'id_activo' => $activo->id,
            'nombre_original' => $archivo->getClientOriginalName(),
            'nombre_archivo' => $nombreArchivo,
            'ruta' => 'uploads/fotos/'.$nombreArchivo,
            'descripcion' => $datos['descripcion'] ?? null,
            'es_principal' => $esPrincipal,
            'id_usuario_subio' => $request->user()->id,
        ]);

        $auditoria->registrar('UPLOAD', 'activos_fotos', $foto->id, [
            'id_activo' => $activo->id,
            'archivo' => $foto->nombre_original,
        ]);

        return redirect()
            ->route('activos.show', $activo)
            ->with('exito', 'Fotografía cargada correctamente.');
    }

    public function destroyFoto(Activo $activo, ActivoFoto $foto, AuditoriaService $auditoria): RedirectResponse
    {
        abort_unless($foto->id_activo === $activo->id, 404);

        $ruta = public_path($foto->ruta);

        if (File::exists($ruta)) {
            File::delete($ruta);
        }

        $eraPrincipal = $foto->es_principal;
        $foto->delete();

        if ($eraPrincipal) {
            $siguiente = $activo->fotos()->first();

            if ($siguiente) {
                $siguiente->update(['es_principal' => true]);
            }
        }

        $auditoria->registrar('DELETE', 'activos_fotos', $foto->id, [
            'id_activo' => $activo->id,
            'archivo' => $foto->nombre_original,
        ]);

        return redirect()
            ->route('activos.show', $activo)
            ->with('exito', 'Fotografía eliminada.');
    }

    public function fotoPrincipal(Activo $activo, ActivoFoto $foto, AuditoriaService $auditoria): RedirectResponse
    {
        abort_unless($foto->id_activo === $activo->id, 404);

        $activo->fotos()->update(['es_principal' => false]);
        $foto->update(['es_principal' => true]);

        $auditoria->registrar('UPDATE', 'activos_fotos', $foto->id, [
            'id_activo' => $activo->id,
            'es_principal' => true,
        ]);

        return redirect()
            ->route('activos.show', $activo)
            ->with('exito', 'Fotografía principal actualizada.');
    }

    /** @return array<string, mixed> */
    private function datosFormulario(?Activo $activo): array
    {
        return [
            'activo' => $activo,
            'tipos' => TipoActivo::where('activo', true)->orderBy('nombre')->get(),
            'empleados' => Empleado::where('activo', true)->orderBy('apellidos')->orderBy('nombres')->get(),
            'estados' => EstadoActivo::opciones(),
        ];
    }

    /** @return array<string, array<int, mixed>> */
    private function reglas(?Activo $activo = null): array
    {
        return [
            'numero_placa' => [
                'required',
                'string',
                'max:50',
                Rule::unique('activos', 'numero_placa')
                    ->where(fn ($consulta) => $consulta->where('activo', true))
                    ->ignore($activo?->id),
            ],
            'serial' => [
                'required',
                'string',
                'max:100',
                Rule::unique('activos', 'serial')->ignore($activo?->id),
            ],
            'modelo' => ['nullable', 'string', 'max:100'],
            'marca' => ['nullable', 'string', 'max:100'],
            'id_tipo' => ['required', 'integer', 'exists:tipos_activo,id'],
            'id_empleado_asignado' => ['nullable', 'integer', 'exists:empleados,id'],
            'estado' => ['required', Rule::enum(EstadoActivo::class)],
            'ubicacion_fisica' => ['nullable', 'string', 'max:200'],
            'fecha_compra' => ['nullable', 'date'],
            'fecha_fin_garantia' => ['nullable', 'date', 'after_or_equal:fecha_compra'],
            'valor' => ['nullable', 'numeric', 'min:0'],
            'observaciones' => ['nullable', 'string', 'max:500'],
            'procesador' => ['nullable', 'string', 'max:200'],
            'memoria_ram' => ['nullable', 'string', 'max:100'],
            'disco_duro' => ['nullable', 'string', 'max:200'],
            'sistema_operativo' => ['nullable', 'string', 'max:100'],
            'mac' => ['nullable', 'string', 'max:50'],
            'paquete_office' => ['nullable', 'string', 'max:100'],
            'antivirus' => ['nullable', 'string', 'max:100'],
        ];
    }

    /** @return array<string, string> */
    private function atributos(): array
    {
        return [
            'numero_placa' => 'número de placa',
            'serial' => 'serial',
            'id_tipo' => 'tipo de activo',
            'id_empleado_asignado' => 'empleado asignado',
            'estado' => 'estado',
            'fecha_compra' => 'fecha de compra',
            'fecha_fin_garantia' => 'fecha de fin de garantía',
            'valor' => 'valor',
        ];
    }
}
