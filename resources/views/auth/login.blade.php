<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión - Inventario ACIEL</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/aciel-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/componentes.css') }}">
</head>
<body class="login-bg d-flex align-items-center justify-content-center py-4">
    <div class="container" style="max-width: 430px;">
        <div class="card login-card">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <img src="{{ asset('img/logo-aciel.png') }}" alt="ACIEL" height="58" class="mb-3">
                    <h1 class="h4 text-aciel-primary fw-bold mb-1">Inventario ACIEL</h1>
                    <p class="text-muted small mb-0">Sistema de gestión de activos tecnológicos</p>
                </div>

                @include('partials.alertas')

                <form method="POST" action="{{ route('login') }}" autocomplete="on">
                    @csrf

                    <div class="mb-3">
                        <label for="username" class="form-label fw-semibold">Usuario de dominio</label>
                        <input type="text"
                               id="username"
                               name="username"
                               value="{{ old('username') }}"
                               class="form-control form-control-lg @error('username') is-invalid @enderror"
                               placeholder="usuario"
                               autocomplete="username"
                               autofocus
                               required>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Contraseña</label>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control form-control-lg"
                               placeholder="••••••••"
                               autocomplete="current-password"
                               required>
                    </div>

                    <button type="submit" class="btn btn-aciel btn-lg w-100">Ingresar</button>
                </form>

                @if(app()->environment('local'))
                    <div class="alert alert-info small mt-4 mb-0">
                        <strong>Acceso local de desarrollo:</strong><br>
                        Usuarios: <code>admin</code>, <code>operador</code>, <code>consulta</code><br>
                        Contraseña: <code>admin123</code>
                    </div>
                @endif
            </div>
        </div>
        <p class="text-center text-white-50 small mt-3 mb-0">Sistema de Inventarios ACIEL &copy; {{ date('Y') }}</p>
    </div>
</body>
</html>
