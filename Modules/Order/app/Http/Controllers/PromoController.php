<?php

namespace Modules\Order\Http\Controllers;

use App\Helpers\MyFunction;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Order\Models\Order;
use App\Helpers\MidtransHelper;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\Invoices;
use Carbon\Carbon;

class PromoController extends Controller
{
    /**
     * Display the Promo Landing Page
     */
    public function index()
    {
        return Inertia::render('Order::PromoReactivation', [
            'promoData' => [
                'title' => 'PROMO PELANGGAN SETIA',
                'price' => 900000,
                'duration' => 12,
                'valid_until' => '2026-03-30',
            ],
            'clientKey' => config('midtrans.client_key') ?? env('MIDTRANS_CLIENT_KEY'),
        ]);
    }

    /**
     * Process checkout for the promo
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        // Cari user yang sudah terdaftar
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Email belum terdaftar. Promo ini khusus untuk Pelanggan Setia.');
        }

        // Cek apakah user sudah punya order yang masih pending untuk promo ini
        // biar menghindari dobel order yang belum dibayar
        $pendingOrder = Order::where('email', $user->email)
            ->where('bayar', '>=', 900000)
            ->where('status_bayar', '0')
            ->where('created_at', '>=', Carbon::now()->subDay())
            ->first();

        try {
            if ($pendingOrder) {
                $order_id = $pendingOrder->id;
                $totalBayar = $pendingOrder->bayar;
            } else {
                $bayare = 900000;
                
                // create the order
                $order = Order::create([
                    'sapaan'        => $user->sapaan ?? 'Kak',
                    'panggilan'     => $user->panggilan ?? $user->name,
                    'name'          => $user->name,
                    'email'         => $user->email,
                    'phone'         => $user->phone,
                    'jenis_kelamin' => $user->jenis_kelamin,
                    'alamat'        => $user->alamat,
                    'status'        => '0', // Belum diaktifkan
                    'approve'       => null,
                    'sewa'          => '12', // 12 Bulan
                    'paket'         => '11', // default id untuk Corporate atau biarkan 11 (sesuaikan dg data Paket) -- menggunakan produk di bawahnya
                    'produk'        => $user->produk ?? 'Corporate', // Pertahankan tier lama atau default Corporate
                    'referral'      => null,
                    'bayar'         => $bayare,
                    'status_bayar'  => '0',
                    'created_at'    => now(),
                ]);

                $order_id = $order->id;
                $totalBayar = $bayare + $order_id; // Unik transfer // ini logic dari aiwhat
                
                Order::where('id', $order_id)->update(['bayar' => $totalBayar]);
                
                // Fetch to send invoice
                $order = Order::find($order_id);

                // Send Invoice Email
                try {
                    Mail::to($order->email)->send(new Invoices($order));
                } catch (\Exception $e) {
                    Log::error("Failed to send Invoice email to {$order->email} (Promo): " . $e->getMessage());
                }
            }

            // Dapatkan token midtrans untuk Renewal (REN- prefix agar Midtrans Webhook membaca sebagai perpanjangan)
            $snapToken = MidtransHelper::getSnapToken('REN-' . $order_id, $totalBayar, [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ]);

            return redirect()->back()->with([
                'success' => 'Berhasil membuat tagihan',
                'data' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'produk' => $user->produk ?? 'Corporate',
                    'harga' => $totalBayar,
                    'langganan' => '12',
                    'snap_token' => $snapToken,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error("Promo Checkout Error: " . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memproses pesanan. Silakan coba lagi.');
        }
    }
}
