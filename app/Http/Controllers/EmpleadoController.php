<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Cargo;
use App\Models\Empleado;
use App\Models\Proyecto;
use App\Models\Sede;
use App\Services\AuditoriaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EmpleadoController extends Controller
{
    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->query('buscar', ''));
        $idArea = $request->integer('id_area') ?: null;
        $idCargo = $request->integer('id_cargo') ?: null;
        $idSede = $request->integer('id_sede') ?: null;

        $empleados = Empleado::with(['area', 'cargo', 'sede', 'proyecto'])
            ->where('activo', true)
            ->buscar($busqueda)
            ->when($idArea, fn ($q) => $q->where('id_area', $idArea))
            ->when($idCargo, fn ($q) => $q->where('id_cargo', $idCargo))
            ->when($idSede, fn ($q) => $q->where('id_sede', $idSede))
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->paginate(15)
            ->withQueryString();

        return view('empleados.index', [
            'empleados' => $empleados,
            'areas' => Area::where('activo', true)->orderBy('nombre')->get(),
            'cargos' => Cargo::where('activo', true)->orderBy('nombre')->get(),
            'sedes' => Sede::where('activo', true)->orderBy('nombre')->get(),
            'busqueda' => $busqueda,
            'idArea' => $idArea,
            'idCargo' => $idCargo,
            'idSede' => $idSede,
        ]);
    }

    public function create(): View
    {
        return view('empleados.form', [
            'empleado' => null,
            'areas' => Area::where('activo', true)->orderBy('nombre')->get(),
            'cargos' => Cargo::where('activo', true)->orderBy('nombre')->get(),
            'sedes' => Sede::where('activo', true)->orderBy('nombre')->get(),
            'proyectos' => Proyecto::where('activo', true)->orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request, AuditoriaService $auditoria): RedirectResponse
    {
        $datos = $request->validate($this->reglas(), [], $this->atributos());

        $empleado = Empleado::create($datos);

        $auditoria->registrar('INSERT', 'empleados', $empleado->id, [
            'nombres' => $empleado->nombres,
            'apellidos' => $empleado->apellidos,
            'documento' => $empleado->documento,
        ]);

        return redirect()
            ->route('empleados.index')
            ->with('exito', 'Empleado creado correctamente.');
    }

    public function show(Empleado $empleado): View
    {
        $empleado->load(['area', 'cargo', 'sede', 'proyecto']);

        $activos = $empleado->activos()
            ->with('tipo')
            ->where('activo', true)
            ->orderBy('serial')
            ->get();

        $asignaciones = $empleado->asignaciones()
            ->with('activo.tipo')
            ->latest('fecha_asignacion')
            ->limit(20)
            ->get();

        return view('empleados.show', compact('empleado', 'activos', 'asignaciones'));
    }

    public function edit(Empleado $empleado): View
    {
        return view('empleados.form', [
            'empleado' => $empleado,
            'areas' => Area::where('activo', true)->orderBy('nombre')->get(),
            'cargos' => Cargo::where('activo', true)->orderBy('nombre')->get(),
            'sedes' => Sede::where('activo', true)->orderBy('nombre')->get(),
            'proyectos' => Proyecto::where('activo', true)->orderBy('nombre')->get(),
        ]);
    }

    public function update(Request $request, Empleado $empleado, AuditoriaService $auditoria): RedirectResponse
    {
        $datos = $request->validate($this->reglas($empleado), [], $this->atributos());

        $empleado->update($datos);

        $auditoria->registrar('UPDATE', 'empleados', $empleado->id, $datos);

        return redirect()
            ->route('empleados.show', $empleado)
            ->with('exito', 'Empleado actualizado correctamente.');
    }

    public function destroy(Empleado $empleado, AuditoriaService $auditoria): RedirectResponse
    {
        if ($empleado->activos()->where('activo', true)->exists()) {
            return back()->with('error', 'No se puede desactivar: el empleado tiene activos asignados. Primero registre la devolución.');
        }

        $empleado->update(['activo' => false]);

        $auditoria->registrar('DELETE', 'empleados', $empleado->id, ['desactivado' => true]);

        return redirect()
            ->route('empleados.index')
            ->with('exito', 'Empleado desactivado. El histórico se conserva.');
    }

    /** @return array<string, array<int, mixed>> */
    private function reglas(?Empleado $empleado = null): array
    {
        return [
            'nombres' => ['required', 'string', 'max:150'],
            'apellidos' => ['required', 'string', 'max:150'],
            'documento' => [
                'required',
                'string',
                'max:50',
                Rule::unique('empleados', 'documento')->ignore($empleado?->id),
            ],
            'id_area' => ['nullable', 'integer', 'exists:areas,id'],
            'id_cargo' => ['nullable', 'integer', 'exists:cargos,id'],
            'id_sede' => ['nullable', 'integer', 'exists:sedes,id'],
            'id_proyecto' => ['nullable', 'integer', 'exists:proyectos,id'],
            'email' => ['nullable', 'email', 'max:200'],
            'telefono' => ['nullable', 'string', 'max:50'],
        ];
    }

    /** @return array<string, string> */
    private function atributos(): array
    {
        return [
            'nombres' => 'nombres',
            'apellidos' => 'apellidos',
            'documento' => 'documento',
            'id_area' => 'área',
            'id_cargo' => 'cargo',
            'id_sede' => 'sede',
            'id_proyecto' => 'proyecto',
            'email' => 'correo electrónico',
            'telefono' => 'teléfono',
        ];
    }
}
