<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TradeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SmartApiController;
use App\Http\Controllers\UpstoxController;
use Illuminate\Support\Facades\Route;


Route::get('/', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/upstox/login', [UpstoxController::class, 'redirectToUpstox'])->name('upstox.login');
Route::get('/callback', [UpstoxController::class, 'handleCallback'])->name('upstox.callback');

Route::get('/fetch-stocks', [SmartApiController::class, 'fetchStockPrices']);

Route::get('/privacy-policy', [DashboardController::class, 'privacy_policy'])->name('privacy.policy');
Route::get('/terms-and-conditions', [DashboardController::class, 'terms_and_conditions'])->name('terms.and.conditions');

Route::prefix('admin')->group(function () {
    Route::middleware('auth:admin')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');
        
        Route::get('profile', [AuthController::class, 'profile'])->name('admin.profile');
        Route::post('update-profile', [AuthController::class, 'profile_update'])->name('admin.profile.update');
        Route::post('change-password', [AuthController::class, 'changePassword'])->name('admin.change.password');
        Route::get('logout', [AuthController::class, 'logout'])->name('admin.logout');
        Route::get('wallet-update', [AuthController::class, 'wallet_update'])->name('admin.wallet.update');

        Route::get('user-list', [UserController::class, 'user_list'])->name('admin.user.list');
        Route::post('users-status-update', [UserController::class, 'users_status_update'])->name('admin.users.status.update');
        
        Route::get('trade-list', [TradeController::class, 'trade_list'])->name('admin.trade.list');
        Route::get('holding-list/{id}', [TradeController::class, 'holding_list'])->name('admin.holding.list');
        Route::get('holding-details/{id}', [TradeController::class, 'holding_details'])->name('admin.holding.details');
        
        Route::get('/privacy-policy-details', [DashboardController::class, 'privacy_policy_details'])->name('admin.privacy.policy');
        Route::post('/update-privacy-policy', [DashboardController::class, 'update_privacy_policy'])->name('admin.update.privacy.policy');
        Route::get('/terms-and-conditions-details', [DashboardController::class, 'terms_and_conditions_details'])->name('admin.terms.and.conditions');
        Route::post('/update-terms-and-conditions', [DashboardController::class, 'update_terms_and_conditions'])->name('admin.update.terms.and.conditions');
    });
});