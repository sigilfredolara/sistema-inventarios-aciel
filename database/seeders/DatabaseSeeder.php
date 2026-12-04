<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PerfilSeeder::class,
            TipoActivoSeeder::class,
        ]);

        if (app()->environment(['local', 'testing'])) {
            $this->call([
                CatalogoDemoSeeder::class,
                UsuarioDemoSeeder::class,
                EmpleadoDemoSeeder::class,
                OperacionDemoSeeder::class,
            ]);
        }
    }
}
