<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SocialApp;
use App\Models\SocialAccount;
use App\Services\Catalog\SocialNetworkService;

class IntegrationController extends Controller
{
    public function index(SocialNetworkService $networkService)
    {
        $user = Auth::user();

        return view('integrations.index', [
            'networks' => $networkService->getActive(),   // 👈 CATÁLOGO
            'apps' => $user->socialApps,
            'accounts' => $user->socialAccounts,
        ]);
    }

    public function storeApp(Request $request)
    {
        $request->validate([
            'provider' => 'required',
            'client_id' => 'required',
            'client_secret' => 'required',
            'redirect_uri' => 'required|url',
        ]);

        SocialApp::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'provider' => $request->provider,
            ],
            [
                'client_id' => $request->client_id,
                'client_secret' => $request->client_secret,
                'redirect_uri' => $request->redirect_uri,
                'active' => true,
            ]
        );

        return back()->with('success', 'Aplicación guardada correctamente');
    }

    public function destroyApp(SocialApp $app)
    {
        abort_if($app->user_id !== Auth::id(), 403);

        $app->delete();

        return back()->with('success', 'Aplicación eliminada');
    }

    public function disconnectAccount(SocialAccount $account)
    {
        abort_if($account->user_id !== Auth::id(), 403);

        $account->delete();

        return back()->with('success', 'Cuenta desconectada');
    }

    public function testApp(SocialApp $app)
    {
        abort_if($app->user_id !== Auth::id(), 403);

        return match ($app->provider) {
            'facebook' => redirect()->route('facebook.redirect', $app),
            'instagram' => redirect()->route('instagram.redirect', $app),
            'tiktok' => redirect()->route('tiktok.redirect', $app),
            default => back()->withErrors('Proveedor no soportado'),
        };
    }

}
