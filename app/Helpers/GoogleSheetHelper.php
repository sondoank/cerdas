<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleSheetHelper
{
    /**
     * Send data to Google Sheets via Google Apps Script Webhook 
     */
    public static function insertLead($config, $data)
    {
        $webhookUrl = $config['webhook_url'] ?? null;
        
        if (!$webhookUrl) {
            Log::warning("GoogleSheetHelper: Webhook URL is missing.");
            return false;
        }

        try {
            $response = Http::post($webhookUrl, $data);
            
            if ($response->successful()) {
                Log::info("GoogleSheetHelper: Lead successfully sent to Google Sheets.");
                return true;
            } else {
                Log::error("GoogleSheetHelper: Failed to send lead. Status: " . $response->status());
                return false;
            }
        } catch (\Exception $e) {
            Log::error("GoogleSheetHelper Error: " . $e->getMessage());
            return false;
        }
    }
}
