<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\EstimatorService;
use App\Services\EstimatorCalculationService;
use Illuminate\Http\Request;

class AIEstimatorController extends Controller
{
    public function index()
    {
        $services = EstimatorService::active()->with('components')->get();

        $adminWa = '6282213641995';
        try {
            $rawWa = CompanyProfile::getInstance()->whatsapp ?? '';
            $digits = preg_replace('/[^0-9]/', '', $rawWa);
            if (!empty($digits)) {
                $adminWa = str_starts_with($digits, '0') ? '62' . substr($digits, 1) : $digits;
            }
        } catch (\Throwable $e) {
            // fallback
        }

        return view('ai-estimator', compact('services', 'adminWa'));
    }

    /**
     * Endpoint AI Estimator:
     * Menggunakan AI (9Router) untuk membedah intent & parameter awal secara cerdas,
     * lalu menghitung estimasi biaya secara DETERMINISTIK & KONSISTEN berdasarkan tarif resmi studio (SOW).
     */
    public function generateEstimate(Request $request, EstimatorCalculationService $calcService)
    {
        $request->validate([
            'prompt' => 'required|string|max:1500',
        ]);

        $userPrompt = trim((string) $request->input('prompt'));

        try {
            // Jalankan ekstraksi intent via 9Router & kalkulasi deterministik SOW
            $calculationResult = $calcService->parsePromptAndCalculate($userPrompt);

            // Susun draf baris rincian (BoQ) yang rapi untuk tampilan tabel hasil
            $service = $calculationResult['service'];
            $params  = $calculationResult['parameters'];
            $breakdown = $calculationResult['breakdown'];

            $unitDisplay = $service['unit'] === 'm1' ? 'm¹' : 'm²';

            $items = [];

            // 1. Baris Pekerjaan Utama (Dimensi * Harga Dasar Grade)
            $items[] = [
                'nama_pekerjaan' => "Pekerjaan {$service['name']} (Grade {$params['grade_label']})",
                'volume'         => $params['dimension'],
                'satuan'         => $unitDisplay,
                'harga_satuan'   => $breakdown['base_price_per_unit'],
                'total'          => $breakdown['base_cost'],
                'keterangan'     => $params['material_specs'],
            ];

            // 2. Baris Komponen / Add-on Terpilih
            foreach ($breakdown['addons'] as $addon) {
                $items[] = [
                    'nama_pekerjaan' => "Kustomisasi: {$addon['name']}",
                    'volume'         => $addon['price_type'] === 'per_unit' ? $params['dimension'] : 1,
                    'satuan'         => $addon['price_type'] === 'per_unit' ? $unitDisplay : 'lot',
                    'harga_satuan'   => $addon['price'],
                    'total'          => $addon['amount'],
                    'keterangan'     => $addon['description'] ?: 'Komponen kustomisasi terpilih',
                ];
            }

            // 3. Baris Jasa Desain & Supervisi (jika diaktifkan)
            if ($params['include_design_fee'] && $breakdown['design_fee'] > 0) {
                $items[] = [
                    'nama_pekerjaan' => "Jasa Desain 3D Fotorealistis, DED & Supervisi Berkala",
                    'volume'         => $params['dimension'],
                    'satuan'         => $unitDisplay,
                    'harga_satuan'   => (int) round($breakdown['design_fee'] / max(1, $params['dimension'])),
                    'total'          => $breakdown['design_fee'],
                    'keterangan'     => "Perancangan konsep 3D render, gambar kerja fabrikasi, dan pengawasan berkala tim Pratama Design Studio",
                ];
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'items'                => $items,
                    'grand_total'          => $breakdown['grand_total'],
                    'range_min'            => $breakdown['range_min'],
                    'range_max'            => $breakdown['range_max'],
                    'catatan'              => $calculationResult['ai_notes'] ?: "Estimasi dihitung secara presisi berdasarkan standar spesifikasi {$params['grade_label']} workshop Pratama Design Studio.",
                    'service'              => $service,
                    'parameters'           => $params,
                    'breakdown'            => $breakdown,
                    'disclaimer'           => $calculationResult['disclaimer'],
                    'wa_message'           => $calculationResult['wa_message'],
                    'share_url'            => $calculationResult['share_url'],
                ],
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'error'   => 'Terjadi kendala saat menganalisis kebutuhan ruangan: ' . $e->getMessage(),
            ], 500);
        }
    }
}
