<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\EstimatorAddon;
use App\Models\EstimatorGrade;
use App\Models\EstimatorService;
use App\Models\EstimatorSetting;
use App\Services\AIEstimatorService;
use App\Services\EstimatorCalculationService;
use App\Services\EstimatorValidationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AIEstimatorController extends Controller
{
    public function __construct(
        private readonly AIEstimatorService $aiService,
        private readonly EstimatorValidationService $validator,
        private readonly EstimatorCalculationService $calculator,
    ) {}

    public function index()
    {
        $services = collect();
        $grades   = collect();
        $addons   = collect();
        $setting  = null;

        try {
            if (Schema::hasTable('estimator_services')) {
                $services = EstimatorService::active()->get();
            }
            if (Schema::hasTable('estimator_grades')) {
                $grades = EstimatorGrade::active()->get();
            }
            if (Schema::hasTable('estimator_addons')) {
                $addons = EstimatorAddon::active()->get();
            }
            if (Schema::hasTable('estimator_settings')) {
                $setting = EstimatorSetting::getInstance();
            }
        } catch (\Throwable $e) {
            // graceful empty collections
        }

        if (!$setting) {
            $setting = new EstimatorSetting(['disclaimer_text' => EstimatorSetting::DEFAULT_DISCLAIMER]);
        }

        $adminWa = $this->resolveAdminWa();

        $serviceI18n = [];
        foreach ($services as $svc) {
            $serviceI18n[$svc->id] = [
                'id' => \App\Services\EstimatorLocalizationService::serviceName($svc, 'id'),
                'en' => \App\Services\EstimatorLocalizationService::serviceName($svc, 'en'),
            ];
        }
        $gradeI18n = [];
        foreach ($grades as $g) {
            $gradeI18n[$g->slug] = [
                'id' => \App\Services\EstimatorLocalizationService::gradeName($g, $g->slug, 'id') . ' — ' . \App\Services\EstimatorLocalizationService::gradeTagline($g, $g->slug, 'id'),
                'en' => \App\Services\EstimatorLocalizationService::gradeName($g, $g->slug, 'en') . ' — ' . \App\Services\EstimatorLocalizationService::gradeTagline($g, $g->slug, 'en'),
            ];
        }
        $disclaimerI18n = [
            'id' => \App\Services\EstimatorLocalizationService::disclaimer('id'),
            'en' => \App\Services\EstimatorLocalizationService::disclaimer('en'),
        ];

        return view('ai-estimator', compact('services', 'grades', 'addons', 'setting', 'adminWa', 'serviceI18n', 'gradeI18n', 'disclaimerI18n'));
    }

    public function generateEstimate(Request $request)
    {
        set_time_limit(120);

        $validatedInput = $request->validate([
            'prompt'             => 'required|string|max:2000',
            'service_id'         => 'nullable|integer',
            'room_type'          => 'nullable|string|max:120',
            'grade'              => 'nullable|string|max:60',
            'style'              => 'nullable|string|max:120',
            'room_area'          => 'nullable|numeric|min:0.5|max:10000',
            'shape'              => 'nullable|string|in:I,L,U,custom,CUSTOM,i,l,u',
            'side_a'             => 'nullable|numeric|min:0.1|max:500',
            'side_b'             => 'nullable|numeric|min:0.1|max:500',
            'side_c'             => 'nullable|numeric|min:0.1|max:500',
            'custom_length'      => 'nullable|numeric|min:0.1|max:500',
            'island_length'      => 'nullable|numeric|min:0.1|max:500',
            'include_design_fee' => 'nullable|boolean',
            'addon_volumes'      => 'nullable|array',
            'addon_volumes.*'    => 'nullable|numeric|min:0.1|max:10000',
            'lang'               => 'nullable|in:id,en',
        ]);

        $lang    = $validatedInput['lang'] ?? 'id';
        $catalog = $this->validator->loadCatalog();

        if ($catalog['services']->isEmpty()) {
            return response()->json([
                'error' => $lang === 'en'
                    ? 'No active estimator service is currently configured. Please contact our admin team.'
                    : 'Belum ada layanan estimator aktif yang tersedia saat ini. Silakan hubungi tim admin kami.',
            ], 503);
        }

        // Step 1: Extract structured requirements via 9Router Multi-LLM (no prices trusted from AI)
        $aiResult = $this->aiService->analyzeRequirements($validatedInput, $catalog, $lang);

        // Step 2: Validate, normalize units/dimensions, enforce anti-double counting & classify items
        $normalized = $this->validator->validateAndNormalize(
            $validatedInput,
            $aiResult['intent'],
            $catalog,
            $lang
        );

        if (empty($normalized['valid'])) {
            return response()->json([
                'error' => $normalized['error'] ?? ($lang === 'en' ? 'Invalid estimation parameters.' : 'Parameter estimasi tidak valid.'),
            ], 422);
        }

        // Step 3: Deterministic integer Rupiah calculation strictly from active DB rates
        $setting = null;
        try {
            if (Schema::hasTable('estimator_settings')) {
                $setting = EstimatorSetting::getInstance();
            }
        } catch (\Throwable $e) {
            $setting = null;
        }

        $result = $this->calculator->calculate(
            $normalized,
            $aiResult['source'],
            $aiResult['model_used'],
            $setting,
            $this->resolveAdminWa()
        );

        return response()->json($result, 200);
    }

    private function resolveAdminWa(): string
    {
        $adminWa = '6282213641995';
        try {
            $digits = preg_replace('/[^0-9]/', '', CompanyProfile::getInstance()->whatsapp ?? '');
            if (!empty($digits)) {
                $adminWa = str_starts_with($digits, '0') ? '62' . substr($digits, 1) : $digits;
            }
        } catch (\Throwable $e) {
            // fallback
        }
        return $adminWa;
    }
}
