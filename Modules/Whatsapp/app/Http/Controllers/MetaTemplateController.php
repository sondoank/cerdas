<?php

namespace Modules\Whatsapp\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Modules\Device\Models\Device;
use Modules\Whatsapp\Models\MetaTemplate;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MetaTemplateController extends Controller
{
    /**
     * Display a listing of official templates.
     */
    public function index()
    {
        $templates = MetaTemplate::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('Whatsapp::MetaTemplateIndex', [
            'templates' => $templates
        ]);
    }

    /**
     * Sync templates from Meta Cloud API
     */
    public function sync(Request $request)
    {
        try {
            // 1. Get official device credentials
            $device = Device::where(function($query) {
                $query->where('user_id', Auth::id())
                      ->orWhere('shared_user_id', Auth::id());
            })
                ->where('provider', 'official')
                ->whereNotNull('meta_waba_id')
                ->whereNotNull('meta_access_token')
                ->first();

            if (!$device) {
                return redirect()->back()->with('error', 'Silakan hubungkan device Official Meta terlebih dahulu untuk sinkronisasi template.');
            }

            // 2. Fetch from Meta
            $response = Http::withToken($device->meta_access_token)
                ->get("https://graph.facebook.com/v21.0/{$device->meta_waba_id}/message_templates");

            if (!$response->successful()) {
                Log::error("Meta Template Sync Error: " . $response->body());
                return redirect()->back()->with('error', 'Gagal memanggil API Meta: ' . ($response->json()['error']['message'] ?? 'Unknown Error'));
            }

            $templates = $response->json()['data'] ?? [];

            // 3. Upsert into database
            foreach ($templates as $tmpl) {
                MetaTemplate::updateOrCreate(
                    ['meta_template_id' => $tmpl['id']],
                    [
                        'user_id'    => Auth::id(),
                        'name'       => $tmpl['name'],
                        'category'   => $tmpl['category'],
                        'language'   => $tmpl['language'],
                        'status'     => $tmpl['status'],
                        'waba_id'    => $device->meta_waba_id,
                        'components' => $tmpl['components']
                    ]
                );
            }

            return redirect()->back()->with('success', count($templates) . ' Template berhasil disinkronisasi dari Meta.');
        } catch (\Exception $e) {
            Log::error("Meta Template Sync Exception: " . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem saat sinkronisasi.');
        }
    }

    /**
     * Display WOM analytics.
     */
    public function analytics()
    {
        $userId = Auth::id();
        $tableName = "zu{$userId}_responses";
        
        $stats = [
            'sent' => 0,
            'delivered' => 0,
            'read' => 0,
            'failed' => 0,
            'total' => 0
        ];


        // 1. Get official device
        $device = Device::where(function($query) use ($userId) {
                $query->where('user_id', $userId)
                      ->orWhere('shared_user_id', $userId);
            })
            ->where('provider', 'official')
            ->whereNotNull('meta_phone_number_id')
            ->whereNotNull('meta_access_token')
            ->first();

        $health = [
            'quality' => 'UNKNOWN',
            'limit' => 'UNKNOWN',
            'status' => 'UNKNOWN',
            'connected' => false
        ];

        if ($device) {
            $health['connected'] = true;
            try {
                // Fetch health from Meta
                $response = Http::withToken($device->meta_access_token)
                    ->get("https://graph.facebook.com/v21.0/{$device->meta_phone_number_id}", [
                        'fields' => 'quality_rating,messaging_limit_tier,name_status'
                    ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $health['quality'] = $data['quality_rating'] ?? 'UNKNOWN';
                    $health['limit'] = $data['messaging_limit_tier'] ?? 'UNKNOWN';
                    $health['status'] = $data['name_status'] ?? 'UNKNOWN';
                }
            } catch (\Exception $e) {
                Log::error("Error fetching Meta Health: " . $e->getMessage());
            }
        }

        // 2. Statistics & 3. Daily Stats (Corrected logic)
        $officialDevices = Device::where(function($query) use ($userId) {
                $query->where('user_id', $userId)
                      ->orWhere('shared_user_id', $userId);
            })
            ->where('provider', 'official')
            ->pluck('id');
        
        $tableName = "zu{$userId}_responses";
        
        if (Schema::hasTable($tableName) && $officialDevices->isNotEmpty()) {
            $baseQuery = \DB::table($tableName)->whereIn('token', $officialDevices);
            
            $stats = [
                'total'     => (clone $baseQuery)->count(),
                'delivered' => (clone $baseQuery)->where('status', 'delivered')->count(),
                'read'      => (clone $baseQuery)->where('status', 'read')->count(),
                'failed'    => (clone $baseQuery)->where('status', 'failed')->count(),
            ];
            
            $daily = (clone $baseQuery)
                ->where('created_at', '>=', now()->subDays(7))
                ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date', 'ASC')
                ->get();
        } else {
            $stats = ['total' => 0, 'delivered' => 0, 'read' => 0, 'failed' => 0];
            $daily = [];
        }

        return Inertia::render('Whatsapp::MetaAnalytics', [
            'stats'  => $stats,
            'daily'  => $daily,
            'health' => $health
        ]);
    }
}
