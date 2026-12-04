<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Dashboard') - Inventario ACIEL</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/aciel-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/componentes.css') }}">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>📦</text></svg>">
</head>
<body>
@php
    $usuario = auth()->user();
    $ruta = trim(request()->path(), '/');
    $es = fn (string $prefijo) => $ruta === $prefijo || str_starts_with($ruta, $prefijo.'/');
    $organizacion = $es('areas') || $es('cargos') || $es('sedes') || $es('proyectos')
        || $es('tecnicos') || $es('catalogos') || $es('tipos-activo');
@endphp

<nav class="navbar navbar-aciel sticky-top py-2">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center gap-2 text-white" href="{{ route('dashboard') }}">
            <img src="{{ asset('img/logo-aciel.png') }}" alt="ACIEL" height="34">
            <span>Inventario ACIEL</span>
        </a>

        <div class="nav-aciel-inner">
            <div class="nav-aciel-links">
                <a href="{{ route('dashboard') }}" class="{{ $ruta === 'dashboard' ? 'activo' : '' }}">Dashboard</a>

                <details class="nav-grupo" @if($organizacion) open @endif>
                    <summary class="{{ $organizacion ? 'activo' : '' }}">Organización</summary>
                    <div class="nav-submenu">
                        <a href="{{ url('areas') }}" class="{{ $es('areas') ? 'activo' : '' }}">Áreas</a>
                        <a href="{{ url('cargos') }}" class="{{ $es('cargos') ? 'activo' : '' }}">Cargos</a>
                        <a href="{{ url('sedes') }}" class="{{ $es('sedes') ? 'activo' : '' }}">Sedes</a>
                        <a href="{{ url('proyectos') }}" class="{{ $es('proyectos') ? 'activo' : '' }}">Proyectos</a>
                        <a href="{{ url('tecnicos') }}" class="{{ $es('tecnicos') ? 'activo' : '' }}">Técnicos</a>
                        <div class="separador"></div>
                        <a href="{{ url('catalogos/tipo_activo') }}" class="{{ $es('catalogos') || $es('tipos-activo') ? 'activo' : '' }}">Tipos de activo</a>
                    </div>
                </details>

                <a href="{{ route('empleados.index') }}" class="{{ $es('empleados') ? 'activo' : '' }}">Empleados</a>
                <a href="{{ route('activos.index') }}" class="{{ $es('activos') ? 'activo' : '' }}">Activos</a>
                <a href="{{ route('asignaciones.index') }}" class="{{ $es('asignaciones') ? 'activo' : '' }}">Asignaciones</a>
                <a href="{{ route('mantenimientos.index') }}" class="{{ $es('mantenimientos') ? 'activo' : '' }}">Mantenimiento</a>

                @if($usuario->esAdministrador())
                    <details class="nav-grupo" @if($es('usuarios') || $es('auditoria') || $es('reportes')) open @endif>
                        <summary>Administración</summary>
                        <div class="nav-submenu">
                            <a href="{{ route('usuarios.index') }}" class="{{ $es('usuarios') ? 'activo' : '' }}">Usuarios</a>
                            <a href="{{ route('auditoria.index') }}" class="{{ $es('auditoria') ? 'activo' : '' }}">Auditoría</a>
                            <div class="separador"></div>
                            <a href="{{ route('reportes.index') }}" class="{{ $es('reportes') ? 'activo' : '' }}">Reportes</a>
                        </div>
                    </details>
                @else
                    <a href="{{ route('reportes.index') }}" class="{{ $es('reportes') ? 'activo' : '' }}">Reportes</a>
                @endif
            </div>

            <div class="nav-aciel-links nav-usuario">
                <details class="nav-grupo">
                    <summary>
                        <span class="badge bg-aciel">{{ mb_substr($usuario->nombrePerfil(), 0, 1) }}</span>
                        {{ $usuario->nombre_completo ?: $usuario->sam_account_name }}
                    </summary>
                    <div class="nav-submenu nav-submenu-right">
                        <span class="d-block px-3 py-1 text-muted small">{{ $usuario->sam_account_name }}</span>
                        <span class="d-block px-3 pb-2"><span class="badge bg-aciel">{{ $usuario->nombrePerfil() }}</span></span>
                        <div class="separador"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-link text-start w-100 text-danger text-decoration-none px-3 py-1">Cerrar sesión</button>
                        </form>
                    </div>
                </details>
            </div>
        </div>
    </div>
</nav>

<div class="barra-titulo">
    <h1>@yield('titulo', 'Dashboard')</h1>
    <small class="text-muted">{{ $usuario->nombrePerfil() }}</small>
</div>

<main class="container-fluid px-4 py-3">
    <div class="alertas">@include('partials.alertas')</div>
    @yield('contenido')
</main>

<footer class="text-center text-muted small py-3">
    Sistema de Inventarios ACIEL &copy; {{ date('Y') }}
</footer>
</body>
</html>
