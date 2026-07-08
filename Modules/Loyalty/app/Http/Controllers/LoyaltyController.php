<?php

namespace Modules\Loyalty\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Modules\Loyalty\Models\LoyaltySetting;
use Modules\Loyalty\Models\LoyaltyBalance;
use Modules\Loyalty\Models\LoyaltyTransaction;

class LoyaltyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userId = Auth::id();
        
        $settings = LoyaltySetting::firstOrCreate(
            ['user_id' => $userId],
            [
                'points_per_currency' => 1000,
                'points_earned' => 1,
                'currency_per_point' => 10,
                'is_active' => true,
            ]
        );

        $balances = LoyaltyBalance::where('user_id', $userId)
            ->orderBy('total_points', 'desc')
            ->limit(10)
            ->get();

        $transactions = LoyaltyTransaction::where('user_id', $userId)
            ->with('posCart')
            ->latest()
            ->limit(20)
            ->get()
            ->map(fn($t) => [
                'id' => $t->id,
                'customer_phone' => $t->customer_phone,
                'cart_total' => $t->posCart ? $t->posCart->total : null,
                'points_earned' => $t->points_earned,
                'points_redeemed' => $t->points_redeemed,
                'description' => $t->description,
                'created_at' => $t->created_at->format('Y-m-d H:i'),
            ]);

        return Inertia::render('Loyalty::Index', [
            'settings' => $settings,
            'balances' => $balances,
            'transactions' => $transactions,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'points_per_currency' => 'required|numeric|min:0',
            'points_earned' => 'required|integer|min:0',
            'currency_per_point' => 'required|numeric|min:0',
            'is_active' => 'required|boolean',
        ]);

        LoyaltySetting::updateOrCreate(
            ['user_id' => Auth::id()],
            $validated
        );

        return back()->with('success', 'Pengaturan Loyalty Program berhasil disimpan.');
    }
}
