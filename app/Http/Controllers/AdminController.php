<?php
namespace App\Http\Controllers;

use App\Models\Withdrawl;
use App\Models\Withdrawal;
use App\Models\PlanRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    // Admin Dashboard
  public function index()
{
    $planRequests = PlanRequest::with('user', 'plan')
                            ->latest()
                            ->get();

    $withdrawals  = Withdrawl::with('user')
                            ->latest()
                            ->get();
    //  dd($planRequests);
    return view('Admin.admin', compact('planRequests', 'withdrawals'));
}


    // Approve Plan Request
    public function approvePlanRequest($id)
    {
        $planRequest = PlanRequest::findOrFail($id);
    $planRequest->status = 'approved';
    $planRequest->save();


        return back()->with('success', 'Plan request approved!');
    }

    // Reject Plan Request
    public function rejectPlanRequest($id)
    {
        $planRequest = PlanRequest::findOrFail($id);
        $planRequest->update(['status' => 'rejected']);

        return back()->with('error', 'Plan request rejected!');
    }

    // Approve Withdrawal
    public function approveWithdrawal($id)
    {
        $withdrawal = Withdrawl::with('user')->findOrFail($id);
        $withdrawal->update(['status' => 'approved']);

        return back()->with('success', 'Withdrawal approved!');
    }

    // Reject Withdrawal
    public function rejectWithdrawal($id)
    {
        $withdrawal = Withdrawl::findOrFail($id);
        $withdrawal->update(['status' => 'rejected']);

        return back()->with('error', 'Withdrawal rejected!');
    }

    public function adminloginshow()
    {
        return view('Admin.login');
    }
 // Handle Admin Login
    public function adminLogin(Request $request)
    {
        // Validation
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Attempt login
        if (Auth::guard('admin')->attempt([
            'email' => $request->email,
            'password' => $request->password
        ])) {
            // ✅ صرف role == 1 کو allow کریں
            if (Auth::guard('admin')->user()->role == 1) {
                return redirect()->route('admin.index');
            } else {
                Auth::guard('admin')->logout();
                return redirect()->back()->withErrors([
                    'email' => 'You are not authorized as Admin.'
                ]);
            }
        }

        return redirect()->back()->withErrors([
            'email' => 'Invalid credentials.'
        ]);
    }
}
