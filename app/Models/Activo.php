<?php

namespace App\Models;

use App\Enums\EstadoActivo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Eloquent del activo fijo del sistema de inventarios ACIEL.
 *
 * <p>Representa un bien del inventario (tipo {@see TipoActivo}, empleado
 * asignado, estado {@see EstadoActivo}, fotografias {@see ActivoFoto},
 * asignaciones y mantenimientos). El borrado es logico mediante el flag
 * {@code $activo}, conservando el historico.</p>
 */
class Activo extends Model
{
    use HasFactory;

    /** Tabla MySQL asociada. */
    protected $table = 'activos';

    /**
     * Atributos masivos permitidos (proteccion contra mass-assignment).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'numero_placa',
        'serial',
        'modelo',
        'marca',
        'id_tipo',
        'id_empleado_asignado',
        'estado',
        'ubicacion_fisica',
        'fecha_compra',
        'fecha_fin_garantia',
        'valor',
        'observaciones',
        'procesador',
        'memoria_ram',
        'disco_duro',
        'sistema_operativo',
        'mac',
        'paquete_office',
        'antivirus',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'fecha_compra' => 'date',
            'fecha_fin_garantia' => 'date',
            'valor' => 'decimal:2',
            'activo' => 'boolean',
            'estado' => EstadoActivo::class,
        ];
    }

    public function tipo()
    {
        return $this->belongsTo(TipoActivo::class, 'id_tipo');
    }

    public function empleadoAsignado()
    {
        return $this->belongsTo(Empleado::class, 'id_empleado_asignado');
    }

    public function fotos()
    {
        return $this->hasMany(ActivoFoto::class, 'id_activo')->orderByDesc('es_principal');
    }

    public function fotoPrincipal()
    {
        return $this->hasOne(ActivoFoto::class, 'id_activo')->where('es_principal', true);
    }

    public function asignaciones()
    {
        return $this->hasMany(Asignacion::class, 'id_activo');
    }

    public function mantenimientos()
    {
        return $this->hasMany(Mantenimiento::class, 'id_activo');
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
            $consulta->where('serial', 'like', "%{$texto}%")
                ->orWhere('modelo', 'like', "%{$texto}%")
                ->orWhere('marca', 'like', "%{$texto}%")
                ->orWhere('numero_placa', 'like', "%{$texto}%");
        });
    }

    public function etiquetaEstado(): string
    {
        return $this->estado instanceof EstadoActivo
            ? $this->estado->value
            : (string) $this->estado;
    }

    public function colorEstado(): string
    {
        return $this->estado instanceof EstadoActivo
            ? $this->estado->color()
            : 'secondary';
    }
}
