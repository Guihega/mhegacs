<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\SocialApp;
use App\Models\SocialPage;
use App\Models\SocialAccount;

class InstagramAuthController extends Controller
{
    protected function app()
    {
        return SocialApp::where('user_id', Auth::id())
            ->where('provider', 'instagram')
            ->where('active', true)
            ->firstOrFail();
    }

    public function redirect()
    {
        $app = $this->app();

        $query = http_build_query([
            'client_id' => $app->client_id,
            'redirect_uri' => $app->redirect_uri,
            'scope' => 'instagram_basic,instagram_content_publish,pages_show_list',
            'response_type' => 'code',
            'state' => csrf_token(),
        ]);

        // Instagram usa OAuth de Facebook
        return redirect("https://www.facebook.com/v19.0/dialog/oauth?{$query}");
    }

    public function callback()
    {
        $app = $this->app();
        $code = request('code');

        $token = Http::get('https://graph.facebook.com/v19.0/oauth/access_token', [
            'client_id' => $app->client_id,
            'client_secret' => $app->client_secret,
            'redirect_uri' => $app->redirect_uri,
            'code' => $code,
        ])->json();

        if (!isset($token['access_token'])) {
            throw new \Exception('Instagram OAuth failed: ' . json_encode($token));
        }

        $pages = Http::get('https://graph.facebook.com/me/accounts', [
            'access_token' => $token['access_token'],
        ])->json();

        if (!isset($pages['data'])) {
            throw new \Exception('No Facebook pages returned: ' . json_encode($pages));
        }


        foreach ($pages['data'] as $page) {
            $account = SocialAccount::where('user_id', Auth::id())
            ->where('provider', 'instagram')
            ->where('status', 'active')
            ->firstOrFail();

            $ig = Http::get("https://graph.facebook.com/{$page['id']}", [
                'fields' => 'instagram_business_account',
                'access_token' => $token['access_token'],
            ])->json();

            if (!empty($ig['instagram_business_account']['id'])) {

                SocialPage::updateOrCreate(
                    [
                        'user_id' => Auth::id(),
                        'social_account_id' => $account->id,
                        'page_id' => $ig['instagram_business_account']['id'],
                        'provider' => 'instagram',
                    ],
                    [
                        'name' => $page['name'].' (Instagram)',
                        'access_token' => $page['access_token'],
                        'status' => 'active',
                    ]
                );
            }
        }

        return redirect('/integrations')
            ->with('success', 'Instagram conectado correctamente');
    }
}
