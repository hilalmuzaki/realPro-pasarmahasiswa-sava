<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Inertia\Inertia;

class PublicAccessController extends Controller
{
    public function home()
    {
        $posts = Post::with('seller')
            ->orderBy('price', 'asc')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(fn ($post) => [
                'id'           => $post->id,
                'title'        => $post->title,
                'slug'         => $post->slug,
                'price'        => $post->price,
                'thumbnail'    => $post->thumbnail ? asset('storage/' . $post->thumbnail) : null,
                'category'     => $post->category,
                'sub_category' => $post->sub_category,
                'seller'       => [
                    'name'     => $post->seller->name,
                    'address'  => $post->seller->address,
                ],
            ]);

        return Inertia::render('PublicAccess/Home/Home', [
            'posts' => $posts,
        ]);
    }

    public function cart()
    {
        return Inertia::render('PublicAccess/Cart', []);
    }

    public function favourites()
    {
        return Inertia::render('PublicAccess/Favourites', []);
    }

    public function notification()
    {
        return Inertia::render('PublicAccess/Notification', []);
    }
}
