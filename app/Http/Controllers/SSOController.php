<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Crypt;

class SSOController extends Controller
{
    public function generate(Request $request)
    {
        $user = $request->user();
        $secret = env('SSO_SECRET', 'AiWhatSEOSSO2026');
        $destination = $request->query('destination', '/dashboard');
        
        $payload = [
            'user_id' => $user->id,
            'expires_at' => now()->addMinutes(10)->timestamp,
            'destination' => $destination
        ];
        
        $data = json_encode($payload);
        $signature = hash_hmac('sha256', $data, $secret);
        
        $token = base64_encode(json_encode([
            'data' => $data,
            'signature' => $signature
        ]));
        
        $targetUrl = "https://app.aiwhat.in/sso/login?token=" . urlencode($token);
        
        return redirect($targetUrl);
    }
}
