<?php

namespace Modules\Settings\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Settings\Database\Factories\TaxRateFactory;

class TaxRate extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'rate',
        'type',
        'is_active',
    ];

    // protected static function newFactory(): TaxRateFactory
    // {
    //     // return TaxRateFactory::new();
    // }
}
