<?php

namespace Modules\Subscription\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'stripe_price_id',
        'stripe_product_id',
        'price',
        'currency',
        'interval',
        'interval_count',
        'description',
        'features',
        'is_active',
        'max_users',
        'max_products',
        'max_stores',
    ];

    protected $casts = [
        'features' => 'array',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
    ];

    /**
     * Get active plans
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get monthly plans
     */
    public function scopeMonthly($query)
    {
        return $query->where('interval', 'month');
    }

    /**
     * Get yearly plans
     */
    public function scopeYearly($query)
    {
        return $query->where('interval', 'year');
    }
}
