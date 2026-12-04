<?php

namespace App\Http\Controllers;

use App\Enums\EstadoActivo;
use App\Models\Activo;
use App\Models\Empleado;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $hoy = now()->toDateString();
        $limiteGarantia = now()->addMonths(2)->toDateString();

        $kpis = [
            'total' => Activo::where('activo', true)->count(),
            'disponibles' => Activo::where('activo', true)->where('estado', EstadoActivo::Disponible->value)->count(),
            'asignados' => Activo::where('activo', true)->where('estado', EstadoActivo::Asignado->value)->count(),
            'mantenimiento' => Activo::where('activo', true)->where('estado', EstadoActivo::Mantenimiento->value)->count(),
            'empleados' => Empleado::where('activo', true)->count(),
            'alertasGarantia' => Activo::where('activo', true)
                ->whereNotNull('fecha_fin_garantia')
                ->whereBetween('fecha_fin_garantia', [$hoy, $limiteGarantia])
                ->count(),
        ];

        $porEstado = DB::table('activos')
            ->where('activo', true)
            ->select('estado', DB::raw('COUNT(*) as total'))
            ->groupBy('estado')
            ->orderByDesc('total')
            ->pluck('total', 'estado');

        $porTipo = DB::table('activos')
            ->join('tipos_activo', 'activos.id_tipo', '=', 'tipos_activo.id')
            ->where('activos.activo', true)
            ->select('tipos_activo.nombre', DB::raw('COUNT(*) as total'))
            ->groupBy('tipos_activo.nombre')
            ->orderByDesc('total')
            ->pluck('total', 'nombre');

        $ultimosActivos = Activo::with('tipo')
            ->where('activo', true)
            ->latest('id')
            ->limit(8)
            ->get();

        return view('dashboard', compact('kpis', 'porEstado', 'porTipo', 'ultimosActivos'));
    }
}
