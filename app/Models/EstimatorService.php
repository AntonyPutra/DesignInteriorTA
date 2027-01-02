<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EstimatorService extends Model
{
    use SoftDeletes;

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

    public function addons(): HasMany
    {
        return $this->hasMany(EstimatorAddon::class)->orderBy('sort_order');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function unitLabel(): string
    {
        return $this->unit === 'm1' ? 'm¹' : 'm²';
    }

    public function priceForGrade(string $gradeSlug): int
    {
        return match ($gradeSlug) {
            'eco'     => (int) $this->base_price_eco,
            'premium' => (int) $this->base_price_premium,
            default   => (int) $this->base_price_standard,
        };
    }

    public function specsForGrade(string $gradeSlug): string
    {
        return (string) match ($gradeSlug) {
            'eco'     => $this->material_specs_eco,
            'premium' => $this->material_specs_premium,
            default   => $this->material_specs_standard,
        };
    }
}
