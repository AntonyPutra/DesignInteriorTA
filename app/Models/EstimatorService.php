<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EstimatorService extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'unit',
        'unit_label',
        'description',
        'base_price_eco',
        'base_price_standard',
        'base_price_premium',
        'material_specs_eco',
        'material_specs_standard',
        'material_specs_premium',
        'design_supervision_fee',
        'design_fee_type',
        'design_fee_default_active',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'base_price_eco'            => 'integer',
        'base_price_standard'       => 'integer',
        'base_price_premium'        => 'integer',
        'design_supervision_fee'    => 'integer',
        'design_fee_default_active' => 'boolean',
        'is_active'                 => 'boolean',
        'sort_order'                => 'integer',
    ];

    /**
     * Relasi ke komponen kustomisasi / add-on.
     */
    public function components(): HasMany
    {
        return $this->hasMany(EstimatorComponent::class, 'estimator_service_id')
                    ->orderBy('sort_order')
                    ->orderBy('id');
    }

    /**
     * Scope layanan aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    /**
     * Label satuan ringkas ('m¹' atau 'm²').
     */
    public function unitLabel(): string
    {
        return $this->unit === 'm1' ? 'm¹' : 'm²';
    }

    /**
     * Dapatkan harga dasar berdasarkan grade ('eco', 'standard', 'premium').
     */
    public function getBasePriceForGrade(string $grade): int
    {
        $normalized = strtolower(trim($grade));
        return match ($normalized) {
            'eco'     => (int) $this->base_price_eco,
            'premium' => (int) $this->base_price_premium,
            default   => (int) $this->base_price_standard,
        };
    }

    /**
     * Dapatkan rincian spesifikasi material berdasarkan grade.
     */
    public function getMaterialSpecsForGrade(string $grade): string
    {
        $normalized = strtolower(trim($grade));
        return match ($normalized) {
            'eco'     => (string) ($this->material_specs_eco ?: 'Spesifikasi Eco Standard Studio'),
            'premium' => (string) ($this->material_specs_premium ?: 'Spesifikasi Luxury Premium Studio'),
            default   => (string) ($this->material_specs_standard ?: 'Spesifikasi Standard Studio Pratama'),
        };
    }
}
