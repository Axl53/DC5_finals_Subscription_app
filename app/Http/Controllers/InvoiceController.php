<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class InvoiceController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $invoices = Invoice::with('user', 'subscription.plan')->latest()->get();
        } else {
            $invoices = Invoice::with('user', 'subscription.plan')
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        }

        return Inertia::render('Invoices/Index', [
            'invoices' => $invoices,
        ]);
    }

    public function create()
    {
        return Inertia::render('Invoices/Create', [
            'subscriptions' => Subscription::with('user', 'plan')->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subscription_id' => 'required|exists:subscriptions,id',
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:invoice_date',
            'tax' => 'nullable|numeric|min:0',
            'payment_status' => 'required|in:unpaid,paid,overdue',
        ]);

        $subscription = Subscription::with('user')->findOrFail($validated['subscription_id']);
        $subtotal = $subscription->amount;
        $tax = $validated['tax'] ?? 0;
        $total = $subtotal + $tax;

        Invoice::create([
            'subscription_id' => $subscription->id,
            'user_id' => $subscription->user_id,
            'invoice_number' => 'INV-' . strtoupper(Str::random(10)),
            'invoice_date' => $validated['invoice_date'],
            'due_date' => $validated['due_date'],
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'payment_status' => $validated['payment_status'],
        ]);

        return redirect()->route('invoices.index')->with('success', 'Invoice created successfully.');
    }

    public function edit(Invoice $invoice)
    {
        return Inertia::render('Invoices/Edit', [
            'invoice' => $invoice->load('user', 'subscription.plan'),
            'subscriptions' => Subscription::with('user', 'plan')->latest()->get(),
        ]);
    }

    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'subscription_id' => 'required|exists:subscriptions,id',
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:invoice_date',
            'tax' => 'nullable|numeric|min:0',
            'payment_status' => 'required|in:unpaid,paid,overdue',
        ]);

        $subscription = Subscription::findOrFail($validated['subscription_id']);
        $subtotal = $subscription->amount;
        $tax = $validated['tax'] ?? 0;
        $total = $subtotal + $tax;

        $invoice->update([
            'subscription_id' => $subscription->id,
            'user_id' => $subscription->user_id,
            'invoice_date' => $validated['invoice_date'],
            'due_date' => $validated['due_date'],
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'payment_status' => $validated['payment_status'],
        ]);

        return redirect()->route('invoices.index')->with('success', 'Invoice updated successfully.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', 'Invoice deleted successfully.');
    }
}
