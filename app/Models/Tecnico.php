<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tecnico extends Model
{
    use HasFactory;

    protected $table = 'tecnicos';

    protected $fillable = [
        'nombre_completo',
        'documento',
        'email',
        'telefono',
        'empresa',
        'activo',
    ];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }

    public function mantenimientos()
    {
        return $this->hasMany(Mantenimiento::class, 'id_tecnico');
    }
}
