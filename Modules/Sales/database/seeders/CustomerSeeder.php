<?php

namespace Modules\Sales\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Sales\Models\Customer;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'name' => 'John Smith',
                'email' => 'john.smith@example.com',
                'phone' => '+1-555-0101',
                'address' => '123 Main Street, New York, NY 10001, USA',
            ],
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah.johnson@example.com',
                'phone' => '+1-555-0102',
                'address' => '456 Oak Avenue, Los Angeles, CA 90001, USA',
            ],
            [
                'name' => 'Michael Brown',
                'email' => 'michael.brown@example.com',
                'phone' => '+1-555-0103',
                'address' => '789 Pine Road, Chicago, IL 60601, USA',
            ],
            [
                'name' => 'Emily Davis',
                'email' => 'emily.davis@example.com',
                'phone' => '+1-555-0104',
                'address' => '321 Elm Street, Houston, TX 77001, USA',
            ],
            [
                'name' => 'David Wilson',
                'email' => 'david.wilson@example.com',
                'phone' => '+1-555-0105',
                'address' => '654 Maple Drive, Phoenix, AZ 85001, USA',
            ],
            [
                'name' => 'Jessica Martinez',
                'email' => 'jessica.martinez@example.com',
                'phone' => '+1-555-0106',
                'address' => '987 Cedar Lane, Philadelphia, PA 19101, USA',
            ],
            [
                'name' => 'Christopher Anderson',
                'email' => 'chris.anderson@example.com',
                'phone' => '+1-555-0107',
                'address' => '147 Birch Boulevard, San Antonio, TX 78201, USA',
            ],
            [
                'name' => 'Amanda Taylor',
                'email' => 'amanda.taylor@example.com',
                'phone' => '+1-555-0108',
                'address' => '258 Spruce Court, San Diego, CA 92101, USA',
            ],
            [
                'name' => 'James Thomas',
                'email' => 'james.thomas@example.com',
                'phone' => '+1-555-0109',
                'address' => '369 Willow Way, Dallas, TX 75201, USA',
            ],
            [
                'name' => 'Lisa Jackson',
                'email' => 'lisa.jackson@example.com',
                'phone' => '+1-555-0110',
                'address' => '741 Ash Street, San Jose, CA 95101, USA',
            ],
            [
                'name' => 'Robert White',
                'email' => 'robert.white@example.com',
                'phone' => '+1-555-0111',
                'address' => '852 Poplar Avenue, Austin, TX 78701, USA',
            ],
            [
                'name' => 'Maria Harris',
                'email' => 'maria.harris@example.com',
                'phone' => '+1-555-0112',
                'address' => '963 Hickory Road, Jacksonville, FL 32201, USA',
            ],
            [
                'name' => 'William Martin',
                'email' => 'william.martin@example.com',
                'phone' => '+1-555-0113',
                'address' => '159 Sycamore Drive, Fort Worth, TX 76101, USA',
            ],
            [
                'name' => 'Jennifer Thompson',
                'email' => 'jennifer.thompson@example.com',
                'phone' => '+1-555-0114',
                'address' => '357 Magnolia Lane, Columbus, OH 43201, USA',
            ],
            [
                'name' => 'Daniel Garcia',
                'email' => 'daniel.garcia@example.com',
                'phone' => '+1-555-0115',
                'address' => '468 Dogwood Court, Charlotte, NC 28201, USA',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::updateOrCreate(
                ['email' => $customer['email']],
                $customer
            );
        }
    }
}
