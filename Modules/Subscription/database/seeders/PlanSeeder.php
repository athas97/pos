<?php

namespace Modules\Subscription\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Subscription\Models\Plan;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Starter',
                'stripe_price_id' => null, // Set after creating in Stripe
                'stripe_product_id' => null,
                'price' => 9.99,
                'currency' => 'usd',
                'interval' => 'month',
                'interval_count' => 1,
                'description' => 'Perfect for small businesses getting started',
                'features' => [
                    'Up to 5 users',
                    'Up to 100 products',
                    'Basic reporting',
                    'Email support',
                ],
                'is_active' => true,
                'max_users' => 5,
                'max_products' => 100,
                'max_stores' => 1,
            ],
            [
                'name' => 'Professional',
                'stripe_price_id' => null,
                'stripe_product_id' => null,
                'price' => 29.99,
                'currency' => 'usd',
                'interval' => 'month',
                'interval_count' => 1,
                'description' => 'Ideal for growing businesses',
                'features' => [
                    'Up to 25 users',
                    'Unlimited products',
                    'Advanced reporting',
                    'Priority support',
                    'Multi-store support',
                ],
                'is_active' => true,
                'max_users' => 25,
                'max_products' => null,
                'max_stores' => 5,
            ],
            [
                'name' => 'Enterprise',
                'stripe_price_id' => null,
                'stripe_product_id' => null,
                'price' => 99.99,
                'currency' => 'usd',
                'interval' => 'month',
                'interval_count' => 1,
                'description' => 'For large organizations with advanced needs',
                'features' => [
                    'Unlimited users',
                    'Unlimited products',
                    'Custom reporting',
                    '24/7 phone support',
                    'Unlimited stores',
                    'API access',
                    'Custom integrations',
                ],
                'is_active' => true,
                'max_users' => null,
                'max_products' => null,
                'max_stores' => null,
            ],
            [
                'name' => 'Starter (Annual)',
                'stripe_price_id' => null,
                'stripe_product_id' => null,
                'price' => 99.99,
                'currency' => 'usd',
                'interval' => 'year',
                'interval_count' => 1,
                'description' => 'Starter plan billed annually (save 17%)',
                'features' => [
                    'Up to 5 users',
                    'Up to 100 products',
                    'Basic reporting',
                    'Email support',
                ],
                'is_active' => true,
                'max_users' => 5,
                'max_products' => 100,
                'max_stores' => 1,
            ],
            [
                'name' => 'Professional (Annual)',
                'stripe_price_id' => null,
                'stripe_product_id' => null,
                'price' => 299.99,
                'currency' => 'usd',
                'interval' => 'year',
                'interval_count' => 1,
                'description' => 'Professional plan billed annually (save 17%)',
                'features' => [
                    'Up to 25 users',
                    'Unlimited products',
                    'Advanced reporting',
                    'Priority support',
                    'Multi-store support',
                ],
                'is_active' => true,
                'max_users' => 25,
                'max_products' => null,
                'max_stores' => 5,
            ],
            [
                'name' => 'Enterprise (Annual)',
                'stripe_price_id' => null,
                'stripe_product_id' => null,
                'price' => 999.99,
                'currency' => 'usd',
                'interval' => 'year',
                'interval_count' => 1,
                'description' => 'Enterprise plan billed annually (save 17%)',
                'features' => [
                    'Unlimited users',
                    'Unlimited products',
                    'Custom reporting',
                    '24/7 phone support',
                    'Unlimited stores',
                    'API access',
                    'Custom integrations',
                ],
                'is_active' => true,
                'max_users' => null,
                'max_products' => null,
                'max_stores' => null,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(
                ['name' => $plan['name'], 'interval' => $plan['interval']],
                $plan
            );
        }
    }
}
