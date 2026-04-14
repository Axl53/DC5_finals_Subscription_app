<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Starter Plan',
                'description' => 'Best for small businesses.',
                'price' => 499.00,
                'billing_cycle' => 'monthly',
                'duration_in_days' => 30,
                'max_users' => 5,
                'status' => 'active',
            ],
            [
                'name' => 'Business Plan',
                'description' => 'Ideal for growing teams.',
                'price' => 1499.00,
                'billing_cycle' => 'quarterly',
                'duration_in_days' => 90,
                'max_users' => 20,
                'status' => 'active',
            ],
            [
                'name' => 'Enterprise Plan',
                'description' => 'For large scale companies.',
                'price' => 4999.00,
                'billing_cycle' => 'yearly',
                'duration_in_days' => 365,
                'max_users' => 100,
                'status' => 'active',
            ],
        ];

        foreach ($plans as $plan) {
            Plan::create($plan);
        }
    }
}
