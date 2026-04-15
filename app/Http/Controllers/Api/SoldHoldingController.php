<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Holding;
use App\Models\SoldHolding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class SoldHoldingController extends Controller
{
    public function list()
    {
        $user = Auth::user();

        $soldHoldings = SoldHolding::where('user_id', $user->id)->get();

        return response()->json([
            'status' => true,
            'message' => 'Sold holdings fetched successfully',
            'data' => $soldHoldings,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'holding_id' => 'required|exists:holdings,id',
            'symbol' => 'required|string|max:50',
            'avgPrice' => 'required|numeric|min:0',
            'sellPrice' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
            'pnl' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = Auth::user();
        $holding = Holding::where('user_id', $user->id)->where('id', $request->holding_id)->first();

        if (!$holding) {
            return response()->json([
                'status' => false,
                'message' => 'Holding not found',
            ], 404);
        }
        $totalSoldQuantity = SoldHolding::where('holding_id', $holding->id)->sum('quantity');

        // Check if the new sell quantity exceeds the remaining quantity
        if (($totalSoldQuantity + $request->quantity) > $holding->quantity) {
            return response()->json([
                'status' => false,
                'message' => 'Sell quantity exceeds available holding quantity',
                'available_quantity' => $holding->quantity - $totalSoldQuantity,
            ], 400);
        }
        
        $soldHolding = SoldHolding::create([
            'user_id' => $user->id,
            'holding_id' => $request->holding_id,
            'symbol' => $request->symbol,
            'avgPrice' => $request->avgPrice,
            'sellPrice' => $request->sellPrice,
            'quantity' => $request->quantity,
            'pnl' => $request->pnl,
        ]);
        
        $balance = $request->sellPrice * $request->quantity;
        $user->wallet_balance += $balance;
        $user->save();
        
        return response()->json([
            'status' => true,
            'message' => 'Sold holding added successfully',
            'data' => $soldHolding,
        ], 201);
    }
    
}