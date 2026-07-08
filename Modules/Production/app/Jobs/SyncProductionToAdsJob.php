<?php

namespace Modules\Production\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Modules\Production\Models\ProductionBatch;
use Modules\Production\Services\ProductionDataTransformer;
use Modules\AiDataSource\Models\AiDataSource;

class SyncProductionToAdsJob implements ShouldQueue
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
        // 1. Ambil batch produksi aktif (draft, in_progress) atau yang baru selesai
        $batches = ProductionBatch::with('bom.product')
            ->where('user_id', $this->userId)
            ->whereIn('status', ['draft', 'in_progress', 'completed'])
            ->orderBy('created_at', 'desc')
            ->take(50) // Batasi agar prompt tidak terlalu panjang
            ->get();

        // 2. Format menjadi teks natural
        $textContent = ProductionDataTransformer::formatForAI($batches);

        // 3. Update atau hapus entry di ADS
        if ($batches->isEmpty()) {
            AiDataSource::where('user_id', $this->userId)
                ->where('source_type', 'production')
                ->delete();
            return;
        }

        AiDataSource::updateOrCreate(
            [
                'user_id' => $this->userId,
                'source_type' => 'production'
            ],
            [
                'title' => '🏭 Status Produksi Otomatis',
                'ai_model' => 'gpt-4o-mini',
                'prompt_additional' => $textContent,
                'is_active' => true,
                'business_context' => "Data otomatis tersinkronisasi dari modul Production. Ini adalah informasi batch produksi yang sedang berjalan atau baru selesai. Gunakan data ini untuk menjawab pertanyaan pelanggan terkait kapan barang jadi atau stok akan tersedia.",
                'last_synced_at' => now()
            ]
        );
    }
}
