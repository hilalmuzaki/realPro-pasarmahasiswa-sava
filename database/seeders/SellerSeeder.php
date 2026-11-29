<?php

namespace Database\Seeders;

use App\Models\Seller;
use Illuminate\Database\Seeder;

class SellerSeeder extends Seeder
{
    /**
     * Seed 20 seller accounts located around Universitas Negeri Semarang (UNNES),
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
                'username' => 'siti_nurhaliza_shop',
                'name' => 'Siti Nurhaliza',
                'email' => 'siti.nurhaliza@example.com',
                'address' => [
                    'province' => 'Jawa Tengah',
                    'city' => 'Kota Semarang',
                    'district' => 'Gunungpati',
                    'village' => 'Sekaran',
                    'detail' => 'Gg. Mangga No. 18, Banaran, Sekaran',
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
                'username' => 'dewi_lestari_id',
                'name' => 'Dewi Lestari',
                'email' => 'dewi.lestari@example.com',
                'address' => [
                    'province' => 'Jawa Tengah',
                    'city' => 'Kota Semarang',
                    'district' => 'Gunungpati',
                    'village' => 'Patemon',
                    'detail' => 'Jl. Cempaka Sari Timur No. 45',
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
            [
                'username' => 'bagas_kurniawan',
                'name' => 'Bagas Kurniawan',
                'email' => 'bagas.kurniawan@example.com',
                'address' => [
                    'province' => 'Jawa Tengah',
                    'city' => 'Kota Semarang',
                    'district' => 'Gunungpati',
                    'village' => 'Sumurejo',
                    'detail' => 'Jl. Sumurejo Raya No. 21',
                ],
            ],
            [
                'username' => 'intan_permata',
                'name' => 'Intan Permata Sari',
                'email' => 'intan.permata@example.com',
                'address' => [
                    'province' => 'Jawa Tengah',
                    'city' => 'Kota Semarang',
                    'district' => 'Gunungpati',
                    'village' => 'Sadeng',
                    'detail' => 'Jl. Raya Sadeng No. 55',
                ],
            ],
            [
                'username' => 'arif_hidayatullah',
                'name' => 'Arif Hidayatullah',
                'email' => 'arif.hidayatullah@example.com',
                'address' => [
                    'province' => 'Jawa Tengah',
                    'city' => 'Kota Semarang',
                    'district' => 'Gunungpati',
                    'village' => 'Kandri',
                    'detail' => 'Jl. Goa Kreo No. 40, Kandri',
                ],
            ],
            [
                'username' => 'maya_kartika',
                'name' => 'Maya Kartika',
                'email' => 'maya.kartika@example.com',
                'address' => [
                    'province' => 'Jawa Tengah',
                    'city' => 'Kota Semarang',
                    'district' => 'Gunungpati',
                    'village' => 'Cepoko',
                    'detail' => 'Jl. Cepoko Raya No. 8',
                ],
            ],
            [
                'username' => 'galih_maulana',
                'name' => 'Galih Maulana',
                'email' => 'galih.maulana@example.com',
                'address' => [
                    'province' => 'Jawa Tengah',
                    'city' => 'Kota Semarang',
                    'district' => 'Gunungpati',
                    'village' => 'Jatirejo',
                    'detail' => 'Jl. Jatirejo Indah No. 19',
                ],
            ],
            [
                'username' => 'tasya_febrianti',
                'name' => 'Tasya Febrianti',
                'email' => 'tasya.febrianti@example.com',
                'address' => [
                    'province' => 'Jawa Tengah',
                    'city' => 'Kota Semarang',
                    'district' => 'Gunungpati',
                    'village' => 'Plalangan',
                    'detail' => 'Jl. Raya Plalangan No. 23',
                ],
            ],
            [
                'username' => 'yoga_saputra',
                'name' => 'Yoga Saputra',
                'email' => 'yoga.saputra@example.com',
                'address' => [
                    'province' => 'Jawa Tengah',
                    'city' => 'Kota Semarang',
                    'district' => 'Gunungpati',
                    'village' => 'Sekaran',
                    'detail' => 'Jl. Sekaran Raya Gg. Pete No. 15',
                ],
            ],
            [
                'username' => 'citra_anggraini',
                'name' => 'Citra Anggraini',
                'email' => 'citra.anggraini@example.com',
                'address' => [
                    'province' => 'Jawa Tengah',
                    'city' => 'Kota Semarang',
                    'district' => 'Gunungpati',
                    'village' => 'Patemon',
                    'detail' => 'Jl. Banaran Barat No. 90, Patemon',
                ],
            ],
        ];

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
