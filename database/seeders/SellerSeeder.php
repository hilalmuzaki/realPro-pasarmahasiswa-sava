<?php

namespace Database\Seeders;

use App\Models\Seller;
use Illuminate\Database\Seeder;

class SellerSeeder extends Seeder
{
    /**
     * Seed 20 Indonesian seller accounts with complete Indonesian addresses.
     */
    public function run(): void
    {
        $sellers = [
            [
                'username' => 'rizky_pratama',
                'name' => 'Rizky Pratama',
                'email' => 'rizky.pratama@example.com',
                'address' => [
                    'province' => 'Jawa Barat',
                    'city' => 'Kota Bandung',
                    'district' => 'Coblong',
                    'village' => 'Dago',
                    'detail' => 'Jl. Ir. H. Juanda No. 112',
                ],
            ],
            [
                'username' => 'siti_nurhaliza_shop',
                'name' => 'Siti Nurhaliza',
                'email' => 'siti.nurhaliza@example.com',
                'address' => [
                    'province' => 'DKI Jakarta',
                    'city' => 'Jakarta Selatan',
                    'district' => 'Kebayoran Baru',
                    'village' => 'Senayan',
                    'detail' => 'Jl. Hang Tuah Raya No. 18',
                ],
            ],
            [
                'username' => 'budi_santoso_store',
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'address' => [
                    'province' => 'DI Yogyakarta',
                    'city' => 'Kabupaten Sleman',
                    'district' => 'Depok',
                    'village' => 'Caturtunggal',
                    'detail' => 'Jl. Kaliurang KM 5,5 Gg. Megatruh No. 9',
                ],
            ],
            [
                'username' => 'dewi_lestari_id',
                'name' => 'Dewi Lestari',
                'email' => 'dewi.lestari@example.com',
                'address' => [
                    'province' => 'Jawa Timur',
                    'city' => 'Kota Surabaya',
                    'district' => 'Gubeng',
                    'village' => 'Airlangga',
                    'detail' => 'Jl. Dharmawangsa No. 45',
                ],
            ],
            [
                'username' => 'andi_wijaya_mart',
                'name' => 'Andi Wijaya',
                'email' => 'andi.wijaya@example.com',
                'address' => [
                    'province' => 'Jawa Tengah',
                    'city' => 'Kota Semarang',
                    'district' => 'Tembalang',
                    'village' => 'Bulusan',
                    'detail' => 'Jl. Prof. Soedarto No. 27',
                ],
            ],
            [
                'username' => 'putri_amalia_collection',
                'name' => 'Putri Amalia',
                'email' => 'putri.amalia@example.com',
                'address' => [
                    'province' => 'Jawa Timur',
                    'city' => 'Kota Malang',
                    'district' => 'Lowokwaru',
                    'village' => 'Ketawanggede',
                    'detail' => 'Jl. Veteran No. 64',
                ],
            ],
            [
                'username' => 'fajar_nugroho',
                'name' => 'Fajar Nugroho',
                'email' => 'fajar.nugroho@example.com',
                'address' => [
                    'province' => 'Jawa Barat',
                    'city' => 'Kota Depok',
                    'district' => 'Beji',
                    'village' => 'Kukusan',
                    'detail' => 'Jl. KH. M. Usman No. 33',
                ],
            ],
            [
                'username' => 'nadia_kusuma',
                'name' => 'Nadia Kusuma',
                'email' => 'nadia.kusuma@example.com',
                'address' => [
                    'province' => 'Jawa Barat',
                    'city' => 'Kota Bogor',
                    'district' => 'Bogor Tengah',
                    'village' => 'Babakan',
                    'detail' => 'Jl. Pajajaran No. 81',
                ],
            ],
            [
                'username' => 'dimas_setiawan',
                'name' => 'Dimas Setiawan',
                'email' => 'dimas.setiawan@example.com',
                'address' => [
                    'province' => 'Banten',
                    'city' => 'Kota Tangerang Selatan',
                    'district' => 'Ciputat Timur',
                    'village' => 'Cireundeu',
                    'detail' => 'Jl. Ir. H. Juanda Ciputat No. 50',
                ],
            ],
            [
                'username' => 'ayu_rahmawati',
                'name' => 'Ayu Rahmawati',
                'email' => 'ayu.rahmawati@example.com',
                'address' => [
                    'province' => 'Jawa Tengah',
                    'city' => 'Kota Surakarta',
                    'district' => 'Jebres',
                    'village' => 'Kentingan',
                    'detail' => 'Jl. Ir. Sutami No. 36A',
                ],
            ],
            [
                'username' => 'hendra_gunawan',
                'name' => 'Hendra Gunawan',
                'email' => 'hendra.gunawan@example.com',
                'address' => [
                    'province' => 'Sumatera Utara',
                    'city' => 'Kota Medan',
                    'district' => 'Medan Baru',
                    'village' => 'Padang Bulan',
                    'detail' => 'Jl. Dr. Mansyur No. 72',
                ],
            ],
            [
                'username' => 'rina_oktaviani',
                'name' => 'Rina Oktaviani',
                'email' => 'rina.oktaviani@example.com',
                'address' => [
                    'province' => 'Sumatera Barat',
                    'city' => 'Kota Padang',
                    'district' => 'Pauh',
                    'village' => 'Limau Manis',
                    'detail' => 'Jl. Kampus Unand No. 14',
                ],
            ],
            [
                'username' => 'bagas_kurniawan',
                'name' => 'Bagas Kurniawan',
                'email' => 'bagas.kurniawan@example.com',
                'address' => [
                    'province' => 'Sulawesi Selatan',
                    'city' => 'Kota Makassar',
                    'district' => 'Tamalanrea',
                    'village' => 'Tamalanrea Indah',
                    'detail' => 'Jl. Perintis Kemerdekaan KM 10 No. 21',
                ],
            ],
            [
                'username' => 'intan_permata',
                'name' => 'Intan Permata Sari',
                'email' => 'intan.permata@example.com',
                'address' => [
                    'province' => 'Bali',
                    'city' => 'Kota Denpasar',
                    'district' => 'Denpasar Barat',
                    'village' => 'Dauh Puri Klod',
                    'detail' => 'Jl. PB Sudirman No. 55',
                ],
            ],
            [
                'username' => 'arif_hidayatullah',
                'name' => 'Arif Hidayatullah',
                'email' => 'arif.hidayatullah@example.com',
                'address' => [
                    'province' => 'Sumatera Selatan',
                    'city' => 'Kota Palembang',
                    'district' => 'Ilir Barat I',
                    'village' => 'Bukit Lama',
                    'detail' => 'Jl. Srijaya Negara No. 40',
                ],
            ],
            [
                'username' => 'maya_kartika',
                'name' => 'Maya Kartika',
                'email' => 'maya.kartika@example.com',
                'address' => [
                    'province' => 'Lampung',
                    'city' => 'Kota Bandar Lampung',
                    'district' => 'Rajabasa',
                    'village' => 'Gedong Meneng',
                    'detail' => 'Jl. Prof. Dr. Sumantri Brojonegoro No. 8',
                ],
            ],
            [
                'username' => 'galih_maulana',
                'name' => 'Galih Maulana',
                'email' => 'galih.maulana@example.com',
                'address' => [
                    'province' => 'Kalimantan Timur',
                    'city' => 'Kota Samarinda',
                    'district' => 'Samarinda Ulu',
                    'village' => 'Gunung Kelua',
                    'detail' => 'Jl. Kuaro No. 19',
                ],
            ],
            [
                'username' => 'tasya_febrianti',
                'name' => 'Tasya Febrianti',
                'email' => 'tasya.febrianti@example.com',
                'address' => [
                    'province' => 'Jawa Barat',
                    'city' => 'Kota Bekasi',
                    'district' => 'Bekasi Selatan',
                    'village' => 'Pekayon Jaya',
                    'detail' => 'Jl. Taman Galaxy Raya No. 23',
                ],
            ],
            [
                'username' => 'yoga_saputra',
                'name' => 'Yoga Saputra',
                'email' => 'yoga.saputra@example.com',
                'address' => [
                    'province' => 'Kalimantan Barat',
                    'city' => 'Kota Pontianak',
                    'district' => 'Pontianak Tenggara',
                    'village' => 'Bansir Laut',
                    'detail' => 'Jl. Prof. Dr. H. Hadari Nawawi No. 15',
                ],
            ],
            [
                'username' => 'citra_anggraini',
                'name' => 'Citra Anggraini',
                'email' => 'citra.anggraini@example.com',
                'address' => [
                    'province' => 'Aceh',
                    'city' => 'Kota Banda Aceh',
                    'district' => 'Syiah Kuala',
                    'village' => 'Kopelma Darussalam',
                    'detail' => 'Jl. Teuku Nyak Arief No. 90',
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
