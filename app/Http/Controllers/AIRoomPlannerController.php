<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AIRoomPlannerController extends Controller
{
    public function index()
    {
        $company = CompanyProfile::getInstance();

        $adminWa = '6282213641995';
        try {
            $digits = preg_replace('/[^0-9]/', '', $company->whatsapp ?? '');
            if (!empty($digits)) {
                $adminWa = str_starts_with($digits, '0') ? '62' . substr($digits, 1) : $digits;
            }
        } catch (\Throwable $e) {
            // fallback
        }

        return view('ai-room-planner', compact('company', 'adminWa'));
    }

    public function plan(Request $request)
    {
        set_time_limit(120);

        $validated = $request->validate([
            'room_type' => 'required|string|max:120',
            'length'    => 'nullable|numeric|min:0.5|max:150',
            'width'     => 'nullable|numeric|min:0.5|max:150',
            'area'      => 'required|numeric|min:1|max:2500',
            'style'     => 'nullable|string|max:120',
            'needs'     => 'nullable|string|max:1200',
            'lang'      => 'nullable|in:id,en',
        ]);

        $lang      = $validated['lang'] ?? 'id';
        $roomType  = trim($validated['room_type']);
        $length    = isset($validated['length']) ? (float) $validated['length'] : null;
        $width     = isset($validated['width']) ? (float) $validated['width'] : null;
        $area      = (float) $validated['area'];
        $style     = trim((string) ($validated['style'] ?? 'Warm Luxury Minimalist'));
        $needs     = trim((string) ($validated['needs'] ?? ''));

        // 1. Match real studio portfolio references from database
        $matchedPortfolios = $this->findMatchingPortfolios($roomType, $style, $needs);

        $portfolioContext = $matchedPortfolios->isNotEmpty()
            ? $matchedPortfolios->map(fn($p) => "- {$p['title']} (Ruang: {$p['room_type']}, Gaya: {$p['design_style']}, Tipe: {$p['project_type']})")->implode("\n")
            : '- Belum ada referensi spesifik; gunakan standar proyek residensial & komersial Pratama Design Studio.';

        // 2. Call 9Router LLM with Pratama Design Thinking prompt
        $planData = $this->requestAiPlan(
            $roomType,
            $length,
            $width,
            $area,
            $style,
            $needs,
            $lang,
            $portfolioContext
        );

        $source = '9router';
        if ($planData === null) {
            $planData = $this->buildLocalStudioPlan($roomType, $length, $width, $area, $style, $needs, $lang);
            $source = 'studio_fallback';
        }

        return response()->json([
            'status'             => 'success',
            'source'             => $source,
            'plan'               => $planData,
            'matched_portfolios' => $matchedPortfolios->values(),
        ]);
    }

    private function findMatchingPortfolios(string $roomType, string $style, string $needs)
    {
        try {
            $all = Portfolio::published()->with('category')->get();
            if ($all->isEmpty()) {
                return collect();
            }

            $roomTokens  = $this->tokenize($roomType);
            $styleTokens = $this->tokenize($style);
            $needTokens  = $this->tokenize($needs);

            $scored = $all->map(function (Portfolio $p) use ($roomTokens, $styleTokens, $needTokens) {
                $haystackRoom  = mb_strtolower(trim(($p->room_type ?? '') . ' ' . ($p->project_type ?? '') . ' ' . ($p->category?->name ?? '')));
                $haystackStyle = mb_strtolower(trim((string) ($p->design_style ?? '')));
                $haystackFull  = mb_strtolower(trim($p->title . ' ' . $haystackRoom . ' ' . $haystackStyle . ' ' . strip_tags((string) $p->description)));

                $score = 0;
                foreach ($roomTokens as $t) {
                    if (str_contains($haystackRoom, $t)) {
                        $score += 6;
                    } elseif (str_contains($haystackFull, $t)) {
                        $score += 3;
                    }
                }
                foreach ($styleTokens as $t) {
                    if (str_contains($haystackStyle, $t)) {
                        $score += 4;
                    } elseif (str_contains($haystackFull, $t)) {
                        $score += 2;
                    }
                }
                foreach ($needTokens as $t) {
                    if (str_contains($haystackFull, $t)) {
                        $score += 1;
                    }
                }

                return [
                    'score'        => $score,
                    'id'           => $p->id,
                    'title'        => $p->title,
                    'slug'         => $p->slug,
                    'url'          => route('portfolio.show', $p->slug),
                    'image_url'    => $p->image_url,
                    'room_type'    => $p->room_type ?: ($p->category?->name ?? 'Interior'),
                    'design_style' => $p->design_style ?: 'Studio Signature',
                    'project_type' => $p->project_type ?: 'Design & Build',
                    'location'     => $p->location ?: 'Jakarta',
                ];
            });

            return $scored->sortByDesc('score')->take(3)->values();
        } catch (\Throwable $e) {
            Log::warning('AI Room Planner portfolio match failed: ' . $e->getMessage());
            return collect();
        }
    }

    private function tokenize(string $text): array
    {
        $clean = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', mb_strtolower($text));
        $parts = preg_split('/\s+/', trim((string) $clean)) ?: [];
        $stop  = ['dan', 'yang', 'untuk', 'dengan', 'atau', 'the', 'and', 'for', 'with', 'room', 'ruang', 'ruangan', 'set'];

        return array_values(array_unique(array_filter($parts, function ($w) use ($stop) {
            return mb_strlen($w) >= 3 && !in_array($w, $stop, true);
        })));
    }

    private function requestAiPlan(
        string $roomType,
        ?float $length,
        ?float $width,
        float $area,
        string $style,
        string $needs,
        string $lang,
        string $portfolioContext
    ): ?array {
        $baseUrl     = rtrim(config('services.ninerouter.base_url', config('services.ai.base_url', 'http://192.168.1.3:20128/v1')), '/');
        $apiKey      = config('services.ninerouter.api_key', config('services.ai.api_key'));
        $model       = config('services.ninerouter.model', config('services.ai.model', 'pratama_ai'));
        $temperature = (float) config('services.ninerouter.temperature', config('services.ai.temperature', 0.35));

        $dimText = ($length && $width)
            ? "{$length}m x {$width}m (Luas {$area} m²)"
            : "Luas {$area} m²";

        $langInstruction = $lang === 'en'
            ? 'Write ALL JSON string values in natural, refined English.'
            : 'Tulis SELURUH nilai string JSON dalam Bahasa Indonesia yang profesional, hangat, dan elegan.';

        $systemPrompt = "Kamu adalah Principal Interior Designer di PT Pratama Berkah Utama (Pratama Design Studio).
Gunakan filosofi Design Thinking khas Pratama Design Studio:
1. Function & Circulation First: Pastikan alur gerak ergonomis (jalur sirkulasi min. 75-90 cm) sesuai dimensi ruangan nyata.
2. Warm Luxury & Timeless Aesthetic: Padukan warna hangat, pencahayaan indirect warm-white 3000K, dan tekstur alami (kayu, batu alam, kain linen).
3. Workshop Buildability: Rekomendasikan furnitur custom yang realistis diproduksi di workshop mandiri Pratama (Plywood/Multiplex 18mm Grade A, HPL Taco/Aica atau Duco, hardware soft-close).

REFERENSI PORTOFOLIO STUDIO YANG RELEVAN:
{$portfolioContext}

ATURAN OUTPUT:
- {$langInstruction}
- Balas HANYA dengan JSON murni (tanpa markdown ```json) dengan struktur persis:
{
  \"concept_title\": \"Judul konsep singkat & berkelas\",
  \"design_thinking_summary\": \"2-3 kalimat analisis design thinking sesuai dimensi dan kebutuhan ruang\",
  \"spatial_zones\": [
    {\"zone\": \"Nama Zona\", \"allocation\": \"Persentase/area\", \"recommendation\": \"Penjelasan penataan ruang\"}
  ],
  \"layout_tips\": [\"Tip ergonomi 1\", \"Tip pencahayaan/sirkulasi 2\", \"Tip storage 3\"],
  \"material_palette\": {
    \"primary\": \"Material & warna utama\",
    \"accent\": \"Material & warna aksen\",
    \"lighting\": \"Strategi pencahayaan\",
    \"flooring\": \"Rekomendasi lantai\"
  },
  \"furniture_checklist\": [
    {\"item\": \"Nama furnitur\", \"dimensions_hint\": \"Ukuran ideal\", \"placement\": \"Posisi penempatan\"}
  ],
  \"estimated_budget_note\": \"Saran singkat arah anggaran atau grade (Eco/Standar/Premium) untuk luas {$area} m²\"
}";

        $userPrompt = "Tipe Ruangan: {$roomType}
Dimensi: {$dimText}
Gaya Pilihan: {$style}
Kebutuhan Khusus Klien: " . ($needs !== '' ? $needs : 'Fungsional, rapi, nyaman untuk aktivitas harian');

        try {
            $req = Http::connectTimeout(5)->timeout(55);
            if (!empty($apiKey)) {
                $req = $req->withToken($apiKey);
            }

            $response = $req->post($baseUrl . '/chat/completions', [
                'model'       => $model,
                'messages'    => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user',   'content' => $userPrompt],
                ],
                'temperature'      => $temperature,
                'max_tokens'       => 2200,
                'stream'           => false,
                'reasoning_effort' => 'none',
            ]);

            if (!$response->successful()) {
                Log::warning('9Router AI Room Planner error: ' . $response->status());
                return null;
            }

            $rawBody   = preg_replace('/\s*data:\s*\[DONE\]\s*$/i', '', trim($response->body()));
            $data      = json_decode($clean = $rawBody, true) ?: $response->json();
            $content   = $data['choices'][0]['message']['content'] ?? '';
            $content   = preg_replace('/<think>.*?<\/think>/s', '', (string) $content);
            $content   = preg_replace('/^```json\s*|\s*```$/m', '', trim($content));
            $parsed    = json_decode($content, true);

            if (!is_array($parsed) || empty($parsed['concept_title']) || empty($parsed['spatial_zones'])) {
                return null;
            }

            return $parsed;
        } catch (\Throwable $e) {
            Log::warning('9Router AI Room Planner exception: ' . $e->getMessage());
            return null;
        }
    }

    private function buildLocalStudioPlan(
        string $roomType,
        ?float $length,
        ?float $width,
        float $area,
        string $style,
        string $needs,
        string $lang
    ): array {
        $dimLabel = ($length && $width) ? "{$length}m × {$width}m ({$area} m²)" : "{$area} m²";
        $isCompact = $area <= 14;
        $isEn = $lang === 'en';
        $lowerRoom = mb_strtolower($roomType);

        if (str_contains($lowerRoom, 'kitchen') || str_contains($lowerRoom, 'dapur')) {
            $zones = $isEn ? [
                ['zone' => 'Prep & Wet Zone (Sink)', 'allocation' => '~35% area', 'recommendation' => 'Place near plumbing & ventilation; leave 60cm landing counter beside the sink.'],
                ['zone' => 'Cooking Zone (Hob & Hood)', 'allocation' => '~35% area', 'recommendation' => 'Maintain minimum 80cm clearance from prep zone; install recessed cooker hood.'],
                ['zone' => 'Dry Storage & Pantry', 'allocation' => '~30% area', 'recommendation' => 'Full-height plywood 18mm tall cabinet for refrigerator & dry pantry organization.'],
            ] : [
                ['zone' => 'Zona Cuci & Persiapan (Wet Zone)', 'allocation' => '~35% area', 'recommendation' => 'Tempatkan dekat jalur pipa & ventilasi; sisakan area meja minimal 60 cm di samping sink.'],
                ['zone' => 'Zona Memasak (Cooking Zone)', 'allocation' => '~35% area', 'recommendation' => 'Jaga segitiga kerja ergonomis dengan jarak min. 80 cm dan gunakan cooker hood tersembunyi.'],
                ['zone' => 'Zona Penyimpanan & Pantry', 'allocation' => '~30% area', 'recommendation' => 'Kabinet tinggi full plafon bahan Plywood 18mm untuk kulkas tanam dan penyimpanan kering.'],
            ];
            $furniture = $isEn ? [
                ['item' => 'Upper & Lower Custom Cabinets', 'dimensions_hint' => 'Depth 60cm (lower) / 35cm (upper)', 'placement' => 'Along primary wall'],
                ['item' => 'Granite / Solid Surface Top Table', 'dimensions_hint' => 'Thickness 2-4cm', 'placement' => 'Seamless across lower cabinets'],
                ['item' => 'Tall Pantry / Appliance Tower', 'dimensions_hint' => '60cm × 60cm × 240cm', 'placement' => 'Corner / end of run'],
            ] : [
                ['item' => 'Kabinet Atas & Bawah Custom', 'dimensions_hint' => 'Kedalaman 60cm (bawah) / 35cm (atas)', 'placement' => 'Menyusuri dinding utama'],
                ['item' => 'Top Table Granit / Solid Surface', 'dimensions_hint' => 'Tebal 2–4 cm anti-noda', 'placement' => 'Menyatu di atas kabinet bawah'],
                ['item' => 'Lemari Pantry & Tower Kulkas', 'dimensions_hint' => '60cm × 60cm × 240cm', 'placement' => 'Sudut ujung jalur dapur'],
            ];
        } elseif (str_contains($lowerRoom, 'bed') || str_contains($lowerRoom, 'kamar')) {
            $zones = $isEn ? [
                ['zone' => 'Rest & Focal Zone', 'allocation' => '~50% area', 'recommendation' => 'Center bed against solid wall with textured headboard and 75cm walking clearance on sides.'],
                ['zone' => 'Wardrobe & Dressing Zone', 'allocation' => '~30% area', 'recommendation' => $isCompact ? 'Use sliding-door full-height wardrobe to save swing clearance.' : 'Full-height hinged wardrobe with integrated vanity table.'],
                ['zone' => 'Circulation & Ambient Corner', 'allocation' => '~20% area', 'recommendation' => 'Keep window path unobstructed for natural daylight and calm morning flow.'],
            ] : [
                ['zone' => 'Zona Istirahat & Focal Point', 'allocation' => '~50% area', 'recommendation' => 'Posisikan tempat tidur menempel dinding solid dengan headboard empuk dan jarak jalan min. 75 cm.'],
                ['zone' => 'Zona Wardrobe & Rias', 'allocation' => '~30% area', 'recommendation' => $isCompact ? 'Gunakan lemari pintu geser (sliding) full plafon agar hemat ruang gerak.' : 'Wardrobe full plafon menyatu dengan meja rias minimalis.'],
                ['zone' => 'Jalur Sirkulasi & Cahaya Alami', 'allocation' => '~20% area', 'recommendation' => 'Pastikan akses menuju jendela bebas hambatan agar pencahayaan alami maksimal.'],
            ];
            $furniture = $isEn ? [
                ['item' => 'Custom Bed Frame & Headboard', 'dimensions_hint' => '160×200cm or 180×200cm', 'placement' => 'Centered on main wall'],
                ['item' => 'Full-Ceiling Custom Wardrobe', 'dimensions_hint' => 'Depth 60cm × Height 240-280cm', 'placement' => 'Side wall near entrance'],
                ['item' => 'Floating Nightstands & Vanity', 'dimensions_hint' => '45×40cm / 90×45cm', 'placement' => 'Flanking bed & near window'],
            ] : [
                ['item' => 'Rangka Tempat Tidur & Headboard', 'dimensions_hint' => '160×200cm atau 180×200cm', 'placement' => 'Tengah dinding utama'],
                ['item' => 'Wardrobe Custom Full Plafon', 'dimensions_hint' => 'Dalam 60cm × Tinggi 240–280cm', 'placement' => 'Dinding sisi pintu masuk'],
                ['item' => 'Nakas Gantung & Meja Rias', 'dimensions_hint' => '45×40cm & 90×45cm', 'placement' => 'Sisi kanan-kiri kasur & dekat jendela'],
            ];
        } else {
            $zones = $isEn ? [
                ['zone' => 'Primary Activity & Focal Zone', 'allocation' => '~50% area', 'recommendation' => 'Anchor seating or main work desk facing the focal wall with balanced sightlines.'],
                ['zone' => 'Storage & Display Backdrop', 'allocation' => '~25% area', 'recommendation' => 'Custom wall-mounted credenza or fluted wood paneling with concealed storage.'],
                ['zone' => 'Circulation Pathway', 'allocation' => '~25% area', 'recommendation' => 'Maintain unobstructed 85–90cm primary pathway connecting entrances.'],
            ] : [
                ['zone' => 'Zona Aktivitas Utama & Focal Wall', 'allocation' => '~50% area', 'recommendation' => 'Pusatkan area duduk atau meja utama menghadap dinding aksen dengan proporsi seimbang.'],
                ['zone' => 'Zona Penyimpanan & Panel Dinding', 'allocation' => '~25% area', 'recommendation' => 'Kabinet credenza atau kisi-kisi kayu custom dengan ruang simpan tertutup agar tetap rapi.'],
                ['zone' => 'Jalur Sirkulasi Utama', 'allocation' => '~25% area', 'recommendation' => 'Pertahankan jalur jalan 85–90 cm tanpa hambatan dari pintu masuk ke area inti.'],
            ];
            $furniture = $isEn ? [
                ['item' => 'Custom Backdrop / Feature Wall', 'dimensions_hint' => 'Width tailored to room wall', 'placement' => 'Main focal wall'],
                ['item' => 'Primary Seating / Work Table', 'dimensions_hint' => 'Scaled to ' . ($isCompact ? 'compact' : 'generous') . ' footprint', 'placement' => 'Center of activity zone'],
                ['item' => 'Built-in Credenza / Storage', 'dimensions_hint' => 'Depth 40–45cm', 'placement' => 'Along secondary wall'],
            ] : [
                ['item' => 'Panel Dinding / Backdrop Custom', 'dimensions_hint' => 'Menyesuaikan lebar dinding utama', 'placement' => 'Dinding focal utama'],
                ['item' => 'Sofa / Meja Utama Proporsional', 'dimensions_hint' => $isCompact ? 'Skala ramping (compact)' : 'Skala penuh (generous)', 'placement' => 'Tengah zona aktivitas'],
                ['item' => 'Credenza / Kabinet Penyimpanan', 'dimensions_hint' => 'Kedalaman 40–45cm', 'placement' => 'Sepanjang dinding pendukung'],
            ];
        }

        return [
            'concept_title' => $isEn
                ? "{$style} {$roomType} — Ergonomic Studio Concept"
                : "Konsep {$roomType} {$style} — Ergonomis & Warm Luxury",
            'design_thinking_summary' => $isEn
                ? "For your {$dimLabel} {$roomType}, Pratama's Design Thinking prioritizes unobstructed circulation before placing custom millwork. Using {$style} proportions, built-in Plywood 18mm cabinetry maximizes storage while preserving an airy, warm-luxury atmosphere."
                : "Untuk {$roomType} seluas {$dimLabel}, pendekatan Design Thinking Pratama memprioritaskan kelancaran sirkulasi gerak sebelum menempatkan furnitur. Dengan karakter {$style}, kabinet built-in Plywood 18mm memaksimalkan penyimpanan tanpa membuat ruangan terasa sempit." . ($needs !== '' ? " Penataan ini juga mengakomodasi kebutuhan khusus: " . Str::limit($needs, 120) . "." : ''),
            'spatial_zones' => $zones,
            'layout_tips' => $isEn ? [
                'Keep primary circulation paths at least 80 cm wide so daily movement feels effortless.',
                'Layer ambient 3000K indirect LED strips with warm task lighting to add depth without glare.',
                'Use full-ceiling custom cabinetry to eliminate dust gaps and visually heighten the room.',
            ] : [
                'Pertahankan jalur sirkulasi utama minimal 80 cm agar aktivitas harian terasa lega dan nyaman.',
                'Kombinasikan pencahayaan indirect LED 3000K (warm white) dengan lampu fokus untuk kesan mewah.',
                'Gunakan lemari/kabinet custom full plafon agar bebas debu di bagian atas sekaligus memberi ilusi plafon lebih tinggi.',
            ],
            'material_palette' => $isEn ? [
                'primary'  => 'Warm Oak / Walnut HPL on 18mm Grade-A Plywood',
                'accent'   => 'Matte Warm Beige / Brushed Brass & Fluted Wood',
                'lighting' => '3000K Warm White Indirect LED + Recessed Downlight',
                'flooring' => 'SPC 4mm Wood Grain or Matte Homogeneous Tile',
            ] : [
                'primary'  => 'Plywood 18mm Grade A finishing HPL Warm Oak / Walnut',
                'accent'   => 'Matte Warm Beige, Brushed Brass & Kisi-kisi Kayu',
                'lighting' => 'Indirect LED Strip 3000K Warm White + Downlight',
                'flooring' => 'SPC 4mm motif kayu atau Granit Tile Matte',
            ],
            'furniture_checklist' => $furniture,
            'estimated_budget_note' => $isEn
                ? "For {$area} m², we recommend Standar or Premium workshop grade. Continue to our Cost Estimator to simulate exact pricing."
                : "Untuk luas {$area} m², direkomendasikan grade Standar atau Premium workshop Pratama. Lanjutkan ke menu Cost Estimator untuk simulasi biaya.",
        ];
    }
}
