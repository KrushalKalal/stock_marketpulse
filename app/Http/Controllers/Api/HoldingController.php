<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Holding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class HoldingController extends Controller
{
    public function list(Request $request)
    {
        $user = Auth::user();
        $holdings = Holding::with('soldHoldings')
            ->where('user_id', $user->id)
            ->get()
            ->map(function ($holding) {
                $totalSoldQty = $holding->soldHoldings->sum('quantity');
                $holding->quantity = max(0, $holding->quantity - $totalSoldQty);
                unset($holding->soldHoldings);
                return $holding;
            })
            ->filter(fn($holding) => $holding->quantity > 0)
            ->values();

        return response()->json([
            'status' => true,
            'message' => 'Holdings fetched successfully',
            'data' => $holdings,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'symbol' => 'required|string|max:50',
            'avgPrice' => 'required|numeric|min:0',
            'ltp' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = Auth::user();
        $totalCost = $request->ltp * $request->quantity;

        // ✅ Check wallet balance
        if ($user->wallet_balance < $totalCost) {
            return response()->json([
                'status' => false,
                'message' => 'Insufficient wallet balance',
            ], 400);
        }

        // ✅ Deduct wallet amount
        $user->wallet_balance -= $totalCost;
        $user->save();

        // ✅ Check if the user already holds the same symbol
        $existingHolding = Holding::where('user_id', $user->id)
            ->where('symbol', $request->symbol)
            ->first();

        if ($existingHolding) {                       
            $newQuantity = $existingHolding->quantity + $request->quantity;
            $existingHolding->update([
                'avgPrice' => $request->ltp,
                'ltp' => $request->ltp,
                'quantity' => $newQuantity,
            ]);

            $holding = $existingHolding;
            $message = 'Holding updated successfully';
        } else {
            // ✅ Create new holding
            $holding = Holding::create([
                'user_id' => $user->id,
                'symbol' => $request->symbol,
                'avgPrice' => $request->avgPrice,
                'ltp' => $request->ltp,
                'quantity' => $request->quantity,
            ]);

            $message = 'Holding added successfully';
        }

        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $holding,
        ], 201);
    }
}