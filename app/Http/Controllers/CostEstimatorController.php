<?php

namespace App\Http\Controllers;

use App\Models\EstimatorService;
use App\Services\EstimatorCalculationService;
use Illuminate\Http\Request;

class CostEstimatorController extends Controller
{
    public function index(Request $request, EstimatorCalculationService $calcService)
    {
        $services = EstimatorService::active()->with('components')->get();

        // Cek parameter prefill dari share link (?service=...&dim=...&grade=...)
        $selectedSlug = $request->get('service', 'kitchen_set');
        $activeService = $services->firstWhere('slug', $selectedSlug) ?? $services->first();

        $dimension = (float) $request->get('dim', $activeService?->unit === 'm1' ? 3.0 : 18.0);
        $grade = $request->get('grade', 'standard');
        $includeDesignFee = $request->has('design') ? $request->boolean('design') : ($activeService?->design_fee_default_active ?? true);

        $selectedAddons = [];
        if ($request->has('addons')) {
            $selectedAddons = explode(',', (string) $request->get('addons'));
        } elseif ($activeService) {
            $selectedAddons = $activeService->components->where('is_default', true)->pluck('id')->toArray();
        }

        $initialCalculation = null;
        if ($activeService) {
            $initialCalculation = $calcService->calculate(
                service: $activeService,
                dimension: $dimension,
                grade: $grade,
                selectedComponentIds: $selectedAddons,
                includeDesignFee: $includeDesignFee
            );
        }

        return view('public.estimator.index', compact(
            'services',
            'activeService',
            'dimension',
            'grade',
            'includeDesignFee',
            'selectedAddons',
            'initialCalculation'
        ));
    }

    /**
     * Endpoint API kalkulasi deterministik AJAX
     */
    public function calculate(Request $request, EstimatorCalculationService $calcService)
    {
        $request->validate([
            'service_id' => 'required|exists:estimator_services,id',
            'dimension'  => 'required|numeric|min:0.1|max:5000',
            'grade'      => 'required|in:eco,standard,premium',
            'addons'     => 'nullable|array',
            'include_design_fee' => 'nullable|boolean',
        ]);

        $service = EstimatorService::findOrFail($request->service_id);
        $dimension = (float) $request->dimension;
        $grade = (string) $request->grade;
        $addons = (array) $request->input('addons', []);
        $includeDesignFee = (bool) $request->input('include_design_fee', true);

        $result = $calcService->calculate(
            service: $service,
            dimension: $dimension,
            grade: $grade,
            selectedComponentIds: $addons,
            includeDesignFee: $includeDesignFee
        );

        return response()->json([
            'success' => true,
            'data'    => $result,
        ]);
    }
}
