<?php

namespace Database\Seeders;

use App\Models\TipoActivo;
use Illuminate\Database\Seeder;

class TipoActivoSeeder extends Seeder
{
    public function run(): void
    {
        $tipos = [
            'Monitor',
            'Teclado',
            'Mouse',
            'Laptop',
            'Impresora',
            'Escáner',
            'UPS',
            'Cableado',
            'Tablet',
            'Teléfono IP',
        ];

        foreach ($tipos as $tipo) {
            TipoActivo::firstOrCreate(['nombre' => $tipo], ['activo' => true]);
        }
    }
}
