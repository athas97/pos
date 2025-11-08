<?php

namespace Modules\Settings\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Settings\Database\Factories\BrandingSettingFactory;

class BrandingSetting extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'primary_color',
        'secondary_color',
        'logo',
        'favicon',
    ];

    // protected static function newFactory(): BrandingSettingFactory
    // {
    //     // return BrandingSettingFactory::new();
    // }
}
