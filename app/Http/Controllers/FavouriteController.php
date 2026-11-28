<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FavouriteController extends Controller
{
    /**
     * Toggle a post in the authenticated user's favourites list.
     */
    public function toggle(Request $request, Post $post): RedirectResponse
    {
        $request->user()->toggleFavourite($post->id);

        return back();
    }

    /**
     * Remove a post from the authenticated user's favourites list.
     */
    public function destroy(Request $request, Post $post): RedirectResponse
    {
        $request->user()->removeFavourite($post->id);

        return back();
    }
}
