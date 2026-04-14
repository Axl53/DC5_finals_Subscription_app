<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\Subscription;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
    public function run(): void
    {
        $subscription = Subscription::first();

        if ($subscription) {
            Invoice::create([
                'subscription_id' => $subscription->id,
                'user_id' => $subscription->user_id,
                'invoice_number' => 'INV-DEMO-0001',
                'invoice_date' => now()->toDateString(),
                'due_date' => now()->addDays(7)->toDateString(),
                'subtotal' => $subscription->amount,
                'tax' => 50.00,
                'total' => $subscription->amount + 50.00,
                'payment_status' => 'unpaid',
            ]);
        }
    }
}
