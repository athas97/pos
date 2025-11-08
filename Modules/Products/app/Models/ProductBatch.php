<?php

namespace Modules\Products\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Products\Database\Factories\ProductBatchFactory;

class ProductBatch extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'product_id',
        'batch_number',
        'expiry_date',
        'purchase_price',
        'quantity',
    ];

    /**
     * Get the product that owns the batch.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // protected static function newFactory(): ProductBatchFactory
    // {
    //     // return ProductBatchFactory::new();
    // }
}
