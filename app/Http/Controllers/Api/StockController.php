<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IndexStock;
use Illuminate\Http\Request;

class StockController extends Controller
{
   public function allStocks(Request $request)
{
    $stockFrom = $request->query('stock_from'); 
    $search = $request->query('search'); 

    $query = IndexStock::query();

    if ($stockFrom) {
        $query->where('stock_from', $stockFrom);
    }

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('symbol', 'like', "%{$search}%")
              ->orWhere('meta_company_name', 'like', "%{$search}%");
        });
    }

    // Logic handling
    if ($stockFrom) {
        // 🟢 When filtering by specific index → show all (no dedupe)
        $stocks = $query->orderBy('timestamp', 'desc')
                        ->orderBy('id', 'asc')
                        ->get();
    } elseif ($search) {
        // 🟢 When searching → unique per symbol
        $stocks = $query->orderBy('timestamp', 'desc')
                        ->get()
                        ->unique('symbol')
                        ->values();
    } else {
        // 🟢 When no filter → show latest unique list
        $stocks = $query->orderBy('timestamp', 'desc')
                        ->get()
                        ->unique(fn($item) => $item->symbol . '_' . $item->stock_from)
                    ->values();
    }

    $count = $stocks->count();

    return response()->json([
        'status' => true,
        'count' => $count,
        'data' => $stocks
    ]);
}

}
