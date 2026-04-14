<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/my-subscriptions', [SubscriptionController::class, 'index'])->name('my-subscriptions.index');
    Route::get('/my-invoices', [InvoiceController::class, 'index'])->name('my-invoices.index');
});

Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::resource('plans', PlanController::class)->except(['show']);
    Route::resource('subscriptions', SubscriptionController::class)->except(['show']);
    Route::resource('invoices', InvoiceController::class)->except(['show']);
});

if (file_exists(__DIR__.'/auth.php')) {
    require __DIR__.'/auth.php';
}
