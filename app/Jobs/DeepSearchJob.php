<?php

namespace App\Jobs;

use App\Models\TemporaryPlace;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class DeepSearchJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Timeout job dalam detik (misal: 300 detik = 5 menit)
     */
    public $timeout = 300;

    protected $keyword;
    protected $location;
    protected $radiusKm;
    protected $userId;
    protected $dummyPlaceId;

    public function __construct($keyword, $location, $radiusKm, $userId, $dummyPlaceId)
    {
        $this->keyword = $keyword;
        $this->location = $location;
        $this->radiusKm = $radiusKm;
        $this->userId = $userId;
        $this->dummyPlaceId = $dummyPlaceId;
    }

    public function handle(): void
    {
        $fullQuery = trim($this->keyword . ' ' . $this->location);
        Log::info("[DeepSearchJob] Memulai Deep Search untuk: '{$fullQuery}' (User: {$this->userId})");

        $scriptPath = base_path('scripts/gmaps-scraper.js');
        $safeQuery  = escapeshellarg($fullQuery);
        $nodeBin = trim(shell_exec('ls /www/server/nodejs/v22.16.0/bin/node 2>/dev/null') ?: 'node');
        
        // Deep Search mencari hingga 100 hasil!
        $command = "$nodeBin $scriptPath $safeQuery 100 --light 2>/dev/null";
        Log::info("[DeepSearchJob] Eksekusi: $command");
        
        $output = [];
        exec($command, $output);
        $json = implode('', $output);
        
        $places = json_decode($json, true);
        if (!is_array($places) || empty($places)) {
            Log::warning("[DeepSearchJob] Deep Search gagal atau mengembalikan 0 hasil.");
            // Ubah status dummy menjadi failed agar polling berhenti
            TemporaryPlace::where('id', $this->dummyPlaceId)->update(['enrich_status' => 'failed']);
            return;
        }

        Log::info("[DeepSearchJob] Berhasil mendapatkan " . count($places) . " tempat.");

        // Hapus dummy place karena kita sudah mendapatkan data aslinya
        TemporaryPlace::where('id', $this->dummyPlaceId)->delete();

        // Masukkan semua data ke tabel TemporaryPlace
        $user = User::find($this->userId);
        $isSuperAdmin = $user && $user->role_id === 1;

        foreach ($places as $placeData) {
            $placeId = $placeData['place_id'] ?? null;
            $name = $placeData['name'] ?? 'Unknown';

            // Cek duplikasi
            $exists = TemporaryPlace::where('user_id', $this->userId)
                ->where(function($q) use ($placeId, $name) {
                    if ($placeId) $q->where('place_id', $placeId);
                    $q->orWhere('name', $name);
                })->exists();
            
            if ($exists) {
                continue; // Skip jika sudah ada
            }

            $hasPhone = !empty($placeData['phone']);
            
            if ($hasPhone && !$isSuperAdmin) {
                // Hitung biaya
                $clean = preg_replace('/[^0-9]/', '', $placeData['phone']);
                if (str_starts_with($clean, '62')) $clean = '0' . substr($clean, 2);
                $isMobile = preg_match('/^08[1-3,5-9]\d{7,10}$/', $clean);
                
                $cost = $isMobile ? 50 : 25;
                $typeName = $isMobile ? 'HP' : 'Telepon Rumah/Kantor';

                try {
                    $desc = "Pencarian Radar Scraper (Deep Search): Menemukan nomor {$typeName} ({$placeData['phone']}) untuk tempat '{$name}'.";
                    \App\Models\AiTransaction::logAndDeduct($user->id, 'Data Jelajah - Deep Search', $cost, $desc);
                    $user->refresh();
                } catch (\Exception $e) {
                    Log::warning("[DeepSearchJob] Saldo habis untuk user ID {$this->userId}. Berhenti memproses sisa data.");
                    break; // Berhenti jika saldo habis
                }
            }

            $status = $hasPhone ? 'success' : 'pending';

            $data = [
                'user_id'       => $this->userId,
                'name'          => $name,
                'phone'         => $hasPhone ? preg_replace('/[^0-9\+]/', '', $placeData['phone']) : null,
                'email'         => null,
                'website'       => null,
                'has_website'   => false,
                'rating'        => $placeData['rating'] ?? null,
                'source'        => 'gmaps',
                'address'       => $placeData['address'] ?? $this->location,
                'province'      => null,
                'city'          => $this->location,
                'district'      => null,
                'subdistrict'   => null,
                'latitude'      => null,
                'longitude'     => null,
                'place_id'      => $placeId ?? ('gmaps_deep_' . uniqid()),
                'enrich_status' => $status
            ];

            TemporaryPlace::create($data);
        }

        Log::info("[DeepSearchJob] Berhasil memproses data baru. Data pending akan dilanjutkan oleh EnrichPlacesJob.");

        // Memicu EnrichPlacesJob untuk memproses data 'pending'
        \App\Jobs\EnrichPlacesJob::dispatch();
        
        // Cadangan CLI artisan untuk worker
        $artisan = base_path('artisan');
        $cmd = "php {$artisan} scraper:enrich-pending > /dev/null 2>&1 &";
        exec($cmd);
    }
}
