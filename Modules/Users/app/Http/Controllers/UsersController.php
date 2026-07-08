<?php

namespace Modules\Users\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Modules\Device\Models\Device;
use App\Models\Kabupaten;
use Modules\Order\Models\Order;
use Modules\Pakets\Models\Paket;
use App\Mail\DynamicNotificationEmail;
use Illuminate\Support\Facades\Mail;
use Modules\Produk\Models\Produk;
use Modules\SettingAi\Models\SettingAi;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $settings = User::select('id', 'name', 'phone', 'email', 'kode_referral', 'lp', 'langganan', 'credit_balance', 'produk', 'exp_date', 'last_login_at')
            ->get();


        return Inertia::render('Users::Index', [
            'settings' => $settings,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $produks = Paket::select('id', 'name')->get();
        return Inertia::render('Users::Create', [
            'produks' => $produks,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());

        try {
            // Simpan data ke database
            $upus = User::create([
                'name'          => $request->name,
                'username'      => strtolower(str_replace(' ', '', $request->name)),
                'email'         => $request->email,
                'phone'         => $request->phone,
                'password'      => bcrypt('123456789'),
                'pass'          => '123456789',
                'role_id'       => 2,
                'exp_date'      => now()->addMonth(1),
                'jenis_kelamin' => $request->jenis_kelamin ?? null,
                'alamat'        => $request->alamat ?? null,
                'sapaan'        => $request->sapaan ?? null,
                'panggilan'     => $request->panggilan ?? null,
            ]);

            // cek apakah ada device dengan user_id di atas
            $device = Device::where('user_id', $upus->id)->first();

            if ($device == null) {
                //  bikin setting ai baru berdasarkan device baru

                $set_default = SettingAi::where('id', 1)->first();

                $set_ai = SettingAi::create([
                    'title' => 'Set AI ' . $request->name,
                    'user_id' => $upus->id,
                    'prompt_ai' => $set_default->prompt_ai,
                    // 'prompt_ai' => 'Anda adalah asisten virtual dari ' . $request->name . ". Siap menjadi admin cs yang ramah dan melayani customer dengan sepenuh hati.",
                    'created_at' => now(),
                ]);

                //  bikin device baru berdasarkan user baru
                $dev_new = Device::create([
                    'label' => $request->name,
                    'user_id' => $upus->id,
                    'server_id' => '1',
                    'setting_ai_id' => $set_ai->id,
                    'status' => 'OFFLINE',
                    'exp_date' => now()->addMonth(1),
                    'exp_status' => '1',
                    'ai' => '0',
                    'created_at' => now(),
                ]);
            }

            Produk::create([
                'user_id' => $upus->id,
                'device_id' => $dev_new->id,
                'limitation' => '30',
                'wa_type' => 'unofficial',
                'created_at' => now(),
            ]);

            // Log::info('User Baru Ditambahkan, ' . $upus);

            $produk = Paket::where('id', $request->produk)->first();

            if ($request->sewa == '1') {
                $bayar = $produk->perbulan;
            } else if ($request->sewa == '6') {
                $bayar = $produk->persemester;
            } else if ($request->sewa == '12') {
                $bayar = $produk->pertahun;
            }

            Order::insert([
                'sapaan'        => $request->sapaan ?? null,
                'panggilan'     => $request->panggilan ?? null,
                'name'          => $request->name,
                'email'         => $request->email,
                'phone'         => $request->phone,
                'jenis_kelamin' => $request->jenis_kelamin ?? null,
                'alamat'        => $request->alamat ?? null,
                'status'        => '1',
                'approve'       => now(),
                'status_bayar'  => '1',
                'created_at'    => now(),
                'sewa'          => $request->sewa,
                'paket'         => $request->paket,
                'produk'        => $produk->name ?? null,
                'bayar'         => $bayar ?? 0,
            ]);

            return redirect()->route('users.index')->with('success', 'Data berhasil disimpan');
        } catch (\Exception $e) {
            return redirect()->route('users.index')->with('error', 'Data gagal disimpan');
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('users::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // return view('users::edit');
        $setting = User::findOrFail($id);
        return Inertia::render('Users::Edit', [
            'setting' => $setting,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            // Update data
            User::where('id', $id)->update([
                'name'          => $request->name,
                // 'username'      => strtolower(str_replace(' ', '', $request->name)),
                'email'         => $request->email,
                'phone'         => $request->phone,
                'jenis_kelamin' => $request->jenis_kelamin ?? null,
                'alamat'        => $request->alamat ?? null,
                'sapaan'        => $request->sapaan ?? null,
                'panggilan'     => $request->panggilan ?? null,
                'lp'            => $request->lp ?? null,
                'industry_profile' => $request->industry_profile ?? null,
                'industry_sub_profile' => $request->industry_sub_profile ?? null,
                'access_pos'         => $request->has('access_pos') ? $request->access_pos : false,
                'access_toko_pintar' => $request->has('access_toko_pintar') ? $request->access_toko_pintar : false,
                'access_calculator'  => $request->has('access_calculator') ? $request->access_calculator : false,
                'access_attendance'  => $request->has('access_attendance') ? $request->access_attendance : false,
                'access_hrd_payroll' => $request->has('access_hrd_payroll') ? $request->access_hrd_payroll : false,
                'access_finance'     => $request->has('access_finance') ? $request->access_finance : false,
                'access_manajemen_aset' => $request->has('access_manajemen_aset') ? $request->access_manajemen_aset : false,
                'access_inventory'   => $request->has('access_inventory') ? $request->access_inventory : false,
                'access_crm'         => $request->has('access_crm') ? $request->access_crm : false,
                'access_ams'         => $request->has('access_ams') ? $request->access_ams : false,
                'access_apk'         => $request->has('access_apk') ? $request->access_apk : false,
                'access_wom'         => $request->has('access_wom') ? $request->access_wom : false,
                'access_seo'         => $request->has('access_seo') ? $request->access_seo : false,
                'access_sosial_media'=> $request->has('access_sosial_media') ? $request->access_sosial_media : false,
                'access_local_seo'   => $request->has('access_local_seo') ? $request->access_local_seo : false,
                'updated_at'    => now(),
            ]);

            // Redirect ke halaman index setting-ai dengan pesan sukses
            return redirect()->route('users.index')
                ->with('success', 'Data berhasil diperbarui');
        } catch (\Exception $e) {
            // Redirect ke halaman index setting-ai dengan pesan error
            return redirect()->route('users.index')
                ->with('error', 'Gagal memperbarui data. ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Temukan data berdasarkan ID
        $settingAi = User::findOrFail($id);

        // Hapus data
        try {
            $settingAi->delete();
            return redirect()->route('users.index')->with('success', 'Data berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('users.index')->with('error', 'Gagal menghapus data');
        }
    }

    public function profile()
    {
        // Fetch the authenticated user
        $user = Auth::user();
        $pakets = Paket::get();
        // dd($pakets);
        $orders = Order::where('email', $user->email)->first();
        $kabupatens = Kabupaten::select('id', 'full_name')->orderBy('full_name')->get();

        return Inertia::render('Users::Profile', [
            'user' => $user,
            'pakets' => $pakets,
            'orders' => $orders,
            'kabupatens' => $kabupatens,
        ]);
    }

    // Method to update the user's profile
    public function saveprofile(Request $request)
    {
        // dd($request->all());
        // Validate incoming request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'phone' => 'required|string|max:15',
            // 'username' => 'required|string|max:255|unique:users,username,' . Auth::id(),
            // 'password' => 'nullable|string|min:6|confirmed',  // Allow password change if new password is provided
        ]);
        // return response()->json(['message' => $request->all()]);
        // Get the authenticated user
        $user = User::where('id', $request->id)->first();

        // Update user profile data
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            // 'username' => $request->username,
            // Only update password if a new one is provided
            // 'password' => $request->filled('new_password') ? Hash::make($request->new_password) : $user->password,
            // 'pass' => $request->filled('new_password') ? $request->new_password : $user->pass,
            'no_rek' => $request->no_rek ?? null,
            'bank' => $request->bank ?? null,
            'sapaan' => $request->sapaan ?? null,
            'panggilan' => $request->panggilan ?? null,
            'alamat' => $request->alamat ?? null,
            'jenis_kelamin' => $request->jenis_kelamin ?? null,
            'industry_profile' => $request->industry_profile ?? null,
            'industry_sub_profile' => $request->industry_sub_profile ?? null,
            'timezone' => $request->timezone ?? 'Asia/Jakarta',
        ]);

        // Return a success message and redirect
        // return redirect()->route('profile')->with('success', 'Profile updated successfully');
        return response()->json(['message' => 'Profile updated successfully']);
    }

    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|exists:users,id',
            'old_password' => 'required',
            'new_password' => 'required|min:6',
        ]);

        // Ambil user berdasarkan ID
        $user = User::find($request->id);

        // Cek apakah user ditemukan
        if (!$user) {
            return response()->json(['message' => 'User Tidak Ditemukan'], 404);
        }

        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json(['message' => 'password yang di masukkan salah'], 422);
        }

        $user->update([
            'password' => Hash::make($request->new_password),
            'pass' => $request->new_password,
        ]);

        // Send Password Changed Alert (ID 11: Notifikasi Perubahan Password)
        try {
            Mail::to($user->email)->send(new DynamicNotificationEmail(11, [
                'nama' => $user->name,
                'panggilan' => $user->panggilan ?? $user->name,
                'time' => now()->toDateTimeString(),
            ]));
        } catch (\Exception $e) {
            Log::error("Failed to send Password Changed alert: " . $e->getMessage());
        }

        // Return a success message
        return response()->json(['message' => 'Password updated successfully'], 200);
    }

    public function saveAvatar(Request $request)
    {
        // Validasi input
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'user_id' => 'required|exists:users,id',
        ]);

        // Ambil user berdasarkan user_id
        $user = User::find($request->user_id);

        // Log untuk pengecekan
        // Log::info('Mencoba untuk memperbarui avatar untuk user ID: ' . $user->id);

        // Hapus avatar lama jika ada
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            // Hapus avatar lama dari storage
            Storage::disk('public')->delete($user->avatar);
            // Log::info('Avatar lama telah dihapus: ' . $user->avatar);
        }

        // Ambil file avatar yang diupload
        $file = $request->file('avatar');

        // Cek apakah file valid
        if (!$file->isValid()) {
            // Log::error('File avatar tidak valid!');
            return back()->withErrors(['avatar' => 'Gagal mengupload avatar.']);
        }

        // Tentukan nama file yang baru
        $fileName = time() . '_' . $file->getClientOriginalName();

        // Simpan file ke direktori 'avatars' di disk 'public'
        $path = $file->storeAs('avatars', $fileName, 'public');

        // dd($file, $fileName, $path);

        // Log hasil path file
        // Log::info('Avatar baru disimpan di path: ' . $path);

        // Cek apakah penyimpanan file berhasil
        if (!$path) {
            // Log::error('Gagal menyimpan file avatar di path: ' . $path);
            return back()->withErrors(['message' => 'Gagal mengupload avatar.']);
        }

        // Update path avatar di database
        $user->update(['avatar' => $path]);

        // Kembalikan response sukses
        return redirect()->back()->with([
            'success' => true,
            'message' => 'Avatar berhasil diperbarui!',
            'avatar_url' => asset('storage/' . $path),
        ]);
    }

    // public function saveAvatar(Request $request)
    // {
    //     $request->validate([
    //         'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    //         'user_id' => 'required|exists:users,id',
    //     ]);

    //     $user = User::find($request->user_id);

    //     // Hapus avatar lama jika ada
    //     if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
    //         Storage::disk('public')->delete($user->avatar);
    //     }

    //     // Simpan avatar baru
    //     $file = $request->file('avatar');
    //     $fileName = time() . '_' . $file->getClientOriginalName();
    //     $path = $file->storeAs('avatars', $fileName, 'public');

    //     // dd($path);

    //     // Update avatar di database
    //     $user->update(['avatar' => $path]);

    //     return redirect()->back()->with([
    //         'success' => true,
    //         'message' => 'Avatar updated successfully',
    //         'avatar_url' => asset('storage/' . $path),
    //     ]);
    // }

    public function activate(Request $request)
    {
        // dd($request->all());
        $user = User::find($request->id);

        $nameParts = explode(' ', $user->name);
        $firstName = strtolower(str_replace(' ', '', $nameParts[0]));
        $ref = $firstName . substr($user->phone, -4);

        $user->update([
            'kode_referral' => $ref,
        ]);
    }

    public function aktivLp(Request $request)
    {
        $user = User::find($request->id);

        $user->update(['lp' => 1]);
    }

    public function topup(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1'
        ]);

        $user = User::find($request->id);
        $user->increment('credit_balance', $request->amount);

        return redirect()->back()->with('success', 'Topup saldo berhasil!');
    }

    public function upgrade(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:users,id',
            'produk' => 'required|in:Personal,Office,Corporate'
        ]);

        $user = User::find($request->id);
        $user->update(['produk' => $request->produk]);

        return redirect()->back()->with('success', 'Upgrade tier berhasil! Paket sekarang: ' . $request->produk);
    }
}
