<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstimatorGrade extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'tagline',
        'multiplier',
        'material_specs',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'multiplier' => 'float',
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
