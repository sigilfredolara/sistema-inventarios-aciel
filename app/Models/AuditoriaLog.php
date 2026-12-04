<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditoriaLog extends Model
{
    use HasFactory;

    protected $table = 'auditoria_logs';

    public $timestamps = false;

    protected $fillable = [
        'usuario_dominio',
        'accion',
        'tabla_afectada',
        'registro_id',
        'detalles_json',
        'direccion_ip',
        'user_agent',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'detalles_json' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_dominio', 'sam_account_name');
    }
}
