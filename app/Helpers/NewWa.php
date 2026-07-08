<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Log;
use Modules\Device\Models\Device;
use Modules\Whatsapp\Providers\Messaging\AutomationProvider;
use Modules\Whatsapp\Providers\Messaging\MetaOfficialProvider;

class NewWa
{
    /**
     * Factory method to get the correct provider for a device.
     */
    public static function getProvider(Device $device)
    {
        if ($device->provider === 'official') {
            return new MetaOfficialProvider();
        }

        return new AutomationProvider();
    }

    public static function start($data)
    {
        $device = self::getDevice($data);
        if (!$device) return json_encode(['status' => false, 'message' => 'Device not found']);

        return self::getProvider($device)->start($data);
    }

    public static function qrcode($data)
    {
        $device = self::getDevice($data);
        if (!$device) return json_encode(['status' => false, 'message' => 'Device not found']);

        $provider = self::getProvider($device);
        if (method_exists($provider, 'qrcode')) {
            return $provider->qrcode($data);
        }

        return json_encode(['status' => false, 'message' => 'QR Code not supported for this provider']);
    }

    public static function send($data)
    {
        $device = self::getDevice($data);
        if (!$device) return json_encode(['status' => false, 'message' => 'Device not found']);

        // Trial Limit Check (Only for non-official or apply to both? Let's keep it for both for now)
        if ($device->user && $device->user->produk === 'Trial') {
            $userId = $device->user_id;
            $todaySent = \Illuminate\Support\Facades\DB::table("zu{$userId}_responses")
                ->where('from_me', 'Y')
                ->whereDate('created_at', \Carbon\Carbon::today())
                ->count();

            if ($todaySent >= 25) {
                return json_encode([
                    'status' => false,
                    'message' => "Batas harian akun Trial (25 pesan) sudah tercapai. Silakan upgrade plan Anda untuk mengirim lebih banyak pesan.",
                ]);
            }
        }

        return self::getProvider($device)->send($data);
    }

    public static function logout($data)
    {
        $device = self::getDevice($data);
        if (!$device) return json_encode(['status' => false, 'message' => 'Device not found']);

        return self::getProvider($device)->logout($data);
    }

    /**
     * Helper to retrieve device from $data
     */
    protected static function getDevice($data)
    {
        $device_id = $data['token'] ?? $data['instance'] ?? $data['device_id'] ?? null;
        if (!$device_id) return null;

        return Device::where('id', $device_id)->with(['server', 'user'])->first();
    }

    // Keep other static methods that are provider-dependent or fallback to automation
    public static function typing($data)
    {
        $device = self::getDevice($data);
        if (!$device) return json_encode(['status' => false, 'message' => 'Device not found']);

        return self::getProvider($device)->typing($data);
    }

    // Proxy for automation specific features
    public static function __callStatic($name, $arguments)
    {
        $data = $arguments[0] ?? [];
        $device = self::getDevice($data);
        
        if ($device && $device->provider === 'automation') {
            $provider = new AutomationProvider();
            if (method_exists($provider, $name)) {
                return $provider->$name(...$arguments);
            }
        }

        return json_encode(['status' => false, 'message' => "Method $name not supported for this provider"]);
    }
}
