<?php

namespace Modules\Purchases\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Purchases\Models\Supplier;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'Tech Distributors Inc.',
                'email' => 'orders@techdistributors.com',
                'phone' => '+1-800-555-1001',
                'address' => '1000 Technology Boulevard, San Francisco, CA 94101, USA',
            ],
            [
                'name' => 'Global Electronics Supply',
                'email' => 'sales@globalelectronics.com',
                'phone' => '+1-800-555-1002',
                'address' => '2500 Electronics Way, Austin, TX 78701, USA',
            ],
            [
                'name' => 'Computer Parts Wholesale',
                'email' => 'info@computerparts.com',
                'phone' => '+1-800-555-1003',
                'address' => '500 Hardware Drive, Seattle, WA 98101, USA',
            ],
            [
                'name' => 'Accessories Plus Ltd.',
                'email' => 'contact@accessoriesplus.com',
                'phone' => '+1-800-555-1004',
                'address' => '750 Accessory Street, Miami, FL 33101, USA',
            ],
            [
                'name' => 'Premium Tech Solutions',
                'email' => 'sales@premiumtech.com',
                'phone' => '+1-800-555-1005',
                'address' => '1200 Premium Avenue, Boston, MA 02101, USA',
            ],
            [
                'name' => 'Digital Components Co.',
                'email' => 'orders@digitalcomponents.com',
                'phone' => '+1-800-555-1006',
                'address' => '800 Digital Road, Denver, CO 80201, USA',
            ],
            [
                'name' => 'Office Equipment Supply',
                'email' => 'info@officeequipment.com',
                'phone' => '+1-800-555-1007',
                'address' => '600 Office Park, Atlanta, GA 30301, USA',
            ],
            [
                'name' => 'Consumer Electronics Direct',
                'email' => 'contact@consumerelectronics.com',
                'phone' => '+1-800-555-1008',
                'address' => '900 Consumer Boulevard, Portland, OR 97201, USA',
            ],
            [
                'name' => 'Tech Warehouse Solutions',
                'email' => 'sales@techwarehouse.com',
                'phone' => '+1-800-555-1009',
                'address' => '1500 Warehouse Lane, Las Vegas, NV 89101, USA',
            ],
            [
                'name' => 'Electronics Express',
                'email' => 'orders@electronicsexpress.com',
                'phone' => '+1-800-555-1010',
                'address' => '1100 Express Way, Nashville, TN 37201, USA',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::updateOrCreate(
                ['email' => $supplier['email']],
                $supplier
            );
        }
    }
}
