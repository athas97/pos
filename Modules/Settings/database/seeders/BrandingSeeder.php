<?php

namespace Modules\Settings\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Settings\Models\BrandingSetting;

class BrandingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BrandingSetting::firstOrCreate(
            ['id' => 1],
            [
                'primary_color' => '#3B82F6',
                'secondary_color' => '#1E40AF',
                'logo' => null,
                'favicon' => null,
            ]
        );
    }
}
