<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;

class DashboardStatsController extends Controller
{
    public function __invoke()
    {
        return response()->json([
            'users' => User::count(),
            'plans' => Plan::count(),
            'subscriptions' => Subscription::count(),
            'invoices' => Invoice::count(),
            'revenue' => Invoice::where('payment_status', 'paid')->sum('total'),
        ]);
    }
}
