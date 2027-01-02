<?php

namespace App\Services;

use App\Models\EstimatorAddon;
use App\Models\EstimatorGrade;
use App\Models\EstimatorService;
use Illuminate\Support\Str;

class EstimatorLocalizationService
{
    public const DISCLAIMER_ID = 'Estimasi ini merupakan perkiraan awal berdasarkan dimensi, spesifikasi material, dan kebutuhan yang Anda pilih. Nilai akhir pekerjaan dapat berubah setelah survei lokasi, verifikasi ukuran, pemilihan material, dan penyusunan rincian pekerjaan oleh tim Pratama Design Studio.';
    public const DISCLAIMER_EN = 'This estimate is preliminary and is based on the dimensions, material specifications, and requirements you selected. The final project cost may change following a site survey, measurement verification, material selection, and preparation of a detailed Bill of Quantities by Pratama Design Studio.';

    public const FALLBACK_MSG_ID = 'Layanan analisis AI sedang tidak tersedia. Estimasi berikut dihitung secara otomatis berdasarkan parameter yang Anda masukkan dan tarif layanan Pratama Design Studio. Beberapa kebutuhan khusus mungkin memerlukan konsultasi lebih lanjut.';
    public const FALLBACK_MSG_EN = 'AI analysis service is currently unavailable. The following estimate is calculated automatically based on your inputs and official Pratama Design Studio service rates. Certain custom requirements may require further consultation.';

    /**
     * Bilingual catalog definitions keyed by stable service slug (never numeric IDs).
     */
    private const SERVICES = [
        'kitchen_set' => [
            'id' => [
                'name'        => 'Kitchen Set Custom',
                'room_type'   => 'Dapur',
                'description' => 'Pembuatan kabinet dapur custom presisi workshop Pratama dengan pilihan material tahan lembab, top table, dan fitting perlengkapan.',
                'specs'       => [
                    'eco'      => 'Plywood 15mm, finishing HPL Taco standar solid/wood grain, engsel standar, handle aluminium U-profile.',
                    'standard' => 'Plywood 18mm grade furniture, finishing HPL Taco motif kayu bertekstur, engsel soft-close slow motion, rel laci double track full extension, edging PVC 2mm.',
                    'premium'  => 'Multiplek 18mm anti-rayap & tahan lembab, finishing Cat Duco PU / HPL High Gloss Anti-Fingerprint, engsel Blum Clip-Top Blumotion, rel laci Blum Tandembox, aksen profil tersembunyi J-pull.',
                ],
            ],
            'en' => [
                'name'        => 'Custom Kitchen Set',
                'room_type'   => 'Kitchen',
                'description' => 'Precision-built custom kitchen cabinetry from Pratama workshop featuring moisture-resistant materials, countertop options, and functional hardware fittings.',
                'specs'       => [
                    'eco'      => '15mm Plywood, standard solid/wood-grain HPL Taco finish, standard hinges, aluminium U-profile handles.',
                    'standard' => '18mm furniture-grade Plywood, textured wood-grain HPL Taco finish, soft-close slow-motion hinges, full-extension double-track drawer rails, 2mm PVC edging.',
                    'premium'  => '18mm termite- and moisture-resistant Multiplex, Cat Duco PU / High-Gloss Anti-Fingerprint HPL finish, Blum Clip-Top Blumotion hinges, Blum Tandembox drawer rails, concealed J-pull profile.',
                ],
            ],
        ],
        'bedroom' => [
            'id' => [
                'name'        => 'Master Bedroom / Bedroom Set',
                'room_type'   => 'Kamar Tidur Utama',
                'description' => 'Rancang bangun kamar tidur utama berkonsep tenang dan fungsional, mencakup dipan, backdrop headboard, dan lemari pakaian custom.',
                'specs'       => [
                    'eco'      => 'Rangka Plywood 15mm, HPL standar motif kayu polos, dipan penyangga kasur, lemari pintu geser standar.',
                    'standard' => 'Plywood 18mm, HPL Taco tekstur fabric/kayu, headboard cushion busa density tinggi, wardrobe full plafon dengan lampu sensor LED pintu.',
                    'premium'  => 'Multiplek 18mm grade A finishing Duco PU kombinasi panel kisi-kisi kayu solid, headboard busa velvet/leather import, wardrobe pintu kaca aluminium tinted grey frame & aksen strip gold.',
                ],
            ],
            'en' => [
                'name'        => 'Master Bedroom / Bedroom Set',
                'room_type'   => 'Master Bedroom',
                'description' => 'Calm and functional master bedroom design & build package including bed frame, headboard backdrop, and custom wardrobe.',
                'specs'       => [
                    'eco'      => '15mm Plywood frame, plain wood-grain standard HPL, mattress platform support, standard sliding-door wardrobe.',
                    'standard' => '18mm Plywood, fabric/wood textured HPL Taco, high-density foam cushioned headboard, full-height wardrobe with door-sensor LED lighting.',
                    'premium'  => '18mm Grade-A Multiplex with Duco PU finish and solid-wood slat panels, imported velvet/leather upholstered headboard, tinted-grey aluminium-framed glass wardrobe with gold strip accents.',
                ],
            ],
        ],
        'full_house' => [
            'id' => [
                'name'        => 'Full Interior (Rumah / Apartemen)',
                'room_type'   => 'Hunian / Apartemen',
                'description' => 'Paket fit-out interior menyeluruh satu unit hunian mulai dari area ruang tamu, ruang keluarga, kamar tidur, hingga dapur terintegrasi.',
                'specs'       => [
                    'eco'      => 'Fit-out furnitur esensial Plywood 15mm, HPL Taco standar, cat interior Vinilex/Dulux Catylac, instalasi listrik dasar.',
                    'standard' => 'Plywood 18mm finishing HPL motif premium, lantai SPC 4mm area ruang utama, plafon drop ceiling berlampu hangat, cat interior Dulux EasyClean.',
                    'premium'  => 'Multiplek 18mm grade A finishing Duco kombinasi marmer sintetis/wood slat, lantai SPC 5mm click herringbone, smart lighting switch, backdrop full wall custom.',
                ],
            ],
            'en' => [
                'name'        => 'Full Interior (House / Apartment)',
                'room_type'   => 'Residence / Apartment',
                'description' => 'Complete interior fit-out package for a full residential unit covering living room, family area, bedrooms, and integrated kitchen.',
                'specs'       => [
                    'eco'      => 'Essential 15mm Plywood furniture fit-out, standard HPL Taco, Vinilex/Dulux Catylac interior paint, basic electrical installation.',
                    'standard' => '18mm Plywood with premium HPL motifs, 4mm SPC flooring across main living area, warm-lit drop ceiling, Dulux EasyClean interior paint.',
                    'premium'  => '18mm Grade-A Multiplex with Duco finish and synthetic marble/wood slat accents, 5mm click herringbone SPC flooring, smart lighting switches, custom full-wall backdrop.',
                ],
            ],
        ],
        'living_room' => [
            'id' => [
                'name'        => 'Living Room & Entertainment',
                'room_type'   => 'Ruang Keluarga',
                'description' => 'Ruang keluarga hangat dengan pusat hiburan backdrop TV, credenza gantung, dan partisi pembatas ruang estetis.',
                'specs'       => [
                    'eco'      => 'Credenza TV melayang Plywood 15mm finishing HPL polos, panel kabel tertutup sederhana.',
                    'standard' => 'Backdrop TV panel wood slat kisi-kisi kombinasi marmer sintetis, credenza laci soft-close, hidden cable management.',
                    'premium'  => 'Full wall entertainment panel finishing marmer porcelain slab besar, credenza aksen stainless brass gold, indirect lighting 3000K, partisi kisi-kisi pivot.',
                ],
            ],
            'en' => [
                'name'        => 'Living Room & Entertainment',
                'room_type'   => 'Living Room',
                'description' => 'Warm family lounge centered around a custom TV backdrop, floating credenza, and aesthetic room divider partition.',
                'specs'       => [
                    'eco'      => 'Floating 15mm Plywood TV credenza with plain HPL finish and basic concealed cable panel.',
                    'standard' => 'Wood slat TV backdrop combined with synthetic marble panel, soft-close drawer credenza, hidden cable management.',
                    'premium'  => 'Full-wall entertainment panel in large porcelain marble slab, brushed brass-gold stainless credenza accents, 3000K indirect lighting, pivot slat partition.',
                ],
            ],
        ],
        'fnb' => [
            'id' => [
                'name'        => 'F&B / Café / Restoran',
                'room_type'   => 'Ruang F&B / Kafe',
                'description' => 'Konsep interior komersial kuliner dengan alur sirkulasi pengunjung efisien, meja bar barista kokoh, dan estetika modern.',
                'specs'       => [
                    'eco'      => 'Material tahan banting HPL heavy-duty, finishing semen ekspos cat pelapis, meja kayu solid rubberwood finishing doff.',
                    'standard' => 'Kombinasi besi hollow hitam powder coating, kayu kamper/jati belanda olahan, bar counter top solid surface tahan noda kopi, pencahayaan spotlight warm.',
                    'premium'  => 'Custom stainless steel 304 food-grade area bar, top table marmer asli/terrazzo cor lokal, acoustic ceiling baffle, booth seating sofa bahan sintetis tahan abrasi.',
                ],
            ],
            'en' => [
                'name'        => 'F&B / Café / Restaurant',
                'room_type'   => 'F&B / Café Space',
                'description' => 'Commercial culinary interior designed for smooth guest circulation, durable barista bar counters, and inviting modern ambiance.',
                'specs'       => [
                    'eco'      => 'Heavy-duty HPL finishes, sealed exposed-cement walls, matte-finished solid rubberwood tables.',
                    'standard' => 'Black powder-coated hollow steel frames, engineered kamper/pine wood, stain-resistant solid-surface bar countertop, warm spotlights.',
                    'premium'  => 'Custom food-grade 304 stainless steel bar zone, natural marble/cast terrazzo tabletops, acoustic ceiling baffles, abrasion-resistant upholstered booth seating.',
                ],
            ],
        ],
        'office' => [
            'id' => [
                'name'        => 'Office Interior & Co-Working',
                'room_type'   => 'Ruang Kantor',
                'description' => 'Interior ruang kerja produktif berkonsep open space, workstation modular ergonomis, dan ruang meeting representatif.',
                'specs'       => [
                    'eco'      => 'Partisi gypsum standar, meja workstation rangka besi finishing powder coating, laci dorong susun 3.',
                    'standard' => 'Karpet tile komersial tahan gesek roda kursi, workstation modular cable ducting tersembunyi, partisi kaca aluminium ruang rapat.',
                    'premium'  => 'Akustik dinding peredam suara motif geometris, smart board backdrop ruang rapat, meja direktur multiplek Duco PU & kulit, akses kartu pintu kaca tempered.',
                ],
            ],
            'en' => [
                'name'        => 'Office Interior & Co-Working',
                'room_type'   => 'Office Space',
                'description' => 'Productive workspace interior featuring open-plan flow, ergonomic modular workstations, and representative meeting rooms.',
                'specs'       => [
                    'eco'      => 'Standard gypsum partitions, powder-coated steel-frame workstations, 3-drawer mobile pedestals.',
                    'standard' => 'Commercial castor-resistant carpet tiles, modular workstations with concealed cable ducting, aluminium glass meeting-room partitions.',
                    'premium'  => 'Geometric acoustic wall panels, smart-board meeting backdrop, executive Duco PU & leather desk, keycard tempered-glass doors.',
                ],
            ],
        ],
    ];

    /**
     * Bilingual grades keyed by slug.
     */
    private const GRADES = [
        'eco' => [
            'id' => ['name' => 'Eco', 'tagline' => 'Efisien & Fungsional'],
            'en' => ['name' => 'Eco', 'tagline' => 'Efficient & Functional'],
        ],
        'standard' => [
            'id' => ['name' => 'Standar', 'tagline' => 'Paling Populer'],
            'en' => ['name' => 'Standard', 'tagline' => 'Most Popular'],
        ],
        'premium' => [
            'id' => ['name' => 'Premium', 'tagline' => 'Luxury & Custom'],
            'en' => ['name' => 'Premium', 'tagline' => 'Luxury & Custom'],
        ],
    ];

    /**
     * Bilingual add-ons keyed by normalized name slug (never numeric IDs).
     */
    private const ADDONS = [
        'top-table-granit-alam-solid-surface' => [
            'id' => [
                'name'        => 'Top Table Granit Alam / Solid Surface',
                'description' => 'Hapus centang jika Anda sudah memiliki meja cor dapur di lokasi.',
            ],
            'en' => [
                'name'        => 'Natural Granite / Solid Surface Countertop',
                'description' => 'Uncheck if you already have an existing concrete kitchen slab on site.',
            ],
        ],
        'backsplash-keramik-kaca-tempered' => [
            'id' => [
                'name'        => 'Backsplash Keramik / Kaca Tempered',
                'description' => 'Pelapis dinding area masak antara kabinet atas dan bawah.',
            ],
            'en' => [
                'name'        => 'Ceramic / Tempered Glass Backsplash',
                'description' => 'Protective wall cladding between upper and lower kitchen cabinets.',
            ],
        ],
        'meja-island-mini-bar-tambahan' => [
            'id' => [
                'name'        => 'Meja Island / Mini Bar Tambahan',
                'description' => 'Unit meja island mandiri dengan rak penyimpanan di bawahnya.',
            ],
            'en' => [
                'name'        => 'Additional Kitchen Island / Mini Bar',
                'description' => 'Freestanding island unit with integrated lower storage shelves.',
            ],
        ],
        'ambient-led-strip-warm-lighting' => [
            'id' => [
                'name'        => 'Ambient LED Strip & Warm Lighting',
                'description' => 'Pencahayaan LED tersembunyi (3000K) pada kabinet, backdrop, atau drop ceiling.',
            ],
            'en' => [
                'name'        => 'Ambient LED Strip & Warm Lighting',
                'description' => 'Concealed 3000K warm LED strip lighting for cabinets, backdrops, or drop ceilings.',
            ],
        ],
        'pekerjaan-plafon-drop-ceiling-gypsum' => [
            'id' => [
                'name'        => 'Pekerjaan Plafon Drop Ceiling Gypsum',
                'description' => 'Pembuatan drop ceiling gypsum baru beserta pengecatan standar interior.',
            ],
            'en' => [
                'name'        => 'Gypsum Drop Ceiling Works',
                'description' => 'New gypsum drop ceiling installation including standard interior painting.',
            ],
        ],
        'lantai-spc-4mm-luxury-vinyl-underlayer' => [
            'id' => [
                'name'        => 'Lantai SPC 4mm / Luxury Vinyl + Underlayer',
                'description' => 'Pemasangan pelapis lantai anti-rayap dan tahan air.',
            ],
            'en' => [
                'name'        => '4mm SPC / Luxury Vinyl Flooring + Underlayer',
                'description' => 'Termite- and water-resistant flooring installation with moisture underlayer.',
            ],
        ],
    ];

    /**
     * Customer-facing bilingual labels for internal status / enum codes.
     */
    private const STATUS_LABELS = [
        'INCLUDED'          => ['id' => 'Termasuk Paket',          'en' => 'Included in Package'],
        'ADDITIONAL'        => ['id' => 'Biaya Tambahan',          'en' => 'Additional Cost'],
        'UPGRADE'           => ['id' => 'Peningkatan Spesifikasi', 'en' => 'Specification Upgrade'],
        'UNAVAILABLE'       => ['id' => 'Harga Belum Tersedia',    'en' => 'Price Upon Request'],
        'NEED_CONFIRMATION' => ['id' => 'Perlu Konfirmasi',        'en' => 'Requires Confirmation'],
        'PARTIAL'           => ['id' => 'Estimasi Parsial',        'en' => 'Partial Estimate'],
        'PACKAGE'           => ['id' => 'Paket',                   'en' => 'Package'],
        'DESIGN_FEE'        => ['id' => 'Biaya Desain',            'en' => 'Design Fee'],
        'CONSULTATION_FEE'  => ['id' => 'Konsultasi',              'en' => 'Consultation'],
    ];

    /**
     * Bilingual display labels for normalized interior concepts.
     */
    private const CONCEPT_LABELS = [
        'wardrobe'            => ['id' => 'Wardrobe Custom',                       'en' => 'Custom Wardrobe'],
        'wardrobe_full'       => ['id' => 'Wardrobe Full Plafon',                  'en' => 'Full-Height Wardrobe'],
        'sliding_mirror_door' => ['id' => 'Pintu Geser Cermin (Sliding Mirror)',   'en' => 'Sliding Mirror Door'],
        'bed_frame'           => ['id' => 'Dipan / Bed Frame',                     'en' => 'Bed Frame'],
        'headboard'           => ['id' => 'Backdrop Headboard',                    'en' => 'Headboard Backdrop'],
        'headboard_linen'     => ['id' => 'Headboard Fabric Linen',                'en' => 'Linen Fabric Headboard'],
        'kitchen_cabinet'     => ['id' => 'Kabinet Atas & Bawah',                  'en' => 'Upper & Lower Kitchen Cabinets'],
        'upper_cabinet_full'  => ['id' => 'Kabinet Atas HPL hingga Plafon',        'en' => 'Full-Height HPL Upper Cabinets'],
        'lower_cabinet'       => ['id' => 'Kabinet Bawah',                         'en' => 'Lower Cabinets'],
        'top_table'           => ['id' => 'Top Table Granit Alam / Solid Surface', 'en' => 'Natural Granite / Solid Surface Countertop'],
        'backsplash'          => ['id' => 'Backsplash',                            'en' => 'Backsplash'],
        'island'              => ['id' => 'Meja Island / Mini Bar',                'en' => 'Kitchen Island / Mini Bar'],
        'led'                 => ['id' => 'Ambient LED Strip Warm White',          'en' => 'Warm White Ambient LED Strip'],
        'wardrobe_sensor_led' => ['id' => 'Lampu Sensor LED Pintu Wardrobe',       'en' => 'Wardrobe Door-Sensor LED Light'],
        'ceiling'             => ['id' => 'Plafon Drop Ceiling Gypsum',            'en' => 'Gypsum Drop Ceiling'],
        'flooring'            => ['id' => 'Lantai SPC / Vinyl',                    'en' => 'SPC / Vinyl Flooring'],
        'nightstand'          => ['id' => 'Sepasang Nakas Gantung',                'en' => 'A Pair of Floating Nightstands'],
        'vanity'              => ['id' => 'Meja Rias Minimalis',                   'en' => 'Minimalist Dressing Table'],
        'dish_rack'           => ['id' => 'Rak Piring Tarik Stainless',            'en' => 'Stainless Steel Pull-Out Dish Rack'],
        'sink'                => ['id' => 'Sink Undermount Hitam',                 'en' => 'Black Undermount Sink'],
        'wall_slat'           => ['id' => 'Panel Kisi-Kisi Kayu / Wood Slat',      'en' => 'Decorative Wood Slat Wall Panel'],
        'tv_backdrop'         => ['id' => 'Backdrop TV',                           'en' => 'TV Backdrop'],
        'credenza'            => ['id' => 'Credenza Gantung',                      'en' => 'Floating Credenza'],
    ];

    public static function statusLabel(string $code, string $lang = 'id'): string
    {
        $upper = strtoupper(trim($code));
        $loc = $lang === 'en' ? 'en' : 'id';
        return self::STATUS_LABELS[$upper][$loc] ?? $code;
    }

    public static function serviceName(EstimatorService $service, string $lang = 'id'): string
    {
        $loc = $lang === 'en' ? 'en' : 'id';
        return self::SERVICES[$service->slug][$loc]['name'] ?? $service->name;
    }

    public static function roomTypeForService(EstimatorService $service, string $lang = 'id'): string
    {
        $loc = $lang === 'en' ? 'en' : 'id';
        if (isset(self::SERVICES[$service->slug][$loc]['room_type'])) {
            return self::SERVICES[$service->slug][$loc]['room_type'];
        }
        $cat = mb_strtolower((string) $service->category);
        if (str_contains($cat, 'commercial')) {
            return $loc === 'en' ? 'Commercial Space' : 'Ruang Komersial';
        }
        if (str_contains($cat, 'exterior')) {
            return $loc === 'en' ? 'Exterior / Facade' : 'Eksterior / Fasad';
        }
        return $loc === 'en' ? 'Interior Space' : 'Ruang Interior';
    }

    public static function serviceDescription(EstimatorService $service, string $lang = 'id'): string
    {
        $loc = $lang === 'en' ? 'en' : 'id';
        return self::SERVICES[$service->slug][$loc]['description'] ?? (string) $service->description;
    }

    public static function serviceSpecs(EstimatorService $service, string $gradeSlug, string $lang = 'id'): string
    {
        $loc = $lang === 'en' ? 'en' : 'id';
        $g = in_array($gradeSlug, ['eco', 'standard', 'premium'], true) ? $gradeSlug : 'standard';
        if (isset(self::SERVICES[$service->slug][$loc]['specs'][$g])) {
            return self::SERVICES[$service->slug][$loc]['specs'][$g];
        }
        return self::sanitizeCustomerText($service->specsForGrade($g), $loc);
    }

    public static function gradeName(?EstimatorGrade $grade, string $slug, string $lang = 'id'): string
    {
        $loc = $lang === 'en' ? 'en' : 'id';
        if (isset(self::GRADES[$slug][$loc]['name'])) {
            return self::GRADES[$slug][$loc]['name'];
        }
        return $grade?->name ?? ($loc === 'en' ? 'Standard' : 'Standar');
    }

    public static function gradeTagline(?EstimatorGrade $grade, string $slug, string $lang = 'id'): string
    {
        $loc = $lang === 'en' ? 'en' : 'id';
        if (isset(self::GRADES[$slug][$loc]['tagline'])) {
            return self::GRADES[$slug][$loc]['tagline'];
        }
        return (string) ($grade?->tagline ?? '');
    }

    public static function addonName(EstimatorAddon $addon, string $lang = 'id'): string
    {
        $loc = $lang === 'en' ? 'en' : 'id';
        $slug = Str::slug($addon->name);
        return self::ADDONS[$slug][$loc]['name'] ?? $addon->name;
    }

    public static function addonDescription(EstimatorAddon $addon, string $lang = 'id'): string
    {
        $loc = $lang === 'en' ? 'en' : 'id';
        $slug = Str::slug($addon->name);
        return self::ADDONS[$slug][$loc]['description'] ?? (string) $addon->description;
    }

    public static function conceptLabel(string $concept, string $fallbackName, string $lang = 'id'): string
    {
        $loc = $lang === 'en' ? 'en' : 'id';
        return self::CONCEPT_LABELS[$concept][$loc] ?? self::sanitizeCustomerText($fallbackName, $loc);
    }

    public static function disclaimer(string $lang = 'id'): string
    {
        return $lang === 'en' ? self::DISCLAIMER_EN : self::DISCLAIMER_ID;
    }

    public static function unitWord(string $type, string $lang = 'id'): string
    {
        if ($type === 'package') {
            return $lang === 'en' ? 'package' : 'paket';
        }
        return $type;
    }

    /**
     * Safely normalize Indonesian/English AI text typos and strip internal system/DB references.
     * Never alters brand names, codes (HPL, PVC, MDF, LED), prices, or dimensions.
     */
    public static function sanitizeCustomerText(string $text, string $lang = 'id'): string
    {
        $out = trim($text);
        if ($out === '') {
            return '';
        }

        // Strip raw HTML tags
        $out = strip_tags($out);

        // Remove internal database / ID references such as "(ID 4)", "(Add-on ID 5)", "service_id=1", "addon_id: 2"
        $out = preg_replace('/\(\s*(?:add-?on\s+|service\s+|layanan\s+|item\s+)?id\s*[:=#]?\s*\d+\s*\)/iu', '', $out);
        $out = preg_replace('/\b(?:estimator_service_id|service_id|addon_id|portfolio_category_id)\s*[:=#]?\s*\d*\b/iu', '', $out);
        $out = preg_replace('/\b(?:estimator_services|estimator_addons|estimator_grades|estimator_settings)\b/iu', '', $out);
        // Strip raw parenthesized internal enum tags if accidentally echoed by LLM
        $out = preg_replace('/\s*\(\s*(?:INCLUDED|ADDITIONAL|UPGRADE|UNAVAILABLE|NEED_CONFIRMATION|PARTIAL|DESIGN_FEE|CONSULTATION_FEE)\s*\)/u', '', $out);
        $out = preg_replace('/\s*\(\s*(?:Add-on Global|Global Add-on)\s*\)/iu', '', $out);
        // Remove technical server references if accidentally leaked by LLM
        $out = preg_replace('/\b(?:9router|api[_\s]?key|bearer\s+token|exception|stack\s+trace)\b/iu', '', $out);
        // Remove internal word "database" in customer copy gently when phrasing "di database"
        if ($lang === 'id') {
            $out = preg_replace('/\s*di\s+database\b/iu', ' pada katalog studio', $out);
            $out = preg_replace('/\bdatabase\b/iu', 'katalog', $out);
        }

        // Safe typo normalizations (case-aware)
        $out = preg_replace('/\bFull\s+Plafan\b/iu', 'Full Plafon', $out);
        $out = preg_replace('/\bplafan\b/iu', 'plafon', $out);
        if ($lang === 'id') {
            $out = preg_replace('/\bplafond\b/iu', 'plafon', $out);
            $out = preg_replace('/\bGrade\s+standard\b/iu', 'Kelas Standar', $out);
            $out = preg_replace('/\bGrade\s+Standar\b/u', 'Kelas Standar', $out);
            $out = preg_replace('/\bGrade\s+Eco\b/iu', 'Kelas Eco', $out);
            $out = preg_replace('/\bGrade\s+Premium\b/iu', 'Kelas Premium', $out);
        } else {
            $out = preg_replace('/\bplafond\b/iu', 'ceiling', $out);
            $out = preg_replace('/\bStandar\s+Grade\b/iu', 'Standard Grade', $out);
            $out = preg_replace('/\bGrade\s+Standar\b/iu', 'Standard Grade', $out);
            $out = preg_replace('/\bKelas\s+Standar\b/iu', 'Standard Grade', $out);
        }

        // Normalize whitespace & punctuation spacing
        $out = preg_replace('/\s+([,.;:!?])/', '$1', $out);
        $out = preg_replace('/[ \t]{2,}/', ' ', $out);
        return trim($out);
    }

    /**
     * Split long concatenated recommendations into clean, properly punctuated bullet points.
     *
     * @return array<int, string>
     */
    public static function normalizeRecommendationList(array $items, string $lang = 'id'): array
    {
        $clean = [];
        $seen  = [];
        foreach ($items as $raw) {
            $text = self::sanitizeCustomerText((string) $raw, $lang);
            if ($text === '') {
                continue;
            }
            // Split if AI merged multiple sentences with bullets or newlines
            $parts = preg_split('/\r?\n+|\s+[•·]\s+/u', $text) ?: [$text];
            foreach ($parts as $part) {
                $p = trim(ltrim(trim($part), "-•* \t"));
                if (mb_strlen($p) < 4) {
                    continue;
                }
                if (!preg_match('/[.!?]$/', $p)) {
                    $p .= '.';
                }
                $key = mb_strtolower($p);
                if (!isset($seen[$key])) {
                    $seen[$key] = true;
                    $clean[] = $p;
                }
            }
        }
        return array_values($clean);
    }
}
