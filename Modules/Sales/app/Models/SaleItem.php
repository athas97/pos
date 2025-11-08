<?php

namespace Modules\Sales\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Sales\Database\Factories\SaleItemFactory;

class SaleItem extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'sale_id',
        'product_id',
        'batch_id',
        'quantity',
        'price',
        'subtotal',
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function product()
    {
        return $this->belongsTo(\Modules\Products\Models\Product::class);
    }

    public function batch()
    {
        return $this->belongsTo(\Modules\Products\Models\ProductBatch::class);
    }

    // protected static function newFactory(): SaleItemFactory
    // {
    //     // return SaleItemFactory::new();
    // }
}
