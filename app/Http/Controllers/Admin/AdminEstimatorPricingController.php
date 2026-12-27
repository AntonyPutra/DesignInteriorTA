<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EstimatorComponent;
use App\Models\EstimatorService;
use Illuminate\Http\Request;

class AdminEstimatorPricingController extends Controller
{
    /**
     * Tampilkan daftar seluruh layanan & konfigurasi tarif estimator.
     */
    public function index()
    {
        $services = EstimatorService::with('components')
            ->orderBy('sort_order')
            ->get();

        return view('admin.estimator_pricing.index', compact('services'));
    }

    /**
     * Tampilkan form edit tarif dasar, grade material, biaya desain & komponen kustomisasi.
     */
    public function edit(EstimatorService $service)
    {
        $service->load('components');
        return view('admin.estimator_pricing.edit', compact('service'));
    }

    /**
     * Perbarui data tarif dasar, spesifikasi grade & biaya desain layanan.
     */
    public function update(Request $request, EstimatorService $service)
    {
        $validated = $request->validate([
            'name'                      => 'required|string|max:255',
            'category'                  => 'required|string|max:100',
            'unit'                      => 'required|in:m1,m2',
            'unit_label'                => 'required|string|max:50',
            'description'               => 'nullable|string',
            'base_price_eco'            => 'required|numeric|min:0',
            'base_price_standard'       => 'required|numeric|min:0',
            'base_price_premium'        => 'required|numeric|min:0',
            'material_specs_eco'        => 'nullable|string',
            'material_specs_standard'   => 'nullable|string',
            'material_specs_premium'    => 'nullable|string',
            'design_supervision_fee'    => 'required|numeric|min:0',
            'design_fee_type'           => 'required|in:per_unit,flat,percentage',
            'design_fee_default_active' => 'nullable|boolean',
            'is_active'                 => 'nullable|boolean',
            'sort_order'                => 'nullable|integer',
        ]);

        $service->update([
            'name'                      => $validated['name'],
            'category'                  => $validated['category'],
            'unit'                      => $validated['unit'],
            'unit_label'                => $validated['unit_label'],
            'description'               => $validated['description'],
            'base_price_eco'            => (int) $validated['base_price_eco'],
            'base_price_standard'       => (int) $validated['base_price_standard'],
            'base_price_premium'        => (int) $validated['base_price_premium'],
            'material_specs_eco'        => $validated['material_specs_eco'],
            'material_specs_standard'   => $validated['material_specs_standard'],
            'material_specs_premium'    => $validated['material_specs_premium'],
            'design_supervision_fee'    => (int) $validated['design_supervision_fee'],
            'design_fee_type'           => $validated['design_fee_type'],
            'design_fee_default_active' => $request->has('design_fee_default_active'),
            'is_active'                 => $request->has('is_active'),
            'sort_order'                => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.estimator-pricing.edit', $service)
            ->with('success', "Tarif & spesifikasi {$service->name} berhasil diperbarui.");
    }

    /**
     * Tambahkan komponen kustomisasi (Add-on / Pengurang) baru ke layanan.
     */
    public function storeComponent(Request $request, EstimatorService $service)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => 'nullable|string|max:100',
            'type'        => 'required|in:addon,base_component,deduction',
            'price'       => 'required|numeric',
            'price_type'  => 'required|in:per_unit,flat,percentage',
            'is_default'  => 'nullable|boolean',
            'description' => 'nullable|string',
            'is_active'   => 'nullable|boolean',
            'sort_order'  => 'nullable|integer',
        ]);

        $service->components()->create([
            'name'        => $validated['name'],
            'code'        => $validated['code'] ?: null,
            'type'        => $validated['type'],
            'price'       => (int) $validated['price'],
            'price_type'  => $validated['price_type'],
            'is_default'  => $request->has('is_default'),
            'description' => $validated['description'] ?: null,
            'is_active'   => $request->has('is_active'),
            'sort_order'  => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.estimator-pricing.edit', $service)
            ->with('success', 'Komponen kustomisasi berhasil ditambahkan.');
    }

    /**
     * Perbarui komponen kustomisasi yang ada.
     */
    public function updateComponent(Request $request, EstimatorService $service, EstimatorComponent $component)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => 'nullable|string|max:100',
            'type'        => 'required|in:addon,base_component,deduction',
            'price'       => 'required|numeric',
            'price_type'  => 'required|in:per_unit,flat,percentage',
            'is_default'  => 'nullable|boolean',
            'description' => 'nullable|string',
            'is_active'   => 'nullable|boolean',
            'sort_order'  => 'nullable|integer',
        ]);

        $component->update([
            'name'        => $validated['name'],
            'code'        => $validated['code'] ?: null,
            'type'        => $validated['type'],
            'price'       => (int) $validated['price'],
            'price_type'  => $validated['price_type'],
            'is_default'  => $request->has('is_default'),
            'description' => $validated['description'] ?: null,
            'is_active'   => $request->has('is_active'),
            'sort_order'  => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.estimator-pricing.edit', $service)
            ->with('success', 'Komponen kustomisasi berhasil diperbarui.');
    }

    /**
     * Hapus komponen kustomisasi.
     */
    public function destroyComponent(EstimatorService $service, EstimatorComponent $component)
    {
        $component->delete();
        return redirect()->route('admin.estimator-pricing.edit', $service)
            ->with('success', 'Komponen kustomisasi berhasil dihapus.');
    }
}
