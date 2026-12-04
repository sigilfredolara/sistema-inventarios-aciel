@extends('layouts.app')

@section('titulo', 'Empleado: '.$empleado->nombre_completo)

@section('contenido')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-aciel-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Datos del empleado</h5>
                    <div class="d-flex gap-1">
                        @if(auth()->user()->puedeEscribir())
                            <a href="{{ route('empleados.edit', $empleado) }}" class="btn btn-sm btn-aciel">Editar</a>
                        @endif
                        <a href="{{ route('empleados.index') }}" class="btn btn-sm btn-outline-light">Volver</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <span class="avatar-inicial" style="width:70px;height:70px;font-size:1.4rem;">
                            {{ mb_substr($empleado->nombres, 0, 1) }}{{ mb_substr($empleado->apellidos, 0, 1) }}
                        </span>
                        <h5 class="mt-2 mb-0">{{ $empleado->nombre_completo }}</h5>
                        <div class="text-muted small">{{ $empleado->cargo?->nombre ?: 'Sin cargo' }}</div>
                    </div>
                    <dl class="row mb-0 small">
                        <dt class="col-5 text-muted">Documento</dt><dd class="col-7">{{ $empleado->documento }}</dd>
                        <dt class="col-5 text-muted">Área</dt><dd class="col-7">{{ $empleado->area?->nombre ?: '—' }}</dd>
                        <dt class="col-5 text-muted">Sede</dt><dd class="col-7">{{ $empleado->sede?->nombre ?: '—' }}</dd>
                        <dt class="col-5 text-muted">Proyecto</dt><dd class="col-7">{{ $empleado->proyecto?->nombre ?: '—' }}</dd>
                        <dt class="col-5 text-muted">Correo</dt><dd class="col-7 text-break">{{ $empleado->email ?: '—' }}</dd>
                        <dt class="col-5 text-muted">Teléfono</dt><dd class="col-7">{{ $empleado->telefono ?: '—' }}</dd>
                        <dt class="col-5 text-muted">Estado</dt>
                        <dd class="col-7">
                            @if($empleado->activo)
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-secondary">Inactivo</span>
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-aciel-primary text-white">
                    <h5 class="mb-0">Activos asignados actualmente</h5>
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
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activos as $activo)
                                <tr>
                                    <td><a href="{{ route('activos.show', $activo) }}" class="fw-semibold">{{ $activo->numero_placa }}</a></td>
                                    <td>{{ $activo->serial }}</td>
                                    <td>{{ $activo->tipo?->nombre }}</td>
                                    <td>{{ trim(($activo->marca ?? '').' '.($activo->modelo ?? '')) ?: '—' }}</td>
                                    <td><span class="badge bg-{{ $activo->colorEstado() }}">{{ $activo->etiquetaEstado() }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">Este empleado no tiene activos asignados.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-aciel-primary text-white">
                    <h5 class="mb-0">Historial de asignaciones</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Activo</th>
                                <th>Asignación</th>
                                <th>Devolución</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($asignaciones as $asignacion)
                                <tr>
                                    <td>
                                        @if($asignacion->activo)
                                            <a href="{{ route('activos.show', $asignacion->activo) }}">{{ $asignacion->activo->numero_placa }}</a>
                                            <div class="text-muted small">{{ $asignacion->activo->serial }}</div>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>{{ $asignacion->fecha_asignacion?->format('d/m/Y H:i') }}</td>
                                    <td>{{ $asignacion->fecha_devolucion?->format('d/m/Y H:i') ?: '—' }}</td>
                                    <td>
                                        @if($asignacion->estaActiva())
                                            <span class="badge bg-warning text-dark">Activa</span>
                                        @else
                                            <span class="badge bg-success">Devuelta</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">Sin asignaciones registradas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
