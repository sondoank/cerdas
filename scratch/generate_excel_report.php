<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Rap2hpoutre\FastExcel\FastExcel;

// Query batch kkmp_23 untuk device 277 (batch 21 Mei 2026 sesi ke-2)
$rows = DB::table('zu1_antrians')
    ->where('device_id', 277)
    ->where('created_at', '>=', '2026-05-21 14:00:00')
    ->orderBy('id')
    ->get();

$reportData = [];
$no = 1;

foreach ($rows as $r) {
    $payload = json_decode($r->payload, true);
    
    // Ambil body parameters
    $bodyParams = [];
    if (isset($payload['components'])) {
        foreach ($payload['components'] as $comp) {
            if (strtolower($comp['type']) === 'body') {
                $bodyParams = $comp['parameters'] ?? [];
            }
        }
    }

    $var1 = $bodyParams[0]['text'] ?? '';
    $var2 = $bodyParams[1]['text'] ?? '';
    $var3 = $bodyParams[2]['text'] ?? '';

    // Status text mapping
    switch ($r->status) {
        case 2: $statusText = 'Terkirim (Sukses)'; break;
        case 3: $statusText = 'Gagal (Nomor Tidak Terdaftar di WA)'; break;
        case 4: $statusText = 'Gagal (Meta API Error)'; break;
        case 5: $statusText = 'Dihentikan (Auto-Pause)'; break;
        default: $statusText = 'Pending/Proses';
    }

    $reportData[] = [
        'No'                    => $no++,
        'Tanggal Dibuat'        => $r->created_at,
        'Tanggal Dikirim'       => $r->sent_at ?? '-',
        'Nomor WA'              => $r->phone,
        'Nama Penerima'         => $var2 ?: 'Pelanggan',
        'Panggilan (Var 1)'     => $var1,
        'Nama/Instansi (Var 2)' => $var2,
        'Keterangan (Var 3)'    => $var3,
        'Template'              => $r->message,
        'Status Pengiriman'     => $statusText,
        'Keterangan Report'     => $r->report ?? '-',
        'Message ID Meta'       => $r->messageid ?? '-',
    ];
}

$directory = public_path('uploads/wom');
if (!file_exists($directory)) {
    mkdir($directory, 0755, true);
}

$fileName = 'laporan_broadcast_kkmp23_' . date('Ymd_His') . '.xlsx';
$filePath = $directory . '/' . $fileName;

(new FastExcel(collect($reportData)))->export($filePath);

echo json_encode([
    'status'       => true,
    'file_name'    => $fileName,
    'download_url' => url('uploads/wom/' . $fileName),
    'total'        => count($reportData),
    'sent'         => collect($reportData)->where('Status Pengiriman', 'Terkirim (Sukses)')->count(),
    'failed'       => collect($reportData)->where('Status Pengiriman', 'Gagal (Nomor Tidak Terdaftar di WA)')->count(),
], JSON_PRETTY_PRINT) . "\n";
?>
