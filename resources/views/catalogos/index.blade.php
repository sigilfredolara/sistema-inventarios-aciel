@extends('layouts.app')

@section('titulo', $config['titulo'])

@section('contenido')
    <div class="card shadow-sm">
        <div class="card-header bg-aciel-primary text-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0">{{ $config['titulo'] }}</h5>
            @if(auth()->user()->puedeEscribir())
                <a href="{{ url($recurso.'/nuevo') }}" class="btn btn-sm btn-aciel">Nuevo {{ mb_strtolower($config['singular']) }}</a>
            @endif
        </div>

        <div class="card-body border-bottom">
            <form method="GET" action="{{ url($recurso) }}" class="row g-2 align-items-end">
                <div class="col-sm-6 col-md-4">
                    <label for="buscar" class="form-label small text-muted mb-1">Buscar</label>
                    <input type="search" id="buscar" name="buscar" value="{{ $busqueda }}" class="form-control" placeholder="Nombre...">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-aciel">Filtrar</button>
                    @if($busqueda !== '')
                        <a href="{{ url($recurso) }}" class="btn btn-outline-secondary">Limpiar</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        @foreach($config['columnas'] as $columna)
                            <th>{{ $columna['titulo'] }}</th>
                        @endforeach
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registros as $registro)
                        <tr class="{{ $registro->activo ? '' : 'table-secondary opacity-75' }}">
                            @foreach($config['columnas'] as $columna)
                                <td>{{ $registro->{$columna['campo']} ?: '—' }}</td>
                            @endforeach
                            <td>
                                @if($registro->activo)
                                    <span class="badge bg-success">Activo</span>
                                @else
                                    <span class="badge bg-secondary">Inactivo</span>
                                @endif
                            </td>
                            <td class="text-end tabla-acciones">
                                @if(auth()->user()->puedeEscribir())
                                    <a href="{{ url($recurso.'/'.$registro->id.'/editar') }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                    @if($registro->activo)
                                        @include('partials.confirmar', [
                                            'accion' => url($recurso.'/'.$registro->id.'/eliminar'),
                                            'mensaje' => '¿Confirma que desea desactivar este registro?',
                                        ])
                                    @endif
                                @else
                                    <span class="text-muted small">Solo lectura</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($config['columnas']) + 2 }}" class="text-center text-muted py-4">
                                No se encontraron registros.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($registros->hasPages())
            <div class="card-body border-top">
                {{ $registros->links() }}
            </div>
        @endif
    </div>
@endsection
