<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PerfilMiddleware
{
    /**
     * Permite el paso solo a los perfiles indicados.
     * Uso en rutas: ->middleware('perfil:1,2')
     */
    public function handle(Request $request, Closure $next, string ...$perfiles): Response
    {
        $usuario = $request->user();

        if (! $usuario || ! $usuario->activo) {
            abort(403, 'Su usuario no está habilitado en el sistema.');
        }

        if ($perfiles !== [] && ! in_array((string) $usuario->id_perfil, $perfiles, true)) {
            abort(403, 'No tiene permisos para realizar esta acción.');
        }

        return $next($request);
    }
}
