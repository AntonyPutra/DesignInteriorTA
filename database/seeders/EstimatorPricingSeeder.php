<?php

namespace Database\Seeders;

use App\Models\EstimatorComponent;
use App\Models\EstimatorService;
use Illuminate\Database\Seeder;

class EstimatorPricingSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Kitchen Set Custom (Satuan: meter lari / m1) - Studi Kasus SOW
        $kitchen = EstimatorService::updateOrCreate(
            ['slug' => 'kitchen_set'],
            [
                'name'                      => 'Kitchen Set Custom',
                'category'                  => 'Residential',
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
                'is_active'                 => true,
                'sort_order'                => 1,
            ]
        );

        // Komponen Kustomisasi Kitchen Set (Add-on & Pengurang Item)
        $kitchenComponents = [
            [
                'name'        => 'Kabinet Bawah (Lower Cabinet)',
                'code'        => 'lower_cabinet',
                'type'        => 'base_component',
                'price'       => 0, // Sudah termasuk di tarif dasar
                'price_type'  => 'flat',
                'is_default'  => true,
                'description' => 'Kabinet bawah standar termasuk sekat piring dan ruang sink.',
                'sort_order'  => 1,
            ],
            [
                'name'        => 'Kabinet Atas (Upper Cabinet)',
                'code'        => 'upper_cabinet',
                'type'        => 'base_component',
                'price'       => 0, // Sudah termasuk di paket standar
                'price_type'  => 'flat',
                'is_default'  => true,
                'description' => 'Kabinet atas gantung standar tinggi 80cm pintu swing.',
                'sort_order'  => 2,
            ],
            [
                'name'        => 'Top Table Solid Surface / Granit Sintetis',
                'code'        => 'top_table_solid_surface',
                'type'        => 'addon',
                'price'       => 1200000,
                'price_type'  => 'per_unit',
                'is_default'  => true,
                'description' => 'Permukaan meja dapur higienis tanpa sambungan kasat mata, tahan panas & goresan wajar.',
                'sort_order'  => 3,
            ],
            [
                'name'        => 'Backsplash Keramik Subway / Homogenous Tile',
                'code'        => 'backsplash_tile',
                'type'        => 'addon',
                'price'       => 450000,
                'price_type'  => 'per_unit',
                'is_default'  => false,
                'description' => 'Dinding pelindung cipratan minyak & air di antara kabinet atas dan bawah.',
                'sort_order'  => 4,
            ],
            [
                'name'        => 'Hidden LED Strip Warm White 3000K & Sensor',
                'code'        => 'hidden_led_strip',
                'type'        => 'addon',
                'price'       => 250000,
                'price_type'  => 'per_unit',
                'is_default'  => false,
                'description' => 'Pencahayaan ambience hangat di bawah kabinet gantung untuk kenyamanan memasak.',
                'sort_order'  => 5,
            ],
            [
                'name'        => 'Aksesoris Rak Piring & Sendok Stainless Anti-Karat',
                'code'        => 'stainless_rack_accessory',
                'type'        => 'addon',
                'price'       => 650000,
                'price_type'  => 'flat',
                'is_default'  => false,
                'description' => 'Set rak tarik piring stainless 304 dan wadah sendok garpu tertata rapi.',
                'sort_order'  => 6,
            ],
            [
                'name'        => 'Opsi Tanpa Kabinet Atas (Pengurang Item / Open Shelf Only)',
                'code'        => 'deduct_upper_cabinet',
                'type'        => 'deduction',
                'price'       => -1000000,
                'price_type'  => 'per_unit',
                'is_default'  => false,
                'description' => 'Pengurangan biaya jika desain Anda hanya membutuhkan meja bawah tanpa kabinet gantung.',
                'sort_order'  => 7,
            ],
        ];

        foreach ($kitchenComponents as $comp) {
            EstimatorComponent::updateOrCreate(
                ['estimator_service_id' => $kitchen->id, 'code' => $comp['code']],
                array_merge($comp, ['estimator_service_id' => $kitchen->id, 'is_active' => true])
            );
        }

        // 2. Master Bedroom / Bedroom Set (Satuan: meter persegi / m2)
        $bedroom = EstimatorService::updateOrCreate(
            ['slug' => 'bedroom'],
            [
                'name'                      => 'Master Bedroom / Bedroom Set',
                'category'                  => 'Residential',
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
                'is_active'                 => true,
                'sort_order'                => 2,
            ]
        );

        $bedroomComponents = [
            [
                'name'        => 'Custom Wardrobe Full Plafon (Pintu Geser / Swing)',
                'code'        => 'wardrobe_full_height',
                'type'        => 'addon',
                'price'       => 2200000,
                'price_type'  => 'per_unit',
                'is_default'  => true,
                'description' => 'Lemari pakaian tertutup rapat hingga plafon untuk penyimpanan maksimal.',
                'sort_order'  => 1,
            ],
            [
                'name'        => 'Bed Headboard Wood Slat & Ambient Light',
                'code'        => 'bed_headboard_panel',
                'type'        => 'addon',
                'price'       => 3500000,
                'price_type'  => 'flat',
                'is_default'  => true,
                'description' => 'Panel dinding belakang kasur dengan aksen kayu bergaris dan lampu redup nyaman.',
                'sort_order'  => 2,
            ],
            [
                'name'        => 'Meja Rias & Cermin LED Vanity Touch Sensor',
                'code'        => 'vanity_table_mirror',
                'type'        => 'addon',
                'price'       => 2200000,
                'price_type'  => 'flat',
                'is_default'  => false,
                'description' => 'Meja rias compact laci melayang dan cermin bulat berlampu LED 3 warna.',
                'sort_order'  => 3,
            ],
            [
                'name'        => 'Lantai SPC 4mm & Underlayer Foam Anti-Lembab',
                'code'        => 'bedroom_spc_flooring',
                'type'        => 'addon',
                'price'       => 220000,
                'price_type'  => 'per_unit',
                'is_default'  => false,
                'description' => 'Lantai vinyl SPC motif kayu natural tahan air dan nyaman dipijak.',
                'sort_order'  => 4,
            ],
        ];

        foreach ($bedroomComponents as $comp) {
            EstimatorComponent::updateOrCreate(
                ['estimator_service_id' => $bedroom->id, 'code' => $comp['code']],
                array_merge($comp, ['estimator_service_id' => $bedroom->id, 'is_active' => true])
            );
        }

        // 3. Full Interior (Rumah / Apartemen) (Satuan: meter persegi / m2)
        $fullHouse = EstimatorService::updateOrCreate(
            ['slug' => 'full_house'],
            [
                'name'                      => 'Full Interior (Rumah / Apartemen)',
                'category'                  => 'Residential',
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
                'is_active'                 => true,
                'sort_order'                => 3,
            ]
        );

        $fullHouseComponents = [
            [
                'name'        => 'Lantai SPC 5mm Click System & Underlayer',
                'code'        => 'full_spc_flooring',
                'type'        => 'addon',
                'price'       => 260000,
                'price_type'  => 'per_unit',
                'is_default'  => true,
                'description' => 'Lantai SPC seluruh area ruangan dengan tampilan seamless dan tahan gores.',
                'sort_order'  => 1,
            ],
            [
                'name'        => 'Plafon Drop Ceiling & Hidden Ambient LED Strip',
                'code'        => 'drop_ceiling_led',
                'type'        => 'addon',
                'price'       => 210000,
                'price_type'  => 'per_unit',
                'is_default'  => false,
                'description' => 'Aksen plafon bertingkat dengan bias cahaya hangat elegan.',
                'sort_order'  => 2,
            ],
            [
                'name'        => 'Wall Moulding / Wood Slat Panel Dinding',
                'code'        => 'wall_treatment_panel',
                'type'        => 'addon',
                'price'       => 320000,
                'price_type'  => 'per_unit',
                'is_default'  => false,
                'description' => 'Aksen profil moulding klasik modern atau bilah kayu di area ruang keluarga.',
                'sort_order'  => 3,
            ],
        ];

        foreach ($fullHouseComponents as $comp) {
            EstimatorComponent::updateOrCreate(
                ['estimator_service_id' => $fullHouse->id, 'code' => $comp['code']],
                array_merge($comp, ['estimator_service_id' => $fullHouse->id, 'is_active' => true])
            );
        }

        // 4. Living Room & Entertainment (Satuan: meter persegi / m2)
        $living = EstimatorService::updateOrCreate(
            ['slug' => 'living_room'],
            [
                'name'                      => 'Living Room & Entertainment',
                'category'                  => 'Residential',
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
                'is_active'                 => true,
                'sort_order'                => 4,
            ]
        );

        $livingComponents = [
            [
                'name'        => 'Backdrop TV Panel Wood Slat & Credenza Melayang',
                'code'        => 'tv_backdrop_credenza',
                'type'        => 'addon',
                'price'       => 4500000,
                'price_type'  => 'flat',
                'is_default'  => true,
                'description' => 'Focal point ruang keluarga dengan panel kayu bertekstur dan credenza gantung rapi.',
                'sort_order'  => 1,
            ],
            [
                'name'        => 'Partisi Kisi-Kisi Penyekat Ruang (Foyer / Tangga)',
                'code'        => 'wood_slat_partition',
                'type'        => 'addon',
                'price'       => 1200000,
                'price_type'  => 'per_unit',
                'is_default'  => false,
                'description' => 'Pembatas visual ruangan tanpa mengurangi aliran udara dan cahaya alami.',
                'sort_order'  => 2,
            ],
        ];

        foreach ($livingComponents as $comp) {
            EstimatorComponent::updateOrCreate(
                ['estimator_service_id' => $living->id, 'code' => $comp['code']],
                array_merge($comp, ['estimator_service_id' => $living->id, 'is_active' => true])
            );
        }

        // 5. Commercial (F&B / Café / Restoran) (Satuan: meter persegi / m2)
        $fnb = EstimatorService::updateOrCreate(
            ['slug' => 'fnb'],
            [
                'name'                      => 'F&B / Café / Restoran',
                'category'                  => 'Commercial',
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
                'is_active'                 => true,
                'sort_order'                => 5,
            ]
        );

        $fnbComponents = [
            [
                'name'        => 'Bar Counter & Cashier Island Set',
                'code'        => 'bar_counter_island',
                'type'        => 'addon',
                'price'       => 4500000,
                'price_type'  => 'flat',
                'is_default'  => true,
                'description' => 'Meja barista dan kasir kokoh dengan rak penyimpanan gelas dan sirkulasi kabel mesin kopi.',
                'sort_order'  => 1,
            ],
            [
                'name'        => 'Custom Built-in Sofa Booth Seating',
                'code'        => 'sofa_booth_seating',
                'type'        => 'addon',
                'price'       => 1500000,
                'price_type'  => 'per_unit',
                'is_default'  => false,
                'description' => 'Tempat duduk sofa dinding busa empuk tahan noda untuk memaksimalkan kapasitas tempat duduk.',
                'sort_order'  => 2,
            ],
        ];

        foreach ($fnbComponents as $comp) {
            EstimatorComponent::updateOrCreate(
                ['estimator_service_id' => $fnb->id, 'code' => $comp['code']],
                array_merge($comp, ['estimator_service_id' => $fnb->id, 'is_active' => true])
            );
        }

        // 6. Office Interior & Co-Working (Satuan: meter persegi / m2)
        $office = EstimatorService::updateOrCreate(
            ['slug' => 'office'],
            [
                'name'                      => 'Office Interior & Co-Working',
                'category'                  => 'Commercial',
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
                'is_active'                 => true,
                'sort_order'                => 6,
            ]
        );

        $officeComponents = [
            [
                'name'        => 'Workstation Modular Hub (4 Pax & Cable Tray)',
                'code'        => 'workstation_hub_4pax',
                'type'        => 'addon',
                'price'       => 6800000,
                'price_type'  => 'flat',
                'is_default'  => false,
                'description' => 'Meja kerja cluster 4 orang lengkap dengan partisi privasi dan jalur stopkontak rapi.',
                'sort_order'  => 1,
            ],
            [
                'name'        => 'Partisi Kaca Tempered & Soundproof Ruang Rapat',
                'code'        => 'glass_meeting_partition',
                'type'        => 'addon',
                'price'       => 1100000,
                'price_type'  => 'per_unit',
                'is_default'  => false,
                'description' => 'Dinding kaca elegan untuk memisahkan ruang rapat dari ruang kerja utama.',
                'sort_order'  => 2,
            ],
        ];

        foreach ($officeComponents as $comp) {
            EstimatorComponent::updateOrCreate(
                ['estimator_service_id' => $office->id, 'code' => $comp['code']],
                array_merge($comp, ['estimator_service_id' => $office->id, 'is_active' => true])
            );
        }
    }
}
