<?php

namespace Database\Seeders;

use App\Models\EstimatorAddon;
use App\Models\EstimatorGrade;
use App\Models\EstimatorService;
use App\Models\EstimatorSetting;
use Illuminate\Database\Seeder;

class EstimatorSeeder extends Seeder
{
    public function run(): void
    {
        EstimatorSetting::getInstance();

        $grades = [
            [
                'slug'           => 'eco',
                'name'           => 'Eco',
                'tagline'        => 'Efisien & Fungsional',
                'multiplier'     => 0.80,
                'material_specs' => "Rangka: Blockboard / Plywood 15mm\nFinishing: HPL Ekonomis (Taco Standard)\nHardware: Engsel & rel laci standar\nCocok untuk unit sewa atau budget efisien.",
                'sort_order'     => 1,
            ],
            [
                'slug'           => 'standard',
                'name'           => 'Standar',
                'tagline'        => 'Paling Populer',
                'multiplier'     => 1.00,
                'material_specs' => "Rangka: Plywood / Multiplek 18mm Grade A anti-rayap\nFinishing: HPL Taco / Carta bertekstur rapi (edging PVC)\nHardware: Engsel soft-close & rel double track\nIdeal untuk hunian pribadi & kantor modern.",
                'sort_order'     => 2,
            ],
            [
                'slug'           => 'premium',
                'name'           => 'Premium',
                'tagline'        => 'Luxury & Custom High',
                'multiplier'     => 1.40,
                'material_specs' => "Rangka: Plywood 18mm + Anti-lembab / HMR\nFinishing: Cat Duco Polyurethane / Veneer Kayu / Aica HPL\nHardware: Blum / Häfele full slow-motion + aksesoris tarik\nAksen: Kaca fluted, cermin bronze, & ambient LED terintegrasi.",
                'sort_order'     => 3,
            ],
        ];

        foreach ($grades as $g) {
            EstimatorGrade::firstOrCreate(['slug' => $g['slug']], $g);
        }

        $services = [
            [
                'slug'                      => 'kitchen_set',
                'category'                  => 'Residential',
                'name'                      => 'Kitchen Set Custom',
                'unit'                      => 'm1',
                'unit_label'                => 'm¹ (meter lari)',
                'description'               => 'Pembuatan kabinet dapur custom presisi workshop Pratama dengan pilihan material tahan lembab, top table, dan fitting perlengkapan.',
                'base_price_eco'            => 2400000,
                'base_price_standard'       => 3200000,
                'base_price_premium'        => 4500000,
                'material_specs_eco'        => 'Plywood 15mm, finish HPL Taco standar solid/wood grain, engsel standar, handle aluminium U-profile.',
                'material_specs_standard'   => 'Plywood 18mm grade furniture, finish HPL Taco motif kayu bertekstur, engsel soft-close slow motion, rel laci double track full extension, edging PVC 2mm.',
                'material_specs_premium'    => 'Multiplek 18mm anti-rayap & tahan lembab, finish Cat Duco PU / HPL High Gloss Anti-Fingerprint, engsel Blum Clip-Top Blumotion, rel laci Blum Tandembox, aksen profil tersembunyi J-pull.',
                'design_supervision_fee'    => 200000,
                'design_fee_type'           => 'per_unit',
                'design_fee_default_active' => true,
                'sort_order'                => 1,
            ],
            [
                'slug'                      => 'bedroom',
                'category'                  => 'Residential',
                'name'                      => 'Master Bedroom / Bedroom Set',
                'unit'                      => 'm2',
                'unit_label'                => 'm² (meter persegi)',
                'description'               => 'Rancang bangun kamar tidur utama berkonsep tenang dan fungsional, mencakup dipan, backdrop headboard, dan lemari pakaian kustom.',
                'base_price_eco'            => 1800000,
                'base_price_standard'       => 2600000,
                'base_price_premium'        => 3800000,
                'material_specs_eco'        => 'Rangka Plywood 15mm, HPL standar motif kayu polos, kasur support platform, lemari pintu geser standar.',
                'material_specs_standard'   => 'Plywood 18mm, HPL Taco tekstur fabric/kayu, headboard cushion busa density tinggi, wardrobe full plafon dengan lampu sensor LED pintu.',
                'material_specs_premium'    => 'Multiplek 18mm grade A finish Duco PU kombinasi panel kisi-kisi kayu solid, headboard busa velvet/leather import, wardrobe pintu kaca aluminium tinted grey frame & aksen strip gold.',
                'design_supervision_fee'    => 180000,
                'design_fee_type'           => 'per_unit',
                'design_fee_default_active' => true,
                'sort_order'                => 2,
            ],
            [
                'slug'                      => 'full_house',
                'category'                  => 'Residential',
                'name'                      => 'Full Interior (Rumah / Apartemen)',
                'unit'                      => 'm2',
                'unit_label'                => 'm² (meter persegi)',
                'description'               => 'Paket fit-out interior menyeluruh satu unit hunian mulai dari area ruang tamu, ruang keluarga, kamar tidur, hingga dapur terintegrasi.',
                'base_price_eco'            => 2500000,
                'base_price_standard'       => 3500000,
                'base_price_premium'        => 5200000,
                'material_specs_eco'        => 'Fit-out furnitur esensial plywood 15mm, HPL Taco standar, cat interior Vinilex/Dulux Catylac, instalasi listrik dasar.',
                'material_specs_standard'   => 'Plywood 18mm finishing HPL motif premium, lantai SPC 4mm seluas ruang utama, plafon drop ceiling berlampu hangat, cat interior Dulux EasyClean.',
                'material_specs_premium'    => 'Multiplek 18mm grade A finish Duco kombinasi marmer sintetis/wood slat, lantai SPC 5mm click herringbone, sistem smart lighting switch, backdrop full wall custom.',
                'design_supervision_fee'    => 250000,
                'design_fee_type'           => 'per_unit',
                'design_fee_default_active' => true,
                'sort_order'                => 3,
            ],
            [
                'slug'                      => 'living_room',
                'category'                  => 'Residential',
                'name'                      => 'Living Room & Entertainment',
                'unit'                      => 'm2',
                'unit_label'                => 'm² (meter persegi)',
                'description'               => 'Ruang keluarga hangat dengan pusat hiburan backdrop TV, credenza gantung, dan partisi pembatas ruang estetis.',
                'base_price_eco'            => 1500000,
                'base_price_standard'       => 2200000,
                'base_price_premium'        => 3400000,
                'material_specs_eco'        => 'Credenza TV melayang plywood 15mm finish HPL polos, panel kabel tertutup sederhana.',
                'material_specs_standard'   => 'Backdrop TV panel wood slat kisi-kisi kombinasi marmer sintetis, credenza laci soft-close, hidden cable management.',
                'material_specs_premium'    => 'Full wall entertainment panel finish marmer porcelain slab besar, credenza aksen stainless brass gold, indirect lighting 3000K, partisi kisi-kisi pivot.',
                'design_supervision_fee'    => 150000,
                'design_fee_type'           => 'per_unit',
                'design_fee_default_active' => true,
                'sort_order'                => 4,
            ],
            [
                'slug'                      => 'fnb',
                'category'                  => 'Commercial',
                'name'                      => 'F&B / Café / Restoran',
                'unit'                      => 'm2',
                'unit_label'                => 'm² (meter persegi)',
                'description'               => 'Konsep interior komersial kuliner dengan alur sirkulasi pengunjung efisien, meja bar barista kokoh, dan estetika instagramable.',
                'base_price_eco'            => 3000000,
                'base_price_standard'       => 4200000,
                'base_price_premium'        => 6500000,
                'material_specs_eco'        => 'Material tahan banting HPL heavy-duty, finishing semen ekspos cat pelapis, meja kayu solid rubberwood finish doff.',
                'material_specs_standard'   => 'Kombinasi besi hollow hitam powder coating, kayu kamper/jati belanda olahan, bar counter top solid surface tahan noda kopi, pencahayaan spotlight warm.',
                'material_specs_premium'    => 'Custom stainless steel 304 food-grade area bar, top table marmer asli / terrazzo cor lokal, acoustic ceiling baffle, booth seating sofa bahan sintetis premium tahan abrasi.',
                'design_supervision_fee'    => 300000,
                'design_fee_type'           => 'per_unit',
                'design_fee_default_active' => true,
                'sort_order'                => 5,
            ],
            [
                'slug'                      => 'office',
                'category'                  => 'Commercial',
                'name'                      => 'Office Interior & Co-Working',
                'unit'                      => 'm2',
                'unit_label'                => 'm² (meter persegi)',
                'description'               => 'Interior ruang kerja produktif berkonsep open space, workstation modular ergonomis, dan ruang meeting representatif.',
                'base_price_eco'            => 2200000,
                'base_price_standard'       => 3200000,
                'base_price_premium'        => 4800000,
                'material_specs_eco'        => 'Partisi gypsum standar, meja workstation rangka besi finish powder coating, laci dorong susun 3.',
                'material_specs_standard'   => 'Karpet tile komersial tahan gesek roda kursi, workstation modular cable ducting tersembunyi, partisi kaca aluminium ruang rapat.',
                'material_specs_premium'    => 'Akustik dinding peredam suara motif geometris, smart board backdrop ruang rapat, meja direktur mewah multiplek Duco PU & kulit, kartu akses pintu kaca tempered.',
                'design_supervision_fee'    => 200000,
                'design_fee_type'           => 'per_unit',
                'design_fee_default_active' => true,
                'sort_order'                => 6,
            ],
        ];

        foreach ($services as $s) {
            EstimatorService::firstOrCreate(['slug' => $s['slug']], $s);
        }

        if (EstimatorAddon::count() === 0) {
            $kitchen = EstimatorService::where('slug', 'kitchen_set')->first();

            $addons = [
                [
                    'estimator_service_id' => $kitchen?->id,
                    'name'                 => 'Top Table Granit Alam / Solid Surface',
                    'description'          => 'Hapus centang jika Anda sudah memiliki meja cor dapur di lokasi.',
                    'price'                => 1350000,
                    'unit_type'            => 'per_unit',
                    'is_default_checked'   => true,
                    'sort_order'           => 1,
                ],
                [
                    'estimator_service_id' => $kitchen?->id,
                    'name'                 => 'Backsplash Keramik / Kaca Tempered',
                    'description'          => 'Pelapis dinding area masak antara kabinet atas dan bawah.',
                    'price'                => 650000,
                    'unit_type'            => 'per_unit',
                    'is_default_checked'   => false,
                    'sort_order'           => 2,
                ],
                [
                    'estimator_service_id' => $kitchen?->id,
                    'name'                 => 'Meja Island / Mini Bar Tambahan',
                    'description'          => 'Unit meja island mandiri dengan rak penyimpanan di bawahnya.',
                    'price'                => 4500000,
                    'unit_type'            => 'fixed',
                    'is_default_checked'   => false,
                    'sort_order'           => 3,
                ],
                [
                    'estimator_service_id' => null,
                    'name'                 => 'Ambient LED Strip & Warm Lighting',
                    'description'          => 'Pencahayaan LED tersembunyi (3000K) pada kabinet, backdrop, atau drop ceiling.',
                    'price'                => 1500000,
                    'unit_type'            => 'fixed',
                    'is_default_checked'   => false,
                    'sort_order'           => 4,
                ],
                [
                    'estimator_service_id' => null,
                    'name'                 => 'Pekerjaan Plafon Drop Ceiling Gypsum',
                    'description'          => 'Pembuatan drop ceiling gypsum baru + pengecatan standar interior.',
                    'price'                => 220000,
                    'unit_type'            => 'per_unit',
                    'is_default_checked'   => false,
                    'sort_order'           => 5,
                ],
                [
                    'estimator_service_id' => null,
                    'name'                 => 'Lantai SPC 4mm / Luxury Vinyl + Underlayer',
                    'description'          => 'Pemasangan pelapis lantai anti-rayap dan tahan air.',
                    'price'                => 250000,
                    'unit_type'            => 'per_unit',
                    'is_default_checked'   => false,
                    'sort_order'           => 6,
                ],
            ];

            foreach ($addons as $a) {
                EstimatorAddon::create($a);
            }
        }
    }
}
