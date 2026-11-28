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
            if (!$user->hasCompleteLocation()) {
                $message = filled($user->address)
                    ? 'You must enter your location coordinates first.'
                    : 'You must enter your address first.';

                return redirect()->route('profile.edit')->with('notification', $message);
            }
        }

        $post->load('seller');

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
            'authUser' => Auth::check() ? [
                'name'    => Auth::user()->name,
                'address' => Auth::user()->address,
            ] : null,
        ]);
    }
}
