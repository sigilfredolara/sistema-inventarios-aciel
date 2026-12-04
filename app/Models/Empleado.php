<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    use HasFactory;

    protected $table = 'empleados';

    protected $fillable = [
        'nombres',
        'apellidos',
        'documento',
        'id_area',
        'id_cargo',
        'id_sede',
        'id_proyecto',
        'email',
        'telefono',
        'activo',
    ];

    protected $appends = ['nombre_completo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim($this->nombres.' '.$this->apellidos);
    }

    public function area()
    {
        return $this->belongsTo(Area::class, 'id_area');
    }

    public function cargo()
    {
        return $this->belongsTo(Cargo::class, 'id_cargo');
    }

    public function sede()
    {
        return $this->belongsTo(Sede::class, 'id_sede');
    }

    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto');
    }

    public function activos()
    {
        return $this->hasMany(Activo::class, 'id_empleado_asignado');
    }

    public function asignaciones()
    {
        return $this->hasMany(Asignacion::class, 'id_empleado');
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopeBuscar($query, ?string $texto)
    {
        if (blank($texto)) {
            return $query;
        }

        return $query->where(function ($consulta) use ($texto) {
            $consulta->where('nombres', 'like', "%{$texto}%")
                ->orWhere('apellidos', 'like', "%{$texto}%")
                ->orWhere('documento', 'like', "%{$texto}%");
        });
    }
}
