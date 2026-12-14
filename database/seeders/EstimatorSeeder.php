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
                'slug'           => 'full_house',
                'category_group' => 'Interior Residential',
                'name'           => 'Full Interior (Rumah / Apartemen)',
                'unit'           => 'm2',
                'base_price_min' => 2500000,
                'base_price_max' => 5000000,
                'description'    => 'Paket interior menyeluruh mencakup ruang tamu, kamar tidur, dan area penyimpanan custom.',
                'sort_order'     => 1,
            ],
            [
                'slug'           => 'kitchen_set',
                'category_group' => 'Interior Residential',
                'name'           => 'Kitchen Set Custom (Kabinet Atas & Bawah)',
                'unit'           => 'm1',
                'base_price_min' => 2400000,
                'base_price_max' => 3800000,
                'description'    => 'Hitungan per meter lari (m¹) kabinet atas & bawah. Top table & backsplash dapat dipilih terpisah sebagai add-on.',
                'sort_order'     => 2,
            ],
            [
                'slug'           => 'bedroom',
                'category_group' => 'Interior Residential',
                'name'           => 'Master Bedroom / Bedroom Set',
                'unit'           => 'm2',
                'base_price_min' => 2000000,
                'base_price_max' => 4000000,
                'description'    => 'Wardrobe custom, bed frame, nakas, dan backdrop headboard.',
                'sort_order'     => 3,
            ],
            [
                'slug'           => 'living_room',
                'category_group' => 'Interior Residential',
                'name'           => 'Living Room & Entertainment',
                'unit'           => 'm2',
                'base_price_min' => 1500000,
                'base_price_max' => 3500000,
                'description'    => 'Backdrop TV, credenza gantung, wall panel kisi-kisi, dan tata cahaya.',
                'sort_order'     => 4,
            ],
            [
                'slug'           => 'fnb',
                'category_group' => 'Commercial & Retail',
                'name'           => 'F&B / Café / Restoran',
                'unit'           => 'm2',
                'base_price_min' => 4000000,
                'base_price_max' => 8000000,
                'description'    => 'Desain bar counter, area seating, lighting komersial, dan branding ruang.',
                'sort_order'     => 5,
            ],
            [
                'slug'           => 'office',
                'category_group' => 'Commercial & Retail',
                'name'           => 'Office Interior & Co-Working',
                'unit'           => 'm2',
                'base_price_min' => 3000000,
                'base_price_max' => 6000000,
                'description'    => 'Area resepsionis, ruang rapat, partisi kaca, dan workstation ergonomis.',
                'sort_order'     => 6,
            ],
            [
                'slug'           => 'booth',
                'category_group' => 'Commercial & Retail',
                'name'           => 'Booth Exhibition & Pop-up Store',
                'unit'           => 'm2',
                'base_price_min' => 5000000,
                'base_price_max' => 9000000,
                'description'    => 'Konstruksi booth pameran custom beserta sistem pencahayaan dan display.',
                'sort_order'     => 7,
            ],
            [
                'slug'           => 'exterior_house',
                'category_group' => 'Exterior & Fasad',
                'name'           => 'Fasad & Exterior Desain',
                'unit'           => 'm2',
                'base_price_min' => 1500000,
                'base_price_max' => 3000000,
                'description'    => 'Pembaruan tampak depan bangunan, kanopi, dan elemen kisi-kisi eksterior.',
                'sort_order'     => 8,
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
