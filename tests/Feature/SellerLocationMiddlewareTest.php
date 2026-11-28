<?php

namespace Tests\Feature;

use App\Models\Seller;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SellerLocationMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_unverified_seller_can_reach_email_verification_prompt_without_redirect_loop(): void
    {
        $seller = Seller::create([
            'username' => 'new_seller',
            'name' => 'New Seller',
            'email' => 'new-seller@example.com',
            'password' => 'password',
        ]);

        $this->actingAs($seller, 'seller')
            ->get('/seller/profile')
            ->assertRedirect('/seller/email-verification/prompt');

        $this->get('/seller/email-verification/prompt')
            ->assertOk();
    }
}
