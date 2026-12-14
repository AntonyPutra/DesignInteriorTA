<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstimatorAddon extends Model
{
    protected $fillable = [
        'estimator_service_id',
        'name',
        'description',
        'price',
        'unit_type',
        'is_default_checked',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price'              => 'float',
        'is_default_checked' => 'boolean',
        'is_active'          => 'boolean',
        'sort_order'         => 'integer',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(EstimatorService::class, 'estimator_service_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
