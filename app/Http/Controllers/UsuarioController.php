<?php

namespace App\Http\Controllers;

use App\Models\Perfil;
use App\Models\Usuario;
use App\Services\AuditoriaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(): View
    {
        $usuarios = Usuario::with('perfil')
            ->withCount('auditoriaLogs')
            ->orderByDesc('ultimo_acceso')
            ->orderBy('sam_account_name')
            ->paginate(20);

        return view('usuarios.index', [
            'usuarios' => $usuarios,
            'perfiles' => Perfil::orderBy('id')->get(),
        ]);
    }

    public function updatePerfil(Request $request, Usuario $usuario, AuditoriaService $auditoria): RedirectResponse
    {
        $datos = $request->validate([
            'id_perfil' => ['required', 'integer', 'exists:perfiles,id'],
            'activo' => ['nullable', 'boolean'],
        ], [], [
            'id_perfil' => 'perfil',
            'activo' => 'estado',
        ]);

        $activo = $request->boolean('activo');

        if ($usuario->id === $request->user()->id) {
            if (! $activo) {
                return back()->with('error', 'No puede deshabilitar su propio usuario.');
            }

            if ((int) $datos['id_perfil'] !== 1) {
                return back()->with('error', 'No puede quitarse a sí mismo el perfil de Administrador.');
            }
        }

        $usuario->update([
            'id_perfil' => $datos['id_perfil'],
            'activo' => $activo,
        ]);

        $auditoria->registrar('UPDATE', 'usuarios', $usuario->id, [
            'id_perfil' => $datos['id_perfil'],
            'activo' => $activo,
        ]);

        return redirect()
            ->route('usuarios.index')
            ->with('exito', 'Usuario actualizado correctamente.');
    }
}
