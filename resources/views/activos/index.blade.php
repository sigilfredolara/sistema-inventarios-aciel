@extends('layouts.app')

@section('titulo', 'Activos')

@section('contenido')
    <div class="card shadow-sm">
        <div class="card-header bg-aciel-primary text-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0">Inventario de activos</h5>
            @if(auth()->user()->puedeEscribir())
                <a href="{{ route('activos.create') }}" class="btn btn-sm btn-aciel">Nuevo activo</a>
            @endif
        </div>

        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('activos.index') }}" class="row g-2 align-items-end">
                <div class="col-sm-6 col-md-3">
                    <label for="buscar" class="form-label small text-muted mb-1">Buscar</label>
                    <input type="search" id="buscar" name="buscar" value="{{ $busqueda }}" class="form-control" placeholder="Placa, serial, marca o modelo">
                </div>
                <div class="col-sm-6 col-md-2">
                    <label for="estado" class="form-label small text-muted mb-1">Estado</label>
                    <select id="estado" name="estado" class="form-select">
                        <option value="">Todos</option>
                        @foreach($estados as $valor => $etiqueta)
                            <option value="{{ $valor }}" @selected($estado === $valor)>{{ $etiqueta }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-md-2">
                    <label for="id_tipo" class="form-label small text-muted mb-1">Tipo</label>
                    <select id="id_tipo" name="id_tipo" class="form-select">
                        <option value="">Todos</option>
                        @foreach($tipos as $tipo)
                            <option value="{{ $tipo->id }}" @selected($idTipo === $tipo->id)>{{ $tipo->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-md-2">
                    <label for="id_sede" class="form-label small text-muted mb-1">Sede del responsable</label>
                    <select id="id_sede" name="id_sede" class="form-select">
                        <option value="">Todas</option>
                        @foreach($sedes as $sede)
                            <option value="{{ $sede->id }}" @selected($idSede === $sede->id)>{{ $sede->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-aciel">Filtrar</button>
                    <a href="{{ route('activos.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Placa</th>
                        <th>Serial</th>
                        <th>Tipo</th>
                        <th>Marca / Modelo</th>
                        <th>Estado</th>
                        <th>Asignado a</th>
                        <th>Garantía</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activos as $activo)
                        <tr>
                            <td><a href="{{ route('activos.show', $activo) }}" class="fw-semibold">{{ $activo->numero_placa }}</a></td>
                            <td>{{ $activo->serial }}</td>
                            <td>{{ $activo->tipo?->nombre ?: '—' }}</td>
                            <td>{{ trim(($activo->marca ?? '').' '.($activo->modelo ?? '')) ?: '—' }}</td>
                            <td><span class="badge bg-{{ $activo->colorEstado() }}">{{ $activo->etiquetaEstado() }}</span></td>
                            <td>
                                @if($activo->empleadoAsignado)
                                    <a href="{{ route('empleados.show', $activo->empleadoAsignado) }}">{{ $activo->empleadoAsignado->nombre_completo }}</a>
                                    <div class="text-muted small">{{ $activo->empleadoAsignado->sede?->nombre }}</div>
                                @else
                                    <span class="text-muted">Sin asignar</span>
                                @endif
                            </td>
                            <td class="small">
                                @if($activo->fecha_fin_garantia)
                                    @if($activo->fecha_fin_garantia->isPast())
                                        <span class="text-danger">Vencida {{ $activo->fecha_fin_garantia->format('d/m/Y') }}</span>
                                    @elseif($activo->fecha_fin_garantia->lessThanOrEqualTo(now()->addMonths(2)))
                                        <span class="text-warning fw-semibold">{{ $activo->fecha_fin_garantia->format('d/m/Y') }}</span>
                                    @else
                                        {{ $activo->fecha_fin_garantia->format('d/m/Y') }}
                                    @endif
                                @else
                                    —
                                @endif
                            </td>
                            <td class="text-end tabla-acciones">
                                <a href="{{ route('activos.show', $activo) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                                @if(auth()->user()->puedeEscribir())
                                    <a href="{{ route('activos.edit', $activo) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                    @include('partials.confirmar', [
                                        'accion' => route('activos.destroy', $activo),
                                        'mensaje' => '¿Confirma dar de baja el activo '.$activo->numero_placa.'?',
                                        'etiqueta' => 'Dar de baja',
                                        'boton' => 'Sí, dar de baja',
                                    ])
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No se encontraron activos.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($activos->hasPages())
            <div class="card-body border-top">
                {{ $activos->links() }}
            </div>
        @endif
    </div>
@endsection
