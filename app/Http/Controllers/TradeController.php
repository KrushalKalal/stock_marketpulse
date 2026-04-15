<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Holding;
use App\Models\User;
use Illuminate\Http\Request;

class TradeController extends Controller
{
    public function trade_list()
    {
        $users = User::withCount(['holdings', 'watchlist'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('trade.list', compact('users'));
    }

    public function holding_list($id)
    {
        $holdings = Holding::with(['soldHoldings', 'user'])
            ->where('user_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();
        return view('trade.holding-list', compact('holdings'));
    }

    public function holding_details($id)
    {
        $holding = Holding::with(['soldHoldings', 'user'])->findOrFail($id);
        return view('trade.holding-details', compact('holding'));
    }
}