<?php

namespace App\Services\Social\Publishers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class TikTokPublisher implements PublisherInterface
{
    protected string $baseUrl = 'https://open.tiktokapis.com/v2';

    protected function account()
    {
        return Auth::user()
            ->socialAccounts()
            ->where('provider', 'tiktok')
            ->where('status', 'active')
            ->firstOrFail();
    }

    public function publish(array $data): array
    {
        if (empty($data['media']) || !isset($data['media'][0])) {
            throw new \Exception('TikTok requiere video obligatorio');
        }

        $account = $this->account();
        $token = decrypt($account->access_token);

        $relativePath = $data['media'][0];
        $videoPath = storage_path('app/public/' . $relativePath);

        if (!file_exists($videoPath)) {
            throw new \Exception("Video no encontrado: {$relativePath}");
        }

        $videoSize = filesize($videoPath);

        $caption = trim($data['message'] ?? 'Video from MhegasDev');
        $caption = preg_replace('/[^\x20-\x7E]/', '', $caption);

        $totalChunks = 1;

        Log::debug('Payload enviado a TikTok:', [
            'post_info' => [
                'description' => substr($caption, 0, 2000),
                'privacy_level' => 'SELF_ONLY',
                'disable_duet' => false,
                'disable_comment' => false,
                'disable_stitch' => false,
            ],
            'source_info' => [
                'source' => 'FILE_UPLOAD',
                'video_size' => $videoSize,
                'chunk_size' => $videoSize,
                'total_chunk_count' => $totalChunks,
            ],
        ]);

        $init = Http::withToken($token)
            ->withHeaders([
                'Content-Type' => 'application/json; charset=UTF-8',
            ])
            ->post('https://open.tiktokapis.com/v2/post/publish/video/init/', [
                'post_info' => [
                    'description' => substr($caption, 0, 2000),
                    'privacy_level' => 'SELF_ONLY',
                    'disable_duet' => false,
                    'disable_comment' => false,
                    'disable_stitch' => false,
                ],
                'source_info' => [
                    'source' => 'FILE_UPLOAD',
                    'video_size' => (int) $videoSize,
                    'chunk_size' => (int) $videoSize,
                    'total_chunk_count' => 1,
                ],
            ]);

        if (!$init->successful()) {
            Log::error('TikTok init failed', [
                'status' => $init->status(),
                'response' => $init->body(),
                'parsed' => $init->json(),
            ]);

            throw new \Exception('TikTok init error: ' . $init->body());
        }

        $uploadUrl = data_get($init->json(), 'data.upload_url');
        $publishId = data_get($init->json(), 'data.publish_id');

        if (!$uploadUrl || !$publishId) {
            throw new \Exception('TikTok no devolvió upload_url o publish_id');
        }

        $stream = fopen($videoPath, 'r');

        $upload = Http::withHeaders([
            'Content-Type' => 'video/mp4',
            'Content-Length' => $videoSize,
        ])->put($uploadUrl, $stream);

        fclose($stream);

        if (!$upload->successful()) {
            Log::error('TikTok upload failed', [
                'response' => $upload->body()
            ]);
            throw new \Exception('TikTok upload error: ' . $upload->body());
        }

        $complete = Http::withToken($token)->post(
            "{$this->baseUrl}/post/publish/video/complete/",
            [
                'publish_id' => $publishId
            ]
        );

        if (!$complete->successful()) {
            Log::error('TikTok complete failed', $complete->json());
            throw new \Exception('TikTok publish error: ' . $complete->body());
        }

        Log::info('TikTok published successfully', [
            'publish_id' => $publishId,
            'response' => $complete->json()
        ]);

        return [
            'id' => $publishId,
            'raw' => $complete->json()
        ];
    }
}
