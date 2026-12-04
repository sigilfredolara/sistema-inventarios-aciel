@extends('layouts.app')

@section('titulo', $titulo)

@section('contenido')
    <div class="d-flex justify-content-between align-items-center gap-2 mb-3 no-imprimir">
        <a href="{{ route('reportes.index') }}" class="btn btn-outline-secondary btn-sm">Volver</a>
        <span class="text-muted small">Para imprimir use <kbd>Ctrl</kbd> + <kbd>P</kbd> (o <kbd>Cmd</kbd> + <kbd>P</kbd>).</span>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-end border-bottom pb-3 mb-3">
                <div>
                    <h4 class="text-aciel-primary fw-bold mb-0">ACIEL &mdash; Sistema de Inventarios</h4>
                    <div class="text-aciel-accent fw-semibold">{{ $titulo }}</div>
                </div>
                <div class="text-end text-muted small">
                    Generado el {{ $generado->format('d/m/Y') }} a las {{ $generado->format('H:i') }}<br>
                    {{ count($filas) }} registro(s)
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-striped table-bordered align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            @foreach($encabezados as $encabezado)
                                <th>{{ $encabezado }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($filas as $fila)
                            <tr>
                                @foreach($fila as $valor)
                                    <td>{{ $valor === null || $valor === '' ? '—' : $valor }}</td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($encabezados) }}" class="text-center text-muted py-4">No hay datos para este reporte.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
