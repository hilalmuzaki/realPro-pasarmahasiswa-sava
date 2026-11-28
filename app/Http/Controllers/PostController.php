<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PostController extends Controller
{
    public function show(Post $post)
    {
        // If authenticated user (buyer), check address
        if (Auth::check()) {
            $user = Auth::user();
            if (!$user->hasCompleteAddress()) {
                return redirect()->route('profile.edit')
                    ->with('notification', 'You must enter your address first.');
            }
        }

        $post->load('seller');
        $user = Auth::user();

        return Inertia::render('PublicAccess/Posts/Show', [
            'post' => [
                'id'           => $post->id,
                'title'        => $post->title,
                'slug'         => $post->slug,
                'price'        => $post->price,
                'thumbnail'    => $post->thumbnail ? asset('storage/' . $post->thumbnail) : null,
                'photos'       => collect($post->photos ?? [])->map(fn ($p) => asset('storage/' . $p))->values(),
                'category'     => $post->category,
                'sub_category' => $post->sub_category,
                'description'  => $post->description,
                'seller'       => [
                    'name'     => $post->seller->name,
                    'username' => $post->seller->username,
                    'address'  => $post->seller->address,
                ],
            ],
            'authUser' => $user ? [
                'name'    => $user->name,
                'address' => $user->address,
            ] : null,
            'isFavourite' => $user ? $user->hasFavourite($post->id) : false,
            'isInCart' => $user ? $user->hasInCart($post->id) : false,
        ]);
    }
}
