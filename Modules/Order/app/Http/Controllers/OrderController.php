<?php

namespace Modules\Order\Http\Controllers;

use App\Helpers\MyFunction;
use App\Helpers\NewWa;
use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\Diskon;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Modules\Device\Models\Device;
use Modules\Order\Models\Order;
use Modules\Pakets\Models\Paket;
use Modules\Produk\Models\Produk;
use Modules\SettingAi\Models\SettingAi;
use App\Helpers\MidtransHelper;
use Illuminate\Support\Facades\Mail;
use App\Mail\Invoices;
use App\Mail\DynamicNotificationEmail;
use App\Mail\WelcomeUser;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $settings = Order::where('created_at', '>=', Carbon::now()->subDays(30))->orderBy('updated_at', 'desc')->get();
        return Inertia::render('Order::Index', [
            'settings' => $settings,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $produks = Paket::select('id', 'name')->get();
        return Inertia::render('Order::Create', [
            'produks' => $produks,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());

        $request->validate([
            'phone' => 'unique:orders|unique:users',
            'email' => 'unique:orders|unique:users',
        ], [
            'phone.unique' => 'Nomor telepon sudah terdaftar',
            'email.unique' => 'Email sudah terdaftar',
        ]);

        $produk = Paket::where('id', $request->produk)->first();

        if ($request->sewa == '1') {
            $bayar = $produk->perbulan;
        } else if ($request->sewa == '6') {
            $bayar = $produk->persemester;
        } else if ($request->sewa == '12') {
            $bayar = $produk->pertahun;
        }

        $phone = MyFunction::phone_format($request->phone);
        try {

            // Menyimpan data ke tabel order dan mendapatkan ID yang baru saja dimasukkan
            $orderId = Order::insertGetId([
                'sapaan'        => $request->sapaan,
                'panggilan'     => $request->panggilan,
                'name'          => $request->name,
                'email'         => $request->email,
                'phone'         => $phone ?? $request->phone,
                'jenis_kelamin' => $request->jenis_kelamin,
                'alamat'        => $request->alamat,
                'status'        => '0',
                'approve'       => null,
                'created_at'    => now(),
                'sewa'          => $request->sewa,
                'paket'         => $request->paket,
                'produk'        => $produk->name ?? null,
                'bayar'         => $bayar ?? 0,
            ]);

            // Tambahkan ID order ke nominal bayar
            $totalBayar = $bayar + $orderId;  // Menambahkan ID ke nominal bayar

            Order::where('id', $orderId)->update(['bayar' => $totalBayar]);

            return redirect()->route('order.index')->with('success', 'Order berhasil disimpan');
        } catch (\Exception $e) {
            Log::info(['error order' => $e]);
            return redirect()->route('order.index')->with('error', 'Order gagal disimpan. ' . $e->getMessage());
        }
    }

    public function upgradePage()
    {
        $user = Auth::user();
        if (!$user) return redirect()->route('login');

        $currentPaket = Paket::where('name', $user->produk)->first();
        $pakets = Paket::all();

        // 1. Hitung Sisa Hari & Nilai
        $currentExp = Carbon::parse($user->exp_date);
        $remainingDays = 0;
        $remainingValue = 0;

        if ($currentExp->isFuture()) {
            $remainingDays = Carbon::now()->diffInDays($currentExp);
             // Hitung nilai sisa jika paket ditemukan
            if ($currentPaket) {
                 $dailyRate = $currentPaket->perbulan / 30; // Asumsi 30 hari
                 $remainingValue = round($remainingDays * $dailyRate);
            }
        }

        // 2. Filter Paket Upgrade (Hanya tampilkan level di atas user sekarang)
        // Level mapping manual (harus konsisten dengan frontend)
        $levels = ['Personal' => 1, 'Office' => 2, 'Corporate' => 3];
        $userLevel = $levels[$user->produk] ?? 0;

        $availableUpgrades = $pakets->filter(function ($paket) use ($levels, $userLevel) {
            $paketLevel = $levels[$paket->name] ?? 0;
            return $paketLevel > $userLevel;
        })->values();

        return Inertia::render('Order::Upgrade', [ // Pastikan namespace Order::Upgrade sesuai
            'pakets' => $availableUpgrades,
            'currentInfo' => [
                'packageName' => $user->produk,
                'expDateFormatted' => $currentExp->format('d F Y'),
                'remainingDays' => $remainingDays,
                'remainingValue' => $remainingValue
            ]
        ]);
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('order::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $setting = Order::findOrFail($id);
        $produks = Paket::select('id', 'name')->get();
        return Inertia::render('Order::Edit', [
            'setting' => $setting,
            'produks' => $produks,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // dd($request->all());    

        $produk = Paket::where('id', $request->produk)->first();

        if ($request->sewa == '1') {
            $bayar = $produk->perbulan;
        } else if ($request->sewa == '6') {
            $bayar = $produk->persemester;
        } else if ($request->sewa == '12') {
            $bayar = $produk->pertahun;
        }

        try {
            Order::where('id', $id)->update([
                'sapaan'        => $request->sapaan,
                'panggilan'     => $request->panggilan,
                'name'          => $request->name,
                'email'         => $request->email,
                'phone'         => $request->phone,
                'jenis_kelamin' => $request->jenis_kelamin,
                'alamat'        => $request->alamat,
                'approve'       => $request->approve,
                'updated_at'    => now(),
                'sewa'          => $request->sewa,
                'paket'         => $request->paket,
                'produk'        => $produk->name ?? null,
                'bayar'         => $bayar + $id ?? 0,
            ]);

            return redirect()->route('order.index')->with('success', 'Order berhasil diupdate');
        } catch (\Exception $e) {
            return redirect()->route('order.index')->with('error', 'Order gagal diupdate. ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $settingAi = Order::findOrFail($id);

        try {
            $settingAi->delete();
            return redirect()->route('order.index')->with('success', 'Order berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('order.index')->with('error', 'Order gagal dihapus. ' . $e->getMessage());
        }
    }

    public function approve(Request $request)
    {
        try {
            $this->executeApproval($request->id);
            return redirect()->route('order.index')->with('success', 'Order berhasil diapprove');
        } catch (\Exception $e) {
            return redirect()->route('order.index')->with('error', 'Order gagal diapprove. ' . $e->getMessage());
        }
    }

    private function executeApproval($orderId)
    {
        $user = Order::where('id', $orderId)->first();
        if (!$user) return;

        $notif = DB::table('notifications')->where('id', 2)->first();
        $officialDeviceId = env('OFFICIAL_NOTIF_DEVICE_ID');
        $setting = $officialDeviceId ? Device::find($officialDeviceId) : Device::where('id', 1)->first();
        if (!$setting) $setting = Device::where('id', 1)->first();

        $dbUser = User::where('email', $user->email)->first();
        $userPassword = ($dbUser && $dbUser->pass) ? $dbUser->pass : '123456789';

        $message = MyFunction::ReplaceArray([
            'sapaan' => $user->sapaan,
            'panggilan' => $user->panggilan,
            'email' => $user->email,
            'pass' => $userPassword,
        ], $notif->content);

        $this->sendWaNotification($setting, $user->phone, $message, [
            'sapaan' => $user->sapaan,
            'panggilan' => $user->panggilan,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'alamat' => $user->alamat ?? '-',
        ]);

        $avalaible = User::where('email', $user->email)->first();

        if ($user->sewa == '12') {
            $nameParts = explode(' ', $user->name);
            $firstName = strtolower(str_replace(' ', '', $nameParts[0]));
            $ref = $firstName . substr($user->phone, -4);
        } else {
            $ref = null;
        }

        if (!$avalaible) {
            if ($user->paket == 'Trial') {
                $exp = now()->addDays(7);
            } else {
                $exp = now()->addMonth(intval($user->sewa));
            }

            $inviter = null;
            if ($user->referral != null) {
                $inviter = User::where('kode_referral', $user->referral)->first();
            }

            $upus = User::create([
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'username' => strtolower(str_replace(' ', '', $user->name)),
                'password' => bcrypt('123456789'),
                'pass' => '123456789',
                'role_id' => 2,
                'created_at' => now(),
                'exp_date' => $exp,
                'kode_referral' => $ref ?? null,
                'langganan' => $user->sewa,
                'produk' => $user->produk,
                'pengundang' => $inviter->name ?? null,
            ]);

            try {
                Mail::to($upus->email)->send(new WelcomeUser($upus, '123456789'));
            } catch (\Exception $e) {
                Log::error("Failed to send Welcome email to {$upus->email}: " . $e->getMessage());
            }

            $device = Device::where('user_id', $upus->id)->first();

            if ($device == null) {
                $set_default = SettingAi::where('id', 1)->first();
                $set_ai = SettingAi::create([
                    'title' => 'Set AI ' . $user->name,
                    'user_id' => $upus->id,
                    'prompt_ai' => $set_default->prompt_ai,
                    'created_at' => now(),
                ]);

                $dev_new = Device::create([
                    'label' => $user->name,
                    'user_id' => $upus->id,
                    'server_id' => '1',
                    'setting_ai_id' => $set_ai->id,
                    'status' => 'OFFLINE',
                    'exp_date' => $exp,
                    'exp_status' => '1',
                    'ai' => 0,
                    'created_at' => now(),
                ]);

                if ($user->produk == 'Corporate' || $user->produk == 'Office') {
                    $dev_new = Device::create([
                        'label' => 'AI ' . $user->name,
                        'user_id' => $upus->id,
                        'server_id' => '1',
                        'setting_ai_id' => $set_ai->id,
                        'status' => 'OFFLINE',
                        'exp_date' => $exp,
                        'exp_status' => '1',
                        'ai' => 1,
                        'created_at' => now(),
                    ]);
                    User::where('id', $upus->id)->update(['lp' => 1]);
                }
            } else {
                $dev_new = $device;
            }

            if ($user->produk == 'Personal') {
                $data = 3000;
            } else if ($user->produk == 'Office') {
                $data = 5000;
            } else if ($user->produk == 'Corporate') {
                $data = 10000;
            } else if ($user->paket == 'Trial') {
                $data = 1000;
            } else {
                $data = 500;
            }

            Produk::create([
                'user_id' => $upus->id,
                'device_id' => $dev_new->id,
                'limitation' => $data,
                'wa_type' => 'unofficial',
                'created_at' => now(),
            ]);
        } else {
            if ($user->sewa == '12') {
                if ($avalaible->kode_referral != null) {
                    $ref = $avalaible->kode_referral;
                } else {
                    $nameParts = explode(' ', $avalaible->name);
                    $firstName = strtolower(str_replace(' ', '', $nameParts[0]));
                    $ref = $firstName . substr($avalaible->phone, -4);
                }
            } else {
                $ref = null;
            }

            $device = Device::where('user_id', $avalaible->id)->first();
            if ($user->new == 1) {
                $exp = Carbon::now()->addMonths(intval($user->sewa));
            } elseif ($avalaible->exp_date < now()) {
                $exp = Carbon::now()->addMonths(intval($user->sewa));
            } else {
                $exp = Carbon::parse($avalaible->exp_date)->addMonths(intval($user->sewa));
            }

            $avalaible->update([
                'exp_date' => $exp,
                'kode_referral' => $ref ?? null,
                'produk' => $user->produk,
                'lp' => ($user->produk == 'Corporate' || $user->produk == 'Office') ? 1 : $avalaible->lp,
            ]);

            if ($device == null) {
                $set_default = SettingAi::where('id', 1)->first();
                $set_ai = SettingAi::create([
                    'title' => 'Set AI ' . $user->name,
                    'user_id' => $avalaible->id,
                    'prompt_ai' => $set_default ? $set_default->prompt_ai : '',
                    'created_at' => now(),
                ]);

                $dev_new = Device::create([
                    'label' => $user->name,
                    'user_id' => $avalaible->id,
                    'server_id' => '1',
                    'setting_ai_id' => $set_ai->id,
                    'status' => 'OFFLINE',
                    'exp_date' => $exp,
                    'exp_status' => '1',
                    'ai' => 0,
                    'created_at' => now(),
                ]);

                if ($user->produk == 'Corporate' || $user->produk == 'Office') {
                    $dev_new = Device::create([
                        'label' => 'AI ' . $user->name,
                        'user_id' => $avalaible->id,
                        'server_id' => '1',
                        'setting_ai_id' => $set_ai->id,
                        'status' => 'OFFLINE',
                        'exp_date' => $exp,
                        'exp_status' => '1',
                        'ai' => 1,
                        'created_at' => now(),
                    ]);
                    $avalaible->update(['lp' => 1]);
                }

                if ($user->produk == 'Personal') {
                    $data = 3000;
                } else if ($user->produk == 'Office') {
                    $data = 5000;
                } else if ($user->produk == 'Corporate') {
                    $data = 10000;
                } else if ($user->paket == 'Trial') {
                    $data = 1000;
                } else {
                    $data = 500;
                }

                Produk::create([
                    'user_id' => $avalaible->id,
                    'device_id' => $dev_new->id,
                    'limitation' => $data,
                    'wa_type' => 'unofficial',
                    'created_at' => now(),
                ]);
            } else {
                Device::where('user_id', $avalaible->id)->update([
                    'exp_date' => $exp,
                    'exp_status' => 1,
                ]);
            }
            $upus = $avalaible;
        }

        Order::where('id', $orderId)->update([
            'status'        => '1',
            'approve'       => now(),
            'status_bayar'  => '1',
            'updated_at'    => now(),
        ]);

        try {
            Mail::to($upus->email)->send(new DynamicNotificationEmail(2, [
                'nama' => $upus->name,
                'panggilan' => $upus->panggilan ?? $upus->name,
                'paket' => $user->produk,
                'sewa' => $user->sewa,
                'dashboard_url' => url('/dashboard'),
            ]));
        } catch (\Exception $e) {
            Log::error("Failed to send Approval Success email: " . $e->getMessage());
        }
    }

    public function formstore(Request $request)
    {
        // dd($request->all());
        // dd($request->all(), $request->paket);
        $request->validate(
            [
                'phone' => 'unique:orders|unique:users',
                'email' => 'unique:orders|unique:users',
            ],
            [
                'phone.unique' => 'Nomor telepon sudah terdaftar',
                'email.unique' => 'Email sudah terdaftar',
            ]
        );

        $phone = MyFunction::phone_format($request->phone);
        $phoneOrder = Order::where('phone', $phone)->first();
        $phoneUser = User::where('phone', $phone)->first();

        if ($phoneOrder || $phoneUser) {
            return redirect()->back()->with('error', 'Nomor Telepon sudah di daftarkan');
        }


        try {
            if ($request->paket == 'Trial') {
                $notif = DB::table('notifications')->where('id', 3)->first();
            } else {
                $notif = DB::table('notifications')->where('id', 1)->first();
            }

            $officialDeviceId = env('OFFICIAL_NOTIF_DEVICE_ID');
            $setting = $officialDeviceId ? Device::find($officialDeviceId) : Device::where('id', 1)->first();
            if (!$setting) $setting = Device::where('id', 1)->first();
            // $server = $setting->server;
            // $host = $server->host;

            //     // dd($notif, $setting, $server, $host);

            $paket = Paket::where('id', $request->paket_id)->first();
            //     // dd($paket);
            $bayare = 0;
            if ($request->langganan == '1') {
                $bayare = $paket->perbulan;
            } else if ($request->langganan == '6') {
                $bayare = $paket->persemester;
            } else if ($request->langganan == '12') {
                $bayare = $paket->pertahun;
            }
            // dd($bayare);
            // dd($notif);
            // dd($bayare, number_format($bayare, 0, ',', '.'), $bayar);

            $phone = MyFunction::phone_format($request->phone);
            // dd($request->all());
            if ($request->kode_diskon) {
                $diskon = Diskon::where('kode_diskon', $request->kode_diskon)->first();
                if ($diskon) {
                    $bayare = $bayare - $diskon->total_diskon;
                }
            }
            // dd($bayare);
            $order = Order::create([
                'sapaan'        => $request->sapaan,
                'panggilan'     => $request->panggilan,
                'name'          => $request->name,
                'email'         => $request->email,
                'phone'         => $phone ?? $request->phone,
                'jenis_kelamin' => $request->jenis_kelamin,
                'alamat'        => $request->alamat,
                'status'        => '0',
                'approve'       => null,
                'sewa'          => $request->langganan,
                'paket'         => $request->paket,
                'produk'        => $request->produk,
                'referral'      => $request->referral ?? null,
                'bayar'         => $bayare,
                'status_bayar'  => '0',
                'created_at'    => now(),
            ]);

            $order_id = $order->id;

            // update nominal bayar
            $totalBayar = $bayare + $order_id;
            Order::where('id', $order_id)->update(['bayar' => $totalBayar]);

            // Send Invoice Email
            try {
                Mail::to($order->email)->send(new Invoices($order));
            } catch (\Exception $e) {
                Log::error("Failed to send Invoice email to {$order->email}: " . $e->getMessage());
            }

            // Send Welcome/Trial Email (ID 1 or 3)
            try {
                $notifId = ($request->paket == 'Trial') ? 3 : 1;
                Mail::to($order->email)->send(new DynamicNotificationEmail($notifId, [
                    'nama' => $order->name,
                    'panggilan' => $order->panggilan ?? $order->name,
                    'produk' => $order->produk,
                    'dashboard_url' => url('/dashboard'),
                ]));
            } catch (\Exception $e) {
                Log::error("Failed to send Welcome/Trial email to {$order->email}: " . $e->getMessage());
            }

            // Auto-Approve Trial
            if ($request->paket == 'Trial') {
                try {
                    $this->executeApproval($order->id);
                } catch (\Exception $e) {
                    Log::error("Failed to auto-approve Trial order {$order->id}: " . $e->getMessage());
                }
            }

            try {
                $message = MyFunction::ReplaceArray([
                    'sapaan' => $request->sapaan,
                    'panggilan' => $request->panggilan,
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'alamat' => $request->alamat,
                    'sewa' => $request->langganan . ' Bulan',
                    'paket' => $request->produk,
                    'bayar' => number_format($totalBayar, 0, ',', '.'),
                    'referral' => $request->referral,
                ], $notif->content);

                $this->sendWaNotification($setting, $request->phone, $message, [
                    'sapaan' => $request->sapaan,
                    'panggilan' => $request->panggilan,
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'alamat' => $request->alamat ?? '-',
                    'sewa' => $request->langganan . ' Bulan',
                    'paket' => $request->produk,
                    'bayar' => number_format($totalBayar, 0, ',', '.'),
                    'referral' => $request->referral ?? 'admin',
                ]);
            } catch (\Throwable $th) {
                Log::error('WA Notification failed: ' . $th->getMessage());
            }

            if ($request->referral) {
                $pengundang = User::where('kode_referral', $request->referral)->first();
                $produk = Paket::where('name', $request->produk)->first();
                if ($request->langganan == 1) {
                    $nominal = $produk->perbulan * $produk->komisi / 100;
                } elseif ($request->langganan == 6) {
                    $nominal = $produk->persemester * $produk->komisi_6 / 100;
                } elseif ($request->langganan == 12) {
                    $nominal = $produk->pertahun * $produk->komisi_12 / 100;
                    if ($request->kode_diskon) {
                        $diskon = Diskon::where('kode_diskon', $request->kode_diskon)->first();
                        if ($diskon) {
                            $nominal = $nominal -  $diskon->total_diskon;
                        }
                    }
                } else {
                    $nominal = 0;
                }
                // Log::info(['nominal', $nominal]);
                $notif_ref =  DB::table('notifications')->where('id', 7)->first();
                $message_notif = MyFunction::ReplaceArray($pengundang, $notif_ref->content);
                $message_notif = str_replace('[nama_undangan]', $request->name, $message_notif);

                DB::table('zu1_antrians')->insert([
                    'user_id' => 1,
                    'message' => $message_notif,
                    'device_id' => 1,
                    'phone' => $pengundang->phone,
                    'status' => 1,
                ]);

                // Send Referral Email (ID 7: Pemberitahuan Referral)
                try {
                    Mail::to($pengundang->email)->send(new DynamicNotificationEmail(7, [
                        'nama' => $pengundang->name,
                        'panggilan' => $pengundang->panggilan ?? $pengundang->name,
                        'invited_name' => $request->name,
                        'dashboard_url' => url('/dashboard'),
                    ]));
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error("Failed to send Referral email to {$pengundang->email}: " . $e->getMessage());
                }

                DB::table('komisis')->insert([
                    'order_id' => $order_id,
                    'user_id' => $pengundang->id,
                    'nama_undangan' => $request->name,
                    'email_undangan' => $request->email,
                    'no_undangan' => $phone,
                    'kode_referral' => $request->referral,
                    'nominal' => $nominal,
                    'status' => 0,
                    'produk_id' => $produk->id,
                    'created_at' => now(),
                ]);
            }

            // $responseData = $response->json();

            // dd($responseData);

            if ($request->paket == 'Trial') {
                return redirect()->back()->with(
                    'success',
                    'Pendaftaran Berhasil'
                );
            }

            $batas = Carbon::now()->addDay()->format('d-m-Y');

            return redirect()->back()->with([
                'success' => 'Pendaftaran Berhasil',
                'data' => [
                    'sapaan' => $request->sapaan,
                    'panggilan' => $request->panggilan,
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'produk' => $request->produk,
                    'harga' => $totalBayar,
                    'batas' => $batas,
                    'langganan' => $request->langganan,
                    'snap_token' => MidtransHelper::getSnapToken('REG-' . $order_id, $totalBayar, [
                        'name' => $request->name,
                        'email' => $request->email,
                    ]),
                ]
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Order gagal disimpan. ' . $e->getMessage());
        }
    }

    public function checkDiskon(Request $request)
    {
        $request->validate([
            'kode' => 'required|string',
            'package' => 'nullable|string',
        ]);

        if ($request->package && $request->package !== 'yearly') {
            return response()->json([
                'success' => false,
                'message' => 'Voucher hanya berlaku untuk Paket Pro (Tahunan).'
            ], 400);
        }

        $diskon = Diskon::where('kode_diskon', $request->kode)->first();

        if (!$diskon) {
            return response()->json([
                'success' => false,
                'message' => 'Kode voucher tidak valid.'
            ], 404);
        }

        if ($diskon->status != 1) {
            return response()->json([
                'success' => false,
                'message' => 'Voucher sudah tidak aktif.'
            ], 400);
        }

        // Per-User Check: Cek apakah user sudah pernah pakai kode ini di order yang sukses
        $email = $request->email ?? (Auth::check() ? Auth::user()->email : null);
        $alreadyUsed = false;
        if ($email) {
            $alreadyUsed = Order::where('email', $email)
                ->where('kode_diskon', $request->kode)
                ->where('status_bayar', 1)
                ->exists();
        }

        if ($alreadyUsed) {
            return response()->json([
                'success' => false,
                'message' => 'Sobat sudah pernah menggunakan voucher ini.'
            ], 400);
        }

        return response()->json([
            'success' => true,
            'total_diskon' => $diskon->total_diskon,
            'message' => 'Voucher berhasil terpasang!'
        ]);
    }

    public function langganan(Request $request)
    {
        // dd($request->all());
        $user = Auth::user();
        $email = $user->email;
        $paket = Paket::where('id', $request->id)->first();
        
        if (!$paket) {
            return redirect()->back()->with('error', 'Paket tidak ditemukan.');
        }
        
        // dd($email, $paket);
        $order = Order::where('email', $email)->first();

        if (!$order || $order->produk === null || $paket->name != $order->produk) {
            $n = 1;
        } else {
            $n = 0;
        }

        $hargaFinal = $request->total_bayar ?? $request->harga;
        $kodeDiskon = $request->kode_diskon ?? null;

        // Re-verify diskon if provided
        if ($kodeDiskon) {
            $diskon = Diskon::where('kode_diskon', $kodeDiskon)->where('status', 1)->first();
            if ($diskon) {
                $alreadyUsed = Order::where('email', $email)
                    ->where('kode_diskon', $kodeDiskon)
                    ->where('status_bayar', 1)
                    ->exists();
                
                if ($alreadyUsed) {
                    return redirect()->back()->with('error', 'Sobat sudah pernah menggunakan voucher ini.');
                }
            } else {
                return redirect()->back()->with('error', 'Kode voucher tidak valid.');
            }
        }
        
        // Jika order belum ada, buat order baru
        if (!$order) {
            $order = Order::create([
                'sapaan'        => $user->sapaan ?? 'Bapak/Ibu',
                'panggilan'     => $user->panggilan ?? $user->name,
                'name'          => $user->name,
                'email'         => $user->email,
                'phone'         => $user->phone,
                'jenis_kelamin' => $user->jenis_kelamin ?? 'L',
                'alamat'        => $user->alamat ?? '',
                'status'        => 0,
                'approve'       => null,
                'sewa'          => $request->metode,
                'paket'         => 'Pro',
                'produk'        => $paket->name,
                'bayar'         => $hargaFinal,
                'status_bayar'  => 0,
                'new'           => $n,
                'kode_diskon'   => $kodeDiskon,
                'created_at'    => now(),
            ]);
        } else {
            // Jika order sudah ada, update
            $order->update([
                'status'        => 0,
                'approve'       => null,
                'sewa'          => $request->metode,
                'paket'         => 'Pro',
                'produk'        => $paket->name,
                'bayar'         => $hargaFinal,
                'status_bayar'  => 0,
                'new'           => $n,
                'kode_diskon'   => $kodeDiskon,
            ]);
        }


        $snapToken = MidtransHelper::getSnapToken('REN-' . $order->id, $order->bayar, [
            'name' => Auth::user()->name,
            'email' => Auth::user()->email,
        ]);

        return back()->with([
            'success' => 'Silakan selesaikan pembayaran untuk memperpanjang layanan.',
            'snap_token' => $snapToken
        ]);
    }

    public function renewExtension(Request $request)
    {
        try {
            $order = Order::find($request->id);
            if (!$order) {
                Log::error("Renew Extension: Order #{$request->id} not found.");
                
                // Check if this is a manual approve from admin
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json(['error' => 'Order not found'], 404);
                }
                return redirect()->route('order.index')->with('error', 'Order tidak ditemukan.');
            }

            $user = User::where('email', $order->email)->first();
            if (!$user) {
                Log::error("Renew Extension: User for order #{$order->id} not found.");
                
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json(['error' => 'User not found'], 404);
                }
                return redirect()->route('order.index')->with('error', 'User tidak ditemukan.');
            }

            $currentPaket = Paket::where('name', $user->produk)->first();
            $newPaket = Paket::where('name', $order->produk)->first();
            
            $monthsToAdd = intval($order->sewa);
            
            // Logika Upgrade vs Perpanjangan
            if ($currentPaket && $newPaket && $currentPaket->name !== $newPaket->name) {
                // SKENARIO UPGRADE (PRORATA)
                
                // 1. Hitung Sisa Hari Paket Lama
                $currentExp = Carbon::parse($user->exp_date);
                $remainingDays = 0;
                
                if ($currentExp->isFuture()) {
                    $remainingDays = Carbon::now()->diffInDays($currentExp);
                }
                
                // 2. Hitung Nilai Sisa (Prorata)
                // Asumsi 30 hari kerja per bulan
                $oldDailyRate = $currentPaket->perbulan / 30;
                $remainingValue = $remainingDays * $oldDailyRate;
                
                // 3. Hitung Konversi ke Hari Paket Baru
                $newDailyRate = $newPaket->perbulan / 30;
                $convertedDays = ($newDailyRate > 0) ? intval($remainingValue / $newDailyRate) : 0;
                
                // 4. Set Tanggal Baru (Start Now + Beli Baru + Konversi Sisa)
                $newExp = Carbon::now()->addMonths($monthsToAdd)->addDays($convertedDays);
                
                Log::info("Upgrade Prorata User {$user->id}: Sisa {$remainingDays} hari ({$currentPaket->name}) senilai Rp{$remainingValue}. Dikonversi jadi {$convertedDays} hari ({$newPaket->name}).");
                
            } else {
                // SKENARIO PERPANJANGAN BIASA (Extend)
                $currentExp = Carbon::parse($user->exp_date);
                
                if ($currentExp->isPast()) {
                    $newExp = Carbon::now()->addMonths($monthsToAdd);
                } else {
                    $newExp = $currentExp->addMonths($monthsToAdd);
                }
            }

            $user->update([
                'exp_date' => $newExp,
                'produk' => $order->produk,
                'langganan' => $order->sewa,
            ]);

            DB::table('devices')->where('user_id', $user->id)->update([
                'exp_date' => $newExp,
                'exp_status' => 1
            ]);

            $order->update([
                'status' => 1,
                'status_bayar' => 1,
                'approve' => 1,
            ]);

            Log::info("Renewal/Upgrade successful for user {$user->id}, extended to {$newExp}");
            
            // Check if this is a manual approve from admin
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['status' => 'success']);
            }
            
            // Send Success Email (ID 8: Notifikasi Pembayaran Berhasil)
            try {
                Mail::to($user->email)->send(new DynamicNotificationEmail(8, [
                    'nama' => $user->name,
                    'panggilan' => $user->panggilan ?? $user->name,
                    'produk' => $order->produk,
                ]));
            } catch (\Exception $e) {
                Log::error("Failed to send Renewal Success email: " . $e->getMessage());
            }

            return redirect()->route('order.index')->with('success', 'Order upgrade berhasil diaktifkan! User ' . $user->name . ' sekarang paket ' . $order->produk . ' sampai ' . $newExp->format('d F Y'));
        } catch (\Exception $e) {
            Log::error("Renewal extension error: " . $e->getMessage());
            
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
            
            return redirect()->route('order.index')->with('error', 'Gagal mengaktifkan upgrade: ' . $e->getMessage());
        }
    }

    public function daftar(Request $request)
    {
        // dd($request->all());
        $request->validate(
            [
                'phone' => 'unique:orders|unique:users',
                'email' => 'unique:orders|unique:users',
            ],
            [
                'phone.unique' => 'Nomor telepon sudah terdaftar',
                'email.unique' => 'Email sudah terdaftar',
            ]
        );

        // Log::info($request->all());

        return response()->json([
            'success' => $request->all(),
        ]);
    }

    public function karantina(Request $request)
    {
        $karantina = Order::where('created_at', '<=', Carbon::now()->subDays(30))->get();

        return Inertia::render('Order::K', [
            'karantina' => $karantina,
        ]);
    }

    public function status($id)
    {
        $order = Order::findOrFail($id);
        $snapToken = null;

        if ($order->status == '0') {
            try {
                $snapToken = MidtransHelper::getSnapToken('REG-' . $order->id, $order->bayar, [
                    'name' => $order->name,
                    'email' => $order->email,
                ]);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Failed to generate Snap Token for Order #{$order->id}: " . $e->getMessage());
            }
        }

        return view('order::status', compact('order', 'snapToken'));
    }

    /**
     * Send WA notification - supports both Official (template) and Automation (text).
     * 
     * @param Device $device  The device to send from
     * @param string $phone   Recipient phone number
     * @param string $textMessage  Fallback text message (for automation)
     * @param array  $params  Template parameters (for official)
     */
    private function sendWaNotification(Device $device, string $phone, string $textMessage, array $params = [])
    {
        try {
            if ($device->provider === 'official') {
                // === OFFICIAL: Send as Template Message ===
                $templateName = env('OFFICIAL_NOTIF_TEMPLATE_NAME', 'notifikasi_what25');
                $templateLang = env('OFFICIAL_NOTIF_TEMPLATE_LANG', 'id');

                // Build template parameters for notifikasi_what25:
                // {{1}} sapaan, {{2}} panggilan, {{3}} event/paket, {{4}} nama,
                // {{5}} phone, {{6}} email, {{7}} kota, {{8}} hari, {{9}} tanggal,
                // {{10}} jam, {{11}} referral
                $bodyParams = [
                    ['type' => 'text', 'text' => $params['sapaan'] ?? '-'],
                    ['type' => 'text', 'text' => $params['panggilan'] ?? '-'],
                    ['type' => 'text', 'text' => $params['paket'] ?? ($params['event'] ?? 'Layanan AIWhat')],
                    ['type' => 'text', 'text' => $params['name'] ?? '-'],
                    ['type' => 'text', 'text' => $params['phone'] ?? '-'],
                    ['type' => 'text', 'text' => $params['email'] ?? '-'],
                    ['type' => 'text', 'text' => $params['alamat'] ?? '-'],
                    ['type' => 'text', 'text' => $params['hari'] ?? date('l')],
                    ['type' => 'text', 'text' => $params['tanggal'] ?? now()->format('d F Y')],
                    ['type' => 'text', 'text' => $params['jam'] ?? now()->format('H:i')],
                    ['type' => 'text', 'text' => $params['referral'] ?? 'admin'],
                ];

                $templateComponents = [
                    [
                        'type' => 'header',
                        'parameters' => [
                            [
                                'type' => 'image',
                                'image' => [
                                    'link' => $params['image_url'] ?? 'https://aiwhat.in/images/logo-aiwhat.png'
                                ]
                            ]
                        ]
                    ],
                    [
                        'type' => 'body',
                        'parameters' => $bodyParams
                    ]
                ];

                $data = [
                    'device_id' => $device->id,
                    'token' => $device->id,
                    'phone' => $phone,
                    'type' => 'template',
                    'template' => [
                        'name' => $templateName,
                        'language' => ['code' => $templateLang],
                        'components' => $templateComponents,
                    ],
                ];

                $json = NewWa::send($data);
                $result = json_decode($json, true);

                if (isset($result['status']) && $result['status'] === true) {
                    Log::info('Official WA notification sent', ['phone' => $phone, 'template' => $templateName]);
                } else {
                    Log::warning('Official WA notification failed, queuing as antrian', [
                        'phone' => $phone,
                        'error' => $result['error'] ?? $result['message'] ?? 'Unknown error'
                    ]);
                    // Queue as antrian for retry
                    DB::table('zu1_antrians')->insert([
                        'user_id' => $device->user_id,
                        'device_id' => $device->id,
                        'phone' => $phone,
                        'message' => $textMessage,
                        'status' => 1,
                        'pause' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            } else {
                // === AUTOMATION: Send as plain text ===
                $data = [
                    'token' => $device->id,
                    'message' => $textMessage,
                    'phone' => $phone
                ];
                $json = NewWa::send($data);
                $result = json_decode($json, true);

                if (($result['message'] ?? '') !== 'Terkirim') {
                    DB::table('zu1_antrians')->insert([
                        'user_id' => $device->user_id,
                        'device_id' => $device->id,
                        'phone' => $phone,
                        'message' => $textMessage,
                        'status' => 1,
                        'pause' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error('sendWaNotification error: ' . $e->getMessage(), [
                'device_id' => $device->id,
                'phone' => $phone
            ]);
            // Last resort: queue in antrians
            try {
                DB::table('zu1_antrians')->insert([
                    'user_id' => $device->user_id,
                    'device_id' => $device->id,
                    'phone' => $phone,
                    'message' => $textMessage,
                    'status' => 1,
                    'pause' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } catch (\Exception $ex) {
                Log::error('Failed to queue antrian fallback: ' . $ex->getMessage());
            }
        }
    }
}
