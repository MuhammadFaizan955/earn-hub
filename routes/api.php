<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'stats'])->name('dashboard.stats');


Route::get('/plans', [PlanController::class, 'getPlans'])->name('plans.api');

// Store a new plan request
Route::post('/plan-requests', [PlanController::class, 'store'])->name('planrequest.store');

// Fetch plan requests of a specific user
Route::get('/plans/{user}', [PlanController::class, 'userRequests'])->name('planrequest.user');
