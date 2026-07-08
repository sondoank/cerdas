<?php

namespace App\Jobs;

use App\Helpers\MyFunction;
use App\Helpers\WhatsappHelper;
use App\Models\Antrian;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Modules\Device\Models\Device;

class ProsesPesan implements ShouldQueue
{
    use Queueable;
    protected $userId;

    public function __construct($userId)
    {
        $this->userId = $userId;
    }

    public function handle(): void
    {
        // Log::info(['ProsesPesan:handle:running', $this->userId]);
        $antrian = new Antrian();
        $antrian->setTable("zu{$this->userId}_antrians");

        // Lakukan query pada tabel dinamis (Hanya Cloud API)
        $data = $antrian->where('status', 1)
            ->where('sending_mode', 'cloud')
            ->get();

        foreach ($data as $item) {
            // $item->message 
            if (!empty($item->pause)) {
                sleep($item->pause); // Delay dalam detik
            }
            // dd($item);
            // $item->update(['processed_at' => now()]);
            // Log::info('ProsesPesan:handle', ['item' => $item]);
            $device_id = $item->device_id;
            // dd($device_id);
            $device = Device::where('id', $device_id)->first();
            // dd($device);
            if ($device) {
                // if ($item->device_id) {
                if (!$item->phone) {
                    $item->update(['status' => 4, 'updated_at' => now(), 'report' => 'Phone Kosong']);
                    continue;
                }
                $message  = str_replace('[salam]', MyFunction::salam('salam'), $item->message);
                $message = MyFunction::gantiSalamWaktu($message);

                $sendData = [
                    'device_id' => $item->device_id,
                    'token'     => $item->device_id, // For backward compatibility in some providers
                    'phone'     => $item->phone,
                    'delay'     => 1,
                ];

                if ($item->meta_template_id && $item->payload) {
                    $sendData['type'] = 'template';
                    $sendData['template'] = json_decode($item->payload, true);
                } else {
                    $sendData['message'] = $message;
                    if ($item->file) {
                        $sendData['type'] = 'image';
                        $sendData['image'] = $item->file;
                    }
                }

                try {
                    $responseJson = \App\Helpers\NewWa::send($sendData);
                    $responseData = json_decode($responseJson, true);
                } catch (\Exception $e) {
                    Log::error("ProsesPesan Error sending: " . $e->getMessage());
                    $item->update(['status' => 3, 'report' => 'Error: ' . $e->getMessage()]);
                    continue;
                }

                Log::info('NewWa Response:', [
                    'userId' => $this->userId,
                    'phone' => $item->phone,
                    'response' => $responseData,
                ]);

                if ($responseData && isset($responseData['status']) && $responseData['status'] === true) {
                    // Success
                    $messageId = $responseData['data']['key']['id'] ?? $responseData['data']['messages'][0]['id'] ?? 'sent';
                    $item->update([
                        'status' => 2,
                        'updated_at' => now(),
                        'report' => 'Terkirim',
                        'messageid' => $messageId,
                        'sent_at' => now()
                    ]);
                } else {
                    // Failed
                    $errorMsg = $responseData['message'] ?? 'Gagal Terkirim';
                    $item->update([
                        'status' => 3,
                        'updated_at' => now(),
                        'report' => $errorMsg
                    ]);
                }

            } else {
                $item->update(['status' => 4, 'updated_at' => now(), 'report' => 'Device tidak ditemukan']);
            }
        }
    }
}
