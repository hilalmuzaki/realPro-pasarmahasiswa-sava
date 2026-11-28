<?php

namespace Database\Seeders;

use App\Filament\Resources\Posts\Schemas\PostForm;
use App\Models\Post;
use App\Models\Seller;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    /**
     * Catalog of Indonesian-adapted products grouped by category and sub-category.
     */
    private const PRODUCT_CATALOG = [
        'Electronics' => [
            'Accessories' => [
                ['Kabel Charger USB-C Fast Charging 65W', 35000, 95000, 'Kabel charger USB Type-C bahan braided anti kusut, mendukung pengisian cepat hingga 65W untuk laptop dan smartphone.'],
                ['Earphone Wireless TWS Bluetooth 5.3', 120000, 290000, 'Earphone TWS suara jernih dengan charging case ringkas, cocok untuk kuliah online dan mendengarkan musik di kos.'],
                ['Powerbank Slim 10000mAh Dual Output', 110000, 225000, 'Powerbank ringan kapasitas 10000mAh dengan fitur pengisian cepat dan indikator baterai LED.'],
                ['Mouse Wireless Silent Click Ergonomis', 55000, 145000, 'Mouse tanpa kabel dengan tombol senyap sehingga nyaman dipakai di perpustakaan maupun ruang kerja bersama.'],
                ['Laptop Stand Aluminium Lipat Portable', 65000, 150000, 'Penyangga laptop berbahan aluminium kokoh dan ringan, membantu posisi duduk tetap ergonomis saat mengerjakan tugas.'],
            ],
            'Desktop' => [
                ['Keyboard Mechanical 75% Hot-Swappable', 280000, 550000, 'Keyboard mekanikal ukuran ringkas untuk meja kos, nyaman untuk mengetik skripsi maupun bermain game ringan.'],
                ['Monitor IPS 24 Inch Full HD 75Hz Bekas', 950000, 1450000, 'Monitor layar IPS kondisi terawat tanpa dead pixel, cocok untuk desain grafis dan multitasking tugas kuliah.'],
                ['Webcam HD 1080p dengan Mikrofon Bawaan', 140000, 275000, 'Kamera webcam jernih plug-and-play via USB untuk rapat organisasi dan kelas daring.'],
                ['Speaker Meja USB Stereo Kompak', 75000, 165000, 'Speaker ukuran ringkas bertenaga USB dengan kualitas suara seimbang untuk kamar kos.'],
            ],
            'Smartphone' => [
                ['Smartphone Android 8/128GB Mulus Fullset', 1450000, 2400000, 'Unit smartphone pemakaian pribadi terawat, baterai masih awet, lengkap dengan dus dan charger asli.'],
                ['HP Bekas Layar AMOLED 120Hz Resmi Indonesia', 1750000, 2900000, 'Ponsel garansi resmi Indonesia, bodi mulus minim lecet, siap pakai untuk kebutuhan harian mahasiswa.'],
                ['Smartphone Entry Level 4/64GB Siap Pakai', 750000, 1150000, 'Cocok untuk HP kedua, ojek online, atau komunikasi harian. Semua fungsi kamera dan sinyal normal.'],
            ],
            'Tablet' => [
                ['Tablet Belajar 10 Inch WiFi + Stylus Pen', 1600000, 2600000, 'Tablet layar luas ideal untuk mencatat materi kuliah PDF dan membaca e-book.'],
                ['Tablet Gambar Grafis Ringan untuk Mahasiswa', 450000, 890000, 'Drawing pad responsif dengan pena sensitif tekanan, cocok bagi mahasiswa desain dan arsitektur.'],
                ['iPad Mini Generasi Lawas Terawat 64GB', 2100000, 3200000, 'Unit tablet ringkas nyaman dibawa ke kampus, layar jernih dan tombol berfungsi normal.'],
            ],
            'Other' => [
                ['Stop Kontak Timer Digital Anti Boros Listrik', 65000, 130000, 'Stop kontak pintar dengan pengaturan waktu otomatis agar penggunaan listrik di kos lebih hemat dan aman.'],
                ['Flashdisk OTG 64GB USB 3.0 Dua Konektor', 60000, 110000, 'Media penyimpanan praktis untuk memindahkan file presentasi antara HP dan laptop dengan cepat.'],
                ['Lampu Baca USB Fleksibel untuk Laptop', 25000, 55000, 'Lampu LED kecil hemat daya yang dapat ditekuk sesuai kebutuhan penerangan saat belajar malam.'],
            ],
        ],
        'Fashion' => [
            "Men's Clothing" => [
                ['Kemeja Flanel Kotak Lengan Panjang Pria', 85000, 165000, 'Kemeja flanel bahan katun lembut dan adem, cocok dipakai ke kampus atau nongkrong santai.'],
                ['Kaos Oversize Katun Combed 24s Polos', 49000, 89000, 'Kaos pria bahan combed 24s tebal tidak menerawang, jahitan rapi dan menyerap keringat.'],
                ['Jaket Hoodie Fleece Tebal Warna Netral', 115000, 195000, 'Hoodie hangat dengan saku depan dan tudung tali serut, cocok untuk cuaca hujan dan ruang ber-AC.'],
                ['Celana Chino Panjang Pria Slim Fit', 95000, 175000, 'Celana bahan twill stretch nyaman bergerak seharian, tersedia ukuran standar lokal Indonesia.'],
            ],
            "Women's Clothing" => [
                ['Blouse Linen Kerah Korea Lengan Panjang', 79000, 149000, 'Atasan wanita bahan linen sejuk dengan potongan rapi, pas untuk kuliah maupun magang kantor.'],
                ['Cardigan Rajut Premium Nyaman Dipakai', 75000, 145000, 'Outer rajut halus tidak gatal di kulit, mudah dipadukan dengan kemeja atau kaos polos.'],
                ['Rok Plisket Panjang Bahan Hyget Jatuh', 55000, 99000, 'Rok lipit rapi dengan pinggang karet elastis, nyaman dipakai aktivitas kampus seharian.'],
                ['Kemeja Batik Wanita Modern Motif Parang', 95000, 185000, 'Kemeja batik katun primisima adem untuk acara formal kampus, seminar, atau presentasi.'],
            ],
            'Other' => [
                ['Tas Ransel Kuliah Muat Laptop 15,6 Inch', 120000, 245000, 'Tas punggung tahan percikan air dengan kompartemen laptop empuk dan banyak saku organizer.'],
                ['Topi Baseball Kanvas Polos Adjustable', 30000, 65000, 'Topi harian bahan katun kanvas nyaman dengan pengait belakang yang bisa disesuaikan.'],
                ['Totebag Kanvas Tebal Resleting Muat Binder', 35000, 75000, 'Totebag kuat dengan penutup resleting dan kantong dalam untuk menyimpan barang kecil.'],
            ],
        ],
        'Living' => [
            'Cooking Needs' => [
                ['Panci Listrik Serbaguna 1,5 Liter Anak Kos', 85000, 165000, 'Panci elektrik praktis untuk memasak mie, sup, atau menumis dengan pengatur suhu dua tingkat.'],
                ['Rice Cooker Mini 0,8 Liter Hemat Daya', 145000, 250000, 'Penanak nasi ukuran pas untuk 1-2 porsi mahasiswa kos, lengkap dengan fitur penghangat otomatis.'],
                ['Set Pisau Dapur dan Talenan Anti Slip', 45000, 95000, 'Perlengkapan masak ringkas berbahan stainless steel tajam beserta talenan plastik higienis.'],
                ['Teko Listrik Pemanas Air Otomatis 1,8L', 75000, 135000, 'Ketel listrik cepat mendidih dengan fitur mati otomatis saat air matang, aman untuk kamar kos.'],
            ],
            'Furniture' => [
                ['Meja Belajar Lipat Kayu Minimalis', 65000, 135000, 'Meja lesehan lipat dengan slot tablet dan gelas, ringan disimpan di sudut kamar kos.'],
                ['Rak Buku Susun 4 Tingkat Portable', 75000, 155000, 'Rak penyimpanan buku diktat dan perlengkapan kamar yang mudah dirakit tanpa alat khusus.'],
                ['Kursi Belajar Putar Hidrolik Bekas Terawat', 290000, 520000, 'Kursi kerja busa empuk dengan sandaran jaring breathable, roda lancar tanpa macet.'],
                ['Lemari Plastik Laci 4 Susun Kokoh', 165000, 295000, 'Lemari penyimpanan pakaian anti rayap dan anti lembap, ringan saat pindah kosan.'],
            ],
            'Other' => [
                ['Lampu Meja Belajar LED 3 Mode Cahaya', 45000, 95000, 'Lampu meja hemat energi dengan pilihan cahaya putih, netral, dan hangat yang ramah di mata.'],
                ['Sprei Katun Microtex Ukuran 120x200cm', 65000, 120000, 'Set sprei lengkap dengan 1 sarung bantal dan 1 sarung guling, bahan lembut dan tidak mudah luntur.'],
                ['Keranjang Laundry Lipat Jaring Breathable', 25000, 55000, 'Keranjang pakaian kotor lipat yang hemat ruang dan mudah dibawa ke tempat laundry.'],
            ],
        ],
        'Personal Care' => [
            'Makeup' => [
                ['Lip Tint Matte Tahan Lama Ringan di Bibir', 35000, 75000, 'Pewarna bibir bertekstur ringan dengan hasil akhir natural, cocok untuk aktivitas kuliah harian.'],
                ['Bedak Tabur Oil Control Transparan', 40000, 85000, 'Bedak halus membantu menahan minyak berlebih di wajah tanpa membuat tampilan dempul.'],
                ['Cushion Compact SPF 35 Coverage Natural', 85000, 155000, 'Alas bedak praktis dengan spons lembut dan perlindungan sinar UV untuk kegiatan luar ruangan.'],
            ],
            'Parfume' => [
                ['Parfum EDP Aroma Segar Citrus Woody 50ml', 65000, 145000, 'Wewangian Eau de Parfum tahan hingga 6-8 jam dengan perpaduan aroma jeruk segar dan kayu hangat.'],
                ['Body Mist Wangi Floral Lembut 100ml', 35000, 75000, 'Semprotan tubuh menyegarkan dengan aroma bunga lembut untuk pemakaian setelah mandi atau olahraga.'],
                ['Parfum Travel Size 30ml Unisex Tahan Lama', 45000, 99000, 'Botol parfum ringkas mudah dimasukkan ke saku tas untuk menyegarkan penampilan kapan saja.'],
            ],
            'Shower Needs' => [
                ['Sabun Mandi Cair Antibakteri Wangi Teh Hijau 450ml', 28000, 55000, 'Sabun mandi lembut yang membersihkan keringat seharian dengan aroma teh hijau menenangkan.'],
                ['Sampo Anti Ketombe Ekstrak Mint 340ml', 32000, 62000, 'Sampo menyegarkan kulit kepala agar bebas ketombe dan tidak lepek saat memakai helm.'],
                ['Handuk Mandi Microfiber Daya Serap Tinggi', 45000, 90000, 'Handuk ukuran dewasa berbahan microfiber cepat kering sehingga tidak mudah bau apek di kos.'],
            ],
            'Skincare' => [
                ['Sunscreen Gel SPF 50 PA++++ Tanpa Whitecast', 45000, 95000, 'Tabir surya bertekstur gel cepat meresap, nyaman untuk cuaca tropis Indonesia dan kulit berminyak.'],
                ['Sabun Cuci Muka Gentle Low pH 100ml', 35000, 75000, 'Pembersih wajah lembut menjaga kelembapan kulit tanpa terasa ketarik setelah dibilas.'],
                ['Moisturizer Gel Ceramide Menenangkan Kulit', 55000, 115000, 'Pelembap ringan untuk menjaga skin barrier tetap sehat di ruangan ber-AC maupun luar ruangan.'],
                ['Serum Niacinamide 5% Pencerah Wajah 20ml', 49000, 99000, 'Serum harian membantu menyamarkan bekas jerawat dan meratakan warna kulit secara bertahap.'],
            ],
            'Other' => [
                ['Deodoran Roll On Bebas Noda Kuning 50ml', 22000, 45000, 'Deodoran perlindungan 48 jam yang cepat kering dan tidak meninggalkan noda pada baju putih.'],
                ['Sikat Gigi Bulu Halus + Pasta Gigi Herbal', 20000, 40000, 'Paket perawatan gigi harian praktis untuk kebutuhan kamar mandi mahasiswa kos.'],
                ['Kapas Wajah Lembut Isi 100 Lembar', 15000, 30000, 'Kapas tebal tidak mudah robek dan bebas pemutih berbahaya untuk pemakaian toner dan pembersih wajah.'],
            ],
        ],
    ];

    /**
     * Curated pool size for free-commercial Unsplash images (via Picsum Unsplash license).
     */
    private const IMAGE_POOL_SIZE = 20;

    /**
     * Seed 100 posts with random sellers, categories, sub-categories, and free-commercial images.
     */
    public function run(): void
    {
        $sellers = Seller::all();

        if ($sellers->isEmpty()) {
            $this->call(SellerSeeder::class);
            $sellers = Seller::all();
        }

        [$thumbnailPool, $photoPool] = $this->prepareImagePools();

        $categories = PostForm::CATEGORIES;
        $categoryKeys = array_keys($categories);
        $conditions = [
            'Kondisi baru segel',
            'Kondisi mulus terawat',
            'Siap kirim hari ini',
            'Bisa COD area kampus',
            'Harga bersahabat mahasiswa',
            'Stok terbatas',
        ];

        for ($index = 1; $index <= 100; $index++) {
            $seller = $sellers->random();
            $category = $categoryKeys[array_rand($categoryKeys)];
            $subCategories = $categories[$category];
            $subCategory = $subCategories[array_rand($subCategories)];

            $items = self::PRODUCT_CATALOG[$category][$subCategory];
            $template = $items[array_rand($items)];

            [$baseTitle, $minPrice, $maxPrice, $baseDescription] = $template;

            $title = sprintf('%s #%d', $baseTitle, $index);
            $slug = Str::slug($title);

            // Round prices to neat IDR 1.000 increments
            $price = (int) (round(random_int($minPrice, $maxPrice) / 1000) * 1000);

            $thumbnail = $thumbnailPool[array_rand($thumbnailPool)];

            // 0 to 4 optional additional photos (some posts have none, some 1-4)
            $extraCount = random_int(0, 4);
            $photos = [];
            for ($p = 0; $p < $extraCount; $p++) {
                $photos[] = $photoPool[array_rand($photoPool)];
            }

            $city = $this->extractSellerCity($seller->address);
            $conditionNote = $conditions[array_rand($conditions)];
            $description = sprintf(
                "%s %s. Lokasi penjual: %s. Silakan pesan langsung atau tanya detail sebelum checkout.",
                $baseDescription,
                $conditionNote,
                $city,
            );

            Post::updateOrCreate(
                ['slug' => $slug],
                [
                    'seller_id' => $seller->id,
                    'thumbnail' => $thumbnail,
                    'photos' => $photos === [] ? null : $photos,
                    'title' => $title,
                    'price' => $price,
                    'category' => $category,
                    'sub_category' => $subCategory,
                    'description' => $description,
                ],
            );
        }
    }

    /**
     * Prepare local thumbnail and photo paths backed by free-commercial images.
     *
     * @return array{0: list<string>, 1: list<string>}
     */
    private function prepareImagePools(): array
    {
        $disk = Storage::disk('public');
        $disk->makeDirectory('posts/thumbnails');
        $disk->makeDirectory('posts/photos');

        $thumbnails = [];
        $photos = [];

        for ($i = 1; $i <= self::IMAGE_POOL_SIZE; $i++) {
            $thumbPath = "posts/thumbnails/seed-thumb-{$i}.jpg";
            $photoPath = "posts/photos/seed-photo-{$i}.jpg";

            $this->ensureImageFile(
                $disk,
                $thumbPath,
                "https://picsum.photos/seed/pasar-thumb-{$i}/800/1000",
                800,
                1000,
                $i,
            );

            $this->ensureImageFile(
                $disk,
                $photoPath,
                "https://picsum.photos/seed/pasar-photo-{$i}/900/700",
                900,
                700,
                $i + 100,
            );

            $thumbnails[] = $thumbPath;
            $photos[] = $photoPath;
        }

        return [$thumbnails, $photos];
    }

    /**
     * Download a free-commercial image if missing, falling back to a local GD image offline.
     */
    private function ensureImageFile(
        \Illuminate\Contracts\Filesystem\Filesystem $disk,
        string $relativePath,
        string $url,
        int $width,
        int $height,
        int $colorSeed,
    ): void {
        if ($disk->exists($relativePath) && $disk->size($relativePath) > 0) {
            return;
        }

        try {
            $response = Http::timeout(10)->withOptions(['allow_redirects' => true])->get($url);

            if ($response->successful() && strlen($response->body()) > 1000) {
                $disk->put($relativePath, $response->body());
                return;
            }
        } catch (\Throwable) {
            // Fall through to offline GD generator when network is unavailable.
        }

        $disk->put($relativePath, $this->generateFallbackJpeg($width, $height, $colorSeed));
    }

    /**
     * Generate a clean fallback JPEG locally if external network requests are unavailable.
     */
    private function generateFallbackJpeg(int $width, int $height, int $seed): string
    {
        if (function_exists('imagecreatetruecolor')) {
            $image = imagecreatetruecolor($width, $height);
            $r = 66 + (($seed * 29) % 140);
            $g = 57 + (($seed * 47) % 140);
            $b = 120 + (($seed * 19) % 110);
            $bg = imagecolorallocate($image, $r, $g, $b);
            imagefill($image, 0, 0, $bg);

            ob_start();
            imagejpeg($image, null, 85);
            $binary = (string) ob_get_clean();
            imagedestroy($image);

            return $binary;
        }

        // Minimal 1x1 JPEG bytes fallback if GD extension is absent
        return base64_decode(
            '/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////wgALCAABAAEBAREA/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxA='
        );
    }

    private function extractSellerCity(?string $rawAddress): string
    {
        if (!$rawAddress) {
            return 'Indonesia';
        }

        $decoded = json_decode($rawAddress, true);

        if (is_array($decoded)) {
            $parts = array_filter([
                $decoded['city'] ?? null,
                $decoded['province'] ?? null,
            ]);

            if ($parts !== []) {
                return implode(', ', $parts);
            }
        }

        return 'Indonesia';
    }
}
