<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SocialNetworksSeeder extends Seeder
{
    public function run()
    {
        $activeId = DB::table('social_network_statuses')
                        ->where('code', 'active')
                        ->value('id');

        DB::table('social_networks')->truncate();

        DB::table('social_networks')->insert([
            [
                'code' => 'facebook',
                'name' => 'Facebook',
                'status_id' => $activeId
            ],
            [
                'code' => 'instagram',
                'name' => 'Instagram',
                'status_id' => $activeId
            ],
            [
                'code' => 'threads',
                'name' => 'Threads',
                'status_id' => $activeId
            ]
        ]);
    }
}
