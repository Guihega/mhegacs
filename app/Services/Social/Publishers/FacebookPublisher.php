<?php

namespace App\Services\Social\Publishers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class FacebookPublisher implements PublisherInterface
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

        // 🎥 VIDEO
        if (!empty($data['media']) && $this->containsVideo($data['media'])) {

            $path = $data['media'][0];

            $response = Http::attach(
                'source',
                file_get_contents(storage_path('app/public/'.$path)),
                basename($path)
            )->post("https://graph.facebook.com/v24.0/{$page->page_id}/videos", [
                'description' => $data['message'],
                'access_token' => $token,
            ]);

            if ($response->failed()) {
                throw new \Exception(
                    $response->json()['error']['message'] ?? 'Error subiendo video'
                );
            }

            return $response->json();
        }

        // 📸 MULTI IMAGEN
        if (!empty($data['media'])) {

            $mediaIds = [];

            foreach ($data['media'] as $path) {

                $upload = Http::attach(
                    'source',
                    file_get_contents(storage_path('app/public/'.$path)),
                    basename($path)
                )->post("https://graph.facebook.com/v24.0/{$page->page_id}/photos", [
                    'published' => false,
                    'access_token' => $token,
                ]);

                if ($upload->failed()) {
                    throw new \Exception(
                        $upload->json()['error']['message'] ?? 'Error subiendo imagen'
                    );
                }

                $mediaIds[] = ['media_fbid' => $upload->json()['id']];
            }

            $response = Http::post(
                "https://graph.facebook.com/v24.0/{$page->page_id}/feed",
                [
                    'message' => $data['message'],
                    'attached_media' => $mediaIds,
                    'access_token' => $token,
                ]
            );

            if ($response->failed()) {
                throw new \Exception(
                    $response->json()['error']['message'] ?? 'Error publicando imágenes'
                );
            }

            return $response->json();
        }

        // 📝 TEXTO
        $response = Http::post(
            "https://graph.facebook.com/v24.0/{$page->page_id}/feed",
            [
                'message' => $data['message'],
                'access_token' => $token,
            ]
        );

        if ($response->failed()) {
            throw new \Exception(
                $response->json()['error']['message'] ?? 'Error publicando texto'
            );
        }

        return $response->json();
    }

    private function containsVideo(array $media): bool
    {
        foreach ($media as $file) {
            if (str_ends_with($file, '.mp4') || str_ends_with($file, '.mov')) {
                return true;
            }
        }
        return false;
    }
}
