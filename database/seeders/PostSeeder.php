<?php

namespace Database\Seeders;

use App\Filament\Resources\Posts\Schemas\PostForm;
use App\Models\Post;
use App\Models\Seller;
use Illuminate\Database\Seeder;
use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    /**
     * Catalog of Indonesian-adapted products grouped by category and sub-category.
     * Each entry: [title, minPrice, maxPrice, description, imageSearchQuery].
     */
    private const PRODUCT_CATALOG = [
        'Electronics' => [
            'Accessories' => [
                ['Kabel Charger USB-C Fast Charging 65W', 35000, 95000, 'Kabel charger USB Type-C bahan braided anti kusut, mendukung pengisian cepat hingga 65W untuk laptop dan smartphone.', 'kabel charger usb type c'],
                ['Earphone Wireless TWS Bluetooth 5.3', 120000, 290000, 'Earphone TWS suara jernih dengan charging case ringkas, cocok untuk kuliah online dan mendengarkan musik di kos.', 'earphone wireless tws bluetooth'],
                ['Powerbank Slim 10000mAh Dual Output', 110000, 225000, 'Powerbank ringan kapasitas 10000mAh dengan fitur pengisian cepat dan indikator baterai LED.', 'powerbank 10000mah'],
                ['Mouse Wireless Silent Click Ergonomis', 55000, 145000, 'Mouse tanpa kabel dengan tombol senyap sehingga nyaman dipakai di perpustakaan maupun ruang kerja bersama.', 'mouse wireless'],
                ['Laptop Stand Aluminium Lipat Portable', 65000, 150000, 'Penyangga laptop berbahan aluminium kokoh dan ringan, membantu posisi duduk tetap ergonomis saat mengerjakan tugas.', 'laptop stand aluminium'],
            ],
            'Desktop' => [
                ['Keyboard Mechanical 75% Hot-Swappable', 280000, 550000, 'Keyboard mekanikal ukuran ringkas untuk meja kos, nyaman untuk mengetik skripsi maupun bermain game ringan.', 'keyboard mechanical 75'],
                ['Monitor IPS 24 Inch Full HD 75Hz Bekas', 950000, 1450000, 'Monitor layar IPS kondisi terawat tanpa dead pixel, cocok untuk desain grafis dan multitasking tugas kuliah.', 'monitor komputer 24 inch'],
                ['Webcam HD 1080p dengan Mikrofon Bawaan', 140000, 275000, 'Kamera webcam jernih plug-and-play via USB untuk rapat organisasi dan kelas daring.', 'webcam 1080p'],
                ['Speaker Meja USB Stereo Kompak', 75000, 165000, 'Speaker ukuran ringkas bertenaga USB dengan kualitas suara seimbang untuk kamar kos.', 'speaker komputer usb'],
            ],
            'Smartphone' => [
                ['Smartphone Android 8/128GB Mulus Fullset', 1450000, 2400000, 'Unit smartphone pemakaian pribadi terawat, baterai masih awet, lengkap dengan dus dan charger asli.', 'smartphone android fullset'],
                ['HP Bekas Layar AMOLED 120Hz Resmi Indonesia', 1750000, 2900000, 'Ponsel garansi resmi Indonesia, bodi mulus minim lecet, siap pakai untuk kebutuhan harian mahasiswa.', 'hp smartphone amoled'],
                ['Smartphone Entry Level 4/64GB Siap Pakai', 750000, 1150000, 'Cocok untuk HP kedua, ojek online, atau komunikasi harian. Semua fungsi kamera dan sinyal normal.', 'smartphone android'],
            ],
            'Tablet' => [
                ['Tablet Belajar 10 Inch WiFi + Stylus Pen', 1600000, 2600000, 'Tablet layar luas ideal untuk mencatat materi kuliah PDF dan membaca e-book.', 'tablet stylus pen'],
                ['Tablet Gambar Grafis Ringan untuk Mahasiswa', 450000, 890000, 'Drawing pad responsif dengan pena sensitif tekanan, cocok bagi mahasiswa desain dan arsitektur.', 'drawing tablet pen pad'],
                ['iPad Mini Generasi Lawas Terawat 64GB', 2100000, 3200000, 'Unit tablet ringkas nyaman dibawa ke kampus, layar jernih dan tombol berfungsi normal.', 'ipad mini tablet'],
            ],
            'Other' => [
                ['Stop Kontak Timer Digital Anti Boros Listrik', 65000, 130000, 'Stop kontak pintar dengan pengaturan waktu otomatis agar penggunaan listrik di kos lebih hemat dan aman.', 'stop kontak timer digital'],
                ['Flashdisk OTG 64GB USB 3.0 Dua Konektor', 60000, 110000, 'Media penyimpanan praktis untuk memindahkan file presentasi antara HP dan laptop dengan cepat.', 'flashdisk otg usb'],
                ['Lampu Baca USB Fleksibel untuk Laptop', 25000, 55000, 'Lampu LED kecil hemat daya yang dapat ditekuk sesuai kebutuhan penerangan saat belajar malam.', 'lampu baca usb fleksibel'],
            ],
        ],
        'Fashion' => [
            "Men's Clothing" => [
                ['Kemeja Flanel Kotak Lengan Panjang Pria', 85000, 165000, 'Kemeja flanel bahan katun lembut dan adem, cocok dipakai ke kampus atau nongkrong santai.', 'kemeja flanel kotak pria'],
                ['Kaos Oversize Katun Combed 24s Polos', 49000, 89000, 'Kaos pria bahan combed 24s tebal tidak menerawang, jahitan rapi dan menyerap keringat.', 'kaos oversize polos'],
                ['Jaket Hoodie Fleece Tebal Warna Netral', 115000, 195000, 'Hoodie hangat dengan saku depan dan tudung tali serut, cocok untuk cuaca hujan dan ruang ber-AC.', 'jaket hoodie polos'],
                ['Celana Chino Panjang Pria Slim Fit', 95000, 175000, 'Celana bahan twill stretch nyaman bergerak seharian, tersedia ukuran standar lokal Indonesia.', 'celana chino panjang pria'],
            ],
            "Women's Clothing" => [
                ['Blouse Linen Kerah Korea Lengan Panjang', 79000, 149000, 'Atasan wanita bahan linen sejuk dengan potongan rapi, pas untuk kuliah maupun magang kantor.', 'blouse linen wanita'],
                ['Cardigan Rajut Premium Nyaman Dipakai', 75000, 145000, 'Outer rajut halus tidak gatal di kulit, mudah dipadukan dengan kemeja atau kaos polos.', 'cardigan rajut wanita'],
                ['Rok Plisket Panjang Bahan Hyget Jatuh', 55000, 99000, 'Rok lipit rapi dengan pinggang karet elastis, nyaman dipakai aktivitas kampus seharian.', 'rok plisket panjang'],
                ['Kemeja Batik Wanita Modern Motif Parang', 95000, 185000, 'Kemeja batik katun primisima adem untuk acara formal kampus, seminar, atau presentasi.', 'kemeja batik wanita motif parang'],
            ],
            'Other' => [
                ['Tas Ransel Kuliah Muat Laptop 15,6 Inch', 120000, 245000, 'Tas punggung tahan percikan air dengan kompartemen laptop empuk dan banyak saku organizer.', 'tas ransel laptop'],
                ['Topi Baseball Kanvas Polos Adjustable', 30000, 65000, 'Topi harian bahan katun kanvas nyaman dengan pengait belakang yang bisa disesuaikan.', 'topi baseball kanvas polos'],
                ['Totebag Kanvas Tebal Resleting Muat Binder', 35000, 75000, 'Totebag kuat dengan penutup resleting dan kantong dalam untuk menyimpan barang kecil.', 'totebag kanvas resleting'],
            ],
        ],
        'Living' => [
            'Cooking Needs' => [
                ['Panci Listrik Serbaguna 1,5 Liter Anak Kos', 85000, 165000, 'Panci elektrik praktis untuk memasak mie, sup, atau menumis dengan pengatur suhu dua tingkat.', 'panci listrik serbaguna'],
                ['Rice Cooker Mini 0,8 Liter Hemat Daya', 145000, 250000, 'Penanak nasi ukuran pas untuk 1-2 porsi mahasiswa kos, lengkap dengan fitur penghangat otomatis.', 'rice cooker mini'],
                ['Set Pisau Dapur dan Talenan Anti Slip', 45000, 95000, 'Perlengkapan masak ringkas berbahan stainless steel tajam beserta talenan plastik higienis.', 'set pisau dapur talenan'],
                ['Teko Listrik Pemanas Air Otomatis 1,8L', 75000, 135000, 'Ketel listrik cepat mendidih dengan fitur mati otomatis saat air matang, aman untuk kamar kos.', 'teko listrik pemanas air'],
            ],
            'Furniture' => [
                ['Meja Belajar Lipat Kayu Minimalis', 65000, 135000, 'Meja lesehan lipat dengan slot tablet dan gelas, ringan disimpan di sudut kamar kos.', 'meja belajar lipat kayu'],
                ['Rak Buku Susun 4 Tingkat Portable', 75000, 155000, 'Rak penyimpanan buku diktat dan perlengkapan kamar yang mudah dirakit tanpa alat khusus.', 'rak buku susun 4 tingkat'],
                ['Kursi Belajar Putar Hidrolik Bekas Terawat', 290000, 520000, 'Kursi kerja busa empuk dengan sandaran jaring breathable, roda lancar tanpa macet.', 'kursi kantor putar hidrolik'],
                ['Lemari Plastik Laci 4 Susun Kokoh', 165000, 295000, 'Lemari penyimpanan pakaian anti rayap dan anti lembap, ringan saat pindah kosan.', 'lemari plastik laci 4 susun'],
            ],
            'Other' => [
                ['Lampu Meja Belajar LED 3 Mode Cahaya', 45000, 95000, 'Lampu meja hemat energi dengan pilihan cahaya putih, netral, dan hangat yang ramah di mata.', 'lampu meja belajar led'],
                ['Sprei Katun Microtex Ukuran 120x200cm', 65000, 120000, 'Set sprei lengkap dengan 1 sarung bantal dan 1 sarung guling, bahan lembut dan tidak mudah luntur.', 'sprei kasur katun'],
                ['Keranjang Laundry Lipat Jaring Breathable', 25000, 55000, 'Keranjang pakaian kotor lipat yang hemat ruang dan mudah dibawa ke tempat laundry.', 'keranjang laundry lipat'],
            ],
        ],
        'Personal Care' => [
            'Makeup' => [
                ['Lip Tint Matte Tahan Lama Ringan di Bibir', 35000, 75000, 'Pewarna bibir bertekstur ringan dengan hasil akhir natural, cocok untuk aktivitas kuliah harian.', 'lip tint kosmetik'],
                ['Bedak Tabur Oil Control Transparan', 40000, 85000, 'Bedak halus membantu menahan minyak berlebih di wajah tanpa membuat tampilan dempul.', 'bedak tabur kosmetik'],
                ['Cushion Compact SPF 35 Coverage Natural', 85000, 155000, 'Alas bedak praktis dengan spons lembut dan perlindungan sinar UV untuk kegiatan luar ruangan.', 'cushion compact makeup'],
            ],
            'Parfume' => [
                ['Parfum EDP Aroma Segar Citrus Woody 50ml', 65000, 145000, 'Wewangian Eau de Parfum tahan hingga 6-8 jam dengan perpaduan aroma jeruk segar dan kayu hangat.', 'botol parfum edp'],
                ['Body Mist Wangi Floral Lembut 100ml', 35000, 75000, 'Semprotan tubuh menyegarkan dengan aroma bunga lembut untuk pemakaian setelah mandi atau olahraga.', 'body mist parfum'],
                ['Parfum Travel Size 30ml Unisex Tahan Lama', 45000, 99000, 'Botol parfum ringkas mudah dimasukkan ke saku tas untuk menyegarkan penampilan kapan saja.', 'parfum travel size 30ml'],
            ],
            'Shower Needs' => [
                ['Sabun Mandi Cair Antibakteri Wangi Teh Hijau 450ml', 28000, 55000, 'Sabun mandi lembut yang membersihkan keringat seharian dengan aroma teh hijau menenangkan.', 'sabun mandi cair botol'],
                ['Sampo Anti Ketombe Ekstrak Mint 340ml', 32000, 62000, 'Sampo menyegarkan kulit kepala agar bebas ketombe dan tidak lepek saat memakai helm.', 'botol sampo anti ketombe'],
                ['Handuk Mandi Microfiber Daya Serap Tinggi', 45000, 90000, 'Handuk ukuran dewasa berbahan microfiber cepat kering sehingga tidak mudah bau apek di kos.', 'handuk mandi microfiber'],
            ],
            'Skincare' => [
                ['Sunscreen Gel SPF 50 PA++++ Tanpa Whitecast', 45000, 95000, 'Tabir surya bertekstur gel cepat meresap, nyaman untuk cuaca tropis Indonesia dan kulit berminyak.', 'sunscreen gel skincare'],
                ['Sabun Cuci Muka Gentle Low pH 100ml', 35000, 75000, 'Pembersih wajah lembut menjaga kelembapan kulit tanpa terasa ketarik setelah dibilas.', 'facial wash sabun cuci muka'],
                ['Moisturizer Gel Ceramide Menenangkan Kulit', 55000, 115000, 'Pelembap ringan untuk menjaga skin barrier tetap sehat di ruangan ber-AC maupun luar ruangan.', 'moisturizer gel skincare'],
                ['Serum Niacinamide 5% Pencerah Wajah 20ml', 49000, 99000, 'Serum harian membantu menyamarkan bekas jerawat dan meratakan warna kulit secara bertahap.', 'serum niacinamide botol'],
            ],
            'Other' => [
                ['Deodoran Roll On Bebas Noda Kuning 50ml', 22000, 45000, 'Deodoran perlindungan 48 jam yang cepat kering dan tidak meninggalkan noda pada baju putih.', 'deodoran roll on'],
                ['Sikat Gigi Bulu Halus + Pasta Gigi Herbal', 20000, 40000, 'Paket perawatan gigi harian praktis untuk kebutuhan kamar mandi mahasiswa kos.', 'sikat gigi pasta gigi produk'],
                ['Kapas Wajah Lembut Isi 100 Lembar', 15000, 30000, 'Kapas tebal tidak mudah robek dan bebas pemutih berbahaya untuk pemakaian toner dan pembersih wajah.', 'kapas wajah kosmetik'],
            ],
        ],
    ];

    /**
     * Number of product-matched additional photos cached per catalog product.
     */
    private const EXTRA_PHOTOS_PER_PRODUCT = 3;

    /**
     * Total number of seeded posts to generate.
     */
    private const POST_COUNT = 50;

    /**
     * Seed 50 random posts across 10 sellers around UNNES Gunungpati,
     * ensuring every sub-category receives at least one post and using product-matched images.
     */
    public function run(): void
    {
        $sellers = Seller::where('address', 'like', '%Gunungpati%')->get();

        if ($sellers->count() !== 10) {
            $this->call(SellerSeeder::class);
            $sellers = Seller::where('address', 'like', '%Gunungpati%')->get();
        }

        if ($sellers->isEmpty()) {
            $sellers = Seller::all();
        }

        $productImages = $this->prepareProductImages();

        // Remove previously seeded posts so re-seeding always yields exactly POST_COUNT seeded posts.
        Post::where('thumbnail', 'like', 'posts/thumbnails/seed-%')->delete();

        $allSubCategoryPairs = [];
        foreach (PostForm::CATEGORIES as $category => $subCategories) {
            foreach ($subCategories as $subCategory) {
                $allSubCategoryPairs[] = [$category, $subCategory];
            }
        }

        // Guarantee every sub-category appears at least once, then fill remaining slots randomly.
        $slots = $allSubCategoryPairs;
        while (count($slots) < self::POST_COUNT) {
            $slots[] = $allSubCategoryPairs[array_rand($allSubCategoryPairs)];
        }
        $slots = array_slice($slots, 0, self::POST_COUNT);
        shuffle($slots);

        $conditions = [
            'Kondisi baru segel',
            'Kondisi mulus terawat',
            'Siap kirim hari ini',
            'Bisa COD sekitar UNNES',
            'Harga bersahabat mahasiswa',
            'Stok terbatas',
        ];

        foreach ($slots as $slotIndex => [$category, $subCategory]) {
            $index = $slotIndex + 1;
            $seller = $sellers->random();

            $items = self::PRODUCT_CATALOG[$category][$subCategory];
            $template = $items[array_rand($items)];

            [$baseTitle, $minPrice, $maxPrice, $baseDescription] = $template;

            $title = sprintf('%s #%d', $baseTitle, $index);
            $slug = Str::slug($title);

            // Round prices to neat IDR 1.000 increments
            $price = (int) (round(random_int($minPrice, $maxPrice) / 1000) * 1000);

            $imagesForProduct = $productImages[$baseTitle];
            $thumbnail = $imagesForProduct['thumbnail'];

            // 0 to 3 optional additional photos matching the same product
            $extraPool = $imagesForProduct['photos'];
            $extraCount = random_int(0, count($extraPool));
            $photos = [];
            if ($extraCount > 0) {
                $shuffled = $extraPool;
                shuffle($shuffled);
                $photos = array_slice($shuffled, 0, $extraCount);
            }

            $location = $this->extractSellerLocation($seller->address);
            $conditionNote = $conditions[array_rand($conditions)];
            $description = sprintf(
                "%s %s. Lokasi penjual: %s. Silakan pesan langsung atau tanya detail sebelum checkout.",
                $baseDescription,
                $conditionNote,
                $location,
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
     * Prepare local thumbnail and photo paths matched to each product title.
     *
     * @return array<string, array{thumbnail: string, photos: list<string>}>
     */
    private function prepareProductImages(): array
    {
        $disk = Storage::disk('public');
        $disk->makeDirectory('posts/thumbnails');
        $disk->makeDirectory('posts/photos');

        $imageMap = [];
        $pendingDownloads = [];
        $colorSeed = 1;

        foreach (self::PRODUCT_CATALOG as $subCategories) {
            foreach ($subCategories as $items) {
                foreach ($items as $item) {
                    [$baseTitle, , , , $imageQuery] = $item;
                    $productSlug = Str::slug($baseTitle);

                    $thumbPath = "posts/thumbnails/seed-{$productSlug}.jpg";
                    $this->queueDownloadIfMissing(
                        $disk,
                        $pendingDownloads,
                        $thumbPath,
                        $this->buildProductImageUrl($imageQuery, 800, 1000),
                        800,
                        1000,
                        $colorSeed++,
                    );

                    $photoSuffixes = ['produk', 'detail', 'kemasan'];
                    $photos = [];

                    for ($i = 0; $i < self::EXTRA_PHOTOS_PER_PRODUCT; $i++) {
                        $photoNum = $i + 1;
                        $photoPath = "posts/photos/seed-{$productSlug}-{$photoNum}.jpg";
                        $variantQuery = "{$imageQuery} {$photoSuffixes[$i]}";

                        $this->queueDownloadIfMissing(
                            $disk,
                            $pendingDownloads,
                            $photoPath,
                            $this->buildProductImageUrl($variantQuery, 900, 700),
                            900,
                            700,
                            $colorSeed++,
                        );

                        $photos[] = $photoPath;
                    }

                    $imageMap[$baseTitle] = [
                        'thumbnail' => $thumbPath,
                        'photos' => $photos,
                    ];
                }
            }
        }

        if ($pendingDownloads !== []) {
            $this->downloadImagesConcurrently($disk, $pendingDownloads);
        }

        return $imageMap;
    }

    /**
     * Build a product-matched image URL from Bing image thumbnails.
     */
    private function buildProductImageUrl(string $query, int $width, int $height): string
    {
        return sprintf(
            'https://tse2.mm.bing.net/th?q=%s&w=%d&h=%d&c=7&rs=1&p=0',
            rawurlencode($query),
            $width,
            $height,
        );
    }

    /**
     * Queue an image for download when it is not yet cached on disk.
     *
     * @param  array<int, array{path: string, url: string, width: int, height: int, seed: int}>  $pendingDownloads
     */
    private function queueDownloadIfMissing(
        \Illuminate\Contracts\Filesystem\Filesystem $disk,
        array &$pendingDownloads,
        string $relativePath,
        string $url,
        int $width,
        int $height,
        int $seed,
    ): void {
        if ($disk->exists($relativePath) && $disk->size($relativePath) > 0) {
            return;
        }

        $pendingDownloads[] = [
            'path' => $relativePath,
            'url' => $url,
            'width' => $width,
            'height' => $height,
            'seed' => $seed,
        ];
    }

    /**
     * Download pending product images in concurrent batches, falling back locally offline.
     *
     * @param  array<int, array{path: string, url: string, width: int, height: int, seed: int}>  $pendingDownloads
     */
    private function downloadImagesConcurrently(
        \Illuminate\Contracts\Filesystem\Filesystem $disk,
        array $pendingDownloads,
    ): void {
        foreach (array_chunk($pendingDownloads, 20) as $batch) {
            try {
                $responses = Http::pool(function (Pool $pool) use ($batch) {
                    foreach ($batch as $idx => $item) {
                        $pool->as((string) $idx)
                            ->timeout(15)
                            ->withHeaders([
                                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                            ])
                            ->withOptions(['allow_redirects' => true])
                            ->get($item['url']);
                    }
                });

                foreach ($batch as $idx => $item) {
                    $response = $responses[(string) $idx] ?? null;

                    if (
                        $response instanceof \Illuminate\Http\Client\Response
                        && $response->successful()
                        && str_starts_with((string) $response->header('Content-Type'), 'image/')
                        && strlen($response->body()) > 1000
                    ) {
                        $disk->put($item['path'], $response->body());
                        continue;
                    }

                    $disk->put(
                        $item['path'],
                        $this->generateFallbackJpeg($item['width'], $item['height'], $item['seed']),
                    );
                }
            } catch (\Throwable) {
                foreach ($batch as $item) {
                    if (!$disk->exists($item['path']) || $disk->size($item['path']) === 0) {
                        $disk->put(
                            $item['path'],
                            $this->generateFallbackJpeg($item['width'], $item['height'], $item['seed']),
                        );
                    }
                }
            }
        }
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

    private function extractSellerLocation(?string $rawAddress): string
    {
        if (!$rawAddress) {
            return 'Sekaran, Gunungpati';
        }

        $decoded = json_decode($rawAddress, true);

        if (is_array($decoded)) {
            $parts = array_filter([
                $decoded['village'] ?? null,
                $decoded['district'] ?? null,
            ]);

            if ($parts !== []) {
                return implode(', ', $parts);
            }

            $fallbackParts = array_filter([
                $decoded['city'] ?? null,
                $decoded['province'] ?? null,
            ]);

            if ($fallbackParts !== []) {
                return implode(', ', $fallbackParts);
            }
        }

        return 'Sekaran, Gunungpati';
    }
}
