<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\User;
use Illuminate\Http\Request;

class AdController extends Controller
{
    //
    public function all()
{
    return response()->json(Ad::all());
}
public function watch(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'ad_id' => 'required|exists:ads,id',
    ]);

    $user = User::findOrFail($request->user_id);
    $ad = Ad::findOrFail($request->ad_id);

    // Active plan
    $activePlan = $user->planRequests()
        ->where('status', 'approved')
        ->with('plan')
        ->latest()
        ->first();

    if (!$activePlan) {
        return response()->json(['success' => false, 'message' => 'No active plan.'], 400);
    }

    // Check daily ad limit
    $todayViews = $user->adViews()->whereDate('created_at', today())->count();
    if ($todayViews >= $activePlan->plan->ads_per_day) {
        return response()->json(['success' => false, 'message' => 'Daily ad limit reached.'], 400);
    }

    $perAdEarning = $activePlan->plan->daily_earning / $activePlan->plan->ads_per_day;

    // Save ad view
    $user->adViews()->create([
        'ad_id' => $ad->id,
        'reward' => $perAdEarning,
    ]);

    // Update balance
    $user->balance += $perAdEarning;
    $user->total_earned += $perAdEarning;
    $user->save();

    return response()->json(['success' => true, 'reward' => $perAdEarning]);
}


}
