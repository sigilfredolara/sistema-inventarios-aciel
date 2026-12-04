<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asignacion extends Model
{
    use HasFactory;

    protected $table = 'asignaciones';

    protected $fillable = [
        'id_activo',
        'id_empleado',
        'fecha_asignacion',
        'fecha_devolucion',
        'motivo',
        'id_usuario_asigna',
        'id_usuario_recibe',
    ];

    protected function casts(): array
    {
        return [
            'fecha_asignacion' => 'datetime',
            'fecha_devolucion' => 'datetime',
        ];
    }

    public function activo()
    {
        return $this->belongsTo(Activo::class, 'id_activo');
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'id_empleado');
    }

    public function usuarioAsigna()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario_asigna');
    }

    public function usuarioRecibe()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario_recibe');
    }

    public function estaActiva(): bool
    {
        return $this->fecha_devolucion === null;
    }
}
