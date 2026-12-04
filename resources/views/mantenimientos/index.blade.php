@extends('layouts.app')

@section('titulo', 'Mantenimiento')

@section('contenido')
    @if($alertas->isNotEmpty())
        <div class="card shadow-sm mb-4 border-start border-4 border-warning">
            <div class="card-body">
                <details>
                    <summary class="fw-bold text-warning-emphasis">
                        {{ $alertas->count() }} activo(s) con garantía próxima a vencer — clic para ver
                    </summary>
                    <div class="table-responsive mt-2">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr><th>Placa</th><th>Serial</th><th>Tipo</th><th>Fin de garantía</th><th>Días</th></tr>
                            </thead>
                            <tbody>
                                @foreach($alertas as $alerta)
                                    <tr>
                                        <td><a href="{{ route('activos.show', $alerta) }}">{{ $alerta->numero_placa }}</a></td>
                                        <td>{{ $alerta->serial }}</td>
                                        <td>{{ $alerta->tipo?->nombre }}</td>
                                        <td>{{ $alerta->fecha_fin_garantia?->format('d/m/Y') }}</td>
                                        <td>
                                            @php $dias = now()->startOfDay()->diffInDays($alerta->fecha_fin_garantia, false); @endphp
                                            <span class="badge bg-{{ $dias < 0 ? 'danger' : 'warning text-dark' }}">{{ $dias }} días</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </details>
            </div>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-aciel-primary text-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0">Mantenimientos</h5>
            @if(auth()->user()->puedeEscribir())
                <a href="{{ route('mantenimientos.create') }}" class="btn btn-sm btn-aciel">Nuevo mantenimiento</a>
            @endif
        </div>

        <div class="card-body border-bottom">
            <div class="d-flex flex-wrap gap-1 mb-3">
                @foreach([
                    'todos' => 'Todos',
                    'activos' => 'En curso',
                    'completados' => 'Completados',
                    'vencidos' => 'Vencidos',
                    'proximos' => 'Próximos 30 días',
                ] as $valor => $etiqueta)
                    <a href="{{ route('mantenimientos.index', array_filter(['filtro' => $valor, 'buscar' => $busqueda])) }}"
                       class="btn btn-sm {{ $filtro === $valor ? 'btn-aciel' : 'btn-outline-secondary' }}">{{ $etiqueta }}</a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('mantenimientos.index') }}" class="row g-2 align-items-end">
                <input type="hidden" name="filtro" value="{{ $filtro }}">
                <div class="col-sm-8 col-md-4">
                    <label for="buscar" class="form-label small text-muted mb-1">Buscar</label>
                    <input type="search" id="buscar" name="buscar" value="{{ $busqueda }}" class="form-control" placeholder="Serial, proveedor o descripción">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-aciel">Filtrar</button>
                    <a href="{{ route('mantenimientos.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Activo</th>
                        <th>Tipo</th>
                        <th>Descripción</th>
                        <th>Programado</th>
                        <th>Realizado</th>
                        <th>Técnico / Proveedor</th>
                        <th>Costo</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mantenimientos as $mantenimiento)
                        <tr>
                            <td>
                                @if($mantenimiento->activo)
                                    <a href="{{ route('activos.show', $mantenimiento->activo) }}" class="fw-semibold">{{ $mantenimiento->activo->numero_placa }}</a>
                                    <div class="text-muted small">{{ $mantenimiento->activo->serial }}</div>
                                @else
                                    —
                                @endif
                            </td>
                            <td><span class="badge bg-secondary">{{ $mantenimiento->etiquetaTipo() }}</span></td>
                            <td class="small">{{ \Illuminate\Support\Str::limit($mantenimiento->descripcion, 60) ?: '—' }}</td>
                            <td class="small">
                                {{ $mantenimiento->fecha_programada?->format('d/m/Y') ?: '—' }}
                                @if($mantenimiento->fecha_programada && $mantenimiento->fecha_programada->isPast() && $mantenimiento->etiquetaEstado() !== 'Completado')
                                    <span class="badge bg-danger ms-1">Vencido</span>
                                @endif
                            </td>
                            <td class="small">{{ $mantenimiento->fecha_realizacion?->format('d/m/Y') ?: '—' }}</td>
                            <td class="small">
                                {{ $mantenimiento->tecnico?->nombre_completo ?: '—' }}
                                @if($mantenimiento->proveedor)
                                    <div class="text-muted">{{ $mantenimiento->proveedor }}</div>
                                @endif
                            </td>
                            <td class="small">{{ $mantenimiento->costo !== null ? '$'.number_format((float) $mantenimiento->costo, 0, ',', '.') : '—' }}</td>
                            <td><span class="badge bg-{{ $mantenimiento->colorEstado() }}">{{ $mantenimiento->etiquetaEstado() }}</span></td>
                            <td class="text-end tabla-acciones">
                                @if(auth()->user()->puedeEscribir() && $mantenimiento->etiquetaEstado() !== 'Completado')
                                    <a href="{{ route('mantenimientos.realizar', $mantenimiento) }}" class="btn btn-sm btn-outline-primary">Realizar</a>
                                    @include('partials.confirmar', [
                                        'accion' => route('mantenimientos.completar', $mantenimiento),
                                        'etiqueta' => 'Completar',
                                        'mensaje' => '¿Marcar este mantenimiento como completado? El activo volverá a disponible o asignado.',
                                        'boton' => 'Sí, completar',
                                    ])
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted py-4">No se encontraron mantenimientos.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($mantenimientos->hasPages())
            <div class="card-body border-top">
                {{ $mantenimientos->links() }}
            </div>
        @endif
    </div>
@endsection
