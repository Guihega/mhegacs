<?php

namespace App\Jobs;

use App\Models\SocialPost;
use App\Services\Social\PostService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class PublishScheduledPost implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public SocialPost $post;
    public int $tries = 3;
    public int $backoff = 60;

    public function __construct(SocialPost $post)
    {
        $this->post = $post;
    }


    public function handle(PostService $service)
    {
        logger()->info('Job started', [
            'post_id' => $this->post->id,
        ]);

        // 🔐 Atomic lock
        $locked = SocialPost::where('id', $this->post->id)
            ->where('status', 'scheduled')
            ->update([
                'status' => 'pending',
                'last_attempt_at' => now(),
            ]);

        if ($locked === 0) {
            return;
        }

        $this->post->refresh();

        // 🧠 Idempotencia
        if ($this->post->external_id) {
            return;
        }

        // 🛡 Validación de contexto
        if (!$this->post->user_id || !$this->post->social_page_id) {
            $this->post->update([
                'status' => 'failed',
                'error_message' => 'Missing publishing context',
            ]);
            return;
        }

        try {

            $service->publish(
                $this->post->network,
                [
                    'page_id' => $this->post->social_page_id,
                    'message' => $this->post->message,
                    'user_id' => $this->post->user_id,
                ],
                $this->post
            );

        } catch (\Throwable $e) {

            $this->post->increment('attempts_count');

            $failed = $this->post->attempts_count + 1 >= 3;

            $this->post->update([
                'status' => $failed ? 'failed' : 'scheduled',
                'error_message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }


}
