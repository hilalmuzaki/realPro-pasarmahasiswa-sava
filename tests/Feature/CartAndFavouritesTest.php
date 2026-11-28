<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class CartAndFavouritesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_for_cart_and_favourites_actions(): void
    {
        $seller = $this->createSeller();
        $post = $this->createPost($seller, 'Guest Test Post', 50000);

        $this->post(route('favourites.toggle', $post))->assertRedirect(route('login'));
        $this->post(route('cart.toggle', $post))->assertRedirect(route('login'));
        $this->get(route('favourites'))->assertRedirect(route('login'));
        $this->get(route('cart'))->assertRedirect(route('login'));
    }

    public function test_user_can_toggle_and_remove_favourites_and_view_favourites_page(): void
    {
        $seller = $this->createSeller();
        $post = $this->createPost($seller, 'Desk Chair', 150000);
        $user = $this->createAddressedUser();

        $this->actingAs($user)
            ->post(route('favourites.toggle', $post))
            ->assertRedirect();

        $this->assertSame([$post->id], $user->fresh()->favourites);

        $this->actingAs($user)
            ->get(route('favourites'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('PublicAccess/Favourites')
                ->where('auth.favouritesCount', 1)
                ->where('posts.0.id', $post->id)
                ->where('posts.0.title', 'Desk Chair'));

        $this->actingAs($user)
            ->get(route('posts.show', $post->slug))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('isFavourite', true)
                ->where('isInCart', false));

        // Clicking toggle again removes it
        $this->actingAs($user)
            ->post(route('favourites.toggle', $post))
            ->assertRedirect();

        $this->assertSame([], $user->fresh()->favourites);

        // Re-add and remove via DELETE endpoint
        $this->actingAs($user)->post(route('favourites.toggle', $post));
        $this->actingAs($user)->delete(route('favourites.destroy', $post))->assertRedirect();

        $this->assertSame([], $user->fresh()->favourites);
    }

    public function test_user_can_manage_cart_quantities_and_checkout_selected_items(): void
    {
        $seller = $this->createSeller();
        $postA = $this->createPost($seller, 'Wireless Mouse', 75000);
        $postB = $this->createPost($seller, 'Mechanical Keyboard', 250000);
        $user = $this->createAddressedUser();

        // Toggle add postA
        $this->actingAs($user)
            ->post(route('cart.toggle', $postA))
            ->assertRedirect();

        $this->assertSame([['post_id' => $postA->id, 'quantity' => 1]], $user->fresh()->carts);

        // Update quantity of postA to 3
        $this->actingAs($user)
            ->patch(route('cart.update', $postA), ['quantity' => 3])
            ->assertRedirect();

        // Add postB via store endpoint (e.g. from Favourites page)
        $this->actingAs($user)
            ->post(route('cart.store', $postB), ['quantity' => 1])
            ->assertRedirect();

        $this->actingAs($user)
            ->get(route('cart'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('PublicAccess/Cart')
                ->where('auth.cartCount', 4)
                ->where('cartItems.0.id', $postA->id)
                ->where('cartItems.0.quantity', 3)
                ->where('cartItems.0.subtotal', 225000)
                ->where('cartItems.1.id', $postB->id)
                ->where('cartItems.1.quantity', 1));

        // Checkout only postA; postB should remain in cart
        $this->actingAs($user)
            ->post(route('cart.checkout'), ['post_ids' => [$postA->id]])
            ->assertRedirect();

        $this->assertSame([['post_id' => $postB->id, 'quantity' => 1]], $user->fresh()->carts);

        // Toggle postB removes it from cart
        $this->actingAs($user)
            ->post(route('cart.toggle', $postB))
            ->assertRedirect();

        $this->assertSame([], $user->fresh()->carts);
    }

    private function createAddressedUser(): User
    {
        return User::factory()->create([
            'address' => json_encode([
                'province' => 'West Java',
                'city' => 'Bandung',
                'district' => 'Coblong',
                'village' => 'Dago',
                'detail' => 'Jl. Ganesha No. 10',
            ]),
        ]);
    }

    private function createSeller(): Seller
    {
        return Seller::create([
            'username' => 'campus_seller',
            'name' => 'Campus Seller',
            'email' => 'campus-seller@example.com',
            'password' => 'password',
            'address' => json_encode(['district' => 'Coblong', 'city' => 'Bandung']),
        ]);
    }

    private function createPost(Seller $seller, string $title, int $price): Post
    {
        return Post::create([
            'seller_id' => $seller->id,
            'thumbnail' => 'thumbnail.jpg',
            'title' => $title,
            'slug' => Str::slug($title),
            'price' => $price,
            'category' => 'Electronics',
            'sub_category' => 'Accessories',
            'description' => $title . ' description',
        ]);
    }
}
