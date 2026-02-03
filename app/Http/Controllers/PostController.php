<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Social\PostService;
use App\Models\SocialPost;

class PostController extends Controller
{
    public function publish(Request $request, PostService $service)
    {
        $request->validate([
            'network' => 'required',
            'page_id' => 'required',
            'message' => 'required',
            'scheduled_at' => 'nullable|date',
            'media.*' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov|max:102400',
        ]);

        $mediaPaths = [];

        if ($request->hasFile('media')) {
            foreach ($request->file('media') as $file) {
                $mediaPaths[] = $file->store('posts', 'public');
            }
        }

        // 📅 Programado
        if ($request->filled('scheduled_at')) {

            $service->schedule(
                $request->network,
                [
                    'page_id' => $request->page_id,
                    'message' => $request->message,
                    'scheduled_at' => $request->scheduled_at,
                    'user_id' => auth()->id(),
                ]
            );

            return back()->with('success', 'Post programado correctamente');
        }

        // 🚀 Crear post primero
        $post = SocialPost::create([
            'user_id'        => auth()->id(),
            'social_page_id' => $request->page_id,
            'network'        => $request->network,
            'message'        => $request->message,
            'status'         => 'pending',
        ]);

        // 📤 Publicar con media
        $service->publish(
            $request->network,
            [
                'page_id' => $request->page_id,
                'message' => $request->message,
                'user_id' => auth()->id(),
                'media' => $mediaPaths,
            ],
            $post
        );

        return back()->with('success', 'Post publicado');
    }


}
