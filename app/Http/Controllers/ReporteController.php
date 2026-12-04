<?php

namespace App\Http\Controllers;

use App\Enums\EstadoActivo;
use App\Models\Activo;
use App\Models\Asignacion;
use App\Models\AuditoriaLog;
use App\Models\Empleado;
use App\Models\Mantenimiento;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReporteController extends Controller
{
    public function index(): View
    {
        return view('reportes.index');
    }

    public function excel(string $tipo): Response|StreamedResponse
    {
        [$titulo, $encabezados, $filas] = $this->datos($tipo);

        $archivo = Str::slug($titulo).'_'.now()->format('Ymd_His');

        if (class_exists('\PhpOffice\PhpSpreadsheet\Spreadsheet')) {
            $hoja = new \PhpOffice\PhpSpreadsheet\Spreadsheet;
            $activa = $hoja->getActiveSheet();
            $activa->setTitle(Str::limit($titulo, 31, ''));
            $activa->fromArray($encabezados, null, 'A1');
            $activa->fromArray($filas, null, 'A2');

            $ultimaColumna = chr(64 + max(count($encabezados), 1));

            foreach (range('A', $ultimaColumna) as $columna) {
                $activa->getColumnDimension($columna)->setWidth(22);
            }

            $activa->getStyle('A1:'.$ultimaColumna.'1')->getFont()->setBold(true);
            $activa->freezePane('A2');

            $escritor = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($hoja);

            return response()->streamDownload(
                fn () => $escritor->save('php://output'),
                $archivo.'.xlsx',
                ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
            );
        }

        return response()->streamDownload(function () use ($encabezados, $filas) {
            $salida = fopen('php://output', 'w');
            fwrite($salida, "\xEF\xBB\xBF");
            fputcsv($salida, $encabezados, ';');

            foreach ($filas as $fila) {
                fputcsv($salida, $fila, ';');
            }

            fclose($salida);
        }, $archivo.'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function pdfProgramados(): Response|View
    {
        return $this->pdf('programados');
    }

    public function pdfAsignacion(Asignacion $asignacion): Response|View
    {
        $asignacion->load(['activo.tipo', 'empleado.area', 'empleado.cargo', 'empleado.sede', 'usuarioAsigna']);

        if (class_exists('\Barryvdh\DomPDF\Facade\Pdf')) {
            return \Barryvdh\DomPDF\Facade\Pdf::loadView('reportes.asignacion-pdf', compact('asignacion'))
                ->setPaper('letter')
                ->download('acta_asignacion_'.$asignacion->id.'.pdf');
        }

        return view('asignaciones.acta', compact('asignacion'));
    }

    public function pdf(string $tipo): Response|View
    {
        [$titulo, $encabezados, $filas] = $this->datos($tipo);
        $archivo = Str::slug($titulo).'_'.now()->format('Ymd_His');

        if (class_exists('\Barryvdh\DomPDF\Facade\Pdf')) {
            return \Barryvdh\DomPDF\Facade\Pdf::loadView('reportes.pdf', [
                'titulo' => $titulo,
                'encabezados' => $encabezados,
                'filas' => $filas,
                'generado' => now(),
            ])
                ->setPaper('letter', 'landscape')
                ->download($archivo.'.pdf');
        }

        return view('reportes.imprimir', [
            'titulo' => $titulo,
            'encabezados' => $encabezados,
            'filas' => $filas,
            'generado' => now(),
        ]);
    }

    /** @return array{0: string, 1: array<int, string>, 2: array<int, array<int, mixed>>} */
    private function datos(string $tipo): array
    {
        return match ($tipo) {
            'empleados' => $this->empleados(),
            'activos' => $this->activos(),
            'asignaciones' => $this->asignaciones(),
            'mantenimientos' => $this->mantenimientos(false),
            'programados' => $this->mantenimientos(true),
            'auditoria' => $this->auditoria(),
            'garantias' => $this->garantias(),
            default => abort(404),
        };
    }

    private function empleados(): array
    {
        $filas = Empleado::with(['area', 'cargo', 'sede', 'proyecto'])
            ->where('activo', true)
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->get()
            ->map(fn (Empleado $empleado) => [
                $empleado->nombre_completo,
                $empleado->documento,
                $empleado->email,
                $empleado->telefono,
                $empleado->area?->nombre,
                $empleado->cargo?->nombre,
                $empleado->sede?->nombre,
                $empleado->proyecto?->nombre,
            ])
            ->all();

        return [
            'Empleados',
            ['Nombre completo', 'Documento', 'Correo', 'Teléfono', 'Área', 'Cargo', 'Sede', 'Proyecto'],
            $filas,
        ];
    }

    private function activos(): array
    {
        $filas = Activo::with(['tipo', 'empleadoAsignado.sede'])
            ->where('activo', true)
            ->orderBy('serial')
            ->get()
            ->map(fn (Activo $activo) => [
                $activo->numero_placa,
                $activo->serial,
                $activo->tipo?->nombre,
                $activo->marca,
                $activo->modelo,
                $activo->etiquetaEstado(),
                $activo->empleadoAsignado?->nombre_completo,
                $activo->empleadoAsignado?->sede?->nombre,
                $activo->fecha_compra?->format('d/m/Y'),
                $activo->fecha_fin_garantia?->format('d/m/Y'),
                $activo->valor,
            ])
            ->all();

        return [
            'Activos',
            ['Placa', 'Serial', 'Tipo', 'Marca', 'Modelo', 'Estado', 'Empleado', 'Sede', 'Compra', 'Fin garantía', 'Valor'],
            $filas,
        ];
    }

    private function asignaciones(): array
    {
        $filas = Asignacion::with(['activo', 'empleado', 'usuarioAsigna'])
            ->orderByDesc('fecha_asignacion')
            ->get()
            ->map(fn (Asignacion $asignacion) => [
                $asignacion->fecha_asignacion?->format('d/m/Y H:i'),
                $asignacion->activo?->numero_placa,
                $asignacion->activo?->serial,
                $asignacion->empleado?->nombre_completo,
                $asignacion->empleado?->documento,
                $asignacion->fecha_devolucion?->format('d/m/Y H:i') ?: 'Activa',
                $asignacion->usuarioAsigna?->nombre_completo,
                $asignacion->motivo,
            ])
            ->all();

        return [
            'Asignaciones',
            ['Fecha asignación', 'Placa', 'Serial', 'Empleado', 'Documento', 'Devolución', 'Asignado por', 'Motivo'],
            $filas,
        ];
    }

    private function mantenimientos(bool $soloProgramados): array
    {
        $filas = Mantenimiento::with(['activo', 'tecnico', 'usuarioRegistra'])
            ->when($soloProgramados, fn ($q) => $q->where('estado', '!=', 'Completado'))
            ->orderByDesc('fecha_programada')
            ->get()
            ->map(fn (Mantenimiento $mantenimiento) => [
                $mantenimiento->fecha_programada?->format('d/m/Y'),
                $mantenimiento->fecha_realizacion?->format('d/m/Y'),
                $mantenimiento->activo?->numero_placa,
                $mantenimiento->activo?->serial,
                $mantenimiento->etiquetaTipo(),
                $mantenimiento->descripcion,
                $mantenimiento->tecnico?->nombre_completo,
                $mantenimiento->proveedor,
                $mantenimiento->costo,
                $mantenimiento->etiquetaEstado(),
            ])
            ->all();

        return [
            $soloProgramados ? 'Mantenimientos programados' : 'Mantenimientos',
            ['Programado', 'Realizado', 'Placa', 'Serial', 'Tipo', 'Descripción', 'Técnico', 'Proveedor', 'Costo', 'Estado'],
            $filas,
        ];
    }

    private function auditoria(): array
    {
        $filas = AuditoriaLog::query()
            ->orderByDesc('created_at')
            ->limit(5000)
            ->get()
            ->map(fn (AuditoriaLog $log) => [
                $log->created_at?->format('d/m/Y H:i:s'),
                $log->usuario_dominio,
                $log->accion,
                $log->tabla_afectada,
                $log->registro_id,
                $log->direccion_ip,
                $log->detalles_json ? json_encode($log->detalles_json, JSON_UNESCAPED_UNICODE) : null,
            ])
            ->all();

        return [
            'Auditoría',
            ['Fecha', 'Usuario', 'Acción', 'Tabla', 'Registro', 'IP', 'Detalle'],
            $filas,
        ];
    }

    private function garantias(): array
    {
        $filas = Activo::with('tipo')
            ->where('activo', true)
            ->whereNotNull('fecha_fin_garantia')
            ->whereBetween('fecha_fin_garantia', [now()->toDateString(), now()->addDays(30)->toDateString()])
            ->orderBy('fecha_fin_garantia')
            ->get()
            ->map(fn (Activo $activo) => [
                $activo->numero_placa,
                $activo->serial,
                $activo->tipo?->nombre,
                $activo->marca,
                $activo->modelo,
                $activo->fecha_fin_garantia?->format('d/m/Y'),
                now()->startOfDay()->diffInDays($activo->fecha_fin_garantia, false),
                $activo->etiquetaEstado(),
            ])
            ->all();

        return [
            'Garantías próximas a vencer',
            ['Placa', 'Serial', 'Tipo', 'Marca', 'Modelo', 'Fin garantía', 'Días restantes', 'Estado'],
            $filas,
        ];
    }
}
