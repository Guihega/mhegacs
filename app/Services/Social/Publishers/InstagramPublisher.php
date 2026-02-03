<?php

namespace App\Services\Social\Publishers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class InstagramPublisher implements PublisherInterface
{
    protected function page($id)
    {
        return Auth::user()
            ->socialPages()
            ->where('id', $id)
            ->firstOrFail();
    }

    public function publish(array $data): array
    {
        $page = $this->page($data['page_id']);
        $token = decrypt($page->access_token);
        $igUserId = $page->page_id;

        if (empty($data['media'])) {
            throw new \Exception('Instagram requiere media obligatoria');
        }

        $file = $data['media'][0];
        $url = config('app.url') . '/storage/' . $file;

        $mime = mime_content_type(storage_path('app/public/' . $file));

        $params = [
            'caption' => $data['message'],
            'access_token' => $token,
        ];

        if (str_starts_with($mime, 'video')) {
            $params['video_url'] = $url;
        } else {
            $params['image_url'] = $url;
        }

        $container = Http::asForm()->post(
            "https://graph.facebook.com/v24.0/{$igUserId}/media",
            $params
        );

        if ($container->failed()) {
            throw new \Exception(
                $container->json()['error']['message'] ?? 'Error creando media'
            );
        }

        $creationId = $container->json()['id'];

        $publish = Http::post(
            "https://graph.facebook.com/v24.0/{$igUserId}/media_publish",
            [
                'creation_id' => $creationId,
                'access_token' => $token,
            ]
        );

        if ($publish->failed()) {
            throw new \Exception(
                $publish->json()['error']['message'] ?? 'Error publicando IG'
            );
        }

        return $publish->json();
    }
}
