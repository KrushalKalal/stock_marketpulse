<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\UpstoxToken;
use Carbon\Carbon;

class UpstoxController extends Controller
{
    public function redirectToUpstox()
    {
       $clientId = 'e0d61c17-4eb0-4188-aed8-74af031d2eeb';
    $redirectUri = 'https://qubetatechnolab.com/callback';

    
        $query = http_build_query([
            'client_id'     => $clientId,
        'response_type' => 'code',
        'redirect_uri'  => $redirectUri,
        ]);
        
        //   return $query;

        return redirect("https://api.upstox.com/v2/login/authorization/dialog?{$query}");
    }

    public function handleCallback(Request $request)
    {
        $code = $request->get('code');

        if (!$code) {
            return response()->json(['error' => 'Code missing'], 400);
        }

        // Exchange code for access_token
        $response = Http::asForm()->post(env('UPSTOX_BASE_URL') . '/login/authorization/token', [
            'code'         => $code,
            'client_id'    => env('UPSTOX_API_KEY'),
            'client_secret'=> env('UPSTOX_API_SECRET'),
            'redirect_uri' => env('UPSTOX_REDIRECT_URI'),
            'grant_type'   => 'authorization_code',
        ]);

        if ($response->failed()) {
            return response()->json(['error' => 'Token request failed', 'details' => $response->body()], 500);
        }

        $data = $response->json();

        // Example keys: access_token, refresh_token, expires_in
        UpstoxToken::query()->delete(); // sirf latest record rakhna hai
        UpstoxToken::create([
            'access_token' => $data['access_token'],
            'refresh_token'=> $data['refresh_token'] ?? null,
            'expires_in'   => $data['expires_in'] ?? null,
            'expires_at'   => isset($data['expires_in'])
                                ? now()->addSeconds($data['expires_in'])
                                : null,
        ]);

        // Ab Flutter ko success batana hai
        // yahan tum chaaho to ek simple HTML success page dikha sakte ho
        return view('upstox-success'); // "You can close this window" type page
    }
}
