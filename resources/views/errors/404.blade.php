<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Página no encontrada - Inventario ACIEL</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/aciel-theme.css') }}">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh;">
    <div class="text-center px-3" style="max-width: 520px;">
        <div class="display-1 fw-bold text-aciel-primary">404</div>
        <h1 class="h4 mb-2">Página no encontrada</h1>
        <p class="text-muted">La ruta solicitada no existe o el registro fue eliminado.</p>
        <a href="{{ url('/dashboard') }}" class="btn btn-aciel">Volver al dashboard</a>
    </div>
</body>
</html>
