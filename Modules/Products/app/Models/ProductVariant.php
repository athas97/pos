<?php

namespace Modules\Products\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Products\Database\Factories\ProductVariantFactory;

class ProductVariant extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'product_id',
        'name',
        'sku',
        'price_adjustment',
    ];

    /**
     * Get the product that owns the variant.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the final price (base price + adjustment).
     */
    public function getFinalPriceAttribute()
    {
        return $this->product->base_price + $this->price_adjustment;
    }

    // protected static function newFactory(): ProductVariantFactory
    // {
    //     // return ProductVariantFactory::new();
    // }
}
