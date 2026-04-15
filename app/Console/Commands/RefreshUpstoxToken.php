<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\UpstoxToken;
use Carbon\Carbon;

class RefreshUpstoxToken extends Command
{
    protected $signature = 'upstox:refresh-token';
    protected $description = 'Refresh Upstox access token using refresh token';

    public function handle()
    {
        $token = UpstoxToken::first();

        if (!$token || !$token->refresh_token) {
            $this->error('No refresh token available');
            return;
        }

        // Agar expire ho gaya ya hone wala hai tabhi refresh karo
        if ($token->expires_at && $token->expires_at->gt(now()->addMinutes(5))) {
            $this->info('Token still valid, no refresh needed');
            return;
        }

        $response = Http::asForm()->post(env('UPSTOX_BASE_URL') . '/login/authorization/token', [
            'refresh_token'=> $token->refresh_token,
            'client_id'    => env('UPSTOX_API_KEY'),
            'client_secret'=> env('UPSTOX_API_SECRET'),
            'grant_type'   => 'refresh_token',
        ]);

        if ($response->failed()) {
            $this->error('Refresh failed: ' . $response->body());
            return;
        }

        $data = $response->json();

        $token->update([
            'access_token' => $data['access_token'],
            'refresh_token'=> $data['refresh_token'] ?? $token->refresh_token,
            'expires_in'   => $data['expires_in'] ?? null,
            'expires_at'   => isset($data['expires_in'])
                                ? now()->addSeconds($data['expires_in'])
                                : null,
        ]);

        $this->info('Token refreshed successfully');
    }
}
