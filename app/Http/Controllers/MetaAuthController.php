<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Http;
use App\Models\SocialAccount;
use App\Models\SocialPage;
use App\Models\User;
use Illuminate\Support\Str;
use Carbon\Carbon;

class MetaAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('facebook')
            ->scopes([
                'pages_show_list',
                'pages_read_engagement',
                'pages_manage_posts',
                'instagram_basic',
                'instagram_manage_comments',
                'instagram_manage_messages',
            ])
            ->redirect();
    }

    public function callback()
    {
        $fbUser = Socialite::driver('facebook')->stateless()->user();

        if (!$fbUser->email) {
            abort(403, 'Facebook no devolvió email');
        }

        $user = User::firstOrCreate(
            ['email' => $fbUser->email],
            [
                'name' => $fbUser->name ?? 'Facebook User',
                'password' => bcrypt(Str::random(32))
            ]
        );

        Auth::login($user);

        $expiresAt = now()->addSeconds($fbUser->expiresIn ?? 3600);

        $account = SocialAccount::updateOrCreate(
            [
                'user_id' => $user->id,
                'provider' => 'facebook',
                'provider_user_id' => $fbUser->id
            ],
            [
                'access_token' => $fbUser->token,
                'expires_at' => $expiresAt,
                'status' => 'active',
            ]
        );

        $this->syncPages($account);

        return redirect('/dashboard');
    }

    protected function syncPages(SocialAccount $account)
    {
        if ($account->expires_at && now()->greaterThan($account->expires_at)) {
            $account->update(['status' => 'expired']);
            return;
        }

        $response = Http::get(
            'https://graph.facebook.com/v24.0/me/accounts',
            [
                'fields' => 'id,name,access_token',
                'access_token' => $account->access_token
            ]
        );

        if (!$response->successful()) {
            logger()->error('Meta API error', [
                'account_id' => $account->id,
                'response' => $response->json()
            ]);
            return;
        }

        foreach ($response->json('data', []) as $page) {

            // 1️⃣ Guardar página Facebook
            SocialPage::updateOrCreate(
                [
                'social_account_id' => $account->id,
                'page_id' => $page['id'],
                'platform' => 'facebook'
                ],
                [
                'name' => $page['name'],
                'access_token' => $page['access_token'],
                'status' => 'active'
                ]
            );


            // 2️⃣ Consultar si esa página tiene Instagram vinculado
            $igResponse = Http::get(
                "https://graph.facebook.com/v24.0/{$page['id']}",
                [
                    'fields' => 'instagram_business_account{id}',
                    'access_token' => $page['access_token'],
                ]
            );

            if (!$igResponse->successful()) {
                logger()->error('IG lookup failed', [
                    'page' => $page['name'],
                    'status' => $igResponse->status(),
                    'body' => $igResponse->json()
                ]);
                continue;
            }

            $igJson = $igResponse->json();
            logger()->info('IG raw response', $igJson);
            $igId = data_get($igJson, 'instagram_business_account.id');

            logger()->info('IG extracted id', [
                'page' => $page['name'],
                'ig_id' => $igId
            ]);

            if ($igId) {
                SocialPage::updateOrCreate(
                    [
                        'social_account_id' => $account->id,
                        'page_id' => $igId,
                        'platform' => 'instagram',
                    ],
                    [
                        'name' => $page['name'].' (Instagram)',
                        'access_token' => $page['access_token'],
                        'status' => 'active',
                    ]
                );

                logger()->info('IG page inserted', [
                    'page' => $page['name'],
                    'ig_id' => $igId
                ]);
            } else {
                logger()->warning('No IG found for page', [
                    'page' => $page['name'],
                    'response' => $igJson
                ]);
            }
        }
    }
}
