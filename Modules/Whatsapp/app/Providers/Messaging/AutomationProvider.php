<?php

namespace Modules\Whatsapp\Providers\Messaging;

use Modules\Whatsapp\Interfaces\MessagingProviderInterface;
use Illuminate\Support\Facades\Log;
use Modules\Device\Models\Device;

class AutomationProvider implements MessagingProviderInterface
{
    public function getName(): string
    {
        return 'automation';
    }

    public function send(array $data)
    {
        return $this->curl("api/send", $data);
    }

    public function start(array $data)
    {
        return $this->curl("api/start", $data);
    }

    public function logout(array $data)
    {
        return $this->curl("api/logout", $data, "POST");
    }

    public function qrcode(array $data)
    {
        return $this->curl("api/qrcode", $data, "GET");
    }

    public function typing(array $data)
    {
        return $this->curl("api/presence", $data, "POST");
    }

    public function groupList(array $data)
    {
        return $this->curl("api/group-list-with-contact", $data, "POST");
    }

    public function groupInfo(array $data)
    {
        return $this->curl("api/group-info", $data, "POST");
    }

    /**
     * Replicating the existing CURL logic from NewWa.php
     */
    protected function curl($url, $data, $method = "POST")
    {
        $device_id = $data['token'] ?? $data['instance'] ?? null;
        $device = Device::where('id', $device_id)->with('server')->first();

        if ($device && $device->server) {
            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_URL => $device->server->ip . ":" . $device->server->port . "/" . $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => $method,
                CURLOPT_POSTFIELDS => json_encode($data),
                CURLOPT_HTTPHEADER => [
                    "Content-Type: application/json",
                    "apikey: " . $device->server->apikey
                ],
            ]);
            
            $response = curl_exec($curl);
            $err = curl_error($curl);
            curl_close($curl);

            if ($err) {
                Log::error("AutomationProvider CURL Error: " . $err, ['url' => $url, 'data' => $data]);
                return json_encode([
                    'status' => false,
                    'message' => "Server offline",
                    "error" => $err,
                    'data' => $data
                ]);
            } else {
                Log::info("AutomationProvider CURL Response for " . $url, ['response' => $response, 'token' => $data['token'] ?? null]);
                return $response;
            }
        }
        
        return json_encode(['status' => false, 'message' => 'Device or Server not found']);
    }
}
