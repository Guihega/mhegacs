<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SocialNetworkStatusSeeder extends Seeder
{
    public function run()
    {
        DB::table('social_network_statuses')->truncate();

        DB::table('social_network_statuses')->insert([
            [
                'code' => 'active',
                'name' => 'Activo',
                'description' => 'Red social disponible y operativa'
            ],
            [
                'code' => 'inactive',
                'name' => 'Inactivo',
                'description' => 'Deshabilitada por el usuario'
            ],
            [
                'code' => 'suspended',
                'name' => 'Suspendido',
                'description' => 'Suspendida por políticas o error'
            ],
            [
                'code' => 'archived',
                'name' => 'Archivado',
                'description' => 'Histórica, solo lectura'
            ],
        ]);
    }
}
