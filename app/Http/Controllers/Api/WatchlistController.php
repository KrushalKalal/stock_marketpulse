<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Watchlist;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class WatchlistController extends Controller
{
    /**
     * Display the user’s watchlist.
     */
    public function list(Request $request)
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized user'
            ], 401);
        }
        
        $watchlist = Watchlist::where('user_id', $user->id)->get();

        return response()->json([
            'status' => true,
            'message' => 'Watchlist fetched successfully',
            'data' => $watchlist
        ]);
    }

    /**
     * Add a symbol to the watchlist.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'symbol' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Prevent duplicates
        $exists = Watchlist::where('user_id', $request->user_id)
            ->where('symbol', $request->symbol)
            ->exists();

        if ($exists) {
            return response()->json([
                'status' => false,
                'message' => 'Symbol already exists in your watchlist'
            ], 409);
        }

        $watchlist = Watchlist::create([
            'user_id' => $request->user_id,
            'symbol' => strtoupper($request->symbol),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Symbol added to watchlist successfully',
            'data' => $watchlist
        ]);
    }

    /**
     * Remove a symbol from the watchlist.
     */
    public function destroy($id)
    {
        $watchlist = Watchlist::find($id);

        if (!$watchlist) {
            return response()->json([
                'status' => false,
                'message' => 'Watchlist entry not found'
            ], 404);
        }

        $watchlist->delete();

        return response()->json([
            'status' => true,
            'message' => 'Symbol removed from watchlist successfully'
        ]);
    }
}