<?php

namespace Modules\Whatsapp\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Helpers\MyFunction;
use App\Jobs\ProsesJob;
use App\Models\User;
use App\Models\Contact;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Modules\Device\Models\Device;
use Modules\Whatsapp\Models\MetaTemplate;

class ClientPortalController extends Controller
{
    /**
     * Rename index to dashboard for clarity
     */
    public function dashboard()
    {
        $user = Auth::user();
        $userId = $user->id;
        
        // Dynamic table names
        $antrianTable = "zu{$userId}_antrians";
        $responseTable = "zu{$userId}_responses";

        // Stats for Dashboard
        $stats = [
            'total_blast' => 0,
            'success_rate' => 0,
            'remaining_credit' => $user->saldo ?? 0,
            'today_sent' => 0
        ];

        if (\Illuminate\Support\Facades\Schema::hasTable($antrianTable)) {
            $stats['total_blast'] = DB::table($antrianTable)->count();
            $stats['today_sent'] = DB::table($antrianTable)
                ->where('created_at', '>=', now()->startOfDay())
                ->where('status', 2)
                ->count();
            
            $success = DB::table($antrianTable)->where('status', 2)->count();
            $failed = DB::table($antrianTable)->whereIn('status', [3, 4])->count();
            $totalDone = $success + $failed;
            
            if ($totalDone > 0) {
                $stats['success_rate'] = round(($success / $totalDone) * 100, 1);
            }
        }

        return Inertia::render('Whatsapp::Client/Dashboard', [
            'stats' => $stats,
            'user' => $user
        ]);
    }

    /**
     * Show transaction history (topup + usage/deductions).
     */
    public function transactionHistory(Request $request)
    {
        $user = Auth::user();
        $userId = $user->id;

        // 1. Topup History (credit in)
        $topups = DB::table('topup_requests')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($item) {
                $item->type = 'topup';
                $item->label = 'Topup Saldo';
                $item->amount_display = $item->amount + ($item->bonus_amount ?? 0);
                $item->direction = 'credit'; // masuk
                return $item;
            });

        // 2. Campaign Spend (debit out) - from user's own antrian table
        $antrianTable = "zu{$userId}_antrians";
        $spends = collect();

        if (\Illuminate\Support\Facades\Schema::hasTable($antrianTable)) {
            $userBiaya = $user->biaya_pesan > 0 ? $user->biaya_pesan : 200;
            $localRate = $user->wa_rate_local > 0 ? $user->wa_rate_local : 850;
            $globalRate = $user->wa_rate_global > 0 ? $user->wa_rate_global : 1500;

            $costSql = "SUM(
                CASE 
                    WHEN meta_template_id IS NOT NULL THEN 
                        CASE WHEN phone LIKE '62%' THEN {$localRate} ELSE {$globalRate} END
                    ELSE {$userBiaya}
                END
            ) as total_cost";

            $rawSpends = DB::table($antrianTable)
                ->select(
                    'judul as label',
                    DB::raw('MIN(created_at) as created_at'),
                    DB::raw('COUNT(*) as total_messages'),
                    DB::raw('SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) as success_count'),
                    DB::raw($costSql)
                )
                ->whereNotNull('judul')
                ->where('judul', '!=', '')
                ->groupBy('judul')
                ->get();
                
            if ($userId == 1 && \Illuminate\Support\Facades\Schema::hasTable('zu327_antrians')) {
                $spends327 = DB::table('zu327_antrians')
                    ->select(
                        'judul as label',
                        DB::raw('MIN(created_at) as created_at'),
                        DB::raw('COUNT(*) as total_messages'),
                        DB::raw('SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) as success_count'),
                        DB::raw($costSql)
                    )
                    ->whereNotNull('judul')
                    ->where('judul', '!=', '')
                    ->where('user_id', 1)
                    ->groupBy('judul')
                    ->get();
                $rawSpends = $rawSpends->concat($spends327);
            }
            
            $rawSpends = $rawSpends->map(function($item) {
                    $item->type = 'usage';
                    $item->direction = 'debit'; // keluar
                    $item->status = 'success';
                    $item->amount_display = $item->total_cost;
                    return $item;
                });

            $spends = $rawSpends;
        }

        // 3. Merge and sort by created_at descending
        $all = $topups->concat($spends)->sortByDesc('created_at')->values();

        // 4. Compute summary stats
        $totalTopup = $topups->where('status', 'success')->sum('amount_display');
        $totalUsage = $spends->sum('amount_display');

        return Inertia::render('Whatsapp::Client/TransactionHistory', [
            'transactions' => $all,
            'summary' => [
                'total_topup' => $totalTopup,
                'total_usage' => $totalUsage,
                'current_balance' => $user->saldo ?? 0,
            ],
            'user' => $user,
        ]);
    }

    public function templates()
    {
        $user = Auth::user();
        
        $templates = MetaTemplate::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
            
        $device = Device::where(function($query) use ($user) {
                $query->where('user_id', $user->id)
                      ->orWhere('shared_user_id', $user->id);
            })
            ->where('provider', 'official')
            ->whereNotNull('meta_waba_id')
            ->whereNotNull('meta_access_token')
            ->first();

        return Inertia::render('Whatsapp::Client/Templates/Index', [
            'templates' => $templates,
            'has_official_device' => $device ? true : false,
            'user' => $user
        ]);
    }

    public function createTemplate()
    {
        $user = Auth::user();
        $device = Device::where(function($query) use ($user) {
                $query->where('user_id', $user->id)
                      ->orWhere('shared_user_id', $user->id);
            })
            ->where('provider', 'official')
            ->whereNotNull('meta_waba_id')
            ->whereNotNull('meta_access_token')
            ->first();

        if (!$device) {
            return redirect()->route('client.portal.templates')->with('error', 'Silakan hubungkan device Official Meta terlebih dahulu.');
        }

        return Inertia::render('Whatsapp::Client/Templates/Create', [
            'user' => $user
        ]);
    }

    public function storeTemplate(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:MARKETING,UTILITY,AUTHENTICATION',
            'language' => 'required|string',
            'components' => 'required|array'
        ]);

        $user = Auth::user();
        $device = Device::where(function($query) use ($user) {
                $query->where('user_id', $user->id)
                      ->orWhere('shared_user_id', $user->id);
            })
            ->where('provider', 'official')
            ->whereNotNull('meta_waba_id')
            ->whereNotNull('meta_access_token')
            ->first();

        if (!$device) {
            return redirect()->back()->with('error', 'Device Official Meta tidak ditemukan.');
        }

        try {
            $response = Http::withToken($device->meta_access_token)
                ->post("https://graph.facebook.com/v21.0/{$device->meta_waba_id}/message_templates", [
                    'name' => $request->name,
                    'category' => $request->category,
                    'language' => $request->language,
                    'components' => $request->components,
                ]);

            if (!$response->successful()) {
                Log::error("Meta Template Create Error: " . $response->body());
                return redirect()->back()->with('error', 'Gagal membuat template di Meta: ' . ($response->json()['error']['message'] ?? 'Unknown Error'));
            }

            $tmpl = $response->json();

            MetaTemplate::create([
                'user_id'    => $user->id,
                'meta_template_id' => $tmpl['id'],
                'name'       => $request->name,
                'category'   => $request->category,
                'language'   => $request->language,
                'status'     => $tmpl['status'] ?? 'PENDING',
                'waba_id'    => $device->meta_waba_id,
                'components' => $request->components
            ]);

            return redirect()->route('client.portal.templates')->with('success', 'Template berhasil diajukan ke Meta.');
        } catch (\Exception $e) {
            Log::error("Meta Template Create Exception: " . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem saat membuat template.');
        }
    }

    public function syncTemplates(Request $request)
    {
        try {
            $user = Auth::user();
            $device = Device::where(function($query) use ($user) {
                $query->where('user_id', $user->id)
                      ->orWhere('shared_user_id', $user->id);
            })
                ->where('provider', 'official')
                ->whereNotNull('meta_waba_id')
                ->whereNotNull('meta_access_token')
                ->first();

            if (!$device) {
                return redirect()->back()->with('error', 'Silakan hubungkan device Official Meta terlebih dahulu.');
            }

            $response = Http::withToken($device->meta_access_token)
                ->get("https://graph.facebook.com/v21.0/{$device->meta_waba_id}/message_templates");

            if (!$response->successful()) {
                Log::error("Meta Template Sync Error: " . $response->body());
                return redirect()->back()->with('error', 'Gagal memanggil API Meta: ' . ($response->json()['error']['message'] ?? 'Unknown Error'));
            }

            $templates = $response->json()['data'] ?? [];

            foreach ($templates as $tmpl) {
                MetaTemplate::updateOrCreate(
                    ['meta_template_id' => $tmpl['id']],
                    [
                        'user_id'    => $user->id,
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
     * Show the form for creating a new campaign.
     */
    public function createCampaign()
    {
        $user = Auth::user();
        
        // Fetch all devices for the user
        $devices = DB::table('devices')
            ->where('user_id', $user->id)
            ->get();

        // Fetch approved templates
        $templates = DB::table('meta_templates')
            ->where('user_id', $user->id)
            ->where('status', 'APPROVED')
            ->get();

        // Stats for Sidebar
        $stats = [
            'remaining_credit' => $user->saldo ?? 0,
        ];

        return Inertia::render('Whatsapp::Client/CreateCampaign', [
            'templates' => $templates,
            'devices' => $devices,
            'user' => $user,
            'stats' => $stats
        ]);
    }

    /**
     * Store a newly created campaign.
     */
    public function storeCampaign(Request $request)
    {
        $request->validate([
            'campaign_name' => 'required|string|max:255',
            'device_id' => 'required',
            'template_id' => 'required',
            'phone_numbers' => 'required_without:csv_file',
        ]);

        $user = Auth::user();
        $device = DB::table('devices')
            ->where(function($query) use ($user) {
                $query->where('user_id', $user->id)
                      ->orWhere('shared_user_id', $user->id);
            })
            ->where('id', $request->device_id)
            ->first();

        if (!$device) {
            return back()->with('error', 'Device tidak ditemukan.');
        }

        $metaTemplate = DB::table('meta_templates')
            ->where('id', $request->template_id)
            ->first();

        if (!$metaTemplate) {
            return back()->with('error', 'Template tidak ditemukan.');
        }

        $contacts = [];
        if ($request->phone_numbers) {
            $numbers = explode(',', $request->phone_numbers);
            foreach ($numbers as $num) {
                $contacts[] = trim($num);
            }
        }

        if ($request->hasFile('csv_file')) {
            $file = \Rap2hpoutre\FastExcel\Facades\FastExcel::import($request->file('csv_file'));
            foreach ($file as $row) {
                $phone = null;
                $rowLower = [];
                foreach ($row as $k => $v) {
                    $rowLower[strtolower(trim($k))] = $v;
                }
                
                foreach (['phone', 'no hp', 'no_hp', 'nomor hp', 'nomor_hp', 'nomor', 'whatsapp', 'wa'] as $possibleKey) {
                    if (isset($rowLower[$possibleKey]) && !empty($rowLower[$possibleKey])) {
                        $phone = $rowLower[$possibleKey];
                        break;
                    }
                }
                
                if (!$phone) {
                    foreach ($row as $val) {
                        if (preg_match('/^[0-9\-\+\s]{9,15}$/', trim($val))) {
                            $phone = $val;
                            break;
                        }
                    }
                }
                
                if ($phone) {
                    $contacts[] = trim($phone);
                }
            }
        }

        // Handle Image if exists
        $imageUrl = null;
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('campaigns', 'public');
            $imageUrl = asset('storage/' . $path);
        }

        // Cost Calculation & Credit Check
        $localRate = $user->wa_rate_local ?? 850;
        $globalRate = $user->wa_rate_global ?? 1500;
        
        $totalCost = 0;
        foreach ($contacts as $phone) {
            if (empty($phone)) continue;
            
            $formattedPhone = \App\Helpers\MyFunction::phone_format($phone);
            $rate = str_starts_with($formattedPhone, '62') ? $localRate : $globalRate;
            $totalCost += $rate;
        }
        
        if ($user->saldo < $totalCost) {
            return back()->with('error', 'Saldo tidak cukup. Saldo Anda: Rp ' . number_format($user->saldo) . ', Dibutuhkan: Rp ' . number_format($totalCost));
        }

        // Logic to insert into zu{owner_id}_antrians
        $data = [];
        $ownerId = $device->user_id; // Use device owner's ID
        foreach ($contacts as $phone) {
            if (empty($phone)) continue;
            
            $formattedPhone = \App\Helpers\MyFunction::phone_format($phone);
            $rateUsed = str_starts_with($formattedPhone, '62') ? $localRate : $globalRate;
            
            $data[] = [
                'user_id' => $ownerId,
                'device_id' => $device->id,
                'phone' => $formattedPhone,
                'message' => $metaTemplate->name,
                'meta_template_id' => $metaTemplate->meta_template_id,
                'sending_mode' => 'cloud',
                'payload' => json_encode([
                    'template_name' => $metaTemplate->name,
                    'language' => $metaTemplate->language,
                    'image_url' => $imageUrl,
                    'components' => [
                        ['type' => 'body', 'parameters' => []]
                    ]
                ]),
                'judul' => $request->campaign_name,
                'type' => 'wa',
                'status' => 1, // Pending
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        $tableName = "zu{$ownerId}_antrians";
        if (\Illuminate\Support\Facades\Schema::hasTable($tableName)) {
            if (!empty($data)) {
                DB::table($tableName)->insert($data);
                
                // Deduct Saldo
                DB::table('users')->where('id', $user->id)->decrement('saldo', $totalCost);
                
                // Dispatch Process Job immediately
                ProsesJob::dispatch($device->id)->onQueue('que-aiwhat-' . $device->id);
            }
        }

        return redirect()->route('client.portal.dashboard')->with('success', count($data) . ' Pesan kampanye berhasil dijadwalkan dan sedang diproses. Total biaya: Rp ' . number_format($totalCost));
    }

    /**
     * Show the campaign history.
     */
    public function campaignHistory()
    {
        $user = Auth::user();
        $userId = $user->id;
        
        $myDevices = DB::table('devices')
            ->where(function($query) use ($userId) {
                $query->where('user_id', $userId)
                      ->orWhere('shared_user_id', $userId);
            })
            ->get();
        $sharedUserIds = $myDevices->pluck('shared_user_id')->filter()->unique()->toArray();
        $myDeviceIds = $myDevices->pluck('id')->toArray();
        $owners = $myDevices->pluck('user_id')->filter()->unique()->toArray();
        
        $tablesToQuery = ["zu{$userId}_antrians"];
        foreach ($owners as $ownerId) {
            $tableName = "zu{$ownerId}_antrians";
            if (!in_array($tableName, $tablesToQuery)) {
                $tablesToQuery[] = $tableName;
            }
        }
        
        $tablesToQuery = array_unique($tablesToQuery);
        
        $historyCollection = collect();

        foreach ($tablesToQuery as $table) {
            if (\Illuminate\Support\Facades\Schema::hasTable($table)) {
                $query = DB::table($table)
                    ->select(
                        'judul as campaign_name',
                        'device_id',
                        'meta_template_id',
                        DB::raw('MIN(created_at) as created_at'),
                        DB::raw('COUNT(*) as total_target'),
                        DB::raw('SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) as success_count'),
                        DB::raw('SUM(CASE WHEN status = 3 THEN 1 ELSE 0 END) as failed_count'),
                        DB::raw('SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as pending_count')
                    )
                    ->whereIn('device_id', $myDeviceIds)
                    ->groupBy('judul', 'device_id', 'meta_template_id');
                    
                $historyCollection = $historyCollection->merge($query->get());
            }
        }
        
        // Group by campaign name in case of duplicates from different tables
        $history = $historyCollection->groupBy('campaign_name')->map(function($items) {
            $item = $items->first();
            $item->total_target = $items->sum('total_target');
            $item->success_count = $items->sum('success_count');
            $item->failed_count = $items->sum('failed_count');
            $item->pending_count = $items->sum('pending_count');
            return $item;
        })->sortByDesc('created_at')->values()->map(function($item) {
            $device = DB::table('devices')->where('id', $item->device_id)->first();
            $template = DB::table('meta_templates')->where('meta_template_id', $item->meta_template_id)->first();
            
            $item->device_name = $device ? ($device->name ?: $device->label) : 'Unknown';
            $item->device_pic = $device->pic_url ?? null;
            $item->template_name = $template->name ?? 'Unknown';
            $item->formatted_date = $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d M Y, H:i') : '-';
            return $item;
        });

        return Inertia::render('Whatsapp::Client/CampaignHistory', [
            'history' => $history,
            'user' => $user,
            'stats' => ['remaining_credit' => $user->saldo ?? 0]
        ]);
    }

    /**
     * Send a test message.
     */
    public function campaignTest(Request $request)
    {
        $user = Auth::user();
        $device = DB::table('devices')->where('id', $request->device_id)->where('user_id', $user->id)->first();
        $template = DB::table('meta_templates')->where('id', $request->template_id)->first();

        if (!$device || !$template) {
            return response()->json(['success' => false, 'message' => 'Device or template not found.']);
        }

        try {
            // Prepare components for Meta API
            $components = [];
            
            // Extract components from template
            $templateComponents = is_string($template->components) ? json_decode($template->components, true) : $template->components;
            $bodyComponent = null;
            foreach ($templateComponents as $comp) {
                if ($comp['type'] === 'BODY') {
                    $bodyComponent = $comp;
                    break;
                }
            }

            // Count required parameters in body
            $requiredParamsCount = 0;
            if ($bodyComponent && isset($bodyComponent['text'])) {
                preg_match_all('/{{(\d+)}}/', $bodyComponent['text'], $matches);
                if (!empty($matches[1])) {
                    $requiredParamsCount = count(array_unique($matches[1]));
                }
            }

            // Fill parameters
            $parameters = [];
            if ($request->variables && count($request->variables) > 0) {
                // Use provided mapping if available
                foreach ($request->variables as $key => $val) {
                    $parameters[] = ['type' => 'text', 'text' => "[Test {$val}]"];
                }
            } else if ($requiredParamsCount > 0) {
                // Fill with dummy data if no mapping provided yet
                for ($i = 1; $i <= $requiredParamsCount; $i++) {
                    $parameters[] = ['type' => 'text', 'text' => "[Data Test {$i}]"];
                }
            }

            if (!empty($parameters)) {
                $components[] = [
                    'type' => 'body',
                    'parameters' => $parameters
                ];
            }

            $response = \Illuminate\Support\Facades\Http::withToken($device->meta_access_token)
                ->post("https://graph.facebook.com/v18.0/{$device->meta_phone_number_id}/messages", [
                    'messaging_product' => 'whatsapp',
                    'to' => $request->phone,
                    'type' => 'template',
                    'template' => [
                        'name' => $template->name,
                        'language' => ['code' => $template->language],
                        'components' => $components
                    ]
                ]);

            if ($response->successful()) {
                return response()->json(['success' => true]);
            }

            return response()->json(['success' => false, 'message' => 'Meta API Error: ' . $response->body()]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Sync device profile and status from Meta.
     */
    public function syncDevice(Request $request)
    {
        $user = Auth::user();
        $device = DB::table('devices')
            ->where('user_id', $user->id)
            ->where('id', $request->device_id)
            ->first();

        if (!$device || !$device->meta_access_token || !$device->meta_phone_number_id) {
            return response()->json(['error' => 'Device Meta credentials not found.'], 404);
        }

        try {
            $response = \Illuminate\Support\Facades\Http::withToken($device->meta_access_token)
                ->get("https://graph.facebook.com/v18.0/{$device->meta_phone_number_id}/whatsapp_business_profile", [
                    'fields' => 'profile_picture_url'
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $picUrl = $data['data'][0]['profile_picture_url'] ?? null;

                DB::table('devices')
                    ->where('id', $device->id)
                    ->update([
                        'pic_url' => $picUrl,
                        'status' => 'connected',
                        'updated_at' => now()
                    ]);

                return response()->json([
                    'success' => true,
                    'pic_url' => $picUrl,
                    'status' => 'connected'
                ]);
            }

            return response()->json(['error' => 'Meta API Error: ' . $response->body()], 400);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show the details of a specific campaign.
     */
    public function campaignDetail(Request $request)
    {
        $user = Auth::user();
        $userId = $user->id;
        $judul = $request->judul;
        
        $myDevices = DB::table('devices')
            ->where(function($query) use ($userId) {
                $query->where('user_id', $userId)
                      ->orWhere('shared_user_id', $userId);
            })
            ->get();
        $sharedUserIds = $myDevices->pluck('shared_user_id')->filter()->unique()->toArray();
        $myDeviceIds = $myDevices->pluck('id')->toArray();
        
        $tablesToQuery = ["zu{$userId}_antrians"];
        foreach ($sharedUserIds as $adminId) {
            $tablesToQuery[] = "zu{$adminId}_antrians";
        }
        
        $antrianTable = null;
        foreach (array_unique($tablesToQuery) as $table) {
            if (\Illuminate\Support\Facades\Schema::hasTable($table) && DB::table($table)->where('judul', $judul)->whereIn('device_id', $myDeviceIds)->exists()) {
                $antrianTable = $table;
                break;
            }
        }

        $details = [];
        $allStats = ['total' => 0, 'success' => 0, 'failed' => 0, 'pending' => 0];

        if (\Illuminate\Support\Facades\Schema::hasTable($antrianTable)) {
            $details = DB::table($antrianTable)
            ->where('judul', $judul)
            ->orderBy('id', 'desc')
            ->paginate(20)
            ->withQueryString();

            // Aggregate stats for visual report
            $allStats = DB::table($antrianTable)
                ->where('judul', $judul)
                ->select(
                    DB::raw('COUNT(*) as total'),
                    DB::raw('SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) as success'),
                    DB::raw('SUM(CASE WHEN status = 3 THEN 1 ELSE 0 END) as failed'),
                    DB::raw('SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as pending')
                )
                ->first();
        }

        return Inertia::render('Whatsapp::Client/CampaignDetail', [
            'details' => $details,
            'campaign_name' => $judul,
            'user' => $user,
            'stats' => $allStats,
            'credits' => $user->saldo ?? 0
        ]);
    }

    /**
     * Retry failed messages in a campaign.
     */
    public function retryFailed(Request $request)
    {
        $user = Auth::user();
        $userId = $user->id;
        $judul = $request->judul;
        
        $myDevices = DB::table('devices')
            ->where(function($query) use ($userId) {
                $query->where('user_id', $userId)
                      ->orWhere('shared_user_id', $userId);
            })
            ->get();
        $sharedUserIds = $myDevices->pluck('shared_user_id')->filter()->unique()->toArray();
        $myDeviceIds = $myDevices->pluck('id')->toArray();
        
        $tablesToQuery = ["zu{$userId}_antrians"];
        foreach ($sharedUserIds as $adminId) {
            $tablesToQuery[] = "zu{$adminId}_antrians";
        }
        
        $antrianTable = null;
        foreach (array_unique($tablesToQuery) as $table) {
            if (\Illuminate\Support\Facades\Schema::hasTable($table) && DB::table($table)->where('judul', $judul)->whereIn('device_id', $myDeviceIds)->exists()) {
                $antrianTable = $table;
                break;
            }
        }

        if (\Illuminate\Support\Facades\Schema::hasTable($antrianTable)) {
            $failedMessages = DB::table($antrianTable)
                ->where('judul', $judul)
                ->where('status', 3) // Failed
                ->get();

            if ($failedMessages->isEmpty()) {
                return back()->with('error', 'Tidak ada pesan gagal untuk dikirim ulang.');
            }

            foreach ($failedMessages as $msg) {
                DB::table($antrianTable)->where('id', $msg->id)->update([
                    'status' => 1, // Reset to Pending
                    'error_log' => 'Retry triggered by user',
                    'updated_at' => now()
                ]);
            }

            // Dispatch Process Job immediately if we have a device ID from the first failed message
            if (!$failedMessages->isEmpty()) {
                ProsesJob::dispatch($failedMessages[0]->device_id)->onQueue('que-aiwhat-' . $failedMessages[0]->device_id);
            }

            return back()->with('success', count($failedMessages) . ' Pesan gagal telah dimasukkan kembali ke antrian dan sedang diproses.');
        }

        return back()->with('error', 'Tabel antrian tidak ditemukan.');
    }

    /**
     * Export campaign report to CSV.
     */
    public function exportReport(Request $request)
    {
        $user = Auth::user();
        $userId = $user->id;
        $judul = $request->judul;
        
        $myDevices = DB::table('devices')
            ->where(function($query) use ($userId) {
                $query->where('user_id', $userId)
                      ->orWhere('shared_user_id', $userId);
            })
            ->get();
        $sharedUserIds = $myDevices->pluck('shared_user_id')->filter()->unique()->toArray();
        $myDeviceIds = $myDevices->pluck('id')->toArray();
        
        $tablesToQuery = ["zu{$userId}_antrians"];
        foreach ($sharedUserIds as $adminId) {
            $tablesToQuery[] = "zu{$adminId}_antrians";
        }
        
        $antrianTable = null;
        foreach (array_unique($tablesToQuery) as $table) {
            if (\Illuminate\Support\Facades\Schema::hasTable($table) && DB::table($table)->where('judul', $judul)->whereIn('device_id', $myDeviceIds)->exists()) {
                $antrianTable = $table;
                break;
            }
        }

        if (!\Illuminate\Support\Facades\Schema::hasTable($antrianTable)) {
            abort(404, 'Data tidak ditemukan');
        }

        $data = DB::table($antrianTable)->where('judul', $judul)->get();
        
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=\"report-{$judul}.csv\"",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($data) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Phone', 'Message', 'Status', 'Timestamp', 'Error Log']);

            foreach ($data as $row) {
                $status = $row->status == 2 ? 'SUCCESS' : ($row->status == 3 ? 'FAILED' : 'PENDING');
                fputcsv($file, [$row->phone, $row->message, $status, $row->created_at, $row->error_log]);
            }

            fclose($file);
        };

        if (ob_get_level() > 0) ob_end_clean();
        
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Show the dedicated portal profile.
     */
    public function profile()
    {
        $user = Auth::user();
        return Inertia::render('Whatsapp::Client/Profile', [
            'user' => $user,
            'credits' => $user->saldo ?? 0
        ]);
    }
    /**
     * Update portal profile data.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'industry' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'alamat' => 'nullable|string',
            'phone' => 'required|string|max:20',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'company_logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $updateData = [
            'name' => $request->name,
            'company_name' => $request->company_name,
            'position' => $request->position,
            'industry' => $request->industry,
            'website' => $request->website,
            'alamat' => $request->alamat,
            'phone' => $request->phone,
            'updated_at' => now(),
        ];

        // Handle Avatar Upload
        if ($request->hasFile('avatar')) {
            $avatarName = 'avatar_' . $user->id . '_' . time() . '.' . $request->avatar->extension();
            $request->avatar->move(public_path('uploads/avatars'), $avatarName);
            $updateData['avatar'] = 'uploads/avatars/' . $avatarName;
        }

        // Handle Company Logo Upload
        if ($request->hasFile('company_logo')) {
            $logoName = 'logo_' . $user->id . '_' . time() . '.' . $request->company_logo->extension();
            $request->company_logo->move(public_path('uploads/logos'), $logoName);
            $updateData['company_logo'] = 'uploads/logos/' . $logoName;
        }

        DB::table('users')->where('id', $user->id)->update($updateData);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        DB::table('users')->where('id', $user->id)->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Kata sandi berhasil diperbarui!');
    }

    /**
     * Show the OTP settings page.
     */
    public function otpSettings()
    {
        $user = Auth::user();
        $devices = DB::table('devices')
            ->where('user_id', $user->id)
            ->whereNotNull('meta_phone_number_id')
            ->get();
        $metaTemplates = DB::table('meta_templates')
            ->where('user_id', $user->id)
            ->where('category', 'AUTHENTICATION')
            ->get();

        // Fetch detailed stats
        $totalSent = DB::table('otp_logs')->where('user_id', $user->id)->count();
        $totalSuccess = DB::table('otp_logs')->where('user_id', $user->id)->where('status', 1)->count();
        $totalFailed = DB::table('otp_logs')->where('user_id', $user->id)->where('status', 2)->count();
        $successRate = $totalSent > 0 ? round(($totalSuccess / $totalSent) * 100, 1) : 100;

        // Fetch last 7 days chart data
        $chartData = [];
        $chartLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $count = DB::table('otp_logs')
                ->where('user_id', $user->id)
                ->whereDate('created_at', $date)
                ->count();
            
            $chartData[] = $count;
            $chartLabels[] = now()->subDays($i)->format('d M');
        }

        // Fetch last 10 logs
        $logs = DB::table('otp_logs')
            ->where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get();

        return Inertia::render('Whatsapp::Client/OtpSettings', [
            'user' => $user,
            'devices' => $devices,
            'metaTemplates' => $metaTemplates,
            'credits' => $user->saldo ?? 0,
            'logs' => $logs,
            'stats' => [
                'total_sent' => $totalSent,
                'total_success' => $totalSuccess,
                'total_failed' => $totalFailed,
                'success_rate' => $successRate,
                'chart_data' => $chartData,
                'chart_labels' => $chartLabels
            ]
        ]);
    }

    /**
     * Update OTP security and sender settings.
     */
    public function updateOtpSettings(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'otp_device_id' => 'nullable|exists:devices,id',
            'otp_template_id' => 'nullable|exists:meta_templates,id',
            'otp_rate_limit' => 'required|integer|min:1|max:100',
            'otp_expiry' => 'required|integer|min:1|max:60',
            'otp_length' => 'required|integer|in:4,5,6',
            'webhook_url' => 'nullable|url|max:255',
        ]);

        $templateName = null;
        if ($request->otp_template_id) {
            $templateName = DB::table('meta_templates')->where('id', $request->otp_template_id)->value('name');
        }

        DB::table('users')->where('id', $user->id)->update([
            'otp_device_id' => $request->otp_device_id,
            'otp_template_id' => $request->otp_template_id,
            'otp_template_name' => $templateName,
            'otp_rate_limit' => $request->otp_rate_limit,
            'otp_expiry' => $request->otp_expiry,
            'otp_length' => $request->otp_length,
            'webhook_url' => $request->webhook_url,
            'updated_at' => now()
        ]);

        return back()->with('success', 'Pengaturan OTP berhasil diperbarui!');
    }

    public function testSendOtp(Request $request)
    {
        $user = Auth::user();
        $request->validate(['phone' => 'required']);

        if (!$user->otp_device_id || !$user->otp_template_id) {
            return response()->json(['success' => false, 'message' => 'Lengkapi konfigurasi device & template dulu ya.'], 400);
        }

        $otpCode = rand(pow(10, $user->otp_length - 1), pow(10, $user->otp_length) - 1);
        $phone = MyFunction::phone_format($request->phone);

        // Resolve Message
        $tpl = DB::table('meta_templates')->where('id', $user->otp_template_id)->first();
        $finalMessage = "Kode TEST Anda: $otpCode";
        if ($tpl) {
            $components = json_decode($tpl->components, true);
            $body = collect($components)->firstWhere('type', 'BODY');
            if ($body) {
                $finalMessage = str_replace(['{{1}}', '*{{1}}*'], ['*' . $otpCode . '*', '*' . $otpCode . '*'], $body['text']);
            }
        }

        $antrianId = DB::table('antrians')->insertGetId([
            'user_id' => $user->id,
            'device_id' => $user->otp_device_id,
            'phone' => $phone,
            'message' => $finalMessage . "\n\n(Ini adalah pesan TEST)",
            'status' => 1,
            'sending_mode' => 'cloud',
            'template_id' => $user->otp_template_id,
            'created_at' => now(),
            'processed_at' => now(),
        ]);

        ProsesJob::dispatch($user->otp_device_id)->onQueue('whatsapp-messages');

        return response()->json(['success' => true, 'message' => 'Pesan TEST sedang meluncur ke WA Anda!']);
    }

    /**
     * Seed standard OTP templates for the user.
     */
    public function seedOtpTemplates()
    {
        $user = Auth::user();
        
        $templates = [
            [
                'name' => 'otp_standard_auth',
                'label' => 'OTP Standar',
                'text' => '*{{1}}* adalah kode verifikasi Anda.'
            ],
            [
                'name' => 'otp_login_auth',
                'label' => 'OTP Login/Masuk',
                'text' => 'Gunakan kode *{{1}}* untuk masuk ke akun Anda.'
            ],
            [
                'name' => 'otp_registration_auth',
                'label' => 'OTP Pendaftaran',
                'text' => '*{{1}}* adalah kode verifikasi pendaftaran akun baru Anda.'
            ],
            [
                'name' => 'otp_reset_password_auth',
                'label' => 'OTP Lupa Password',
                'text' => 'Kode verifikasi untuk atur ulang kata sandi Anda: *{{1}}*.'
            ],
            [
                'name' => 'otp_transaction_auth',
                'label' => 'OTP Konfirmasi Pembayaran',
                'text' => 'Gunakan *{{1}}* untuk mengonfirmasi pembayaran Anda.'
            ],
            [
                'name' => 'otp_withdrawal_auth',
                'label' => 'OTP Penarikan Dana',
                'text' => 'Kode verifikasi untuk penarikan dana Anda: *{{1}}*.'
            ],
            [
                'name' => 'otp_profile_update_auth',
                'label' => 'OTP Ubah Data Profil',
                'text' => 'Konfirmasi perubahan data profil Anda dengan kode: *{{1}}*.'
            ],
            [
                'name' => 'otp_account_deletion_auth',
                'label' => 'OTP Hapus Akun',
                'text' => 'Kode verifikasi untuk penghapusan akun: *{{1}}*. Aksi ini permanen.'
            ]
        ];

        foreach ($templates as $tpl) {
            $components = [
                ['type' => 'BODY', 'text' => $tpl['text']],
                ['type' => 'BUTTONS', 'buttons' => [['type' => 'OTP', 'otp_type' => 'COPY_CODE', 'text' => 'Salin Kode']]]
            ];

            DB::table('meta_templates')->updateOrInsert(
                ['user_id' => $user->id, 'name' => $tpl['name']],
                [
                    'category' => 'AUTHENTICATION',
                    'language' => 'id',
                    'status' => 'APPROVED',
                    'components' => json_encode($components),
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );
        }

        return back()->with('success', '8 Template OTP Resmi (Lengkap) telah ditambahkan ke daftar pilihan Anda!');
    }

    /**
     * Generate a new API Key for the user.
     */
    public function generateApiKey()
    {
        $user = Auth::user();
        $newKey = 'aw_' . \Illuminate\Support\Str::random(40);

        DB::table('users')->where('id', $user->id)->update([
            'api_key' => $newKey,
            'updated_at' => now()
        ]);

        return back()->with('success', 'API Key baru telah dibuat!');
    }

    /**
     * Display a listing of user contacts.
     */
    public function contacts(Request $request)
    {
        $userId = Auth::id();
        $user = Auth::user();

        $perPage = $request->get('per_page', 10);
        $search  = $request->get('search', '');

        $tableName = 'zu' . $userId . '_contacts';
        
        // Ensure table exists and has latest CRM columns
        \App\Models\Contact::init($tableName);

        $query = DB::table($tableName)->orderBy('id', 'desc');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->has('pipeline_status') && !empty($request->pipeline_status)) {
            $query->where('pipeline_status', $request->pipeline_status);
        }

        $contacts = $query->paginate($perPage)->withQueryString();
        $categories = DB::table($tableName)->select('category')->distinct()
            ->whereNotNull('category')
            ->orderBy('category', 'asc')
            ->get();

        $stats = [
            'total' => DB::table($tableName)->count(),
            'lead' => DB::table($tableName)->where(function($q) { $q->where('pipeline_status', 'Lead')->orWhereNull('pipeline_status'); })->count(),
            'prospect' => DB::table($tableName)->where('pipeline_status', 'Prospect')->count(),
            'customer' => DB::table($tableName)->where('pipeline_status', 'Customer')->count(),
            'churned' => DB::table($tableName)->where('pipeline_status', 'Churned')->count(),
        ];

        return Inertia::render('Whatsapp::Client/ContactList', [
            'contacts' => $contacts,
            'categories' => $categories,
            'filters' => [
                'per_page' => $perPage,
                'search'   => $search,
                'pipeline_status' => $request->pipeline_status ?? '',
            ],
            'stats' => $stats,
            'user' => $user,
        ]);
    }

    /**
     * Store a contact for the user.
     */
    public function storeContact(Request $request)
    {
        $request->validate([
            'phone' => 'required|max:20',
            'name' => 'nullable|string|max:255',
        ]);

        $userId = Auth::id();
        $formatPhone = \App\Helpers\MyFunction::phone_format($request->phone);
        
        $contact = new \App\Models\Contact();
        $contact->setTable('zu' . $userId . '_contacts');

        $data = [
            'sapaan' => $request->sapaan,
            'panggilan' => $request->panggilan,
            'name' => $request->name,
            'phone' => MyFunction::phone_format($request->phone),
            'email' => $request->email,
            'category' => $request->category ?: 'General',
            'alamat' => $request->alamat,
            'pipeline_status' => $request->pipeline_status ?: 'Lead',
            'tags' => $request->tags,
            'source' => $request->source,
            'tgl_lahir' => $request->tgl_lahir,
            'provinsi' => $request->provinsi,
            'kabupaten' => $request->kabupaten,
            'kecamatan' => $request->kecamatan,
            'updated_at' => now(),
        ];

        if ($request->id) {
            $contact->where('id', $request->id)->update($data);
        } else {
            // Check if phone already exists in this category
            $exists = $contact->where('phone', $formatPhone)->where('category', $data['category'])->exists();
            if (!$exists) {
                $contact->create($data);
            }
        }

        return back()->with('success', 'Kontak berhasil disimpan');
    }

    /**
     * Add note to a contact.
     */
    public function addContactNote(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'note' => 'required|string'
        ]);

        $userId = Auth::id();
        $tableName = 'zu' . $userId . '_contacts';

        $contact = DB::table($tableName)->where('id', $request->id)->first();
        if (!$contact) {
            return back()->with('error', 'Kontak tidak ditemukan');
        }

        $customData = json_decode($contact->custom_data, true) ?: [];
        if (!isset($customData['notes'])) {
            $customData['notes'] = [];
        }

        $customData['notes'][] = [
            'date' => now()->toDateTimeString(),
            'note' => $request->note,
            'author' => Auth::user()->name
        ];

        DB::table($tableName)->where('id', $request->id)->update([
            'custom_data' => json_encode($customData),
            'updated_at' => now()
        ]);

        return back()->with('success', 'Catatan berhasil ditambahkan');
    }

    /**
     * Delete a contact or category for the user.
     */
    public function deleteContact(Request $request)
    {
        $userId = Auth::id();
        $tableName = 'zu' . $userId . '_contacts';

        if ($request->id) {
            DB::table($tableName)->where('id', $request->id)->delete();
        } elseif ($request->category) {
            DB::table($tableName)->where('category', $request->category)->delete();
        }

        return back()->with('success', 'Kontak berhasil dihapus');
    }

    /**
     * Import contacts from Excel/CSV for the user.
     */
    public function importContacts(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
            'category' => 'nullable|string|max:50'
        ]);

        $userId = Auth::id();
        $category = $request->category ?: 'Imported';
        
        $uploadedFile = $request->file('file');
        $filename = 'uid' . $userId . '__' . uniqid() . '.' . $uploadedFile->getClientOriginalExtension();
        $filePath = 'imports/'  . $filename;

        \Illuminate\Support\Facades\Storage::disk('public')->put($filePath, file_get_contents($uploadedFile));

        \App\Jobs\TestJob::dispatch($filePath, $filename, $category)->onQueue('ooo');

        return back()->with('success', 'Proses impor dimulai di latar belakang. Mohon tunggu beberapa saat.');
    }

    /**
     * Portal Registration Methods
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('client.portal.dashboard');
        }
        return Inertia::render('Whatsapp::Client/Register');
    }

    public function submitRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required|string|max:15',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => MyFunction::phone_format($request->phone),
            'username' => explode('@', $request->email)[0] . rand(100, 999),
            'password' => Hash::make($request->password),
            'role_id' => 3, // Client/Mitra
            'produk' => 'Trial', // Default Package
            'saldo' => 0,
            'exp_date' => now()->addDays(7), // 7 Days Trial
        ]);

        // Initialize Dynamic CRM Tables for the new Client
        Contact::init($user->id);

        // Send Welcome/Trial Email (ID 3: Pendaftaran Trial Berhasil)
        try {
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\DynamicNotificationEmail(3, [
                'nama' => $user->name,
                'panggilan' => $user->panggilan ?? $user->name,
                'produk' => 'Trial (Portal)',
                'dashboard_url' => route('client.portal.dashboard'),
            ]));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Failed to send Portal Welcome email to {$user->email}: " . $e->getMessage());
        }

        // Send Welcome WhatsApp (ID 3)
        try {
            $notif = \Illuminate\Support\Facades\DB::table('notifications')->where('id', 3)->first();
            if ($notif && $user->phone) {
                $message = \App\Helpers\MyFunction::ReplaceArray([
                    'nama' => $user->name,
                    'email' => $user->email,
                    'produk' => 'Trial (Portal)',
                    'dashboard_url' => route('client.portal.dashboard'),
                ], $notif->content);

                \App\Helpers\NewWa::send([
                    'token' => 1, // System Device
                    'message' => $message,
                    'phone' => $user->phone
                ]);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Failed to send Portal Welcome WhatsApp: " . $e->getMessage());
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('client.portal.dashboard');
    }
}
