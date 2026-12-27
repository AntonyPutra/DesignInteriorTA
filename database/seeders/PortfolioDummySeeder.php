<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use App\Models\PortfolioImage;
use App\Services\PortfolioSearchService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PortfolioDummySeeder extends Seeder
{
    /**
     * Palet warna arsitektural Pratama Design Studio per kategori.
     *
     * @var array<string, array{bg1: string, bg2: string, accent: string, text: string, muted: string}>
     */
    private const CATEGORY_PALETTES = [
        'landed-house' => [
            'bg1' => '#241B16',
            'bg2' => '#382820',
            'accent' => '#C96D56',
            'text' => '#F7F1EB',
            'muted' => '#CBB9AA',
        ],
        'apartment' => [
            'bg1' => '#1F2429',
            'bg2' => '#2E353D',
            'accent' => '#D8B899',
            'text' => '#F5F2ED',
            'muted' => '#B7C0C9',
        ],
        'fb' => [
            'bg1' => '#2B1D19',
            'bg2' => '#412A22',
            'accent' => '#D6895E',
            'text' => '#FAF2EC',
            'muted' => '#D2BAAF',
        ],
        'booth' => [
            'bg1' => '#1C2520',
            'bg2' => '#2A3830',
            'accent' => '#9EB492',
            'text' => '#F1F5F0',
            'muted' => '#B5C4B2',
        ],
        'office' => [
            'bg1' => '#1B1E25',
            'bg2' => '#292F3B',
            'accent' => '#C9AD7E',
            'text' => '#F3F2EE',
            'muted' => '#B5BCC8',
        ],
    ];

    /**
     * Seeder 90 portofolio realistis & detail (18 proyek per kategori) untuk
     * Pratama AI Portfolio Search dan demo Tugas Akhir.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('portfolio_images')->truncate();
        DB::table('portfolios')->truncate();
        Schema::enableForeignKeyConstraints();
        Storage::disk('public')->deleteDirectory('portfolios');

        $categories = [
            'landed-house' => PortfolioCategory::firstOrCreate(
                ['slug' => 'landed-house'],
                ['name' => 'Landed House', 'is_active' => true]
            ),
            'apartment' => PortfolioCategory::firstOrCreate(
                ['slug' => 'apartment'],
                ['name' => 'Apartment', 'is_active' => true]
            ),
            'fb' => PortfolioCategory::firstOrCreate(
                ['slug' => 'fb'],
                ['name' => 'F&B', 'is_active' => true]
            ),
            'booth' => PortfolioCategory::firstOrCreate(
                ['slug' => 'booth'],
                ['name' => 'Booth', 'is_active' => true]
            ),
            'office' => PortfolioCategory::firstOrCreate(
                ['slug' => 'office'],
                ['name' => 'Office', 'is_active' => true]
            ),
        ];

        $projects = $this->getProjectsDataset();
        $searchService = app(PortfolioSearchService::class);
        $embeddingCount = 0;

        foreach ($projects as $item) {
            $category = $categories[$item['category_slug']];
            $slug = Str::slug($item['title']);

            $mainImagePath = $this->generateTypographySvg(
                "portfolios/main/{$slug}.svg",
                $item['category_slug'],
                $category->name,
                $item['title'],
                "{$item['design_style']}  •  {$item['year']}"
            );
            $gallery1Path = $this->generateTypographySvg(
                "portfolios/gallery/{$slug}-1.svg",
                $item['category_slug'],
                "{$category->name}  /  Galeri 01",
                $item['gallery_captions'][0],
                "{$item['title']}  •  {$item['year']}"
            );
            $gallery2Path = $this->generateTypographySvg(
                "portfolios/gallery/{$slug}-2.svg",
                $item['category_slug'],
                "{$category->name}  /  Galeri 02",
                $item['gallery_captions'][1],
                "{$item['title']}  •  {$item['year']}"
            );

            $portfolio = Portfolio::create([
                'portfolio_category_id' => $category->id,
                'title'                 => $item['title'],
                'title_en'              => $item['title_en'],
                'slug'                  => $slug,
                'client_name'           => $item['client_name'],
                'hide_client_name'      => $item['hide_client_name'],
                'location'              => $item['location'],
                'project_type'          => $item['project_type'],
                'room_type'             => $item['room_type'],
                'design_style'          => $item['design_style'],
                'description'           => $item['description'],
                'description_en'        => $item['description_en'],
                'year'                  => $item['year'],
                'main_image'            => $mainImagePath,
                'status'                => 'published',
            ]);

            PortfolioImage::create([
                'portfolio_id' => $portfolio->id,
                'image'        => $gallery1Path,
                'caption'      => $item['gallery_captions'][0],
            ]);

            PortfolioImage::create([
                'portfolio_id' => $portfolio->id,
                'image'        => $gallery2Path,
                'caption'      => $item['gallery_captions'][1],
            ]);

            try {
                if ($searchService->updatePortfolioEmbedding($portfolio)) {
                    $embeddingCount++;
                }
            } catch (\Throwable $e) {
                // Abaikan kegagalan API eksternal agar Local Fallback tetap berjalan aman
            }
        }

        if ($this->command) {
            $this->command->info('PortfolioDummySeeder selesai: ' . count($projects) . " proyek dibuat (embedding tersimpan: {$embeddingCount}).");
        }
    }

    /**
     * Buat file SVG dummy tipografi bernuansa arsitektural Pratama Design Studio.
     */
    private function generateTypographySvg(
        string $targetRelativePath,
        string $categorySlug,
        string $eyebrowLabel,
        string $headline,
        string $footerLabel
    ): string {
        $palette = self::CATEGORY_PALETTES[$categorySlug] ?? self::CATEGORY_PALETTES['landed-house'];
        $esc = static fn (string $v): string => htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $safeEyebrow = $esc(mb_strtoupper($eyebrowLabel, 'UTF-8'));
        $safeFooter = $esc($footerLabel);

        $wrapped = wordwrap($headline, 26, "\n", true);
        $lines = array_slice(explode("\n", $wrapped), 0, 3);
        $lineCount = count($lines);
        $startY = $lineCount === 1 ? 305 : ($lineCount === 2 ? 286 : 266);

        $titleElements = '';
        foreach ($lines as $idx => $line) {
            $y = $startY + ($idx * 42);
            $titleElements .= '<text x="400" y="' . $y . '" text-anchor="middle" fill="' . $palette['text'] . '" font-family="Georgia, \'Times New Roman\', serif" font-size="31" font-weight="600" letter-spacing="-0.4">' . $esc(trim($line)) . '</text>' . "\n";
        }

        $footerY = $startY + ($lineCount * 42) + 28;
        $dividerY = $startY - 34;

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" width="800" height="600">
  <defs>
    <linearGradient id="bgGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$palette['bg1']}"/>
      <stop offset="100%" stop-color="{$palette['bg2']}"/>
    </linearGradient>
    <radialGradient id="glow" cx="80%" cy="22%" r="55%">
      <stop offset="0%" stop-color="{$palette['accent']}" stop-opacity="0.24"/>
      <stop offset="100%" stop-color="{$palette['accent']}" stop-opacity="0"/>
    </radialGradient>
    <pattern id="archGrid" width="60" height="60" patternUnits="userSpaceOnUse">
      <path d="M 60 0 L 0 0 0 60" fill="none" stroke="#ffffff" stroke-opacity="0.045" stroke-width="1"/>
    </pattern>
  </defs>

  <rect width="800" height="600" fill="url(#bgGrad)"/>
  <rect width="800" height="600" fill="url(#archGrid)"/>
  <rect width="800" height="600" fill="url(#glow)"/>

  <rect x="34" y="34" width="732" height="532" rx="14" fill="none" stroke="{$palette['accent']}" stroke-opacity="0.28" stroke-width="1.2"/>
  <rect x="44" y="44" width="712" height="512" rx="10" fill="none" stroke="#ffffff" stroke-opacity="0.08" stroke-width="1"/>

  <text x="400" y="196" text-anchor="middle" fill="{$palette['accent']}" font-family="system-ui, -apple-system, sans-serif" font-size="13" font-weight="700" letter-spacing="3.2">{$safeEyebrow}</text>
  <line x1="355" y1="{$dividerY}" x2="445" y2="{$dividerY}" stroke="{$palette['accent']}" stroke-opacity="0.65" stroke-width="1.5"/>

  {$titleElements}

  <text x="400" y="{$footerY}" text-anchor="middle" fill="{$palette['muted']}" font-family="system-ui, -apple-system, sans-serif" font-size="15" font-weight="500" letter-spacing="0.8">{$safeFooter}</text>
  <text x="400" y="534" text-anchor="middle" fill="#ffffff" fill-opacity="0.28" font-family="system-ui, -apple-system, sans-serif" font-size="10" font-weight="600" letter-spacing="3">PRATAMA DESIGN STUDIO</text>
</svg>
SVG;

        Storage::disk('public')->put($targetRelativePath, $svg);

        return $targetRelativePath;
    }

    /**
     * Dataset 90 proyek realistis (18 per kategori) dengan narasi teknis lengkap.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getProjectsDataset(): array
    {
        $landedHouse = [
            ['Kitchen Set Japandi Warm Oak & Island Marmer', 'Bpk. Hendra Wijaya', false, 'Tembalang, Semarang', 'Kitchen', 'Japandi', 2025, 28,
                'Proyek dapur bersih untuk keluarga muda dengan dua anak yang menginginkan area memasak menyatu secara harmonis dengan ruang makan. Rangka kabinet menggunakan multiplek 18mm dengan finishing HPL Taco motif kayu warm oak berpadu top table marmer Carrara tahan noda. Di bawah kabinet gantung dipasang LED strip tersembunyi 3000K yang memantul lembut ke backsplash keramik zellige putih. Dengan luas area 28 m², desain full-plafon dan laci tarik sudut menghadirkan penyimpanan tersembunyi tanpa mengganggu sirkulasi terbuka.'],
            ['Dapur Minimalis Kayu Solid & Granit Nero Rumah Tropis', 'Ibu Ratna Kusuma', false, 'Sleman, Yogyakarta', 'Kitchen', 'Tropical Contemporary', 2024, 24,
                'Klien menginginkan dapur basah sekaligus pantry kering yang tahan terhadap kelembapan iklim tropis serta mudah dibersihkan setiap hari. Struktur bawah memakai PVC board anti-rayap dengan pintu kayu jati solid finishing matte natural dan top table granit Nero Absolute. Pencahayaan mengandalkan bukaan jendela taman samping di siang hari serta ambient warm lighting 3000K pada malam hari. Area seluas 24 m² ini ditata dengan layout L-shape dan zonasi sirkulasi terbuka menuju ruang makan keluarga.'],
            ['Living Room Modern Luxury Marmer & Fluted Walnut', 'Keluarga Gunawan', true, 'PIK 2, Jakarta Utara', 'Living Room', 'Modern Luxury', 2026, 52,
                'Dirancang untuk hunian dua lantai yang sering menerima tamu kolega bisnis sekaligus menjadi tempat berkumpul keluarga besar di akhir pekan. Dinding utama menonjolkan slab marmer Statuario berbingkai panel kayu walnut fluted serta lis stainless brushed brass. Tata cahaya menggunakan cove ceiling 3000K yang dapat diredupkan dan spotlight terarah pada karya seni dinding. Luas ruang 52 m² dioptimalkan dengan lantai SPC herringbone serta penyimpanan tersembunyi di balik backdrop TV.'],
            ['Master Bedroom Minimalis Duco Matte & Panel Kayu', 'Bpk. Aditya Pratama', false, 'Dago, Bandung', 'Master Bedroom', 'Minimalist', 2025, 34,
                'Kamar tidur utama pasangan profesional ini dirancang sebagai ruang peristirahatan yang tenang, bebas distraksi visual, dan hangat di udara sejuk Bandung. Headboard menggunakan panel multiplek 18mm berlapis Duco matte warm grey berpadu kisi HPL kayu oak dan nakas melayang. Lampu baca tersembunyi dan LED strip 3000K di belakang headboard menciptakan suasana relaksasi sebelum tidur. Dengan luas 34 m², lemari pakaian full-plafon pintu geser menghemat ruang gerak di sisi ranjang.'],
            ['Scandinavian Sunlit Dining & Ruang Keluarga Terbuka', 'Ibu Nadia Larasati', false, 'Kemang, Jakarta Selatan', 'Dining Room', 'Scandinavian', 2024, 42,
                'Klien membutuhkan ruang makan yang terasa terang dan lapang untuk aktivitas belajar anak sekaligus menjamu kerabat dekat. Dominasi warna putih kapur dipadukan meja makan kayu ash solid, kursi rotan alami, dan lantai SPC herringbone warna light oak. Pencahayaan alami dari pintu lipat kaca taman diperkuat pendant lamp 3000K berkap kain linen di atas meja makan. Ruang seluas 42 m² ini memanfaatkan credenza rendah sebagai penyimpan perlengkapan makan tanpa memutus pandangan.'],
            ['Walk-In Closet Kaca Tempered Fluted & Brass', 'Ibu Clarissa Tan', true, 'Citraland, Surabaya', 'Walk-In Closet', 'Modern Luxury', 2025, 22,
                'Ruang ganti pribadi ini menjawab kebutuhan klien akan penyimpanan koleksi tas, jam tangan, dan busana kerja agar tertata bak butik pribadi. Lemari dibangun dari multiplek 18mm finishing HPL linen beige dengan pintu kaca tempered fluted berbingkai aluminium champagne. Setiap ambalan dilengkapi sensor LED strip 3000K otomatis saat pintu dibuka sehingga detail koleksi terlihat jelas. Luas ruangan 22 m² dimaksimalkan lewat island drawer berlapis velvet di bagian tengah untuk aksesori.'],
            ['Foyer & Ruang Tamu Industrial Semen Ekspos', 'Bpk. Dimas Saputra', false, 'Setiabudi, Bandung', 'Foyer', 'Industrial', 2023, 30,
                'Hunian pasangan arsitek muda ini menginginkan kesan pertama yang berkarakter urban namun tetap terasa hangat bagi tamu. Dinding foyer dilapisi microcement semen ekspos berpadu rak besi hollow hitam powder coating dan bangku kayu jati reklamasi. Track spotlight 3000K menyorot tekstur dinding dan tanaman indoor agar tidak terlihat dingin. Area 30 m² ini memiliki kabinet sepatu tersembunyi setinggi plafon yang menjaga pintu masuk tetap rapi.'],
            ['Kamar Mandi Utama Travertine & Vanity Kayu Jati', 'Bpk. Reza Mahendra', true, 'Canggu, Bali', 'Bathroom', 'Tropical Contemporary', 2025, 18,
                'Kamar mandi utama vila hunian ini dirancang menghadirkan pengalaman relaksasi ala resor spa tropis di dalam rumah. Dinding dan area basah memakai batu travertine honed dengan kabinet vanity gantung kayu jati solid tahan lembap dan wastafel batu alam. Pencahayaan backlit 3000K di balik cermin bundar berpadu downlight anti-silau IP65 memberikan nuansa tenang. Luas 18 m² dibagi tegas antara area kering, shower kaca tempered frameless, dan bathtub berdiri bebas.'],
            ['Ruang Keluarga Mid-Century Teak & Sofa Kulit', 'Ibu Kartika Dewi', false, 'Senopati, Jakarta Selatan', 'Living Room', 'Mid-Century Modern', 2024, 38,
                'Klien pencinta furnitur klasik era 1960-an menginginkan ruang keluarga yang hangat, ekspresif, namun tetap praktis untuk kehidupan modern. Credenza media dibuat custom dari veneer kayu jati berpadu sofa kulit cognac dan karpet tenun motif geometris. Lampu lantai brass dan ambient warm lighting 3000K memperkaya warna kayu saat malam hari. Dengan luas 38 m², penataan furnitur berkaki ramping menjaga lantai SPC terlihat lega dan mudah dibersihkan.'],
            ['Dapur Kering Handleless Duco Putih & Oak Island', 'Bpk. Arif Budiman', false, 'Gajahmungkur, Semarang', 'Kitchen', 'Minimalist', 2023, 26,
                'Dirancang bagi keluarga yang gemar membuat kue dan konten memasak di rumah sehingga membutuhkan tampilan dapur bersih dan fotogenik. Kabinet memakai multiplek 18mm finishing Duco putih matte tanpa gagang dengan mekanisme push-to-open dan island berlapis HPL oak. Lampu gantung linear 3000K dan LED under-cabinet menerangi area kerja meja kuarsa putih secara merata. Luas 26 m² dilengkapi pantry tall-unit tersembunyi untuk oven tanam dan penyimpanan bahan kering.'],
            ['Kamar Anak Japandi Modular & Sudut Belajar', 'Keluarga Santoso', false, 'Pakuwon, Surabaya', 'Bedroom', 'Japandi', 2025, 20,
                'Kamar tidur anak usia sekolah dasar ini dirancang adaptif agar tetap relevan hingga remaja tanpa perlu renovasi besar. Rangka dipan dan meja belajar menggunakan HPL Taco motif birch berpadu aksen warna sage green finishing Duco matte. Pencahayaan dibagi dua zona: task light 4000K di meja belajar dan lampu tidur warm 3000K yang menenangkan. Luas kamar 20 m² dimaksimalkan lewat laci kolong ranjang dan rak buku vertikal full-plafon.'],
            ['Home Office & Perpustakaan Privat Kayu Walnut', 'Bpk. Teguh Hartono', true, 'BSD City, Tangerang', 'Home Office', 'Tropical Contemporary', 2026, 25,
                'Ruang kerja khusus eksekutif yang bekerja secara hybrid ini membutuhkan ketenangan akustik dan latar belakang profesional untuk rapat daring. Rak buku full-plafon menggunakan multiplek finishing veneer walnut dengan panel akustik kain linen di sisi dinding. LED strip 3000K pada setiap ambalan buku berpadu lampu meja kerja 4000K menjaga kenyamanan visual. Luas 25 m² ini juga menyediakan sofa baca kecil dan kabinet arsip tersembunyi.'],
            ['Ruang Tamu Neo-Classic Wainscoting & Chandelier', 'Ibu Helena Wijaya', false, 'Menteng, Jakarta Pusat', 'Living Room', 'Neo-Classic', 2025, 48,
                'Hunian keluarga mapan ini mengusung keanggunan klasik Eropa yang disederhanakan agar tetap terasa ringan dan relevan. Dinding dihiasi profil wainscoting finishing Duco broken white berpadu lantai marmer crema dan meja konsol aksen kuningan. Pencahayaan mengandalkan chandelier kristal hangat 3000K serta wall sconce simetris di kedua sisi perapian dekoratif. Dengan luas 48 m², tata letak simetris menciptakan alur percakapan yang intim bagi tamu dan keluarga.'],
            ['Dapur & Ruang Makan Terbuka Scandinavian Pastel', 'Ibu Ratih Permata', false, 'Banyumanik, Semarang', 'Kitchen', 'Scandinavian', 2024, 30,
                'Pasangan muda yang baru menempati rumah tapak ini menginginkan dapur ceria namun tetap rapi saat menyatu dengan ruang makan. Kabinet bawah memakai finishing Duco sage pastel sementara kabinet atas menggunakan HPL Taco kayu ash muda dan top table solid surface. Pendant lamp keramik matte 3000K menggantung di atas meja makan kayu solid untuk empat hingga enam orang. Luas 30 m² memanfaatkan bangku makan built-in dengan ruang simpan di bagian bawahnya.'],
            ['Kamar Tidur Tamu Tropical Kayu Jati & Rotan', 'Bpk. Yoga Pradipta', false, 'Ubud, Bali', 'Bedroom', 'Tropical Contemporary', 2023, 22,
                'Kamar tamu yang juga disiapkan untuk keluarga dari luar kota ini menonjolkan kesegaran material alami khas arsitektur Nusantara. Dipan dan lemari pakaian memadukan rangka kayu jati solid dengan anyaman rotan alami yang memberi sirkulasi udara baik. Lampu nakas kap tenun 3000K dan kipas plafon kayu menciptakan suasana sejuk tanpa bergantung penuh pada pendingin ruangan. Luas 22 m² ditata terbuka menghadap teras taman belakang.'],
            ['Powder Room Modern Luxury Onyx & Brass Mirror', 'Keluarga Prawira', true, 'Pondok Indah, Jakarta Selatan', 'Bathroom', 'Modern Luxury', 2026, 9,
                'Kamar mandi tamu di lantai dasar ini dirancang menjadi kejutan visual yang berkesan bagi setiap pengunjung rumah. Dinding wastafel menggunakan batu onyx backlit yang memancarkan cahaya hangat 3000K berpadu keran tanam kuningan brushed gold. Kabinet bawah mungil berlapis HPL walnut gelap menyimpan perlengkapan handuk tamu secara tersembunyi. Meskipun luasnya hanya 9 m², cermin tinggi hingga plafon memberi ilusi ruang yang jauh lebih lapang.'],
            ['Family Lounge & Home Theater Kedap Suara', 'Bpk. Raymond Salim', true, 'Alam Sutera, Tangerang', 'Living Room', 'Modern Luxury', 2025, 36,
                'Ruang hiburan keluarga di lantai atas ini dibuat khusus untuk menonton film bersama dengan kualitas audio maksimal tanpa mengganggu kamar lain. Dinding dilapisi panel akustik perforated wood dan kain suede gelap berpadu karpet tebal peredam gema. Pencahayaan cove floor dan wall washer 3000K yang dapat diredupkan menghadirkan atmosfer bioskop privat. Luas 36 m² dilengkapi sofa modular recliner serta minibar tersembunyi di sudut belakang.'],
            ['Teras Tertutup & Sunroom Minimalis Kaca Tempered', 'Ibu Dewi Anggraini', false, 'Pakualaman, Yogyakarta', 'Living Room', 'Minimalist', 2024, 27,
                'Area belakang rumah yang semula kosong diubah menjadi ruang duduk santai semi-outdoor untuk menikmati kopi pagi dan membaca buku. Rangka partisi menggunakan besi hollow hitam powder coating dengan kaca tempered bening yang mengarah ke kolam ikan. Plafon kisi kayu ulin dan lantai keramik terazzo matte berpadu lampu dinding 3000K yang hangat di senja hari. Luas 27 m² ini dilengkapi bangku beton acian dengan bantalan linen tahan cuaca.'],
        ];

        $apartment = [
            ['Studio Compact Japandi 28m² Partisi Kisi Kayu', 'Sdr. Kevin Halim', false, 'Setiabudi, Jakarta Selatan', 'Studio', 'Japandi', 2025, 28,
                'Apartemen studio milik profesional muda ini membutuhkan pemisahan visual antara area tidur dan ruang tamu tanpa membuat ruangan terasa sempit. Solusi dihadirkan lewat partisi kisi kayu solid dan lemari pakaian full-plafon berlapis HPL Taco motif oak pucat. Lampu cove ceiling 3000K dan strip LED di bawah dipan platform menciptakan kesan melayang dan hangat. Pada luas 28 m², meja kerja lipat dan laci bawah tempat tidur menampung seluruh barang secara rapi.'],
            ['Apartemen 2BR Japandi Warm Beige & SPC Herringbone', 'Ibu Melisa Putri', false, 'Pakuwon, Surabaya', 'Living Room', 'Japandi', 2026, 56,
                'Hunian pasangan baru menikah ini menyatukan ruang keluarga, area makan, dan dapur kering dalam satu alur terbuka yang nyaman. Seluruh lantai diganti memakai SPC herringbone motif warm oak dipadukan dinding panel HPL linen beige dan kabinet Duco matte krem. Pencahayaan warm lighting 3000K dengan dimmer memungkinkan perubahan suasana dari aktivitas siang ke waktu santai malam. Luas 56 m² terasa jauh lebih lega berkat cermin besar di sisi meja makan.'],
            ['Kitchen Set Mini Apartemen 1BR Handleless & Kuarsa', 'Sdri. Tasya Amelia', true, 'Ciumbuleuit, Bandung', 'Kitchen', 'Minimalist', 2024, 14,
                'Dapur single-line di unit apartemen satu kamar ini dirancang ulang agar mampu menampung peralatan masak lengkap dan mesin cuci front-loading. Rangka multiplek 18mm finishing Duco putih satin dipadukan top table batu kuarsa putih dan backsplash kaca tempered back-painted. LED strip 3000K di bawah kabinet atas menerangi area persiapan makanan secara optimal. Luas koridor dapur 14 m² tetap lapang berkat kabinet tinggi hingga plafon dan rak tarik botol bumbu.'],
            ['TV Panel Wood Slat & Sofa Lounge Apartemen 2BR', 'Bpk. Rendra Setiawan', false, 'Simpang Lima, Semarang', 'Living Room', 'Minimalist', 2025, 32,
                'Klien menginginkan ruang tengah apartemen yang bebas dari kabel berantakan sekaligus memiliki banyak tempat penyimpanan barang keluarga. Dinding utama diolah dengan backdrop TV kisi kayu WPC walnut dan kabinet gantung multiplek berlapis HPL abu-abu hangat. Lampu LED strip 3000K di sisi vertikal panel memberi aksen kedalaman dramatis saat menonton televisi. Area 32 m² ini ditata dengan sofa L-shape kompak yang menjaga jalur menuju balkon tetap bebas.'],
            ['Kamar Tidur Apartemen Scandinavian Linen & Cermin', 'Ibu Vanessa Wijaya', true, 'PIK, Jakarta Utara', 'Bedroom', 'Scandinavian', 2025, 19,
                'Kamar tidur utama apartemen menghadap laut ini dirancang cerah dan lembut agar penghuni selalu merasa segar saat bangun pagi. Lemari pakaian full-plafon menggunakan pintu cermin bronze berbingkai aluminium tipis yang memantulkan cahaya alami jendela. Headboard kain linen oatmeal dipadukan nakas kayu ash dan lampu gantung 3000K di kedua sisi ranjang. Pada luas 19 m², meja rias gantung terintegrasi langsung dengan kabinet TV kamar.'],
            ['Penthouse Modern Luxury Marmer Nero & Walnut', 'Bpk. Daniel Kusumo', true, 'SCBD, Jakarta Selatan', 'Living Room', 'Modern Luxury', 2026, 110,
                'Unit penthouse eksklusif ini dirancang untuk menjamu tamu VIP dengan latar pemandangan cakrawala kota Jakarta. Area ruang tamu dan bar counter memadukan slab marmer Nero Marquina, veneer kayu walnut gelap, dan aksen kuningan brushed brass. Sistem pencahayaan pintar 2700K–3000K dan tirai bermotor terintegrasi untuk mengatur nuansa ruang secara instan. Luas 110 m² dibagi mulus menjadi zona lounge formal, ruang makan 8 kursi, dan dry bar.'],
            ['Apartemen Loft Industrial Mezzanine Besi Hollow', 'Sdr. Bagas Prakoso', false, 'Dago, Bandung', 'Loft', 'Industrial', 2024, 44,
                'Unit apartemen high-ceiling ini dimaksimalkan fungsinya dengan membangun lantai mezzanine untuk ruang tidur pribadi di atas ruang kerja. Struktur mezzanine memakai baja WF dan besi hollow hitam powder coating dengan anak tangga kayu merbau solid. Track spotlight 3000K menyorot dinding bata ekspos cat putih kapur dan meja kerja panjang di lantai bawah. Total luas efektif 44 m² memberi privasi penuh antara area istirahat dan area menerima teman.'],
            ['Pantry & Breakfast Nook Apartemen Scandinavian', 'Ibu Fiona Angelina', false, 'Darmo, Surabaya', 'Kitchen', 'Scandinavian', 2023, 16,
                'Sudut dapur apartemen eksekutif muda ini diubah menjadi area sarapan yang efisien sebelum berangkat kerja. Kabinet bawah memakai finishing Duco biru abu-abu lembut dengan ambalan terbuka kayu oak dan top table granit putih. Pendant lamp 3000K menerangi meja bar lipat yang dapat menampung dua kursi tinggi tanpa menghalangi jalan. Luas 16 m² ini juga menyembunyikan kulkas tanam dan microwave di dalam tall-cabinet rapi.'],
            ['Home Office Corner Apartemen 1BR Panel Akustik', 'Sdr. Yoga Permana', false, 'Kuningan, Jakarta Selatan', 'Home Office', 'Minimalist', 2025, 12,
                'Ceruk ruang di dekat jendela apartemen dimanfaatkan menjadi ruang kerja profesional bagi konsultan TI yang sering rapat jarak jauh. Meja kerja custom dari multiplek 18mm HPL dark walnut dilengkapi jalur kabel tersembunyi dan laci arsip. Dinding samping dipasang panel akustik PET felt abu-abu untuk meredam gema suara serta lampu LED 3000K/4000K yang dapat diatur. Area 12 m² ini membuktikan ruang kerja produktif tetap bisa hadir di unit kompak.'],
            ['Kamar Mandi Apartemen Terazzo & Matte Black', 'Ibu Cindy Hartono', false, 'Candisari, Semarang', 'Bathroom', 'Tropical Contemporary', 2024, 10,
                'Renovasi kamar mandi apartemen lama ini bertujuan menghilangkan kesan sempit dan lembap menjadi ruang bersih bergaya modern. Dinding dan lantai dilapisi ubin terazzo abu-abu muda berpadu sanitari hitam matte serta partisi shower kaca tempered bening. Kabinet cermin atas dengan LED strip 3000K menyimpan perlengkapan mandi agar wastafel selalu kosong. Luas 10 m² terasa jauh lebih terang berkat tata cahaya merata dan ventilasi exhaust yang ditingkatkan.'],
            ['Apartemen 2BR Mid-Century Aksen Rotan & Jati', 'Bpk. Farhan Hakim', true, 'Seminyak, Bali', 'Living Room', 'Mid-Century Modern', 2025, 62,
                'Apartemen investasi sekaligus tempat singgah keluarga di Bali ini mengusung karakter hangat khas Mid-Century tropis. Kabinet credenza dan pintu lemari memadukan kayu jati finishing matte dengan anyaman rotan alami yang bernapas. Lampu meja kap linen dan cahaya warm 3000K berpadu lantai SPC kayu hangat menciptakan nuansa vila di ketinggian. Luas 62 m² ditata mengalir menuju balkon santai dengan kursi anyam outdoor.'],
            ['Studio Minimalis Monokrom & Hidden Murphy Bed', 'Sdr. Ivan Kurniawan', false, 'Sudirman, Jakarta Pusat', 'Studio', 'Minimalist', 2022, 26,
                'Klien yang sering menerima tamu kerja di apartemen studionya membutuhkan ranjang yang dapat disembunyikan pada siang hari. Kami merancang Murphy bed custom berbahan rangka besi dan panel multiplek HPL abu-abu arang yang menyatu dengan lemari buku. Ketika ranjang dilipat, lampu track 3000K menerangi sofa dua dudukan dan meja kopi lipat di tengah ruangan. Luas 26 m² menjadi multifungsi layaknya ruang tamu sekaligus kamar tidur hotel.'],
            ['Apartemen Neo-Classic 3BR Wall Moulding & Parquet', 'Ibu Margaretha Tan', true, 'Kemayoran, Jakarta Utara', 'Living Room', 'Neo-Classic', 2025, 88,
                'Unit tiga kamar ini direnovasi total bagi keluarga yang menyukai kemewahan klasik yang tidak berlebihan. Dinding ruang keluarga dihiasi list moulding Duco putih gading berpadu lantai parket kayu rekayasa dan gorden dua lapis bermotor. Chandelier kuningan modern berpadu cove lighting 3000K menonjolkan detail plafon drop ceiling yang elegan. Luas 88 m² dioptimalkan dengan ruang makan enam kursi dan lemari pajang kaca bening.'],
            ['Master Bedroom Apartemen Japandi Platform Bed', 'Bpk. Wisnu Nugroho', false, 'BSD City, Tangerang', 'Bedroom', 'Japandi', 2024, 21,
                'Kamar tidur utama unit apartemen keluarga ini dirancang mengutamakan keamanan anak kecil tanpa sudut furnitur yang tajam. Dipan model platform rendah dibuat dari multiplek 18mm HPL Taco oak dengan ujung membulat dan tangga pendek berlapis karpet. Pencahayaan tidak langsung 3000K di sepanjang perimeter plafon memberi rasa tenang tanpa silau di mata. Luas 21 m² menampung lemari baju full-plafon serta sudut meja kerja ringkas di dekat jendela.'],
            ['Balkon & Sky Lounge Mini Apartemen Lantai 24', 'Sdri. Nadira Putri', false, 'Senopati, Jakarta Selatan', 'Foyer', 'Tropical Contemporary', 2025, 11,
                'Balkon apartemen yang sebelumnya hanya menjadi tempat jemur diubah menjadi sudut relaksasi sore menghadap langit kota. Lantai dilapisi decking kayu bengkirai tahan cuaca dengan planter box tanaman tropis dan bangku penyimpanan kedap air. Lampu dinding outdoor 3000K tahan air menciptakan suasana hangat saat bersantai di malam hari. Luas 11 m² ini dilengkapi meja lipat kecil menempel di railing untuk menikmati teh sore.'],
            ['Walk-In Wardrobe Koridor Apartemen 2BR', 'Ibu Jessica Lim', true, 'Pantai Indah Kapuk, Jakarta Utara', 'Walk-In Closet', 'Modern Luxury', 2026, 15,
                'Koridor penghubung antara kamar tidur utama dan kamar mandi disulap menjadi walk-in wardrobe dua sisi yang sangat efisien. Pintu lemari memakai kaca tempered tinted bronze dengan rangka aluminium hitam matte dan pegangan kulit. LED strip 3000K di dalam setiap kompartemen gantungan memudahkan pemilihan busana tanpa menyalakan lampu utama. Luas lorong 15 m² termanfaatkan 100% tanpa mengganggu akses ke kamar mandi utama.'],
            ['Apartemen Industrial Dark Slate & Concrete Look', 'Sdr.Reza Pahlevi', false, 'Pasteur, Bandung', 'Living Room', 'Industrial', 2023, 38,
                'Hunian bujangan yang menyukai nuansa maskulin dan tenang ini memadukan warna gelap dengan tekstur material mentah. Dinding ruang tengah dilapisi cat tekstur beton abu-abu gelap berpadu rak terbuka besi hollow hitam dan meja kopi kayu solid. Pencahayaan fokus memakai lampu gantung metal hitam dan LED warm 3000K di balik rak pajangan koleksi. Luas 38 m² tetap terasa lapang berkat tata letak tanpa sekat masif hingga ke pantry.'],
            ['Apartemen Keluarga 3BR Scandinavian Kids-Friendly', 'Keluarga Prabowo', false, 'Kelapa Gading, Jakarta Utara', 'Dining Room', 'Scandinavian', 2024, 74,
                'Apartemen tiga kamar untuk keluarga dengan dua balita ini mengutamakan material aman, sudut tumpul, dan penyimpanan mainan tersembunyi. Area makan dan ruang bermain menggunakan kabinet rendah multiplek Duco putih-kuning lembut berpadu lantai SPC anti-gores. Pencahayaan merata 3500K–3000K menjaga kenyamanan aktivitas anak maupun waktu istirahat orang tua di malam hari. Luas 74 m² memiliki alur sirkulasi lebar yang ramah anak.'],
        ];

        $fb = [
            ['Coffee Shop Industrial Semen Ekspos Tembalang', 'Kopi Senja Roastery', false, 'Tembalang, Semarang', 'Cafe', 'Industrial', 2025, 115,
                'Kedai kopi di kawasan kampus ini dirancang untuk menampung mahasiswa yang mengerjakan tugas sekaligus komunitas pencinta kopi specialty. Area bar menggunakan meja cor beton ekspos berlapis coating matte berpadu dinding bata ekspos dan struktur besi hollow hitam powder coating. Lampu gantung filamen serta track light 3000K menciptakan suasana akrab dan fotogenik dari sore hingga larut malam. Luas bangunan 115 m² dibagi menjadi zona slow bar, ruang indoor ber-AC, dan teras merokok semi-outdoor.'],
            ['Japandi Specialty Coffee & Matcha House Senopati', 'Kissa Matcha Studio', false, 'Senopati, Jakarta Selatan', 'Cafe', 'Japandi', 2026, 85,
                'Kafe teh hijau dan kopi artisan ini mengusung ketenangan estetika Jepang agar pengunjung merasakan jeda dari hiruk pikuk ibu kota. Counter bar dibuat dari kayu hinoki dan HPL oak pucat dengan dinding tekstur plaster kapur serta bangku tatami rendah. Pencahayaan tidak langsung 3000K di sepanjang rak keramik menampilkan koleksi cangkir matcha dengan elegan. Luas 85 m² menata antrean kasir secara linear agar tidak mengganggu kenyamanan tamu yang duduk tenang.'],
            ['Artisan Bakery & Patisserie Scandinavian Dago', 'Lievito Bakehouse', false, 'Dago, Bandung', 'Bakery', 'Scandinavian', 2024, 95,
                'Toko roti sourdough dan pastry ini membutuhkan etalase yang menggugah selera serta area dine-in pagi yang cerah. Rak pajangan roti memakai kayu birch solid dan top table batu kuarsa putih dengan kaca display lengkung bebas embun. Spotlight CRI tinggi 3000K diarahkan tepat ke deretan croissant agar warna keemasannya tampil alami. Pada luas 95 m², alur antrean melingkar memisahkan pembeli takeaway dari tamu yang sarapan di tempat.'],
            ['Ramen Bar Minimalis Kayu & Open Kitchen Counter', 'Tori Ramen House', true, 'Tunjungan, Surabaya', 'Restaurant', 'Minimalist', 2025, 78,
                'Restoran ramen berkapasitas padat ini menuntut efisiensi tinggi antara dapur cepat saji dan pengalaman bersantap tamu di meja bar. Counter makan melingkari dapur terbuka menggunakan kayu oak gelap tahan panas serta partisi kain noren linen di area masuk. Lentera gantung 3000K dan lampu sorot meja menonjolkan uap panas mangkuk ramen secara dramatis. Luas 78 m² mampu menampung 36 kursi dengan sirkulasi pelayan yang tetap lancar saat jam makan siang.'],
            ['Modern Bistro & Wine Lounge Velvet PIK 2', 'Noir Bistro Group', true, 'PIK 2, Jakarta Utara', 'Bistro', 'Modern Luxury', 2026, 145,
                'Bistro makan malam kelas atas ini dirancang untuk menciptakan pengalaman bersantap yang intim, eksklusif, dan berkelas. Sofa booth berlapis kain velvet hijau zamrud dipadukan meja marmer Nero Marquina serta rak botol tinggi berbingkai kuningan brass. Pencahayaan dimmable 2700K–3000K dengan lampu meja nirkabel menjaga privasi percakapan di setiap meja. Luas 145 m² mencakup area bar koktail, ruang makan utama, dan satu ruang VIP privat.'],
            ['Tropical Courtyard Cafe & Roastery Yogyakarta', 'Teduh Coffee Roasters', false, 'Kotabaru, Yogyakarta', 'Cafe', 'Tropical Contemporary', 2024, 130,
                'Rumah kolonial tua direvitalisasi menjadi kedai kopi dan ruang komunitas kreatif tanpa menghilangkan jiwa bangunan aslinya. Dinding roster terakota, lantai semen acian polos, dan meja komunal kayu trembesi solid membiarkan angin mengalir bebas di area semi-outdoor. Lampu taman gantung 3000K berpadu sorot ke arah pepohonan menciptakan suasana nongkrong malam yang teduh. Luas 130 m² menampung ruang sangrai biji kopi kaca transparan sebagai daya tarik utama.'],
            ['Gelato & Dessert Parlor Microcement Terracotta', 'Crema Gelateria', false, 'Seminyak, Bali', 'Dessert Bar', 'Minimalist', 2025, 58,
                'Gerai es krim artisan di kawasan wisata ini mengandalkan tampilan visual ceria yang mudah menarik pejalan kaki dari trotoar. Meja counter melengkung dilapisi microcement warna terracotta lembut berpadu ubin mozaik krem dan bangku lengkung built-in. Pencahayaan merata 3000K di area display gelato membuat warna alami buah dan cokelat terlihat segar. Luas 58 m² dirancang agar antrean masuk dan pintu keluar mengalir satu arah tanpa berdesakan.'],
            ['Co-Cafe & Work-Friendly Space Gajahmungkur', 'Halaman Kerja Kopi', false, 'Gajahmungkur, Semarang', 'Cafe', 'Industrial', 2023, 120,
                'Kafe ini menjawab kebutuhan pekerja jarak jauh dan mahasiswa akan tempat ngopi yang nyaman dipakai rapat atau bekerja berjam-jam. Meja komunal kayu solid dilengkapi stopkontak tanam di setiap kursi, partisi akustik felt, dan kursi ergonomis berlapis kulit sintetis. Pencahayaan gabungan 3500K di area kerja dan 3000K di sudut santai menjaga mata tidak cepat lelah. Luas 120 m² menyediakan dua bilik kecil kedap suara untuk panggilan video.'],
            ['Mid-Century Brunch Diner & Pastry Counter Kemang', 'Sunny Side Brunch', false, 'Kemang, Jakarta Selatan', 'Restaurant', 'Mid-Century Modern', 2024, 105,
                'Restoran sarapan sepanjang hari ini menghadirkan suasana retro hangat yang ramah keluarga di akhir pekan. Booth duduk kulit warna mustard berpadu panel dinding kayu walnut lengkung dan lantai papan catur ubin terazzo. Lampu dinding globe kaca susu 3000K memberikan cahaya lembut yang merata ke seluruh ruangan. Luas 105 m² memisahkan area dapur panas tertutup dari counter penyajian kopi dan kue di bagian depan.'],
            ['Steakhouse & Grill Industrial Bata Gelap Surabaya', 'Ember & Oak Grill', true, 'Gubeng, Surabaya', 'Restaurant', 'Industrial', 2025, 135,
                'Restoran steak ini menonjolkan konsep panggangan terbuka dengan karakter maskulin yang kuat dan hangat. Dinding bata ekspos cat gelap berpadu jendela kaca partisi besi hollow hitam menuju area pemanggangan daging berbahan bakar kayu. Spotlight sempit 3000K menyorot tepat ke atas meja kayu solid sehingga sajian steak menjadi pusat perhatian. Luas 135 m² menata jarak antar meja secara lega untuk kenyamanan tamu keluarga dan korporat.'],
            ['Flagship Tea House & Dimsum Pavilion Neo-Classic', 'Lotus Pavilion Dining', true, 'Pantai Indah Kapuk, Jakarta Utara', 'Restaurant', 'Neo-Classic', 2026, 160,
                'Restoran keluarga modern ini menggabungkan tradisi minum teh Tiongkok dengan tata ruang klasik kontemporer yang megah. Panel dinding kisi geometris berbingkai kayu walnut gelap dipadukan lantai marmer krem dan kursi makan berlapis kain jacquard. Lentera gantung modern 3000K menerangi meja bundar putar serta ruang makan privat berpintu geser kaca fluted. Luas 160 m² melayani jamuan keluarga besar hingga acara bisnis dengan alur servis terpisah.'],
            ['Slow Bar Espresso & Vinyl Listening Room Bandung', 'Nada & Seduh', false, 'Braga, Bandung', 'Cafe', 'Mid-Century Modern', 2025, 72,
                'Kedai kopi khusus pencinta musik piringan hitam ini memadukan bar kopi presisi dengan tata akustik ruangan yang matang. Rak piringan hitam full-plafon terbuat dari kayu jati solid berpadu panel penyerap suara kain wol dan meja bar melengkung. Cahaya hangat 2700K–3000K dari lampu baca meja menciptakan suasana intim untuk menikmati musik sambil menyeruput kopi. Luas 72 m² mengatur posisi speaker dan tempat duduk agar suara tersebar merata.'],
            ['Healthy Salad Bar & Juice Kiosk Scandinavian', 'Verdant Bowl', false, 'SCBD, Jakarta Selatan', 'Restaurant', 'Scandinavian', 2024, 64,
                'Gerai makanan sehat di kawasan perkantoran ini memprioritaskan kecepatan layanan makan siang dengan kesan ruang yang segar dan higienis. Counter salad menggunakan batu kuarsa putih bersih dengan kabinet HPL kayu ash muda serta aksen tanaman hijau hidroponik. Lampu linear 4000K di area persiapan makanan memastikan warna sayuran terlihat segar, sementara area duduk memakai lampu hangat 3000K. Luas 64 m² mengoptimalkan sistem ambil cepat di jalur kasir.'],
            ['Rooftop Sky Bar & Tapas Lounge Tropical', 'Cakrawala Rooftop', true, 'Canggu, Bali', 'Bistro', 'Tropical Contemporary', 2026, 150,
                'Bar atap di lantai empat hotel butik ini dirancang tahan angin laut sekaligus memanjakan tamu saat matahari terbenam. Bar counter berbahan batu andesit pahat dan kanopi kayu ulin dipadukan kursi bar anyaman rotan sintetis tahan cuaca. Pencahayaan tersembunyi 2700K di bawah undakan lantai dan counter bar menjaga pandangan tamu tetap fokus ke panorama laut. Luas 150 m² dibagi menjadi zona bar, sofa sunken lounge, dan area DJ.'],
            ['Minimalist Burger & Craft Soda Joint Blok M', 'Stack & Fizz', false, 'Blok M, Jakarta Selatan', 'Restaurant', 'Minimalist', 2025, 68,
                'Gerai burger modern di kawasan kuliner anak muda ini menonjolkan efisiensi dapur cepat saji dengan estetika stainless steel bersih. Meja makan stainless brushed dan bangku fiber berwarna merah bata berpadu dinding keramik kotak putih ber-nat kontras. Lampu neon flex hangat 3000K dan lightbox menu di atas kasir menjadi titik fokus utama dari luar kaca toko. Luas 68 m² memaksimalkan tempat duduk tinggi di sepanjang jendela kaca.'],
            ['Heritage Bakery & Kopi Tubruk Jogja', 'Roti Lawas 1950', false, 'Prawirotaman, Yogyakarta', 'Bakery', 'Tropical Contemporary', 2023, 88,
                'Toko roti legendaris yang ingin tampil lebih segar bagi generasi muda tanpa kehilangan nuansa klasiknya. Lantai tegel kunci motif lawas dipertahankan dan dipadukan lemari pajangan kayu jati kaca bening serta meja marmer bundar kecil. Lampu gantung kuningan antik 3000K memancarkan cahaya hangat ke arah rak roti dan sudut foto sejarah toko. Luas 88 m² membuka halaman belakang sebagai area duduk rindang di bawah pohon mangga.'],
            ['Japanese Izakaya & Yakitori Grill Semarang', 'Kuroko Izakaya', false, 'Pleburan, Semarang', 'Restaurant', 'Japandi', 2025, 92,
                'Restoran panggang Jepang malam hari ini menghadirkan kehangatan kedai tradisional Tokyo dalam balutan material modern yang mudah dirawat. Dinding berlapis kayu bakar yakisugi berpadu meja kayu solid dan kap mesin penyedot asap tembaga di atas panggangan arang. Pencahayaan fokus 2700K di setiap meja makan kontras dengan lorong masuk berlentera kertas hangat. Luas 92 m² menyediakan area bar counter maupun ruang tatami untuk rombongan.'],
            ['Artisanal Chocolate Cafe & Tasting Room', 'Kakao Nusantara', false, 'Ubud, Bali', 'Cafe', 'Modern Luxury', 2024, 98,
                'Kafe cokelat bean-to-bar ini berfungsi sebagai toko ritel sekaligus ruang edukasi pencicipan cokelat single-origin Indonesia. Meja tasting di tengah ruangan dibuat dari marmer cokelat Emperador berpadu rak display kayu walnut berbingkai lampu LED 3000K. Dinding kaca memisahkan ruang pengolahan biji kakao sehingga pengunjung dapat melihat proses produksi secara langsung. Luas 98 m² menghadirkan alur tur singkat sebelum menuju kasir dan area duduk.'],
        ];

        $booth = [
            ['Island Booth Pameran Properti 6x6m Minimalis', 'PT Graha Harmoni Land', false, 'ICE BSD, Tangerang', 'Exhibition Booth', 'Minimalist', 2026, 36,
                'Booth pameran properti ukuran 6x6 meter tipe island ini dirancang agar menarik pengunjung dari keempat sisi koridor pameran. Struktur utama menggunakan rangka besi modular berlapis multiplek finishing Duco putih matte dan aksen HPL kayu oak. Maket kawasan ditempatkan di tengah di bawah kanopi gantung bercahaya LED 3000K serta layar LED besar sebagai latar presentasi. Luas 36 m² dibagi efisien antara area display maket, tiga meja konsultasi transaksi, dan gudang brosur tertutup.'],
            ['Pop-Up Store Skincare Botanical Atrium Mal', 'Lumina Botanicals', false, 'Senayan City, Jakarta', 'Pop-Up Store', 'Scandinavian', 2025, 24,
                'Pop-up store produk perawatan kulit di atrium mal ini mengutamakan pengalaman mencoba tekstur produk secara langsung oleh pengunjung. Pedestal display melengkung dilapisi microcement warna krem dipadukan wastafel mini berlapis kuningan untuk mencuci tangan tester. Lampu cincin LED 3500K dan strip 3000K di bawah ambalan produk membuat kemasan botol kaca tampak berkilau. Area 24 m² dilengkapi cermin lengkung besar untuk konten swafoto pengunjung.'],
            ['Kiosk Matcha & Minuman Mal Japandi 3x3m', 'Uji Tea Bar', false, 'Paragon Mall, Semarang', 'Mall Kiosk', 'Japandi', 2025, 9,
                'Kiosk minuman di lorong mal ini dituntut mampu menampung dua barista, chiller, mesin es, dan area antrean tanpa melanggar batas sewa. Badan counter dibangun dari multiplek 18mm finishing HPL kisi kayu oak dengan top table solid surface putih tahan gores. Lampu gantung kertas modern 3000K dan papan menu digital terpasang di fasad atas agar terbaca dari jarak jauh. Luas 9 m² memaksimalkan rak penyimpanan vertikal di bagian bawah counter kasir.'],
            ['Island Booth Audio & Teknologi Futuristik', 'Nexa Audio Indonesia', true, 'JCC Senayan, Jakarta', 'Exhibition Booth', 'Minimalist', 2026, 48,
                'Booth pameran perangkat audio kelas atas ini membutuhkan zona dengar yang cukup tenang di tengah riuhnya aula pameran. Kami merancang bilik semi-tertutup berlapis panel akustik PET felt gelap berpadu rangka aluminium brushed silver dan kaca tempered bening. Garis LED arsitektural 4000K dan spotlight produk 3000K menonjolkan detail logam setiap unit headphone. Luas 48 m² mencakup meja uji coba interaktif, panggung mini peluncuran, dan ruang simpan VIP.'],
            ['Booth Pameran Kopi & Roastery Industrial 4x5m', 'Nusantara Bean Collective', false, 'Grand City, Surabaya', 'Exhibition Booth', 'Industrial', 2024, 20,
                'Booth pameran dagang B2B ini dirancang dengan sistem rangka besi hollow knock-down agar hemat biaya pengiriman dan mudah dirakit di berbagai kota. Panel dinding memadukan kayu jati reklamasi, karung goni kopi berbingkai, dan meja bar kopi tinggi berlapis plat besi hitam. Track light 3000K menyorot mesin espresso serta area cupping biji kopi untuk calon mitra kafe. Luas 20 m² menyediakan dua set meja diskusi kontrak dan penyimpanan stok biji kopi.'],
            ['Pop-Up Retail Fashion & Aksesoris Luxury PIK', 'Maison Atelier', true, 'PIK Avenue, Jakarta Utara', 'Pop-Up Store', 'Modern Luxury', 2025, 30,
                'Pop-up butik busana dan tas kulit di pusat perbelanjaan premium ini menghadirkan kesan eksklusif dalam instalasi sementara selama tiga bulan. Rak gantung dibuat dari stainless brushed gold berpadu dinding panel kain linen krem dan lantai karpet boucle netral. Cermin fitting full-body berbingkai LED strip 3000K membantu pembeli melihat jatuhnya warna busana dengan akurat. Luas 30 m² menata dua kamar pas portabel di sisi belakang dengan tirai beludru tebal.'],
            ['Kiosk Pastry & Kopi Takeaway Terakota Bandung', 'KueLokal Artisanal', false, '23 Paskal, Bandung', 'Mall Kiosk', 'Tropical Contemporary', 2024, 12,
                'Gerai kue tradisional modern ini dirancang mencolok di area food hall melalui permainan tekstur material lokal yang hangat. Fasad counter dilapisi keramik terakota handmade berpadu kanopi kayu merbau dan etalase kaca rendah yang ramah pandangan anak-anak. Pencahayaan 3000K di dalam lemari kaca membuat kue tampil menggiurkan tanpa membuat cokelat meleleh. Luas 12 m² memisahkan titik pemesanan di kiri dan titik pengambilan pesanan di kanan.'],
            ['Corner Booth Pameran Material Arsitektur 4x5m', 'Arsiteka Surface', false, 'ICE BSD, Tangerang', 'Exhibition Booth', 'Mid-Century Modern', 2025, 20,
                'Booth pameran bahan bangunan ini ditujukan bagi arsitek dan desainer interior yang ingin memeriksa langsung warna dan tekstur material. Dinding utama memuat 60 rak sampel tarik dari kayu walnut berpadu meja konsultasi batu terazzo di sudut terbuka. Pencahayaan CRI >95 dengan temperatur 3000K dan 4000K dapat dipilih untuk menguji perubahan warna material di bawah cahaya ruang. Luas 20 m² dioptimalkan tanpa sekat depan agar pengunjung leluasa masuk.'],
            ['Interactive Brand Activation Booth Bank Digital', 'Bank Digital Harmoni', true, 'Kota Kasablanka, Jakarta', 'Pop-Up Store', 'Minimalist', 2026, 32,
                'Booth aktivasi aplikasi perbankan di atrium mal ini fokus pada interaksi cepat, pendaftaran akun digital, dan pembagian suvenir. Area depan menampung empat totem layar sentuh miring berlapis finishing Duco putih glossy dan aksen warna korporat. Dinding lengkung backlit dengan neon flex hangat 3000K menjadi zona foto sekaligus latar panggung kuis akhir pekan. Luas 32 m² dirancang terbuka dan ramah kursi roda dengan jalur kabel lantai tertutup rapi.'],
            ['Kiosk Jamu Modern & Minuman Herbal Jogja', 'Sari Bumi Wellness', false, 'Pakuwon Mall, Yogyakarta', 'Mall Kiosk', 'Tropical Contemporary', 2023, 10,
                'Kiosk minuman herbal ini memadukan citra tradisi Jawa dengan penyajian modern yang bersih dan praktis bagi pengunjung mal. Counter saji memadukan batu andesit lokal, kayu jati finishing matte, dan aksen anyaman rotan pada fascia atas. Rak botol kaca di belakang kasir diterangi LED strip 3000K sehingga warna kunyit dan rempah tampak alami. Luas 10 m² menampung mesin segel gelas, pendingin botol, serta tempat penyimpanan bahan baku harian.'],
            ['Booth Pameran Otomotif Listrik & Charging Showcase', 'Voltaic Mobility', true, 'ICE BSD, Tangerang', 'Exhibition Booth', 'Modern Luxury', 2026, 60,
                'Booth pameran kendaraan listrik ini membutuhkan lantai panggung kuat yang mampu menopang dua unit mobil sekaligus area edukasi teknologi baterai. Lantai panggung dilapisi HPL high-gloss abu-abu gelap dengan lis LED biru-hangat dan dinding latar lengkung setinggi empat meter. Spotlight 4000K menerangi bodi kendaraan sementara area lounge negosiasi kredit menggunakan pencahayaan hangat 3000K. Luas 60 m² dilengkapi ruang tunggu VIP tertutup untuk penandatanganan SPK.'],
            ['Pop-Up Bookstore & Alat Tulis Japandi Jakarta', 'Kertas & Aksara', false, 'Grand Indonesia, Jakarta', 'Pop-Up Store', 'Japandi', 2025, 25,
                'Toko buku independen dan alat tulis asal Jepang ini membuka pop-up corner selama liburan sekolah untuk menarik pembaca muda. Rak display bertingkat menggunakan kayu lapis birch finishing natural tanpa paku terlihat sehingga mudah dibongkar pasang. Lampu baca gantung 3000K di atas meja uji coba pulpen menciptakan suasana tenang di tengah ramainya mal. Luas 25 m² mengatur lorong rak cukup lebar untuk dua orang berpapasan sambil membawa keranjang belanja.'],
            ['Kiosk Parfum Artisan & Lilin Aromaterapi Bali', 'Scent of Archipelago', false, 'Beachwalk, Bali', 'Mall Kiosk', 'Tropical Contemporary', 2024, 12,
                'Gerai parfum lokal ini dirancang menghadirkan pengalaman mencium aroma rempah Nusantara secara intim di tengah pusat perbelanjaan terbuka. Meja display berbentuk setengah lingkaran terbuat dari batu kapur pahat dan kayu ulin dengan laci simpan tersembunyi. Lampu sorot kecil 2700K menyorot botol parfum kristal di atas nampan kuningan. Luas 12 m² dilengkapi wastafel mini dan wadah biji kopi untuk menetralkan penciuman pengunjung.'],
            ['Exhibition Booth Kuliner & Kemasan B2B 3x6m', 'Prima Pack Indonesia', false, 'JIExpo Kemayoran, Jakarta', 'Exhibition Booth', 'Minimalist', 2024, 18,
                'Booth pameran industri kemasan makanan ini perlu memajang ratusan contoh dus, gelas, dan kantong ramah lingkungan secara terstruktur. Dinding belakang menggunakan sistem pegboard modular putih dengan ambalan akrilik bening yang dapat digeser ketinggiannya. Pencahayaan merata 4000K dipadukan meja negosiasi kayu oak di bawah lampu gantung 3000K menjaga kenyamanan pertemuan bisnis. Luas 18 m² menyisakan ruang simpan tertutup di sudut kanan untuk katalog cetak.'],
            ['Pop-Up Cafe & Merchandise Konser Musik', 'Loka Sound Merch', false, 'Senayan Park, Jakarta', 'Pop-Up Store', 'Industrial', 2025, 28,
                'Booth sementara selama festival musik tiga hari ini menggabungkan penjualan kaus resmi artis dengan sudut minuman dingin cepat saji. Struktur memakai rangka scaffolding pipa besi hitam dengan papan multiplek cat semprot dan jaring kawat display. Lampu sorot panggung 3000K dan papan huruf LED menyala terang saat konser berlangsung hingga malam. Luas 28 m² membagi tiga loket kasir terpisah agar antrean penonton tidak menumpuk.'],
            ['Booth Pameran Kesehatan & Klinik Kecantikan', 'DermaGlow Clinic', true, 'Tunjungan Plaza, Surabaya', 'Exhibition Booth', 'Neo-Classic', 2025, 24,
                'Klinik estetika membuka booth konsultasi kulit dan promo perawatan di atrium mal dengan citra elegan dan tepercaya. Fasad booth menampilkan lengkungan dinding Duco putih gading dengan lis emas tipis dan meja resepsionis batu kuarsa. Pencahayaan wajah 3500K yang lembut tanpa bayangan dipasang di bilik analisis kulit agar hasil pemeriksaan kamera akurat. Luas 24 m² mencakup bilik konsultasi dokter semi-privat dan area tunggu nyaman.'],
            ['Kiosk Es Krim & Waffle Scandinavian Semarang', 'Nordic Scoop', false, 'DP Mall, Semarang', 'Mall Kiosk', 'Scandinavian', 2024, 10,
                'Kiosk camilan manis di lantai bioskop ini menyasar keluarga dan remaja dengan tampilan bersih, ceria, dan aroma waffle yang mengundang. Badan kiosk berlapis HPL biru muda pastel dan kayu ash dengan counter kaca bening menghadap antrean bioskop. Lampu globe 3000K di sepanjang lis atap kiosk memberi cahaya hangat yang kontras dengan area koridor mal. Luas 10 m² menata pemanggang waffle berventilasi baik agar asap tidak mengganggu area kasir.'],
            ['Island Booth Furniture Ekspor Rotan & Jati', 'Jawa Craft Living', false, 'ICE BSD, Tangerang', 'Exhibition Booth', 'Mid-Century Modern', 2026, 54,
                'Produsen furnitur ekspor ini memamerkan koleksi kursi santai rotan dan meja makan jati untuk pembeli mancanegara. Lantai booth memakai karpet sisal tenun alami berpadu partisi kisi kayu jati terbuka yang membiarkan cahaya ruang pameran menembus ke dalam. Lampu lantai dan gantung 3000K menciptakan suasana ruang tamu rumah sungguhan di setiap sudut vignette furnitur. Luas 54 m² dilengkapi ruang rapat tertutup untuk negosiasi kontainer ekspor.'],
        ];

        $office = [
            ['Ruang Direktur Utama Modern Luxury Walnut & Marmer', 'PT Sentosa Energi Mandiri', true, 'Sudirman, Jakarta Selatan', 'Director Office', 'Modern Luxury', 2026, 48,
                'Ruang kerja direktur utama perusahaan energi ini dirancang memancarkan otoritas sekaligus kenyamanan untuk rapat terbatas bersama dewan komisaris. Meja direksi custom dibuat dari veneer walnut gelap dan inlay kulit hitam di belakang dinding slab marmer Emperador. Pencahayaan cove ceiling 3000K serta lampu meja kuningan dapat diatur lewat panel sentuh sesuai kebutuhan kerja atau diskusi. Luas 48 m² terbagi atas zona meja eksekutif, sofa tamu kulit 4 dudukan, dan ruang ganti pribadi.'],
            ['Meeting Room Akustik Kaca Tempered & Telekonferensi', 'PT Cakra Digital Solusi', false, 'Basuki Rahmat, Surabaya', 'Meeting Room', 'Minimalist', 2025, 36,
                'Ruang rapat utama perusahaan teknologi ini dirancang khusus untuk mendukung konferensi video beresolusi tinggi tanpa gema ruangan. Dinding menggunakan partisi kaca double-glazed berbingkai aluminium hitam matte dan panel akustik PET felt abu-abu muda. Meja rapat 12 kursi berbahan HPL oak dilengkapi kotak stopkontak dan port HDMI tanam yang rapi di tengah meja. Pencahayaan anti-silau 3500K dan aksen dinding 3000K menjaga wajah peserta terlihat jelas di kamera.'],
            ['Coworking Space & Creative Hub Industrial Bandung', 'Ruang Kolaborasi Nusantara', false, 'Riau, Bandung', 'Coworking Space', 'Industrial', 2024, 180,
                'Ruang kerja bersama bagi startup dan pekerja lepas ini menggabungkan fleksibilitas area duduk dengan fasilitas rapat yang lengkap. Langit-langit dibiarkan ekspos dengan saluran AC dicat hitam matte, lantai beton poles, dan meja komunal panjang kayu solid berangka besi hollow. Pencahayaan gabungan 4000K di area fokus dan lampu gantung hangat 3000K di tribun diskusi menjaga energi kerja tetap hidup. Luas 180 m² mencakup 40 hot-desk, 3 ruang rapat kecil, dan 2 phone booth kedap suara.'],
            ['Lobby Resepsionis Kantor Terazzo & Wood Slat', 'Kantor Hukum Kusuma & Rekan', true, 'Pemuda, Semarang', 'Lobby', 'Japandi', 2025, 40,
                'Area penerima tamu firma hukum ini bertujuan menggantikan kesan kantor pengacara yang kaku menjadi ruang yang berwibawa namun tetap ramah klien. Meja resepsionis dibuat dari batu terazzo cor abu-abu dengan dinding latar kisi kayu oak solid dan logo kuningan backlit. Cahaya tidak langsung 3000K di balik kisi kayu dan area tunggu sofa linen menciptakan rasa tenang bagi tamu yang menunggu. Luas 40 m² menyembunyikan akses pintu ruang arsip berkas secara rata dengan panel dinding.'],
            ['Pantry Kantor & Breakout Lounge Scandinavian Jogja', 'Studio Teknologi Karya', false, 'Sleman, Yogyakarta', 'Pantry', 'Scandinavian', 2024, 38,
                'Ruang istirahat dan makan siang tim pengembang perangkat lunak ini dirancang sebagai tempat melepas penat sekaligus bertukar ide santai. Kabinet pantry memakai multiplek finishing Duco putih dan HPL oak dengan island meja bar panjang untuk enam orang. Pendant lamp 3000K dan cahaya alami jendela besar berpadu area duduk santai bean bag yang nyaman. Luas 38 m² dilengkapi dispenser air tanam, mesin kopi otomatis, serta loker pribadi karyawan.'],
            ['Open Plan Workstation Biophilic & Planter Box', 'PT Hijau Lestari Agribisnis', false, 'PIK 2, Jakarta Utara', 'Workspace', 'Tropical Contemporary', 2025, 140,
                'Kantor pusat perusahaan agribisnis ini membawa kesegaran alam ke dalam ruang kerja untuk meningkatkan kesejahteraan dan fokus karyawan. Deretan meja workstation diselingi planter box tanaman indoor terintegrasi di atas lemari arsip rendah berlapis HPL kayu jati muda. Pencahayaan daylight-balanced 4000K dipadukan lampu ambient 3000K di koridor utama mengurangi ketegangan mata selama bekerja. Luas 140 m² menampung 32 staf dengan jalur sirkulasi lega dan sudut cetak terpusat.'],
            ['Studio Arsitektur & Ruang Presentasi Material', 'Bentuk Ruang Konsultan', false, 'Kemang, Jakarta Selatan', 'Studio Office', 'Minimalist', 2024, 90,
                'Kantor konsultan desain ini sekaligus menjadi ruang pamer kemampuan penataan detail dan kerapian penyimpanan sampel proyek. Meja kerja panjang tanpa sekat terbuat dari multiplek 24mm finishing Duco abu-abu muda dengan laci gambar kerja ukuran A1 di bawahnya. Rak perpustakaan material di ruang rapat klien diterangi track light CRI tinggi 3000K agar warna kain dan batu alam tampil akurat. Luas 90 m² membagi zona studio produksi di belakang dan zona presentasi klien di depan.'],
            ['Kantor Agensi Kreatif Mid-Century & Brainstorming', 'Visi Media Kreatif', false, 'Umalas, Bali', 'Workspace', 'Mid-Century Modern', 2025, 110,
                'Agensi periklanan digital ini menginginkan kantor yang terasa hangat seperti rumah sehingga tim kreatif betah berdiskusi dan berkarya. Ruang tengah memadukan meja kerja kayu jati ramping dengan area lounge sofa warna terracotta dan karpet bermotif geometris. Lampu lantai brass dan pencahayaan hangat 3000K menciptakan suasana santai namun tetap terorganisir. Luas 110 m² memiliki dinding papan tulis kaca penuh untuk sesi curah gagasan tim.'],
            ['Executive Boardroom & Ruang Rapat Direksi', 'PT Mitra Finansial Utama', true, 'HR Muhammad, Surabaya', 'Meeting Room', 'Modern Luxury', 2026, 55,
                'Ruang rapat dewan direksi perusahaan keuangan ini menuntut tingkat kedap suara tinggi serta tampilan representatif untuk tamu investor. Meja konferensi oval berkapasitas 16 kursi dibuat dari kayu walnut dengan lis kuningan dan plafon kayu akustik berpola linear. Sistem kontrol pencahayaan menyediakan preset presentasi layar LED serta ambient warm lighting 3000K yang nyaman. Luas 55 m² terhubung langsung ke pantry servis kecil agar penyajian minuman rapat tidak mengganggu diskusi.'],
            ['Klinik Konsultasi & Layanan Pelanggan Japandi', 'Klinik Estetika Sehat', false, 'Banyumanik, Semarang', 'Consultation Office', 'Japandi', 2023, 65,
                'Klinik konsultasi kesehatan kulit ini mengutamakan ketenangan psikologis pasien sejak memasuki ruang tunggu hingga bilik konsultasi. Bilik privat dibatasi partisi lengkung multiplek HPL oak dan kaca tempered frosted yang menjaga privasi percakapan. Pencahayaan merata 3000K tanpa silau membuat ruang tunggu berpalet putih gading terasa bersih dan menenangkan. Luas 65 m² menata tiga ruang konsultasi, meja pendaftaran rendah, dan area tunggu berkapasitas 12 pasien.'],
            ['Kantor Notaris & Ruang Akad Neo-Classic Jakarta', 'Kantor Notaris Ratna & Rekan', true, 'Menteng, Jakarta Pusat', 'Meeting Room', 'Neo-Classic', 2025, 58,
                'Kantor notaris ini sering menyelenggarakan penandatanganan akta penting sehingga membutuhkan ruang akad yang formal, tenang, dan berkelas. Dinding dihiasi wainscoting Duco broken white berpadu lantai SPC herringbone gelap dan meja akad kayu mahoni untuk 10 orang. Chandelier klasik modern 3000K menerangi ruang utama sementara rak penyimpanan warkah akta berkapasitas besar disembunyikan di ruang arsip tahan api. Luas 58 m² memberikan ruang tunggu terpisah bagi kedua belah pihak.'],
            ['Ruang Podcast & Media Studio Kantor Korporat', 'PT Suara Nusantara Media', false, 'Kuningan, Jakarta Selatan', 'Studio Office', 'Industrial', 2025, 28,
                'Perusahaan media digital ini membangun studio rekaman video dan podcast internal di dalam gedung perkantoran bertingkat. Dinding dan plafon dilapisi peredam suara rockwool, slat kayu akustik walnut, dan karpet tebal guna mencapai standar gema minimal. Meja podcast bundar berpadu lampu studio bi-color serta lampu aksen rak belakang 3000K agar siap tayang kapan saja. Luas 28 m² memisahkan ruang rekam kedap suara dari bilik operator di balik kaca ganda.'],
            ['Kantor Logistik & Ruang Operasional Minimalis', 'PT Lintas Samudra Cargo', false, 'Tanjung Mas, Semarang', 'Workspace', 'Minimalist', 2024, 95,
                'Kantor operasional di area pelabuhan ini dirancang ulang agar tim pelacakan pengiriman dapat bekerja cepat dengan sistem display terpusat. Dinding utama memuat empat layar monitor jadwal kapal berbingkai panel HPL abu-abu gelap dengan meja operator ergonomis. Pencahayaan 4000K di atas meja kerja menjaga ketelitian baca dokumen, sementara area tamu depan memakai cahaya hangat 3000K. Luas 95 m² menyediakan loker dokumen dan ruang rapat supervisor berdinding kaca.'],
            ['Private Office Boutique & Ruang Kerja Pengacara', 'Vanguard Legal Advisory', true, 'Senopati, Jakarta Selatan', 'Director Office', 'Modern Luxury', 2026, 35,
                'Ruang kerja partner firma konsultasi bisnis ini dirancang multifungsi sebagai kantor harian sekaligus ruang makan siang bisnis privat. Panel dinding veneer kayu eboni berpadu rak buku bercahaya LED 3000K dan meja rapat marmer bundar di sudut jendela. Lantai karpet wol abu-abu meredam langkah kaki serta menjaga kerahasiaan percakapan di dalam ruangan. Luas 35 m² menata lemari mantel dan mesin kopi tersembunyi di balik pintu kabinet flush.'],
            ['Kantor Startup Edukasi Tech-Friendly Bandung', 'Pintar Belajar Indonesia', false, 'Pasteur, Bandung', 'Coworking Space', 'Scandinavian', 2024, 125,
                'Startup teknologi pendidikan ini menginginkan kantor yang energik, ringan, dan hemat biaya perawatan bagi tim muda yang terus bertumbuh. Meja kerja modular HPL putih dan kayu ash dipadukan bilik diskusi berwarna kuning mustard serta papan tulis dinding penuh. Pencahayaan merata dan lampu gantung 3000K di area santai membuat suasana kerja terasa terbuka dan kolaboratif. Luas 125 m² memiliki area amphitheater kecil untuk acara berbagi pengetahuan mingguan.'],
            ['Ruang Tunggu VIP & Lounge Bank Swasta', 'Bank Sentral Sejahtera', true, 'Thamrin, Jakarta Pusat', 'Lobby', 'Neo-Classic', 2026, 75,
                'Lounge nasabah prioritas di lantai dasar gedung perkantoran ini mengedepankan privasi tinggi dan pelayanan personal yang hangat. Area duduk dibagi oleh partisi kaca fluted berbingkai kuningan serta sofa kulit krem yang menghadap ke karya seni dinding. Pencahayaan lembut 2700K–3000K dari lampu dinding dan downlight recessed menciptakan ketenangan jauh dari keramaian lobi umum. Luas 75 m² mencakup tiga bilik transaksi privat dan bar minuman ringan.'],
            ['Kantor Arsitek Lanskap Tropical Bamboo & Teak', 'Surya Lanskap Studio', false, 'Sanur, Bali', 'Studio Office', 'Tropical Contemporary', 2025, 82,
                'Studio desain lanskap ini memanfaatkan pencahayaan alami dan sirkulasi udara terbuka untuk menghemat energi di iklim pesisir Bali. Meja studio kayu jati solid berhadapan dengan jendela jalusi kayu dan taman dalam ruang yang asri. Pada sore hari, lampu gantung rotan 3000K menerangi area diskusi proyek bersama klien vila. Luas 82 m² dilengkapi ruang penyimpanan sampel batu alam dan area kerja terbuka menghadap kolam teratai.'],
            ['Ruang HRD & Ruang Wawancara Kerja Minimalis', 'PT Daya Talenta Indonesia', false, 'Alam Sutera, Tangerang', 'Consultation Office', 'Minimalist', 2024, 52,
                'Divisi sumber daya manusia membutuhkan ruang wawancara yang ramah agar kandidat tidak merasa terintimidasi saat sesi rekrutmen. Dua ruang wawancara berdinding kaca buram sebagian dilengkapi meja bundar kayu oak dan kursi berlapis kain abu-abu lembut. Lampu gantung hangat 3000K dan tanaman sudut ruang membantu mencairkan suasana selama sesi diskusi. Luas 52 m² juga menampung area kerja staf HRD dan lemari arsip terkunci di bagian belakang.'],
        ];

        $dataset = [];
        $map = [
            ['slug' => 'landed-house', 'type' => 'Residential', 'rows' => $landedHouse],
            ['slug' => 'apartment',    'type' => 'Residential', 'rows' => $apartment],
            ['slug' => 'fb',           'type' => 'Commercial',  'rows' => $fb],
            ['slug' => 'booth',        'type' => 'Commercial',  'rows' => $booth],
            ['slug' => 'office',       'type' => 'Commercial',  'rows' => $office],
        ];

        $titleEnMap = $this->getEnglishTitleMap();

        foreach ($map as $group) {
            foreach ($group['rows'] as $row) {
                [$title, $client, $hideClient, $location, $roomType, $style, $year, $areaSqm, $desc] = $row;
                $titleEn = $titleEnMap[$title] ?? $title;
                $descEn = $this->translateInteriorDescription($desc, $titleEn, $roomType, $style, $group['type'], $areaSqm, $location);

                $dataset[] = [
                    'category_slug'    => $group['slug'],
                    'title'            => $title,
                    'title_en'         => $titleEn,
                    'client_name'      => $client,
                    'hide_client_name' => $hideClient,
                    'location'         => $location,
                    'project_type'     => $group['type'],
                    'room_type'        => $roomType,
                    'design_style'     => $style,
                    'year'             => $year,
                    'description'      => $desc,
                    'description_en'   => $descEn,
                    'gallery_captions' => [
                        "Detail Material & Finishing ({$areaSqm} m²)",
                        "Tata Cahaya 3000K & Zonasi {$roomType}",
                    ],
                ];
            }
        }

        return $dataset;
    }

    /**
     * Padanan judul Bahasa Inggris profesional untuk seluruh 90 proyek.
     *
     * @return array<string, string>
     */
    private function getEnglishTitleMap(): array
    {
        return [
            'Kitchen Set Japandi Warm Oak & Island Marmer' => 'Japandi Warm Oak Kitchen & Marble Island',
            'Dapur Minimalis Kayu Solid & Granit Nero Rumah Tropis' => 'Minimalist Solid Teak & Nero Granite Tropical Kitchen',
            'Living Room Modern Luxury Marmer & Fluted Walnut' => 'Modern Luxury Carrara Marble & Fluted Walnut Living Room',
            'Master Bedroom Minimalis Duco Matte & Panel Kayu' => 'Minimalist Matte Duco & Wood Panel Master Bedroom',
            'Scandinavian Sunlit Dining & Ruang Keluarga Terbuka' => 'Scandinavian Sunlit Open Dining & Family Room',
            'Walk-In Closet Kaca Tempered Fluted & Brass' => 'Fluted Tempered Glass & Brass Walk-In Closet',
            'Foyer & Ruang Tamu Industrial Semen Ekspos' => 'Industrial Exposed Microcement Foyer & Living Lounge',
            'Kamar Mandi Utama Travertine & Vanity Kayu Jati' => 'Travertine Stone & Teak Vanity Spa Master Bathroom',
            'Ruang Keluarga Mid-Century Teak & Sofa Kulit' => 'Mid-Century Modern Teak & Cognac Leather Living Room',
            'Dapur Kering Handleless Duco Putih & Oak Island' => 'Handleless Matte White Duco & Oak Island Dry Kitchen',
            'Kamar Anak Japandi Modular & Sudut Belajar' => 'Japandi Modular Kids Bedroom & Study Corner',
            'Home Office & Perpustakaan Privat Kayu Walnut' => 'Walnut Wood Private Library & Home Office',
            'Ruang Tamu Neo-Classic Wainscoting & Chandelier' => 'Neo-Classic Wainscoting & Chandelier Formal Living Room',
            'Dapur & Ruang Makan Terbuka Scandinavian Pastel' => 'Scandinavian Pastel Open Kitchen & Dining Area',
            'Kamar Tidur Tamu Tropical Kayu Jati & Rotan' => 'Tropical Contemporary Teak & Rattan Guest Bedroom',
            'Powder Room Modern Luxury Onyx & Brass Mirror' => 'Modern Luxury Backlit Onyx & Brass Powder Room',
            'Family Lounge & Home Theater Kedap Suara' => 'Acoustic Family Lounge & Private Home Theater',
            'Teras Tertutup & Sunroom Minimalis Kaca Tempered' => 'Minimalist Tempered Glass Sunroom & Enclosed Terrace',

            'Studio Compact Japandi 28m² Partisi Kisi Kayu' => 'Compact 28m² Japandi Studio with Timber Slat Partition',
            'Apartemen 2BR Japandi Warm Beige & SPC Herringbone' => '2BR Japandi Warm Beige & SPC Herringbone Apartment',
            'Kitchen Set Mini Apartemen 1BR Handleless & Kuarsa' => '1BR Apartment Handleless Mini Kitchen & Quartz Counter',
            'TV Panel Wood Slat & Sofa Lounge Apartemen 2BR' => '2BR Apartment Wood Slat TV Feature Wall & Lounge',
            'Kamar Tidur Apartemen Scandinavian Linen & Cermin' => 'Scandinavian Linen & Bronze Mirror Apartment Bedroom',
            'Penthouse Modern Luxury Marmer Nero & Walnut' => 'Modern Luxury Nero Marble & Walnut Sky Penthouse',
            'Apartemen Loft Industrial Mezzanine Besi Hollow' => 'Industrial Hollow Steel Mezzanine Loft Apartment',
            'Pantry & Breakfast Nook Apartemen Scandinavian' => 'Scandinavian Apartment Compact Pantry & Breakfast Nook',
            'Home Office Corner Apartemen 1BR Panel Akustik' => '1BR Apartment Acoustic Felt Home Office Nook',
            'Kamar Mandi Apartemen Terazzo & Matte Black' => 'Terrazzo & Matte Black Modern Apartment Bathroom',
            'Apartemen 2BR Mid-Century Aksen Rotan & Jati' => 'Mid-Century 2BR Apartment with Rattan & Teak Accents',
            'Studio Minimalis Monokrom & Hidden Murphy Bed' => 'Monochrome Minimalist Studio with Hidden Murphy Bed',
            'Apartemen Neo-Classic 3BR Wall Moulding & Parquet' => 'Neo-Classic 3BR Apartment with Wall Moulding & Parquet',
            'Master Bedroom Apartemen Japandi Platform Bed' => 'Japandi Platform Bed Apartment Master Suite',
            'Balkon & Sky Lounge Mini Apartemen Lantai 24' => '24th-Floor Tropical Timber Balcony & Sky Lounge',
            'Walk-In Wardrobe Koridor Apartemen 2BR' => '2BR Apartment Corridor Fluted Glass Walk-In Wardrobe',
            'Apartemen Industrial Dark Slate & Concrete Look' => 'Industrial Dark Slate & Concrete-Look Bachelor Apartment',
            'Apartemen Keluarga 3BR Scandinavian Kids-Friendly' => 'Scandinavian Kids-Friendly 3BR Family Apartment',

            'Coffee Shop Industrial Semen Ekspos Tembalang' => 'Industrial Exposed Concrete Coffee Shop Tembalang',
            'Japandi Specialty Coffee & Matcha House Senopati' => 'Japandi Specialty Coffee & Matcha House Senopati',
            'Artisan Bakery & Patisserie Scandinavian Dago' => 'Scandinavian Artisan Bakery & Patisserie Dago',
            'Ramen Bar Minimalis Kayu & Open Kitchen Counter' => 'Minimalist Timber Ramen Bar & Open Kitchen Counter',
            'Modern Bistro & Wine Lounge Velvet PIK 2' => 'Modern Luxury Velvet Bistro & Wine Lounge PIK 2',
            'Tropical Courtyard Cafe & Roastery Yogyakarta' => 'Tropical Courtyard Cafe & Specialty Roastery Yogyakarta',
            'Gelato & Dessert Parlor Microcement Terracotta' => 'Terracotta Microcement Gelato & Dessert Parlor',
            'Co-Cafe & Work-Friendly Space Gajahmungkur' => 'Work-Friendly Industrial Co-Cafe Gajahmungkur',
            'Mid-Century Brunch Diner & Pastry Counter Kemang' => 'Mid-Century Modern All-Day Brunch Diner Kemang',
            'Steakhouse & Grill Industrial Bata Gelap Surabaya' => 'Industrial Dark Brick Steakhouse & Wood-Fire Grill',
            'Flagship Tea House & Dimsum Pavilion Neo-Classic' => 'Neo-Classic Flagship Tea House & Dimsum Pavilion',
            'Slow Bar Espresso & Vinyl Listening Room Bandung' => 'Mid-Century Espresso Slow Bar & Vinyl Listening Room',
            'Healthy Salad Bar & Juice Kiosk Scandinavian' => 'Scandinavian Healthy Salad Bar & Fresh Juice Counter',
            'Rooftop Sky Bar & Tapas Lounge Tropical' => 'Tropical Contemporary Rooftop Sky Bar & Tapas Lounge',
            'Minimalist Burger & Craft Soda Joint Blok M' => 'Minimalist Stainless Burger & Craft Soda Joint Blok M',
            'Heritage Bakery & Kopi Tubruk Jogja' => 'Heritage Tropical Bakery & Traditional Coffee House',
            'Japanese Izakaya & Yakitori Grill Semarang' => 'Japandi Yakisugi Izakaya & Charcoal Yakitori Grill',
            'Artisanal Chocolate Cafe & Tasting Room' => 'Modern Luxury Bean-to-Bar Chocolate Tasting Cafe',

            'Island Booth Pameran Properti 6x6m Minimalis' => 'Minimalist 6x6m Property Exhibition Island Booth',
            'Pop-Up Store Skincare Botanical Atrium Mal' => 'Scandinavian Botanical Skincare Mall Pop-Up Store',
            'Kiosk Matcha & Minuman Mal Japandi 3x3m' => 'Japandi 3x3m Matcha & Beverage Mall Kiosk',
            'Island Booth Audio & Teknologi Futuristik' => 'Minimalist Acoustic Tech & Audio Exhibition Island Booth',
            'Booth Pameran Kopi & Roastery Industrial 4x5m' => 'Industrial 4x5m Modular Coffee & Roastery Trade Booth',
            'Pop-Up Retail Fashion & Aksesoris Luxury PIK' => 'Modern Luxury Fashion & Leather Accessories Pop-Up Boutique',
            'Kiosk Pastry & Kopi Takeaway Terakota Bandung' => 'Tropical Terracotta Pastry & Takeaway Coffee Kiosk',
            'Corner Booth Pameran Material Arsitektur 4x5m' => 'Mid-Century 4x5m Architectural Material Showcase Booth',
            'Interactive Brand Activation Booth Bank Digital' => 'Minimalist Interactive Digital Banking Activation Booth',
            'Kiosk Jamu Modern & Minuman Herbal Jogja' => 'Tropical Contemporary Modern Herbal Drink Mall Kiosk',
            'Booth Pameran Otomotif Listrik & Charging Showcase' => 'Modern Luxury Electric Vehicle & Charging Showcase Booth',
            'Pop-Up Bookstore & Alat Tulis Japandi Jakarta' => 'Japandi Modular Independent Bookstore Pop-Up Corner',
            'Kiosk Parfum Artisan & Lilin Aromaterapi Bali' => 'Tropical Artisan Perfume & Aromatherapy Mall Kiosk',
            'Exhibition Booth Kuliner & Kemasan B2B 3x6m' => 'Minimalist 3x6m B2B Packaging Modular Trade Booth',
            'Pop-Up Cafe & Merchandise Konser Musik' => 'Industrial Scaffolding Music Festival Pop-Up Merch & Cafe',
            'Booth Pameran Kesehatan & Klinik Kecantikan' => 'Neo-Classic Aesthetic Clinic Mall Consultation Booth',
            'Kiosk Es Krim & Waffle Scandinavian Semarang' => 'Scandinavian Pastel Ice Cream & Waffle Cinema Kiosk',
            'Island Booth Furniture Ekspor Rotan & Jati' => 'Mid-Century Export Rattan & Teak Furniture Island Booth',

            'Ruang Direktur Utama Modern Luxury Walnut & Marmer' => 'Modern Luxury Walnut & Marble Executive Director Office',
            'Meeting Room Akustik Kaca Tempered & Telekonferensi' => 'Minimalist Double-Glazed Acoustic Teleconference Room',
            'Coworking Space & Creative Hub Industrial Bandung' => 'Industrial Coworking Space & Creative Hub Bandung',
            'Lobby Resepsionis Kantor Terazzo & Wood Slat' => 'Japandi Terrazzo & Oak Slat Law Firm Reception Lobby',
            'Pantry Kantor & Breakout Lounge Scandinavian Jogja' => 'Scandinavian Office Pantry & Team Breakout Lounge',
            'Open Plan Workstation Biophilic & Planter Box' => 'Tropical Biophilic Open-Plan Corporate Workstation',
            'Studio Arsitektur & Ruang Presentasi Material' => 'Minimalist Architecture Studio & Material Library Room',
            'Kantor Agensi Kreatif Mid-Century & Brainstorming' => 'Mid-Century Creative Agency Workspace & Lounge',
            'Executive Boardroom & Ruang Rapat Direksi' => 'Modern Luxury Acoustic Executive Boardroom',
            'Klinik Konsultasi & Layanan Pelanggan Japandi' => 'Japandi Aesthetic Clinic & Private Consultation Rooms',
            'Kantor Notaris & Ruang Akad Neo-Classic Jakarta' => 'Neo-Classic Notary Signing Room & Formal Office',
            'Ruang Podcast & Media Studio Kantor Korporat' => 'Industrial Acoustic Corporate Podcast & Media Studio',
            'Kantor Logistik & Ruang Operasional Minimalis' => 'Minimalist Maritime Logistics Operations Center',
            'Private Office Boutique & Ruang Kerja Pengacara' => 'Modern Luxury Ebony & Marble Boutique Partner Office',
            'Kantor Startup Edukasi Tech-Friendly Bandung' => 'Scandinavian Modular EdTech Startup Workspace',
            'Ruang Tunggu VIP & Lounge Bank Swasta' => 'Neo-Classic Private Banking VIP Lounge & Reception',
            'Kantor Arsitek Lanskap Tropical Bamboo & Teak' => 'Tropical Contemporary Landscape Architecture Studio',
            'Ruang HRD & Ruang Wawancara Kerja Minimalis' => 'Minimalist HR Workspace & Candidate Interview Suites',
        ];
    }

    /**
     * Hasilkan deskripsi Bahasa Inggris naratif 4 kalimat yang detail dan natural
     * berdasarkan deskripsi Indonesia serta spesifikasi teknis proyek.
     */
    private function translateInteriorDescription(
        string $descId,
        string $titleEn,
        string $roomType,
        string $style,
        string $projectType,
        int $areaSqm,
        string $location
    ): string {
        $materials = [];
        $materialMap = [
            'multiplek'      => '18mm plywood cabinetry',
            'hpl'            => 'high-pressure laminate (Taco HPL)',
            'duco'           => 'matte Duco lacquer finish',
            'marmer'         => 'natural Carrara/Nero marble slabs',
            'granit'         => 'Nero Absolute granite countertops',
            'kuarsa'         => 'stain-resistant quartz stone surfaces',
            'spc'            => 'SPC herringbone flooring',
            'fluted'         => 'fluted tempered glass accents',
            'besi hollow'    => 'powder-coated black hollow steel',
            'microcement'    => 'seamless microcement wall finishes',
            'semen ekspos'   => 'exposed architectural concrete',
            'terazzo'        => 'custom terrazzo surfaces',
            'travertine'     => 'honed natural travertine stone',
            'walnut'         => 'dark walnut wood veneer',
            'oak'            => 'warm white oak timber tones',
            'jati'           => 'solid Indonesian teak wood',
            'rotan'          => 'handwoven natural rattan',
            'akustik'        => 'acoustic PET felt and timber slat panels',
            'wainscoting'    => 'classic Duco wall wainscoting',
            'brass'          => 'brushed brass metallic trims',
            'kuningan'       => 'brushed brass detailing',
        ];

        $lowerDesc = mb_strtolower($descId, 'UTF-8');
        foreach ($materialMap as $idKey => $enLabel) {
            if (str_contains($lowerDesc, $idKey)) {
                $materials[] = $enLabel;
            }
        }
        $materials = array_slice(array_values(array_unique($materials)), 0, 4);
        $materialPhrase = !empty($materials)
            ? implode(', ', $materials)
            : 'custom 18mm plywood joinery, Taco HPL woodgrain finishes, and durable architectural stone surfaces';

        $lightingPhrase = str_contains($lowerDesc, '4000k')
            ? 'dual-zone 4000K task lighting paired with 3000K warm ambient LED strips'
            : '3000K warm ambient lighting, concealed under-cabinet LED strips, and focused accent spotlights';

        $spaceType = strtolower($projectType) === 'commercial' ? 'commercial' : 'residential';

        return "Designed for a {$spaceType} client in {$location}, {$titleEn} translates functional daily workflows into a cohesive {$style} {$roomType} environment. "
            . "The build combines {$materialPhrase} to achieve lasting structural durability alongside refined tactile warmth. "
            . "Layered illumination using {$lightingPhrase} elevates surface textures and maintains comfortable visual clarity from day to night. "
            . "Spanning {$areaSqm} m², the spatial layout maximizes efficiency through full-height storage, clean circulation zoning, and tailored built-in proportions.";
    }
}
