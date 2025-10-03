<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\AdminController;
use Illuminate\Container\Attributes\Auth;
use App\Http\Controllers\WithdrawController;
use App\Http\Controllers\DashboardController;

// Route::get('/', function () {
//     return view('welcome');
// });
//

// Admin Routes
Route::group(['prefix' => 'admin'], function () {


                Route::group(['middleware' => 'admin.guest'], function () {
 Route::get('/login', [AdminController::class, 'adminloginshow'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'adminlogin'])->name('admin.login.post');
});
   Route::group(['middleware' => 'admin.auth'], function () {

 Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/plan-requests/{id}/approve', [AdminController::class, 'approvePlanRequest'])->name('admin.planRequests.approve');
    Route::post('/plan-requests/{id}/reject', [AdminController::class, 'rejectPlanRequest'])->name('admin.planRequests.reject');

    Route::post('/withdrawals/{id}/approve', [AdminController::class, 'approveWithdrawal'])->name('admin.withdrawals.approve');
    Route::post('/withdrawals/{id}/reject', [AdminController::class, 'rejectWithdrawal'])->name('admin.withdrawals.reject');
    Route::get('/logout', [AuthController::class, 'adminlogout'])->name('admin.logout');
});

});

  Route::group(['prefix' => 'user'], function () {
Route::get('/profile', function () {
    return view('User.profile');
});

// Routes for authenticated users
 Route::group(['middleware' => 'auth'], function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/api/dashboard', [DashboardController::class, 'stats'])->name('dashboard.stats');

    // Withdraw
    Route::get('withdraw', [WithdrawController::class, 'index'])->name('withdraw.index');
    Route::post('withdraw', [WithdrawController::class, 'store'])->name('withdraw.store');

    // Plans
    Route::get('/plans', [PlanController::class, 'index'])->name('plans.index');

    // Logout
    Route::get('/logout', [AuthController::class, 'logout'])->name('auth.logout');
});

// Routes for guests (not logged in)
 Route::group(['middleware' => 'guest'], function () {
    Route::get('/index', [AuthController::class , 'index'])->name('index');
    Route::get('/login', [AuthController::class , 'showLoginForm'])->name('Auth.login');
    Route::post('/login', [AuthController::class , 'login'])->name('Auth.login.post');
    Route::get('/signup', [AuthController::class , 'showRegisterForm'])->name('Auth.register');
    Route::post('/signup', [AuthController::class , 'register'])->name('Auth.register.post');
 });
  });
