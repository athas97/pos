<?php

namespace Modules\Settings\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Settings\Models\TaxRate;

class TaxRateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $taxRates = [
            [
                'name' => 'Standard VAT',
                'rate' => 20.00,
                'type' => 'percentage',
                'is_active' => true,
            ],
            [
                'name' => 'Reduced VAT',
                'rate' => 10.00,
                'type' => 'percentage',
                'is_active' => true,
            ],
            [
                'name' => 'Zero Rate',
                'rate' => 0.00,
                'type' => 'percentage',
                'is_active' => true,
            ],
            [
                'name' => 'Sales Tax',
                'rate' => 8.50,
                'type' => 'percentage',
                'is_active' => true,
            ],
            [
                'name' => 'Service Charge',
                'rate' => 5.00,
                'type' => 'fixed',
                'is_active' => true,
            ],
        ];

        foreach ($taxRates as $taxRate) {
            TaxRate::updateOrCreate(
                ['name' => $taxRate['name']],
                $taxRate
            );
        }
    }
}
