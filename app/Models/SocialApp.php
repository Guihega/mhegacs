<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialApp extends Model
{
    protected $fillable = [
        'user_id',
        'provider',
        'client_id',
        'client_secret',
        'redirect_uri',
        'active'
    ];

    protected $casts = [
        'client_secret' => 'encrypted',
        'active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
