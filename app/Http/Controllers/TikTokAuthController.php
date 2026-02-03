<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\SocialAccount;
use App\Models\SocialApp;
use App\Models\SocialPage;

class TikTokAuthController extends Controller
{
    protected function app()
    {
        return SocialApp::where('user_id', Auth::id())
            ->where('provider', 'tiktok')
            ->where('active', true)
            ->firstOrFail();
    }

    public function redirect()
    {
        $app = $this->app();

        $query = http_build_query([
            'client_key' => $app->client_id,
            'scope' => 'user.info.basic,video.upload,video.publish',
            'response_type' => 'code',
            'redirect_uri' => $app->redirect_uri,
            'state' => csrf_token(),
        ]);

        return redirect("https://www.tiktok.com/v2/auth/authorize/?{$query}");
    }

    public function callback()
    {
        $app = $this->app();
        $code = request('code');

        $response = Http::asForm()->post(
            'https://open.tiktokapis.com/v2/oauth/token/',
            [
                'client_key' => $app->client_id,
                'client_secret' => $app->client_secret,
                'code' => $code,
                'grant_type' => 'authorization_code',
                'redirect_uri' => $app->redirect_uri,
            ]
        );

        $data = $response->json();

        if (!isset($data['access_token'], $data['open_id'])) {
            throw new \Exception('TikTok token failed: '.json_encode($data));
        }

        $account = SocialAccount::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'provider' => 'tiktok',
                'provider_user_id' => $data['open_id'],
            ],
            [
                'access_token' => $data['access_token'],
                'refresh_token' => $data['refresh_token'] ?? null,
                'expires_at' => now()->addSeconds($data['expires_in']),
                'status' => 'active',
            ]
        );

        $user = Http::get(
            'https://open.tiktokapis.com/v2/user/info/',
            [
                'access_token' => $data['access_token'],
                'fields' => 'open_id,display_name',
            ]
        )->json();

        if (!isset($user['data'])) {
            throw new \Exception('TikTok user info failed: '.json_encode($user));
        }

        $openId = $user['data']['open_id'] ?? $data['open_id'];
        $name   = $user['data']['display_name'] ?? 'TikTok Account';

        SocialPage::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'social_account_id' => $account->id,
                'page_id' => $openId,
                'provider' => 'tiktok',
            ],
            [
                'name' => $name,
                'access_token' => $data['access_token'],
                'status' => 'active',
            ]
        );

        return redirect('/integrations')
            ->with('success', 'TikTok conectado correctamente');
    }

}
