<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Toggle a post in the authenticated user's shopping cart.
     */
    public function toggle(Request $request, Post $post): RedirectResponse
    {
        $request->user()->toggleCart($post->id);

        return back();
    }

    /**
     * Add a post to the authenticated user's shopping cart.
     */
    public function store(Request $request, Post $post): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:999'],
        ]);

        $request->user()->addToCart($post->id, (int) ($validated['quantity'] ?? 1));

        return back();
    }

    /**
     * Update the quantity of a post in the authenticated user's shopping cart.
     */
    public function update(Request $request, Post $post): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $request->user()->updateCartQuantity($post->id, (int) $validated['quantity']);

        return back();
    }

    /**
     * Remove a post from the authenticated user's shopping cart.
     */
    public function destroy(Request $request, Post $post): RedirectResponse
    {
        $request->user()->removeFromCart($post->id);

        return back();
    }

    /**
     * Remove ordered items from the authenticated user's shopping cart.
     */
    public function checkout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'post_ids' => ['required', 'array', 'min:1'],
            'post_ids.*' => ['integer', 'min:1'],
        ]);

        $request->user()->removeCartItems($validated['post_ids']);

        return back();
    }
}
