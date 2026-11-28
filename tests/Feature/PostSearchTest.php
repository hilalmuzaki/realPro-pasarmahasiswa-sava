<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PostSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_matches_post_and_seller_fields_and_filters_by_region_and_price(): void
    {
        $seller = $this->createSeller(
            'bookdealer',
            'North Book Shop',
            'Bandung',
            -6.9,
            107.6,
        );
        $this->createPost($seller, 'Tablet Case', 'Electronics', 'Accessories', 250);
        $this->createPost($seller, 'Desk Lamp', 'Living', 'Furniture', 100);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/search?query=bookdealer&region=Bandung')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('PublicAccess/Results')
                ->where('posts.0.title', 'Desk Lamp')
                ->where('posts.1.title', 'Tablet Case'));

        $this->actingAs($user)
            ->get('/search?category=Electronics&sub_category=Accessories&sort=price_range&min_price=200&max_price=300')
            ->assertInertia(fn (Assert $page) => $page
                ->where('posts.0.title', 'Tablet Case'));

        $this->actingAs($user)
            ->get('/search?query=Tablet')
            ->assertInertia(fn (Assert $page) => $page
                ->where('posts.0.title', 'Tablet Case'));

        $this->actingAs($user)
            ->get('/search/suggestions?query=Tab')
            ->assertOk()
            ->assertJson(['Tablet Case']);

        $this->actingAs($user)
            ->get('/search?query=Accessories')
            ->assertInertia(fn (Assert $page) => $page
                ->where('posts.0.title', 'Tablet Case'));

        $this->actingAs($user)
            ->get('/search?query=Electronics')
            ->assertInertia(fn (Assert $page) => $page
                ->where('posts.0.title', 'Tablet Case'));

        $this->actingAs($user)
            ->get('/search?query=North%20Book%20Shop')
            ->assertInertia(fn (Assert $page) => $page
                ->where('posts.0.title', 'Desk Lamp')
                ->where('posts.1.title', 'Tablet Case'));

        $this->actingAs($user)
            ->get('/search?region=Bandung&sort=price_desc')
            ->assertInertia(fn (Assert $page) => $page
                ->where('posts.0.title', 'Tablet Case'));
    }

    public function test_nearby_search_sorts_posts_by_seller_distance(): void
    {
        $user = User::factory()->create([
            'address' => '{"city":"Bandung"}',
            'latitude' => -6.9,
            'longitude' => 107.6,
        ]);
        $nearSeller = $this->createSeller(
            'near_seller',
            'Nearby Seller',
            'Bandung',
            -6.901,
            107.6,
        );
        $farSeller = $this->createSeller(
            'far_seller',
            'Far Seller',
            'Jakarta',
            -6.95,
            107.6,
        );
        $this->createPost($farSeller, 'Far Post', 'Living', 'Furniture', 100);
        $this->createPost($nearSeller, 'Nearby Post', 'Living', 'Furniture', 900);

        $this->actingAs($user)
            ->get('/search?sort=nearby')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('posts.0.title', 'Nearby Post')
                ->where('posts.1.title', 'Far Post'));
    }

    public function test_nearby_search_redirects_users_without_a_complete_location(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/search?sort=nearby')
            ->assertRedirect('/profile')
            ->assertSessionHas('notification', 'You must enter your address first.');
    }

    public function test_opening_a_post_redirects_users_without_an_address_to_profile(): void
    {
        $seller = $this->createSeller(
            'complete_seller',
            'Complete Seller',
            'Bandung',
            -6.9,
            107.6,
        );
        $post = $this->createPost($seller, 'Address Required Post', 'Living', 'Furniture', 100);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/posts/' . $post->slug)
            ->assertRedirect('/profile')
            ->assertSessionHas('notification', 'You must enter your address first.');
    }

    public function test_sellers_must_complete_their_location_before_opening_the_seller_panel(): void
    {
        $seller = Seller::create([
            'username' => 'new_seller',
            'name' => 'New Seller',
            'email' => 'new-seller@example.com',
            'password' => 'password',
        ]);
        $seller->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($seller, 'seller')
            ->get('/seller/posts')
            ->assertRedirect('/seller/profile');
    }

    private function createSeller(
        string $username,
        string $name,
        string $city,
        float $latitude,
        float $longitude,
    ): Seller {
        return Seller::create([
            'username' => $username,
            'name' => $name,
            'email' => $username . '@example.com',
            'password' => 'password',
            'address' => json_encode(['city' => $city]),
            'latitude' => $latitude,
            'longitude' => $longitude,
        ]);
    }

    private function createPost(
        Seller $seller,
        string $title,
        string $category,
        string $subCategory,
        int $price,
    ): Post {
        return Post::create([
            'seller_id' => $seller->id,
            'thumbnail' => 'thumbnail.jpg',
            'title' => $title,
            'slug' => Str::slug($title),
            'price' => $price,
            'category' => $category,
            'sub_category' => $subCategory,
            'description' => $title . ' description',
        ]);
    }
}
