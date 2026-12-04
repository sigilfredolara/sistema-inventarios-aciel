<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>{{ $titulo }} - Inventario ACIEL</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; color: #24313f; font-size: 9px; margin: 18px; }
        .cabecera { border-bottom: 2px solid #0C2135; padding-bottom: 8px; margin-bottom: 14px; }
        .cabecera h1 { color: #0C2135; font-size: 16px; margin: 0 0 4px; }
        .cabecera .subtitulo { color: #00A8C3; font-size: 11px; font-weight: bold; }
        .meta { color: #6b7785; font-size: 8px; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; }
        thead th { background: #0C2135; color: #fff; text-align: left; padding: 5px 4px; font-size: 8px; }
        tbody td { border-bottom: 1px solid #e3e8ee; padding: 4px; vertical-align: top; }
        tbody tr:nth-child(even) td { background: #f5f8fa; }
        .pie { margin-top: 14px; color: #8a97a5; font-size: 7.5px; text-align: center; border-top: 1px solid #e3e8ee; padding-top: 6px; }
    </style>
</head>
<body>
    <div class="cabecera">
        <h1>ACIEL &mdash; Sistema de Inventarios</h1>
        <div class="subtitulo">{{ $titulo }}</div>
        <div class="meta">
            Generado el {{ $generado->format('d/m/Y') }} a las {{ $generado->format('H:i') }}
            &middot; {{ count($filas) }} registro(s)
        </div>
    </div>

    <table>
        <thead>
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
                    <td colspan="{{ count($encabezados) }}" style="text-align:center; padding:16px; color:#8a97a5;">
                        No hay datos para este reporte.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pie">Sistema de Inventarios ACIEL &copy; {{ date('Y') }} &mdash; Documento generado automáticamente</div>
</body>
</html>
