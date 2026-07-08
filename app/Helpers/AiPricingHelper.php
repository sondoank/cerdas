<?php

namespace App\Helpers;

class AiPricingHelper
{
    /**
     * Pricing rates per 1M tokens.
     */
    protected static $rates = [
        'gpt-4o-mini' => ['input' => 0.150, 'output' => 0.600],
        'AiWhat-Standard' => ['input' => 0.150, 'output' => 0.600],
        'gpt-3.5-turbo' => ['input' => 0.50, 'output' => 1.50],
        'gpt-4o' => ['input' => 2.50, 'output' => 10.00],
        'gemini-1.5-flash' => ['input' => 0.075, 'output' => 0.300],
        'gemini-flash-latest' => ['input' => 0.075, 'output' => 0.300],
        'AiWhat-V2' => ['input' => 0.075, 'output' => 0.300],
    ];

    /**
     * Calculate cost in IDR.
     * 
     * @param string $model
     * @param int $inputTokens
     * @param int $outputTokens
     * @return float Cost in IDR
     */
    public static function calculateCost($model, $inputTokens, $outputTokens)
    {
        $rate = self::$rates[$model] ?? self::$rates['gpt-4o-mini'];
        $exchangeRate = 20000; // Kurs komersial
        $profitMargin = 2.5;   // Margin keuntungan 250%
        $gatewayFee = 1.10;    // Tambahan 10% untuk cover biaya Xendit/Admin

        $inputCost = ($inputTokens / 1000000) * $rate['input'];
        $outputCost = ($outputTokens / 1000000) * $rate['output'];

        $totalCostUsd = $inputCost + $outputCost;
        $totalCostIdr = $totalCostUsd * $exchangeRate * $profitMargin * $gatewayFee;
        
        // Minimal potong Rp 1 agar biaya admin gateway tetap ter-cover
        return max(1, round($totalCostIdr, 2));
    }
}
