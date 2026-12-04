<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'sam_account_name',
        'nombre_completo',
        'email',
        'id_perfil',
        'grupo_ad',
        'ultimo_acceso',
        'activo',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'ultimo_acceso' => 'datetime',
            'activo' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function perfil()
    {
        return $this->belongsTo(Perfil::class, 'id_perfil');
    }

    public function asignacionesRealizadas()
    {
        return $this->hasMany(Asignacion::class, 'id_usuario_asigna');
    }

    public function mantenimientosRegistrados()
    {
        return $this->hasMany(Mantenimiento::class, 'id_usuario_registra');
    }

    public function auditoriaLogs()
    {
        return $this->hasMany(AuditoriaLog::class, 'usuario_dominio', 'sam_account_name');
    }

    public function esAdministrador(): bool
    {
        return (int) $this->id_perfil === 1;
    }

    public function puedeEscribir(): bool
    {
        return in_array((int) $this->id_perfil, [1, 2], true);
    }

    public function nombrePerfil(): string
    {
        return $this->perfil?->nombre ?? 'Sin perfil';
    }
}
