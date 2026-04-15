<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use OTPHP\TOTP;

class SmartApiController extends Controller
{
    private $apiBase = 'https://apiconnect.angelone.in';
    private $clientCode;
    private $apiKey;
    private $totpSecret;
    private $password;

    public function __construct()
    {
        $this->clientCode = env('ANGEL_CLIENT_CODE');
        $this->apiKey = env('ANGEL_API_KEY');
        $this->totpSecret = env('ANGEL_TOTP_SECRET');
        $this->password = env('ANGEL_PASSWORD');
    }

    public function fetchStockPrices()
{
    try {
        // 1️⃣ Generate TOTP
        $totp = \OTPHP\TOTP::create($this->totpSecret);
        $totp->setPeriod(30);
        $currentTotp = $totp->now();

        // 2️⃣ Get JWT Token
        $jwtResponse = \Http::post($this->apiBase . '/rest/auth/angelbroking/user/v1/loginByPassword', [
            'clientcode' => $this->clientCode,
            'password'   => $this->password,
            'totp'       => $currentTotp,
        ]);

        if (!$jwtResponse->successful()) {
            \Log::error('JWT fetch failed: ' . $jwtResponse->body());
            return response()->json(['error' => 'JWT token fetch failed'], 400);
        }

        $jwtToken = $jwtResponse['data']['jwtToken'];

        // 3️⃣ Fetch all NSE tokens from DB
        $tokens = \DB::table('stocks')->where('exchange', 'NSE')->pluck('token')->toArray();

        if (empty($tokens)) {
            return response()->json(['error' => 'No tokens found in stocks table'], 404);
        }

        $chunkSize = 100; // ✅ fetch 100 at a time
        $chunks = array_chunk($tokens, $chunkSize);
        $updatedCount = 0;

        foreach ($chunks as $chunk) {
            $symbols = ['NSE' => $chunk];

            $response = \Http::withHeaders([
                'Authorization' => 'Bearer ' . $jwtToken,
                'Content-Type'  => 'application/json',
                'X-PrivateKey'  => $this->apiKey,
                'X-ClientLocalIP' => '127.0.0.1',
                'X-ClientPublicIP' => '127.0.0.1',
                'X-MACAddress' => 'AA-BB-CC-DD-EE-FF',
            ])->post($this->apiBase . '/rest/secure/angelbroking/market/v1/quote/', [
                'mode' => 'FULL',
                'exchangeTokens' => $symbols,
            ]);

            if (!$response->successful()) {
                \Log::error('Quote fetch failed for chunk: ' . json_encode($chunk));
                continue;
            }

            $data = $response->json();
            if (isset($data['data']['fetched'])) {
                foreach ($data['data']['fetched'] as $stock) {
                    \DB::table('stock_prices')->updateOrInsert(
                        ['symbol' => $stock['symbol']],
                        [
                            'name'        => $stock['tradingsymbol'] ?? '',
                            'exchange'    => $stock['exchange'] ?? 'NSE',
                            'last_price'  => $stock['ltp'] ?? 0,
                            'open_price'  => $stock['open'] ?? 0,
                            'high_price'  => $stock['high'] ?? 0,
                            'low_price'   => $stock['low'] ?? 0,
                            'close_price' => $stock['close'] ?? 0,
                            'updated_at'  => now(),
                        ]
                    );
                    $updatedCount++;
                }
            }

            // Delay 1s between chunks to avoid API rate limit
            sleep(1);
        }

        \Log::info("✅ Updated {$updatedCount} stock records successfully.");
        return response()->json(['message' => 'Stock prices updated successfully', 'updated' => $updatedCount]);

    } catch (\Throwable $e) {
        \Log::error('fetchStockPrices error: ' . $e->getMessage());
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

}
