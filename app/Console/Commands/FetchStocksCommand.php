<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use OTPHP\TOTP;

class FetchStocksCommand extends Command
{
    protected $signature = 'fetch:stocks';
    protected $description = 'Fetch and update stock prices from Angel One SmartAPI';

   public function handle()
{
    // Start log
    Log::channel('stocksprice')->info('--- Fetch started at ' . now() . ' ---');

    try {
        $clientCode  = env('ANGEL_CLIENT_CODE');
        $apiKey      = env('ANGEL_API_KEY');
        $totpSecret  = env('ANGEL_TOTP_SECRET');
        $password    = env('ANGEL_PASSWORD');
        $baseUrl     = env('ANGEL_BASE_URL', 'https://apiconnect.angelbroking.com');

        // 1️⃣ Generate TOTP (valid for 30 sec)
        $totp = TOTP::create($totpSecret);
        $totp->setPeriod(30);
        $otp = $totp->now();
        
        $this->info('Generated OTP: ' . $otp);
        Log::channel('stocksprice')->info('Generated OTP: ' . $otp);

        // 2️⃣ Login & get JWT
        try {
    $jwtResponse = Http::withHeaders([ 'X-ClientLocalIP'  => '127.0.0.1',
    'X-ClientPublicIP' => '127.0.0.1',
    'X-MACAddress'     => 'ab:cd:ef:12:34:56',
    'X-PrivateKey'     => $apiKey, // change from X-API-KEY to X-PrivateKey
    'X-UserType'       => 'USER',
    'X-SourceID'       => 'WEB',
    'Content-Type'     => 'application/json',
    'Accept'           => 'application/json',])
        ->timeout(30)
        ->throw()
        ->post("{$baseUrl}/rest/auth/angelbroking/user/v1/loginByPassword", [
            'clientcode' => $clientCode,
            'password'   => $password,
            'totp'       => $otp,
        ]);

    Log::channel('stocksprice')->info('LOGIN STATUS: ' . $jwtResponse->status());
    Log::channel('stocksprice')->info('LOGIN RAW BODY: ' . $jwtResponse->body());
} catch (\Throwable $e) {
    Log::channel('stocksprice')->error('HTTP LOGIN ERROR: ' . $e->getMessage());
    Log::channel('stocksprice')->error('HTTP LOGIN TRACE: ' . $e->getTraceAsString());
    $this->error('HTTP LOGIN ERROR: ' . $e->getMessage());
    return Command::FAILURE;
}

        // Log + show raw response
        $raw = $jwtResponse->body();
        Log::channel('stocksprice')->info("RAW LOGIN RESPONSE: " . $raw);
        $this->info("RAW LOGIN RESPONSE: " . $raw);

        if (!$jwtResponse->successful() || empty($jwtResponse['data']['jwtToken'] ?? null)) {
            Log::channel('stocksprice')->error('JWT fetch failed: ' . $raw);
            $this->error('JWT fetch failed: ' . $raw);
            return Command::FAILURE;
        }

        $jwtToken = $jwtResponse['data']['jwtToken'];

        // 3️⃣ Get all NSE tokens from stocks table
        $tokens = DB::table('stocks')
            ->where('exchange', 'NSE')
            ->pluck('token')
            ->toArray();

        if (empty($tokens)) {
            Log::channel('stocksprice')->warning('No tokens found in stocks table');
            $this->warn('No tokens found in stocks table');
            return Command::SUCCESS;
        }

        // 4️⃣ Chunk tokens to 100 per request
        $chunks = array_chunk($tokens, 50);
$updatedCount = 0;

foreach ($chunks as $index => $chunk) {

    // Make sure tokens are strings
    $chunk = array_map('strval', $chunk);

    $symbols = ['NSE' => $chunk];

    Log::channel('stocksprice')->info("CHUNK #{$index} - REQUEST TOKENS: " . implode(',', $chunk));

    $response = Http::withHeaders([
        'Authorization'    => "Bearer {$jwtToken}",
        'Content-Type'     => 'application/json',
        'Accept'           => 'application/json',
        'X-PrivateKey'     => $apiKey,
        'X-SourceID'       => 'WEB',
        'X-ClientLocalIP'  => '127.0.0.1',
        'X-ClientPublicIP' => '127.0.0.1',
        'X-MACAddress'     => 'ab:cd:ef:12:34:56',
        'X-UserType'       => 'USER',
    ])->post("{$baseUrl}/rest/secure/angelbroking/market/v1/quote", [
        'mode'           => 'FULL',
        'exchangeTokens' => $symbols,
    ]);

    if (!$response->successful()) {
        Log::channel('stocksprice')->error(
            "CHUNK #{$index} - Quote fetch failed: STATUS " . $response->status() . ' — ' . $response->body()
        );
        continue;
    }

    $data = $response->json();
    $fetched = $data['data']['fetched'] ?? [];

    Log::channel('stocksprice')->info("CHUNK #{$index} - FETCHED COUNT: " . count($fetched));

    if (empty($fetched)) {
        // log entire data for one empty chunk to see structure
        Log::channel('stocksprice')->warning("CHUNK #{$index} - NO FETCHED ITEMS. FULL RESPONSE: " . json_encode($data));
        continue;
    }

    // Log a sample item to compare
    Log::channel('stocksprice')->info("CHUNK #{$index} - SAMPLE FETCHED ITEM: " . json_encode($fetched[0]));

    foreach ($fetched as $stock) {
        $symbolToken   = $stock['symbolToken'] ?? $stock['symbol'] ?? null;
        $tradingSymbol = $stock['tradingSymbol'] ?? $stock['tradingsymbol'] ?? null;

        if (!$symbolToken) {
            Log::channel('stocksprice')->warning('Missing symbolToken in item: ' . json_encode($stock));
            continue;
        }

        DB::table('stock_prices')->updateOrInsert(
            ['token' => $symbolToken],
            [
                'symbol'      => $tradingSymbol ?? '',
                'name'        => $tradingSymbol ?? '',
                'exchange'    => $stock['exchange'] ?? 'NSE',
                'last_price'  => isset($stock['ltp']) ? (float) $stock['ltp'] : 0,
                'open_price'  => isset($stock['open']) ? (float) $stock['open'] : 0,
                'high_price'  => isset($stock['high']) ? (float) $stock['high'] : 0,
                'low_price'   => isset($stock['low']) ? (float) $stock['low'] : 0,
                'close_price' => isset($stock['close']) ? (float) $stock['close'] : 0,
                'updated_at'  => now(),
                'created_at'  => now(),
            ]
        );

        $updatedCount++;
    }

    sleep(1);
}

        Log::channel('stocksprice')->info("✅ Updated {$updatedCount} stock price records successfully.");
        $this->info("✅ Updated {$updatedCount} stock price records successfully.");

        return Command::SUCCESS;

    } catch (\Throwable $e) {
        Log::channel('stocksprice')->error('fetchStockPrices error: ' . $e->getMessage());
        $this->error('fetchStockPrices error: ' . $e->getMessage());
        return Command::FAILURE;
    }
}

}
