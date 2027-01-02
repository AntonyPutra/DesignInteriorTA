<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EstimatorAddon;
use App\Models\EstimatorGrade;
use App\Models\EstimatorService;
use App\Models\EstimatorSetting;
use Database\Seeders\EstimatorSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminEstimatorController extends Controller
{
    public function index()
    {
        // Auto-seed default rows if empty so admin always has editable items
        if (EstimatorService::count() === 0 || EstimatorGrade::count() === 0) {
            (new EstimatorSeeder())->run();
        }

        $setting  = EstimatorSetting::getInstance();
        $grades   = EstimatorGrade::orderBy('sort_order')->orderBy('id')->get();
        $services = EstimatorService::orderBy('sort_order')->orderBy('id')->get();
        $addons   = EstimatorAddon::with('service')->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.estimator.index', compact('setting', 'grades', 'services', 'addons'));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'design_fee_label'       => 'required|string|max:150',
            'design_fee_description' => 'nullable|string|max:255',
            'design_fee_type'        => 'required|in:percentage,per_unit,fixed',
            'design_fee_value'       => 'required|numeric|min:0',
            'consultation_fee'       => 'required|numeric|min:0',
            'disclaimer_text'        => 'required|string|max:3000',
        ]);

        $setting = EstimatorSetting::getInstance();
        $setting->update($validated);

        return redirect()->back()->with('success', 'Pengaturan tarif desain, konsultasi, dan disclaimer berhasil disimpan.');
    }

    public function updateGrade(Request $request, EstimatorGrade $grade)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:80',
            'tagline'        => 'nullable|string|max:120',
            'multiplier'     => 'required|numeric|min:0.1|max:10',
            'material_specs' => 'nullable|string|max:2000',
            'is_active'      => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $grade->update($validated);

        return redirect()->back()->with('success', "Grade material \"{$grade->name}\" berhasil diperbarui.");
    }

    public function storeService(Request $request)
    {
        $validated = $request->validate([
            'category'                  => 'required|string|max:100',
            'name'                      => 'required|string|max:150',
            'unit'                      => 'required|in:m2,m1',
            'base_price_eco'            => 'required|numeric|min:0',
            'base_price_standard'       => 'required|numeric|min:0',
            'base_price_premium'        => 'required|numeric|min:0',
            'material_specs_eco'        => 'nullable|string|max:2000',
            'material_specs_standard'   => 'nullable|string|max:2000',
            'material_specs_premium'    => 'nullable|string|max:2000',
            'design_supervision_fee'    => 'nullable|numeric|min:0',
            'design_fee_type'           => 'nullable|in:per_unit,flat,percentage',
            'design_fee_default_active' => 'nullable|boolean',
            'description'               => 'nullable|string|max:1000',
            'is_active'                 => 'nullable|boolean',
        ]);

        $baseSlug = Str::slug($validated['name'], '_');
        $slug     = $baseSlug;
        $i        = 1;
        while (EstimatorService::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $baseSlug . '_' . $i++;
        }

        $validated['slug']                      = $slug;
        $validated['unit_label']                = $validated['unit'] === 'm1' ? 'm¹ (meter lari)' : 'm² (meter persegi)';
        $validated['design_supervision_fee']    = (int) ($validated['design_supervision_fee'] ?? 150000);
        $validated['design_fee_type']           = $validated['design_fee_type'] ?? 'per_unit';
        $validated['design_fee_default_active'] = $request->boolean('design_fee_default_active', true);
        $validated['is_active']                 = $request->boolean('is_active', true);
        $validated['sort_order']                = (EstimatorService::max('sort_order') ?? 0) + 1;

        EstimatorService::create($validated);

        return redirect()->back()->with('success', 'Layanan & tarif dasar estimator berhasil ditambahkan.');
    }

    public function updateService(Request $request, EstimatorService $service)
    {
        $validated = $request->validate([
            'category'                  => 'required|string|max:100',
            'name'                      => 'required|string|max:150',
            'unit'                      => 'required|in:m2,m1',
            'base_price_eco'            => 'required|numeric|min:0',
            'base_price_standard'       => 'required|numeric|min:0',
            'base_price_premium'        => 'required|numeric|min:0',
            'material_specs_eco'        => 'nullable|string|max:2000',
            'material_specs_standard'   => 'nullable|string|max:2000',
            'material_specs_premium'    => 'nullable|string|max:2000',
            'design_supervision_fee'    => 'nullable|numeric|min:0',
            'design_fee_type'           => 'nullable|in:per_unit,flat,percentage',
            'design_fee_default_active' => 'nullable|boolean',
            'description'               => 'nullable|string|max:1000',
            'is_active'                 => 'nullable|boolean',
        ]);

        $validated['unit_label']                = $validated['unit'] === 'm1' ? 'm¹ (meter lari)' : 'm² (meter persegi)';
        $validated['design_supervision_fee']    = (int) ($validated['design_supervision_fee'] ?? $service->design_supervision_fee ?? 150000);
        $validated['design_fee_type']           = $validated['design_fee_type'] ?? $service->design_fee_type ?? 'per_unit';
        $validated['design_fee_default_active'] = $request->boolean('design_fee_default_active');
        $validated['is_active']                 = $request->boolean('is_active');
        $service->update($validated);

        return redirect()->back()->with('success', "Tarif layanan \"{$service->name}\" berhasil diperbarui.");
    }

    public function destroyService(EstimatorService $service)
    {
        $service->delete();
        return redirect()->back()->with('success', 'Layanan estimator berhasil dihapus.');
    }

    public function storeAddon(Request $request)
    {
        $validated = $request->validate([
            'estimator_service_id' => 'nullable|exists:estimator_services,id',
            'name'                 => 'required|string|max:150',
            'description'          => 'nullable|string|max:500',
            'price'                => 'required|numeric',
            'unit_type'            => 'required|in:fixed,per_unit',
            'is_default_checked'   => 'nullable|boolean',
            'is_active'            => 'nullable|boolean',
        ]);

        $validated['is_default_checked'] = $request->boolean('is_default_checked');
        $validated['is_active']          = $request->boolean('is_active', true);
        $validated['sort_order']         = (EstimatorAddon::max('sort_order') ?? 0) + 1;

        EstimatorAddon::create($validated);

        return redirect()->back()->with('success', 'Komponen add-on estimator berhasil ditambahkan.');
    }

    public function updateAddon(Request $request, EstimatorAddon $addon)
    {
        $validated = $request->validate([
            'estimator_service_id' => 'nullable|exists:estimator_services,id',
            'name'                 => 'required|string|max:150',
            'description'          => 'nullable|string|max:500',
            'price'                => 'required|numeric',
            'unit_type'            => 'required|in:fixed,per_unit',
            'is_default_checked'   => 'nullable|boolean',
            'is_active'            => 'nullable|boolean',
        ]);

        $validated['is_default_checked'] = $request->boolean('is_default_checked');
        $validated['is_active']          = $request->boolean('is_active');
        $addon->update($validated);

        return redirect()->back()->with('success', "Komponen \"{$addon->name}\" berhasil diperbarui.");
    }

    public function destroyAddon(EstimatorAddon $addon)
    {
        $addon->delete();
        return redirect()->back()->with('success', 'Komponen add-on berhasil dihapus.');
    }
}
