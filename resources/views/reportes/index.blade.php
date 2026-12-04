@extends('layouts.app')

@section('titulo', 'Reportes')

@section('contenido')
    <div class="row g-4">
        @foreach([
            ['tipo' => 'empleados', 'titulo' => 'Empleados', 'descripcion' => 'Listado completo de empleados con datos de contacto y ubicación organizacional.'],
            ['tipo' => 'activos', 'titulo' => 'Activos', 'descripcion' => 'Inventario completo de activos tecnológicos con estado, responsable y garantía.'],
            ['tipo' => 'asignaciones', 'titulo' => 'Asignaciones', 'descripcion' => 'Historial de entregas y devoluciones de activos por empleado.'],
            ['tipo' => 'mantenimientos', 'titulo' => 'Mantenimientos', 'descripcion' => 'Registro de mantenimientos preventivos y correctivos con costos.'],
            ['tipo' => 'garantias', 'titulo' => 'Garantías por vencer', 'descripcion' => 'Activos cuya garantía vence en los próximos 30 días.'],
            ['tipo' => 'auditoria', 'titulo' => 'Auditoría', 'descripcion' => 'Últimos 5.000 movimientos registrados en la bitácora del sistema.'],
        ] as $reporte)
            <div class="col-md-6 col-xl-4">
                <div class="card h-100 shadow-sm border-top border-4 border-aciel" style="border-top-color: var(--aciel-accent) !important;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-aciel-primary">{{ $reporte['titulo'] }}</h5>
                        <p class="text-muted small flex-grow-1">{{ $reporte['descripcion'] }}</p>
                        <div class="d-grid gap-2">
                            <a href="{{ route('reportes.excel', ['tipo' => $reporte['tipo']]) }}" class="btn btn-aciel">Descargar Excel</a>
                            <a href="{{ route('reportes.pdf', ['tipo' => $reporte['tipo']]) }}" class="btn btn-outline-danger">Descargar PDF</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="col-md-6 col-xl-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-aciel-primary">Mantenimientos programados</h5>
                    <p class="text-muted small flex-grow-1">Mantenimientos pendientes o en proceso, ordenados por fecha programada.</p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('reportes.programados.pdf') }}" class="btn btn-outline-danger">Descargar PDF</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
