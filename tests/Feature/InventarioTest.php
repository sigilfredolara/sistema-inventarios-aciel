<?php

namespace Tests\Feature;

use App\Enums\EstadoActivo;
use App\Enums\EstadoMantenimiento;
use App\Models\Activo;
use App\Models\ActivoFoto;
use App\Models\Area;
use App\Models\Asignacion;
use App\Models\Empleado;
use App\Models\Mantenimiento;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class InventarioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_un_invitado_es_redirigido_al_login(): void
    {
        $this->get('/activos')->assertRedirect('/login');
    }

    public function test_un_administrador_puede_iniciar_sesion(): void
    {
        $admin = Usuario::where('sam_account_name', 'admin')->firstOrFail();

        $respuesta = $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ]);

        $respuesta->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_credenciales_invalidas_no_autentican(): void
    {
        $this->post('/login', [
            'username' => 'admin',
            'password' => 'incorrecta',
        ]);

        $this->assertGuest();
    }

    public function test_el_perfil_consulta_no_puede_administrar_usuarios_ni_catalogos(): void
    {
        $consulta = Usuario::where('sam_account_name', 'consulta')->firstOrFail();

        $this->actingAs($consulta)->get('/usuarios')->assertForbidden();
        $this->actingAs($consulta)->get('/auditoria')->assertForbidden();
        $this->actingAs($consulta)->post('/areas', ['nombre' => 'No permitida'])->assertForbidden();
    }

    public function test_un_administrador_puede_gestionar_un_catalogo(): void
    {
        $admin = Usuario::where('sam_account_name', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->post('/areas', ['nombre' => 'Área de Pruebas', 'activo' => '1'])
            ->assertRedirect(route('catalogos.index', ['recurso' => 'areas']));

        $area = Area::where('nombre', 'Área de Pruebas')->firstOrFail();
        $this->assertTrue($area->activo);

        $this->actingAs($admin)
            ->post("/areas/{$area->id}", ['nombre' => 'Área de Pruebas Editada', 'activo' => '1'])
            ->assertRedirect(route('catalogos.index', ['recurso' => 'areas']));

        $this->assertDatabaseHas('areas', ['id' => $area->id, 'nombre' => 'Área de Pruebas Editada']);

        $this->actingAs($admin)
            ->post("/areas/{$area->id}/eliminar")
            ->assertRedirect(route('catalogos.index', ['recurso' => 'areas']));

        $this->assertFalse($area->fresh()->activo);
    }

    public function test_flujo_completo_de_asignacion_y_devolucion(): void
    {
        $admin = Usuario::where('sam_account_name', 'admin')->firstOrFail();
        $activo = Activo::where('estado', EstadoActivo::Disponible->value)->firstOrFail();
        $empleado = Empleado::where('activo', true)->firstOrFail();

        $this->actingAs($admin)
            ->post('/asignaciones', [
                'id_activo' => $activo->id,
                'id_empleado' => $empleado->id,
                'motivo' => 'Asignación de prueba',
            ])
            ->assertRedirect(route('asignaciones.index'));

        $activo->refresh();
        $this->assertSame(EstadoActivo::Asignado, $activo->estado);
        $this->assertSame($empleado->id, $activo->id_empleado_asignado);

        $asignacion = Asignacion::where('id_activo', $activo->id)
            ->whereNull('fecha_devolucion')
            ->firstOrFail();

        $this->actingAs($admin)
            ->get("/asignaciones/{$asignacion->id}/acta")
            ->assertOk()
            ->assertSee('ACTA DE ASIGNACI');

        $this->actingAs($admin)
            ->get("/reportes/asignacion/{$asignacion->id}/pdf")
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($admin)
            ->post("/asignaciones/{$asignacion->id}/devolver", [
                'motivo' => 'Devolución de prueba',
                'estado_final' => EstadoActivo::Disponible->value,
            ])
            ->assertRedirect(route('asignaciones.index'));

        $this->assertNotNull($asignacion->fresh()->fecha_devolucion);
        $this->assertSame(EstadoActivo::Disponible, $activo->fresh()->estado);
        $this->assertNull($activo->fresh()->id_empleado_asignado);
    }

    public function test_flujo_completo_de_mantenimiento(): void
    {
        $admin = Usuario::where('sam_account_name', 'admin')->firstOrFail();
        $activo = Activo::where('estado', EstadoActivo::Disponible->value)->firstOrFail();

        $this->actingAs($admin)
            ->post('/mantenimientos', [
                'id_activo' => $activo->id,
                'tipo' => 'Preventivo',
                'estado' => EstadoMantenimiento::Pendiente->value,
                'fecha_programada' => now()->toDateString(),
                'descripcion' => 'Mantenimiento de prueba',
            ])
            ->assertRedirect(route('mantenimientos.index'));

        $mantenimiento = Mantenimiento::where('id_activo', $activo->id)->latest('id')->firstOrFail();
        $this->assertSame(EstadoActivo::Mantenimiento, $activo->fresh()->estado);

        $this->actingAs($admin)
            ->post("/mantenimientos/{$mantenimiento->id}/realizar", [
                'fecha_realizacion' => now()->toDateString(),
                'costo' => '1500',
                'descripcion' => 'Mantenimiento realizado',
                'estado_final' => EstadoActivo::Disponible->value,
            ])
            ->assertRedirect(route('mantenimientos.index'));

        $this->assertSame(EstadoMantenimiento::Completado, $mantenimiento->fresh()->estado);
        $this->assertSame(EstadoActivo::Disponible, $activo->fresh()->estado);
    }

    public function test_se_puede_subir_y_eliminar_una_fotografia_de_un_activo(): void
    {
        $admin = Usuario::where('sam_account_name', 'admin')->firstOrFail();
        $activo = Activo::firstOrFail();

        $this->actingAs($admin)
            ->post("/activos/{$activo->id}/fotos", [
                'foto' => UploadedFile::fake()->image('equipo.jpg', 120, 80),
                'descripcion' => 'Fotografía de prueba',
                'es_principal' => '1',
            ])
            ->assertRedirect(route('activos.show', $activo));

        $foto = ActivoFoto::where('id_activo', $activo->id)
            ->where('nombre_original', 'equipo.jpg')
            ->firstOrFail();

        $this->assertTrue($foto->es_principal);
        $this->assertFileExists(public_path($foto->ruta));

        $this->actingAs($admin)
            ->post("/activos/{$activo->id}/fotos/{$foto->id}/eliminar")
            ->assertRedirect(route('activos.show', $activo));

        $this->assertDatabaseMissing('activos_fotos', ['id' => $foto->id]);
        $this->assertFileDoesNotExist(public_path($foto->ruta));
    }

    public function test_las_paginas_no_incluyen_javascript(): void
    {
        $admin = Usuario::where('sam_account_name', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertDontSee('<script', false);
    }

    public function test_los_reportes_excel_se_descargan(): void
    {
        $admin = Usuario::where('sam_account_name', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->get('/reportes/activos/excel')
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_los_reportes_pdf_se_generan(): void
    {
        $admin = Usuario::where('sam_account_name', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->get('/reportes/activos/pdf')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
