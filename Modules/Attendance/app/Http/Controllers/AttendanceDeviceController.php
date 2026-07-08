<?php

namespace Modules\Attendance\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Attendance\Models\AttendanceDevice;
use Modules\Attendance\Models\AttendanceCommand;

class AttendanceDeviceController extends Controller
{
    /**
     * Tampilan Utama Manajemen Mesin ADMS
     */
    public function index()
    {
        $userId = auth()->id();
        $devices = AttendanceDevice::where('user_id', $userId)->orderBy('created_at', 'desc')->get();

        return Inertia::render('Attendance::Devices/Index', [
            'devices' => $devices,
        ]);
    }

    /**
     * Daftarkan Mesin ADMS Baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sn' => 'required|string|max:100', // Serial Number mesin
        ]);

        $userId = auth()->id();

        // Cek duplikasi SN di seluruh sistem (karena SN mesin harus unik global)
        $exists = AttendanceDevice::where('sn', $request->sn)->exists();
        if ($exists) {
            return redirect()->back()->withErrors(['sn' => 'Serial Number mesin sudah terdaftar di sistem.']);
        }

        AttendanceDevice::create([
            'user_id' => $userId,
            'name' => $request->name,
            'sn' => $request->sn,
        ]);

        return redirect()->back();
    }

    /**
     * Perbarui Informasi Mesin ADMS
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sn' => 'required|string|max:100',
        ]);

        $userId = auth()->id();
        $device = AttendanceDevice::where('user_id', $userId)->findOrFail($id);

        $exists = AttendanceDevice::where('sn', $request->sn)
            ->where('sn', '!=', $id)
            ->exists();
            
        if ($exists) {
            return redirect()->back()->withErrors(['sn' => 'Serial Number mesin sudah terdaftar di sistem.']);
        }

        $device->update([
            'name' => $request->name,
            'sn' => $request->sn,
        ]);

        return redirect()->back();
    }

    /**
     * Hapus Mesin ADMS
     */
    public function destroy($id)
    {
        $userId = auth()->id();
        $device = AttendanceDevice::where('user_id', $userId)->findOrFail($id);

        // Hapus juga perintah tertunda dari mesin ini
        AttendanceCommand::where('device_sn', $device->sn)->delete();

        $device->delete();

        return redirect()->back();
    }

    /**
     * Kirim ulang semua template sidik jari ke mesin tertentu (Re-sync)
     */
    public function resync($id)
    {
        $userId = auth()->id();
        $device = AttendanceDevice::where('user_id', $userId)->findOrFail($id);
        
        // Hapus semua antrean perintah pending untuk mesin ini terlebih dahulu agar bersih
        AttendanceCommand::where('device_sn', $device->sn)->where('return_code', 0)->delete();
        
        // Dapatkan semua karyawan merchant yang aktif
        $employees = \Modules\Attendance\Models\AttendanceEmployee::where('user_id', $userId)->get();
        
        $count = 0;
        foreach ($employees as $employee) {
            // 1. Kirim data user
            AttendanceCommand::create([
                'device_sn' => $device->sn,
                'user_id' => $userId,
                'command_content' => "DATA USER PIN={$employee->pin}|Name={$employee->name}|Pri=0|Pass=",
                'return_code' => 0,
            ]);
            $count++;
            
            // 2. Dapatkan sidik jari user jika ada
            $fingers = \Modules\Attendance\Models\AttendanceFinger::where('employee_id', $employee->id)->get();
            foreach ($fingers as $finger) {
                AttendanceCommand::create([
                    'device_sn' => $device->sn,
                    'user_id' => $userId,
                    'command_content' => "DATA FP PIN={$employee->pin}|FID={$finger->finger_id}|Size=1000|Tmp={$finger->template}",
                    'return_code' => 0,
                ]);
                $count++;
            }
        }

        return redirect()->back();
    }
}
