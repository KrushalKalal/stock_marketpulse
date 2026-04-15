<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UpdateStockSymbolsCommand extends Command
{
    protected $signature = 'stocks:update-symbols';
    protected $description = 'Fetch all NSE symbols/tokens from Angel One Public Scripmaster JSON efficiently';

    public function handle()
    {
        $this->info('🔄 Fetching Angel One Scripmaster JSON...');

        $url = "https://margincalculator.angelbroking.com/OpenAPI_File/files/OpenAPIScripMaster.json";

        try {
            $jsonString = file_get_contents($url);

            if (!$jsonString) {
                $this->error("❌ Failed to fetch JSON");
                Log::error("❌ Failed to fetch JSON from {$url}");
                return Command::FAILURE;
            }

            // Remove leading/trailing brackets
            $jsonString = trim($jsonString, "[]");

            // Split each record by '},{'
            $records = explode('},{', $jsonString);

            $total = count($records);
            $this->info("📦 Total raw records: {$total}");

            $countInserted = 0;
            $countSkippedNonNSE = 0;
            $countFailed = 0;

            foreach ($records as $i => $record) {
                // Fix brackets for first/last
                if ($i == 0) {
                    $record .= '}';
                } elseif ($i == $total - 1) {
                    $record = '{' . $record;
                } else {
                    $record = '{' . $record . '}';
                }

                $item = json_decode($record, true);
                if (!$item || empty($item['token'])) {
                    $countFailed++;
                    continue;
                }

                // ✅ Filter only NSE
                $exchange = $item['exch_seg'] ?? null;
                if ($exchange !== 'NSE') {
                    $countSkippedNonNSE++;
                    continue;
                }

                try {
                    DB::table('stocks')->updateOrInsert(
                        [
                            'token'    => substr($item['token'], 0, 20),
                            'exchange' => substr($exchange, 0, 10),
                        ],
                        [
                            'symbol'          => substr($item['symbol'] ?? '', 0, 100),
                            'name'            => substr($item['name'] ?? '', 0, 255),
                            'expiry'          => $item['expiry'] ?? null,
                            'strike'          => isset($item['strike']) ? (float) $item['strike'] : null,
                            'lot_size'        => isset($item['lotsize']) ? (int) $item['lotsize'] : null,
                            'instrument_type' => $item['instrumenttype'] ?? null,
                            'tick_size'       => $item['tick_size'] ?? null,
                            'updated_at'      => now(),
                            // you can set created_at only on insert by using Eloquent model, but for DB::table you can do:
                            'created_at'      => now(),
                        ]
                    );

                    $countInserted++;
                } catch (\Throwable $e) {
                    $countFailed++;
                    Log::error('Insert failed', [
                        'error'  => $e->getMessage(),
                        'record' => $item,
                    ]);
                }
            }

            $this->info("🎉 NSE instruments inserted/updated: {$countInserted}");
            $this->info("⏭️ Non-NSE skipped: {$countSkippedNonNSE}");
            $this->info("⚠️ Failed/invalid: {$countFailed}");

            Log::info("Scripmaster import completed", [
                'inserted' => $countInserted,
                'skipped_non_nse' => $countSkippedNonNSE,
                'failed' => $countFailed,
            ]);

            return Command::SUCCESS;
        } catch (\Throwable $e) {
            $this->error("❌ Error: " . $e->getMessage());
            Log::error("Scripmaster Error: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
