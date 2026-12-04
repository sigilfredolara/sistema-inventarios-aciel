@extends('layouts.app')

@section('titulo', 'Dashboard')

@section('contenido')
    @php
        $coloresEstado = [
            'Disponible' => '#28a745',
            'Asignado' => '#ffc107',
            'Mantenimiento' => '#17a2b8',
            'De baja' => '#dc3545',
        ];

        $totalEstados = $porEstado->sum();
        $angulo = 0;
        $segmentos = [];
        $leyenda = [];

        foreach ($porEstado as $estado => $cantidad) {
            $porcentaje = $totalEstados > 0 ? ($cantidad / $totalEstados) * 100 : 0;
            $color = $coloresEstado[$estado] ?? '#8a97a5';
            $inicio = $angulo;
            $angulo += $porcentaje;
            $segmentos[] = "{$color} {$inicio}% {$angulo}%";
            $leyenda[] = ['estado' => $estado, 'cantidad' => $cantidad, 'porcentaje' => $porcentaje, 'color' => $color];
        }

        $gradiente = $segmentos ? 'conic-gradient('.implode(', ', $segmentos).')' : '#e9edf2';
        $maxTipo = $porTipo->max() ?: 1;
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-2">
            <div class="card card-kpi card-kpi-primary h-100 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Total activos</div>
                    <div class="kpi-valor text-aciel-primary">{{ number_format($kpis['total'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-2">
            <div class="card card-kpi card-kpi-success h-100 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Disponibles</div>
                    <div class="kpi-valor text-success">{{ number_format($kpis['disponibles'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-2">
            <div class="card card-kpi card-kpi-warning h-100 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Asignados</div>
                    <div class="kpi-valor text-warning">{{ number_format($kpis['asignados'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-2">
            <div class="card card-kpi card-kpi-danger h-100 shadow-sm" style="border-left-color:#17a2b8;">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Mantenimiento</div>
                    <div class="kpi-valor" style="color:#17a2b8;">{{ number_format($kpis['mantenimiento'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-2">
            <div class="card card-kpi h-100 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Empleados</div>
                    <div class="kpi-valor text-aciel-accent">{{ number_format($kpis['empleados'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-2">
            <div class="card card-kpi card-kpi-danger h-100 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Garantías por vencer</div>
                    <div class="kpi-valor text-danger">{{ number_format($kpis['alertasGarantia'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-aciel-primary text-white">
                    <h5 class="mb-0">Activos por estado</h5>
                </div>
                <div class="card-body">
                    @if($totalEstados > 0)
                        <div class="dona-contenedor">
                            <div class="dona" style="background: {{ $gradiente }};">
                                <div class="dona-centro">
                                    <strong>{{ number_format($totalEstados, 0, ',', '.') }}</strong>
                                    <span>activos</span>
                                </div>
                            </div>
                            <div class="leyenda flex-grow-1">
                                @foreach($leyenda as $item)
                                    <div class="leyenda-item">
                                        <span class="leyenda-color" style="background: {{ $item['color'] }};"></span>
                                        <span>{{ $item['estado'] }}</span>
                                        <span class="porcentaje">{{ $item['cantidad'] }} &middot; {{ number_format($item['porcentaje'], 0) }}%</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <p class="text-muted text-center mb-0 py-5">Aún no hay activos registrados.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-aciel-primary text-white">
                    <h5 class="mb-0">Activos por tipo</h5>
                </div>
                <div class="card-body">
                    @if($porTipo->isNotEmpty())
                        <div class="barras">
                            @foreach($porTipo as $nombre => $cantidad)
                                <div class="barra-item">
                                    <div class="barra-cabecera">
                                        <span>{{ $nombre }}</span>
                                        <strong>{{ $cantidad }}</strong>
                                    </div>
                                    <div class="barra-pista">
                                        <div class="barra-relleno" style="width: {{ max(2, ($cantidad / $maxTipo) * 100) }}%;"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center mb-0 py-5">Sin datos para graficar.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-aciel-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Últimos activos registrados</h5>
            <a href="{{ route('activos.index') }}" class="btn btn-sm btn-aciel">Ver todos</a>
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
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ultimosActivos as $activo)
                        <tr>
                            <td class="fw-semibold">{{ $activo->numero_placa }}</td>
                            <td>{{ $activo->serial }}</td>
                            <td>{{ $activo->tipo?->nombre }}</td>
                            <td>{{ trim(($activo->marca ?? '').' '.($activo->modelo ?? '')) ?: '—' }}</td>
                            <td><span class="badge bg-{{ $activo->colorEstado() }}">{{ $activo->etiquetaEstado() }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('activos.show', $activo) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No hay activos registrados todavía.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
