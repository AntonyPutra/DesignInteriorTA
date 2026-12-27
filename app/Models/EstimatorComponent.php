<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstimatorComponent extends Model
{
    use HasFactory;

    protected $fillable = [
        'estimator_service_id',
        'name',
        'code',
        'type',
        'price',
        'price_type',
        'is_default',
        'description',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price'      => 'integer',
        'is_default' => 'boolean',
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(EstimatorService::class, 'estimator_service_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    /**
     * Hitung nilai moneter untuk komponen ini terhadap dimensi tertentu.
     */
    public function calculateAmount(float $dimension, int $baseCost = 0): int
    {
        return match ($this->price_type) {
            'per_unit'   => (int) round($this->price * $dimension),
            'percentage' => (int) round(($this->price / 100) * $baseCost),
            default      => (int) $this->price, // flat
        };
    }
}
