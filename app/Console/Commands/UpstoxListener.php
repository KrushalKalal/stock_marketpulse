<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use WebSocket\Client;
use App\Models\UpstoxToken;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis; // ya event broadcast

class UpstoxListener extends Command
{
    protected $signature = 'upstox:listen';
    protected $description = 'Listen to Upstox WebSocket & broadcast ticks';

    public function handle()
    {
        $tokenModel = UpstoxToken::first();

        if (!$tokenModel) {
            $this->error('No Upstox access token found. Run OAuth flow first.');
            return;
        }

        $accessToken = $tokenModel->access_token;

        $client = new Client("wss://api.upstox.com/v2/market-data-feed?token={$accessToken}");

        // Subscribe to instruments
        $client->send(json_encode([
            "guid" => "abc123",
            "method" => "sub",
            "data" => [
                "instrumentKeys" => [
                    "NSE_INDEX|NIFTY_50",
                    "NSE_INDEX|BANKNIFTY",
                    
                ]
            ]
        ]));

        $this->info('Listening to Upstox WS...');

        while (true) {
            try {
                $response = $client->receive();
                $tick = json_decode($response, true);

                // Option 1: Redis publish
                Redis::publish('market-ticks', json_encode($tick));

                // Option 2: Direct event broadcast
                // event(new \App\Events\MarketTickEvent($tick));

            } catch (\Exception $e) {
                Log::error('Upstox WS error: ' . $e->getMessage());
                sleep(2);
                // TODO: reconnect logic
            }
        }
    }
}
