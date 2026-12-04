<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Acta de asignación #{{ $asignacion->id }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; color: #24313f; font-size: 10px; margin: 30px 36px; }
        .cabecera { border-bottom: 2px solid #0C2135; padding-bottom: 10px; margin-bottom: 16px; }
        .cabecera table { width: 100%; }
        .cabecera h1 { color: #0C2135; font-size: 16px; margin: 0; }
        .cabecera .subtitulo { color: #6b7785; font-size: 9px; }
        .cabecera .titulo { color: #00A8C3; font-size: 13px; font-weight: bold; text-align: right; }
        .cabecera .numero { color: #6b7785; font-size: 9px; text-align: right; }
        p { line-height: 1.5; margin: 0 0 12px; }
        h2 { color: #0C2135; font-size: 10px; text-transform: uppercase; margin: 16px 0 6px; }
        table.datos { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        table.datos th { background: #eef3f7; text-align: left; width: 26%; padding: 5px 7px; border: 1px solid #d8e0e8; font-size: 9px; }
        table.datos td { padding: 5px 7px; border: 1px solid #d8e0e8; font-size: 9px; }
        .firmas { width: 100%; margin-top: 46px; }
        .firmas td { width: 50%; text-align: center; padding-top: 26px; }
        .firma-linea { border-top: 1px solid #24313f; padding-top: 5px; font-size: 9px; }
        .firma-linea small { color: #6b7785; }
        .pie { margin-top: 20px; border-top: 1px solid #e3e8ee; padding-top: 6px; color: #8a97a5; font-size: 7.5px; text-align: center; }
    </style>
</head>
<body>
    <div class="cabecera">
        <table>
            <tr>
                <td>
                    <h1>ACIEL</h1>
                    <div class="subtitulo">Soluciones Integrales &middot; Sistema de Inventarios</div>
                </td>
                <td>
                    <div class="titulo">ACTA DE ASIGNACIÓN</div>
                    <div class="numero">No. {{ str_pad($asignacion->id, 6, '0', STR_PAD_LEFT) }}</div>
                    <div class="numero">Fecha: {{ $asignacion->fecha_asignacion?->format('d/m/Y H:i') }}</div>
                </td>
            </tr>
        </table>
    </div>

    <p>
        En la ciudad de ____________________, a los {{ $asignacion->fecha_asignacion?->format('d') }} días del mes de
        {{ $asignacion->fecha_asignacion?->translatedFormat('F') }} de {{ $asignacion->fecha_asignacion?->format('Y') }},
        se hace entrega del siguiente activo tecnológico al colaborador que se relaciona a continuación.
    </p>

    <h2>Datos del colaborador</h2>
    <table class="datos">
        <tr>
            <th>Nombre completo</th>
            <td>{{ $asignacion->empleado?->nombre_completo }}</td>
        </tr>
        <tr>
            <th>Documento</th>
            <td>{{ $asignacion->empleado?->documento ?: '—' }}</td>
        </tr>
        <tr>
            <th>Área / Cargo</th>
            <td>{{ $asignacion->empleado?->area?->nombre ?: '—' }} / {{ $asignacion->empleado?->cargo?->nombre ?: '—' }}</td>
        </tr>
        <tr>
            <th>Sede</th>
            <td>{{ $asignacion->empleado?->sede?->nombre ?: '—' }}</td>
        </tr>
        <tr>
            <th>Correo / Teléfono</th>
            <td>{{ $asignacion->empleado?->email ?: '—' }} / {{ $asignacion->empleado?->telefono ?: '—' }}</td>
        </tr>
    </table>

    <h2>Datos del activo</h2>
    <table class="datos">
        <tr>
            <th>Tipo</th>
            <td>{{ $asignacion->activo?->tipo?->nombre ?: '—' }}</td>
        </tr>
        <tr>
            <th>Placa / Serial</th>
            <td>{{ $asignacion->activo?->numero_placa }} / {{ $asignacion->activo?->serial }}</td>
        </tr>
        <tr>
            <th>Marca / Modelo</th>
            <td>{{ $asignacion->activo?->marca ?: '—' }} / {{ $asignacion->activo?->modelo ?: '—' }}</td>
        </tr>
        <tr>
            <th>Especificaciones</th>
            <td>
                Procesador: {{ $asignacion->activo?->procesador ?: '—' }}<br>
                RAM: {{ $asignacion->activo?->memoria_ram ?: '—' }} &middot;
                Disco: {{ $asignacion->activo?->disco_duro ?: '—' }}<br>
                SO: {{ $asignacion->activo?->sistema_operativo ?: '—' }} &middot;
                MAC: {{ $asignacion->activo?->mac ?: '—' }}
            </td>
        </tr>
        <tr>
            <th>Motivo</th>
            <td>{{ $asignacion->motivo ?: 'Asignación de equipo para el desempeño de sus funciones.' }}</td>
        </tr>
    </table>

    <p>
        El colaborador se compromete a utilizar el activo exclusivamente para fines laborales, mantenerlo en buen estado,
        reportar de inmediato cualquier daño, pérdida o robo, y devolverlo en las mismas condiciones en que lo recibe
        cuando la empresa lo solicite o al terminar su vínculo laboral.
    </p>

    <table class="firmas">
        <tr>
            <td>
                <div class="firma-linea">
                    {{ $asignacion->empleado?->nombre_completo }}<br>
                    <small>Colaborador que recibe</small>
                </div>
            </td>
            <td>
                <div class="firma-linea">
                    {{ $asignacion->usuarioAsigna?->nombre_completo ?: 'Área de TI' }}<br>
                    <small>Quien entrega</small>
                </div>
            </td>
        </tr>
    </table>

    <div class="pie">Sistema de Inventarios ACIEL &copy; {{ date('Y') }} &mdash; Documento generado automáticamente</div>
</body>
</html>
