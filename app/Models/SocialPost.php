<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialPost extends Model
{
    protected $fillable = [
        'user_id',
        'social_page_id',
        'network',
        'message',
        'status',
        'scheduled_at',
        'external_id',
        'api_response',
        'error_message',
        'published_at',
        'attempts_count',
        'last_attempt_at',
    ];

    protected $casts = [
        'api_response' => 'array',
        'published_at' => 'datetime',
        'scheduled_at' => 'datetime',
    ];

    public function page()
    {
        return $this->belongsTo(SocialPage::class, 'social_page_id');
    }
}
