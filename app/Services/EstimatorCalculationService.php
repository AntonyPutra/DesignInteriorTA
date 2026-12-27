<?php

namespace App\Services;

use App\Models\EstimatorComponent;
use App\Models\EstimatorService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EstimatorCalculationService
{
    /**
     * Teks Disclaimer Resmi Dokumen SOW Pratama Design Studio (Lampiran A).
     */
    public const OFFICIAL_DISCLAIMER = "Angka yang ditampilkan merupakan perkiraan awal (estimasi kasar) berdasarkan standar dimensi dan tingkatan spesifikasi material yang Anda pilih, sehingga bukan merupakan harga final yang mengikat. Nilai proyek riil dapat berubah menyesuaikan kondisi eksisting di lapangan, detail material, serta perhitungan Bill of Quantity (BoQ) setelah dilakukan survei lokasi oleh tim Pratama Design Studio.";

    /**
     * Label resmi grade material.
     */
    public const GRADE_LABELS = [
        'eco'      => 'Eco',
        'standard' => 'Standar',
        'premium'  => 'Premium',
    ];

    /**
     * Hitung estimasi secara deterministik & konsisten berdasarkan rumus SOW:
     * Total Estimasi = (Dimensi * Harga Dasar Grade) + sum(Add-on Terpilih) + Biaya Desain/Supervisi (Opsional)
     */
    public function calculate(
        EstimatorService $service,
        float $dimension,
        string $grade = 'standard',
        array $selectedComponentIds = [],
        bool $includeDesignFee = true,
        ?string $aiNotes = null
    ): array {
        $dimension = max(0.5, round($dimension, 2));
        $normalizedGrade = in_array(strtolower($grade), ['eco', 'premium']) ? strtolower($grade) : 'standard';

        // 1. Harga Dasar Grade
        $basePricePerUnit = $service->getBasePriceForGrade($normalizedGrade);
        $baseCost = (int) round($dimension * $basePricePerUnit);

        // 2. Evaluasi Komponen / Add-on Terpilih
        $components = $service->components()->active()->get();
        $selectedBreakdown = [];
        $selectedNames = [];

        foreach ($components as $comp) {
            // Komponen terpilih bila ID atau kodenya ada di array pilihan, atau jika is_default dan array kosong
            $isSelected = in_array($comp->id, $selectedComponentIds) || 
                          in_array($comp->code, $selectedComponentIds);

            if ($isSelected) {
                $amount = $comp->calculateAmount($dimension, $baseCost);
                $selectedBreakdown[] = [
                    'id'          => $comp->id,
                    'code'        => $comp->code,
                    'name'        => $comp->name,
                    'type'        => $comp->type,
                    'price'       => $comp->price,
                    'price_type'  => $comp->price_type,
                    'amount'      => $amount,
                    'description' => $comp->description,
                ];
                $selectedNames[] = $comp->name . ($amount !== 0 ? ' (' . ($amount > 0 ? '+' : '') . 'Rp ' . number_format($amount, 0, ',', '.') . ')' : '');
            }
        }

        $sumAddons = (int) array_sum(array_column($selectedBreakdown, 'amount'));

        // 3. Biaya Desain & Supervisi (Opsional)
        $designFee = 0;
        if ($includeDesignFee) {
            $designFee = match ($service->design_fee_type) {
                'per_unit'   => (int) round($dimension * $service->design_supervision_fee),
                'percentage' => (int) round(($service->design_supervision_fee / 100) * $baseCost),
                default      => (int) $service->design_supervision_fee, // flat
            };
        }

        // 4. Total Estimasi & Rentang Estimasi Awal
        $grandTotal = max(0, $baseCost + $sumAddons + $designFee);
        $rangeMin = (int) (round(($grandTotal * 0.95) / 50000) * 50000);
        $rangeMax = (int) (round(($grandTotal * 1.10) / 50000) * 50000);

        // 5. Rincian Spesifikasi Material Grade
        $materialSpecs = $service->getMaterialSpecsForGrade($normalizedGrade);

        // 6. Format Kustomisasi untuk Lampiran B
        $customizationSummary = count($selectedNames) > 0 
            ? implode(', ', $selectedNames) 
            : 'Standar Tanpa Add-on';

        // 7. Format WhatsApp Sesuai Lampiran B
        $gradeLabel = self::GRADE_LABELS[$normalizedGrade] ?? 'Standar';
        $unitDisplay = $service->unit === 'm1' ? 'm¹' : 'm²';
        $designStatus = $includeDesignFee ? 'Termasuk' : 'Tidak Termasuk';

        $waMessage = $this->formatWhatsAppMessage(
            serviceName: $service->name,
            dimensionFormatted: number_format($dimension, 1, ',', '.'),
            unitDisplay: $unitDisplay,
            gradeLabel: $gradeLabel,
            customizationSummary: $customizationSummary,
            designStatus: $designStatus,
            grandTotal: $grandTotal,
            rangeMin: $rangeMin,
            rangeMax: $rangeMax,
            shareUrl: $this->buildShareUrl($service->slug, $dimension, $normalizedGrade, array_column($selectedBreakdown, 'id'), $includeDesignFee)
        );

        return [
            'service' => [
                'id'          => $service->id,
                'name'        => $service->name,
                'slug'        => $service->slug,
                'category'    => $service->category,
                'unit'        => $service->unit,
                'unit_label'  => $service->unit_label,
            ],
            'parameters' => [
                'dimension'          => $dimension,
                'grade'              => $normalizedGrade,
                'grade_label'        => $gradeLabel,
                'include_design_fee' => $includeDesignFee,
                'material_specs'     => $materialSpecs,
            ],
            'breakdown' => [
                'base_price_per_unit' => $basePricePerUnit,
                'base_cost'           => $baseCost,
                'addons'              => $selectedBreakdown,
                'sum_addons'          => $sumAddons,
                'design_fee'          => $designFee,
                'grand_total'         => $grandTotal,
                'range_min'           => $rangeMin,
                'range_max'           => $rangeMax,
            ],
            'disclaimer'   => self::OFFICIAL_DISCLAIMER,
            'wa_message'   => $waMessage,
            'share_url'    => $this->buildShareUrl($service->slug, $dimension, $normalizedGrade, array_column($selectedBreakdown, 'id'), $includeDesignFee),
            'ai_notes'     => $aiNotes,
        ];
    }

    /**
     * Parse kebutuhan natural language user dengan AI (9Router) untuk menyarankan parameter,
     * kemudian hitung hasilnya secara deterministik dari database tarif resmi.
     */
    public function parsePromptAndCalculate(string $userPrompt): array
    {
        $services = EstimatorService::active()->with('components')->get();
        $fallbackService = $services->firstWhere('slug', 'kitchen_set') ?? $services->first();

        // 1. Kirim prompt ke 9Router untuk ekstraksi intent terstruktur
        $extracted = $this->callRouterForIntent($userPrompt, $services);

        // 2. Cari service yang cocok
        $matchedService = $services->firstWhere('slug', $extracted['service_slug'])
            ?? $services->first(fn($s) => str_contains(strtolower($s->name), strtolower($extracted['service_slug'])))
            ?? $fallbackService;

        $dimension = (float) ($extracted['dimension'] ?? 3.0);
        if ($dimension <= 0) {
            $dimension = $matchedService->unit === 'm1' ? 3.0 : 18.0;
        }

        $grade = $extracted['grade'] ?? 'standard';
        $includeDesignFee = (bool) ($extracted['include_design_fee'] ?? true);

        // Ambil komponen yang direkomendasikan AI (cocokkan kode / nama)
        $selectedComponentIds = [];
        $recommendedCodes = (array) ($extracted['selected_addon_codes'] ?? []);

        foreach ($matchedService->components as $comp) {
            if ($comp->is_default || in_array($comp->code, $recommendedCodes) || in_array($comp->id, $recommendedCodes)) {
                $selectedComponentIds[] = $comp->id;
            } else {
                foreach ($recommendedCodes as $code) {
                    if (str_contains(strtolower($comp->name), strtolower($code))) {
                        $selectedComponentIds[] = $comp->id;
                        break;
                    }
                }
            }
        }

        // 3. Eksekusi Perhitungan Deterministik SOW
        return $this->calculate(
            service: $matchedService,
            dimension: $dimension,
            grade: $grade,
            selectedComponentIds: array_unique($selectedComponentIds),
            includeDesignFee: $includeDesignFee,
            aiNotes: $extracted['ai_notes'] ?? null
        );
    }

    /**
     * Panggil 9Router (OpenAI-compatible) untuk ekstraksi parameter intent.
     */
    protected function callRouterForIntent(string $prompt, Collection $services): array
    {
        $baseUrl = rtrim(config('services.ninerouter.base_url', config('services.ai.base_url', 'http://192.168.1.3:20128/v1')), '/');
        $apiKey  = config('services.ninerouter.api_key', config('services.ai.api_key'));
        $model   = config('services.ninerouter.model', config('services.ai.model', 'pratama_ai'));

        $serviceCatalog = $services->map(function ($s) {
            $addons = $s->components->pluck('code')->filter()->implode(', ');
            return "- slug: '{$s->slug}', nama: '{$s->name}', satuan: '{$s->unit}', kode_addon: [{$addons}]";
        })->implode("\n");

        $systemPrompt = "Kamu adalah sistem ekstraksi parameter estimasi interior Pratama Design Studio.
Tugasmu adalah membaca teks kebutuhan klien dan mengekstrak parameter estimasi ke format JSON terstruktur.

DAFTAR LAYANAN TERSEDIA:
{$serviceCatalog}

PILIHAN GRADE: 'eco', 'standard', 'premium' (default 'standard' jika tidak disebutkan).

ATURAN EKSTRAKSI:
1. Kembalikan HANYA format JSON valid tanpa markdown, tanpa teks pembuka/penutup.
2. 'dimension': angka float perkiraan luas/panjang (misal 3.5 untuk meter lari atau 20 untuk m2).
3. 'service_slug': pilih slug yang paling cocok dari daftar layanan di atas.
4. 'grade': 'eco' | 'standard' | 'premium'.
5. 'selected_addon_codes': array kode addon yang diinginkan user dari daftar kode_addon.
6. 'include_design_fee': boolean (true/false).
7. 'ai_notes': ringkasan 1-2 kalimat rekomendasi arsitektural untuk klien.

Format JSON:
{
  \"service_slug\": \"kitchen_set\",
  \"dimension\": 3.5,
  \"grade\": \"standard\",
  \"selected_addon_codes\": [\"top_table_solid_surface\", \"hidden_led_strip\"],
  \"include_design_fee\": true,
  \"ai_notes\": \"Rekomendasi kitchen set 3.5 meter lari grade standar dengan top table solid surface dan aksen LED.\"
}";

        try {
            $req = Http::connectTimeout(3)->timeout(8);
            if (!empty($apiKey)) {
                $req = $req->withToken($apiKey);
            }

            $response = $req->post($baseUrl . '/chat/completions', [
                'model'       => $model,
                'messages'    => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user',   'content' => $prompt],
                ],
                'temperature' => 0.2,
            ]);

            if ($response->successful()) {
                $rawContent = $response->json('choices.0.message.content', '');
                // Bersihkan tag <think>...</think>
                $cleaned = preg_replace('/<think>.*?<\/think>/is', '', $rawContent);
                // Bersihkan markdown code block
                $cleaned = preg_replace('/```(?:json)?\s*(.*?)\s*```/is', '$1', $cleaned);
                $cleaned = trim($cleaned);

                $decoded = json_decode($cleaned, true);
                if (is_array($decoded) && !empty($decoded['service_slug'])) {
                    return $decoded;
                }
            }
        } catch (\Throwable $e) {
            Log::warning('9Router Estimator Intent Extraction Failed: ' . $e->getMessage());
        }

        // Fallback cerdas berbasis heuristik regex kata kunci
        return $this->heuristicFallback($prompt, $services);
    }

    /**
     * Fallback cerdas heuristik jika 9Router tidak merespons.
     */
    protected function heuristicFallback(string $prompt, Collection $services): array
    {
        $lower = strtolower($prompt);

        // Deteksi Service
        $matchedSlug = 'kitchen_set';
        if (str_contains($lower, 'dapur') || str_contains($lower, 'kitchen')) {
            $matchedSlug = 'kitchen_set';
        } elseif (str_contains($lower, 'kamar tidur') || str_contains($lower, 'bedroom') || str_contains($lower, 'dipan') || str_contains($lower, 'wardrobe')) {
            $matchedSlug = 'bedroom';
        } elseif (str_contains($lower, 'full') || str_contains($lower, 'rumah') || str_contains($lower, 'apartemen') || str_contains($lower, 'apartment')) {
            $matchedSlug = 'full_house';
        } elseif (str_contains($lower, 'kantor') || str_contains($lower, 'office') || str_contains($lower, 'meeting') || str_contains($lower, 'workstation')) {
            $matchedSlug = 'office';
        } elseif (str_contains($lower, 'kafe') || str_contains($lower, 'cafe') || str_contains($lower, 'resto') || str_contains($lower, 'f&b') || str_contains($lower, 'bar')) {
            $matchedSlug = 'fnb';
        } elseif (str_contains($lower, 'ruang tamu') || str_contains($lower, 'keluarga') || str_contains($lower, 'living')) {
            $matchedSlug = 'living_room';
        }

        // Deteksi Dimensi (angka sebelum m / meter / m2)
        $dimension = 3.0;
        if (preg_match('/(\d+(?:[.,]\d+)?)\s*(?:m2|m1|meter|m\b)/i', $prompt, $matches)) {
            $dimension = (float) str_replace(',', '.', $matches[1]);
        } elseif (preg_match('/(\d+(?:[.,]\d+)?)/', $prompt, $matches)) {
            $dimension = (float) str_replace(',', '.', $matches[1]);
        }

        // Deteksi Grade
        $grade = 'standard';
        if (str_contains($lower, 'eco') || str_contains($lower, 'hemat') || str_contains($lower, 'murah') || str_contains($lower, 'terjangkau')) {
            $grade = 'eco';
        } elseif (str_contains($lower, 'premium') || str_contains($lower, 'mewah') || str_contains($lower, 'luxury') || str_contains($lower, 'duco')) {
            $grade = 'premium';
        }

        return [
            'service_slug'         => $matchedSlug,
            'dimension'            => $dimension,
            'grade'                => $grade,
            'selected_addon_codes' => [],
            'include_design_fee'   => true,
            'ai_notes'             => "Parameter diekstrak berdasarkan analisis kebutuhan kata kunci: {$prompt}",
        ];
    }

    /**
     * Format Pesan WhatsApp Persis Sesuai Dokumen Spesifikasi (Lampiran B).
     */
    public function formatWhatsAppMessage(
        string $serviceName,
        string $dimensionFormatted,
        string $unitDisplay,
        string $gradeLabel,
        string $customizationSummary,
        string $designStatus,
        int $grandTotal,
        int $rangeMin,
        int $rangeMax,
        string $shareUrl
    ): string {
        $formattedGrandTotal = number_format($grandTotal, 0, ',', '.');
        $formattedRange = number_format($rangeMin, 0, ',', '.') . ' – Rp ' . number_format($rangeMax, 0, ',', '.');

        return "Halo Pratama Design Studio, saya telah melakukan simulasi estimasi biaya melalui website. Berikut rincian kebutuhan saya:\n\n" .
               "- Layanan: {$serviceName}\n" .
               "- Dimensi / Luas: {$dimensionFormatted} {$unitDisplay}\n" .
               "- Grade Material: {$gradeLabel}\n" .
               "- Kustomisasi: {$customizationSummary}\n" .
               "- Jasa Desain & Supervisi: {$designStatus}\n" .
               "- Estimasi Awal: Rp {$formattedGrandTotal} (Rentang: Rp {$formattedRange})\n\n" .
               "Tautan Rincian: {$shareUrl}\n\n" .
               "Mohon informasi lebih lanjut terkait jadwal survei lokasi dan konsultasi desain. Terima kasih.";
    }

    /**
     * Bangun link bagikan (shareable link) yang menyimpan status parameter.
     */
    public function buildShareUrl(string $serviceSlug, float $dimension, string $grade, array $selectedComponentIds = [], bool $includeDesignFee = true): string
    {
        $params = [
            'service' => $serviceSlug,
            'dim'     => $dimension,
            'grade'   => $grade,
            'design'  => $includeDesignFee ? 1 : 0,
        ];

        if (!empty($selectedComponentIds)) {
            $params['addons'] = implode(',', $selectedComponentIds);
        }

        $baseUrl = url('/cost-estimator');
        return $baseUrl . '?' . http_build_query($params);
    }
}
