<?php

namespace App\Models;

use App\Enums\EstadoMantenimiento;
use App\Enums\TipoMantenimiento;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mantenimiento extends Model
{
    use HasFactory;

    protected $table = 'mantenimientos';

    protected $fillable = [
        'id_activo',
        'id_tecnico',
        'tipo',
        'descripcion',
        'fecha_programada',
        'fecha_realizacion',
        'costo',
        'proveedor',
        'estado',
        'id_usuario_registra',
    ];

    protected function casts(): array
    {
        return [
            'fecha_programada' => 'date',
            'fecha_realizacion' => 'date',
            'costo' => 'decimal:2',
            'tipo' => TipoMantenimiento::class,
            'estado' => EstadoMantenimiento::class,
        ];
    }

    public function activo()
    {
        return $this->belongsTo(Activo::class, 'id_activo');
    }

    public function tecnico()
    {
        return $this->belongsTo(Tecnico::class, 'id_tecnico');
    }

    public function usuarioRegistra()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario_registra');
    }

    public function etiquetaTipo(): string
    {
        return $this->tipo instanceof TipoMantenimiento ? $this->tipo->value : (string) $this->tipo;
    }

    public function etiquetaEstado(): string
    {
        return $this->estado instanceof EstadoMantenimiento ? $this->estado->value : (string) $this->estado;
    }

    public function colorEstado(): string
    {
        return $this->estado instanceof EstadoMantenimiento ? $this->estado->color() : 'secondary';
    }
}
