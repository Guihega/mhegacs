<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\SocialPost;
use App\Jobs\PublishScheduledPost;

/*
|--------------------------------------------------------------------------
| Demo command (puedes dejarlo)
|--------------------------------------------------------------------------
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


/*
|--------------------------------------------------------------------------
| Scheduler real de publicaciones automáticas
|--------------------------------------------------------------------------
*/

Schedule::call(function () {

    SocialPost::where('status', 'scheduled')
        ->where('scheduled_at', '<=', now())
        ->orderBy('scheduled_at')
        ->take(10)
        ->get()
        ->each(function ($post) {

            logger()->info('Scheduler dispatching post', [
                'post_id' => $post->id,
                'scheduled_at' => $post->scheduled_at,
            ]);

            PublishScheduledPost::dispatch($post);
        });

})->everyMinute();
