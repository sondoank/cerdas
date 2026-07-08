<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Contact;
use App\Models\Komisi;
use App\Models\User;
use App\Models\EmailTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Modules\Device\Models\Device;
use Modules\Order\Models\Order;
use Modules\Produk\Models\Produk;
use Modules\SettingAi\Models\SettingAi;
use Rap2hpoutre\FastExcel\Facades\FastExcel;
use Carbon\Carbon;
use Modules\Pakets\Models\Paket;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $currentFilter = $request->get('chart_filter', '7days');
        $user = Auth::user();
        $exp = Carbon::parse($user->exp_date)->format('d-m-Y');
        // tampilkan dd

        Antrian::where('user_id', $user->id)->first();
        Contact::where('name', 's')->first();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->role_id == 1) {

            // dd($user);
            $deviceCount = Device::count();
            $userCount = User::count();
            $settingAiCount = SettingAi::count();
            $productCount = Produk::count();

            $devices = Device::all();
            $aiSettings = SettingAi::all();

            $referrals = Order::with('package')->whereNotNull('referral')->where('referral', $user->kode_referral)->get();
            $referralCount = $referrals->count();
            $totalNominal = Komisi::where('user_id', $user->id)->sum('nominal');
            $totalKomisi = 'Rp ' . number_format($totalNominal, 0, ',', '.');
        } else {
            $deviceCount = Device::where('user_id', $user->id)->count();
            $userCount = User::where('role_id', 2)->count();
            $settingAiCount = SettingAi::where('user_id', $user->id)->count();
            $productCount = Produk::where('user_id', $user->id)->count();

            $devices = Device::where('user_id', $user->id)->get();
            $aiSettings = SettingAi::where('user_id', $user->id)->get();
            $referrals = Order::with('package')->whereNotNull('referral')->where('referral', $user->kode_referral)->get();
        }

        $referrals = Order::with('package')->whereNotNull('referral')->where('referral', $user->kode_referral)->get();
        $referralCount = $referrals->count();
        $totalNominal = Komisi::where('user_id', $user->id)->sum('nominal');
        $totalKomisi = 'Rp ' . number_format($totalNominal, 0, ',', '.');
        // $totalKomisi = 0;
        // foreach ($referrals as $referral) {
        //     $komisi = $referral->bayar * 0.1;
        //     $totalKomisi += $komisi;
        // }

        // Fetch dynamic chart and feed data
        $chartData = [];
        $activityFeeds = [];
        $pesanTerlayaniAi = 0;
        
        $tableName = "zu{$user->id}_responses";
        
        // 1. Initialize Chart Data Template
        if ($currentFilter == 'today') {
            for ($i = 0; $i <= 23; $i++) {
                $hourKey = str_pad($i, 2, '0', STR_PAD_LEFT) . ':00';
                $chartData[$i] = [
                    'date' => $hourKey,
                    'total_masuk' => 0,
                    'total_ai' => 0,
                    'total_terkirim' => 0,
                    'total_gagal' => 0
                ];
            }
        } else if ($currentFilter == 'this_month') {
            $daysInMonth = now()->daysInMonth;
            for ($i = 1; $i <= $daysInMonth; $i++) {
                $dateKey = now()->startOfMonth()->addDays($i - 1)->format('Y-m-d');
                $chartData[$dateKey] = [
                    'date' => now()->startOfMonth()->addDays($i - 1)->format('d M'),
                    'total_masuk' => 0,
                    'total_ai' => 0,
                    'total_terkirim' => 0,
                    'total_gagal' => 0
                ];
            }
        } else {
            // Default to 7days or 30days
            $days = $currentFilter == '30days' ? 29 : 6;
            for ($i = $days; $i >= 0; $i--) {
                $dateKey = now()->subDays($i)->format('Y-m-d');
                $chartData[$dateKey] = [
                    'date' => now()->subDays($i)->format('d M'),
                    'total_masuk' => 0,
                    'total_ai' => 0,
                    'total_terkirim' => 0,
                    'total_gagal' => 0
                ];
            }
        }

        // 2. Populate Chart Data and Stats if Table Exists
        if (\Illuminate\Support\Facades\Schema::hasTable($tableName)) {
            $pesanTerlayaniAi = \Illuminate\Support\Facades\DB::table($tableName)->where('ai', 1)->count();
            
            if ($currentFilter == 'today') {
                $startDate = now()->startOfDay();
                $responses = \Illuminate\Support\Facades\DB::table($tableName)
                    ->select(\Illuminate\Support\Facades\DB::raw('HOUR(created_at) as hour'), \Illuminate\Support\Facades\DB::raw('count(*) as count'), 'from_me', 'ai', 'status')
                    ->where('created_at', '>=', $startDate)
                    ->groupBy('hour', 'from_me', 'ai', 'status')
                    ->get();
                    
                foreach($responses as $res) {
                    $hourIndex = $res->hour;
                    if (isset($chartData[$hourIndex])) {
                        if ($res->from_me === 'N' || $res->from_me == 0) {
                            $chartData[$hourIndex]['total_masuk'] += $res->count;
                        }
                        if ($res->ai == 1) {
                            $chartData[$hourIndex]['total_ai'] += $res->count;
                        }
                        if (in_array($res->status, ['sent', 'delivered', 'read'])) {
                            $chartData[$hourIndex]['total_terkirim'] += $res->count;
                        }
                        if ($res->status === 'failed') {
                            $chartData[$hourIndex]['total_gagal'] += $res->count;
                        }
                    }
                }
            } else if ($currentFilter == 'this_month') {
                $startDate = now()->startOfMonth();
                $responses = \Illuminate\Support\Facades\DB::table($tableName)
                    ->select(\Illuminate\Support\Facades\DB::raw('DATE(created_at) as date'), \Illuminate\Support\Facades\DB::raw('count(*) as count'), 'from_me', 'ai', 'status')
                    ->where('created_at', '>=', $startDate)
                    ->groupBy('date', 'from_me', 'ai', 'status')
                    ->get();
                    
                foreach($responses as $res) {
                    $formattedDate = \Carbon\Carbon::parse($res->date)->format('Y-m-d');
                    if (isset($chartData[$formattedDate])) {
                        if ($res->from_me === 'N' || $res->from_me == 0) {
                            $chartData[$formattedDate]['total_masuk'] += $res->count;
                        }
                        if ($res->ai == 1) {
                            $chartData[$formattedDate]['total_ai'] += $res->count;
                        }
                        if (in_array($res->status, ['sent', 'delivered', 'read'])) {
                            $chartData[$formattedDate]['total_terkirim'] += $res->count;
                        }
                        if ($res->status === 'failed') {
                            $chartData[$formattedDate]['total_gagal'] += $res->count;
                        }
                    }
                }
            } else {
                $days = $currentFilter == '30days' ? 29 : 6;
                $startDate = now()->subDays($days)->startOfDay();
                $responses = \Illuminate\Support\Facades\DB::table($tableName)
                    ->select(\Illuminate\Support\Facades\DB::raw('DATE(created_at) as date'), \Illuminate\Support\Facades\DB::raw('count(*) as count'), 'from_me', 'ai', 'status')
                    ->where('created_at', '>=', $startDate)
                    ->groupBy('date', 'from_me', 'ai', 'status')
                    ->get();
                    
                foreach($responses as $res) {
                    $formattedDate = \Carbon\Carbon::parse($res->date)->format('Y-m-d');
                    if (isset($chartData[$formattedDate])) {
                        if ($res->from_me === 'N' || $res->from_me == 0) {
                            $chartData[$formattedDate]['total_masuk'] += $res->count;
                        }
                        if ($res->ai == 1) {
                            $chartData[$formattedDate]['total_ai'] += $res->count;
                        }
                        if (in_array($res->status, ['sent', 'delivered', 'read'])) {
                            $chartData[$formattedDate]['total_terkirim'] += $res->count;
                        }
                        if ($res->status === 'failed') {
                            $chartData[$formattedDate]['total_gagal'] += $res->count;
                        }
                    }
                }
            }
                
                // Feed data: get latest 5 from responses
                $recentResponses = \Illuminate\Support\Facades\DB::table($tableName)
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get();
                    
                foreach($recentResponses as $resp) {
                    $type = 'incoming';
                    $icon = 'fas fa-envelope';
                    $color = 'primary';
                    $text = 'Pesan masuk dari ' . ($resp->name ?: $resp->phone);
                    
                    if ($resp->ai == 1) {
                        $type = 'ai';
                        $icon = 'fas fa-robot';
                        $color = 'emerald';
                        $text = 'AI membalas pesan ' . ($resp->name ?: $resp->phone);
                    } elseif ($resp->from_me == 1) {
                        $type = 'outgoing';
                        $icon = 'fas fa-paper-plane';
                        $color = 'blue';
                        $text = 'Pesan keluar ke ' . ($resp->name ?: $resp->phone);
                    }
                    
                    $activityFeeds[] = [
                        'id' => 'res_'.$resp->id,
                        'type' => $type,
                        'text' => $text,
                        'time' => \Carbon\Carbon::parse($resp->created_at)->diffForHumans(),
                        'icon' => $icon,
                        'color' => $color,
                        'created_at' => $resp->created_at
                    ];
                }
            }
            
            $antriansTable = "zu{$user->id}_antrians";
            if (\Illuminate\Support\Facades\Schema::hasTable($antriansTable)) {
                $recentAntrians = \Illuminate\Support\Facades\DB::table($antriansTable)
                    ->where('status', 'Success')
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get();
                    
                foreach($recentAntrians as $ant) {
                    $activityFeeds[] = [
                        'id' => 'ant_'.$ant->id,
                        'type' => 'blast',
                        'text' => 'Pesan terkirim ke ' . $ant->phone,
                        'time' => \Carbon\Carbon::parse($ant->created_at)->diffForHumans(),
                        'icon' => 'fas fa-check-double',
                        'color' => 'orange',
                        'created_at' => $ant->created_at
                    ];
                }
            }
            
            // Sort activity feeds by created_at desc
            usort($activityFeeds, function($a, $b) {
                return strtotime($b['created_at']) - strtotime($a['created_at']);
            });
            
            $activityFeeds = array_slice($activityFeeds, 0, 5); // Keep top 5
            $chartData = array_values($chartData);

        return Inertia::render('Welcome', [
            'deviceCount' => $deviceCount,
            'userCount' => $userCount,
            'settingAiCount' => $settingAiCount,
            'productCount' => $productCount,
            'pesanTerlayaniAi' => $pesanTerlayaniAi,
            'chartData' => $chartData,
            'currentFilter' => $currentFilter,
            'activityFeeds' => $activityFeeds,
            'devices' => $devices,
            'aiSettings' => $aiSettings,
            'referralCount' => $referralCount,
            'totalKomisi' => $totalKomisi,
            'exp' => $exp,
            'pakets' => Paket::all(),
        ]);
    }

    public function reg($kode)
    {
        $kode;
        $pakets = Paket::get();
        $nomor_ref = User::where('kode_referral', $kode)->first()->phone;
        // dd($nomor_ref);
        // dd($user);
        return view('lp-cgpt-ku', compact('kode', 'pakets', 'nomor_ref'));
    }

    public function admin_trial()
    {
        $url = 'https://wa.me/628112663637?text=Hallo%20Admin,%20Tolong%20aktifkan%20Trial%20System%20*AiWhat*%20saya';

        return redirect($url);
    }

    public function test(Request $request)
    {

        $file = FastExcel::import($request->file('file'));

        $iteration = 1;
        foreach ($file as $row) {

            $data = [
                'email' => $row['email'],
                'phone' => $row['phone'],
                'name' => 'trial' . $iteration,
                'status' => 0,
                'paket' => 'Trial',
                'bayar' => 0,
                'status_bayar' => 0,
            ];
            $iteration++;

            Order::create($data);
        }
    }

    public function biaya(Request $request)
    {
        if ($request->user()->role_id !== 1) {
            abort(403, 'Unauthorized action.');
        }

        return Inertia::render('Admin/Biaya');
    }

    public function emailBroadcast(Request $request)
    {
        if ($request->user()->role_id !== 1) {
            abort(403, 'Unauthorized action.');
        }

        $stats = [
            'all' => User::whereNotNull('email')->where('email', '!=', '')->count(),
            'active' => User::whereNotNull('email')->where('email', '!=', '')->whereDate('exp_date', '>=', now())->count(),
            'expired' => User::whereNotNull('email')->where('email', '!=', '')->whereDate('exp_date', '<', now())->count(),
        ];
        
        $packages = User::select('produk')->whereNotNull('produk')->where('produk', '!=', '')->distinct()->pluck('produk');
        $templates = EmailTemplate::orderBy('created_at', 'desc')->get();

        return Inertia::render('Admin/EmailBroadcast', [
            'stats' => $stats,
            'packages' => $packages,
            'templates' => $templates
        ]);
    }

    public function sendEmailBroadcast(Request $request)
    {
        if ($request->user()->role_id !== 1) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'method' => 'required|string|in:manual,excel,kontak',
            'subject' => 'required|string|max:255',
            'body_html' => 'required|string',
        ]);

        $usersToProcess = [];

        if ($request->method === 'manual') {
            $request->validate(['emails_manual' => 'required|string']);
            
            // pisahkan koma atau baris baru
            $rawEmails = preg_split('/[\s,]+/', $request->emails_manual);
            foreach ($rawEmails as $email) {
                $email = trim($email);
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $usersToProcess[] = (object) ['email' => $email, 'name' => ''];
                }
            }
        } elseif ($request->method === 'excel') {
            $request->validate(['file_excel' => 'required|file|mimes:xlsx,csv,xls']);
            
            $collection = \Rap2hpoutre\FastExcel\Facades\FastExcel::import($request->file('file_excel'));
            foreach ($collection as $row) {
                // cari variasi nama kolom (Email, email, EMAIL) untuk validasi saja
                $email = $row['email'] ?? $row['Email'] ?? $row['EMAIL'] ?? null;
                if ($email && filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
                    // Masukkan seluruh row agar header kustom (seperti harga, jatuh_tempo) bisa dipakai
                    $userToProcess = (object) $row;
                    $userToProcess->email = trim($email); // pastikan kunci email konsisten huruf kecil
                    $usersToProcess[] = $userToProcess;
                }
            }
        } elseif ($request->method === 'kontak') {
            $request->validate(['target' => 'required|string']);
            
            if ($request->target === 'data_kontak') {
                $contacts = \App\Models\Contact::whereNotNull('email')->where('email', '!=', '')->get();
                foreach ($contacts as $contact) {
                    $usersToProcess[] = (object) [
                        'email' => $contact->email,
                        'name' => $contact->name,
                        'sapaan' => $contact->sapaan ?? '',
                        'panggilan' => $contact->panggilan ?? '',
                        'phone' => $contact->phone ?? '',
                    ];
                }
            } else {
                $query = User::whereNotNull('email')->where('email', '!=', '');
                if ($request->target === 'active') {
                    $query->whereDate('exp_date', '>=', now());
                } elseif ($request->target === 'expired') {
                    $query->whereDate('exp_date', '<', now());
                } elseif ($request->target !== 'all') {
                    $query->where('produk', $request->target);
                }
                
                $users = $query->get();
                foreach ($users as $user) {
                    $usersToProcess[] = (object) [
                        'email' => $user->email,
                        'name' => $user->name,
                        'phone' => $user->phone ?? '',
                    ];
                }
            }
        }

        if (empty($usersToProcess)) {
            return back()->with('error', 'Tidak ada data email target yang valid ditemukan!');
        }

        $dispatchedCount = 0;
        foreach ($usersToProcess as $user) {
            dispatch(new \App\Jobs\SendBroadcastEmailJob($user, $request->subject, $request->body_html))
                ->onQueue('email-broadcast');
            $dispatchedCount++;
        }

        return back()->with('success', "Proses pengiriman dimulai! Berhasil memasukkan $dispatchedCount tugas pengiriman email ke daftar antrean background.");
    }

    public function saveEmailTemplate(Request $request)
    {
        if ($request->user()->role_id !== 1) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'body_html' => 'required|string',
        ]);

        EmailTemplate::updateOrCreate(
            ['name' => $request->name],
            [
                'subject' => $request->subject,
                'body_html' => $request->body_html
            ]
        );

        return back()->with('success', 'Template berhasil disimpan!');
    }

    public function deleteEmailTemplate(Request $request, $id)
    {
        if ($request->user()->role_id !== 1) {
            abort(403, 'Unauthorized action.');
        }

        EmailTemplate::findOrFail($id)->delete();

        return back()->with('success', 'Template berhasil dihapus!');
    }
}
