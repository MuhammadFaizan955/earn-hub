<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class DashboardController extends Controller
{
    // Dashboard page show karega (Blade view)
    public function index()
    {
        return view('User.dashboard');
    }

    // Dashboard stats (JSON API for JS)
    public function stats()
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $user->load([
            'planRequests.plan' => fn($q) => $q->latest(),
            'withdrawals',
            'adViews'
        ]);

        // Active Plan (latest approved)
        $activePlan = $user->planRequests()
            ->where('status', 'approved')
            ->with('plan')
            ->latest()
            ->first();

        $todayEarnings = $user->adViews()
            ->whereDate('created_at', today())
            ->sum('reward');

        $totalViews = $user->adViews()->count();

        return response()->json([
            'balance' => $user->balance ?? 0,
            'total_earned' => $user->total_earned ?? 0,
            'today_earnings' => $todayEarnings,
            'total_views' => $totalViews,
            'active_plan' => $activePlan ? [
                'name' => $activePlan->plan->name,
                'daily_earning' => $activePlan->plan->daily_earning,
                'ads_per_day' => $activePlan->plan->ads_per_day,
                'purchased_at' => $activePlan->created_at,
                'today_views' => $user->adViews()
                    ->whereDate('created_at', today())
                    ->count(),
            ] : null,
            'recent_earnings' => $user->adViews()
                ->latest()
                ->take(10)
                ->get(['reward as amount', 'ad_id as source', 'created_at']),
        ]);
    }
}
