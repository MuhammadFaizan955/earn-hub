<?php

namespace App\Http\Controllers;

use App\Models\Withdraw;
use App\Models\Withdrawl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class WithdrawController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $withdrawals = Withdrawl::where('user_id', Auth::user()->id)->get();
        return view('User.withdraw', compact('withdrawals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
      $validator =  Validator::make($request->all(), [
            'amount' => 'required|numeric|min:10',
            'method' => 'required|string',
            'account' => 'required|string',
        ]);
        $withdraw = new Withdrawl();
        $withdraw->user_id = Auth::user()->id;
        $withdraw->amount = $request->amount;
        $withdraw->method = $request->method;
        $withdraw->account_name = $request->account_name;
        $withdraw->account_number = $request->account_number;
        $withdraw->status = 'pending';
        $withdraw->save();
    }



    /**
     * Display the specified resource.
     */
    public function show(Withdrawl $withdraw)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Withdrawl $withdraw)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Withdrawl $withdraw)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Withdrawl $withdraw)
    {
        //
    }
}
