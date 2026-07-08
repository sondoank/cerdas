<?php

namespace Modules\Loyalty\Services;

use Modules\Loyalty\Models\LoyaltySetting;
use Modules\Loyalty\Models\LoyaltyBalance;
use Modules\Loyalty\Models\LoyaltyTransaction;

class LoyaltyService
{
    /**
     * Get or create settings for a user (store owner)
     */
    public static function getSettings(int $userId)
    {
        return LoyaltySetting::firstOrCreate(
            ['user_id' => $userId],
            [
                'points_per_currency' => 1000,
                'points_earned' => 1,
                'currency_per_point' => 10,
                'is_active' => true,
            ]
        );
    }

    /**
     * Check customer's point balance
     */
    public static function checkBalance(int $userId, string $customerPhone)
    {
        $balance = LoyaltyBalance::where('user_id', $userId)
            ->where('customer_phone', $customerPhone)
            ->first();

        return $balance ? $balance->total_points : 0;
    }

    /**
     * Calculate points that will be earned from a transaction total
     */
    public static function calculateEarnedPoints(int $userId, float $transactionTotal)
    {
        $settings = self::getSettings($userId);
        
        if (!$settings->is_active || $settings->points_per_currency <= 0) {
            return 0;
        }

        $multiplier = floor($transactionTotal / $settings->points_per_currency);
        return $multiplier * $settings->points_earned;
    }

    /**
     * Calculate discount value in currency based on points redeemed
     */
    public static function calculateDiscountValue(int $userId, int $points)
    {
        $settings = self::getSettings($userId);
        return $points * $settings->currency_per_point;
    }

    /**
     * Process points earning after a successful transaction
     */
    public static function processEarnPoints(int $userId, string $customerPhone, int $cartId, float $transactionTotal)
    {
        $earnedPoints = self::calculateEarnedPoints($userId, $transactionTotal);
        
        if ($earnedPoints > 0) {
            $balance = LoyaltyBalance::firstOrCreate(
                ['user_id' => $userId, 'customer_phone' => $customerPhone],
                ['total_points' => 0]
            );
            
            $balance->increment('total_points', $earnedPoints);

            LoyaltyTransaction::create([
                'user_id' => $userId,
                'customer_phone' => $customerPhone,
                'pos_cart_id' => $cartId,
                'points_earned' => $earnedPoints,
                'points_redeemed' => 0,
                'description' => "Points earned from checkout",
            ]);
        }
        
        return $earnedPoints;
    }

    /**
     * Process points redemption
     */
    public static function processRedeemPoints(int $userId, string $customerPhone, int $cartId, int $pointsToRedeem)
    {
        if ($pointsToRedeem <= 0) {
            return 0;
        }

        $balance = LoyaltyBalance::where('user_id', $userId)
            ->where('customer_phone', $customerPhone)
            ->first();

        if (!$balance || $balance->total_points < $pointsToRedeem) {
            throw new \Exception("Insufficient points balance.");
        }

        $balance->decrement('total_points', $pointsToRedeem);

        LoyaltyTransaction::create([
            'user_id' => $userId,
            'customer_phone' => $customerPhone,
            'pos_cart_id' => $cartId,
            'points_earned' => 0,
            'points_redeemed' => $pointsToRedeem,
            'description' => "Points redeemed for checkout",
        ]);

        return self::calculateDiscountValue($userId, $pointsToRedeem);
    }
}
