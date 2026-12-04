@extends('layouts.app')

@section('titulo', 'Auditoría')

@section('contenido')
    <div class="card shadow-sm">
        <div class="card-header bg-aciel-primary text-white">
            <h5 class="mb-0">Bitácora de auditoría</h5>
        </div>

        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('auditoria.index') }}" class="row g-2 align-items-end">
                <div class="col-sm-6 col-md-3">
                    <label for="buscar" class="form-label small text-muted mb-1">Buscar</label>
                    <input type="search" id="buscar" name="buscar" value="{{ $busqueda }}" class="form-control" placeholder="Usuario, IP o detalle">
                </div>
                <div class="col-sm-6 col-md-2">
                    <label for="accion" class="form-label small text-muted mb-1">Acción</label>
                    <select id="accion" name="accion" class="form-select">
                        <option value="">Todas</option>
                        @foreach($acciones as $opcion)
                            <option value="{{ $opcion }}" @selected($accion === $opcion)>{{ $opcion }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-md-2">
                    <label for="tabla" class="form-label small text-muted mb-1">Tabla</label>
                    <select id="tabla" name="tabla" class="form-select">
                        <option value="">Todas</option>
                        @foreach($tablas as $opcion)
                            <option value="{{ $opcion }}" @selected($tabla === $opcion)>{{ $opcion }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-3 col-md-2">
                    <label for="desde" class="form-label small text-muted mb-1">Desde</label>
                    <input type="date" id="desde" name="desde" value="{{ $desde }}" class="form-control">
                </div>
                <div class="col-sm-3 col-md-2">
                    <label for="hasta" class="form-label small text-muted mb-1">Hasta</label>
                    <input type="date" id="hasta" name="hasta" value="{{ $hasta }}" class="form-control">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-aciel">Filtrar</button>
                    <a href="{{ route('auditoria.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Fecha</th>
                        <th>Usuario</th>
                        <th>Acción</th>
                        <th>Tabla</th>
                        <th>Registro</th>
                        <th>IP</th>
                        <th>Detalle</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="small text-nowrap">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                            <td class="small">{{ $log->usuario_dominio ?: 'sistema' }}</td>
                            <td><span class="badge bg-secondary">{{ $log->accion }}</span></td>
                            <td class="small">{{ $log->tabla_afectada ?: '—' }}</td>
                            <td class="small">{{ $log->registro_id ?: '—' }}</td>
                            <td class="small">{{ $log->direccion_ip ?: '—' }}</td>
                            <td style="max-width: 380px;">
                                @if($log->detalles_json)
                                    <details>
                                        <summary class="small text-aciel-accent" style="cursor:pointer;">Ver detalle</summary>
                                        <pre class="small bg-light p-2 rounded mt-1 mb-0 text-wrap">{{ json_encode($log->detalles_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                                    </details>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No se encontraron registros de auditoría.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="card-body border-top">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
@endsection
