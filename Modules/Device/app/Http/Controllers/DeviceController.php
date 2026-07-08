<?php

namespace Modules\Device\Http\Controllers;

use App\Helpers\MyFunction;
use App\Helpers\NewWa;
use App\Helpers\Whatsapp;
use App\Http\Controllers\Controller;
// use App\Models\Server;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Modules\Device\Models\Device;
use Modules\Order\Models\Order;
use Modules\SettingAi\Models\SettingAi;
use Illuminate\Support\Facades\DB;
use Modules\Device\Models\Server;

class DeviceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Device::query();

        if (Auth::user()->role_id != 1) {
            $query->where('user_id', Auth::user()->id);
        }

        if ($request->has('provider')) {
            $query->where('provider', $request->provider);
        }

        $settings = $query->get();
        $servers = Server::all();

        if (Auth::user()->role_id == 1) {
            $users = User::all();
            $settingAIs = SettingAi::all();
        } else {
            $users = User::where('id', Auth::user()->id)->get();
            $settingAIs = SettingAi::where('user_id', Auth::user()->id)->get();
        }

        return Inertia::render('Device::Index', [
            'settings' => $settings,
            'servers' => $servers,
            'users' => $users,
            'settingAIs' => $settingAIs,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        $servers = Server::all();
        // dd($users);
        $settingAIs = SettingAI::all();
        return Inertia::render('Device::Create', [
            'servers' => $servers,
            'users' => $users,
            'settingAIs' => $settingAIs,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $phone = $request->phone;

            if ($request->provider === 'official' && $request->meta_phone_number_id && $request->meta_access_token) {
                $metaPhone = $this->getMetaPhoneDetails($request->meta_phone_number_id, $request->meta_access_token);
                if ($metaPhone) {
                    $phone = $metaPhone;
                }
            }

            $sid = DB::table('setting_ais')->where('user_id', $request->user_id)->first();

            Device::insert([
                'label'         => $request->label,
                'user_id'       => $request->user_id,
                'setting_ai_id' => $sid->id ?? null,
                'exp_date'      => $sid->exp_date ?? null,
                'status'        => 'OFFLINE',
                'phone'         => $phone,
                'name'          => null,
                'pic_url'       => null,
                'server_id'     => $request->server_id ?? 1,
                'created_at'    => now(),
                'ai'            => $request->ai,
                'exp_status'    => 1,
                'provider'      => $request->provider ?? 'automation',
                'meta_phone_number_id' => $request->meta_phone_number_id,
                'meta_waba_id'         => $request->meta_waba_id,
                'meta_access_token'    => $request->meta_access_token,
                'meta_verify_token'    => $request->meta_verify_token,
            ]);

            // Redirect ke halaman index setting-ai dengan pesan sukses
            return redirect()->route('device.index')
                ->with('success', 'Device berhasil disimpan');
        } catch (\Exception $e) {
            // Redirect ke halaman index setting-ai dengan pesan error
            return redirect()->route('device.index')
                ->with('error', 'Gagal menyimpan Device. ' . $e->getMessage());
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        try {
            $device = Device::where('id', $id)->first();
            if (!$device) {
                return redirect()->route('device.index')->with('error', 'Device not found');
            }

            $user = User::where('id', $device->user_id)->first();
            if (!$user) {
                return redirect()->route('device.index')->with('error', 'User associated with this device not found');
            }

            $json = '';
            if ($device->status == 'OFFLINE') {
                $json = NewWa::qrcode(['token' => $id]);
                $res  = json_decode($json);
                
                // Safety check for JSON decode
                $status = $res->message ?? false;
                $qrcode = $res->qrcode ?? null;
                
                $server = $device->server;
                $mode = $server ? ($server->mode == 'all' ? ($device->mode ?? 'mode') : $server->mode) : 'mode';

                if ($status == 'token tidak tersedia' || $qrcode === 'NOT AUTHENTICATED') {
                    // Token ada tapi session terputus — restart untuk generate QR baru (panggil logout dulu agar bersih)
                    NewWa::logout(['token' => $id]);
                    $json = NewWa::start(['token' => (string)$device->id, 'mode' => $mode, 'readstory' => $device->read_story]);
                } elseif ($status == 'AUTHENTICATED') {
                    $device->name = $res->name ?? $user->name ?? 'User';
                    $device->status = 'ONLINE';
                    $device->phone  = MyFunction::ToPhone($res->data->id ?? $res->phone ?? '');
                    $device->pic_url = $res->pic ?? '';
                    $device->updated_at = Carbon::now();
                    $device->save();
                }
            }

            return Inertia::render('Device::Scan', [
                'setting' => $device,
                'req' => $json,
                'device_id' => $id,
                'user_tier' => $user->role_id == 1 ? 'Corporate' : ($user->produk ?? 'Personal'),
                'credit_balance' => $user->credit_balance ?? 0,
            ]);
        } catch (\Throwable $th) {
            Log::error("Error in DeviceController@show: " . $th->getMessage(), [
                'exception' => $th,
                'device_id' => $id
            ]);
            return abort(500, "Terjadi kesalahan sistem: " . $th->getMessage());
        }
    }

    public function getStatus($id)
    {
        try {
            $device = Device::where('id', $id)->first();
            if (!$device) {
                return response()->json(['error' => 'Device not found'], 404);
            }

            $user = User::where('id', $device->user_id)->first();
            if (!$user) {
                return response()->json(['error' => 'User not found'], 404);
            }

            $json = '';
            if ($device->status == 'OFFLINE') {
                $json = NewWa::qrcode(['token' => $id]);
                $res  = json_decode($json);
                
                $status = $res->message ?? false;
                $qrcode = $res->qrcode ?? null;
                
                $server = $device->server;
                $mode = $server ? ($server->mode == 'all' ? ($device->mode ?? 'mode') : $server->mode) : 'mode';

                if ($status == 'token tidak tersedia') {
                    // Hanya start otomatis jika token benar-benar hilang dari server
                    $json = NewWa::start(['token' => (string)$device->id, 'mode' => $mode, 'readstory' => $device->read_story]);
                } elseif ($status == 'AUTHENTICATED') {
                    $device->name = $res->name ?? $user->name ?? 'User';
                    $device->status = 'ONLINE';
                    $device->phone  = MyFunction::ToPhone($res->data->id ?? $res->phone ?? '');
                    $device->pic_url = $res->pic ?? '';
                    $device->updated_at = now();
                    $device->save();
                }
            }

            return response()->json([
                'setting' => $device,
                'req' => $json,
            ]);
        } catch (\Throwable $th) {
            Log::error("Error in DeviceController@getStatus: " . $th->getMessage(), [
                'exception' => $th,
                'device_id' => $id
            ]);
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Cari data berdasarkan ID
        $setting = Device::findOrFail($id);
        $servers = Server::get();

        if (Auth::user()->role_id == 1) {
            $users = User::all();
            $settingAIs = SettingAI::all();
        } else {
            $settingAIs = SettingAI::where('user_id', Auth::user()->id)->get();
            $users = User::where('id', Auth::user()->id)->get();
        }
        // dd($settingAIs,$setting);
        return Inertia::render('Device::Edit', [
            'setting' => $setting,
            'users' => $users,
            'settingAIs' => $settingAIs,
            'servers' => $servers,
        ]);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $phone = $request->phone;

            if ($request->provider === 'official' && $request->meta_phone_number_id && $request->meta_access_token) {
                $metaPhone = $this->getMetaPhoneDetails($request->meta_phone_number_id, $request->meta_access_token);
                if ($metaPhone) {
                    $phone = $metaPhone;
                }
            }

            // Update data
            Device::where('id', $id)->update([
                'label'         => $request->label,
                'user_id'       => $request->user_id,
                'setting_ai_id' => $request->setting_ai_id,
                'updated_at'    => now(),
                'ai'            => $request->ai,
                'server_id'      => $request->server_id,
                'status'        => 'OFFLINE',
                'pic_url'       => null,
                'phone'         => $phone,
                'provider'      => $request->provider ?? 'automation',
                'meta_phone_number_id' => $request->meta_phone_number_id,
                'meta_waba_id'         => $request->meta_waba_id,
                'meta_access_token'    => $request->meta_access_token,
                'meta_verify_token'    => $request->meta_verify_token,
            ]);

            // Redirect ke halaman index setting-ai dengan pesan sukses
            return redirect()->route('device.index')
                ->with('success', 'Device berhasil diperbarui');
        } catch (\Exception $e) {
            // Redirect ke halaman index setting-ai dengan pesan error
            return redirect()->route('device.index')
                ->with('error', 'Gagal memperbarui Device. ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Temukan data berdasarkan ID
        $settingAi = Device::findOrFail($id);

        // Hapus data
        $settingAi->delete();

        // Kembalikan respons Inertia setelah penghapusan
        return redirect()->route('device.index');
    }

    public function option(Request $request, $id)
    {
        // return response()->json([$request->all(), $id]);
        // dd('ok', $request->all(), $id);
        if ($request->test_kirim == true) {
            $setting = Device::where('id', $id)->with('server')->first();
            $data = [];
            $data = [
                'token' => $setting->id,
                'message' => 'test pesan dari website aiwhat ' . Carbon::now()->format('d-m-Y H:i:s'),
                'phone' => $request->phone,
                'delay' => 1
            ];
            $json = NewWa::send($data);
            return response()->json(json_decode($json, true) ?? ['status' => false, 'message' => 'Invalid response']);
        } else if ($request->restart_device == true) {

            $device = Device::where('id', $id)->with('server')->first();
            $json           = NewWa::qrcode(['token' => $id]);

            $res            = json_decode($json);

            $status         = $res->message ?? false;
            $qrcode         = $res->qrcode ?? null;
            $mode = $device->server->mode == 'all' ? $device->mode : $device->server->mode;

            if ($status == 'token tidak tersedia' || $qrcode === 'NOT AUTHENTICATED') {
                // Token ada tapi session terputus — restart untuk generate QR baru
                // Kita panggil logout dulu untuk memastikan session lama benar-benar bersih di server info
                NewWa::logout(['token' => $id]);
                
                $json = NewWa::start(['token' => (string)$device->id, 'mode' => $mode ?? 'mode', 'readstory' => $device->read_story]);
                $device->update(['status' => 'OFFLINE']);
                return response()->json(json_decode($json, true) ?? ['status' => false, 'message' => 'Invalid response']);
            }
            return response()->json(json_decode($json, true) ?? ['status' => false, 'message' => 'Invalid response']);
        } else if ($request->logout_device == true) {

            $setting = Device::where('id', $id)->with('server')->first();
            $json = NewWa::logout(['token' => $id]);

            $res = json_decode($json);
            if ($res && $res->status == true) {
                $setting->status = 'OFFLINE';
                $setting->pic_url = null;
                $setting->save();
            } else {

                return response()->json(['error' => 'Invalid logout response'], 500);
            }
            return response()->json(json_decode($json, true) ?? ['status' => false, 'message' => 'Invalid response']);
        }
    }

    public function exceptNumber(Request $request, $id)
    {
        // return response()->json([$request->all()]);
        $device = Device::where('id', $id)->first();
        if (!$device) return response()->json(['error' => 'Device not found'], 404);

        $device->update([
            'except_number' => implode(',', $request->numbers)
        ]);

        return response()->json(['data' => $device, 'status' => 200]);
    }

    public function getCategories($id)
    {
        $device = Device::where('id', $id)->first();
        if (!$device) return response()->json(['error' => 'Device not found'], 404);

        $categories = DB::table('zu' . $device->user_id . '_contacts')
            ->select('category', DB::raw('count(*) as count'))
            ->groupBy('category')
            ->get();

        return response()->json($categories);
    }

    public function syncCategory(Request $request, $id)
    {
        $device = Device::where('id', $id)->first();
        if (!$device) return response()->json(['error' => 'Device not found'], 404);

        $numbers = DB::table('zu' . $device->user_id . '_contacts')
            ->where('category', $request->category)
            ->pluck('phone')
            ->toArray();

        $currentExcluded = $device->except_number ? explode(',', $device->except_number) : [];
        $combined = array_unique(array_merge($currentExcluded, $numbers));
        
        $device->update([
            'except_number' => implode(',', $combined)
        ]);

        return response()->json(['status' => 200, 'count' => count($numbers)]);
    }

    public function banContact(Request $request, $id)
    {
        $device = Device::where('id', $id)->first();
        if (!$device) return response()->json(['error' => 'Device not found'], 404);

        $currentExcluded = $device->except_number ? explode(',', $device->except_number) : [];
        if (!in_array($request->phone, $currentExcluded)) {
            $currentExcluded[] = $request->phone;
            $device->update([
                'except_number' => implode(',', $currentExcluded)
            ]);
        }

        return response()->json(['status' => 200]);
    }

    public function getGroups($id)
    {
        try {
            $json = NewWa::groupList(['token' => $id]);
            return response()->json(json_decode($json));
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function getGroupParticipants(Request $request, $id)
    {
        try {
            $gid = $request->gid;
            $json = NewWa::groupInfo(['token' => $id, 'gid' => $gid]);
            return response()->json(json_decode($json));
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }


    public function activate($id)
    {
        // dd($id);

        $setting = Device::findOrFail($id);
        $user = User::where('id', $setting->user_id)->first();
        $order = Order::where('email', $user->email)->first();

        $setting->update([
            'exp_status' => 1,
            'exp_date'   => now()->addMonth(intval($order->sewa))
        ]);

        return redirect()->route('device.index')
            ->with('success', 'Device berhasil diaktifkan');
    }

    public function updateAi(Request $request)
    {

        try {
            // Update data
            Device::where('id', $request->id)->update([
                'ai' => $request->ai
            ]);

            // Redirect ke halaman index setting-ai dengan pesan sukses
            return response()->json(['message' => 'Device berhasil diperbarui'], 200);
        } catch (\Exception $e) {
            // Redirect ke halaman index setting-ai dengan pesan error
            return response()->json(['message' => 'Gagal memperbarui Device. ' . $e->getMessage()], 500);
        }
    }

    public function updateGlobalAi(Request $request)
    {
        try {
            DB::beginTransaction();
            $isChecked = $request->ai == 1;

            // Update all devices AI status
            Device::where('user_id', Auth::id())->update([
                'ai' => $request->ai
            ]);

            // Cascading logic: If master AI is turned OFF, turn off sub-features too.
            // If master AI is turned ON, turn on sub-features for a full-ready state.
            Auth::user()->update([
                'ads_active' => $request->ai,
                'media_active' => $request->ai
            ]);

            DB::commit();
            
            $message = $isChecked ? 'Semua sistem AI diaktifkan' : 'Semua sistem AI dinonaktifkan';
            return response()->json(['message' => $message], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Gagal memperbarui Status AI. ' . $e->getMessage()], 500);
        }
    }

    public function updateGlobalMedia(Request $request)
    {
        try {
            DB::beginTransaction();
            Auth::user()->update([
                'media_active' => $request->active
            ]);

            // If sub-feature turned ON, Master AI must also be ON
            if ($request->active == 1) {
                Device::where('user_id', Auth::id())->update(['ai' => 1]);
            }

            DB::commit();
            return response()->json(['message' => 'Status Lihat Media berhasil diperbarui'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Gagal memperbarui Status Media.'], 500);
        }
    }

    public function updateGlobalAds(Request $request)
    {
        try {
            DB::beginTransaction();
            Auth::user()->update([
                'ads_active' => $request->active
            ]);

            // If sub-feature turned ON, Master AI must also be ON
            if ($request->active == 1) {
                Device::where('user_id', Auth::id())->update(['ai' => 1]);
            }

            DB::commit();
            return response()->json(['message' => 'Status Info Katalog berhasil diperbarui'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Gagal memperbarui Status Katalog.'], 500);
        }
    }

    public function updateStatusReply(Request $request, $id)
    {
        try {
            $device = Device::findOrFail($id);
            $device->update([
                'status_reply' => $request->status_reply
            ]);

            return response()->json(['message' => 'Auto-Reply Status berhasil diperbarui'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal memperbarui Auto-Reply Status. ' . $e->getMessage()], 500);
        }
    }

    public function updateReadStory(Request $request, $id)
    {
        try {
            $device = Device::findOrFail($id);
            $device->update([
                'read_story' => $request->read_story
            ]);

            return response()->json(['message' => 'Auto-Read Story berhasil diperbarui'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal memperbarui Auto-Read Story. ' . $e->getMessage()], 500);
        }
    }

    /**
     * Fetch display phone number from Meta Cloud API
     */
    private function getMetaPhoneDetails($phoneNumberId, $accessToken)
    {
        try {
            $response = Http::withToken($accessToken)
                ->get("https://graph.facebook.com/v21.0/{$phoneNumberId}");

            if ($response->successful()) {
                $data = $response->json();
                // Return cleaned phone number
                return str_replace(['+', ' ', '-'], '', $data['display_phone_number'] ?? null);
            }

            Log::error("Meta API Error for ID {$phoneNumberId}: " . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error("Meta API Exception: " . $e->getMessage());
            return null;
        }
    }
}
