<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AlgorithmDummySeeder extends Seeder
{
    /**
     * Tag penanda dataset dummy khusus evaluasi algoritma IR (Information Retrieval).
     * Memudahkan identifikasi dan pembersihan tanpa mengganggu data portofolio asli studio.
     */
    public const DUMMY_CLIENT_TAG = 'Dataset Uji Algoritma TA';

    /**
     * Membersihkan seluruh data dummy pengujian algoritma dari database.
     */
    public static function clean(): int
    {
        // Bersihkan data dummy baru dan data temporary sebelumnya
        $deleted = Portfolio::where('client_name', self::DUMMY_CLIENT_TAG)
            ->orWhere('client_name', 'Private Client')
            ->forceDelete();

        return $deleted;
    }

    /**
     * Jalankan seeder: reset data dummy lama dan buat 48 data portofolio uji terstruktur.
     */
    public function run(): void
    {
        // 1. Bersihkan data dummy lama terlebih dahulu
        self::clean();

        // 2. Siapkan kategori utama
        $categories = [
            'landed-house' => PortfolioCategory::firstOrCreate(['slug' => 'landed-house'], ['name' => 'Landed House', 'status' => 'active']),
            'apartment'    => PortfolioCategory::firstOrCreate(['slug' => 'apartment'], ['name' => 'Apartment', 'status' => 'active']),
            'fb'           => PortfolioCategory::firstOrCreate(['slug' => 'fb'], ['name' => 'F&B', 'status' => 'active']),
            'booth'        => PortfolioCategory::firstOrCreate(['slug' => 'booth'], ['name' => 'Booth', 'status' => 'active']),
            'office'       => PortfolioCategory::firstOrCreate(['slug' => 'office'], ['name' => 'Office', 'status' => 'active']),
        ];

        // 3. Dataset 48 Item Dummy Terkalibrasi (6 Cluster Ruang + Distractor)
        $dataset = [
            // =========================================================================
            // CLUSTER 1: KITCHEN / DAPUR (8 Item: Target + Variasi Gaya + Distractor)
            // =========================================================================
            [
                'category'     => 'landed-house',
                'title'        => '[Uji-01] Japandi Warm Oak Kitchen & Breakfast Bar',
                'location'     => 'Pantai Indah Kapuk, Jakarta Utara',
                'project_type' => 'Residential',
                'room_type'    => 'Kitchen',
                'design_style' => 'Japandi',
                'year'         => 2024,
                'description'  => 'Dapur bersih minimalis bergaya Japandi dengan kabinet kitchen set kayu oak alami, top table solid surface putih hangat, aksen kisi-kisi wood slat, pencahayaan alami jendela besar, serta hidden LED warm white 3000K.',
                'main_image'   => 'assets/images/p-landed-03.jpg',
            ],
            [
                'category'     => 'apartment',
                'title'        => '[Uji-02] Urban Industrial Kitchenette with Exposed Concrete',
                'location'     => 'Menteng, Jakarta Pusat',
                'project_type' => 'Residential',
                'room_type'    => 'Kitchen',
                'design_style' => 'Industrial',
                'year'         => 2024,
                'description'  => 'Dapur apartemen industrial kompak dengan rak gantung besi hollow hitam matte, dinding semen ekspos unpolished, backsplash bata terakota kasar, serta countertop granit hitam doff tahan gores.',
                'main_image'   => 'assets/images/p-landed-04.jpg',
            ],
            [
                'category'     => 'landed-house',
                'title'        => '[Uji-03] Monochrome Modern Minimalist Clean Kitchen',
                'location'     => 'Green Garden, Jakarta Barat',
                'project_type' => 'Residential',
                'room_type'    => 'Kitchen',
                'design_style' => 'Modern Minimalist',
                'year'         => 2023,
                'description'  => 'Kitchen set monokrom abu-abu putih tanpa handle pintu (push-to-open), island table marmer quartz calacatta sintetis, sink undermount stainless steel, dan pencahayaan track light spotlight fokus.',
                'main_image'   => 'assets/images/p-landed-01.jpg',
            ],
            [
                'category'     => 'apartment',
                'title'        => '[Uji-04] Nordic Birch Scandinavian Open Kitchen',
                'location'     => 'BSD City, Tangerang',
                'project_type' => 'Residential',
                'room_type'    => 'Kitchen',
                'design_style' => 'Scandinavian',
                'year'         => 2024,
                'description'  => 'Dapur terbuka skandinavia bernuansa terang lapang, memadukan kabinet kayu birch pucat, keramik subway tile putih glossy dengan nat abu-abu muda, serta ambalan terbuka untuk peralatan bumbu.',
                'main_image'   => 'assets/images/p-apartment-01.jpg',
            ],
            [
                'category'     => 'landed-house',
                'title'        => '[Uji-05] Contemporary Luxury Travertine Marble Kitchen',
                'location'     => 'Pondok Indah, Jakarta Selatan',
                'project_type' => 'Residential',
                'room_type'    => 'Kitchen',
                'design_style' => 'Contemporary',
                'year'         => 2023,
                'description'  => 'Desain dapur basah dan kering berkelas tinggi dengan balutan marmer travertine krem lembut, profil lis kuningan gold brushed, kulkas tanam (built-in refrigerator), dan kompor induksi seamless.',
                'main_image'   => 'assets/images/service-01.jpg',
            ],
            [
                'category'     => 'landed-house',
                'title'        => '[Uji-06] Classic Elegance White Moulding Family Kitchen',
                'location'     => 'Kelapa Gading, Jakarta Utara',
                'project_type' => 'Residential',
                'room_type'    => 'Kitchen',
                'design_style' => 'Classic Luxury',
                'year'         => 2023,
                'description'  => 'Dapur keluarga klasik bernuansa putih bersih dengan profil panel moulding pada pintu lemari, tarikan tembaga antik, kompor standing oven vintage, serta lampu gantung kristal gantung anggun.',
                'main_image'   => 'assets/images/p-landed-05.jpg',
            ],
            [
                'category'     => 'fb',
                'title'        => '[Uji-07] Commercial Ghost Kitchen & Stainless Preparation Line (Distractor Dapur Komersial)',
                'location'     => 'Tanah Abang, Jakarta Pusat',
                'project_type' => 'Commercial',
                'room_type'    => 'Kitchen',
                'design_style' => 'Industrial',
                'year'         => 2024,
                'description'  => 'Dapur sentral produksi makanan komersial (cloud kitchen) murni stainless steel food-grade 304, lantai epoxy anti-slip heavy duty, exhaust hood industri berkapasitas besar, tanpa elemen estetika residensial.',
                'main_image'   => 'assets/images/p-fnb-01.jpg',
            ],
            [
                'category'     => 'landed-house',
                'title'        => '[Uji-08] Semi-Outdoor Tropical Garden Wet Kitchen (Distractor Dapur Terbuka)',
                'location'     => 'Cipete, Jakarta Selatan',
                'project_type' => 'Residential',
                'room_type'    => 'Kitchen',
                'design_style' => 'Contemporary',
                'year'         => 2023,
                'description'  => 'Dapur kotor semi terbuka di area belakang rumah berbatasan langsung dengan taman tropis dan kolam ikan koi. Meja cor semen batu alam teralis besi, sirkulasi udara alami tanpa pendingin udara.',
                'main_image'   => 'assets/images/service-02.jpg',
            ],

            // =========================================================================
            // CLUSTER 2: MASTER BEDROOM / KAMAR TIDUR (8 Item)
            // =========================================================================
            [
                'category'     => 'apartment',
                'title'        => '[Uji-09] Japandi Wabi-Sabi Low Platform Master Bedroom',
                'location'     => 'Senopati, Jakarta Selatan',
                'project_type' => 'Residential',
                'room_type'    => 'Master Bedroom',
                'design_style' => 'Japandi',
                'year'         => 2024,
                'description'  => 'Kamar tidur utama Japandi dengan dipan panggung rendah (tatami platform bed), headboard kain linen natural krem, lemari pintu geser anyaman rotan, lantai vinyl kayu oak, dan suasana hening menenangkan.',
                'main_image'   => 'assets/images/p-landed-02.jpg',
            ],
            [
                'category'     => 'landed-house',
                'title'        => '[Uji-10] Scandinavian Hygge Light Oak Master Suite',
                'location'     => 'Bintaro, Tangerang Selatan',
                'project_type' => 'Residential',
                'room_type'    => 'Master Bedroom',
                'design_style' => 'Scandinavian',
                'year'         => 2023,
                'description'  => 'Kamar tidur skandinavia yang sangat terang dengan pencahayaan alami melimpah, dinding putih hangat, credenza gantung kayu ash, karpet wol rajut lembut (hygge), dan tanaman fiddle leaf fig indoor.',
                'main_image'   => 'assets/images/p-apartment-01.jpg',
            ],
            [
                'category'     => 'apartment',
                'title'        => '[Uji-11] Industrial Moody Master Bedroom with Brick & Pipe Accent',
                'location'     => 'Kemang, Jakarta Selatan',
                'project_type' => 'Residential',
                'room_type'    => 'Master Bedroom',
                'design_style' => 'Industrial',
                'year'         => 2024,
                'description'  => 'Kamar tidur maskulin industrial dengan aksen dinding bata ekspos gelap, rangka kasur besi pipa hitam doff, meja nakas kayu trembesi solid, dan lampu tidur spotlight sorot temaram 2700K.',
                'main_image'   => 'assets/images/p-apartment-03.jpg',
            ],
            [
                'category'     => 'apartment',
                'title'        => '[Uji-12] Modern Minimalist Penthouse Bedroom with Walk-in Wardrobe',
                'location'     => 'Sudirman, Jakarta Pusat',
                'project_type' => 'Residential',
                'room_type'    => 'Master Bedroom',
                'design_style' => 'Modern Minimalist',
                'year'         => 2024,
                'description'  => 'Kamar tidur mewah minimalis di lantai atas penthouse dengan pemandangan kota. Dilengkapi backdrop panel akustik fluted abu-abu, drop ceiling ambient light, dan partisi kaca bronze menuju walk-in closet.',
                'main_image'   => 'assets/images/p-apartment-02.jpg',
            ],
            [
                'category'     => 'landed-house',
                'title'        => '[Uji-13] Contemporary Earth Tone Master Bedroom Cengkareng',
                'location'     => 'Cengkareng, Jakarta Barat',
                'project_type' => 'Residential',
                'room_type'    => 'Master Bedroom',
                'design_style' => 'Contemporary',
                'year'         => 2023,
                'description'  => 'Kamar tidur kontemporer dengan palet warna tanah (earth tone) cokelat hangat, panel dinding padded fabric lembut penahan dingin, meja rias melayang, dan nakas terintegrasi colokan nirkabel.',
                'main_image'   => 'assets/images/p-landed-02.jpg',
            ],
            [
                'category'     => 'landed-house',
                'title'        => '[Uji-14] Classic Luxury European Master Bedroom Pondok Indah',
                'location'     => 'Pondok Indah, Jakarta Selatan',
                'project_type' => 'Residential',
                'room_type'    => 'Master Bedroom',
                'design_style' => 'Classic Luxury',
                'year'         => 2023,
                'description'  => 'Kamar tidur bergaya klasik eropa dengan wall moulding elegan cat duco ivory, lantai parket kayu solid pola herringbone, headboard ranjang berukir busa empuk, dan gorden blackout beludru tebal.',
                'main_image'   => 'assets/images/service-01.jpg',
            ],
            [
                'category'     => 'apartment',
                'title'        => '[Uji-15] Kids Bunk Bed & Colorful Playroom (Distractor Kamar Anak)',
                'location'     => 'Bekasi Barat, Jawa Barat',
                'project_type' => 'Residential',
                'room_type'    => 'Bedroom',
                'design_style' => 'Scandinavian',
                'year'         => 2024,
                'description'  => 'Kamar tidur anak-anak dengan ranjang tingkat (bunk bed) modular kayu pinus, perosotan mini terintegrasi, rak penyimpanan kotak mainan warna-warni pastel, dan dinding wallpaper motif binatang hutan.',
                'main_image'   => 'assets/images/p-apartment-01.jpg',
            ],
            [
                'category'     => 'apartment',
                'title'        => '[Uji-16] Compact Co-living Studio Rental Room (Distractor Kamar Kos)',
                'location'     => 'Grogol, Jakarta Barat',
                'project_type' => 'Commercial',
                'room_type'    => 'Bedroom',
                'design_style' => 'Modern Minimalist',
                'year'         => 2023,
                'description'  => 'Kamar kos sewa tipe studio kompak ukuran 3x4 meter berorientasi fungsional hemat ruang. Tempat tidur single dengan laci kolong, meja belajar gantung, dan lemari pakaian plat besi tipis.',
                'main_image'   => 'assets/images/p-apartment-03.jpg',
            ],

            // =========================================================================
            // CLUSTER 3: LIVING ROOM / RUANG KELUARGA (8 Item)
            // =========================================================================
            [
                'category'     => 'apartment',
                'title'        => '[Uji-17] Japandi Compact Living Room with Wood Slat TV Panel',
                'location'     => 'Puri Indah, Jakarta Barat',
                'project_type' => 'Residential',
                'room_type'    => 'Living Room',
                'design_style' => 'Japandi',
                'year'         => 2024,
                'description'  => 'Ruang tamu apartemen compact Japandi dengan backdrop TV kisi-kisi kayu oak, sofa rendah 2-seater kain tenun krem, meja kopi bundar kayu solid, karpet anyaman tatami, dan lentera gantung kertas washi.',
                'main_image'   => 'assets/images/p-landed-05.jpg',
            ],
            [
                'category'     => 'landed-house',
                'title'        => '[Uji-18] Scandinavian Bright Sunlit Living Room Bintaro',
                'location'     => 'Bintaro Jaya, Tangerang Selatan',
                'project_type' => 'Residential',
                'room_type'    => 'Living Room',
                'design_style' => 'Scandinavian',
                'year'         => 2024,
                'description'  => 'Ruang keluarga terang dengan bukaan jendela tinggi menghadap taman, sofa modular kain abu-abu cerah, meja kopi berkaki runcing kayu birch, rak buku kayu gantung, dan bantal sofa bermotif geometris.',
                'main_image'   => 'assets/images/hero-living.jpg',
            ],
            [
                'category'     => 'landed-house',
                'title'        => '[Uji-19] Industrial Brick & Leather Lounge Living Room',
                'location'     => 'Tebet, Jakarta Selatan',
                'project_type' => 'Residential',
                'room_type'    => 'Living Room',
                'design_style' => 'Industrial',
                'year'         => 2023,
                'description'  => 'Ruang duduk bergaya industrial dengan sofa kulit cokelat cognac antik (chesterfield), dinding semen acian abu-abu kasar berpadu bata ekspos terakota, meja besi hollow, dan lampu sorot studio film.',
                'main_image'   => 'assets/images/service-02.jpg',
            ],
            [
                'category'     => 'apartment',
                'title'        => '[Uji-20] Modern Minimalist Media & Living Space Casablanca',
                'location'     => 'Casablanca, Jakarta Selatan',
                'project_type' => 'Residential',
                'room_type'    => 'Living Room',
                'design_style' => 'Modern Minimalist',
                'year'         => 2023,
                'description'  => 'Ruang keluarga minimalis bebas kabel yang mengedepankan garis bersih. Dilengkapi credenza TV melayang dinding abu-abu mulus, lemari penyimpanan rahasia terintegrasi, dan sofa leter L modern empuk.',
                'main_image'   => 'assets/images/cover-armchair.jpg',
            ],
            [
                'category'     => 'landed-house',
                'title'        => '[Uji-21] Contemporary Luxury Living Room with Travertine Slab',
                'location'     => 'Kelapa Gading, Jakarta Utara',
                'project_type' => 'Residential',
                'room_type'    => 'Living Room',
                'design_style' => 'Contemporary',
                'year'         => 2024,
                'description'  => 'Ruang tamu kontemporer elegan dengan dinding marmer travertine aksen emas rose gold, lantai granit tile 80x80 polished super gloss, sofa beludru emerald green mewah, dan ceiling lighting tersembunyi.',
                'main_image'   => 'assets/images/p-landed-01.jpg',
            ],
            [
                'category'     => 'landed-house',
                'title'        => '[Uji-22] Classic Neoclassic Grand Living Salon Pondok Indah',
                'location'     => 'Pondok Indah, Jakarta Selatan',
                'project_type' => 'Residential',
                'room_type'    => 'Living Room',
                'design_style' => 'Classic Luxury',
                'year'         => 2023,
                'description'  => 'Ruang tamu agung bernuansa klasik megah dengan panel wall moulding bertingkat, cermin dinding berbingkai ukiran emas prada, perapian dekoratif marmer putih, dan sofa berbalut kain damask halus.',
                'main_image'   => 'assets/images/service-01.jpg',
            ],
            [
                'category'     => 'apartment',
                'title'        => '[Uji-23] Gamer Streaming Lounge & Acoustic Dark Room (Distractor Ruang Game)',
                'location'     => 'Tanjung Duren, Jakarta Barat',
                'project_type' => 'Residential',
                'room_type'    => 'Living Room',
                'design_style' => 'Modern Minimalist',
                'year'         => 2024,
                'description'  => 'Ruang santai khusus live streaming dan gaming dengan dinding dilapisi busa peredam suara piramida warna charcoal gelap, pencahayaan RGB neon strip dinamis, monitor mount tiga layar, dan beanbag santai.',
                'main_image'   => 'assets/images/p-office-04.jpg',
            ],
            [
                'category'     => 'landed-house',
                'title'        => '[Uji-24] Open Veranda Semi-Outdoor Patio Lounge (Distractor Teras Santai)',
                'location'     => 'Sentul City, Bogor',
                'project_type' => 'Residential',
                'room_type'    => 'Living Room',
                'design_style' => 'Contemporary',
                'year'         => 2023,
                'description'  => 'Ruang duduk teras belakang berkonsep semi-outdoor tahan cuaca. Kursi anyaman rotan sintetis abu-abu, lantai batu candi tahan air, kipas gantung angin sepoi, dan pemandangan lembah perbukitan hijau.',
                'main_image'   => 'assets/images/p-landed-05.jpg',
            ],

            // =========================================================================
            // CLUSTER 4: HOME OFFICE / RUANG KERJA (8 Item)
            // =========================================================================
            [
                'category'     => 'apartment',
                'title'        => '[Uji-25] Japandi Serene Home Office & Reading Nook',
                'location'     => 'Kuningan, Jakarta Selatan',
                'project_type' => 'Residential',
                'room_type'    => 'Home Office',
                'design_style' => 'Japandi',
                'year'         => 2024,
                'description'  => 'Ruang kerja di rumah bernuansa tenang Japandi yang memaksimalkan fokus. Meja kerja kayu oak solid dengan lubang kabel rapi, rak buku ambalan vertikal, tirai gulung kayu bambu tipis, dan tanaman bonsai meja.',
                'main_image'   => 'assets/images/p-office-02.jpg',
            ],
            [
                'category'     => 'landed-house',
                'title'        => '[Uji-26] Industrial Creative Studio & Architectural Workstation',
                'location'     => 'Kemang, Jakarta Selatan',
                'project_type' => 'Residential',
                'room_type'    => 'Home Office',
                'design_style' => 'Industrial',
                'year'         => 2023,
                'description'  => 'Studio kerja arsitek di rumah bernuansa industrial dengan meja gambar kayu jati reclaimed berkaki besi cor hitam, pegboard peralatan gantung, dinding papan tulis kapur hitam, dan lampu meja artikulasi vintage.',
                'main_image'   => 'assets/images/p-office-03.jpg',
            ],
            [
                'category'     => 'apartment',
                'title'        => '[Uji-27] Modern Minimalist Ergonomic Dual-Monitor Workstation',
                'location'     => 'Sudirman, Jakarta Pusat',
                'project_type' => 'Residential',
                'room_type'    => 'Home Office',
                'design_style' => 'Modern Minimalist',
                'year'         => 2024,
                'description'  => 'Ruang kerja WFH modern minimalis dilengkapi motorized standing desk elektrik, panel dinding akustik felt peredam suara panggilan video Zoom, kursi kerja ergonomis mesh, dan magnetic glass whiteboard dinding.',
                'main_image'   => 'assets/images/p-office-01.jpg',
            ],
            [
                'category'     => 'landed-house',
                'title'        => '[Uji-28] Scandinavian Sunlit Study Room & Library',
                'location'     => 'Alam Sutera, Tangerang',
                'project_type' => 'Residential',
                'room_type'    => 'Home Office',
                'design_style' => 'Scandinavian',
                'year'         => 2024,
                'description'  => 'Ruang belajar dan perpustakaan keluarga yang terang dengan rak buku tinggi kayu pinus pucat, meja belajar kembar untuk dua orang, penerangan lampu meja fleksibel, dan jendela menghadap pepohonan rimbun.',
                'main_image'   => 'assets/images/p-apartment-01.jpg',
            ],
            [
                'category'     => 'landed-house',
                'title'        => '[Uji-29] Contemporary Executive Dark Walnut Home Library',
                'location'     => 'Menteng, Jakarta Pusat',
                'project_type' => 'Residential',
                'room_type'    => 'Home Office',
                'design_style' => 'Contemporary',
                'year'         => 2023,
                'description'  => 'Perpustakaan pribadi dan ruang kerja eksekutif bernuansa megah. Seluruh dinding dilapisi lemari buku kayu walnut gelap floor-to-ceiling dengan tangga geser kuningan dan kursi santai baca kulit asli.',
                'main_image'   => 'assets/images/p-office-04.jpg',
            ],
            [
                'category'     => 'apartment',
                'title'        => '[Uji-30] Space-Saving Alcove Under-Stair Work Nook (Kompak Hemat Ruang)',
                'location'     => 'Tangerang Kota, Banten',
                'project_type' => 'Residential',
                'room_type'    => 'Home Office',
                'design_style' => 'Modern Minimalist',
                'year'         => 2024,
                'description'  => 'Pemanfaatan cerdas sudut bawah tangga apartemen dupleks menjadi area kerja mikro yang compact dan hemat tempat. Dilengkapi rak dinding tersembunyi, lampu LED strip otomatis, dan colokan pop-up.',
                'main_image'   => 'assets/images/p-landed-04.jpg',
            ],
            [
                'category'     => 'office',
                'title'        => '[Uji-31] Server & Network Rack Infrastructure Room (Distractor Ruang Server)',
                'location'     => 'Gatot Subroto, Jakarta Selatan',
                'project_type' => 'Commercial',
                'room_type'    => 'Office Room',
                'design_style' => 'Industrial',
                'year'         => 2023,
                'description'  => 'Ruang infrastruktur server dan router jaringan kantor dengan rak kabinet rackmount 42U, kabel UTP terpasang rapi di cable ladder, sistem pendingin presisi AC inverter, tanpa meja kerja manusia.',
                'main_image'   => 'assets/images/p-office-02.jpg',
            ],
            [
                'category'     => 'landed-house',
                'title'        => '[Uji-32] Sewing & Ceramic Craft Workshop Room (Distractor Ruang Hobi)',
                'location'     => 'Ciputat, Tangerang Selatan',
                'project_type' => 'Residential',
                'room_type'    => 'Home Office',
                'design_style' => 'Scandinavian',
                'year'         => 2024,
                'description'  => 'Ruang hobi menjahit dan kerajinan tangan gerabah tanah liat dengan meja potong kain besar permukaan anti-gores, laci sekat benang kain warna-warni, dan rak pengeringan keramik tanah liat basah.',
                'main_image'   => 'assets/images/service-02.jpg',
            ],

            // =========================================================================
            // CLUSTER 5: F&B CAFE & RESTORAN (8 Item)
            // =========================================================================
            [
                'category'     => 'fb',
                'title'        => '[Uji-33] Komorebi Japandi Artisan Matcha & Coffee House',
                'location'     => 'Senopati, Jakarta Selatan',
                'project_type' => 'Commercial',
                'room_type'    => 'Cafe & Restaurant',
                'design_style' => 'Japandi',
                'year'         => 2024,
                'description'  => 'Kafe matcha dan kedai kopi estetis bernuansa zen Jepang dengan bar counter kayu maple lengkung mulus, taman kering batu koral putih indoor, bangku komunal kayu cemara, dan jendela bay window berfokus alami.',
                'main_image'   => 'assets/images/p-fnb-01.jpg',
            ],
            [
                'category'     => 'fb',
                'title'        => '[Uji-34] High-Ceiling Industrial Coffee Roastery & Brew Warehouse',
                'location'     => 'Gading Serpong, Tangerang',
                'project_type' => 'Commercial',
                'room_type'    => 'Cafe & Restaurant',
                'design_style' => 'Industrial',
                'year'         => 2023,
                'description'  => 'Kedai roastery kopi berkonsep gudang industrial dengan plafon tinggi pipa ducting terekspos rapi, dinding semen acian unfinished berhias neon sign, bar barista marmer hitam, dan bangku kursi besi tolix.',
                'main_image'   => 'assets/images/p-fnb-02.jpg',
            ],
            [
                'category'     => 'fb',
                'title'        => '[Uji-35] Nordic Artisan Bakery & Sunlit Scandinavian Cafe',
                'location'     => 'Kemang, Jakarta Selatan',
                'project_type' => 'Commercial',
                'room_type'    => 'Cafe & Restaurant',
                'design_style' => 'Scandinavian',
                'year'         => 2024,
                'description'  => 'Bakery artisan kue dan roti khas Nordik berinterior sangat cerah. Dinding keramik subway tile putih dengan nat abu, etalase kaca kayu terang berpemanas, bangku kayu birch, dan tanaman gantung segar.',
                'main_image'   => 'assets/images/service-02.jpg',
            ],
            [
                'category'     => 'fb',
                'title'        => '[Uji-36] Modern Minimalist Takeaway Espresso Bar Kiosk',
                'location'     => 'Thamrin, Jakarta Pusat',
                'project_type' => 'Commercial',
                'room_type'    => 'Cafe & Restaurant',
                'design_style' => 'Modern Minimalist',
                'year'         => 2024,
                'description'  => 'Kios kopi espresso takeaway ultra-kompak luasan 9 meter persegi berkonsep monokrom. Bar counter stainless steel terintegrasi mesin kopi tanam modbar, papan menu LED tersembunyi, dan alur antrean efisien.',
                'main_image'   => 'assets/images/p-booth-01.jpg',
            ],
            [
                'category'     => 'fb',
                'title'        => '[Uji-37] Contemporary Moody Wine Lounge & Fine Dining Bistro',
                'location'     => 'SCBD, Jakarta Selatan',
                'project_type' => 'Commercial',
                'room_type'    => 'Cafe & Restaurant',
                'design_style' => 'Contemporary',
                'year'         => 2023,
                'description'  => 'Restoran bistro mewah kontemporer bertema remang temaram romantis. Memakai bilik sofa booth beludru velvet navy, partisi kaca beraksen kuningan gold brushed, rak botol anggur berlampu LED, dan meja marmer hitam.',
                'main_image'   => 'assets/images/p-fnb-03.jpg',
            ],
            [
                'category'     => 'fb',
                'title'        => '[Uji-38] Tropical Bohemian Island Beach Club Lounge',
                'location'     => 'PIK 2, Tangerang',
                'project_type' => 'Commercial',
                'room_type'    => 'Cafe & Restaurant',
                'design_style' => 'Contemporary',
                'year'         => 2024,
                'description'  => 'Lounge tepi pantai dengan estetika tropis bohemian. Lampu kap anyaman rotan raksasa tergantung di langit-langit bambu, lantai plester pasir semen putih halus, tanaman kaktus sukulen, dan bantalan santai.',
                'main_image'   => 'assets/images/p-landed-01.jpg',
            ],
            [
                'category'     => 'fb',
                'title'        => '[Uji-39] Fast Food Self-Service Cafeteria & Canteen (Distractor Kantin Cepat Saji)',
                'location'     => 'Cikarang, Bekasi',
                'project_type' => 'Commercial',
                'room_type'    => 'Cafe & Restaurant',
                'design_style' => 'Modern Minimalist',
                'year'         => 2023,
                'description'  => 'Kantin makan cepat saji karyawan pabrik berorientasi volume tinggi. Meja makan partikel board lapis HPL putih dengan kursi plastik polipropilena oranye cerah, jalur nampan rel stainless steel, lampu TL terang benderang.',
                'main_image'   => 'assets/images/p-fnb-01.jpg',
            ],
            [
                'category'     => 'fb',
                'title'        => '[Uji-40] Central Bakery Dough Mixing Production Plant (Distractor Pabrik Adonan)',
                'location'     => 'Karawang, Jawa Barat',
                'project_type' => 'Commercial',
                'room_type'    => 'Cafe & Restaurant',
                'design_style' => 'Industrial',
                'year'         => 2024,
                'description'  => 'Fasilitas pabrik pengolahan adonan roti skala industri berstandar higienitas HACCP. Mesin mixer spiral baja raksasa, dinding keramik anti bakteri setinggi 3 meter, dan pintu swing hermetik kedap debu.',
                'main_image'   => 'assets/images/p-office-01.jpg',
            ],

            // =========================================================================
            // CLUSTER 6: BATHROOM / KAMAR MANDI (8 Item)
            // =========================================================================
            [
                'category'     => 'apartment',
                'title'        => '[Uji-41] Japandi Zen Stone Spa Ensuite Bathroom',
                'location'     => 'Cengkareng, Jakarta Barat',
                'project_type' => 'Residential',
                'room_type'    => 'Bathroom',
                'design_style' => 'Japandi',
                'year'         => 2024,
                'description'  => 'Kamar mandi spa bernuansa zen Jepang dengan dinding batu andesit alami bertekstur wabi-sabi, wastafel mangkuk batu kali di atas meja kayu jati tebal tahan air, cermin bulat LED halo backlight, dan kran hitam matte.',
                'main_image'   => 'assets/images/p-landed-02.jpg',
            ],
            [
                'category'     => 'landed-house',
                'title'        => '[Uji-42] Scandinavian Terrazzo & Oak Vanity Bathroom',
                'location'     => 'Kebayoran Baru, Jakarta Selatan',
                'project_type' => 'Residential',
                'room_type'    => 'Bathroom',
                'design_style' => 'Scandinavian',
                'year'         => 2023,
                'description'  => 'Kamar mandi skandinavia cerah dengan ubin teraso berbintik warna pastel lembut, kabinet wastafel gantung kayu oak tahan lembap, bilik shower kaca frameless tempered 10mm, dan lampu plafon hangat.',
                'main_image'   => 'assets/images/service-01.jpg',
            ],
            [
                'category'     => 'apartment',
                'title'        => '[Uji-43] Industrial Charcoal Concrete Powder Room with Edison Bulb',
                'location'     => 'Kemang, Jakarta Selatan',
                'project_type' => 'Residential',
                'room_type'    => 'Bathroom',
                'design_style' => 'Industrial',
                'year'         => 2024,
                'description'  => 'Powder room toilet tamu industrial dengan dinding microcement abu-abu arang gelap, kran pipa besi hitam ekspos bergaya workshop, cermin berbingkai metal rustic, dan lampu gantung filamen edison vintage.',
                'main_image'   => 'assets/images/p-apartment-03.jpg',
            ],
            [
                'category'     => 'landed-house',
                'title'        => '[Uji-44] Modern Minimalist Luxury Bathroom with Freestanding Bathtub',
                'location'     => 'Puri Indah, Jakarta Barat',
                'project_type' => 'Residential',
                'room_type'    => 'Bathroom',
                'design_style' => 'Modern Minimalist',
                'year'         => 2024,
                'description'  => 'Kamar mandi mewah modern dengan bathtub batu komposit freestanding, floor standing faucet krom mewah, dinding marmer slab utuh tanpa nat sambungan, serta ceruk dinding berlampu LED tersembunyi untuk sabun.',
                'main_image'   => 'assets/images/p-landed-01.jpg',
            ],
            [
                'category'     => 'landed-house',
                'title'        => '[Uji-45] Contemporary Fluted Wood & Brass Hotel Powder Room',
                'location'     => 'Senopati, Jakarta Selatan',
                'project_type' => 'Residential',
                'room_type'    => 'Bathroom',
                'design_style' => 'Contemporary',
                'year'         => 2023,
                'description'  => 'Powder room standar hotel bintang lima dengan kabinet wastafel panel kayu fluted bergaris vertikal rapi, kran dinding kuningan emas brushed brass, cermin oval tinggi, dan lampu dinding sconce vertikal.',
                'main_image'   => 'assets/images/service-02.jpg',
            ],
            [
                'category'     => 'landed-house',
                'title'        => '[Uji-46] Classic Carrara Marble Master Bathroom Pondok Indah',
                'location'     => 'Pondok Indah, Jakarta Selatan',
                'project_type' => 'Residential',
                'room_type'    => 'Bathroom',
                'design_style' => 'Classic Luxury',
                'year'         => 2023,
                'description'  => 'Kamar mandi utama klasik eropa berdinding dan berlantai marmer carrara putih berurat abu halus, meja wastafel ganda berkaki ukiran klasik, cermin berbingkai bevel mewah, dan shower head tembaga antik.',
                'main_image'   => 'assets/images/p-landed-03.jpg',
            ],
            [
                'category'     => 'office',
                'title'        => '[Uji-47] Commercial Mall Public Restroom & Urinal Battery (Distractor Toilet Umum Mall)',
                'location'     => 'Grogol, Jakarta Barat',
                'project_type' => 'Commercial',
                'room_type'    => 'Bathroom',
                'design_style' => 'Modern Minimalist',
                'year'         => 2024,
                'description'  => 'Toilet umum pusat perbelanjaan bertrafik pengunjung tinggi. Menggunakan partisi kubikel phenolic board abu-abu tahan air benturan, urinoir sensor otomatis berderet, dan pengering tangan jet hand dryer bising.',
                'main_image'   => 'assets/images/p-office-02.jpg',
            ],
            [
                'category'     => 'landed-house',
                'title'        => '[Uji-48] Dedicated Service Laundry & Clothes Drying Room (Distractor Ruang Cuci Jemur)',
                'location'     => 'Bintaro, Tangerang Selatan',
                'project_type' => 'Residential',
                'room_type'    => 'Bathroom',
                'design_style' => 'Scandinavian',
                'year'         => 2023,
                'description'  => 'Ruang servis cuci dan jemur pakaian di lantai atas rumah dengan susunan mesin cuci dan pengering front-load bertumpuk, meja lipat pakaian marmer sintetis, gantungan jemuran jemur hidrolik plafon, dan keramik anti-licin.',
                'main_image'   => 'assets/images/p-landed-05.jpg',
            ],
        ];

        // 4. Masukkan ke database
        foreach ($dataset as $item) {
            $catKey = $item['category'];
            $category = $categories[$catKey] ?? $categories['landed-house'];

            Portfolio::create([
                'portfolio_category_id' => $category->id,
                'title'                 => $item['title'],
                'slug'                  => Str::slug($item['title']),
                'client_name'           => self::DUMMY_CLIENT_TAG,
                'location'              => $item['location'],
                'project_type'          => $item['project_type'],
                'room_type'             => $item['room_type'],
                'design_style'          => $item['design_style'],
                'description'           => $item['description'],
                'year'                  => $item['year'],
                'main_image'            => $item['main_image'],
                'status'                => 'published',
            ]);
        }
    }
}
