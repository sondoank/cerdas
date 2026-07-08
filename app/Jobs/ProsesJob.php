<?php

namespace App\Jobs;

use App\Helpers\MyFunction;
use App\Helpers\NewWa;
use App\Helpers\WhatsappHelper;
use App\Models\Antrian;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\Device\Models\Device;
use Rap2hpoutre\FastExcel\Facades\FastExcel;

class ProsesJob implements ShouldQueue
{
    use Queueable;
    protected $device_id;
    public $timeout = 3600; // 1 hour timeout

    public function __construct($device_id)
    {
        $this->device_id = $device_id;
    }

    public function handle(): void
    {
        // echo "Job Berjalan\n";
        $did = $this->device_id;

        if (!$did) {
            echo "Device ID tidak ada. Menghentikan job.\n";
            return;
        }

        try {
            $d = Device::where('id', $did)->first();
            
            if (!$d) {
                echo "Device dengan ID $did tidak ditemukan. Menghentikan job.\n";
                return;
            }

            echo "Device ID : $did\n";
            $userId = $d->user_id;

            $antrian = new Antrian();
            $antrian->setTable('zu' . $userId . '_antrians');


            // 2. Daily Limit Check
            $user = User::find($userId);
            $isTrial = ($user && $user->produk === 'Trial');
            $dailyLimit = $isTrial ? 25 : 500; // 25 for Trial, 500 for safety on regular accounts

            $todaySent = $antrian->where('status', 2)
                ->where('device_id', $did)
                ->whereDate('sent_at', date('Y-m-d'))
                ->count();

            if ($todaySent >= $dailyLimit) {
                echo "Device $did sudah mencapai batas harian ($dailyLimit). Berhenti.\n";
                return;
            }


            // Lakukan query pada tabel dinamis (Hanya untuk Jalur Cloud)
            // Mendukung penjadwalan dengan filter created_at
            $pendingIds = $antrian->where('sending_mode', 'cloud')
                ->where('device_id', $did)
                ->where(function($q) {
                    $q->where('status', 1)
                      ->orWhere(function($q2) {
                          $q2->where('status', 9)
                             ->where('updated_at', '<', now()->subHours(1));
                      });
                })
                ->where(function($q) {
                    $q->where('created_at', '<=', now())
                      ->orWhereNull('created_at');
                })
                ->pluck('id');

            if ($pendingIds->isEmpty()) {
                return;
            }

            // Mark as processing (status 9) immediately to prevent parallel jobs from picking them up
            $antrian->whereIn('id', $pendingIds)->update(['status' => 9, 'updated_at' => now()]);

            // Fetch the data that we just marked
            $data = $antrian->whereIn('id', $pendingIds)->get();

            // 3. Shuffle Queue (Random Order)
            $data = $data->shuffle();

            $consecutiveFailures = 0;
            $maxFailures = 5; // Auto-pause after 5 consecutive failures

            foreach ($data as $item) {
                // Log::info(['phone', $item->phone]);
                // $item->message 
                if (!empty($item->pause)) {
                    sleep($item->pause); // Delay dalam detik
                }

                if (!$item->phone) {
                    $item->update(['status' => 4, 'updated_at' => now(), 'report' => 'Phone Kosong']);
                    continue;
                }

                // Check if the user paused or deleted the item while the job is running
                $freshItem = DB::table($antrian->getTable())->where('id', $item->id)->first();
                if (!$freshItem || $freshItem->status == 5) {
                    continue; // Skip processing if paused or deleted
                }

                $message  = str_replace('[salam]', MyFunction::salam('salam'), $item->message);
                $message = MyFunction::gantiSalamWaktu($message);
                // echo "Message : $message\n";
                if ($item->meta_template_id) {
                    $payloadData = json_decode($item->payload, true);
                    $dataWa = [
                        'token' => $item->device_id,
                        'phone' => $item->phone,
                        'type' => 'template',
                        'template' => [
                            'name' => $payloadData['template_name'] ?? $item->message,
                            'language' => [
                                'code' => $payloadData['language'] ?? 'id'
                            ],
                            'components' => $payloadData['components'] ?? []
                        ],
                        'delay' => 1
                    ];
                    $response = NewWa::send($dataWa);
                } elseif ($item->file) {
                    // $response = WhatsappHelper::sendImage($item->device_id, $item->phone, $message, $item->file);
                    $dataWa = [
                        'token' => $item->device_id,
                        'message' => $message,
                        'phone' => $item->phone,
                        'file_url' => $item->file,
                        'delay' => 1
                    ];
                    $response = NewWa::send($dataWa);
                } else {
                    // $response = WhatsappHelper::send($item->device_id, $item->phone, $message, $item->file);
                    $dataWa = [
                        'token' => $item->device_id,
                        'message' => $message,
                        'phone' => $item->phone,
                        'delay' => 1
                    ];
                    $response = NewWa::send($dataWa);
                }
                // echo "Response : $response\n";

                $responseData = json_decode($response, true);

                if ($responseData) {
                    $messageId = $responseData['data']['messageid'] ?? null;
                    
                    // Support Meta ID format
                    if (!$messageId && $d->provider === 'official') {
                        $messageId = $responseData['data']['messages'][0]['id'] ?? null;
                    }

                    if ($messageId) {

                        $item->update([
                            'status'     => 2,
                            'updated_at' => now(),
                            'report'     => $responseData['message'] ?? 'Terkirim',
                            'messageid'  => $messageId,
                            'sent_at'    => now(),
                        ]);

                        // Sync to Responses (Chat Log) table so it appears in Live Chat
                        $responseTable = "zu{$userId}_responses";
                        if (\Illuminate\Support\Facades\Schema::hasTable($responseTable)) {
                            $displayText = $item->message;
                            
                            // If it's a template, try to get the actual body text
                            if ($item->meta_template_id) {
                                $template = DB::table('meta_templates')->where('meta_template_id', $item->meta_template_id)->first();
                                if ($template) {
                                    $components = json_decode($template->components, true);
                                    $body = collect($components)->firstWhere('type', 'BODY');
                                    if ($body && isset($body['text'])) {
                                        $displayText = $body['text'];
                                        // Replace variables {{1}}, {{2}}, etc.
                                        $payloadData = json_decode($item->payload, true);
                                        $vars = [];
                                        if (isset($payloadData['components'])) {
                                            foreach ($payloadData['components'] as $comp) {
                                                if ($comp['type'] === 'body' && isset($comp['parameters'])) {
                                                    foreach ($comp['parameters'] as $p) {
                                                        $vars[] = $p['text'] ?? ($p['image']['url'] ?? '[media]');
                                                    }
                                                }
                                            }
                                        }
                                        
                                        foreach ($vars as $i => $v) {
                                            $displayText = str_replace('{{' . ($i + 1) . '}}', $v, $displayText);
                                        }
                                    }
                                }
                            }

                            DB::table($responseTable)->insert([
                                'token' => $did,
                                'phone' => $item->phone,
                                'name' => 'Official Broadcast',
                                'message' => $displayText,
                                'from_me' => 'Y',
                                'message_id' => $messageId,
                                'status' => 'sent',
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }

                        $consecutiveFailures = 0; // Reset counter on success
                        
                        // Safety delay to prevent race conditions and ensure stability
                        sleep(1);
                        
                        // Reconnect DB for long-running batches
                        DB::reconnect();
                    } elseif (
                        (Log::info(['ProsesJob Offline Check', $responseData])) ||
                        (isset($responseData['status']) && in_array($responseData['status'], ['OFFLINE', 'ERROR'], true)) || 
                        (isset($responseData['message']) && in_array(strtolower($responseData['message']), ['device offline', 'whatsapp offline', 'server offline'])) ||
                        (isset($responseData['status']) && $responseData['status'] === false && (!isset($responseData['message']) || (!str_contains(strtolower($responseData['message']), 'meta api error') && !str_contains(strtolower($responseData['message']), 'belum terdaftar'))))
                    ) {
                        // Retry once after 5 seconds
                        echo "Device Offline. Mencoba Re-connect...\n";
                        sleep(5);
                        $resRetry = NewWa::start(['token' => $item->device_id]);
                        $resRetryData = json_decode($resRetry, true);
                        
                        if (isset($resRetryData['message']) && $resRetryData['message'] === 'AUTHENTICATED') {
                            echo "Re-connect Berhasil. Mengirim ulang...\n";
                            $response = NewWa::send($dataWa);
                            $responseData = json_decode($response, true);
                            
                            // Re-process response after retry
                            if ($responseData && (isset($responseData['data']['messageid']) || ($d->provider === 'official' && isset($responseData['data']['messages'][0]['id'])))) {
                                $messageId = $responseData['data']['messageid'] ?? $responseData['data']['messages'][0]['id'];
                                $item->update([
                                    'status'     => 2,
                                    'updated_at' => now(),
                                    'report'     => 'Terkirim (Retry)',
                                    'messageid'  => $messageId,
                                    'sent_at'    => now(),
                                ]);
                                $consecutiveFailures = 0;
                                continue;
                            }
                        }

                        // If still offline after retry, try failover
                        $fallbackDevice = Device::where('user_id', $userId)
                            ->where('id', '!=', $item->device_id)
                            ->where('status', 'ONLINE')
                            ->first();

                        if ($fallbackDevice) {
                            echo "Failover Aktif! Memindahkan ke Device: {$fallbackDevice->id}\n";
                            // Update all remaining items for this user in this batch to the new device
                            $antrian->where('status', 1)
                                ->where('device_id', $item->device_id)
                                ->update(['device_id' => $fallbackDevice->id]);
                            
                            // Also update current item and retry sending
                            $item->update(['device_id' => $fallbackDevice->id, 'report' => 'Failover']);
                            $dataWa['token'] = $fallbackDevice->id;
                            $response = NewWa::send($dataWa);
                            $responseData = json_decode($response, true);
                            
                            if ($responseData && (isset($responseData['data']['messageid']) || ($d->provider === 'official' && isset($responseData['data']['messages'][0]['id'])))) {
                                $messageId = $responseData['data']['messageid'] ?? $responseData['data']['messages'][0]['id'];
                                $item->update([
                                    'status'     => 2,
                                    'updated_at' => now(),
                                    'report'     => 'Terkirim (Failover)',
                                    'messageid'  => $messageId,
                                    'sent_at'    => now(),
                                ]);
                                $consecutiveFailures = 0;
                                continue;
                            }
                        }

                        $item->update([
                            'status'     => 1,
                            'updated_at' => now(),
                            'report'     => 'Menunggu Device Online (Auto-Retry)',
                        ]);
                        echo "Device Tetap Offline & Tidak ada fallback. Pesan dikembalikan ke Antrian.\n";
                        
                        // Revert remaining status 9 items in this batch to status 1 so they don't get stuck forever
                        $antrian->whereIn('id', $pendingIds)->where('status', 9)->update([
                            'status' => 1,
                            'updated_at' => now(),
                            'report' => 'Menunggu Device Online'
                        ]);
                        break;
                    } else {
                        // Format response tidak dikenali atau error pengiriman (misal nomor salah)
                        $item->update([
                            'status'     => 4,
                            'updated_at' => now(),
                            'report'     => $responseData['message'] ?? 'Gagal / Nomor tidak terdaftar',
                        ]);
                        $consecutiveFailures++;
                    }
                } else {
                    $item->update([
                        'status'     => 4,
                        'updated_at' => now(),
                        'report'     => 'Device tidak ditemukan / response tidak valid',
                    ]);
                    $consecutiveFailures++;
                }

                // 4. Failure Threshold Check
                if ($consecutiveFailures >= $maxFailures) {
                    echo "Mencapai batas kegagalan berturut-turut ($maxFailures). Auto-pause device $did.\n";
                    // Pause remaining items in this batch (that were already marked as status 9)
                    $antrian->whereIn('id', $pendingIds)->where('status', 9)->update(['status' => 5, 'report' => 'Auto-Paused due to failures']);
                    break;
                }
            }
        } catch (\Throwable $th) {
            echo $th->getMessage();
            // Log::error(['device tidak ditemukan', $th]);
        }
    }
}
