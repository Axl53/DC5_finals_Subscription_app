<?php

use App\Http\Controllers\Api\DashboardStatsController;
use App\Http\Controllers\PublicPlanController;
use Illuminate\Support\Facades\Route;

Route::get('/public/plans', [PublicPlanController::class, 'index']);
Route::middleware('auth:sanctum')->get('/dashboard-stats', DashboardStatsController::class);
