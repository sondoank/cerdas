<?php

namespace Modules\Pos\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Modules\Pos\Models\PosRegister;
use Modules\Pos\Models\PosSession;
use Modules\Pos\Models\PosCart;
use Modules\Pos\Models\PosSetting;
use Modules\Pos\Models\PosPromotion;
use Modules\Inventory\Models\InventoryProduct;
use Illuminate\Support\Facades\Storage;

class PosController extends Controller
{
    /**
     * Admin dashboard: list all registers owned by the user.
     */
    public function index()
    {
        $registers = PosRegister::where('user_id', Auth::id())
            ->with(['activeSession.cashier'])
            ->get()
            ->map(function ($register) {
                return [
                    'id'          => $register->id,
                    'name'        => $register->name,
                    'description' => $register->description,
                    'status'      => $register->status,
                    'token'       => $register->token,
                    'pos_url'     => $register->pos_url,
                    'active_session' => $register->activeSession ? [
                        'id'         => $register->activeSession->id,
                        'cashier'    => $register->activeSession->cashier_name ?? $register->activeSession->cashier?->name,
                        'opened_at'  => $register->activeSession->opened_at,
                        'total_sales'       => $register->activeSession->total_sales,
                        'transaction_count' => $register->activeSession->transaction_count,
                    ] : null,
                ];
            });

        $settings = PosSetting::firstOrCreate(
            ['user_id' => Auth::id()],
            ['store_name' => Auth::user()->name, 'receipt_template' => 'thermal_58mm']
        );

        if (empty($settings->kitchen_token)) {
            $settings->kitchen_token = \Illuminate\Support\Str::random(32);
            $settings->save();
        }

        return Inertia::render('Pos::Registers', [
            'registers' => $registers,
            'settings' => $settings
        ]);
    }

    /**
     * Dashboard POS Sales Reporting
     */
    public function dashboard(Request $request)
    {
        $userId = Auth::id();
        
        $settings = PosSetting::firstOrCreate(
            ['user_id' => $userId],
            ['store_name' => Auth::user()->name, 'receipt_template' => 'thermal_58mm']
        );

        // Date range filtering
        $range = $request->input('range', 'today'); // today, yesterday, 7days, 30days
        $now = \Carbon\Carbon::now();
        $startDate = $now->copy()->startOfDay();
        $endDate = $now->copy()->endOfDay();
        $previousStartDate = $now->copy()->subDay()->startOfDay();
        $previousEndDate = $now->copy()->subDay()->endOfDay();

        if ($range === 'yesterday') {
            $startDate = $now->copy()->subDay()->startOfDay();
            $endDate = $now->copy()->subDay()->endOfDay();
            $previousStartDate = $now->copy()->subDays(2)->startOfDay();
            $previousEndDate = $now->copy()->subDays(2)->endOfDay();
        } elseif ($range === '7days') {
            $startDate = $now->copy()->subDays(6)->startOfDay();
            $previousStartDate = $now->copy()->subDays(13)->startOfDay();
            $previousEndDate = $now->copy()->subDays(7)->endOfDay();
        } elseif ($range === '30days') {
            $startDate = $now->copy()->subDays(29)->startOfDay();
            $previousStartDate = $now->copy()->subDays(59)->startOfDay();
            $previousEndDate = $now->copy()->subDays(30)->endOfDay();
        }

        // Base Query for Current Period
        $currentQuery = \Modules\Pos\Models\PosCart::where('user_id', $userId)
            ->where('status', 'completed')
            ->whereBetween('updated_at', [$startDate, $endDate]);

        // Base Query for Previous Period
        $previousQuery = \Modules\Pos\Models\PosCart::where('user_id', $userId)
            ->where('status', 'completed')
            ->whereBetween('updated_at', [$previousStartDate, $previousEndDate]);

        // 1. Total Revenue
        $currentRevenue = $currentQuery->sum('total');
        $previousRevenue = $previousQuery->sum('total');
        $revenueGrowth = $previousRevenue > 0 ? (($currentRevenue - $previousRevenue) / $previousRevenue) * 100 : 0;

        // 2. Total Transactions
        $currentTransactions = $currentQuery->count();
        $previousTransactions = $previousQuery->count();
        $transactionsGrowth = $previousTransactions > 0 ? (($currentTransactions - $previousTransactions) / $previousTransactions) * 100 : 0;

        // 3. Average Transaction Value
        $currentAvg = $currentTransactions > 0 ? $currentRevenue / $currentTransactions : 0;
        $previousAvg = $previousTransactions > 0 ? $previousRevenue / $previousTransactions : 0;
        $avgGrowth = $previousAvg > 0 ? (($currentAvg - $previousAvg) / $previousAvg) * 100 : 0;

        // 4. Unique Customers (by Phone)
        // Ensure we clone before modifying the query if it's already executed, but we are chaining differently.
        $qCustomers = clone $currentQuery;
        $currentCustomers = $qCustomers->whereNotNull('customer_phone')->where('customer_phone', '!=', '')->distinct('customer_phone')->count('customer_phone');

        // Order Channels
        $qChannels = clone $currentQuery;
        $channels = $qChannels->selectRaw('order_channel, COUNT(*) as count')
            ->groupBy('order_channel')
            ->pluck('count', 'order_channel')
            ->toArray();
            
        $channelLabels = ['Dine-in', 'Takeaway', 'GoFood', 'GrabFood', 'ShopeeFood', 'WhatsApp', 'Kasir (Direct)'];
        $channelKeys = ['dine_in', 'takeaway', 'gofood', 'grabfood', 'shopeefood', 'whatsapp', 'pos'];
        
        $channelData = [];
        foreach ($channelKeys as $idx => $key) {
            $val = $channels[$key] ?? 0;
            if ($val > 0) {
                $channelData[] = [
                    'label' => $channelLabels[$idx],
                    'value' => $val
                ];
            }
        }

        // Time Series Revenue (Hourly if today/yesterday, Daily if 7/30 days)
        $timeSeries = [];
        $qTimeSeries = clone $currentQuery;
        
        if (in_array($range, ['today', 'yesterday'])) {
            $hourlyData = $qTimeSeries->selectRaw('HOUR(updated_at) as hour, SUM(total) as sum')
                ->groupBy('hour')
                ->pluck('sum', 'hour')
                ->toArray();
                
            for ($i = 6; $i <= 23; $i++) {
                $timeSeries[] = [
                    'label' => str_pad($i, 2, '0', STR_PAD_LEFT) . ':00',
                    'value' => $hourlyData[$i] ?? 0
                ];
            }
        } else {
            $dailyData = $qTimeSeries->selectRaw('DATE(updated_at) as date, SUM(total) as sum')
                ->groupBy('date')
                ->pluck('sum', 'date')
                ->toArray();
                
            $currentDay = $startDate->copy();
            while ($currentDay <= $endDate) {
                $dateStr = $currentDay->format('Y-m-d');
                $timeSeries[] = [
                    'label' => $currentDay->format('d M'),
                    'value' => $dailyData[$dateStr] ?? 0
                ];
                $currentDay->addDay();
            }
        }

        // Top Items
        // Since items is a JSON column, we must fetch and parse.
        // For performance, we limit this to recent 1000 orders in the period.
        $cartsForItems = (clone $currentQuery)->orderBy('id', 'desc')->take(1000)->get(['items']);
        $itemCounts = [];
        
        foreach ($cartsForItems as $c) {
            $items = is_array($c->items) ? $c->items : json_decode($c->items, true);
            if (!$items) continue;
            foreach ($items as $item) {
                $name = $item['name'] ?? 'Unknown';
                $qty = $item['qty'] ?? 1;
                $price = $item['price'] ?? 0;
                
                if (!isset($itemCounts[$name])) {
                    $itemCounts[$name] = ['name' => $name, 'qty' => 0, 'revenue' => 0];
                }
                $itemCounts[$name]['qty'] += $qty;
                $itemCounts[$name]['revenue'] += ($qty * $price);
            }
        }
        
        usort($itemCounts, fn($a, $b) => $b['qty'] <=> $a['qty']);
        $topItems = array_slice($itemCounts, 0, 10);
        $bottomItems = array_slice(array_reverse($itemCounts), 0, 5);

        return Inertia::render('Pos::Dashboard', [
            'settings' => $settings,
            'summary' => [
                'revenue' => [
                    'value' => $currentRevenue,
                    'growth' => round($revenueGrowth, 1)
                ],
                'transactions' => [
                    'value' => $currentTransactions,
                    'growth' => round($transactionsGrowth, 1)
                ],
                'average' => [
                    'value' => $currentAvg,
                    'growth' => round($avgGrowth, 1)
                ],
                'customers' => [
                    'value' => $currentCustomers
                ]
            ],
            'chartData' => $timeSeries,
            'channelData' => $channelData,
            'topItems' => $topItems,
            'bottomItems' => $bottomItems,
            'range' => $range,
            'periodLabel' => $range === 'today' ? 'Hari Ini' : ($range === 'yesterday' ? 'Kemarin' : ($range === '7days' ? '7 Hari Terakhir' : '30 Hari Terakhir'))
        ]);
    }

    /**
     * Create a new register terminal.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'pin'         => 'nullable|digits:6',
        ]);

        $register = PosRegister::create([
            'user_id'     => Auth::id(),
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'pin'         => $validated['pin'] ?? null,
            'status'      => 'closed',
        ]);

        return back()->with('success', 'Register kasir "' . $register->name . '" berhasil dibuat!');
    }

    /**
     * Regenerate the unique link token for a register.
     */
    public function regenerateToken(Request $request, PosRegister $register)
    {
        if ($register->user_id !== Auth::id()) {
            abort(403);
        }
        $register->regenerateToken();
        return back()->with('success', 'Link kasir berhasil diperbarui!');
    }

    /**
     * Delete a register.
     */
    public function destroy(\Illuminate\Http\Request $request, PosRegister $register)
    {
        if ($register->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'password' => 'required'
        ]);

        if (!\Illuminate\Support\Facades\Hash::check($request->password, Auth::user()->password)) {
            return back()->withErrors(['password' => 'Password yang Anda masukkan salah.']);
        }

        $register->delete();
        return back()->with('success', 'Register kasir berhasil dihapus.');
    }

    /**
     * Show the POS Settings page.
     */
    public function settings()
    {
        $settings = PosSetting::firstOrCreate(
            ['user_id' => Auth::id()],
            ['store_name' => Auth::user()->name, 'receipt_template' => 'thermal_58mm']
        );

        $tables = \App\Models\PosTable::where('user_id', Auth::id())
            ->get()
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values()
            ->map(fn($t) => ['id' => $t->id, 'name' => $t->name]);

        return Inertia::render('Pos::Settings', [
            'settings' => $settings,
            'tables'   => $tables,
        ]);
    }

    /**
     * Update global POS settings.
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'store_name' => 'nullable|string|max:100',
            'store_address' => 'nullable|string|max:255',
            'receipt_footer' => 'nullable|string|max:500',
            'receipt_template' => 'required|in:thermal_58mm,thermal_80mm,invoice_a4',
            'store_logo' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
            'emenu_banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'tax_percentage' => 'nullable|numeric|min:0|max:100',
            'service_charge_percentage' => 'nullable|numeric|min:0|max:100',
            'birthday_promo_active' => 'nullable|boolean',
            'birthday_promo_type' => 'nullable|in:percent,fixed',
            'birthday_promo_value' => 'nullable|numeric|min:0',
            'service_mode' => 'nullable|in:kasir,qr_meja,kios_depan',
            'sku_generation_type' => 'nullable|in:manual,auto_cat_name,auto_cat_date,auto_random',
        ]);

        $settings = PosSetting::firstOrCreate(
            ['user_id' => Auth::id()],
            ['store_name' => Auth::user()->name, 'receipt_template' => 'thermal_58mm']
        );

        if ($request->hasFile('store_logo')) {
            if ($settings->store_logo) {
                Storage::disk('public')->delete($settings->store_logo);
            }
            $path = $request->file('store_logo')->store('pos_logos', 'public');
            $validated['store_logo'] = $path;
        }

        if ($request->hasFile('emenu_banner')) {
            if ($settings->emenu_banner) {
                Storage::disk('public')->delete($settings->emenu_banner);
            }
            $bannerPath = $request->file('emenu_banner')->store('emenu_banners', 'public');
            $validated['emenu_banner'] = $bannerPath;
        }

        $settings->update($validated);

        return back()->with('success', 'Pengaturan toko berhasil disimpan!');
    }

    /**
     * Show the POS terminal page for a specific register via token.
     */
    public function terminal(string $token)
    {
        $register = PosRegister::where('token', $token)->firstOrFail();

        // Check if there's an active session for this register
        $activeSession = $register->activeSession()->with('cashier')->first();

        // Fetch products that are POS-enabled for this owner (include sku for barcode scanning)
        $products = InventoryProduct::where('user_id', $register->user_id)
            ->where('is_pos_enabled', true)
            ->with(['category', 'addons'])
            ->get()
            ->map(fn($p) => [
                'id'       => $p->id,
                'name'     => $p->name,
                'sku'      => $p->sku,
                'category' => $p->category?->name ?? 'Umum',
                'price'    => (float) $p->price,
                'stock'    => $p->stock,
                'image'    => $p->image,
                'addons'   => $p->addons->map(fn($a) => [
                    'id'    => $a->id,
                    'name'  => $a->name,
                    'price' => (float) $a->price
                ])->toArray(),
            ]);

        $settings = PosSetting::firstOrCreate(
            ['user_id' => $register->user_id],
            ['store_name' => 'Toko Kasir', 'receipt_template' => 'thermal_58mm']
        );

        $promotions = PosPromotion::where('user_id', $register->user_id)
            ->active()
            ->get();

        $tables = \App\Models\PosTable::where('user_id', $register->user_id)
            ->get()
            ->map(fn($t) => [
                'id' => $t->id,
                'name' => $t->name,
                'status' => $t->status,
            ]);

        return Inertia::render('Pos::Index', [
            'register'       => [
                'id'   => $register->id,
                'name' => $register->name,
                'token'=> $register->token,
                'ownerIndustryProfile' => $register->user->industry_profile ?? 'corporate',
                'ownerIndustrySubProfile' => $register->user->industry_sub_profile ?? '',
            ],
            'activeSession'  => $activeSession ? [
                'id'        => $activeSession->id,
                'cashier'   => $activeSession->cashier_name ?? $activeSession->cashier?->name ?? 'Kasir',
                'cashier_id'=> $activeSession->user_id,
                'opened_at' => $activeSession->opened_at,
            ] : null,
            'initialProducts' => $products,
            'posSettings'     => $settings,
            'activePromotions'=> $promotions,
            'tables'          => $tables,
        ]);
    }

    /**
     * Customer Facing Display for a specific terminal.
     */
    public function customerDisplay($token)
    {
        $register = PosRegister::where('token', $token)->firstOrFail();
        $settings = PosSetting::where('user_id', $register->user_id)->first();

        return Inertia::render('Pos::Display', [
            'register' => [
                'id' => $register->id,
                'name' => $register->name,
                'token' => $register->token,
            ],
            'posSettings' => $settings
        ]);
    }

    /**
     * Kitchen Display / Order Fulfillment for a specific terminal.
     */
    public function kitchenDisplay($token)
    {
        $register = PosRegister::where('token', $token)->firstOrFail();
        $settings = PosSetting::where('user_id', $register->user_id)->first();

        return Inertia::render('Pos::KitchenDisplay', [
            'register' => [
                'id' => $register->id,
                'name' => $register->name,
                'token' => $register->token,
            ],
            'posSettings' => $settings
        ]);
    }

    /**
     * Open a new session for a register (cashier checks in).
     */
    public function openSession(Request $request)
    {
        $validated = $request->validate([
            'register_token'  => 'required|string|exists:pos_registers,token',
            'cashier_name'    => 'required|string|max:100',
            'opening_amount'  => 'nullable|numeric|min:0',
            'pin'             => 'nullable|string',
        ]);

        $register = PosRegister::where('token', $validated['register_token'])->firstOrFail();

        // Verify PIN if set
        if ($register->pin && $register->pin !== $validated['pin']) {
            return response()->json(['success' => false, 'message' => 'PIN salah.'], 422);
        }

        // Check if there's already an open session
        $existingSession = $register->activeSession()->first();
        if ($existingSession) {
            return response()->json([
                'success' => false,
                'message' => 'Register ini sudah ada sesi aktif. Hubungi admin untuk menutup sesi sebelumnya.',
            ], 422);
        }

        // Store cashier name in session (no user account needed)
        session(['pos_cashier_name_' . $register->id => $validated['cashier_name']]);

        $session = PosSession::create([
            'pos_register_id' => $register->id,
            'user_id'         => null,
            'cashier_name'    => $validated['cashier_name'],
            'opening_amount'  => $validated['opening_amount'] ?? 0,
            'status'          => 'open',
            'opened_at'       => now(),
        ]);

        session(['pos_session_id_' . $register->id => $session->id]);

        return response()->json([
            'success'      => true,
            'session_id'   => $session->id,
            'cashier_name' => $validated['cashier_name'],
            'message'      => 'Sesi kasir berhasil dibuka!',
        ]);
    }

    /**
     * Close an active session.
     */
    public function closeSession(Request $request)
    {
        $validated = $request->validate([
            'session_id'     => 'required|integer|exists:pos_sessions,id',
            'closing_amount' => 'nullable|numeric|min:0',
            'notes'          => 'nullable|string|max:500',
        ]);

        $session = PosSession::findOrFail($validated['session_id']);

        if ($session->status !== 'open') {
            return response()->json(['success' => false, 'message' => 'Sesi sudah ditutup.'], 422);
        }

        $totalSales = $session->carts()->where('status', 'checked_out')->sum('total');
        $cashSales = $session->carts()->where('status', 'checked_out')->where('payment_method', 'cash')->sum('total');
        $expectedAmount = $session->opening_amount + $cashSales;

        $session->update([
            'status'          => 'closed',
            'closed_at'       => now(),
            'closing_amount'  => $validated['closing_amount'] ?? $expectedAmount,
            'expected_amount' => $expectedAmount,
            'notes'           => $validated['notes'] ?? null,
        ]);

        $session->register()->update(['status' => 'closed']);

        session()->forget('pos_session_id_' . $session->pos_register_id);
        session()->forget('pos_cashier_name_' . $session->pos_register_id);

        return response()->json([
            'success'         => true,
            'total_sales'     => $totalSales,
            'expected_amount' => $expectedAmount,
            'message'         => 'Sesi berhasil ditutup!',
        ]);
    }

    /**
     * Get session summary (Z-Report data).
     */
    public function sessionSummary(Request $request)
    {
        $sessionId = $request->query('session_id');
        $session = PosSession::findOrFail($sessionId);

        $sales = $session->carts()->where('status', 'checked_out')->get();

        $cashSales = $sales->where('payment_method', 'cash')->sum('total');
        $qrisSales = $sales->where('payment_method', 'qris')->sum('total');
        $transferSales = $sales->where('payment_method', 'transfer')->sum('total');
        $totalSales = $sales->sum('total');

        return response()->json([
            'success' => true,
            'summary' => [
                'opening_amount' => $session->opening_amount,
                'cash_sales' => $cashSales,
                'qris_sales' => $qrisSales,
                'transfer_sales' => $transferSales,
                'total_sales' => $totalSales,
                'expected_cash' => $session->opening_amount + $cashSales,
            ]
        ]);
    }

    /**
     * Process a checkout transaction.
     */
    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'session_id'      => 'required|integer|exists:pos_sessions,id',
            'cashier_name'    => 'required|string|max:100',
            'cart'            => 'required|array|min:1',
            'cart.*.id'       => 'required|integer|exists:inventory_products,id',
            'cart.*.qty'      => 'required|integer|min:1',
            'cart.*.price'    => 'required|numeric|min:0',
            'cart.*.original_price' => 'nullable|numeric|min:0',
            'cart.*.discount' => 'nullable|numeric|min:0',
            'subtotal'        => 'required|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'discount_type'   => 'nullable|in:fixed,percent',
            'tax'             => 'required|numeric|min:0',
            'service_charge'  => 'required|numeric|min:0',
            'total'           => 'required|numeric|min:0',
            'customer_name'   => 'nullable|string|max:100',
            'customer_phone'  => 'nullable|string|max:30',
            'order_channel'   => 'nullable|string|max:50',
            'table_number'    => 'nullable|string|max:50',
            'order_notes'     => 'nullable|string|max:500',
            'payment_method'  => 'required|in:cash,qris,transfer',
            'amount_tendered' => 'required|numeric|min:0',
            'change_amount'   => 'required|numeric|min:0',
            'points_redeemed' => 'nullable|integer|min:0',
        ]);

        $session = PosSession::findOrFail($validated['session_id']);

        if ($session->status !== 'open') {
            return response()->json([
                'success' => false,
                'message' => 'Sesi kasir sudah ditutup. Silakan buka sesi baru.',
            ], 422);
        }

        if ($validated['amount_tendered'] < $validated['total']) {
            return response()->json([
                'success' => false,
                'message' => 'Uang yang diterima kurang dari total belanja.',
            ], 422);
        }

        try {
            DB::beginTransaction();

            $userIndustry = $session->register->user->industry_profile ?? 'retail';
            
            // Check stock availability first (Skip for F&B)
            if ($userIndustry !== 'fnb') {
                foreach ($validated['cart'] as $item) {
                    $product = InventoryProduct::lockForUpdate()->find($item['id']);
                    if (!$product || $product->stock < $item['qty']) {
                        throw new \Exception("Stok produk '{$product?->name}' tidak mencukupi.");
                    }
                }
            }

            // Create cart record
            $cart = PosCart::create([
                'pos_session_id'  => $session->id,
                'user_id'         => $session->register->user_id,
                'customer_name'   => $validated['customer_name'] ?? null,
                'customer_phone'  => $validated['customer_phone'] ?? null,
                'order_channel'   => $validated['order_channel'] ?? 'dine_in',
                'table_number'    => $validated['table_number'] ?? null,
                'order_notes'     => $validated['order_notes'] ?? null,
                'items'           => $validated['cart'],
                'subtotal'        => $validated['subtotal'],
                'discount_amount' => $validated['discount_amount'] ?? 0,
                'discount_type'   => $validated['discount_type'] ?? 'fixed',
                'tax_amount'      => $validated['tax'],
                'service_charge_amount' => $validated['service_charge'],
                'total'           => $validated['total'],
                'amount_tendered' => $validated['amount_tendered'],
                'change_amount'   => $validated['change_amount'],
                'payment_method'  => $validated['payment_method'],
                'status'          => 'checked_out',
            ]);

            // Deduct inventory stock (Skip for F&B if they don't track stock, or just deduct anyway, it can go negative for F&B)
            foreach ($validated['cart'] as $item) {
                InventoryProduct::where('id', $item['id'])->decrement('stock', $item['qty']);
            }

            // CRM Integration
            if (!empty($validated['customer_phone'])) {
                try {
                    $ownerId = $session->register->user_id;
                    $tableName = "zu{$ownerId}_contacts";
                    \App\Models\Contact::init($tableName);
                    $contactModel = new \App\Models\Contact();
                    $contactModel->setTable($tableName);
                    $contactModel->updateOrCreate(
                        ['phone' => $validated['customer_phone']],
                        [
                            'name' => $validated['customer_name'] ?: 'Pelanggan POS',
                            'source' => 'POS',
                            'category' => 'Customer ' . now()->format('d|m|Y'),
                            'updated_at' => now(),
                        ]
                    );
                } catch (\Exception $crmEx) {
                    // Ignore CRM errors silently so checkout isn't blocked
                }
            }

            // Loyalty Program - Redeem & Earn
            $earnedPoints = 0;
            if (!empty($validated['customer_phone']) && class_exists(\Modules\Loyalty\Services\LoyaltyService::class)) {
                // Redeem
                if (!empty($validated['points_redeemed']) && $validated['points_redeemed'] > 0) {
                    try {
                        \Modules\Loyalty\Services\LoyaltyService::processRedeemPoints(
                            $session->register->user_id,
                            $validated['customer_phone'],
                            $cart->id,
                            $validated['points_redeemed']
                        );
                    } catch (\Exception $e) {
                        throw new \Exception("Gagal menggunakan poin: " . $e->getMessage());
                    }
                }
                
                // Earn
                try {
                    $earnedPoints = \Modules\Loyalty\Services\LoyaltyService::processEarnPoints(
                        $session->register->user_id,
                        $validated['customer_phone'],
                        $cart->id,
                        $validated['total']
                    );
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::warning('Loyalty points earn failed: ' . $e->getMessage());
                }
            }

            DB::commit();

            // === AUTO-RECORD ke Modul Keuangan ===
            try {
                \Modules\Finance\Services\FinanceRecorderService::recordPosCheckout(
                    $session->register->user_id,
                    $validated['total'],
                    $validated['payment_method'],
                    $cart->id
                );
            } catch (\Exception $financeEx) {
                // Jangan sampai error finance menggagalkan checkout
                \Illuminate\Support\Facades\Log::warning('Finance auto-record skipped: ' . $financeEx->getMessage());
            }

            return response()->json([
                'success'        => true,
                'message'        => 'Pembayaran berhasil!',
                'order_id'       => $cart->id,
                'change_amount'  => $validated['change_amount'],
                'cashier_name'   => $validated['cashier_name'],
                'earned_points'  => $earnedPoints ?? 0,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function saveCustomerContact(Request $request)
    {
        $validated = $request->validate([
            'session_id' => 'required|integer|exists:pos_sessions,id',
            'customer_sapaan' => 'nullable|string|max:50',
            'customer_name' => 'nullable|string|max:100',
            'customer_phone' => 'required|string|max:30',
            'customer_tgl_lahir' => 'nullable|date',
        ]);

        $session = PosSession::findOrFail($validated['session_id']);
        
        try {
            $ownerId = $session->register->user_id;
            $tableName = "zu{$ownerId}_contacts";
            \App\Models\Contact::init($tableName);
            $contactModel = new \App\Models\Contact();
            $contactModel->setTable($tableName);
            
            $dataToUpdate = [
                'name' => $validated['customer_name'] ?: 'Pelanggan POS',
                'source' => 'POS',
                'category' => 'Customer ' . now()->format('d|m|Y'),
                'updated_at' => now(),
            ];
            
            if (!empty($validated['customer_sapaan'])) {
                $dataToUpdate['sapaan'] = $validated['customer_sapaan'];
            }
            if (!empty($validated['customer_tgl_lahir'])) {
                $dataToUpdate['tgl_lahir'] = $validated['customer_tgl_lahir'];
            }

            $contactModel->updateOrCreate(
                ['phone' => $validated['customer_phone']],
                $dataToUpdate
            );
            return response()->json(['success' => true]);
        } catch (\Exception $crmEx) {
            return response()->json(['success' => false, 'message' => $crmEx->getMessage()], 500);
        }
    }

    /**
     * Check customer loyalty points
     */
    public function checkCustomerPoints(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|string',
            'register_token' => 'required|string|exists:pos_registers,token',
        ]);

        $register = PosRegister::where('token', $validated['register_token'])->firstOrFail();
        
        $points = 0;
        $discountValue = 0;
        
        if (class_exists(\Modules\Loyalty\Services\LoyaltyService::class)) {
            $points = \Modules\Loyalty\Services\LoyaltyService::checkBalance($register->user_id, $validated['phone']);
            $discountValue = \Modules\Loyalty\Services\LoyaltyService::calculateDiscountValue($register->user_id, $points);
        }

        return response()->json([
            'success' => true,
            'points' => $points,
            'discount_value' => $discountValue,
        ]);
    }

    /**
     * Hold Bill: Save current cart as a draft.
     */
    public function holdBill(Request $request)
    {
        $validated = $request->validate([
            'session_id'      => 'required|integer|exists:pos_sessions,id',
            'cashier_name'    => 'nullable|string|max:100',
            'cart'            => 'required|array|min:1',
            'cart.*.id'       => 'required|integer',
            'cart.*.qty'      => 'required|integer|min:1',
            'cart.*.price'    => 'required|numeric|min:0',
            'cart.*.original_price' => 'nullable|numeric|min:0',
            'cart.*.discount' => 'nullable|numeric|min:0',
            'subtotal'        => 'required|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'discount_type'   => 'nullable|in:fixed,percent',
            'tax'             => 'nullable|numeric|min:0',
            'total'           => 'required|numeric|min:0',
            'customer_name'   => 'nullable|string|max:100',
            'customer_phone'  => 'nullable|string|max:30',
        ]);

        $session = PosSession::findOrFail($validated['session_id']);

        if ($session->status !== 'open') {
            return response()->json(['success' => false, 'message' => 'Sesi kasir sudah ditutup.'], 422);
        }

        $draft = PosCart::create([
            'pos_session_id'  => $session->id,
            'user_id'         => null,
            'customer_name'   => $validated['customer_name'] ?? null,
            'customer_phone'  => $validated['customer_phone'] ?? null,
            'items'           => $validated['cart'],
            'subtotal'        => $validated['subtotal'],
            'discount_amount' => $validated['discount_amount'] ?? 0,
            'discount_type'   => $validated['discount_type'] ?? 'fixed',
            'tax_amount'      => $validated['tax'] ?? 0,
            'total'           => $validated['total'],
            'amount_tendered' => 0,
            'change_amount'   => 0,
            'payment_method'  => 'cash',
            'status'          => 'draft',
        ]);

        return response()->json([
            'success'  => true,
            'draft_id' => $draft->id,
            'message'  => 'Pesanan berhasil disimpan ke daftar antrean.',
        ]);
    }

    /**
     * Load Drafts: Get all draft (held) orders for a session.
     */
    public function loadDrafts(Request $request)
    {
        $sessionId = $request->query('session_id');

        if (!$sessionId) {
            return response()->json(['success' => false, 'message' => 'session_id wajib diisi.'], 422);
        }

        $session = PosSession::find($sessionId);
        if (!$session) {
            return response()->json(['success' => false, 'message' => 'Sesi tidak ditemukan.'], 404);
        }

        $userId = $session->user_id; // Owner of the register/session

        $drafts = PosCart::where(function($query) use ($sessionId, $userId) {
                $query->where('pos_session_id', $sessionId)
                      ->orWhere(function($q) use ($userId) {
                          $q->where('user_id', $userId)
                            ->where('order_channel', 'e_menu');
                      });
            })
            ->where('status', 'draft')
            ->orderBy('created_at')
            ->get()
            ->map(fn($d) => [
                'id'            => $d->id,
                'customer_name' => $d->customer_name,
                'customer_phone'=> $d->customer_phone,
                'order_channel' => $d->order_channel,
                'table_number'  => $d->table_number,
                'items'         => $d->items,
                'subtotal'      => $d->subtotal,
                'discount_amount'=> $d->discount_amount,
                'discount_type' => $d->discount_type,
                'tax_amount'    => $d->tax_amount,
                'total'         => $d->total,
                'created_at'    => $d->created_at->format('H:i'),
            ]);

        return response()->json(['success' => true, 'drafts' => $drafts]);
    }

    /**
     * Transaction History: Get all completed transactions for the active session (for reprint).
     */
    public function transactionHistory(Request $request)
    {
        $sessionId = $request->query('session_id');

        if (!$sessionId) {
            return response()->json(['success' => false, 'message' => 'session_id wajib diisi.'], 422);
        }

        $transactions = PosCart::where('pos_session_id', $sessionId)
            ->whereIn('status', ['checked_out', 'refunded'])
            ->orderByDesc('created_at')
            ->get()
            ->map(fn($c) => [
                'id'             => $c->id,
                'customer_name'  => $c->customer_name,
                'customer_phone' => $c->customer_phone,
                'items'          => $c->items,
                'subtotal'       => $c->subtotal,
                'discount_amount'=> $c->discount_amount,
                'discount_type'  => $c->discount_type,
                'tax_amount'     => $c->tax_amount,
                'total'          => $c->total,
                'amount_tendered'=> $c->amount_tendered,
                'change_amount'  => $c->change_amount,
                'payment_method' => $c->payment_method ?? 'cash',
                'status'         => $c->status,
                'created_at'     => $c->created_at->format('H:i'),
            ]);

        return response()->json(['success' => true, 'transactions' => $transactions]);
    }

    /**
     * Refund / void a transaction.
     * Restores stock and marks the cart as 'refunded'.
     */
    public function refund(Request $request, int $cartId)
    {
        $cart = PosCart::findOrFail($cartId);

        if ($cart->status === 'refunded') {
            return response()->json(['success' => false, 'message' => 'Transaksi ini sudah diretur sebelumnya.'], 422);
        }

        if ($cart->status !== 'checked_out') {
            return response()->json(['success' => false, 'message' => 'Hanya transaksi yang selesai yang bisa diretur.'], 422);
        }

        try {
            DB::beginTransaction();

            // Restore inventory stock for each item
            foreach ($cart->items as $item) {
                InventoryProduct::where('id', $item['id'])->increment('stock', $item['qty']);
            }

            $cart->update(['status' => 'refunded']);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Retur berhasil! Stok barang sudah dikembalikan.',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Get sales history for a session.
     */
    public function sessionHistory(Request $request, int $sessionId)
    {
        $session = PosSession::with('register')->findOrFail($sessionId);

        $carts = $session->carts()
            ->whereIn('status', ['checked_out', 'refunded'])
            ->orderByDesc('created_at')
            ->get()
            ->map(fn($c) => [
                'id'              => $c->id,
                'customer'        => $c->customer_name,
                'items'           => $c->items,
                'subtotal'        => $c->subtotal,
                'discount_amount' => $c->discount_amount,
                'discount_type'   => $c->discount_type,
                'tax_amount'      => $c->tax_amount,
                'total'           => $c->total,
                'amount_tendered' => $c->amount_tendered,
                'change_amount'   => $c->change_amount,
                'status'          => $c->status,
                'created_at'      => $c->created_at,
            ]);

        return response()->json([
            'session' => [
                'id'                => $session->id,
                'register_name'     => $session->register->name,
                'opened_at'         => $session->opened_at,
                'total_sales'       => $carts->where('status', 'checked_out')->sum('total'),
                'transaction_count' => $carts->where('status', 'checked_out')->count(),
                'refund_count'      => $carts->where('status', 'refunded')->count(),
            ],
            'transactions' => $carts,
        ]);
    }

    /**
     * Get closed sessions history for a register.
     */
    public function registerSessions(Request $request, PosRegister $register)
    {
        if ($register->user_id !== Auth::id()) {
            abort(403);
        }

        $sessions = $register->sessions()
            ->where('status', 'closed')
            ->orderByDesc('opened_at')
            ->limit(50)
            ->get()
            ->map(function ($s) {
                // Get summary
                $sales = $s->carts()->where('status', 'checked_out')->get();
                $cashSales = $sales->where('payment_method', 'cash')->sum('total');
                $qrisSales = $sales->where('payment_method', 'qris')->sum('total');
                $transferSales = $sales->where('payment_method', 'transfer')->sum('total');
                
                return [
                    'id' => $s->id,
                    'cashier_name' => $s->cashier_name ?? ($s->cashier ?: 'Kasir'),
                    'opened_at' => $s->opened_at,
                    'closed_at' => $s->updated_at,
                    'opening_amount' => $s->opening_amount,
                    'cash_sales' => $cashSales,
                    'qris_sales' => $qrisSales,
                    'transfer_sales' => $transferSales,
                    'total_sales' => $sales->sum('total'),
                    'expected_cash' => $s->opening_amount + $cashSales,
                    'actual_cash' => $s->closing_amount ?: ($s->opening_amount + $cashSales),
                    'notes' => $s->notes,
                ];
            });

        return response()->json(['success' => true, 'sessions' => $sessions]);
    }

    /**
     * Display a listing of promotions for the admin.
     */
    public function promotions()
    {
        $promotions = PosPromotion::where('user_id', Auth::id())
            ->with(['product', 'freeProduct'])
            ->latest()
            ->get();

        $products = InventoryProduct::where('user_id', Auth::id())
            ->where('is_pos_enabled', true)
            ->get()
            ->map(fn($p) => [
                'id' => $p->id,
                'name' => $p->name,
                'price' => (float) $p->price,
            ]);

        return Inertia::render('Pos::Promotions', [
            'promotions' => $promotions,
            'products' => $products,
        ]);
    }

    /**
     * Store a newly created promotion in storage.
     */
    public function storePromotion(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:buy_x_get_y_same,buy_x_get_y_other',
            'product_id' => 'required|integer|exists:inventory_products,id',
            'buy_qty' => 'required|integer|min:1',
            'free_qty' => 'required|integer|min:1',
            'free_product_id' => 'nullable|integer|exists:inventory_products,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'boolean',
        ]);

        // Ownership check for trigger product
        $product = InventoryProduct::where('user_id', Auth::id())->where('id', $validated['product_id'])->first();
        if (!$product) {
            return back()->withErrors(['product_id' => 'Produk tidak valid atau bukan milik Anda.']);
        }

        // Handle types and free product ownership
        if ($validated['type'] === 'buy_x_get_y_other') {
            if (empty($validated['free_product_id'])) {
                return back()->withErrors(['free_product_id' => 'Produk gratis harus dipilih jika tipe promosi adalah Beli X Gratis Produk Lain.']);
            }
            $freeProduct = InventoryProduct::where('user_id', Auth::id())->where('id', $validated['free_product_id'])->first();
            if (!$freeProduct) {
                return back()->withErrors(['free_product_id' => 'Produk gratis tidak valid atau bukan milik Anda.']);
            }
        } else {
            $validated['free_product_id'] = null;
        }

        $validated['user_id'] = Auth::id();
        $validated['is_active'] = $request->input('is_active', true);

        PosPromotion::create($validated);

        return redirect()->route('pos.promotions.index')->with('success', 'Promosi berhasil ditambahkan.');
    }

    /**
     * Update the specified promotion in storage.
     */
    public function updatePromotion(Request $request, PosPromotion $promotion)
    {
        if ($promotion->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:buy_x_get_y_same,buy_x_get_y_other',
            'product_id' => 'required|integer|exists:inventory_products,id',
            'buy_qty' => 'required|integer|min:1',
            'free_qty' => 'required|integer|min:1',
            'free_product_id' => 'nullable|integer|exists:inventory_products,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'boolean',
        ]);

        // Ownership check for trigger product
        $product = InventoryProduct::where('user_id', Auth::id())->where('id', $validated['product_id'])->first();
        if (!$product) {
            return back()->withErrors(['product_id' => 'Produk tidak valid atau bukan milik Anda.']);
        }

        // Handle types and free product ownership
        if ($validated['type'] === 'buy_x_get_y_other') {
            if (empty($validated['free_product_id'])) {
                return back()->withErrors(['free_product_id' => 'Produk gratis harus dipilih jika tipe promosi adalah Beli X Gratis Produk Lain.']);
            }
            $freeProduct = InventoryProduct::where('user_id', Auth::id())->where('id', $validated['free_product_id'])->first();
            if (!$freeProduct) {
                return back()->withErrors(['free_product_id' => 'Produk gratis tidak valid atau bukan milik Anda.']);
            }
        } else {
            $validated['free_product_id'] = null;
        }

        $validated['is_active'] = $request->input('is_active', $promotion->is_active);

        $promotion->update($validated);

        return redirect()->route('pos.promotions.index')->with('success', 'Promosi berhasil diperbarui.');
    }

    /**
     * Remove the specified promotion from storage.
     */
    public function destroyPromotion(PosPromotion $promotion)
    {
        if ($promotion->user_id !== Auth::id()) {
            abort(403);
        }

        $promotion->delete();

        return redirect()->route('pos.promotions.index')->with('success', 'Promosi berhasil dihapus.');
    }

    /**
     * Toggle the status of the specified promotion.
     */
    public function togglePromotion(PosPromotion $promotion)
    {
        if ($promotion->user_id !== Auth::id()) {
            abort(403);
        }

        $promotion->update([
            'is_active' => !$promotion->is_active
        ]);

        return redirect()->route('pos.promotions.index')->with('success', 'Status promosi berhasil diubah.');
    }

    public function updateTableStatus(Request $request, \App\Models\PosTable $table)
    {
        $validated = $request->validate([
            'status' => 'required|in:available,occupied,billing'
        ]);

        $table->update(['status' => $validated['status']]);

        return response()->json(['success' => true]);
    }

    /**
     * Sync (replace) table list from Settings page.
     */
    public function syncTables(Request $request)
    {
        $validated = $request->validate([
            'tables'   => 'required|array',
        ]);

        $userId = Auth::id();

        // Delete existing tables and recreate
        \App\Models\PosTable::where('user_id', $userId)->delete();

        foreach ($validated['tables'] as $item) {
            if (is_array($item)) {
                $name = $item['name'] ?? '';
                $capacity = $item['capacity'] ?? 4;
            } else {
                $name = $item;
                $capacity = 4;
            }

            if (!empty($name)) {
                \App\Models\PosTable::create([
                    'user_id'  => $userId,
                    'name'     => $name,
                    'capacity' => $capacity,
                    'status'   => 'available',
                ]);
            }
        }

        return response()->json(['success' => true, 'count' => count($validated['tables'])]);
    }

    /**
     * Global Kitchen Display View
     */
    public function globalKitchenDisplay($kitchenToken)
    {
        $settings = \Modules\Pos\Models\PosSetting::where('kitchen_token', $kitchenToken)->firstOrFail();
        
        return Inertia::render('Pos::KitchenDisplay', [
            'register' => [
                'id' => 0,
                'name' => 'Global Kitchen',
                'token' => $kitchenToken,
                'isGlobal' => true
            ],
            'posSettings' => $settings
        ]);
    }

    /**
     * Fetch pending global orders for KDS
     */
    public function getPendingKitchenOrders($kitchenToken)
    {
        $settings = \Modules\Pos\Models\PosSetting::where('kitchen_token', $kitchenToken)->firstOrFail();
        
        // Fetch recent carts that are not draft and kitchen_status is not completed
        // For performance, we limit to last 24 hours
        $carts = \Modules\Pos\Models\PosCart::where('user_id', $settings->user_id)
            ->where('status', '!=', 'draft')
            ->where('kitchen_status', '!=', 'completed')
            ->where('created_at', '>=', now()->subHours(24))
            ->orderBy('created_at', 'asc')
            ->get();
            
        $orders = $carts->map(function ($cart) {
            $items = is_string($cart->items) ? json_decode($cart->items, true) : $cart->items;
            
            // Inject missing item names for older transactions if necessary
            if (is_array($items)) {
                foreach ($items as &$item) {
                    if (!isset($item['name']) && isset($item['id'])) {
                        $product = \Modules\Inventory\Models\InventoryProduct::find($item['id']);
                        $item['name'] = $product ? $product->name : '#' . $item['id'];
                    }
                }
            }
            
            // Reconstruct the expected KDS payload format
            $tableName = 'Takeaway';
            if ($cart->table_number && $cart->table_number !== '-') {
                $tableModel = \App\Models\PosTable::find($cart->table_number);
                $tableName = $tableModel ? $tableModel->name : $cart->table_number;
            }
            
            return [
                'id' => $cart->id,
                'cashier_name' => $cart->customer_name ?? 'Kasir', // fallback
                'table' => $tableName,
                'order_type' => $cart->order_channel === 'e_menu' || $cart->table_number ? 'Dine In' : 'Takeaway',
                'items' => $items,
                'note' => $cart->order_notes ?? '',
                'kitchen_status' => $cart->kitchen_status,
                'timestamp' => $cart->created_at->toISOString(),
            ];
        });

        return response()->json(['orders' => $orders]);
    }

    public function getCompletedKitchenOrders($kitchenToken)
    {
        $settings = \Modules\Pos\Models\PosSetting::where('kitchen_token', $kitchenToken)->firstOrFail();
        
        $carts = \Modules\Pos\Models\PosCart::where('user_id', $settings->user_id)
            ->where('status', '!=', 'draft')
            ->where('kitchen_status', 'completed')
            ->where('created_at', '>=', now()->startOfDay())
            ->orderBy('updated_at', 'desc')
            ->limit(50)
            ->get();
            
        $orders = $carts->map(function ($cart) {
            $items = is_string($cart->items) ? json_decode($cart->items, true) : $cart->items;
            
            // Inject missing item names for older transactions if necessary
            if (is_array($items)) {
                foreach ($items as &$item) {
                    if (!isset($item['name']) && isset($item['id'])) {
                        $product = \Modules\Inventory\Models\InventoryProduct::find($item['id']);
                        $item['name'] = $product ? $product->name : '#' . $item['id'];
                    }
                }
            }
            
            $tableName = 'Takeaway';
            if ($cart->table_number && $cart->table_number !== '-') {
                $tableModel = \App\Models\PosTable::find($cart->table_number);
                $tableName = $tableModel ? $tableModel->name : $cart->table_number;
            }

            return [
                'id' => $cart->id,
                'cashier_name' => $cart->customer_name ?? 'Kasir', // fallback
                'table' => $tableName,
                'order_type' => $cart->order_channel === 'e_menu' || $cart->table_number ? 'Dine In' : 'Takeaway',
                'items' => $items,
                'note' => $cart->order_notes ?? '',
                'kitchen_status' => $cart->kitchen_status,
                'timestamp' => $cart->updated_at->toISOString(), // use updated_at for completed time
            ];
        });

        return response()->json(['orders' => $orders]);
    }

    /**
     * Update kitchen order status
     */
    public function updateKitchenOrderStatus(Request $request, $kitchenToken)
    {
        $settings = \Modules\Pos\Models\PosSetting::where('kitchen_token', $kitchenToken)->firstOrFail();
        
        $validated = $request->validate([
            'order_id' => 'required|integer',
            'status' => 'required|string|in:pending,cooking,ready,completed'
        ]);

        $cart = \Modules\Pos\Models\PosCart::where('id', $validated['order_id'])
            ->where('user_id', $settings->user_id)
            ->firstOrFail();
            
        $cart->kitchen_status = $validated['status'];
        $cart->save();

        return response()->json(['success' => true]);
    }

    /**
     * E-Menu Self-Service Check-in display
     */
    public function checkInPage(string $token)
    {
        $settings = PosSetting::where('kitchen_token', $token)->firstOrFail();
        return inertia('Pos::EMenu/CheckIn', [
            'storeToken' => $token,
            'settings' => $settings,
            'appUrl' => config('app.url')
        ]);
    }

    /**
     * Process Self-Service Check-in
     */
    public function processCheckIn(Request $request, string $token)
    {
        $settings = PosSetting::where('kitchen_token', $token)->firstOrFail();
        
        $validated = $request->validate([
            'pax' => 'required|integer|min:1|max:50'
        ]);

        $pax = $validated['pax'];

        // Find available table with capacity >= pax, ordered by capacity ascending (best fit)
        $table = \App\Models\PosTable::where('user_id', $settings->user_id)
            ->where('status', 'available')
            ->where('capacity', '>=', $pax)
            ->orderBy('capacity', 'asc')
            ->first();

        if (!$table) {
            return response()->json([
                'success' => false,
                'message' => 'Maaf, tidak ada meja kosong yang mencukupi untuk ' . $pax . ' orang saat ini. Silakan hubungi kasir/staf kami.'
            ], 404);
        }

        // Auto assign to table
        $table->update(['status' => 'occupied']);

        return response()->json([
            'success' => true,
            'table_id' => $table->id,
            'table_name' => $table->name,
            'redirect' => route('pos.emenu', ['storeToken' => $token]) . '?table=' . urlencode($table->name)
        ]);
    }

    /**
     * E-Menu (QR Ordering) display
     */
    public function eMenu(string $token)
    {
        $settings = PosSetting::where('kitchen_token', $token)->firstOrFail();
        
        // Fetch products for this store owner
        $products = InventoryProduct::where('user_id', $settings->user_id)
            ->where('is_pos_enabled', true)
            ->with(['category', 'addons'])
            ->get()
            ->map(fn($p) => [
                'id'       => $p->id,
                'name'     => $p->name,
                'category' => $p->category?->name ?? 'Umum',
                'price'    => (float) $p->price,
                'stock'    => $p->stock,
                'image'    => $p->image,
                'addons'   => $p->addons->map(fn($a) => [
                    'id'    => $a->id,
                    'name'  => $a->name,
                    'price' => (float) $a->price
                ])->toArray(),
            ]);

        // Fetch tables for dropdown
        $tables = \App\Models\PosTable::where('user_id', $settings->user_id)
            ->get()
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values()
            ->map(fn($t) => ['id' => $t->id, 'name' => $t->name]);

        return Inertia::render('Pos::EMenu/Index', [
            'storeSettings' => $settings,
            'products'      => $products,
            'tables'        => $tables,
        ])->withViewData([
            'meta' => [
                'title' => $settings->store_name,
                'description' => 'E-Menu - Pesan menu favorit Anda langsung KLIK DISINI',
                'image' => $settings->emenu_banner 
                            ? asset('storage/' . $settings->emenu_banner) 
                            : ($settings->store_logo ? asset('storage/' . $settings->store_logo) : asset('assets/img/vavicon_ai.png')),
            ]
        ]);
    }

    /**
     * Get Customer Data by Phone (for E-Menu CRM Autofill)
     */
    public function getCustomerByPhone(string $token, string $phone)
    {
        $settings = PosSetting::where('kitchen_token', $token)->firstOrFail();

        // Get the most recent order with this phone number for this store owner
        $latestOrder = PosCart::where('user_id', $settings->user_id)
            ->where('customer_phone', $phone)
            ->orderBy('id', 'desc')
            ->first();

        if ($latestOrder) {
            return response()->json([
                'found' => true,
                'customer_name' => $latestOrder->customer_name,
                'customer_greeting' => $latestOrder->customer_greeting,
                'customer_birthdate' => $latestOrder->customer_birthdate,
            ]);
        }

        return response()->json(['found' => false]);
    }

    /**
     * Submit E-Menu Order
     */
    public function submitEMenuOrder(Request $request, string $token)
    {
        $settings = PosSetting::where('kitchen_token', $token)->firstOrFail();

        $validated = $request->validate([
            'customer_greeting' => 'nullable|string|max:50',
            'customer_name'  => 'required|string|max:255',
            'customer_phone' => 'required|string|max:50',
            'customer_birthdate' => 'nullable|date',
            'table_number'   => 'nullable|string|max:50',
            'items'          => 'required|array',
            'subtotal'       => 'required|numeric',
            'tax_amount'     => 'required|numeric',
            'total'          => 'required|numeric',
        ]);

        $status = $settings->emenu_auto_kitchen ? 'pending_kitchen' : 'draft';

        $cart = PosCart::create([
            'user_id'        => $settings->user_id,
            'pos_session_id' => null, // No specific cashier session yet
            'customer_greeting' => $validated['customer_greeting'] ?? null,
            'customer_name'  => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_birthdate' => $validated['customer_birthdate'] ?? null,
            'table_number'   => $validated['table_number'] ?? '-',
            'order_channel'  => 'e_menu',
            'status'         => $status,
            'kitchen_status' => $settings->emenu_auto_kitchen ? 'pending' : null,
            'items'          => $validated['items'],
            'subtotal'       => $validated['subtotal'],
            'tax_amount'     => $validated['tax_amount'],
            'total'          => $validated['total'],
        ]);

        return response()->json([
            'success' => true, 
            'message' => 'Pesanan berhasil dikirim.',
            'order_id'=> $cart->id
        ]);
    }

    public function checkCustomerByPhone(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|string'
        ]);

        $phone = $validated['phone'];

        // Clean phone number (remove + and leading 0)
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        if (substr($cleanPhone, 0, 2) === '62') {
            $cleanPhone = '0' . substr($cleanPhone, 2);
        }

        // Query the latest PosCart for this phone
        $latestCart = \Modules\Pos\Models\PosCart::where('user_id', Auth::id())
            ->where(function($q) use ($phone, $cleanPhone) {
                $q->where('customer_phone', $phone)
                  ->orWhere('customer_phone', $cleanPhone)
                  ->orWhere('customer_phone', '62' . substr($cleanPhone, 1));
            })
            ->whereNotNull('customer_name')
            ->orderBy('created_at', 'desc')
            ->first();

        if ($latestCart) {
            return response()->json([
                'success' => true,
                'customer' => [
                    'name' => $latestCart->customer_name,
                    'greeting' => $latestCart->customer_greeting,
                    'birthdate' => $latestCart->customer_birthdate
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Customer not found'
        ]);
    }
}
