<?php

namespace Modules\Users\Http\Controllers;

use App\Helpers\MidtransHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use App\Models\User;
use App\Mail\DynamicNotificationEmail;
use Illuminate\Support\Facades\Mail;

class TopupController extends Controller
{
    public function index()
    {
        Log::info('TopupController index accessed by user: ' . Auth::id());
        $history = DB::table('topup_requests')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return Inertia::render('Users::TopupSelection', [
            'history' => $history
        ]);
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'amount' => 'required|numeric|min:10000'
            ]);

            $amount = $request->amount;
            
            // Calculate Bonus Logic
            $bonus = 0;
            if ($amount >= 1000000) {
                $bonus = $amount * 0.10; // 10% Bonus
            } elseif ($amount >= 500000) {
                $bonus = $amount * 0.05; // 5% Bonus
            }

            $serviceFee = 4500; // Biaya layanan Flat
            $totalTransfer = $amount + $serviceFee;
            $user = Auth::user();

            Log::info("Starting Topup Store for User {$user->id}, amount: {$amount}, bonus: {$bonus}");

            // Unique External ID for Midtrans
            $orderId = 'AIW-' . time() . '-' . $user->id;

            // Get Snap Token from Midtrans
            $snapToken = MidtransHelper::getSnapToken($orderId, $totalTransfer, [
                'name' => $user->name,
                'email' => $user->email,
            ]);

            if (!$snapToken) {
                Log::error("Failed to get Snap Token for Order {$orderId}");
                return response()->json(['error' => 'Gagal mendapatkan token pembayaran dari Midtrans.'], 500);
            }

            $id = DB::table('topup_requests')->insertGetId([
                'user_id' => $user->id,
                'external_id' => $orderId,
                'amount' => $amount,
                'bonus_amount' => $bonus,
                'unique_code' => $serviceFee,
                'total_transfer' => $totalTransfer,
                'payment_url' => $snapToken,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'snap_token' => $snapToken,
                'order_id' => $orderId
            ]);
        } catch (\Exception $e) {
            Log::error("Topup Store Error: " . $e->getMessage() . " at " . $e->getFile() . ":" . $e->getLine());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function invoice($orderId)
    {
        $topup = DB::table('topup_requests')
            ->where('external_id', $orderId)
            ->where('user_id', Auth::id())
            ->first();

        if (!$topup) {
            abort(404, 'Transaksi tidak ditemukan.');
        }

        return Inertia::render('Users::TopupInvoice', [
            'topup' => $topup,
            'user' => Auth::user()
        ]);
    }

    public function purchaseDevice(Request $request)
    {
        try {
            $duration = $request->duration; // 'monthly' or 'yearly'
            $amount = ($duration === 'yearly') ? 500000 : 79000;
            $serviceFee = 0; // No fee for direct device purchase or included
            $totalTransfer = $amount + $serviceFee;
            $user = Auth::user();

            $prefix = ($duration === 'yearly') ? 'DEV-Y-' : 'DEV-M-';
            $orderId = $prefix . time() . '-' . $user->id;

            $snapToken = MidtransHelper::getSnapToken($orderId, $totalTransfer, [
                'name' => $user->name,
                'email' => $user->email,
            ]);

            if (!$snapToken) {
                return response()->json(['error' => 'Gagal mendapatkan token pembayaran.'], 500);
            }

            DB::table('topup_requests')->insert([
                'user_id' => $user->id,
                'external_id' => $orderId,
                'amount' => $amount,
                'unique_code' => $serviceFee,
                'total_transfer' => $totalTransfer,
                'payment_url' => $snapToken,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'snap_token' => $snapToken,
                'order_id' => $orderId
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Handle Midtrans Callback
     */
    public function callback(Request $request)
    {
        $data = $request->all();
        Log::info('Midtrans Callback Received: ' . json_encode($data));

        $orderId = $data['order_id'] ?? null;
        $statusCode = $data['status_code'] ?? null;
        $grossAmount = $data['gross_amount'] ?? null;
        $signatureKey = $data['signature_key'] ?? null;
        $serverKey = env('MIDTRANS_SERVER_KEY');

        // Verify Signature
        $signatureSource = $orderId . $statusCode . $grossAmount . $serverKey;
        $localSignature = hash('sha512', $signatureSource);

        if ($localSignature !== $signatureKey) {
            Log::error("Midtrans Callback Signature Mismatch!");
            return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 403);
        }

        $transactionStatus = $data['transaction_status'];

        if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
            if (str_starts_with($orderId, 'AIW-')) {
                $this->completeTransaction($orderId);
            } elseif (str_starts_with($orderId, 'DEV-')) {
                $this->completeDevicePurchase($orderId);
            } elseif (str_starts_with($orderId, 'REG-')) {
                $rawOrderId = str_replace('REG-', '', $orderId);
                // Call approval logic
                app(\Modules\Order\Http\Controllers\OrderController::class)->approve(new Request(['id' => $rawOrderId]));
            } elseif (str_starts_with($orderId, 'REN-')) {
                $rawOrderId = str_replace('REN-', '', $orderId);
                app(\Modules\Order\Http\Controllers\OrderController::class)->renewExtension(new Request(['id' => $rawOrderId]));
            }
        } elseif ($transactionStatus == 'expire' || $transactionStatus == 'cancel' || $transactionStatus == 'deny') {
            if (str_starts_with($orderId, 'AIW-')) {
                DB::table('topup_requests')
                    ->where('external_id', $orderId)
                    ->update(['status' => 'failed', 'updated_at' => now()]);
            }
        }

        return response()->json(['status' => 'success']);
    }

    /**
     * Manual Check Status from Frontend
     */
    public function checkStatus($orderId)
    {
        $statusData = MidtransHelper::getTransactionStatus($orderId);

        if (!$statusData) {
            return response()->json(['error' => 'Gagal mengambil status dari Midtrans.'], 500);
        }

        $transactionStatus = $statusData['transaction_status'] ?? '';

        if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
            $updated = $this->completeTransaction($orderId);
            if ($updated) {
                return response()->json(['status' => 'success', 'message' => 'Pembayaran berhasil dikonfirmasi. Saldo telah ditambahkan!']);
            } else {
                return response()->json(['status' => 'already_processed', 'message' => 'Pembayaran sudah pernah diproses sebelumnya.']);
            }
        }

        return response()->json([
            'status' => 'pending',
            'message' => 'Pembayaran belum diterima. Status saat ini: ' . $transactionStatus
        ]);
    }

    /**
     * Common Logic to Success Topup
     */
    private function completeTransaction($orderId)
    {
        $topup = DB::table('topup_requests')->where('external_id', $orderId)->first();

        if ($topup && $topup->status === 'pending') {
            DB::beginTransaction();
            try {
                // Update Topup Status
                DB::table('topup_requests')
                    ->where('id', $topup->id)
                    ->update([
                        'status' => 'success',
                        'updated_at' => now()
                    ]);

                // Add Balance to User (Include Bonus)
                $user = User::find($topup->user_id);
                $totalCredit = $topup->amount + ($topup->bonus_amount ?? 0);
                $user->increment('credit_balance', $totalCredit);

                // Send Success Email (ID 8: Notifikasi Pembayaran Berhasil)
                try {
                    Mail::to($user->email)->send(new DynamicNotificationEmail(8, [
                        'nama' => $user->name,
                        'panggilan' => $user->panggilan ?? $user->name,
                        'amount' => number_format($topup->amount, 0, ',', '.'),
                        'bonus' => number_format($topup->bonus_amount ?? 0, 0, ',', '.'),
                        'total_credit' => number_format($totalCredit, 0, ',', '.'),
                        'total_paid' => number_format($topup->total_transfer, 0, ',', '.'),
                    ]));
                } catch (\Exception $e) {
                    Log::error("Failed to send Topup Success email: " . $e->getMessage());
                }

                DB::commit();
                Log::info("Topup Success for order {$orderId}, user {$topup->user_id}, amount: {$topup->amount}, bonus: {$topup->bonus_amount}");
                return true;
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error("Complete Transaction Error: " . $e->getMessage());
                return false;
            }
        }
        return false;
    }

    private function completeDevicePurchase($orderId)
    {
        $topup = DB::table('topup_requests')->where('external_id', $orderId)->first();

        if ($topup && $topup->status === 'pending') {
            DB::beginTransaction();
            try {
                // Update Status
                DB::table('topup_requests')
                    ->where('id', $topup->id)
                    ->update(['status' => 'success', 'updated_at' => now()]);

                $user = User::find($topup->user_id);
                
                // Determine Duration
                $days = str_contains($orderId, 'DEV-Y-') ? 365 : 30;
                $expDate = now()->addDays($days);

                // Find Setting AI Default
                $set_default = DB::table('zu1_setting_ais')->where('id', 1)->first();
                $set_ai_id = null;
                
                if ($set_default) {
                    $set_ai_id = DB::table('zu1_setting_ais')->insertGetId([
                        'title' => 'Set AI ' . $user->name . ' (New)',
                        'user_id' => $user->id,
                        'prompt_ai' => $set_default->prompt_ai,
                        'created_at' => now(),
                    ]);
                }

                // Create New Device
                $device_id = DB::table('devices')->insertGetId([
                    'label' => 'Device Baru ' . time(),
                    'user_id' => $user->id,
                    'server_id' => '1',
                    'setting_ai_id' => $set_ai_id,
                    'status' => 'OFFLINE',
                    'exp_date' => $expDate->format('Y-m-d H:i:s'),
                    'exp_status' => '1',
                    'ai' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'provider' => 'automation'
                ]);

                // Create Product Limitation (Default 500)
                DB::table('zu1_produks')->insert([
                    'user_id' => $user->id,
                    'device_id' => $device_id,
                    'limitation' => 1000, // Bonus 1000 for purchasing
                    'wa_type' => 'unofficial',
                    'created_at' => now(),
                ]);

                DB::commit();
                Log::info("Device Purchase Success for order {$orderId}, user {$user->id}");
                return true;
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error("Complete Device Purchase Error: " . $e->getMessage());
                return false;
            }
        }
        return false;
    }

    public function usageLog()
    {
        $logs = DB::table('ai_usage_logs')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        return Inertia::render('Users::AiUsageLog', [
            'logs' => $logs
        ]);
    }

    public function billingHistory(Request $request)
    {
        $topup_history = DB::table('topup_requests')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->limit(30)
            ->get();

        $usage_logs = DB::table('ai_usage_logs')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        $feature_transactions = DB::table('ai_transactions')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        return Inertia::render('Users::BillingHistory', [
            'topup_history' => $topup_history,
            'usage_logs' => $usage_logs,
            'feature_transactions' => $feature_transactions,
            'initialTab' => $request->get('tab', 'topup')
        ]);
    }
}
