<?php

use App\Http\Controllers\ActivoController;
use App\Http\Controllers\AsignacionController;
use App\Http\Controllers\AuditoriaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\MantenimientoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::get('/login', [LoginController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/logout', [LoginController::class, 'logout'])->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ------------------------------------------------------------------
    // Catálogos (áreas, cargos, sedes, proyectos, tipos, técnicos)
    // ------------------------------------------------------------------
    $recursos = ['areas', 'cargos', 'sedes', 'proyectos', 'tipos-activo', 'tecnicos'];

    Route::redirect('/catalogos', '/catalogos/tipo_activo');

    Route::get('/catalogos/{recurso}', [CatalogoController::class, 'index'])
        ->whereIn('recurso', ['tipo_activo'])
        ->name('catalogos.legacy.index');
    Route::get('/catalogos/{recurso}/nuevo', [CatalogoController::class, 'create'])
        ->whereIn('recurso', ['tipo_activo']);
    Route::post('/catalogos/{recurso}', [CatalogoController::class, 'store'])
        ->whereIn('recurso', ['tipo_activo'])
        ->middleware('perfil:1,2');
    Route::get('/catalogos/{recurso}/{id}/editar', [CatalogoController::class, 'edit'])
        ->whereIn('recurso', ['tipo_activo'])
        ->whereNumber('id');
    Route::post('/catalogos/{recurso}/{id}', [CatalogoController::class, 'update'])
        ->whereIn('recurso', ['tipo_activo'])
        ->whereNumber('id')
        ->middleware('perfil:1,2');
    Route::post('/catalogos/{recurso}/{id}/eliminar', [CatalogoController::class, 'destroy'])
        ->whereIn('recurso', ['tipo_activo'])
        ->whereNumber('id')
        ->middleware('perfil:1,2');

    Route::get('/{recurso}', [CatalogoController::class, 'index'])
        ->whereIn('recurso', $recursos)
        ->name('catalogos.index');
    Route::get('/{recurso}/nuevo', [CatalogoController::class, 'create'])
        ->whereIn('recurso', $recursos);
    Route::post('/{recurso}', [CatalogoController::class, 'store'])
        ->whereIn('recurso', $recursos)
        ->middleware('perfil:1,2');
    Route::get('/{recurso}/{id}/editar', [CatalogoController::class, 'edit'])
        ->whereIn('recurso', $recursos)
        ->whereNumber('id');
    Route::post('/{recurso}/{id}', [CatalogoController::class, 'update'])
        ->whereIn('recurso', $recursos)
        ->whereNumber('id')
        ->middleware('perfil:1,2');
    Route::post('/{recurso}/{id}/eliminar', [CatalogoController::class, 'destroy'])
        ->whereIn('recurso', $recursos)
        ->whereNumber('id')
        ->middleware('perfil:1,2');

    // ------------------------------------------------------------------
    // Empleados
    // ------------------------------------------------------------------
    Route::get('/empleados', [EmpleadoController::class, 'index'])->name('empleados.index');
    Route::get('/empleados/nuevo', [EmpleadoController::class, 'create'])
        ->middleware('perfil:1,2')
        ->name('empleados.create');
    Route::post('/empleados', [EmpleadoController::class, 'store'])
        ->middleware('perfil:1,2')
        ->name('empleados.store');
    Route::get('/empleados/{empleado}', [EmpleadoController::class, 'show'])->name('empleados.show');
    Route::get('/empleados/{empleado}/editar', [EmpleadoController::class, 'edit'])
        ->middleware('perfil:1,2')
        ->name('empleados.edit');
    Route::post('/empleados/{empleado}', [EmpleadoController::class, 'update'])
        ->middleware('perfil:1,2')
        ->name('empleados.update');
    Route::post('/empleados/{empleado}/eliminar', [EmpleadoController::class, 'destroy'])
        ->middleware('perfil:1,2')
        ->name('empleados.destroy');

    // ------------------------------------------------------------------
    // Activos y fotografías
    // ------------------------------------------------------------------
    Route::get('/activos', [ActivoController::class, 'index'])->name('activos.index');
    Route::get('/activos/nuevo', [ActivoController::class, 'create'])
        ->middleware('perfil:1,2')
        ->name('activos.create');
    Route::post('/activos', [ActivoController::class, 'store'])
        ->middleware('perfil:1,2')
        ->name('activos.store');
    Route::get('/activos/{activo}', [ActivoController::class, 'show'])->name('activos.show');
    Route::get('/activos/{activo}/editar', [ActivoController::class, 'edit'])
        ->middleware('perfil:1,2')
        ->name('activos.edit');
    Route::post('/activos/{activo}', [ActivoController::class, 'update'])
        ->middleware('perfil:1,2')
        ->name('activos.update');
    Route::post('/activos/{activo}/eliminar', [ActivoController::class, 'destroy'])
        ->middleware('perfil:1,2')
        ->name('activos.destroy');
    Route::post('/activos/{activo}/fotos', [ActivoController::class, 'storeFoto'])
        ->middleware('perfil:1,2')
        ->name('activos.fotos.store');
    Route::post('/activos/{activo}/fotos/{foto}/eliminar', [ActivoController::class, 'destroyFoto'])
        ->middleware('perfil:1,2')
        ->name('activos.fotos.destroy');
    Route::post('/activos/{activo}/fotos/{foto}/principal', [ActivoController::class, 'fotoPrincipal'])
        ->middleware('perfil:1,2')
        ->name('activos.fotos.principal');

    // ------------------------------------------------------------------
    // Asignaciones y devoluciones
    // ------------------------------------------------------------------
    Route::get('/asignaciones', [AsignacionController::class, 'index'])->name('asignaciones.index');
    Route::get('/asignaciones/nueva', [AsignacionController::class, 'create'])
        ->middleware('perfil:1,2')
        ->name('asignaciones.create');
    Route::post('/asignaciones', [AsignacionController::class, 'store'])
        ->middleware('perfil:1,2')
        ->name('asignaciones.store');
    Route::get('/asignaciones/{asignacion}/devolver', [AsignacionController::class, 'devolverForm'])
        ->middleware('perfil:1,2')
        ->name('asignaciones.devolver');
    Route::post('/asignaciones/{asignacion}/devolver', [AsignacionController::class, 'devolver'])
        ->middleware('perfil:1,2')
        ->name('asignaciones.devolver.store');
    Route::get('/asignaciones/{asignacion}/acta', [AsignacionController::class, 'acta'])
        ->name('asignaciones.acta');

    // ------------------------------------------------------------------
    // Mantenimientos
    // ------------------------------------------------------------------
    Route::get('/mantenimientos', [MantenimientoController::class, 'index'])->name('mantenimientos.index');
    Route::get('/mantenimientos/nuevo', [MantenimientoController::class, 'create'])
        ->middleware('perfil:1,2')
        ->name('mantenimientos.create');
    Route::post('/mantenimientos', [MantenimientoController::class, 'store'])
        ->middleware('perfil:1,2')
        ->name('mantenimientos.store');
    Route::get('/mantenimientos/{mantenimiento}/realizar', [MantenimientoController::class, 'realizarForm'])
        ->middleware('perfil:1,2')
        ->name('mantenimientos.realizar');
    Route::post('/mantenimientos/{mantenimiento}/realizar', [MantenimientoController::class, 'realizar'])
        ->middleware('perfil:1,2')
        ->name('mantenimientos.realizar.store');
    Route::post('/mantenimientos/{mantenimiento}/completar', [MantenimientoController::class, 'completar'])
        ->middleware('perfil:1,2')
        ->name('mantenimientos.completar');

    // ------------------------------------------------------------------
    // Reportes
    // ------------------------------------------------------------------
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('/reportes/mantenimientos/programados/pdf', [ReporteController::class, 'pdfProgramados'])
        ->name('reportes.programados.pdf');
    Route::get('/reportes/asignacion/{asignacion}/pdf', [ReporteController::class, 'pdfAsignacion'])
        ->name('reportes.asignacion.pdf');
    Route::get('/reportes/{tipo}/excel', [ReporteController::class, 'excel'])
        ->whereIn('tipo', ['empleados', 'activos', 'asignaciones', 'mantenimientos', 'auditoria', 'garantias'])
        ->name('reportes.excel');
    Route::get('/reportes/{tipo}/pdf', [ReporteController::class, 'pdf'])
        ->whereIn('tipo', ['empleados', 'activos', 'asignaciones', 'mantenimientos', 'auditoria', 'garantias'])
        ->name('reportes.pdf');

    // ------------------------------------------------------------------
    // Administración
    // ------------------------------------------------------------------
    Route::middleware('perfil:1')->group(function () {
        Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
        Route::post('/usuarios/{usuario}/perfil', [UsuarioController::class, 'updatePerfil'])
            ->name('usuarios.perfil');

        Route::get('/auditoria', [AuditoriaController::class, 'index'])->name('auditoria.index');
    });
});
