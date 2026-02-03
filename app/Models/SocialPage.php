<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialPage extends Model
{
    protected $fillable = [
        'user_id',
        'social_account_id', // 👈 ESTA FALTABA
        'provider',
        'page_id',
        'name',
        'access_token',
        'status',
    ];

    protected $casts = [
        'access_token' => 'encrypted',
    ];

    public function socialAccount()
    {
        return $this->belongsTo(SocialAccount::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
