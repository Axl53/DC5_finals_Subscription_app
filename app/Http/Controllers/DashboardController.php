<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return Inertia::render('Dashboard', [
                'stats' => [
                    'users' => User::count(),
                    'plans' => Plan::count(),
                    'subscriptions' => Subscription::count(),
                    'invoices' => Invoice::count(),
                    'revenue' => Invoice::where('payment_status', 'paid')->sum('total'),
                ],
                'recentInvoices' => Invoice::with('user', 'subscription.plan')
                    ->latest()
                    ->take(5)
                    ->get(),
            ]);
        }

        return Inertia::render('Dashboard', [
            'stats' => [
                'mySubscriptions' => $user->subscriptions()->count(),
                'myInvoices' => $user->invoices()->count(),
                'paidInvoices' => $user->invoices()->where('payment_status', 'paid')->count(),
                'pendingInvoices' => $user->invoices()->where('payment_status', 'unpaid')->count(),
            ],
            'recentInvoices' => $user->invoices()
                ->with('subscription.plan')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
