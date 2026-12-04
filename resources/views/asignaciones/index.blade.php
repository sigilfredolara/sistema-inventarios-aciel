@extends('layouts.app')

@section('titulo', 'Asignaciones')

@section('contenido')
    <div class="card shadow-sm">
        <div class="card-header bg-aciel-primary text-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0">Asignaciones de activos</h5>
            @if(auth()->user()->puedeEscribir())
                <a href="{{ route('asignaciones.create') }}" class="btn btn-sm btn-aciel">Nueva asignación</a>
            @endif
        </div>

        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('asignaciones.index') }}" class="row g-2 align-items-end">
                <div class="col-sm-8 col-md-4">
                    <label for="buscar" class="form-label small text-muted mb-1">Buscar</label>
                    <input type="search" id="buscar" name="buscar" value="{{ $busqueda }}" class="form-control" placeholder="Placa, serial, empleado o documento">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-aciel">Filtrar</button>
                    @if($busqueda !== '')
                        <a href="{{ route('asignaciones.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Fecha</th>
                        <th>Activo</th>
                        <th>Empleado</th>
                        <th>Motivo</th>
                        <th>Devolución</th>
                        <th>Registró</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($asignaciones as $asignacion)
                        <tr>
                            <td class="small">{{ $asignacion->fecha_asignacion?->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($asignacion->activo)
                                    <a href="{{ route('activos.show', $asignacion->activo) }}" class="fw-semibold">{{ $asignacion->activo->numero_placa }}</a>
                                    <div class="text-muted small">{{ $asignacion->activo->serial }}</div>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if($asignacion->empleado)
                                    <a href="{{ route('empleados.show', $asignacion->empleado) }}">{{ $asignacion->empleado->nombre_completo }}</a>
                                    <div class="text-muted small">{{ $asignacion->empleado->documento }}</div>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="small">{{ \Illuminate\Support\Str::limit($asignacion->motivo, 70) ?: '—' }}</td>
                            <td class="small">
                                @if($asignacion->estaActiva())
                                    <span class="badge bg-warning text-dark">Activa</span>
                                @else
                                    {{ $asignacion->fecha_devolucion?->format('d/m/Y H:i') }}
                                @endif
                            </td>
                            <td class="small">{{ $asignacion->usuarioAsigna?->nombre_completo ?: '—' }}</td>
                            <td class="text-end tabla-acciones">
                                <a href="{{ route('asignaciones.acta', $asignacion) }}" class="btn btn-sm btn-outline-secondary">Acta</a>
                                @if($asignacion->estaActiva() && auth()->user()->puedeEscribir())
                                    <a href="{{ route('asignaciones.devolver', $asignacion) }}" class="btn btn-sm btn-outline-primary">Devolver</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No se encontraron asignaciones.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($asignaciones->hasPages())
            <div class="card-body border-top">
                {{ $asignaciones->links() }}
            </div>
        @endif
    </div>
@endsection
