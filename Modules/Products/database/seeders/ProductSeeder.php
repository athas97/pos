<?php

namespace Modules\Products\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Products\Models\Product;
use Modules\Products\Models\ProductBatch;
use Modules\Products\Models\ProductVariant;
use Carbon\Carbon;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop Dell XPS 15',
                'sku' => 'LAP-DELL-XPS15-001',
                'description' => 'High-performance laptop with Intel i7 processor, 16GB RAM, 512GB SSD',
                'base_price' => 1299.99,
                'batches' => [
                    [
                        'batch_number' => 'BATCH-2024-001',
                        'expiry_date' => null,
                        'purchase_price' => 1100.00,
                        'quantity' => 15,
                    ],
                    [
                        'batch_number' => 'BATCH-2024-002',
                        'expiry_date' => null,
                        'purchase_price' => 1080.00,
                        'quantity' => 10,
                    ],
                ],
                'variants' => [
                    [
                        'name' => '32GB RAM Upgrade',
                        'sku' => 'LAP-DELL-XPS15-001-V32',
                        'price_adjustment' => 300.00,
                    ],
                    [
                        'name' => '1TB SSD Upgrade',
                        'sku' => 'LAP-DELL-XPS15-001-S1T',
                        'price_adjustment' => 200.00,
                    ],
                ],
            ],
            [
                'name' => 'Wireless Mouse Logitech MX Master 3',
                'sku' => 'MOU-LOG-MX3-001',
                'description' => 'Ergonomic wireless mouse with precision tracking',
                'base_price' => 99.99,
                'batches' => [
                    [
                        'batch_number' => 'BATCH-2024-003',
                        'expiry_date' => null,
                        'purchase_price' => 65.00,
                        'quantity' => 50,
                    ],
                ],
                'variants' => [
                    [
                        'name' => 'Graphite',
                        'sku' => 'MOU-LOG-MX3-001-GR',
                        'price_adjustment' => 0.00,
                    ],
                    [
                        'name' => 'Pale Grey',
                        'sku' => 'MOU-LOG-MX3-001-PG',
                        'price_adjustment' => 0.00,
                    ],
                ],
            ],
            [
                'name' => 'USB-C Cable 2m',
                'sku' => 'CAB-USB-C-2M-001',
                'description' => 'High-speed USB-C cable for charging and data transfer',
                'base_price' => 19.99,
                'batches' => [
                    [
                        'batch_number' => 'BATCH-2024-004',
                        'expiry_date' => null,
                        'purchase_price' => 8.00,
                        'quantity' => 200,
                    ],
                ],
                'variants' => [],
            ],
            [
                'name' => 'Mechanical Keyboard Keychron K8',
                'sku' => 'KEY-KEY-K8-001',
                'description' => 'Wireless mechanical keyboard with RGB backlight',
                'base_price' => 89.99,
                'batches' => [
                    [
                        'batch_number' => 'BATCH-2024-005',
                        'expiry_date' => null,
                        'purchase_price' => 55.00,
                        'quantity' => 30,
                    ],
                ],
                'variants' => [
                    [
                        'name' => 'Brown Switch',
                        'sku' => 'KEY-KEY-K8-001-BR',
                        'price_adjustment' => 0.00,
                    ],
                    [
                        'name' => 'Blue Switch',
                        'sku' => 'KEY-KEY-K8-001-BL',
                        'price_adjustment' => 0.00,
                    ],
                ],
            ],
            [
                'name' => 'Monitor LG 27" 4K',
                'sku' => 'MON-LG-27-4K-001',
                'description' => '27-inch 4K UHD monitor with IPS panel',
                'base_price' => 399.99,
                'batches' => [
                    [
                        'batch_number' => 'BATCH-2024-006',
                        'expiry_date' => null,
                        'purchase_price' => 320.00,
                        'quantity' => 20,
                    ],
                ],
                'variants' => [],
            ],
            [
                'name' => 'Webcam Logitech C920',
                'sku' => 'CAM-LOG-C920-001',
                'description' => 'HD 1080p webcam with autofocus',
                'base_price' => 79.99,
                'batches' => [
                    [
                        'batch_number' => 'BATCH-2024-007',
                        'expiry_date' => null,
                        'purchase_price' => 50.00,
                        'quantity' => 40,
                    ],
                ],
                'variants' => [],
            ],
            [
                'name' => 'Headphones Sony WH-1000XM4',
                'sku' => 'HEA-SON-WH1000-001',
                'description' => 'Noise-cancelling wireless headphones',
                'base_price' => 349.99,
                'batches' => [
                    [
                        'batch_number' => 'BATCH-2024-008',
                        'expiry_date' => null,
                        'purchase_price' => 280.00,
                        'quantity' => 25,
                    ],
                ],
                'variants' => [
                    [
                        'name' => 'Black',
                        'sku' => 'HEA-SON-WH1000-001-BK',
                        'price_adjustment' => 0.00,
                    ],
                    [
                        'name' => 'Silver',
                        'sku' => 'HEA-SON-WH1000-001-SL',
                        'price_adjustment' => 20.00,
                    ],
                ],
            ],
            [
                'name' => 'Tablet Stand Adjustable',
                'sku' => 'STA-TAB-ADJ-001',
                'description' => 'Adjustable aluminum stand for tablets and phones',
                'base_price' => 29.99,
                'batches' => [
                    [
                        'batch_number' => 'BATCH-2024-009',
                        'expiry_date' => null,
                        'purchase_price' => 12.00,
                        'quantity' => 100,
                    ],
                ],
                'variants' => [],
            ],
            [
                'name' => 'Power Bank 20000mAh',
                'sku' => 'POW-20K-001',
                'description' => 'High-capacity portable power bank with fast charging',
                'base_price' => 49.99,
                'batches' => [
                    [
                        'batch_number' => 'BATCH-2024-010',
                        'expiry_date' => Carbon::now()->addYears(2)->format('Y-m-d'),
                        'purchase_price' => 25.00,
                        'quantity' => 75,
                    ],
                ],
                'variants' => [
                    [
                        'name' => 'Black',
                        'sku' => 'POW-20K-001-BK',
                        'price_adjustment' => 0.00,
                    ],
                    [
                        'name' => 'Blue',
                        'sku' => 'POW-20K-001-BL',
                        'price_adjustment' => 0.00,
                    ],
                ],
            ],
            [
                'name' => 'USB Flash Drive 128GB',
                'sku' => 'USB-128GB-001',
                'description' => 'High-speed USB 3.0 flash drive',
                'base_price' => 24.99,
                'batches' => [
                    [
                        'batch_number' => 'BATCH-2024-011',
                        'expiry_date' => null,
                        'purchase_price' => 12.00,
                        'quantity' => 150,
                    ],
                ],
                'variants' => [],
            ],
        ];

        foreach ($products as $productData) {
            $batches = $productData['batches'] ?? [];
            $variants = $productData['variants'] ?? [];
            unset($productData['batches'], $productData['variants']);

            $product = Product::updateOrCreate(
                ['sku' => $productData['sku']],
                $productData
            );

            // Create batches
            foreach ($batches as $batchData) {
                ProductBatch::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'batch_number' => $batchData['batch_number'],
                    ],
                    array_merge($batchData, ['product_id' => $product->id])
                );
            }

            // Create variants
            foreach ($variants as $variantData) {
                ProductVariant::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'sku' => $variantData['sku'],
                    ],
                    array_merge($variantData, ['product_id' => $product->id])
                );
            }
        }
    }
}
