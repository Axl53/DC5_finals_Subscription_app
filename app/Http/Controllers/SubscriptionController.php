<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class SubscriptionController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $subscriptions = Subscription::with('user', 'plan')->latest()->get();
        } else {
            $subscriptions = Subscription::with('user', 'plan')
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        }

        return Inertia::render('Subscriptions/Index', [
            'subscriptions' => $subscriptions,
        ]);
    }

    public function create()
    {
        return Inertia::render('Subscriptions/Create', [
            'users' => User::select('id', 'name')->orderBy('name')->get(),
            'plans' => Plan::where('status', 'active')->select('id', 'name', 'price', 'duration_in_days')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'plan_id' => 'required|exists:plans,id',
            'start_date' => 'required|date',
            'status' => 'required|in:active,pending,cancelled,expired',
        ]);

        $plan = Plan::findOrFail($validated['plan_id']);

        $validated['end_date'] = now()->parse($validated['start_date'])->addDays($plan->duration_in_days)->toDateString();
        $validated['amount'] = $plan->price;
        $validated['reference_no'] = 'SUB-' . strtoupper(Str::random(10));

        Subscription::create($validated);

        return redirect()->route('subscriptions.index')->with('success', 'Subscription created successfully.');
    }

    public function edit(Subscription $subscription)
    {
        return Inertia::render('Subscriptions/Edit', [
            'subscription' => $subscription->load('user', 'plan'),
            'users' => User::select('id', 'name')->orderBy('name')->get(),
            'plans' => Plan::where('status', 'active')->select('id', 'name', 'price', 'duration_in_days')->get(),
        ]);
    }

    public function update(Request $request, Subscription $subscription)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'plan_id' => 'required|exists:plans,id',
            'start_date' => 'required|date',
            'status' => 'required|in:active,pending,cancelled,expired',
        ]);

        $plan = Plan::findOrFail($validated['plan_id']);

        $validated['end_date'] = now()->parse($validated['start_date'])->addDays($plan->duration_in_days)->toDateString();
        $validated['amount'] = $plan->price;

        $subscription->update($validated);

        return redirect()->route('subscriptions.index')->with('success', 'Subscription updated successfully.');
    }

    public function destroy(Subscription $subscription)
    {
        $subscription->delete();

        return redirect()->route('subscriptions.index')->with('success', 'Subscription deleted successfully.');
    }
}
