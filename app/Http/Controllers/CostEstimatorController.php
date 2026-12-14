<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\EstimatorAddon;
use App\Models\EstimatorGrade;
use App\Models\EstimatorService;
use App\Models\EstimatorSetting;
use Database\Seeders\EstimatorSeeder;
use Illuminate\Support\Facades\Schema;

class CostEstimatorController extends Controller
{
    public function index()
    {
        $setting  = null;
        $grades   = collect();
        $services = collect();
        $addons   = collect();

        try {
            if (Schema::hasTable('estimator_settings') && Schema::hasTable('estimator_services')) {
                if (EstimatorService::count() === 0 || EstimatorGrade::count() === 0) {
                    (new EstimatorSeeder())->run();
                }

                $setting  = EstimatorSetting::getInstance();
                $grades   = EstimatorGrade::active()->get();
                $services = EstimatorService::active()->get();
                $addons   = EstimatorAddon::active()->get();
            }
        } catch (\Throwable $e) {
            $setting = null;
        }

        if (!$setting) {
            $setting = new EstimatorSetting([
                'design_fee_label'       => 'Biaya Jasa Desain & Supervisi Proyek',
                'design_fee_description' => 'Termasuk 3D rendering, gambar kerja detail (DED), dan pengawasan berkala.',
                'design_fee_type'        => 'percentage',
                'design_fee_value'       => 12.5,
                'consultation_fee'       => 0,
                'disclaimer_text'        => EstimatorSetting::DEFAULT_DISCLAIMER,
            ]);
        }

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

        return view('public.estimator.index', compact('setting', 'grades', 'services', 'addons', 'adminWa'));
    }
}
