<?php

namespace Modules\Core\Http\Controllers;

use App\Helpers\MyFunction;
use App\Http\Controllers\Controller;
use App\Jobs\ProsesJob;
use App\Jobs\ProsesPesan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Inertia\Inertia;
use Symfony\Component\Process\Process;
use App\Mail\ResetPasswordEmail;
use App\Mail\DynamicNotificationEmail;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;
use App\Models\SocialMediaAccount;
use Illuminate\Support\Str;
use App\Helpers\MidtransHelper;
use App\Models\Diskon;
use Modules\Order\Models\Order;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $host = $request->getHost();

            if ($user->role_id === 3) {
                return redirect()->away('https://portal.aiwhat.in');
            }

            if ($host === 'portal.aiwhat.in') {
                return redirect()->route('client.portal.dashboard');
            }

            return redirect()->route('dashboard');
        }
        return Inertia::render('Core::Login');
    }

    public function submitLogin(Request $request)
    {

        $request->validate([
            'email_or_username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Cari user berdasarkan email atau username
        $user = User::where('email', $request->email_or_username)
            ->orWhere('username', $request->email_or_username)
            ->first();

        // Jika user tidak ditemukan
        if (!$user) {
            return back()->withErrors(['email_or_username' => 'User tidak ditemukan.']);
        }

        // Jika password salah
        if (!Auth::attempt(['email' => $user->email, 'password' => $request->password])) {
            return back()->withErrors(['password' => 'Password yang dimasukkan salah.']);
        }

        // $credentials = $request->only('email_or_username', 'password');
        // $user = User::where('email', $credentials['email_or_username'])
        //     ->orWhere('username', $credentials['email_or_username'])
        //     ->first();

        // if (!$user || !Auth::attempt(['email' => $user->email, 'password' => $credentials['password']])) {
        //     return redirect()->back()->with('error', 'The provided credentials are incorrect.');
        // }
        //  dd($user);
        // Send New Login Alert (ID 10: Notifikasi Login Baru)
        try {
            Mail::to($user->email)->send(new DynamicNotificationEmail(10, [
                'nama' => $user->name,
                'panggilan' => $user->panggilan ?? $user->name,
                'ip' => request()->ip(),
                'browser' => request()->userAgent(),
                'time' => now()->toDateTimeString(),
            ]));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Failed to send New Login alert: " . $e->getMessage());
        }

        $host = $request->getHost();

        // Role 3 (Client/Mitra) ALWAYS goes to Portal
        if ($user->role_id === 3) {
            return redirect()->away('https://portal.aiwhat.in');
        }

        // For others, redirect based on which domain they logged in from
        if ($host === 'portal.aiwhat.in') {
            return redirect()->route('client.portal.dashboard');
        }

        return redirect()->route('dashboard');
    }

    public function forgetPassword()
    {
        return Inertia::render('Core::ForgetPassword');
    }

    public function resetPassword(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'email_or_username' => 'required|email',
            'phone' => 'required|string',
        ]);

        $formattedPhone = MyFunction::phone_format($request->phone);
        // dd($formattedPhone);

        $user = User::where('email', $request->email_or_username)->where('phone', $formattedPhone)->first();
        // dd($user);

        if (!$user) {
            return back()->withErrors(['email' => 'User tidak ditemukan.']);
        }

        $newPassword = 123456789;

        $user->password = bcrypt($newPassword);
        $user->pass = $newPassword;
        $user->save();

        DB::table('zu1_antrians')->insert([
            'user_id' => 1,
            'device_id' => 1,
            'status' => 1,
            'message' => 'Password baru anda adalah ' . $newPassword,
        ]);

        // Send Reset Password Email
        try {
            Mail::to($user->email)->send(new ResetPasswordEmail($user, $newPassword));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Failed to send Reset Password email to {$user->email}: " . $e->getMessage());
        }

        // ProsesPesan::dispatch(1);
        $queueName = 'did' . 1;

        // Mengecek apakah ada antrian aktif
        $queueCount = DB::table('zu' . 1 . '_antrians')->where('status', 1)->count();

        // Mengecek apakah proses dengan queue ini sudah berjalan
        $processCheck = new Process(['pgrep', '-f', "artisan queue:work --queue=$queueName"]);
        $processCheck->run();
        $isRunning = $processCheck->isSuccessful();

        if ($queueCount > 0 && !$isRunning) {
            // Jika ada antrian dan proses belum berjalan, jalankan queue baru
            $process = Process::fromShellCommandline(
                "/usr/bin/php artisan queue:work --queue=$queueName --timeout=300 --sleep=3 > " .
                    storage_path('logs/worker_out.log') . ' 2>&1'
            );

            $process->setWorkingDirectory(base_path());
            $process->start();

            ProsesJob::dispatch(1)->onQueue($queueName);
        }

        // Kirim email reset password
        // $user->sendPasswordResetNotification($token);

        return redirect()->route('login')->with('success', 'Email reset password telah dikirim.');
    }

    // logout
    public function logout()
    {
        Auth::logout();
        // delete all session
        session()->flush();
        return redirect()->route('login');
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('core::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('core::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('core::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
    public function redirectToGoogle(Request $request)
    {
        if ($request->type == 'portal' || $request->getHost() == 'portal.aiwhat.in') {
            session(['google_auth_type' => 'portal']);
        } else {
            session(['google_auth_type' => 'standard']);
        }
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $authType = session('google_auth_type', 'standard');

            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                // Register new user
                $roleId = ($authType == 'portal') ? 3 : 2;
                
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'username' => explode('@', $googleUser->getEmail())[0] . rand(100, 999), // Generate safe username
                    'password' => Hash::make(Str::random(16)), // Random password
                    'email_verified_at' => now(),
                    'role_id' => $roleId,
                    'exp_date' => now()->addDays(7),
                    'produk' => 'Trial',
                    'saldo' => 0,
                ]);

                if ($roleId == 3) {
                    // Initial Setup for Portal User
                    \App\Models\Contact::init($user->id);
                }
            }

            // Update or create social media account
            SocialMediaAccount::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'platform' => 'google',
                ],
                [
                    'account_id' => $googleUser->getId(),
                    'account_name' => $googleUser->getName(),
                    'profile_picture' => $googleUser->getAvatar(),
                    'access_token' => $googleUser->token,
                    'refresh_token' => $googleUser->refreshToken,
                    'token_expires_at' => now()->addSeconds($googleUser->expiresIn ?? 3600),
                    'last_synced_at' => now(),
                ]
            );

            Auth::login($user);

            if ($user->role_id == 3 || $authType == 'portal') {
                return redirect()->route('client.portal.dashboard');
            }

            return redirect()->route('dashboard');

        } catch (\Exception $e) {
            $redirectUrl = (session('google_auth_type') == 'portal') ? route('client.portal.register') : route('login');
            return redirect($redirectUrl)->with('error', 'Login Google gagal: ' . $e->getMessage());
        }
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return Inertia::render('Core::Register');
    }

    public function submitRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:15',
            'package' => 'required|string|in:monthly,yearly',
            'referral' => 'nullable|string',
            'kode_diskon' => 'nullable|string',
        ]);

        if ($request->kode_diskon && $request->package !== 'yearly') {
            return response()->json([
                'success' => false,
                'message' => 'Voucher hanya berlaku untuk Paket Pro (Tahunan).'
            ], 422);
        }

        $phone = MyFunction::phone_format($request->phone);
        $phoneUser = User::where('phone', $phone)->first();
        $phoneOrder = Order::where('phone', $phone)->first();

        if ($phoneUser || $phoneOrder) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor WhatsApp sudah terdaftar.'
            ], 422);
        }

        // Tentukan harga dan durasi sewa
        if ($request->package === 'yearly') {
            $bayar = 2450000; // Harga normal tahunan baru: Rp 2.450.000
            $sewa = 12;
        } else {
            $bayar = 750000; // 3 bulan minimal
            $sewa = 3;
        }

        // Verifikasi voucher diskon jika ada (hanya untuk tahunan)
        if ($request->kode_diskon && $request->package === 'yearly') {
            $diskon = Diskon::where('kode_diskon', $request->kode_diskon)->where('status', 1)->first();
            if ($diskon) {
                // Cek apakah email ini sudah pernah pakai voucher ini
                $alreadyUsed = Order::where('email', $request->email)
                    ->where('kode_diskon', $request->kode_diskon)
                    ->where('status_bayar', 1)
                    ->exists();
                
                if (!$alreadyUsed) {
                    $bayar = max(0, $bayar - $diskon->total_diskon);
                }
            }
        }

        // Buat password acak secara default
        $defaultPassword = Str::random(10);

        // Buat User (belom aktif / expired, exp_date = now())
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $phone,
            'username' => explode('@', $request->email)[0] . rand(100, 999),
            'password' => Hash::make($defaultPassword),
            'pass' => $defaultPassword,
            'role_id' => 2, // SaaS Client
            'produk' => 'Office',
            'saldo' => 0,
            'exp_date' => now(), // diperpanjang saat midtrans webhook dipanggil
        ]);

        // Buat Order
        $order = Order::create([
            'sapaan'        => 'Bapak/Ibu',
            'panggilan'     => $request->name,
            'name'          => $request->name,
            'email'         => $request->email,
            'phone'         => $phone,
            'jenis_kelamin' => 'L',
            'alamat'        => '-',
            'status'        => '0',
            'approve'       => null,
            'sewa'          => $sewa,
            'paket'         => 'Pro',
            'produk'        => 'Office',
            'referral'      => $request->referral ?? null,
            'kode_diskon'   => $request->kode_diskon ?? null,
            'bayar'         => $bayar,
            'status_bayar'  => '0',
            'created_at'    => now(),
        ]);

        // Tambahkan Order ID agar nominal transfer unik
        $totalBayar = $bayar + $order->id;
        $order->update(['bayar' => $totalBayar]);

        // Ambil token Midtrans Snap
        $snapToken = MidtransHelper::getSnapToken('REG-' . $order->id, $totalBayar, [
            'name' => $user->name,
            'email' => $user->email,
        ]);

        // Trigger Registered event
        event(new Registered($user));

        // Auto login user dihapus sesuai permintaan agar pendaftar tidak masuk ke sistem sebelum bayar
        // Auth::login($user);

        return response()->json([
            'success' => true,
            'snap_token' => $snapToken,
            'order_id' => 'REG-' . $order->id,
            'total_bayar' => $totalBayar,
        ]);
    }

    public function verificationNotice()
    {
        return Auth::user()->hasVerifiedEmail()
            ? redirect()->intended('/dashboard') // or home
            : Inertia::render('Core::VerifyEmail', ['status' => session('status')]);
    }

    public function verificationVerify(EmailVerificationRequest $request)
    {
        $request->fulfill();

        return redirect('/dashboard'); // or home
    }

    public function verificationSend(Request $request)
    {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    }

    public function showCompleteProfile()
    {
        return Inertia::render('Core::CompleteProfile');
    }

    public function submitCompleteProfile(Request $request)
    {
        $request->validate([
            'sapaan' => 'required|string',
            'panggilan' => 'required|string',
            'phone' => 'required|string',
            'jenis_kelamin' => 'required|string|in:L,P',
            'alamat' => 'required|string',
            'bank_name' => 'nullable|string',
            'bank_account_no' => 'nullable|string',
        ]);

        $user = Auth::user();
        $user->update([
            'sapaan' => $request->sapaan,
            'panggilan' => $request->panggilan,
            'phone' => $request->phone,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'bank_name' => $request->bank_name,
            'bank_account_no' => $request->bank_account_no,
        ]);

        return redirect()->intended('/dashboard');
    }
}
