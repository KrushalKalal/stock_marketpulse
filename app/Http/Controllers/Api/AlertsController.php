<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AlertsController extends Controller
{
    /**
     * List all alerts for the logged-in user
     */
    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized user'
            ], 401);
        }
        
        $alerts = Alert::where('user_id', $user->id)->get();

        return response()->json([
            'status' => true,
            'message' => 'Alerts fetched successfully',
            'data' => $alerts
        ], 200);
    }

    /**
     * Create a new alert
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'symbol' => 'required|string|max:50',
            'upperActive' => 'required|boolean',
            'upperPrice' => 'required|numeric|min:0',
            'lowerActive' => 'required|boolean',
            'lowerPrice' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();

        $alert = Alert::create([
            'user_id' => $user->id,
            'symbol' => $request->symbol,
            'upperActive' => $request->upperActive ?? false,
            'upperPrice' => $request->upperPrice ?? null,
            'lowerActive' => $request->lowerActive ?? false,
            'lowerPrice' => $request->lowerPrice ?? null,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Alert created successfully',
            'data' => $alert
        ], 201);
    }

    /**
     * Update an existing alert
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $alert = Alert::where('id', $request->id)->where('user_id', $user->id)->first();

        if (!$alert) {
            return response()->json([
                'status' => false,
                'message' => 'Alert not found or unauthorized'
            ], 404);
        }

        $alert->update([
            'symbol' => $request->symbol ?? $alert->symbol,
            'upperActive' => $request->has('upperActive') ? $request->upperActive : $alert->upperActive,
            'upperPrice' => $request->has('upperPrice') ? $request->upperPrice : $alert->upperPrice,
            'lowerActive' => $request->has('lowerActive') ? $request->lowerActive : $alert->lowerActive,
            'lowerPrice' => $request->has('lowerPrice') ? $request->lowerPrice : $alert->lowerPrice,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Alert updated successfully',
            'data' => $alert
        ]);
    }

    /**
     * Delete an alert
     */
    public function destroy($id)
    {
        $user = Auth::user();
        $alert = Alert::where('id', $id)->where('user_id', $user->id)->first();

        if (!$alert) {
            return response()->json([
                'status' => false,
                'message' => 'Alert not found or unauthorized'
            ], 404);
        }

        $alert->delete();

        return response()->json([
            'status' => true,
            'message' => 'Alert deleted successfully'
        ], 200);
    }
}