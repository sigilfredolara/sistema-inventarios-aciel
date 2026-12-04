<?php

namespace App\Http\Controllers;

use App\Models\AuditoriaLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditoriaController extends Controller
{
    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->query('buscar', ''));
        $accion = (string) $request->query('accion', '');
        $tabla = (string) $request->query('tabla', '');
        $desde = (string) $request->query('desde', '');
        $hasta = (string) $request->query('hasta', '');

        $logs = AuditoriaLog::query()
            ->when($busqueda !== '', function ($consulta) use ($busqueda) {
                $texto = "%{$busqueda}%";

                $consulta->where(function ($filtro) use ($texto) {
                    $filtro->where('usuario_dominio', 'like', $texto)
                        ->orWhere('detalles_json', 'like', $texto)
                        ->orWhere('direccion_ip', 'like', $texto);
                });
            })
            ->when($accion !== '', fn ($q) => $q->where('accion', $accion))
            ->when($tabla !== '', fn ($q) => $q->where('tabla_afectada', $tabla))
            ->when($desde !== '', fn ($q) => $q->whereDate('created_at', '>=', $desde))
            ->when($hasta !== '', fn ($q) => $q->whereDate('created_at', '<=', $hasta))
            ->orderByDesc('created_at')
            ->paginate(25)
            ->withQueryString();

        return view('auditoria.index', [
            'logs' => $logs,
            'busqueda' => $busqueda,
            'accion' => $accion,
            'tabla' => $tabla,
            'desde' => $desde,
            'hasta' => $hasta,
            'acciones' => AuditoriaLog::query()->distinct()->orderBy('accion')->pluck('accion'),
            'tablas' => AuditoriaLog::query()->whereNotNull('tabla_afectada')->distinct()->orderBy('tabla_afectada')->pluck('tabla_afectada'),
        ]);
    }
}
