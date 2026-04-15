<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PrivacyPolicy;
use App\Models\SoldHolding;
use App\Models\TermsCondition;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();
        $pendingWalletUpdates = User::sum('wallet_update_amount');
        $totalWalletAmount = ($totalUsers * 1000000) + $pendingWalletUpdates;
        $walletbalance = User::sum('wallet_balance');
        $usedAmount = $totalWalletAmount - $walletbalance;
        $newFundRequests = User::where('wallet_update_request', '0')->count();

        $profitTrades = SoldHolding::whereDate('created_at', today())
            ->whereColumn('sellPrice', '>', 'avgPrice')
            ->sum(DB::raw('(sellPrice - avgPrice) * quantity'));

        $lossTrades = SoldHolding::whereDate('created_at', today())
            ->whereColumn('sellPrice', '<', 'avgPrice')
            ->sum(DB::raw('(avgPrice - sellPrice) * quantity'));

        $topShares = SoldHolding::selectRaw('symbol, SUM((sellPrice - avgPrice) * quantity) as total_profit')
            ->whereDate('created_at', today())
            ->whereColumn('sellPrice', '>', 'avgPrice')
            ->groupBy('symbol')
            ->orderByDesc('total_profit')
            ->take(5)
            ->get();
        return view('dashboard', compact(
            'totalUsers',
            'totalWalletAmount',
            'usedAmount',
            'newFundRequests',
            'profitTrades',
            'lossTrades',
            'topShares'
        ));
    }
    public function privacy_policy_details(){
        $policy = PrivacyPolicy::latest()->first();
        return view('privacy_policy_update', compact('policy'));
    }
    public function terms_and_conditions_details(){
        $terms = TermsCondition::latest()->first();
        return view('terms_and_conditions_update', compact('terms'));
    }
    public function update_privacy_policy(Request $request)
    {
        $request->validate([
            'privacy_policy' => 'required|string',
        ]);

        $policy = PrivacyPolicy::first();
        if (!$policy) {
            $policy = new PrivacyPolicy();
            $policy->title = 'Privacy Policy';
        }

        $policy->content = $request->privacy_policy;
        $policy->save();

        return response()->json([
            'success' => true,
            'message' => 'Privacy Policy updated successfully.'
        ]);
    }
    public function update_terms_and_conditions(Request $request)
    {
        $request->validate([
            'terms_conditions' => 'required|string',
        ]);

        $terms = TermsCondition::first();
        if (!$terms) {
            $terms = new TermsCondition();
            $terms->title = 'Terms & Conditions';
        }

        $terms->content = $request->terms_conditions;
        $terms->save();

        return response()->json([
            'success' => true,
            'message' => 'Terms & Conditions updated successfully.'
        ]);
    }
    public function privacy_policy()
    {
        $policy = PrivacyPolicy::first();
        return view('privacy_policy', compact('policy'));
    }

    public function terms_and_conditions()
    {
        $terms = TermsCondition::first();
        return view('terms_and_conditions', compact('terms'));
    }
}