<?php

namespace App\Services;

use App\Models\AuditoriaLog;
use Illuminate\Support\Facades\Auth;

class AuditoriaService
{
    /**
     * Registra una acción en la bitácora. Nunca interrumpe la operación
     * principal: si falla el registro, se reporta y se continúa.
     */
    public function registrar(
        string $accion,
        ?string $tabla = null,
        int|string|null $registroId = null,
        array $detalles = []
    ): void {
        try {
            $usuario = Auth::user();

            AuditoriaLog::create([
                'usuario_dominio' => $usuario?->sam_account_name,
                'accion' => $accion,
                'tabla_afectada' => $tabla,
                'registro_id' => is_numeric($registroId) ? (int) $registroId : null,
                'detalles_json' => $detalles ?: null,
                'direccion_ip' => request()->ip(),
                'user_agent' => substr((string) request()->userAgent(), 0, 500),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
