<?php

namespace App\Services\Social;

use App\Models\SocialPost;
use App\Models\SocialPage;
use App\Models\SocialAccount;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Services\Social\Publishers\PublisherInterface;
use App\Services\Social\Publishers\FacebookPublisher;
use App\Services\Social\Publishers\InstagramPublisher;
use App\Services\Social\Publishers\TikTokPublisher;

class PostService
{
    protected array $drivers = [
        'facebook'  => FacebookPublisher::class,
        'instagram'=> InstagramPublisher::class,
        'tiktok'   => TikTokPublisher::class,
    ];

    public function publish(string $network, array $data, SocialPost $post)
    {
        Log::info('Publishing post', [
            'post_id' => $post->id,
            'network' => $network
        ]);

        $publisher = $this->resolvePublisher($network);

        $this->validatePayload($network, $data);
        $this->authorizeTarget($network, $data, $post);

        // 🧠 Idempotencia fuerte
        if ($post->external_id || $post->status === 'published') {
            return;
        }

        if ($post->status !== 'processing') {
            $post->update(['status' => 'processing']);
        }

        try {

            $result = $publisher->publish($data);

            $post->update([
                'status'        => 'published',
                'external_id'   => $result['id'] ?? null,
                'api_response'  => $result,
                'published_at'  => now(),
                'error_message' => null,
            ]);

            return $result;

        } catch (\Throwable $e) {

            $post->increment('attempts_count');

            $post->update([
                'status' => $post->attempts_count >= 3 ? 'failed' : 'scheduled',
                'error_message' => $e->getMessage(),
            ]);

            Log::error('Post publish failed', [
                'post_id' => $post->id,
                'network' => $network,
                'error' => $e->getMessage()
            ]);

            throw $e;
        }
    }

    protected function resolvePublisher(string $network): PublisherInterface
    {
        if (!isset($this->drivers[$network])) {
            throw new \InvalidArgumentException("Red no soportada: {$network}");
        }

        $publisher = app($this->drivers[$network]);

        if (!$publisher instanceof PublisherInterface) {
            throw new \RuntimeException("Publisher inválido para {$network}");
        }

        return $publisher;
    }

    protected function validatePayload(string $network, array $data): void
    {
        if (empty($data['message']) && $network !== 'tiktok') {
            throw new \InvalidArgumentException('Mensaje requerido');
        }

        if (in_array($network, ['instagram','tiktok']) && empty($data['media'])) {
            throw new \InvalidArgumentException("{$network} requiere media obligatoria");
        }

        if ($network !== 'tiktok' && empty($data['page_id'])) {
            throw new \InvalidArgumentException('page_id requerido');
        }
    }

    protected function authorizeTarget(string $network, array $data, SocialPost $post): void
    {
        if ($network === 'tiktok') {

            SocialAccount::where('provider','tiktok')
                ->where('user_id', $post->user_id)
                ->where('status','active')
                ->firstOrFail();

            return;
        }

        $page = SocialPage::findOrFail($data['page_id']);

        if (
            !$page->social_account_id ||
            $page->socialAccount->user_id !== $post->user_id
        ) {
            throw new \Exception('No autorizado para publicar en esta página');
        }
    }

    public function schedule(string $network, array $data): SocialPost
    {
        $userId = $data['user_id'] ?? Auth::id();

        if (!$userId) {
            throw new \InvalidArgumentException('user_id requerido');
        }

        return SocialPost::create([
            'user_id'        => $userId,
            'social_page_id' => $data['page_id'] ?? null,
            'network'        => $network,
            'message'        => $data['message'],
            'status'         => 'scheduled',
            'scheduled_at'   => $data['scheduled_at'],
        ]);
    }
}
