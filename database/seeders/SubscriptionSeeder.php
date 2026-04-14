<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;

class SubscriptionSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'user@example.com')->first();
        $plan = Plan::first();

        if ($user && $plan) {
            Subscription::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'start_date' => now()->toDateString(),
                'end_date' => now()->addDays($plan->duration_in_days)->toDateString(),
                'status' => 'active',
                'amount' => $plan->price,
                'reference_no' => 'SUB-DEMO-0001',
            ]);
        }
    }
}
