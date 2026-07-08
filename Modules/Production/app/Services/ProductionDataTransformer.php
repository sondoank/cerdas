<?php

namespace Modules\Production\Services;

use Carbon\Carbon;

class ProductionDataTransformer
{
    /**
     * Transform an array/collection of production batches into a natural language text block
     * suitable for AI consumption.
     */
    public static function formatForAI($batches)
    {
        if ($batches->isEmpty()) {
            return "Saat ini tidak ada data proses produksi yang aktif atau baru selesai.";
        }

        $lines = [
            "Berikut adalah status dan data proses produksi terbaru (batch):",
            "---"
        ];

        foreach ($batches as $batch) {
            $productName = $batch->bom && $batch->bom->product ? $batch->bom->product->name : 'Produk Tidak Diketahui';
            $targetQty = (int)$batch->target_quantity;
            $completedQty = (int)$batch->completed_quantity;
            $status = self::translateStatus($batch->status);
            $startDate = $batch->start_date ? Carbon::parse($batch->start_date)->translatedFormat('d F Y') : 'Tidak ditentukan';
            $endDate = $batch->end_date ? Carbon::parse($batch->end_date)->translatedFormat('d F Y') : 'Belum selesai';

            $text = "- Batch \"{$batch->batch_number}\" untuk memproduksi \"{$productName}\" sejumlah {$targetQty} unit. ";
            $text .= "Status saat ini: {$status}. ";
            $text .= "Tanggal mulai: {$startDate}. ";

            if ($batch->status === 'completed') {
                $text .= "Selesai pada: {$endDate} dengan hasil produksi jadi sebanyak {$completedQty} unit.";
            } elseif ($batch->status === 'in_progress') {
                $text .= "Saat ini masih dalam proses pengerjaan.";
            }

            if ($batch->notes) {
                $text .= " Catatan produksi: " . strip_tags($batch->notes);
            }

            $lines[] = $text;
        }

        $lines[] = "---";
        $lines[] = "Gunakan informasi status produksi di atas untuk menjawab pertanyaan pelanggan terkait proses produksi, estimasi ketersediaan barang jadi, atau kapasitas produksi saat ini.";

        return implode("\n\n", $lines);
    }

    private static function translateStatus($status)
    {
        switch ($status) {
            case 'draft':
                return 'Direncanakan (Draft)';
            case 'in_progress':
                return 'Sedang Berjalan (Diproses)';
            case 'completed':
                return 'Selesai';
            case 'failed':
                return 'Gagal / Dibatalkan';
            default:
                return $status;
        }
    }
}
