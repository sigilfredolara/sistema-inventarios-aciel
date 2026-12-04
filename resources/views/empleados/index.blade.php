@extends('layouts.app')

@section('titulo', 'Empleados')

@section('contenido')
    <div class="card shadow-sm">
        <div class="card-header bg-aciel-primary text-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0">Empleados</h5>
            @if(auth()->user()->puedeEscribir())
                <a href="{{ route('empleados.create') }}" class="btn btn-sm btn-aciel">Nuevo empleado</a>
            @endif
        </div>

        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('empleados.index') }}" class="row g-2 align-items-end">
                <div class="col-sm-6 col-md-3">
                    <label for="buscar" class="form-label small text-muted mb-1">Buscar</label>
                    <input type="search" id="buscar" name="buscar" value="{{ $busqueda }}" class="form-control" placeholder="Nombre o documento">
                </div>
                <div class="col-sm-6 col-md-2">
                    <label for="id_area" class="form-label small text-muted mb-1">Área</label>
                    <select id="id_area" name="id_area" class="form-select">
                        <option value="">Todas</option>
                        @foreach($areas as $area)
                            <option value="{{ $area->id }}" @selected($idArea === $area->id)>{{ $area->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-md-2">
                    <label for="id_cargo" class="form-label small text-muted mb-1">Cargo</label>
                    <select id="id_cargo" name="id_cargo" class="form-select">
                        <option value="">Todos</option>
                        @foreach($cargos as $cargo)
                            <option value="{{ $cargo->id }}" @selected($idCargo === $cargo->id)>{{ $cargo->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-md-2">
                    <label for="id_sede" class="form-label small text-muted mb-1">Sede</label>
                    <select id="id_sede" name="id_sede" class="form-select">
                        <option value="">Todas</option>
                        @foreach($sedes as $sede)
                            <option value="{{ $sede->id }}" @selected($idSede === $sede->id)>{{ $sede->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-aciel">Filtrar</button>
                    <a href="{{ route('empleados.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Empleado</th>
                        <th>Documento</th>
                        <th>Área</th>
                        <th>Cargo</th>
                        <th>Sede</th>
                        <th>Contacto</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($empleados as $empleado)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar-inicial">{{ mb_substr($empleado->nombres, 0, 1) }}{{ mb_substr($empleado->apellidos, 0, 1) }}</span>
                                    <a href="{{ route('empleados.show', $empleado) }}" class="fw-semibold">{{ $empleado->nombre_completo }}</a>
                                </div>
                            </td>
                            <td>{{ $empleado->documento }}</td>
                            <td>{{ $empleado->area?->nombre ?: '—' }}</td>
                            <td>{{ $empleado->cargo?->nombre ?: '—' }}</td>
                            <td>{{ $empleado->sede?->nombre ?: '—' }}</td>
                            <td class="small">
                                {{ $empleado->email ?: '—' }}<br>
                                <span class="text-muted">{{ $empleado->telefono }}</span>
                            </td>
                            <td class="text-end tabla-acciones">
                                <a href="{{ route('empleados.show', $empleado) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                                @if(auth()->user()->puedeEscribir())
                                    <a href="{{ route('empleados.edit', $empleado) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                    @include('partials.confirmar', [
                                        'accion' => route('empleados.destroy', $empleado),
                                        'mensaje' => '¿Confirma que desea desactivar a '.$empleado->nombre_completo.'?',
                                    ])
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No se encontraron empleados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($empleados->hasPages())
            <div class="card-body border-top">
                {{ $empleados->links() }}
            </div>
        @endif
    </div>
@endsection
