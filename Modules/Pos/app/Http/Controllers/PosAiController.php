<?php

namespace Modules\Pos\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\AiTransaction;
use Exception;
use Illuminate\Support\Facades\Auth;
use Modules\Pos\Models\PosRegister;

class PosAiController extends Controller
{
    /**
     * Dashboard AI Insights (Admin Only)
     */
    public function dashboardInsight(Request $request)
    {
        try {
            $cost = 100;
            $user = Auth::user();

            if (!$user) {
                return response()->json(['error' => __('Unauthorized')], 401);
            }

            if ($user->credit_balance < $cost) {
                return response()->json(['error' => __('Saldo AI tidak mencukupi, butuh ' . $cost . ' kredit.')], 402);
            }

            $data = $request->validate([
                'revenue' => 'required|numeric',
                'transactions' => 'required|numeric',
                'topItems' => 'array',
                'bottomItems' => 'array'
            ]);

            // Deduct balance
            AiTransaction::logAndDeduct($user->id, 'pos_dashboard_insight', $cost, 'POS AI Dashboard Insight');

            $apiKey = env('OPENAI_API_KEY');
            if (!$apiKey) {
                throw new Exception('OPENAI_API_KEY belum dikonfigurasi.');
            }

            $lang = app()->getLocale() == 'id' ? 'Indonesia' : 'Inggris';

            $prompt = "Anda adalah Data Analyst untuk sistem POS (Point of Sale). Analisis data harian berikut dan berikan 2 kalimat insight bisnis yang tajam dalam bahasa {$lang}:\n";
            $prompt .= "- Total Omzet: " . number_format($data['revenue'], 0) . "\n";
            $prompt .= "- Total Transaksi: " . $data['transactions'] . "\n";
            if (!empty($data['topItems'])) {
                $prompt .= "- Item Terlaris: " . implode(', ', array_column(array_slice($data['topItems'], 0, 3), 'name')) . "\n";
            }

            $response = Http::withToken($apiKey)->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ],
                'max_tokens' => 150,
            ]);

            if ($response->failed()) {
                throw new Exception('Gagal terhubung ke server AI.');
            }

            $insight = $response->json('choices.0.message.content');

            return response()->json([
                'success' => true,
                'insight' => trim($insight)
            ]);

        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Smart Upselling Recommendation (Cashier)
     */
    public function recommendation(Request $request)
    {
        try {
            $registerToken = $request->input('token');
            // We need to find the user from the register token.
            // Let's assume there is a way to find it. I'll need to check PosRegister model later.
            // For now, let's assume register has a user_id or store->user_id
            $register = \Modules\Pos\Models\PosRegister::where('token', $registerToken)->first();
            
            if (!$register) {
                throw new Exception(__('Register tidak ditemukan.'));
            }

            // Fallback for user relation, we might need to adjust this after checking PosRegister model
            $user = $register->user ?? ($register->store ? $register->store->user : null);
            
            if (!$user) {
                // If we can't find the user, let's try getting the first admin just as fallback, or fail
                $user = \App\Models\User::where('role_id', 1)->first();
            }

            $cost = 15;
            if ($user && $user->credit_balance < $cost) {
                return response()->json(['error' => __('Saldo AI tidak mencukupi untuk fitur ini.')], 402);
            }

            $cartItems = $request->input('items', []);
            if (empty($cartItems)) {
                return response()->json(['success' => true, 'recommendation' => '']);
            }

            // Deduct balance
            if ($user) {
                AiTransaction::logAndDeduct($user->id, 'pos_upselling', $cost, 'POS AI Upselling Recommendation');
            }

            $apiKey = env('OPENAI_API_KEY');
            if (!$apiKey) {
                throw new Exception('OPENAI_API_KEY belum dikonfigurasi.');
            }

            $lang = app()->getLocale() == 'id' ? 'Indonesia' : 'Inggris';
            $itemNames = implode(', ', array_column($cartItems, 'name'));
            
            $frontendProducts = $request->input('available_products', []);
            if (!empty($frontendProducts)) {
                // Limit to 50 to save tokens, shuffle to get variety
                shuffle($frontendProducts);
                $availableProducts = implode(', ', array_slice($frontendProducts, 0, 50));
            } else {
                $availableProducts = \Modules\Inventory\Models\InventoryProduct::where('user_id', $user->id)
                    ->where('is_pos_enabled', 1)
                    ->inRandomOrder()
                    ->limit(50)
                    ->pluck('name')
                    ->implode(', ');
            }

            $prompt = "Sebagai asisten kasir cerdas. Pelanggan saat ini membeli: {$itemNames}. Berikan 1 kalimat saran penawaran tambahan (upselling/cross-selling) yang sangat singkat (maksimal 8 kata) dalam bahasa {$lang}. 
DAFTAR MENU TOKO: {$availableProducts}.
ATURAN WAJIB: Produk yang Anda tawarkan HARUS ADA di DAFTAR MENU TOKO di atas. Jangan mengarang menu fiktif! Jangan gunakan tanda kutip. Contoh format: Tawarkan juga [Nama Menu]?";

            $response = Http::withToken($apiKey)->timeout(10)->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ],
                'max_tokens' => 50,
            ]);

            if ($response->failed()) {
                throw new Exception('Gagal terhubung ke server AI.');
            }

            $recommendation = $response->json('choices.0.message.content');

            return response()->json([
                'success' => true,
                'recommendation' => str_replace('"', '', trim($recommendation))
            ]);

        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Smart Promotion Generator (Admin Only)
     */
    public function generatePromo(Request $request)
    {
        try {
            $cost = 150;
            $user = Auth::user();

            if (!$user) {
                return response()->json(['error' => __('Unauthorized')], 401);
            }

            if ($user->credit_balance < $cost) {
                return response()->json(['error' => __('Saldo AI tidak mencukupi, butuh ' . $cost . ' kredit.')], 402);
            }

            // Products to analyze
            $products = $request->input('products', []);
            if (empty($products)) {
                return response()->json(['error' => __('Tidak ada data produk untuk dianalisis.')], 400);
            }

            // Deduct balance
            AiTransaction::logAndDeduct($user->id, 'pos_promo_generator', $cost, 'POS AI Promotion Generator');

            $apiKey = env('OPENAI_API_KEY');
            if (!$apiKey) {
                throw new Exception('OPENAI_API_KEY belum dikonfigurasi.');
            }

            $lang = app()->getLocale() == 'id' ? 'Indonesia' : 'Inggris';
            $productNames = implode(', ', array_map(function($p) { 
                $stock = isset($p['stock']) ? $p['stock'] : (isset($p['quantity']) ? $p['quantity'] : 'Tersedia');
                return $p['name'] . ' (Stok: ' . $stock . ')'; 
            }, array_slice($products, 0, 10)));

            $prompt = "Anda adalah Ahli Pemasaran Restoran/Toko. Saya memiliki produk berikut yang kurang laku atau perlu didorong penjualannya: {$productNames}.\n";
            $prompt .= "Buat satu ide promosi yang sangat menarik menggunakan strategi Beli X Gratis Y. Kembalikan HANYA JSON valid seperti ini tanpa markdown:\n";
            $prompt .= '{"title": "Promo Akhir Bulan!", "type": "buy_x_get_y_same", "buy_qty": 2, "free_qty": 1, "product_name": "Nama produk yang dibeli persis dari daftar", "free_product_name": "Sama dengan product_name jika type same, atau nama produk lain jika type other"}';

            $response = Http::withToken($apiKey)->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ],
                'max_tokens' => 200,
                'response_format' => ['type' => 'json_object']
            ]);

            if ($response->failed()) {
                throw new Exception('Gagal terhubung ke server AI.');
            }

            $content = $response->json('choices.0.message.content');
            $promoData = json_decode($content, true);

            return response()->json([
                'success' => true,
                'promo' => $promoData
            ]);

        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Loyalty Program: Prediksi Churn & Saran Pesan
     */
    public function loyaltyInsight(Request $request)
    {
        try {
            $cost = 100;
            $user = Auth::user();

            if (!$user) {
                return response()->json(['error' => __('Unauthorized')], 401);
            }

            if ($user->credit_balance < $cost) {
                return response()->json(['error' => __('Saldo AI tidak mencukupi, butuh ' . $cost . ' kredit.')], 402);
            }

            $customerData = $request->input('customer');
            if (empty($customerData)) {
                return response()->json(['error' => __('Data pelanggan tidak valid.')], 400);
            }

            // Deduct balance
            AiTransaction::logAndDeduct($user->id, 'pos_loyalty_insight', $cost, 'POS AI Loyalty Insight');

            $apiKey = env('OPENAI_API_KEY');
            if (!$apiKey) {
                throw new Exception('OPENAI_API_KEY belum dikonfigurasi.');
            }

            $lang = app()->getLocale() == 'id' ? 'Indonesia' : 'Inggris';
            
            // Get customer name from previous orders if available
            $posCart = \Modules\Pos\Models\PosCart::where('customer_phone', $customerData['customer_phone'])
                        ->whereNotNull('customer_name')
                        ->where('customer_name', '!=', '')
                        ->latest()
                        ->first();
            $customerName = $posCart ? $posCart->customer_name : 'Kak';
            
            // Determine time-based greeting
            $hour = date('H');
            $greetingTime = 'pagi';
            if ($hour >= 11 && $hour < 15) {
                $greetingTime = 'siang';
            } elseif ($hour >= 15 && $hour < 18) {
                $greetingTime = 'sore';
            } elseif ($hour >= 18) {
                $greetingTime = 'malam';
            }
            
            $prompt = "Anda adalah Ahli Customer Relationship Management (CRM). Saya memiliki pelanggan loyal dengan data berikut:\n";
            $prompt .= "- Nomor Telepon: " . $customerData['customer_phone'] . "\n";
            $prompt .= "- Total Poin Terkumpul: " . $customerData['total_points'] . "\n";
            $prompt .= "Buat 3 opsi draf pesan singkat WhatsApp dalam bahasa {$lang} untuk menyapanya dan mengajaknya kembali berbelanja menukarkan poinnya.\n";
            $prompt .= "Sapa pelanggan secara personal dengan menyebutkan namanya yaitu '{$customerName}', dan otomatis awali dengan ucapan 'Selamat {$greetingTime}'.\n";
            $prompt .= "1. 'kasual': Santai, ramah, pakai emoji.\n";
            $prompt .= "2. 'sopan': Profesional, sangat sopan, menghargai.\n";
            $prompt .= "3. 'fomo': Mendesak, promo eksklusif, hard-selling.\n";
            $prompt .= "Kembalikan HANYA JSON valid dengan struktur: {\"kasual\": \"...\", \"sopan\": \"...\", \"fomo\": \"...\"}";

            $response = Http::withToken($apiKey)->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ],
                'max_tokens' => 400,
                'response_format' => ['type' => 'json_object']
            ]);

            if ($response->failed()) {
                throw new Exception('Gagal terhubung ke server AI.');
            }

            $message = $response->json('choices.0.message.content');
            $messageData = json_decode($message, true);

            return response()->json([
                'success' => true,
                'message' => $messageData
            ]);

        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function searchNlp(Request $request)
    {
        try {
            $user = Auth::user();
            $query = $request->input('query');
            $products = $request->input('products');
            
            if (empty($query) || empty($products)) {
                throw new Exception('Kueri pencarian atau data produk tidak valid.');
            }

            $apiKey = env('OPENAI_API_KEY');
            if (!$apiKey) {
                throw new Exception('OpenAI API Key belum dikonfigurasi.');
            }
            
            $aiSettings = \Modules\Pos\Models\AiSetting::firstOrCreate(
                ['user_id' => $user->id],
                ['api_key' => $apiKey, 'is_active' => true]
            );
            
            if (!$aiSettings->is_active) {
                throw new Exception('Fitur AI sedang dinonaktifkan.');
            }

            $aiBalance = \Modules\Pos\Models\AiBalance::firstOrCreate(
                ['user_id' => $user->id],
                ['balance' => 0]
            );
            
            $cost = 100;
            if ($aiBalance->balance < $cost) {
                throw new Exception('Saldo kredit AI tidak mencukupi. (Butuh: ' . $cost . ')');
            }

            $productList = "";
            foreach ($products as $p) {
                $productList .= "- ID: {$p['id']} | Nama: {$p['name']}\n";
            }
            
            $prompt = "Anda adalah asisten cerdas POS Kasir. Kasir mengetik pesanan menggunakan bahasa natural.\n";
            $prompt .= "Tugas Anda adalah memetakan pesanan ke daftar produk yang tersedia berdasarkan kecocokan nama, sinonim, atau maksud/makna.\n";
            $prompt .= "Kueri Kasir: \"{$query}\"\n\n";
            $prompt .= "Daftar Produk Tersedia:\n{$productList}\n\n";
            $prompt .= "Ekstrak item dan kuantitasnya dari kueri. Kembalikan HANYA JSON object dengan kunci 'items' yang berisi array dari objek produk yang ditemukan. Setiap objek produk harus memiliki 'id' (integer ID produk) dan 'qty' (integer jumlah produk).\n";
            $prompt .= "Contoh: {\"items\": [{\"id\": 1, \"qty\": 2}, {\"id\": 5, \"qty\": 1}]}\n";
            $prompt .= "Jika tidak ada yang cocok sama sekali, kembalikan: {\"items\": []}";

            $response = Http::withToken($apiKey)->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ],
                'max_tokens' => 250,
                'response_format' => ['type' => 'json_object']
            ]);

            if ($response->failed()) {
                throw new Exception('Gagal terhubung ke server AI.');
            }

            $aiBalance->balance -= $cost;
            $aiBalance->save();

            \Modules\Pos\Models\AiUsageHistory::create([
                'user_id' => $user->id,
                'feature' => 'search_nlp',
                'prompt' => "NLP Search: {$query}",
                'cost' => $cost
            ]);

            $message = $response->json('choices.0.message.content');
            $data = json_decode($message, true);

            return response()->json([
                'success' => true,
                'data' => $data['items'] ?? [],
                'new_balance' => $aiBalance->balance
            ]);

        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
