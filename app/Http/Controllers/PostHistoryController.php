<?php

namespace App\Http\Controllers;

use App\Models\SocialPost;

class PostHistoryController extends Controller
{
    public function index()
    {
        $posts = SocialPost::with('page')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('posts.history', compact('posts'));
    }
}
