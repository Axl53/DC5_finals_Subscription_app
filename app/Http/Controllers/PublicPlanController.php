<?php

namespace App\Http\Controllers;

use App\Models\Plan;

class PublicPlanController extends Controller
{
    public function index()
    {
        return response()->json(
            Plan::where('status', 'active')
                ->latest()
                ->get(['id', 'name', 'description', 'price', 'billing_cycle', 'duration_in_days', 'max_users'])
        );
    }
}
