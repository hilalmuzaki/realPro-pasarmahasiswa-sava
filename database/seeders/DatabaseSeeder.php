<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'username' => 'test_user',
                'name' => 'Test User',
                'password' => 'password',
                'email_verified_at' => now(),
                'address' => json_encode([
                    'province' => 'Jawa Barat',
                    'city' => 'Kota Bandung',
                    'district' => 'Coblong',
                    'village' => 'Dago',
                    'detail' => 'Jl. Ganesha No. 10',
                ], JSON_UNESCAPED_UNICODE),
            ],
        );

        $this->call([
            SellerSeeder::class,
            PostSeeder::class,
        ]);
    }
}
