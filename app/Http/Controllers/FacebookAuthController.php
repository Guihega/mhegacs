<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\SocialAccount;
use App\Models\SocialPage;

class FacebookAuthController extends Controller
{
    protected function app()
    {
        return \App\Models\SocialApp::where('user_id', Auth::id())
            ->where('provider', 'facebook')
            ->where('active', true)
            ->firstOrFail();
    }

    public function redirect()
    {
        $app = $this->app();

        $query = http_build_query([
            'client_id'     => $app->client_id,
            'redirect_uri'  => $app->redirect_uri,
            'response_type'=> 'code',
            'scope' => implode(',', [
                'pages_show_list',
                'pages_read_engagement',
                'pages_manage_metadata',
                'instagram_basic',
                'instagram_content_publish'
            ]),
            'state' => csrf_token(),
        ]);

        return redirect("https://www.facebook.com/v19.0/dialog/oauth?$query");
    }

    public function callback()
    {
        $app  = $this->app();
        $code = request('code');

        /*
        |--------------------------------------------------------------------------
        | 1. Intercambiar code por user access token
        |--------------------------------------------------------------------------
        */

        $token = Http::get('https://graph.facebook.com/v19.0/oauth/access_token', [
            'client_id'     => $app->client_id,
            'client_secret'=> $app->client_secret,
            'redirect_uri' => $app->redirect_uri,
            'code'         => $code,
        ])->json();

        if (!isset($token['access_token'])) {
            throw new \Exception('Facebook OAuth failed: ' . json_encode($token));
        }

        /*
        |--------------------------------------------------------------------------
        | 2. Obtener usuario Facebook
        |--------------------------------------------------------------------------
        */

        $user = Http::get('https://graph.facebook.com/me', [
            'access_token' => $token['access_token'],
        ])->json();

        /*
        |--------------------------------------------------------------------------
        | 3. Guardar SocialAccount (Facebook)
        |--------------------------------------------------------------------------
        */

        $account = SocialAccount::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'provider' => 'facebook',
                'provider_user_id' => $user['id'],
            ],
            [
                'access_token' => $token['access_token'],
                'expires_at'   => now()->addSeconds($token['expires_in'] ?? 3600),
                'status'       => 'active',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | 4. Traer páginas Facebook
        |--------------------------------------------------------------------------
        */

        $pages = Http::get('https://graph.facebook.com/me/accounts', [
            'access_token' => $token['access_token'],
        ])->json();

        if (!isset($pages['data'])) {
            throw new \Exception('No Facebook pages returned: ' . json_encode($pages));
        }

        /*
        |--------------------------------------------------------------------------
        | 5. Guardar páginas + buscar Instagram Business
        |--------------------------------------------------------------------------
        */

        foreach ($pages['data'] as $page) {

            // ---- Facebook Page ----

            SocialPage::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'social_account_id' => $account->id,
                    'page_id' => $page['id'],
                    'provider' => 'facebook',
                ],
                [
                    'name' => $page['name'],
                    'access_token' => $page['access_token'],
                    'status' => 'active',
                ]
            );

            // ---- Buscar Instagram vinculado ----

            $ig = Http::get("https://graph.facebook.com/{$page['id']}", [
                'fields' => 'instagram_business_account',
                'access_token' => $page['access_token'], // 👈 SIEMPRE page token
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
                        'name' => $page['name'] . ' (Instagram)',
                        'access_token' => $page['access_token'],
                        'status' => 'active',
                    ]
                );
            }
        }

        return redirect('/integrations')
            ->with('success', 'Facebook e Instagram conectados correctamente');
    }
}
