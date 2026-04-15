<?php

use App\Http\Controllers\Api\AlertsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\FollowController;
use App\Http\Controllers\Api\HoldingController;
use App\Http\Controllers\Api\LikeController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\SoldHoldingController;
use App\Http\Controllers\Api\WatchlistController;
use App\Http\Controllers\Api\StockController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/all-users', [AuthController::class, 'all_users']);
Route::get('/stocks', [StockController::class, 'allStocks']);
Route::middleware('auth:sanctum')->group(function () {
    
    Route::post('/wallet-update', [AuthController::class, 'wallet_update']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/profile-update', [AuthController::class, 'profile_update']);

    Route::post('/follow/{id}', [FollowController::class, 'followOrUnfollow']);
    Route::get('/followers', [FollowController::class, 'followersList']);
    Route::get('/following', [FollowController::class, 'followingList']);
    
    Route::get('/feed', [PostController::class, 'feed']);
    Route::get('/posts', [PostController::class, 'post_list']);
    Route::post('/create-posts', [PostController::class, 'create_post']);
    Route::delete('/posts-delete/{id}', [PostController::class, 'destroy_post']);
    
    Route::post('like-posts/{id}', [LikeController::class, 'likeOrUnlike']);
    
    Route::post('/add-comment', [CommentController::class, 'addComment']);
    Route::delete('/delete-comments/{id}', [CommentController::class, 'deleteComment']);
    
    Route::get('/alerts', [AlertsController::class, 'index']);
    Route::post('/alerts-store', [AlertsController::class, 'store']);
    Route::post('/alerts-update', [AlertsController::class, 'update']);
    Route::delete('/alerts-delete/{id}', [AlertsController::class, 'destroy']);

    Route::get('/holdings', [HoldingController::class, 'list']);
    Route::post('/holdings-store', [HoldingController::class, 'store']);
    
    Route::get('/sold-holdings', [SoldHoldingController::class, 'list']);
    Route::post('/sold-holdings-store', [SoldHoldingController::class, 'store']);
    
    Route::get('/watchlist', [WatchlistController::class, 'list']);
    Route::post('/watchlist-store', [WatchlistController::class, 'store']);
    Route::delete('/watchlist-delete/{id}', [WatchlistController::class, 'destroy']);;
});