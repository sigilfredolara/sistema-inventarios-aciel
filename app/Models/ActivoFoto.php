<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivoFoto extends Model
{
    use HasFactory;

    protected $table = 'activos_fotos';

    protected $fillable = [
        'id_activo',
        'nombre_original',
        'nombre_archivo',
        'ruta',
        'descripcion',
        'es_principal',
        'id_usuario_subio',
    ];

    protected function casts(): array
    {
        return ['es_principal' => 'boolean'];
    }

    public function activo()
    {
        return $this->belongsTo(Activo::class, 'id_activo');
    }

    public function usuarioSubio()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario_subio');
    }

    public function url(): string
    {
        return asset($this->ruta);
    }
}
