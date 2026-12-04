@extends('layouts.app')

@section('titulo', 'Acta de asignación #'.$asignacion->id)

@section('contenido')
    <div class="d-flex justify-content-between align-items-center gap-2 mb-3 no-imprimir">
        <a href="{{ route('asignaciones.index') }}" class="btn btn-outline-secondary btn-sm">Volver</a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small">Para imprimir use <kbd>Ctrl</kbd> + <kbd>P</kbd> (o <kbd>Cmd</kbd> + <kbd>P</kbd>).</span>
            <a href="{{ route('reportes.asignacion.pdf', $asignacion) }}" class="btn btn-aciel btn-sm">Descargar PDF</a>
        </div>
    </div>

    <div class="acta-hoja">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('img/logo-aciel.png') }}" alt="ACIEL" height="52">
                <div>
                    <h4 class="mb-0 text-aciel-primary fw-bold">ACIEL</h4>
                    <div class="text-muted small">Sistema de Inventarios</div>
                </div>
            </div>
            <div class="text-end">
                <h5 class="mb-1">ACTA DE ASIGNACIÓN</h5>
                <div class="text-muted small">No. {{ str_pad($asignacion->id, 6, '0', STR_PAD_LEFT) }}</div>
                <div class="text-muted small">Fecha: {{ $asignacion->fecha_asignacion?->format('d/m/Y H:i') }}</div>
            </div>
        </div>

        <p class="mb-4">
            En la ciudad de ____________________, a los {{ $asignacion->fecha_asignacion?->format('d') }} días del mes de
            {{ $asignacion->fecha_asignacion?->translatedFormat('F') }} de {{ $asignacion->fecha_asignacion?->format('Y') }},
            se hace entrega del siguiente activo tecnológico al colaborador que se relaciona a continuación.
        </p>

        <h6 class="fw-bold text-aciel-primary">Datos del colaborador</h6>
        <table class="table table-bordered table-sm mb-4">
            <tbody>
                <tr>
                    <th class="bg-light" style="width: 28%;">Nombre completo</th>
                    <td>{{ $asignacion->empleado?->nombre_completo }}</td>
                </tr>
                <tr>
                    <th class="bg-light">Documento</th>
                    <td>{{ $asignacion->empleado?->documento ?: '—' }}</td>
                </tr>
                <tr>
                    <th class="bg-light">Área / Cargo</th>
                    <td>{{ $asignacion->empleado?->area?->nombre ?: '—' }} / {{ $asignacion->empleado?->cargo?->nombre ?: '—' }}</td>
                </tr>
                <tr>
                    <th class="bg-light">Sede</th>
                    <td>{{ $asignacion->empleado?->sede?->nombre ?: '—' }}</td>
                </tr>
                <tr>
                    <th class="bg-light">Correo / Teléfono</th>
                    <td>{{ $asignacion->empleado?->email ?: '—' }} / {{ $asignacion->empleado?->telefono ?: '—' }}</td>
                </tr>
            </tbody>
        </table>

        <h6 class="fw-bold text-aciel-primary">Datos del activo</h6>
        <table class="table table-bordered table-sm mb-4">
            <tbody>
                <tr>
                    <th class="bg-light" style="width: 28%;">Tipo</th>
                    <td>{{ $asignacion->activo?->tipo?->nombre ?: '—' }}</td>
                </tr>
                <tr>
                    <th class="bg-light">Placa / Serial</th>
                    <td>{{ $asignacion->activo?->numero_placa }} / {{ $asignacion->activo?->serial }}</td>
                </tr>
                <tr>
                    <th class="bg-light">Marca / Modelo</th>
                    <td>{{ $asignacion->activo?->marca ?: '—' }} / {{ $asignacion->activo?->modelo ?: '—' }}</td>
                </tr>
                <tr>
                    <th class="bg-light">Especificaciones</th>
                    <td>
                        Procesador: {{ $asignacion->activo?->procesador ?: '—' }}<br>
                        RAM: {{ $asignacion->activo?->memoria_ram ?: '—' }} &middot;
                        Disco: {{ $asignacion->activo?->disco_duro ?: '—' }}<br>
                        SO: {{ $asignacion->activo?->sistema_operativo ?: '—' }} &middot;
                        MAC: {{ $asignacion->activo?->mac ?: '—' }}
                    </td>
                </tr>
                <tr>
                    <th class="bg-light">Motivo</th>
                    <td>{{ $asignacion->motivo ?: 'Asignación de equipo para el desempeño de sus funciones.' }}</td>
                </tr>
            </tbody>
        </table>

        <p class="small mb-4">
            El colaborador se compromete a utilizar el activo exclusivamente para fines laborales, mantenerlo en buen estado,
            reportar de inmediato cualquier daño, pérdida o robo, y devolverlo en las mismas condiciones en que lo recibe
            cuando la empresa lo solicite o al terminar su vínculo laboral.
        </p>

        <div class="row mt-5">
            <div class="col-6">
                <div class="firma-linea">
                    {{ $asignacion->empleado?->nombre_completo }}<br>
                    <span class="text-muted">Colaborador que recibe</span>
                </div>
            </div>
            <div class="col-6">
                <div class="firma-linea">
                    {{ $asignacion->usuarioAsigna?->nombre_completo ?: 'Área de TI' }}<br>
                    <span class="text-muted">Quien entrega</span>
                </div>
            </div>
        </div>
    </div>
@endsection
