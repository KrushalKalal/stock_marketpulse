<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\IndexStock;
use Illuminate\Support\Facades\Log;

class FetchIndexStocksCommand extends Command
{
    protected $signature = 'fetch:index-stocks';
    protected $description = 'Fetch index stocks for Nifty 50, Nifty 100, Bank Nifty, MIDCAP 100, SMALLCAP 100';

    public function handle()
    {
        Log::channel('stocks')->info('✅ Cron running: fetch:index-stocks at ' . now());
        $this->info('Logged cron start');

        $apis = [
            'nifty_50'           => 'https://www.nseindia.com/api/equity-stockIndices?index=NIFTY%2050',
            'nifty_100'          => 'https://www.nseindia.com/api/equity-stockIndices?index=NIFTY%20100',
            'bank_nifty'         => 'https://www.nseindia.com/api/equity-stockIndices?index=NIFTY%20BANK',
            'nifty_midcap_100'   => 'https://www.nseindia.com/api/equity-stockIndices?index=NIFTY%20MIDCAP%20100',
            'nifty_smallcap_100' => 'https://www.nseindia.com/api/equity-stockIndices?index=NIFTY%20SMALLCAP%20100',
        ];

        // ⏱️ internal loop for sub-minute refresh
        $startTime = microtime(true);
        $maxDurationSeconds = 55;   // keep some gap before next cron
        $intervalSeconds = 1;       // hit APIs every 2 seconds (be careful!)

        while (true) {
            $now = microtime(true);
            $elapsed = $now - $startTime;

            if ($elapsed >= $maxDurationSeconds) {
                $this->info("⏹️ Max duration reached ({$maxDurationSeconds}s), exiting command.");
                Log::channel('stocks')->info("⏹️ fetch:index-stocks loop stopped after {$elapsed} seconds.");
                break;
            }

            $this->info('🔁 Fetching index stocks cycle at ' . now());
            Log::channel('stocks')->info('🔁 Fetching index stocks cycle at ' . now());

            foreach ($apis as $type => $apiUrl) {
                $this->fetchAndSaveStocks($type, $apiUrl);
            }

            // Sleep for interval before next cycle
            $this->info("😴 Sleeping for {$intervalSeconds} seconds...");
            sleep($intervalSeconds);
        }

        $this->info("✅ Index stocks loop completed.");
        Log::channel('stocks')->info('✅ Index stocks loop completed at ' . now());

        return Command::SUCCESS;
    }

    private function fetchAndSaveStocks($type, $apiUrl)
    {
        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
                'Accept' => 'application/json',
                'Referer' => 'https://www.nseindia.com',
                'X-Requested-With' => 'XMLHttpRequest',
            ])->timeout(5)->withoutVerifying()->get($apiUrl);
        } catch (\Throwable $e) {
            Log::channel('stocks')->error("❌ Exception while fetching {$type}: " . $e->getMessage());
            $this->error("Exception while fetching {$type}: " . $e->getMessage());
            return;
        }

        if (!$response->successful()) {
            Log::channel('stocks')->error("❌ Failed fetching {$type} | Status: " . $response->status());
            $this->error("Failed fetching {$type} | Status: " . $response->status());
            return;
        }

        $payload = $response->json();

        if (!isset($payload['data'])) {
            Log::channel('stocks')->error("❌ Invalid API response for {$type}");
            $this->error("Invalid API response for {$type}");
            return;
        }

        $timestamp = isset($payload['timestamp'])
            ? date('Y-m-d H:i:s', strtotime($payload['timestamp']))
            : now();

        foreach ($payload['data'] as $item) {
            $this->saveStock($type, $timestamp, $item);
        }

        Log::channel('stocks')->info("✅ {$type} stocks fetched and updated (" . count($payload['data']) . " records)");
    }

    private function saveStock($stockFrom, $timestamp, $item)
    {
        $data = [
            'stock_from' => $stockFrom,
            'timestamp' => $timestamp,
            'priority' => $item['priority'] ?? null,
            'symbol' => $item['symbol'] ?? null,
            'identifier' => $item['identifier'] ?? null,
            'series' => $item['series'] ?? null,
            'last_update_time' => isset($item['lastUpdateTime'])
                ? date('Y-m-d H:i:s', strtotime($item['lastUpdateTime']))
                : null,
            'open' => $item['open'] ?? null,
            'day_high' => $item['dayHigh'] ?? null,
            'day_low' => $item['dayLow'] ?? null,
            'last_price' => $item['lastPrice'] ?? null,
            'previous_close' => $item['previousClose'] ?? null,
            'change_val' => $item['change'] ?? null,
            'p_change' => $item['pChange'] ?? null,
            'ffmc' => $item['ffmc'] ?? null,
            'year_high' => $item['yearHigh'] ?? null,
            'year_low' => $item['yearLow'] ?? null,
            'total_traded_volume' => $item['totalTradedVolume'] ?? null,
            'stock_ind_close_price' => $item['stockIndClosePrice'] ?? null,
            'total_traded_value' => $item['totalTradedValue'] ?? null,
            'near_wkh' => $item['nearWKH'] ?? null,
            'near_wkl' => $item['nearWKL'] ?? null,
            'per_change_365d' => $item['perChange365d'] ?? null,
            'per_change_30d' => $item['perChange30d'] ?? null,
            'date_365d_ago' => isset($item['date365dAgo']) ? date('Y-m-d', strtotime($item['date365dAgo'])) : null,
            'date_30d_ago' => isset($item['date30dAgo']) ? date('Y-m-d', strtotime($item['date30dAgo'])) : null,
            'chart_today_path' => $item['chartTodayPath'] ?? null,
            'chart_30d_path' => $item['chart30dPath'] ?? null,
            'chart_365d_path' => $item['chart365dPath'] ?? null,
        ];

        if (isset($item['meta'])) {
            $meta = $item['meta'];
            $data = array_merge($data, [
                'meta_company_name' => $meta['companyName'] ?? null,
                'meta_industry' => $meta['industry'] ?? null,
                'meta_isin' => $meta['isin'] ?? null,
                'meta_slb_isin' => $meta['slb_isin'] ?? null,
                'meta_listing_date' => $meta['listingDate'] ?? null,
                'meta_is_fno_sec' => $meta['isFNOSec'] ?? null,
                'meta_is_ca_sec' => $meta['isCASec'] ?? null,
                'meta_is_slb_sec' => $meta['isSLBSec'] ?? null,
                'meta_is_debt_sec' => $meta['isDebtSec'] ?? null,
                'meta_is_suspended' => $meta['isSuspended'] ?? null,
                'meta_is_etf_sec' => $meta['isETFSec'] ?? null,
                'meta_is_delisted' => $meta['isDelisted'] ?? null,
                'meta_is_municipal_bond' => $meta['isMunicipalBond'] ?? null,
                'meta_is_hybrid_symbol' => $meta['isHybridSymbol'] ?? null,
                'meta_segment' => $meta['segment'] ?? null,
                'meta_active_series' => $meta['activeSeries'] ?? null,
                'meta_debt_series' => $meta['debtSeries'] ?? null,
                'meta_temp_suspended_series' => $meta['tempSuspendedSeries'] ?? null,
                'meta_equity_time' => $meta['quotepreopenstatus']['equityTime'] ?? null,
                'meta_preopen_time' => $meta['quotepreopenstatus']['preOpenTime'] ?? null,
                'meta_preopen_flag' => $meta['quotepreopenstatus']['QuotePreOpenFlag'] ?? null,
            ]);
        }

        IndexStock::updateOrCreate(
            [
                'symbol' => $data['symbol'],
                'stock_from' => $data['stock_from'],
            ],
            $data
        );
    }
}
