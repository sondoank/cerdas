<?php

namespace Modules\Whatsapp\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Antrian;
use App\Jobs\ProsesJob;
use App\Helpers\MyFunction;
use Carbon\Carbon;

class OtpController extends Controller
{
    public function sendOtp(Request $request)
    {
        // 1. Validate API Key
        $apiKey = $request->header('Authorization') ?? $request->api_key;
        if (str_starts_with($apiKey, 'Bearer ')) {
            $apiKey = substr($apiKey, 7);
        }

        $user = DB::table('users')->where('api_key', $apiKey)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid API Key'
            ], 401);
        }

        // 2. Validate Input
        $request->validate([
            'phone' => 'required',
            'otp' => 'required',
            'template' => 'nullable|string'
        ]);

        $phone = MyFunction::phone_format($request->phone);
        $otpCode = $request->otp;
        
        // 2.1 Resolve Template
        $templateId = $user->otp_template_id;
        $requestedTemplate = $request->template;
        
        if ($requestedTemplate) {
            $foundTpl = DB::table('meta_templates')
                ->where('user_id', $user->id)
                ->where('name', $requestedTemplate)
                ->first();
            if ($foundTpl) {
                $templateId = $foundTpl->id;
            }
        }

        $finalMessage = "Kode verifikasi Anda adalah: $otpCode. Jangan berikan kode ini kepada siapapun.";
        
        if ($templateId) {
            $tpl = DB::table('meta_templates')->where('id', $templateId)->first();
            if ($tpl) {
                $components = json_decode($tpl->components, true);
                $body = collect($components)->firstWhere('type', 'BODY');
                if ($body) {
                    $finalMessage = str_replace(['{{1}}', '*{{1}}*'], ['*' . $otpCode . '*', '*' . $otpCode . '*'], $body['text']);
                }
            }
        }

        // 3. Rate Limit Check (Security)
        $recentCount = DB::table('otp_logs')
            ->where('phone', $phone)
            ->where('user_id', $user->id)
            ->where('created_at', '>=', Carbon::now()->subHour())
            ->count();

        if ($recentCount >= ($user->otp_rate_limit ?? 5)) {
            return response()->json([
                'success' => false,
                'message' => 'Rate limit exceeded for this phone number. Try again later.'
            ], 429);
        }

        // 4. Determine Device
        $deviceId = $user->otp_device_id ?? DB::table('devices')->where('user_id', $user->id)->first()->id ?? null;

        if (!$deviceId) {
            return response()->json([
                'success' => false,
                'message' => 'No WhatsApp device configured for OTP.'
            ], 400);
        }

        // 5. Insert into Antrian (High Priority logic)
        $antrianId = DB::table('antrians')->insertGetId([
            'user_id' => $user->id,
            'device_id' => $deviceId,
            'phone' => $phone,
            'message' => $finalMessage,
            'status' => 1, // Pending/Processing
            'sending_mode' => 'cloud',
            'template_id' => $templateId, // Link to template if applicable
            'created_at' => now(),
            'processed_at' => now(),
        ]);

        // 6. Log the OTP
        DB::table('otp_logs')->insert([
            'user_id' => $user->id,
            'device_id' => $deviceId,
            'phone' => $phone,
            'otp_code' => $otpCode,
            'message' => $finalMessage,
            'status' => 0, // Pending
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // 7. Instant Dispatch for Speed
        ProsesJob::dispatch($deviceId)->onQueue('whatsapp-messages');

        return response()->json([
            'success' => true,
            'message' => 'OTP sent successfully',
            'data' => [
                'id' => $antrianId,
                'phone' => $phone,
                'status' => 'QUEUED'
            ]
        ]);
    }
}
