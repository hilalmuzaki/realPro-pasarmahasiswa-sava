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

    public function test_region_suggestions_return_matching_seller_regions(): void
    {
        Seller::create([
            'username' => 'bandung_seller',
            'name' => 'Bandung Seller',
            'email' => 'bandung@example.com',
            'password' => 'password',
            'address' => json_encode([
                'province' => 'Jawa Barat',
                'city' => 'Kota Bandung',
                'district' => 'Coblong',
                'village' => 'Dago',
                'detail' => 'Jl. Dago Juanda No. 10',
            ]),
        ]);

        Seller::create([
            'username' => 'jakarta_seller',
            'name' => 'Jakarta Seller',
            'email' => 'jakarta@example.com',
            'password' => 'password',
            'address' => json_encode([
                'province' => 'DKI Jakarta',
                'city' => 'Jakarta Selatan',
                'district' => 'Kebayoran Baru',
                'village' => 'Senayan',
                'detail' => 'Jl. Senayan No. 1',
            ]),
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/search/region-suggestions?query=Bandung')
            ->assertOk()
            ->assertExactJson(['Kota Bandung']);

        $this->actingAs($user)
            ->get('/search/region-suggestions?query=Jakarta')
            ->assertOk()
            ->assertExactJson(['Jakarta Selatan', 'DKI Jakarta']);

        $this->actingAs($user)
            ->get('/search/region-suggestions?query=Juanda')
            ->assertOk()
            ->assertExactJson([]);
    }

    public function test_search_rejects_the_removed_nearby_sort(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/search?sort=nearby')
            ->assertSessionHasErrors('sort');
    }

    public function test_opening_a_post_redirects_users_without_an_address_to_profile(): void
    {
        $seller = $this->createSeller(
            'complete_seller',
            'Complete Seller',
            'Bandung',
        );
        $post = $this->createPost($seller, 'Address Required Post', 'Living', 'Furniture', 100);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/posts/' . $post->slug)
            ->assertRedirect('/profile')
            ->assertSessionHas('notification', 'You must enter your address first.');
    }

    public function test_opening_a_post_only_requires_an_address_not_coordinates(): void
    {
        $seller = $this->createSeller(
            'addressed_seller',
            'Addressed Seller',
            'Bandung',
        );
        $post = $this->createPost($seller, 'Addressed Seller Post', 'Living', 'Furniture', 100);
        $user = User::factory()->create([
            'address' => '{"province":"West Java","city":"Bandung"}',
        ]);

        $this->actingAs($user)
            ->get('/posts/'.$post->slug)
            ->assertOk();
    }

    public function test_sellers_must_enter_an_address_before_opening_the_seller_panel(): void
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

    public function test_sellers_with_an_address_can_open_the_seller_panel_without_coordinates(): void
    {
        $seller = $this->createSeller(
            'addressed_seller',
            'Addressed Seller',
            'Bandung',
        );
        $seller->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($seller, 'seller')
            ->get('/seller/posts')
            ->assertOk();
    }

    public function test_seller_profile_does_not_render_coordinate_fields(): void
    {
        $seller = $this->createSeller(
            'profile_seller',
            'Profile Seller',
            'Bandung',
        );
        $seller->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($seller, 'seller')
            ->get('/seller/profile')
            ->assertOk()
            ->assertDontSee('Latitude')
            ->assertDontSee('Longitude');
    }

    private function createSeller(
        string $username,
        string $name,
        string $city,
    ): Seller {
        return Seller::create([
            'username' => $username,
            'name' => $name,
            'email' => $username . '@example.com',
            'password' => 'password',
            'address' => json_encode(['city' => $city]),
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
