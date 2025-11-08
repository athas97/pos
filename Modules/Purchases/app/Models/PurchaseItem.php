<?php

namespace Modules\Purchases\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Purchases\Database\Factories\PurchaseItemFactory;

class PurchaseItem extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'purchase_id',
        'product_id',
        'batch_id',
        'quantity',
        'price',
        'subtotal',
    ];

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    public function product()
    {
        return $this->belongsTo(\Modules\Products\Models\Product::class);
    }

    public function batch()
    {
        return $this->belongsTo(\Modules\Products\Models\ProductBatch::class);
    }

    // protected static function newFactory(): PurchaseItemFactory
    // {
    //     // return PurchaseItemFactory::new();
    // }
}
