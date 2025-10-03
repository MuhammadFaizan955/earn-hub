<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\PlanRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index()
{
    // just show blade file, JS will load data via API
    return view('User.plans');
}

public function getPlans()
{
    return response()->json(Plan::all());
}

public function store(Request $request)
{
    $request->validate([
        'plan_id' => 'required|exists:plans,id',
        'amount' => 'required|numeric',
        'txn_id' => 'required|string',
        'payment_method' => 'required|string',
    ]);

    $planRequest = PlanRequest::create([
        'user_id' => $request->user_id,
        'plan_id' => $request->plan_id,
        'amount' => $request->amount,
        'txn_id' => $request->txn_id,
        'payment_method' => $request->payment_method,
        'status' =>  $request->status ?? 'pending', // Default status
    ]);

    return response()->json(['message' => 'Plan request submitted successfully', 'data' => $planRequest], 201);
}
public function userRequests($userId) {
    $requests = PlanRequest::with('plan', 'user')
        ->where('user_id', $userId)
        ->get();
    return response()->json($requests);
}


    /**
     * Display the specified resource.
     */
    public function show(Plan $plan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Plan $plan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Plan $plan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Plan $plan)
    {
        //
    }
}
