<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Models\SocialPost;
use App\Jobs\PublishScheduledPost;
use Illuminate\Support\Facades\DB;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule)
    {
        $schedule->call(function () {

            // 🔒 Tomar posts de forma segura (evita duplicados)
            DB::transaction(function () {

                $posts = SocialPost::where('status', 'scheduled')
                    ->where('scheduled_at', '<=', now())
                    ->orderBy('scheduled_at')
                    ->lockForUpdate()      // 🔐 bloqueo de fila real
                    ->take(10)
                    ->get();

                foreach ($posts as $post) {

                    // 🚦 Marcar inmediatamente como en proceso
                    $post->update([
                        'status' => 'processing',
                        'last_attempt_at' => now(),
                    ]);

                    logger()->info('Scheduler dispatching post', [
                        'post_id' => $post->id,
                        'scheduled_at' => $post->scheduled_at,
                    ]);

                    PublishScheduledPost::dispatch($post);
                }
            });

        })->everyMinute();
    }

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
