<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransHelper
{
    /**
     * Get Snap Token from Midtrans.
     *
     * @param string $orderId Unique reference
     * @param float $grossAmount Total amount to pay
     * @param array $customerDetails Array of customer info
     * @return string|null Snap Token
     */
    public static function getSnapToken($orderId, $grossAmount, $customerDetails)
    {
        $serverKey = env('MIDTRANS_SERVER_KEY');
        $isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        $baseUrl = $isProduction 
            ? 'https://app.midtrans.com/snap/v1/transactions' 
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        if (!$serverKey) {
            Log::error("MIDTRANS_SERVER_KEY is not set in .env");
            return null;
        }

        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'Authorization' => 'Basic ' . base64_encode($serverKey . ':'),
            ])->post($baseUrl, [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => (int) $grossAmount,
                ],
                'customer_details' => [
                    'first_name' => $customerDetails['name'] ?? 'User AI',
                    'email' => $customerDetails['email'] ?? '',
                ],
                'notification_url' => url('/api/midtrans/callback'),
                'usage_limit' => 1,
                // Override notification URL to this specific app to avoid conflict with other apps
                'callbacks' => [
                    'finish' => url('/dashboard'),
                ],
            ]);

            if ($response->successful()) {
                return $response->json()['token'] ?? null;
            }

            Log::error("Midtrans API Error: " . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error("Midtrans Snap Exception: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Check Transaction Status from Midtrans.
     *
     * @param string $orderId
     * @return array|null Response data
     */
    public static function getTransactionStatus($orderId)
    {
        $serverKey = env('MIDTRANS_SERVER_KEY');
        $isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        $baseUrl = $isProduction 
            ? "https://api.midtrans.com/v2/$orderId/status"
            : "https://api.sandbox.midtrans.com/v2/$orderId/status";

        if (!$serverKey) {
            Log::error("MIDTRANS_SERVER_KEY is not set in .env");
            return null;
        }

        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'Authorization' => 'Basic ' . base64_encode($serverKey . ':'),
            ])->get($baseUrl);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error("Midtrans Status API Error: " . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error("Midtrans Status Exception: " . $e->getMessage());
            return null;
        }
    }
}
