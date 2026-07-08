<?php

namespace Modules\Inventory\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Modules\Inventory\Models\InventoryProduct;
use Modules\Inventory\Services\InventoryDataTransformer;
use Modules\AiDataSource\Models\AiDataSource;

class SyncInventoryToAdsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $userId;

    /**
     * Create a new job instance.
     */
    public function __construct($userId)
    {
        $this->userId = $userId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // 1. Ambil semua produk milik user yang visible
        $products = InventoryProduct::with('category')
            ->where('user_id', $this->userId)
            ->where('is_visible_to_ai', true)
            ->get();

        // 2. Format menjadi teks natural
        $textContent = InventoryDataTransformer::formatForAI($products);

        // 3. Update atau hapus entry di ADS
        if ($products->isEmpty()) {
            // Jika tidak ada produk yg disync, hapus entry ADS inventory
            AiDataSource::where('user_id', $this->userId)
                ->where('source_type', 'inventory')
                ->delete();
            return;
        }

        AiDataSource::updateOrCreate(
            [
                'user_id' => $this->userId,
                'source_type' => 'inventory'
            ],
            [
                'title' => '📦 Katalog Inventori Otomatis',
                'ai_model' => 'gpt-4o-mini',
                'prompt_additional' => $textContent,
                'is_active' => true,
                'business_context' => "Data otomatis tersinkronisasi dari modul Inventory. Ini adalah katalog stok produk terbaru. Kamu HARUS menggunakan data harga dan stok dari sini setiap kali menjawab pelanggan yang menanyakan ketersediaan produk.",
                'last_synced_at' => now()
            ]
        );
    }
}
