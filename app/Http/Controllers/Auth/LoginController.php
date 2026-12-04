<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use App\Services\AuditoriaService;
use App\Services\LdapService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(
        Request $request,
        LdapService $ldap,
        AuditoriaService $auditoria
    ): RedirectResponse {
        $datos = $request->validate([
            'username' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'username.required' => 'El usuario es obligatorio.',
            'password.required' => 'La contraseña es obligatoria.',
        ]);

        $llave = 'login:'.Str::lower($datos['username']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($llave, 5)) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Demasiados intentos. Espere un minuto e intente de nuevo.']);
        }

        $usuario = null;

        if ($ldap->habilitado()) {
            $datosLdap = $ldap->autenticar($datos['username'], $datos['password']);

            if ($datosLdap) {
                $email = $datosLdap['email'];

                if ($email && Usuario::where('email', $email)
                    ->where('sam_account_name', '!=', $datosLdap['sam_account_name'])
                    ->exists()) {
                    $email = null;
                }

                $usuario = Usuario::updateOrCreate(
                    ['sam_account_name' => $datosLdap['sam_account_name']],
                    [
                        'nombre_completo' => $datosLdap['nombre_completo'],
                        'email' => $email,
                        'id_perfil' => $datosLdap['id_perfil'],
                        'grupo_ad' => $datosLdap['grupo_ad'],
                    ]
                );
            }
        }

        // Respaldo local: solo habilitado en desarrollo o si se configura.
        if (! $usuario && config('ldap.local_login')) {
            $candidato = Usuario::where('sam_account_name', $datos['username'])->first();

            if ($candidato && $candidato->password && Hash::check($datos['password'], $candidato->password)) {
                $usuario = $candidato;
            }
        }

        if (! $usuario) {
            RateLimiter::hit($llave, 60);

            $auditoria->registrar('LOGIN_DENIED', 'usuarios', null, [
                'username' => $datos['username'],
                'motivo' => 'Credenciales inválidas',
            ]);

            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Credenciales inválidas o error de conexión con el dominio.']);
        }

        if (! $usuario->activo) {
            RateLimiter::hit($llave, 60);

            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Su cuenta está deshabilitada. Contacte al administrador.']);
        }

        RateLimiter::clear($llave);

        Auth::login($usuario);
        $request->session()->regenerate();

        $usuario->forceFill(['ultimo_acceso' => now()])->save();

        $auditoria->registrar('LOGIN', 'usuarios', $usuario->id, [
            'username' => $usuario->sam_account_name,
            'perfil' => $usuario->nombrePerfil(),
        ]);

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request, AuditoriaService $auditoria): RedirectResponse
    {
        $usuario = $request->user();

        if ($usuario) {
            $auditoria->registrar('LOGOUT', 'usuarios', $usuario->id, [
                'username' => $usuario->sam_account_name,
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
