<?php

namespace App\Services\Catalog;

use Illuminate\Support\Facades\DB;

class SocialNetworkService
{
    public function getActive()
    {
        return DB::select('CALL sp_get_active_social_networks()');
    }
}
