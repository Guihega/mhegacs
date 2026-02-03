<?php

namespace App\Http\Controllers;

use App\Models\SocialPage;
use App\Services\Catalog\SocialNetworkService;

class DashboardController extends Controller
{
    public function index(SocialNetworkService $networkService)
    {
        $networks = $networkService->getActive();

        $pages = SocialPage::whereHas('socialAccount', function ($q) {
            $q->where('user_id', auth()->id())
              ->where('status', 'active');
        })->get();

        return view('dashboard', compact('networks','pages'));
    }
}
