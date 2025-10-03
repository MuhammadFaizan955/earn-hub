<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    //
   public function index()
    {
        return view('User.index');
    }
    public function showLoginForm()
    {
        return view('Auth.login');
    }public function login(Request $request)
{
    // Validate request
    $validator = Validator::make($request->all(), [
        'email' => 'required|string|email',
        'password' => 'required|string|min:8',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'Validation failed',
            'errors' => $validator->errors()->all()
        ], 422);
    }

    // Attempt login
    if (Auth::attempt($request->only('email', 'password'))) {
        $user = Auth::user(); // logged-in user instance

        return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'user' => $user
        ], 200);
    }

    // If login fails
    return response()->json([
        'status' => false,
        'message' => 'Invalid credentials',
    ], 401);
}


    public function showRegisterForm()
    {
        return view('Auth.signup');
    }
    public function register(Request $request)
    {
        // Logic for user registration
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'full_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'jazzcash_number' => 'nullable|string|max:20',
        ]);
         if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
    }

        // Create user logic here
        $validator = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'jazzcash_number' => $request->jazzcash_number,
        ]);
        // return response()->json([
        //     'status' => true,
        //     'message' => 'User registered successfully',
        //     'user' => $user
        // ], 201);
        return redirect()->route('Auth.login')->with('success', 'Account created successfully! You can now login.');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('index');
    }

    public function adminlogout(Request $request)
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }
}
