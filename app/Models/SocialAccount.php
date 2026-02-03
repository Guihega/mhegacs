<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialAccount extends Model
{
    protected $fillable = [
        'user_id',
        'provider',
        'provider_user_id',
        'access_token',
        'refresh_token',
        'expires_at',
        'status',
    ];

    protected $casts = [
        'access_token' => 'encrypted',
        'expires_at' => 'datetime',
    ];

    public function pages()
    {
        return $this->hasMany(SocialPage::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

