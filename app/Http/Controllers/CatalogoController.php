<?php

namespace App\Http\Controllers;

use App\Services\AuditoriaService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    public function index(Request $request, string $recurso): View
    {
        $clave = $this->normalizar($recurso);
        $config = $this->configuracion($clave);
        $modelo = $config['modelo'];
        $busqueda = trim((string) $request->query('buscar', ''));

        $consulta = $modelo::query();

        if ($busqueda !== '') {
            $consulta->where($config['buscar_en'], 'like', "%{$busqueda}%");
        }

        $registros = $consulta
            ->orderBy($config['orden'])
            ->paginate(15)
            ->withQueryString();

        return view('catalogos.index', [
            'recurso' => $clave,
            'config' => $config,
            'registros' => $registros,
            'busqueda' => $busqueda,
        ]);
    }

    public function create(Request $request, string $recurso): View
    {
        $clave = $this->normalizar($recurso);
        $config = $this->configuracion($clave);

        return view('catalogos.form', [
            'recurso' => $clave,
            'config' => $config,
            'registro' => null,
        ]);
    }

    public function store(Request $request, string $recurso, AuditoriaService $auditoria): RedirectResponse
    {
        $clave = $this->normalizar($recurso);
        $config = $this->configuracion($clave);

        $datos = $request->validate($this->reglas($config), [], $this->atributos($config));
        $datos['activo'] = $request->boolean('activo', true);

        $modelo = $config['modelo'];
        $registro = $modelo::create($datos);

        $auditoria->registrar('INSERT', $config['tabla'], $registro->getKey(), $datos);

        return redirect()
            ->route('catalogos.index', ['recurso' => $clave])
            ->with('exito', "{$config['singular']} creado correctamente.");
    }

    public function edit(Request $request, string $recurso, int $id): View
    {
        $clave = $this->normalizar($recurso);
        $config = $this->configuracion($clave);
        $modelo = $config['modelo'];
        $registro = $modelo::findOrFail($id);

        return view('catalogos.form', [
            'recurso' => $clave,
            'config' => $config,
            'registro' => $registro,
        ]);
    }

    public function update(Request $request, string $recurso, int $id, AuditoriaService $auditoria): RedirectResponse
    {
        $clave = $this->normalizar($recurso);
        $config = $this->configuracion($clave);
        $modelo = $config['modelo'];
        $registro = $modelo::findOrFail($id);

        $datos = $request->validate($this->reglas($config, $registro), [], $this->atributos($config));
        $datos['activo'] = $request->boolean('activo');

        $registro->update($datos);

        $auditoria->registrar('UPDATE', $config['tabla'], $registro->getKey(), $datos);

        return redirect()
            ->route('catalogos.index', ['recurso' => $clave])
            ->with('exito', "{$config['singular']} actualizado correctamente.");
    }

    public function destroy(Request $request, string $recurso, int $id, AuditoriaService $auditoria): RedirectResponse
    {
        $clave = $this->normalizar($recurso);
        $config = $this->configuracion($clave);
        $modelo = $config['modelo'];
        $registro = $modelo::findOrFail($id);

        $registro->update(['activo' => false]);

        $auditoria->registrar('DELETE', $config['tabla'], $registro->getKey(), ['desactivado' => true]);

        return redirect()
            ->route('catalogos.index', ['recurso' => $clave])
            ->with('exito', "{$config['singular']} desactivado. El histórico se conserva.");
    }

    private function normalizar(string $recurso): string
    {
        return $recurso === 'tipo_activo' ? 'tipos-activo' : $recurso;
    }

    /** @return array<string, mixed> */
    private function configuracion(string $clave): array
    {
        $config = config("catalogos.{$clave}");

        abort_unless(is_array($config), 404);

        return $config;
    }

    /** @return array<string, array<int, mixed>> */
    private function reglas(array $config, ?Model $registro = null): array
    {
        $reglas = [];

        foreach ($config['campos'] as $campo) {
            $nombre = $campo['campo'];
            $lista = [];

            $lista[] = ! empty($campo['requerido']) ? 'required' : 'nullable';
            $lista[] = $campo['tipo'] === 'email' ? 'email' : 'string';
            $lista[] = 'max:'.($campo['max'] ?? 255);

            if (! empty($campo['unico'])) {
                $regla = Rule::unique($config['tabla'], $nombre);

                if ($registro) {
                    $regla->ignore($registro->getKey());
                }

                $lista[] = $regla;
            }

            $reglas[$nombre] = $lista;
        }

        return $reglas;
    }

    /** @return array<string, string> */
    private function atributos(array $config): array
    {
        $atributos = [];

        foreach ($config['campos'] as $campo) {
            $atributos[$campo['campo']] = mb_strtolower($campo['etiqueta']);
        }

        return $atributos;
    }
}
