<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstimatorService extends Model
{
    protected $fillable = [
        'slug',
        'category_group',
        'name',
        'unit',
        'base_price_min',
        'base_price_max',
        'description',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'base_price_min' => 'float',
        'base_price_max' => 'float',
        'is_active'      => 'boolean',
        'sort_order'     => 'integer',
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
}
