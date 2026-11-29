<?php

namespace Database\Seeders;

use App\Models\Seller;
use Illuminate\Database\Seeder;

class SellerSeeder extends Seeder
{
    /**
     * Seed 10 seller accounts located around Universitas Negeri Semarang (UNNES),
     * Kecamatan Gunungpati, Kota Semarang, differentiated by village (kelurahan).
     */
    public function run(): void
    {
        $sellers = [
            [
                'username' => 'rizky_pratama',
                'name' => 'Rizky Pratama',
                'email' => 'rizky.pratama@example.com',
                'address' => [
                    'province' => 'Jawa Tengah',
                    'city' => 'Kota Semarang',
                    'district' => 'Gunungpati',
                    'village' => 'Sekaran',
                    'detail' => 'Jl. Taman Siswa No. 12 (Depan Gerbang Utama UNNES)',
                ],
            ],
            [
                'username' => 'budi_santoso_store',
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'address' => [
                    'province' => 'Jawa Tengah',
                    'city' => 'Kota Semarang',
                    'district' => 'Gunungpati',
                    'village' => 'Patemon',
                    'detail' => 'Jl. Patemon Raya No. 9, Dekat Kampus UNNES',
                ],
            ],
            [
                'username' => 'andi_wijaya_mart',
                'name' => 'Andi Wijaya',
                'email' => 'andi.wijaya@example.com',
                'address' => [
                    'province' => 'Jawa Tengah',
                    'city' => 'Kota Semarang',
                    'district' => 'Gunungpati',
                    'village' => 'Kalisegoro',
                    'detail' => 'Jl. Raya Kalisegoro No. 27',
                ],
            ],
            [
                'username' => 'putri_amalia_collection',
                'name' => 'Putri Amalia',
                'email' => 'putri.amalia@example.com',
                'address' => [
                    'province' => 'Jawa Tengah',
                    'city' => 'Kota Semarang',
                    'district' => 'Gunungpati',
                    'village' => 'Ngijo',
                    'detail' => 'Jl. Raya Ngijo No. 64',
                ],
            ],
            [
                'username' => 'fajar_nugroho',
                'name' => 'Fajar Nugroho',
                'email' => 'fajar.nugroho@example.com',
                'address' => [
                    'province' => 'Jawa Tengah',
                    'city' => 'Kota Semarang',
                    'district' => 'Gunungpati',
                    'village' => 'Gunungpati',
                    'detail' => 'Jl. Mr. Wuryanto No. 33',
                ],
            ],
            [
                'username' => 'nadia_kusuma',
                'name' => 'Nadia Kusuma',
                'email' => 'nadia.kusuma@example.com',
                'address' => [
                    'province' => 'Jawa Tengah',
                    'city' => 'Kota Semarang',
                    'district' => 'Gunungpati',
                    'village' => 'Pakintelan',
                    'detail' => 'Jl. Raya Pakintelan No. 81',
                ],
            ],
            [
                'username' => 'dimas_setiawan',
                'name' => 'Dimas Setiawan',
                'email' => 'dimas.setiawan@example.com',
                'address' => [
                    'province' => 'Jawa Tengah',
                    'city' => 'Kota Semarang',
                    'district' => 'Gunungpati',
                    'village' => 'Mangunsari',
                    'detail' => 'Jl. Mangunsari Raya No. 50',
                ],
            ],
            [
                'username' => 'ayu_rahmawati',
                'name' => 'Ayu Rahmawati',
                'email' => 'ayu.rahmawati@example.com',
                'address' => [
                    'province' => 'Jawa Tengah',
                    'city' => 'Kota Semarang',
                    'district' => 'Gunungpati',
                    'village' => 'Nongkosawit',
                    'detail' => 'Jl. Raya Nongkosawit No. 36A',
                ],
            ],
            [
                'username' => 'hendra_gunawan',
                'name' => 'Hendra Gunawan',
                'email' => 'hendra.gunawan@example.com',
                'address' => [
                    'province' => 'Jawa Tengah',
                    'city' => 'Kota Semarang',
                    'district' => 'Gunungpati',
                    'village' => 'Pongangan',
                    'detail' => 'Jl. Raya Pongangan No. 72',
                ],
            ],
            [
                'username' => 'rina_oktaviani',
                'name' => 'Rina Oktaviani',
                'email' => 'rina.oktaviani@example.com',
                'address' => [
                    'province' => 'Jawa Tengah',
                    'city' => 'Kota Semarang',
                    'district' => 'Gunungpati',
                    'village' => 'Sukorejo',
                    'detail' => 'Jl. Dewi Sartika Barat No. 14',
                ],
            ],
        ];

        $seededEmails = array_column($sellers, 'email');
        Seller::where('email', 'like', '%@example.com')
            ->whereNotIn('email', $seededEmails)
            ->delete();

        foreach ($sellers as $sellerData) {
            $seller = Seller::updateOrCreate(
                ['email' => $sellerData['email']],
                [
                    'username' => $sellerData['username'],
                    'name' => $sellerData['name'],
                    'password' => 'password',
                    'address' => json_encode($sellerData['address'], JSON_UNESCAPED_UNICODE),
                ],
            );

            $seller->forceFill(['email_verified_at' => now()])->save();
        }
    }
}
