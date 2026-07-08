<?php
 
namespace Modules\Attendance\Http\Controllers;
 
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
use Modules\Attendance\Models\AttendanceSetting;
use Modules\Attendance\Models\AttendanceEmployee;
use Modules\Attendance\Models\AttendanceDevice;
use Modules\Attendance\Models\AttendanceCommand;
use Modules\Attendance\Models\AttendanceLog;
use Modules\Attendance\Models\AttendanceFinger;
use Modules\Attendance\Models\HrWorkPattern;
use Modules\Attendance\Models\HrShiftDefinition;
use Modules\Attendance\Models\HrEmployeeSchedule;
use Modules\Attendance\Models\HrLeaveRequest;
use Modules\Attendance\Models\HrOvertimeRequest;
use Modules\Attendance\Models\HrPayrollRun;
use Modules\Attendance\Models\HrPayrollDetail;
use Modules\Attendance\Models\HrSalaryGroup;
use App\Jobs\ProsesJob;
 
class AttendanceController extends Controller
{
    /**
     * Tampilan utama Dashboard Absensi Merchant (Inertia SPA)
     */
    public function index()
    {
        $userId = auth()->id();
        
        // Dapatkan data pendukung dashboard
        $settings = AttendanceSetting::firstOrCreate(['user_id' => $userId]);
        $employeesCount = AttendanceEmployee::where('user_id', $userId)->count();
        $devicesCount = AttendanceDevice::where('user_id', $userId)->count();
        
        $todayLogs = AttendanceLog::where('user_id', $userId)
            ->where('date', Carbon::today()->toDateString())
            ->with('employee')
            ->orderBy('updated_at', 'desc')
            ->get();

        // Ambil data detail karyawan dan mesin ADMS untuk tampilan tab terintegrasi
        $employees = AttendanceEmployee::where('user_id', $userId)
            ->orderBy('name', 'asc')
            ->get();

        $devices = AttendanceDevice::where('user_id', $userId)
            ->orderBy('name', 'asc')
            ->get();

        // Ambil data HR (Sprint 1)
        $workPatterns = HrWorkPattern::where('user_id', $userId)
            ->with('shifts')
            ->orderBy('name', 'asc')
            ->get();

        $leaveRequests = HrLeaveRequest::where('user_id', $userId)
            ->with('employee')
            ->orderBy('id', 'desc')
            ->get();

        $overtimeRequests = HrOvertimeRequest::where('user_id', $userId)
            ->with('employee')
            ->orderBy('id', 'desc')
            ->get();

        $employeeSchedules = HrEmployeeSchedule::where('user_id', $userId)
            ->with(['employee', 'shift'])
            ->get();
 
        $hrSettings = \Modules\Attendance\Models\HrSetting::firstOrCreate(['user_id' => $userId]);

        $salaryGroups = HrSalaryGroup::where('user_id', $userId)
            ->orderBy('name', 'asc')
            ->get();

        return Inertia::render('Attendance::Index', [
            'settings' => $settings,
            'hrSettings' => $hrSettings,
            'employeesCount' => $employeesCount,
            'devicesCount' => $devicesCount,
            'todayLogs' => $todayLogs,
            'employees' => $employees,
            'devices' => $devices,
            'workPatterns' => $workPatterns,
            'leaveRequests' => $leaveRequests,
            'overtimeRequests' => $overtimeRequests,
            'employeeSchedules' => $employeeSchedules,
            'salaryGroups' => $salaryGroups,
            'merchant' => auth()->user(),
        ]);
    }

    public function absensi()
    {
        $userId = auth()->id();
        
        $settings = AttendanceSetting::firstOrCreate(['user_id' => $userId]);
        $employeesCount = AttendanceEmployee::where('user_id', $userId)->count();
        $devicesCount = AttendanceDevice::where('user_id', $userId)->count();
        
        $todayLogs = AttendanceLog::where('user_id', $userId)
            ->where('date', Carbon::today()->toDateString())
            ->with('employee')
            ->orderBy('updated_at', 'desc')
            ->get();

        $employees = AttendanceEmployee::where('user_id', $userId)
            ->orderBy('name', 'asc')
            ->get();

        $devices = AttendanceDevice::where('user_id', $userId)
            ->orderBy('name', 'asc')
            ->get();

        $workPatterns = HrWorkPattern::where('user_id', $userId)
            ->with('shifts')
            ->orderBy('name', 'asc')
            ->get();

        $leaveRequests = HrLeaveRequest::where('user_id', $userId)
            ->with('employee')
            ->orderBy('id', 'desc')
            ->get();

        $overtimeRequests = HrOvertimeRequest::where('user_id', $userId)
            ->with('employee')
            ->orderBy('id', 'desc')
            ->get();

        $employeeSchedules = HrEmployeeSchedule::where('user_id', $userId)
            ->with(['employee', 'shift'])
            ->get();
 
        $hrSettings = \Modules\Attendance\Models\HrSetting::firstOrCreate(['user_id' => $userId]);

        $salaryGroups = HrSalaryGroup::where('user_id', $userId)
            ->orderBy('name', 'asc')
            ->get();

        $supervisors = \Modules\Attendance\Models\AttendanceSupervisor::where('merchant_id', $userId)
            ->orderBy('name', 'asc')
            ->get();

        return Inertia::render('Attendance::Absensi', [
            'settings' => $settings,
            'hrSettings' => $hrSettings,
            'employeesCount' => $employeesCount,
            'devicesCount' => $devicesCount,
            'todayLogs' => $todayLogs,
            'employees' => $employees,
            'devices' => $devices,
            'workPatterns' => $workPatterns,
            'leaveRequests' => $leaveRequests,
            'overtimeRequests' => $overtimeRequests,
            'employeeSchedules' => $employeeSchedules,
            'salaryGroups' => $salaryGroups,
            'merchant' => auth()->user(),
            'supervisors' => $supervisors,
        ]);
    }

    /**
     * Cache the active dynamic QR TOTP token for anti-proxy validation
     */
    public function update_qr_token(Request $request)
    {
        $userId = auth()->id();
        $token = $request->token;
        if ($token) {
            \Illuminate\Support\Facades\Cache::put("merchant_qr_token_{$userId}", $token, 300); // valid for 5 mins
            return response()->json(['status' => true]);
        }
        return response()->json(['status' => false], 400);
    }
 
    /**
     * Update pengaturan absensi & template WhatsApp merchant
     */
    public function update(Request $request, $id)
    {
        $userId = auth()->id();
        $settings = AttendanceSetting::firstOrCreate(['user_id' => $userId]);
        $hrSettings = \Modules\Attendance\Models\HrSetting::firstOrCreate(['user_id' => $userId]);
 
        $settings->update([
            'is_geofence_enabled' => (bool)$request->is_geofence_enabled,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'radius_meters' => $request->radius_meters,
            'wa_template_masuk' => $request->wa_template_masuk,
            'wa_template_masuk_telat' => $request->wa_template_masuk_telat,
            'wa_template_pulang' => $request->wa_template_pulang,
            'wa_route_to_parent' => (bool)$request->wa_route_to_parent,
            'qr_anti_proxy' => (bool)$request->qr_anti_proxy,
        ]);

        $hrSettings->update([
            'wa_template_slip' => $request->wa_template_slip,
            'pdf_theme_color' => $request->pdf_theme_color,
            'pdf_signature_name' => $request->pdf_signature_name,
            'pdf_footer_text' => $request->pdf_footer_text,
            'pdf_kop_surat' => $request->pdf_kop_surat,
            'pdf_show_components' => is_array($request->pdf_show_components) ? json_encode($request->pdf_show_components) : $request->pdf_show_components,
            'pdf_doc_prefix' => $request->pdf_doc_prefix,
            'bpjs_kes_pct' => $request->bpjs_kes_pct,
            'bpjs_tk_pct' => $request->bpjs_tk_pct,
            'nip_label' => $request->nip_label ?: 'NIP/NIK',
            'wa_blast_interval_min' => $request->wa_blast_interval_min !== null ? max(1, (int)$request->wa_blast_interval_min) : 30,
            'wa_blast_interval_max' => $request->wa_blast_interval_max !== null ? max(1, (int)$request->wa_blast_interval_max) : 60,
            'wa_blast_pause_batch' => $request->wa_blast_pause_batch !== null ? max(1, (int)$request->wa_blast_pause_batch) : 10,
            'wa_blast_pause_duration' => $request->wa_blast_pause_duration !== null ? max(1, (int)$request->wa_blast_pause_duration) : 120,
        ]);
 
        return redirect()->back();
    }

    public function uploadCompanyLogo(Request $request)
    {
        $request->validate([
            'company_logo' => 'required|image|mimes:jpeg,png,jpg,svg|max:2048',
        ]);

        $user = auth()->user();
        if ($request->hasFile('company_logo')) {
            $path = $request->file('company_logo')->store('company_logos', 'public');
            $user->company_logo = $path;
            $user->save();

            return response()->json([
                'success' => true,
                'path' => url('storage/' . $path)
            ]);
        }

        return response()->json(['success' => false], 400);
    }
 
    /**
     * Logika Absensi Berbasis GPS & Kamera Selfie (Web/Mobile App Merchant)

     */
    public function absen_store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:attendance_employees,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'image64' => 'nullable|string', // Foto selfie base64
        ]);
 
        $userId = auth()->id();
        $employee = AttendanceEmployee::where('user_id', $userId)->findOrFail($request->employee_id);
        $settings = AttendanceSetting::firstOrCreate(['user_id' => $userId]);
 
        // 1. Validasi Radius Geofencing (Haversine Formula)
        if ($settings->is_geofence_enabled && $settings->latitude && $settings->longitude) {
            $distance = $this->calculateDistance(
                $request->latitude,
                $request->longitude,
                $settings->latitude,
                $settings->longitude
            );
 
            if ($distance > $settings->radius_meters) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal! Lokasi Anda berjarak ' . round($distance) . 'm di luar radius absensi (' . $settings->radius_meters . 'm).'
                ], 400);
            }
        }
 
        // 2. Simpan Foto Selfie jika ada
        $photoPath = null;
        if ($request->image64) {
            $folderPath = public_path('uploads/attendance/' . $userId);
            if (!File::exists($folderPath)) {
                File::makeDirectory($folderPath, 0755, true, true);
            }
            $filename = 'selfie_' . $employee->id . '_' . time() . '.jpg';
            $imageParts = explode(";base64,", $request->image64);
            $imageTypeAux = explode("image/", $imageParts[0]);
            $imageBase64 = base64_decode($imageParts[1]);
            $file = $folderPath . '/' . $filename;
            File::put($file, $imageBase64);
            $photoPath = '/uploads/attendance/' . $userId . '/' . $filename;
        }
 
        // 2.5 Liveness Detection (Gemini Vision AI)
        if (isset($settings->is_liveness_enabled) && $settings->is_liveness_enabled && $request->image64) {
            $cost = 350;
            $user = auth()->user();
            if ($user->credit_balance < $cost) {
                return response()->json(['success' => false, 'message' => 'Saldo tidak mencukupi untuk fitur Liveness AI (Butuh Rp ' . number_format($cost, 0, ',', '.') . '). Silakan top up.'], 402);
            }
            
            $systemPrompt = "Anda adalah AI Vision Liveness Detection tingkat lanjut. Analisa foto ini dan tentukan apakah ini adalah foto wajah manusia asli langsung dari kamera, atau foto dari layar HP/kertas cetakan/foto palsu (spoofing). Kembalikan JSON murni dengan key 'is_live' (boolean) dan 'reason' (alasan mendetail mendeteksi pantulan/piksel/dsb). Jangan berikan teks lain.";
            $prompt = "Mohon periksa liveness dari foto selfie ini.";
            
            try {
                $geminiResponse = \App\Helpers\Gemini::generateContent($user->id, $systemPrompt, $prompt, $request->image64, $user->name);
                $contentStr = $geminiResponse['choices'][0]['message']['content'] ?? '';
                $contentStr = str_replace(['```json', '```'], '', $contentStr);
                $result = json_decode($contentStr, true);
                
                if (isset($result['is_live']) && $result['is_live'] === false) {
                    return response()->json(['success' => false, 'message' => 'Liveness AI mendeteksi foto tidak valid (kemungkinan palsu): ' . $result['reason']], 400);
                }
                
                \App\Models\AiTransaction::logAndDeduct($user->id, 'attendance_ai_liveness', $cost, 'AI Liveness Detection (Absensi)');
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => 'Gagal memproses Liveness AI: ' . $e->getMessage()], 500);
            }
        }

        // 3. Proses Log Kehadiran
        $date = Carbon::today()->toDateString();
        $time = Carbon::now()->toTimeString();
 
        $log = AttendanceLog::firstOrNew([
            'user_id' => $userId,
            'employee_id' => $employee->id,
            'date' => $date
        ]);
 
        // Tentukan apakah Absen Masuk atau Pulang berdasarkan jam (Absen masuk sebelum jam pulang kerja dibagi dua)
        $halfDayTime = date('H:i:s', (strtotime($settings->work_start_time) + strtotime($settings->work_end_time)) / 2);
        
        $type = 'masuk';
        if ($log->exists && $log->time_in) {
            $type = 'pulang';
        } elseif ($time > $halfDayTime) {
            $type = 'pulang';
        }
 
        if ($type === 'masuk') {
            $log->time_in = $time;
            $log->location_in = $request->latitude . ',' . $request->longitude;
            $log->photo_in = $photoPath;
 
            // Hitung Keterlambatan
            $lateSeconds = max(0, strtotime($time) - strtotime($settings->work_start_time));
            $lateMinutes = ceil($lateSeconds / 60);
 
            if ($lateMinutes > $settings->late_tolerance_minutes) {
                $log->status_in = 'Telat';
                $log->late_minutes_in = $lateMinutes;
                $log->late_string_in = $lateMinutes . ' menit';
            } else {
                $log->status_in = 'Masuk';
                $log->late_minutes_in = 0;
                $log->late_string_in = 'Tidak';
            }
        } else {
            $log->time_out = $time;
            $log->location_out = $request->latitude . ',' . $request->longitude;
            $log->photo_out = $photoPath;
 
            // Cek Pulang Cepat
            if ($time < $settings->work_end_time) {
                $earlySeconds = max(0, strtotime($settings->work_end_time) - strtotime($time));
                $earlyMinutes = ceil($earlySeconds / 60);
                $log->status_out = 'Pulang Cepat';
                $log->late_minutes_out = $earlyMinutes;
                $log->late_string_out = 'Mendahului ' . $earlyMinutes . ' menit';
            } else {
                $log->status_out = 'Pulang';
                $log->late_minutes_out = 0;
                $log->late_string_out = 'Tidak';
                
                // Hitung Lembur (Overtime)
                if ($time > $settings->work_end_time) {
                    $overtimeSeconds = strtotime($time) - strtotime($settings->work_end_time);
                    $overtimeMinutes = floor($overtimeSeconds / 60);
                    $log->overtime_minutes = $overtimeMinutes;
                }
            }
        }
 
        $log->save();
 
        // 4. Kirim Notifikasi WhatsApp Multi-Tenant
        $this->presenceSuccessfully($employee, $log, $type);
 
        return response()->json([
            'success' => true,
            'message' => 'Absensi ' . ucfirst($type) . ' berhasil dicatat!',
            'data' => $log
        ]);
    }
 
    /**
     * Jalur API ADMS: Menerima Log Absensi dari Mesin Sidik Jari Fisik
     */
    public function attendance_adms(Request $request)
    {
        $deviceSn = $request->mesinSN;
        $device = AttendanceDevice::where('sn', $deviceSn)->first();
 
        if (!$device) {
            return response()->json([
                'status' => false,
                'message' => 'Mesin tidak terdaftar di sistem AiWhat'
            ], 403);
        }
 
        // Update waktu aktivitas mesin terakhir
        $device->update(['last_activity' => now()]);
        
        $merchantUserId = $device->user_id;
        $settings = AttendanceSetting::firstOrCreate(['user_id' => $merchantUserId]);
 
        $attLogs = $request->attLog ?? [];
        $successCount = 0;
        $duplicateCount = 0;
        $failedLogs = [];
 
        foreach ($attLogs as $logItem) {
            if (empty($logItem['pin'])) {
                continue;
            }
 
            // Cari data karyawan terisolasi dalam ruang lingkup merchant ini
            $employee = AttendanceEmployee::where('user_id', $merchantUserId)
                ->where('pin', $logItem['pin'])
                ->first();
 
            if (!$employee) {
                $failedLogs[] = [
                    'pin' => $logItem['pin'],
                    'message' => 'Karyawan/Siswa dengan PIN ini tidak terdaftar'
                ];
                continue;
            }
 
            $time = Carbon::parse($logItem['time']);
            $date = $time->toDateString();
            $checkTime = $time->toTimeString();
 
            // Cek apakah sudah ada log kehadiran hari itu
            $log = AttendanceLog::firstOrNew([
                'user_id' => $merchantUserId,
                'employee_id' => $employee->id,
                'date' => $date
            ]);
 
            // Logika toggling Check-in / Check-out berbasis jam kerja merchant
            $halfDayTime = date('H:i:s', (strtotime($settings->work_start_time) + strtotime($settings->work_end_time)) / 2);
            $type = ($checkTime > $halfDayTime) ? 'pulang' : 'masuk';
 
            $isDuplicate = false;
 
            if ($type === 'masuk') {
                if ($log->time_in !== null) {
                    $isDuplicate = true;
                } else {
                    $log->time_in = $checkTime;
                    $log->location_in = 'Mesin SN:' . $deviceSn;
 
                    $lateSeconds = max(0, strtotime($checkTime) - strtotime($settings->work_start_time));
                    $lateMinutes = ceil($lateSeconds / 60);
 
                    if ($lateMinutes > $settings->late_tolerance_minutes) {
                        $log->status_in = 'Telat';
                        $log->late_minutes_in = $lateMinutes;
                        $log->late_string_in = $lateMinutes . ' menit';
                    } else {
                        $log->status_in = 'Masuk';
                        $log->late_minutes_in = 0;
                        $log->late_string_in = 'Tidak';
                    }
                }
            } else {
                if ($log->time_out !== null) {
                    $isDuplicate = true;
                } else {
                    $log->time_out = $checkTime;
                    $log->location_out = 'Mesin SN:' . $deviceSn;
 
                    if ($checkTime < $settings->work_end_time) {
                        $earlySeconds = max(0, strtotime($settings->work_end_time) - strtotime($checkTime));
                        $earlyMinutes = ceil($earlySeconds / 60);
                        $log->status_out = 'Pulang Cepat';
                        $log->late_minutes_out = $earlyMinutes;
                        $log->late_string_out = 'Mendahului ' . $earlyMinutes . ' menit';
                    } else {
                        $log->status_out = 'Pulang';
                        $log->late_minutes_out = 0;
                        $log->late_string_out = 'Tidak';
                        
                        // Hitung Lembur (Overtime)
                        if ($checkTime > $settings->work_end_time) {
                            $overtimeSeconds = strtotime($checkTime) - strtotime($settings->work_end_time);
                            $overtimeMinutes = floor($overtimeSeconds / 60);
                            $log->overtime_minutes = $overtimeMinutes;
                        }
                    }
                }
            }
 
            if ($isDuplicate) {
                $duplicateCount++;
                continue;
            }
 
            $log->save();
            $successCount++;
 
            // Kirim notifikasi WA
            $this->presenceSuccessfully($employee, $log, $type, $device);
        }
 
        return response()->json([
            'status' => true,
            'message' => 'Sinkronisasi ADMS Berhasil',
            'success_count' => $successCount,
            'duplicate_count' => $duplicateCount,
            'failed_logs' => $failedLogs
        ]);
    }
 
    /**
     * Jalur API ADMS: Menerima Template Sidik Jari baru dari mesin
     */
    public function update_finger_adms(Request $request)
    {
        $deviceSn = $request->mesinSN;
        $device = AttendanceDevice::where('sn', $deviceSn)->first();
 
        if (!$device) {
            return response()->json(['status' => false, 'message' => 'Mesin tidak terdaftar'], 403);
        }
 
        $merchantUserId = $device->user_id;
        $employee = AttendanceEmployee::where('user_id', $merchantUserId)
            ->where('pin', $request->PIN)
            ->first();
 
        if (!$employee) {
            return response()->json(['status' => false, 'message' => 'User tidak terdaftar'], 404);
        }
 
        // Update atau buat template fingerprint baru
        AttendanceFinger::updateOrCreate(
            ['employee_id' => $employee->id, 'finger_id' => $request->FID],
            ['template' => $request->TMP]
        );
 
        // Tambahkan perintah sinkronisasi ke mesin lain milik merchant yang sama
        $otherDevices = AttendanceDevice::where('user_id', $merchantUserId)
            ->where('sn', '<>', $deviceSn)
            ->get();
 
        foreach ($otherDevices as $otherDev) {
            AttendanceCommand::create([
                'device_sn' => $otherDev->sn,
                'user_id' => $merchantUserId,
                'command_content' => "DATA FP PIN={$request->PIN}\tFID={$request->FID}\tSize={$request->Size}\tValid={$request->Valid}\tTMP={$request->TMP}",
                'commit_time' => now()
            ]);
        }
 
        return response()->json([
            'status' => true,
            'message' => 'Fingerprint biometrik berhasil diperbarui dan disebarkan ke jaringan mesin merchant.'
        ]);
    }
 
    /**
     * Jalur API ADMS: Menerima Template Wajah baru dari mesin
     */
    public function update_face_adms(Request $request)
    {
        Log::info("ADMS Face Enrollment Pushed", $request->all());
        return response()->json([
            'status' => false,
            'message' => 'Biometrik Face Recognition saat ini sedang dalam pengembangan internal.'
        ], 501);
    }
 
    /**
     * Pengiriman Notifikasi WhatsApp Otomatis yang Terisolasi per Merchant (Anti-Leak)
     */
    protected function presenceSuccessfully($employee, $log, $type, $device = null)
    {
        $merchantUserId = $employee->user_id;
        $settings = AttendanceSetting::firstOrCreate(['user_id' => $merchantUserId]);
 
        // 1. Tentukan nomor tujuan pengiriman berdasarkan pengaturan rute notifikasi
        if ($settings->wa_route_to_parent && !empty($employee->parent_phone)) {
            $phone = $employee->parent_phone;
        } else {
            $phone = $employee->phone;
        }
        
        if (!$phone) {
            return false; // Tidak ada nomor tujuan
        }
 
        // Format nomor agar sesuai dengan standar
        $phone = \App\Helpers\MyFunction::phone_format($phone);
 
        // 2. Cek template Copywriting kustom merchant dari tabel settings
        $isLate = false;
        if ($type === 'masuk') {
            $isLate = $log->status_in === 'Telat';
            $timeString = $log->time_in;
            $lateString = $log->late_string_in;
            
            $copywriting = $isLate ? $settings->wa_template_masuk_telat : $settings->wa_template_masuk;
        } else {
            $isLate = $log->status_out === 'Pulang Cepat';
            $timeString = $log->time_out;
            $lateString = $log->late_string_out;
            
            $copywriting = $isLate ? $settings->wa_template_pulang_telat : $settings->wa_template_pulang;
        }
 
        // Fallback ke template default yang profesional jika template kustom merchant kosong
        if (empty($copywriting)) {
            if ($type === 'masuk') {
                $copywriting = $isLate 
                    ? "📢 *INFO ABSENSI*\n\nHalo, *[nama]* hadir terlambat pada pukul *[waktu]* hari ini.\nDetail keterlambatan: *[telat]*.\nSemoga besok bisa lebih tepat waktu!"
                    : "✅ *INFO ABSENSI*\n\nHalo, *[nama]* telah melakukan absensi MASUK pada pukul *[waktu]* dalam keadaan aman dan tertib.";
            } else {
                $copywriting = $isLate
                    ? "⚠️ *INFO ABSENSI*\n\nHalo, *[nama]* telah melakukan absensi PULANG LEBIH AWAL pada pukul *[waktu]*.\nKeterangan: *[telat]*."
                    : "👋 *INFO ABSENSI*\n\nHalo, *[nama]* telah melakukan absensi PULANG dengan tertib pada pukul *[waktu]*.\nHati-hati di jalan dan selamat beristirahat!";
            }
        }
 
        // 3. Parsing placeholders template
        $placeholders = [
            '[nama]' => $employee->name,
            '[waktu]' => $timeString,
            '[telat]' => $lateString,
            '[tanggal]' => $log->date,
            '[divisi]' => $employee->department_or_class ?: 'Umum',
            '[posisi]' => $employee->position ?: 'Staf',
        ];
 
        $message = str_replace(array_keys($placeholders), array_values($placeholders), $copywriting);
 
        // 4. Dapatkan Device WhatsApp blast milik Merchant (SANGAT AMAN, TIDAK BOLEH BOCOR)
        $deviceId = null;
        if ($device) {
            $deviceId = $device->notif_device_id;
        }
 
        // Fallback ke device WhatsApp pertama milik merchant
        if (!$deviceId) {
            $deviceId = DB::table('devices')
                ->where('user_id', $merchantUserId)
                ->first()->id ?? null;
        }
 
        if (!$deviceId) {
            Log::alert("Gagal kirim notifikasi absensi WA: merchant {$merchantUserId} tidak memiliki device WhatsApp yang terhubung.");
            return false;
        }
 
        try {
            // 5. Masukkan ke Antrean WhatsApp Utama AiWhat
            $antrianId = DB::table('antrians')->insertGetId([
                'user_id' => $merchantUserId,
                'device_id' => $deviceId,
                'phone' => $phone,
                'message' => $message,
                'status' => 1, // Pending/Processing
                'sending_mode' => 'cloud',
                'created_at' => now(),
                'processed_at' => now(),
            ]);
 
            // 6. Jalankan dispatch instan agar pesan terkirim dalam waktu 1 detik
            ProsesJob::dispatch($deviceId)->onQueue('whatsapp-messages');
            
            return true;
        } catch (\Throwable $th) {
            Log::error("Absen WA Notif Error: " . $th->getMessage());
            return false;
        }
    }
 
    /**
     * Fungsi Bantu: Menghitung jarak bumi presisi (Haversine Formula) dalam meter
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // Radius bumi dalam satuan meter
        
        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lon2);
        
        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;
        
        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));
            
        return $angle * $earthRadius;
    }

    /**
     * Tampilan Absensi Publik untuk Karyawan (Tanpa Login / Scan GPS & Selfie)
     */
    public function tap_view(Request $request)
    {
        $merchantId = $request->merchant_id;
        if (!$merchantId) {
            return abort(404, 'Merchant ID tidak ditemukan atau tidak valid.');
        }

        // Dapatkan data geofencing
        $settings = AttendanceSetting::where('user_id', $merchantId)->first();
        if (!$settings) {
            return abort(404, 'Pengaturan absensi merchant belum dikonfigurasi.');
        }

        // 🚨 POINT 4: Anti-Proxy QR (TOTP) Validation
        if ($settings->qr_anti_proxy) {
            $urlToken = $request->token;
            $cachedToken = \Illuminate\Support\Facades\Cache::get("merchant_qr_token_{$merchantId}");
            
            if (!$urlToken || !$cachedToken || $urlToken !== $cachedToken) {
                return abort(403, 'Tautan/QR Code Absensi telah kedaluwarsa atau tidak valid (Anti-Proxy). Silakan scan ulang QR Code terbaru.');
            }
        }

        // Dapatkan semua karyawan merchant
        $employees = AttendanceEmployee::where('user_id', $merchantId)
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'pin', 'department_or_class', 'face_descriptor']);

        return Inertia::render('Attendance::TapAbsen', [
            'merchantId' => (int)$merchantId,
            'settings' => $settings,
            'employees' => $employees,
        ]);
    }

    /**
     * Simpan Absensi Publik (Dari Halaman Mobile HP Karyawan)
     */
    public function absen_public_store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:attendance_employees,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'image64' => 'nullable|string', // Foto selfie base64
            'token' => 'nullable|string',
        ]);

        // Dapatkan data karyawan dan merchant owner-nya
        $employee = AttendanceEmployee::findOrFail($request->employee_id);
        $userId = $employee->user_id; // Gunakan owner ID dari karyawan
        
        $settings = AttendanceSetting::firstOrCreate(['user_id' => $userId]);

        // 🚨 POINT 4: Anti-Proxy QR (TOTP) Validation for Submission
        if ($settings->qr_anti_proxy) {
            $urlToken = $request->token;
            $cachedToken = \Illuminate\Support\Facades\Cache::get("merchant_qr_token_{$userId}");
            
            if (!$urlToken || !$cachedToken || $urlToken !== $cachedToken) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal! QR Code Absensi telah kedaluwarsa atau tidak valid (Anti-Proxy). Silakan scan ulang QR Code yang tampil di layar merchant.'
                ], 403);
            }
        }

        // 1. Validasi Radius Geofencing (Haversine Formula)
        if ($settings->is_geofence_enabled && $settings->latitude && $settings->longitude) {
            $distance = $this->calculateDistance(
                $request->latitude,
                $request->longitude,
                $settings->latitude,
                $settings->longitude
            );

            if ($distance > $settings->radius_meters) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal! Lokasi Anda berjarak ' . round($distance) . 'm di luar radius absensi (' . $settings->radius_meters . 'm).'
                ], 400);
            }
        }

        // 2. Simpan Foto Selfie jika ada
        $photoPath = null;
        if ($request->image64) {
            $folderPath = public_path('uploads/attendance/' . $userId);
            if (!File::exists($folderPath)) {
                File::makeDirectory($folderPath, 0755, true, true);
            }
            $filename = 'selfie_' . $employee->id . '_' . time() . '.jpg';
            $imageParts = explode(";base64,", $request->image64);
            $imageTypeAux = explode("image/", $imageParts[0]);
            $imageBase64 = base64_decode($imageParts[1]);
            $file = $folderPath . '/' . $filename;
            File::put($file, $imageBase64);
            $photoPath = '/uploads/attendance/' . $userId . '/' . $filename;
        }

        // 3. Proses Log Kehadiran
        $date = Carbon::today()->toDateString();
        $time = Carbon::now()->toTimeString();

        $log = AttendanceLog::firstOrNew([
            'user_id' => $userId,
            'employee_id' => $employee->id,
            'date' => $date
        ]);

        // Tentukan Absen Masuk atau Pulang
        $halfDayTime = date('H:i:s', (strtotime($settings->work_start_time) + strtotime($settings->work_end_time)) / 2);
        
        $type = 'masuk';
        if ($log->exists && $log->time_in) {
            $type = 'pulang';
        } elseif ($time > $halfDayTime) {
            $type = 'pulang';
        }

        if ($type === 'masuk') {
            $log->time_in = $time;
            $log->location_in = $request->latitude . ',' . $request->longitude;
            $log->photo_in = $photoPath;

            // Hitung Keterlambatan
            $lateSeconds = max(0, strtotime($time) - strtotime($settings->work_start_time));
            $lateMinutes = ceil($lateSeconds / 60);

            if ($lateMinutes > $settings->late_tolerance_minutes) {
                $log->status_in = 'Telat';
                $log->late_minutes_in = $lateMinutes;
                $log->late_string_in = $lateMinutes . ' menit';
            } else {
                $log->status_in = 'Masuk';
                $log->late_minutes_in = 0;
                $log->late_string_in = 'Tidak';
            }
        } else {
            $log->time_out = $time;
            $log->location_out = $request->latitude . ',' . $request->longitude;
            $log->photo_out = $photoPath;

            // Cek Pulang Cepat
            if ($time < $settings->work_end_time) {
                $earlySeconds = max(0, strtotime($settings->work_end_time) - strtotime($time));
                $earlyMinutes = ceil($earlySeconds / 60);
                $log->status_out = 'Pulang Cepat';
                $log->late_minutes_out = $earlyMinutes;
                $log->late_string_out = 'Mendahului ' . $earlyMinutes . ' menit';
            } else {
                $log->status_out = 'Pulang';
                $log->late_minutes_out = 0;
                $log->late_string_out = 'Tidak';
                
                // Hitung Lembur (Overtime)
                if ($time > $settings->work_end_time) {
                    $overtimeSeconds = strtotime($time) - strtotime($settings->work_end_time);
                    $overtimeMinutes = floor($overtimeSeconds / 60);
                    $log->overtime_minutes = $overtimeMinutes;
                }
            }
        }

        $log->save();

        // 4. Kirim Notifikasi WhatsApp Multi-Tenant secara otomatis
        $this->presenceSuccessfully($employee, $log, $type);

        return response()->json([
            'success' => true,
            'message' => 'Absensi ' . ucfirst($type) . ' berhasil dicatat!',
            'data' => $log
        ]);
    }

    public function storePattern(Request $request)
    {
        $userId = auth()->id();
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:fixed,rotating,flexible',
            'shifts' => 'required|array',
            'shifts.*.shift_code' => 'required|string',
            'shifts.*.name' => 'required|string',
            'shifts.*.start_time' => 'required',
            'shifts.*.end_time' => 'required',
        ]);

        DB::transaction(function () use ($userId, $request) {
            $pattern = HrWorkPattern::create([
                'user_id' => $userId,
                'name' => $request->name,
                'type' => $request->type,
                'description' => $request->description,
            ]);

            foreach ($request->shifts as $s) {
                HrShiftDefinition::create([
                    'pattern_id' => $pattern->id,
                    'shift_code' => $s['shift_code'],
                    'name' => $s['name'],
                    'start_time' => $s['start_time'],
                    'end_time' => $s['end_time'],
                    'late_tolerance_minutes' => $s['late_tolerance_minutes'] ?? 15,
                    'early_leave_tolerance_minutes' => $s['early_leave_tolerance_minutes'] ?? 15,
                    'is_cross_midnight' => $s['is_cross_midnight'] ?? false,
                ]);
            }
        });

        return redirect()->back();
    }

    public function destroyPattern($id)
    {
        $userId = auth()->id();
        $pattern = HrWorkPattern::where('user_id', $userId)->findOrFail($id);
        $pattern->delete();

        return redirect()->back();
    }

    public function assignPattern(Request $request)
    {
        $userId = auth()->id();
        $request->validate([
            'employee_id' => 'required|exists:attendance_employees,id',
            'pattern_id' => 'required|exists:hr_work_patterns,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $employee = AttendanceEmployee::where('user_id', $userId)->findOrFail($request->employee_id);
        $pattern = HrWorkPattern::where('user_id', $userId)->with('shifts')->findOrFail($request->pattern_id);

        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);

        DB::transaction(function () use ($userId, $employee, $pattern, $start, $end) {
            $shifts = $pattern->shifts;
            if ($shifts->isEmpty()) {
                return;
            }

            $current = $start->copy();
            $index = 0;

            while ($current->lte($end)) {
                if ($pattern->type === 'fixed') {
                    $dayOfWeek = $current->dayOfWeek;
                    if ($dayOfWeek === Carbon::SUNDAY || $dayOfWeek === Carbon::SATURDAY) {
                        HrEmployeeSchedule::updateOrCreate(
                            ['employee_id' => $employee->id, 'date' => $current->toDateString()],
                            [
                                'user_id' => $userId,
                                'shift_id' => null,
                                'is_day_off' => true,
                                'day_off_type' => 'weekend',
                            ]
                        );
                    } else {
                        HrEmployeeSchedule::updateOrCreate(
                            ['employee_id' => $employee->id, 'date' => $current->toDateString()],
                            [
                                'user_id' => $userId,
                                'shift_id' => $shifts[0]->id,
                                'is_day_off' => false,
                            ]
                        );
                    }
                } elseif ($pattern->type === 'rotating') {
                    $shiftCount = $shifts->count();
                    $mod = $index % ($shiftCount + 1);

                    if ($mod < $shiftCount) {
                        HrEmployeeSchedule::updateOrCreate(
                            ['employee_id' => $employee->id, 'date' => $current->toDateString()],
                            [
                                'user_id' => $userId,
                                'shift_id' => $shifts[$mod]->id,
                                'is_day_off' => false,
                            ]
                        );
                    } else {
                        HrEmployeeSchedule::updateOrCreate(
                            ['employee_id' => $employee->id, 'date' => $current->toDateString()],
                            [
                                'user_id' => $userId,
                                'shift_id' => null,
                                'is_day_off' => true,
                                'day_off_type' => 'rotating_off',
                            ]
                        );
                    }
                    $index++;
                } else {
                    HrEmployeeSchedule::updateOrCreate(
                        ['employee_id' => $employee->id, 'date' => $current->toDateString()],
                        [
                            'user_id' => $userId,
                            'shift_id' => $shifts[0]->id,
                            'is_day_off' => false,
                        ]
                    );
                }

                $current->addDay();
            }
        });

        return redirect()->back();
    }

    public function storeLeave(Request $request)
    {
        $userId = auth()->id();
        $request->validate([
            'employee_id' => 'required|exists:attendance_employees,id',
            'leave_type'  => 'required|string',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'reason'      => 'required|string',
            'attachment'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $employee = AttendanceEmployee::where('user_id', $userId)->findOrFail($request->employee_id);
        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
        $totalDays = $start->diffInDays($end) + 1;

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('leave-attachments/' . $userId, 'public');
        }

        HrLeaveRequest::create([
            'user_id'         => $userId,
            'employee_id'     => $employee->id,
            'leave_type'      => $request->leave_type,
            'start_date'      => $request->start_date,
            'end_date'        => $request->end_date,
            'total_days'      => $totalDays,
            'reason'          => $request->reason,
            'attachment_path' => $attachmentPath,
            'status'          => 'pending',
        ]);

        return response()->json(['success' => true]);
    }

    public function approveLeave($id)
    {
        $userId = auth()->id();
        $leave = HrLeaveRequest::where('user_id', $userId)->findOrFail($id);
        
        DB::transaction(function () use ($userId, $leave) {
            $leave->update([
                'status' => 'approved',
                'approved_by' => $userId,
            ]);

            $start = Carbon::parse($leave->start_date);
            $end = Carbon::parse($leave->end_date);
            $current = $start->copy();

            while ($current->lte($end)) {
                HrEmployeeSchedule::updateOrCreate(
                    ['employee_id' => $leave->employee_id, 'date' => $current->toDateString()],
                    [
                        'user_id' => $userId,
                        'shift_id' => null,
                        'is_day_off' => true,
                        'day_off_type' => 'leave',
                        'notes' => $leave->leave_type . ': ' . $leave->reason,
                    ]
                );
                $current->addDay();
            }
        });

        return redirect()->back();
    }

    public function rejectLeave($id)
    {
        $userId = auth()->id();
        $leave = HrLeaveRequest::where('user_id', $userId)->findOrFail($id);
        $leave->update([
            'status' => 'rejected',
            'approved_by' => $userId,
        ]);

        return redirect()->back();
    }

    public function storeOvertime(Request $request)
    {
        $userId = auth()->id();
        $request->validate([
            'employee_id' => 'required|exists:attendance_employees,id',
            'date' => 'required|date',
            'expected_start' => 'required',
            'expected_end' => 'required',
            'reason' => 'nullable|string',
        ]);

        $employee = AttendanceEmployee::where('user_id', $userId)->findOrFail($request->employee_id);

        HrOvertimeRequest::updateOrCreate(
            ['employee_id' => $employee->id, 'date' => $request->date],
            [
                'user_id' => $userId,
                'expected_start' => $request->expected_start,
                'expected_end' => $request->expected_end,
                'reason' => $request->reason,
                'status' => $request->mode === 'order' ? 'Disetujui' : 'pending',
            ]
        );

        return redirect()->back();
    }

    public function approveOvertime($id)
    {
        $userId = auth()->id();
        $overtime = HrOvertimeRequest::where('user_id', $userId)->findOrFail($id);
        $overtime->update([
            'status' => 'approved',
            'approved_by' => $userId,
        ]);

        return redirect()->back();
    }

    public function rejectOvertime($id)
    {
        $userId = auth()->id();
        $overtime = HrOvertimeRequest::where('user_id', $userId)->findOrFail($id);
        $overtime->update([
            'status' => 'rejected',
            'approved_by' => $userId,
        ]);

        return redirect()->back();
    }

    public function updateScheduleCell(Request $request)
    {
        $userId = auth()->id();
        $request->validate([
            'employee_id' => 'required|exists:attendance_employees,id',
            'date' => 'required|date',
            'shift_id' => 'nullable',
            'is_day_off' => 'required|boolean',
            'day_off_type' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $employee = AttendanceEmployee::where('user_id', $userId)->findOrFail($request->employee_id);

        HrEmployeeSchedule::updateOrCreate(
            ['employee_id' => $employee->id, 'date' => $request->date],
            [
                'user_id' => $userId,
                'shift_id' => $request->shift_id ?: null,
                'is_day_off' => $request->is_day_off,
                'day_off_type' => $request->day_off_type,
                'notes' => $request->notes,
            ]
        );

        return response()->json(['success' => true]);
    }

    // ===================================================================
    // SPRINT 2: PAYROLL ENGINE
    // ===================================================================

    /**
     * Simpan pengaturan tarif upah & denda ke attendance_settings
     */
    public function savePayrollSettings(Request $request)
    {
        $userId = auth()->id();
        $settings = AttendanceSetting::firstOrCreate(['user_id' => $userId]);

        $settings->update([
            'daily_rate'               => $request->daily_rate ?? 150000,
            'overtime_rate'            => $request->overtime_rate ?? 25000,
            'late_penalty_per_minute'  => $request->late_penalty_per_minute ?? 1000,
            'absence_penalty_per_day'  => $request->absence_penalty_per_day ?? 100000,
            'bpjs_kesehatan_active'    => (bool)($request->bpjs_kesehatan_active ?? true),
            'bpjs_ketenagakerjaan_active' => (bool)($request->bpjs_ketenagakerjaan_active ?? true),
        ]);

        return response()->json(['success' => true, 'message' => 'Pengaturan payroll berhasil disimpan.']);
    }

    /**
     * Jalankan proses penggajian bulanan (Run Payroll) untuk semua karyawan
     * dan simpan hasilnya ke hr_payroll_runs & hr_payroll_details
     */
    public function runPayroll(Request $request)
    {
        $userId = auth()->id();
        $settings = AttendanceSetting::firstOrCreate(['user_id' => $userId]);
        $periodStart = $request->period_start ?? Carbon::now()->startOfMonth()->toDateString();
        $periodEnd   = $request->period_end   ?? Carbon::now()->endOfMonth()->toDateString();

        $payrollRun = \Modules\Attendance\Models\HrPayrollRun::create([
            'user_id'      => $userId,
            'period_start' => $periodStart,
            'period_end'   => $periodEnd,
            'status'       => 'processed',
        ]);

        $employees = AttendanceEmployee::where('user_id', $userId)->get();
        $totalDisbursed = 0;

        foreach ($employees as $emp) {
            // Hitung hari hadir dari log absensi riil
            $presentDays = AttendanceLog::where('user_id', $userId)
                ->where('employee_id', $emp->id)
                ->whereBetween('date', [$periodStart, $periodEnd])
                ->whereNotNull('time_in')
                ->count();

            // Hitung total menit terlambat
            $totalLateMinutes = (int) AttendanceLog::where('user_id', $userId)
                ->where('employee_id', $emp->id)
                ->whereBetween('date', [$periodStart, $periodEnd])
                ->sum('late_minutes_in');

            // Hitung total lembur yang disetujui (dalam menit)
            $totalOvertimeMinutes = (int) HrOvertimeRequest::where('user_id', $userId)
                ->where('employee_id', $emp->id)
                ->where('status', 'approved')
                ->whereBetween('date', [$periodStart, $periodEnd])
                ->sum('actual_minutes');

            // Hitung hari cuti yang disetujui
            $leaveDays = HrLeaveRequest::where('user_id', $userId)
                ->where('employee_id', $emp->id)
                ->where('status', 'approved')
                ->whereBetween('start_date', [$periodStart, $periodEnd])
                ->sum('total_days');

            // Hitung hari jadwal kerja (hari aktif dari roster)
            $scheduledDays = \Modules\Attendance\Models\HrEmployeeSchedule::where('user_id', $userId)
                ->where('employee_id', $emp->id)
                ->whereBetween('date', [$periodStart, $periodEnd])
                ->where('is_day_off', false)
                ->count();

            $absenceDays = max(0, $scheduledDays - $presentDays - $leaveDays);

            // Hitung komponen gaji — prioritas: salary group > global settings
            $group = $emp->salary_group_id ? HrSalaryGroup::find($emp->salary_group_id) : null;
            $salaryType = $group->salary_type ?? 'daily';
            $baseSalary = $emp->basic_salary_override ?? $group->base_salary ?? $settings->daily_rate ?? 150000;
            $overtimeRate = $group->overtime_rate ?? $settings->overtime_rate ?? 25000;
            $latePenalty = $group->late_penalty ?? $settings->late_penalty_per_minute ?? 1000;
            $absencePenalty = $group->absence_penalty ?? $settings->absence_penalty_per_day ?? 100000;
            $leaveDailyPay = $group->leave_daily_pay ?? 0;

            // Kalkulasi gaji pokok berdasarkan tipe
            if ($salaryType === 'monthly') {
                $basicSalary = $baseSalary; // Gaji tetap per bulan
            } elseif ($salaryType === 'weekly') {
                $workDaysPerWeek = $group->working_days_per_week ?? 6;
                $basicSalary = ceil($presentDays / $workDaysPerWeek) * $baseSalary;
            } else {
                $basicSalary = $presentDays * $baseSalary; // Harian
            }

            // Tambahkan upah cuti/izin
            $basicSalary += $leaveDays * $leaveDailyPay;

            $overtimePay = ($totalOvertimeMinutes / 60) * $overtimeRate;
            $lateDeduction = $totalLateMinutes * $latePenalty;

            // Potongan mangkir berdasarkan mode
            if ($salaryType === 'monthly' && $group && $group->absence_mode === 'proportional') {
                $workDaysPerMonth = $group->working_days_per_month ?? 22;
                $absenceDeduction = $absenceDays * ($baseSalary / $workDaysPerMonth);
            } else {
                $absenceDeduction = $absenceDays * $absencePenalty;
            }

            // BPJS Kesehatan (1% karyawan dari gaji pokok)
            $bpjsKesehatan = ($settings->bpjs_kesehatan_active) ? $basicSalary * 0.01 : 0;
            // BPJS Ketenagakerjaan (2% karyawan dari gaji pokok)
            $bpjsKetenagakerjaan = ($settings->bpjs_ketenagakerjaan_active) ? $basicSalary * 0.02 : 0;
            $totalBpjs = round($bpjsKesehatan + $bpjsKetenagakerjaan);

            // PPh 21 sederhana (5% dari penghasilan kena pajak, berlaku jika > PTKP Rp4.5jt/bulan)
            $grossMonthly = $basicSalary + $overtimePay;
            $ptkp = 4500000;
            $pph21 = $grossMonthly > $ptkp ? round(($grossMonthly - $ptkp) * 0.05) : 0;

            // Kasbon / cicilan pinjaman
            $kasbonDeduction = $emp->kasbon_balance > 0 ? min($emp->kasbon_balance, round($dailyRate * 2)) : 0;

            $netSalary = max(0, $basicSalary + $overtimePay - $lateDeduction - $absenceDeduction - $totalBpjs - $pph21 - $kasbonDeduction);
            $totalDisbursed += $netSalary;

            \Modules\Attendance\Models\HrPayrollDetail::create([
                'payroll_run_id'       => $payrollRun->id,
                'employee_id'          => $emp->id,
                'days_present'         => $presentDays,
                'days_absent'          => $absenceDays,
                'total_overtime_minutes' => $totalOvertimeMinutes,
                'total_late_minutes'   => $totalLateMinutes,
                'total_leave_days'     => $leaveDays,
                'amount_basic_salary'  => $basicSalary,
                'amount_overtime_pay'  => round($overtimePay),
                'amount_late_deduction'=> $lateDeduction,
                'amount_absence_deduction' => $absenceDeduction,
                'amount_bpjs_deduction'=> $totalBpjs,
                'amount_pph21_deduction' => $pph21,
                'amount_kasbon_deduction' => $kasbonDeduction,
                'net_salary'           => $netSalary,
            ]);

            // Kurangi saldo kasbon
            if ($kasbonDeduction > 0) {
                $emp->decrement('kasbon_balance', $kasbonDeduction);
            }
        }

        $payrollRun->update(['total_disbursed' => $totalDisbursed]);

        // AUTO-JOURNALING KE MODUL FINANCE (Jika aktif dan mapping beban gaji tersedia)
        if (class_exists(\Modules\Finance\Services\FinanceRecorderService::class)) {
            \Modules\Finance\Services\FinanceRecorderService::recordPayrollRun(
                $userId,
                $totalDisbursed,
                $payrollRun->id,
                $payrollRun->period_start,
                $payrollRun->period_end
            );
        }

        return response()->json([
            'success'         => true,
            'message'         => 'Payroll berhasil diproses untuk ' . $employees->count() . ' karyawan.',
            'payroll_run_id'  => $payrollRun->id,
            'total_disbursed' => $totalDisbursed,
        ]);
    }

    /**
     * Tambahkan kasbon / pinjaman karyawan
     */
    public function storeKasbon(Request $request)
    {
        $userId = auth()->id();
        $employee = AttendanceEmployee::where('user_id', $userId)->findOrFail($request->employee_id);
        $employee->increment('kasbon_balance', (float)$request->amount);

        return response()->json(['success' => true, 'message' => 'Kasbon berhasil ditambahkan.', 'kasbon_balance' => $employee->fresh()->kasbon_balance]);
    }

    /**
     * Ambil detail payroll terakhir per karyawan
     */
    public function getPayrollDetail($employeeId)
    {
        $userId = auth()->id();
        $detail = \Modules\Attendance\Models\HrPayrollDetail::whereHas('payrollRun', function($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->where('employee_id', $employeeId)
            ->with('payrollRun')
            ->latest()
            ->first();

        return response()->json($detail);
    }

    // ===================================================================
    // SPRINT 3: AI HR COPILOT ANALYZER
    // ===================================================================

    /**
     * Analisis cerdas pola kehadiran karyawan menggunakan Gemini AI
     */
    public function aiHrAnalyze(Request $request)
    {
        $userId = auth()->id();
        $employeeId = $request->employee_id; // null = analisis semua karyawan

        // Kumpulkan data log 30 hari terakhir
        $query = AttendanceLog::where('user_id', $userId)
            ->where('date', '>=', Carbon::now()->subDays(30)->toDateString())
            ->with('employee');

        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }

        $logs = $query->get();

        if ($logs->isEmpty()) {
            return response()->json(['result' => 'Tidak ada data log kehadiran dalam 30 hari terakhir untuk dianalisis.']);
        }

        // Susun ringkasan data untuk konteks AI
        $summary = [];
        foreach ($logs->groupBy('employee_id') as $empId => $empLogs) {
            $emp = $empLogs->first()->employee;
            $lateLogs = $empLogs->where('late_minutes_in', '>', 0);
            $avgLate  = $lateLogs->avg('late_minutes_in') ?? 0;
            $maxLate  = $lateLogs->max('late_minutes_in') ?? 0;
            $lateDays = $lateLogs->count();
            $presentDays = $empLogs->count();

            // Hitung pola hari terlambat
            $lateByDay = $lateLogs->groupBy(fn($l) => Carbon::parse($l->date)->locale('id')->dayName);
            $lateByDayCounts = $lateByDay->map(fn($g) => $g->count())->sortDesc();
            $worstDay  = $lateByDayCounts->keys()->first() ?? '-';

            $summary[] = "Karyawan: {$emp->name} | Hari hadir: {$presentDays} | Terlambat: {$lateDays}x | Rata-rata telat: " . round($avgLate) . " mnt | Terlambat terlama: {$maxLate} mnt | Hari paling sering telat: {$worstDay}";
        }

        $prompt = "Kamu adalah AI HR Analyst yang ahli. Berdasarkan data kehadiran 30 hari terakhir berikut ini, berikan analisis anomali dan rekomendasi konkret dalam bahasa Indonesia yang ringkas, profesional, dan mudah dipahami manajer bisnis. Sertakan emoji yang relevan untuk membuatnya mudah dibaca:\n\n" . implode("\n", $summary) . "\n\nBerikan:\n1. Ringkasan temuan utama anomali kehadiran\n2. Nama karyawan yang paling perlu mendapat perhatian khusus\n3. Saran tindakan HR yang konkret";

        try {
            $client = \OpenAI::client(env('OPENAI_API_KEY', env('GEMINI_API_KEY')));
            $response = $client->chat()->create([
                'model'    => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'system', 'content' => 'Kamu adalah AI HR Analyst profesional yang membantu manajemen bisnis di Indonesia.'],
                    ['role' => 'user',   'content' => $prompt],
                ],
                'max_tokens' => 600,
            ]);
            $result = $response->choices[0]->message->content ?? 'Analisis selesai namun tidak ada respons dari AI.';
        } catch (\Exception $e) {
            // Fallback: analisis lokal tanpa AI jika API tidak tersedia
            $totalLate = $logs->where('late_minutes_in', '>', 0)->count();
            $totalPresent = $logs->count();
            $pctLate = $totalPresent > 0 ? round($totalLate / $totalPresent * 100) : 0;
            $result = "📊 **Ringkasan Analisis Kehadiran (30 Hari Terakhir)**\n\n";
            $result .= "✅ Total Hari Hadir: {$totalPresent} log\n";
            $result .= "⚠️ Total Kejadian Terlambat: {$totalLate}x ({$pctLate}%)\n\n";
            foreach (collect($summary)->take(5) as $s) {
                $result .= "• {$s}\n";
            }
            $result .= "\n💡 **Rekomendasi:** Tinjau kembali pola shift dan aturan toleransi keterlambatan untuk karyawan dengan frekuensi telat tertinggi.";
        }

        return response()->json(['result' => $result]);
    }

    /**
     * Hapus pengajuan lembur
     */
    public function destroyOvertime($id)
    {
        $userId = auth()->id();
        $overtime = HrOvertimeRequest::where('user_id', $userId)->findOrFail($id);
        $overtime->delete();

        return redirect()->back();
    }

    /**
     * Hapus pengajuan izin/cuti
     */
    public function destroyLeave($id)
    {
        $userId = auth()->id();
        $leave = HrLeaveRequest::where('user_id', $userId)->findOrFail($id);
        $leave->delete();

        return redirect()->back();
    }

    /**
     * Ambil daftar tugas kunjungan aktif milik sales karyawan.
     */
    public function getEmployeeSchedules(Request $request, $employeeId)
    {
        $merchantId = $request->merchant_id;
        if (!$merchantId) {
            return response()->json(['success' => false, 'message' => 'Merchant ID wajib diisi.'], 400);
        }

        $settings = AttendanceSetting::where('user_id', $merchantId)->first();
        if (!$settings) {
            return response()->json(['success' => false, 'message' => 'Pengaturan merchant belum ditemukan.'], 404);
        }

        // Token security check if anti-proxy enabled
        if ($settings->qr_anti_proxy) {
            $urlToken = $request->token;
            $cachedToken = \Illuminate\Support\Facades\Cache::get("merchant_qr_token_{$merchantId}");
            if (!$urlToken || !$cachedToken || $urlToken !== $cachedToken) {
                return response()->json(['success' => false, 'message' => 'Tautan / QR Code Absensi kedaluwarsa.'], 403);
            }
        }

        // Ambil semua sesi kunjungan yang ditugaskan ke karyawan ini
        $schedules = \App\Models\VisitSchedule::where('employee_id', $employeeId)
            ->where('user_id', $merchantId)
            ->with([
                'visits' => function($q) {
                    $q->orderBy('order_index');
                },
                'visits.userPlace.masterPlace',
                'visits.photos'
            ])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'schedules' => $schedules
        ]);
    }

    /**
     * Check-in kunjungan lapangan (public token-based)
     */
    public function publicCheckInVisit(Request $request)
    {
        $request->validate([
            'visit_id' => 'required|exists:visits,id',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $visit = \App\Models\Visit::findOrFail($request->visit_id);

        if ($visit->status === 'completed') {
            return response()->json(['success' => false, 'message' => 'Kunjungan ini sudah selesai.'], 400);
        }

        $visit->update([
            'status' => 'in_progress',
            'check_in_lat' => $request->latitude,
            'check_in_lng' => $request->longitude,
            'check_in_at' => now(),
        ]);

        // Update schedule status to in_progress if it was pending
        if ($visit->visitSchedule && $visit->visitSchedule->status === 'pending') {
            $visit->visitSchedule->update(['status' => 'in_progress']);
        }

        return response()->json(['success' => true, 'visit' => $visit->load('photos', 'userPlace.masterPlace')]);
    }

    /**
     * Update detail kunjungan (nama PIC, notes, dll) (public token-based)
     */
    public function publicUpdateVisit(Request $request, $id)
    {
        $request->validate([
            'pic_name' => 'nullable|string|max:255',
            'pic_position' => 'nullable|string|max:255',
            'pic_phone' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'lead_temperature' => 'nullable|string|in:hot,warm,cold',
            'next_follow_up_date' => 'nullable|date',
            'status' => 'nullable|string|in:in_progress,completed,pending,cancelled'
        ]);

        $visit = \App\Models\Visit::findOrFail($id);
        $visit->update($request->only([
            'pic_name', 'pic_position', 'pic_phone', 'notes', 'lead_temperature', 'next_follow_up_date', 'status'
        ]));

        return response()->json(['success' => true, 'visit' => $visit->load('photos', 'userPlace.masterPlace')]);
    }

    /**
     * Upload foto bukti kunjungan lapangan (public token-based)
     */
    public function publicUploadVisitPhoto(Request $request, $id)
    {
        $request->validate([
            'photo' => 'required|image|max:5120', // max 5MB
            'caption' => 'nullable|string|max:255'
        ]);

        $visit = \App\Models\Visit::findOrFail($id);

        $path = $request->file('photo')->store('visit_photos', 'public');

        $photo = \App\Models\VisitPhoto::create([
            'visit_id' => $visit->id,
            'photo_path' => $path,
            'caption' => $request->caption
        ]);

        return response()->json(['success' => true, 'photo' => $photo]);
    }

    /**
     * Check-out kunjungan lapangan (public token-based)
     */
    public function publicCheckOutVisit(Request $request, $id)
    {
        $request->validate([
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $visit = \App\Models\Visit::findOrFail($id);
        $visit->update([
            'status' => 'completed',
            'check_out_lat' => $request->latitude,
            'check_out_lng' => $request->longitude,
            'check_out_at' => now(),
        ]);

        // Cek apakah semua kunjungan dalam sesi ini sudah selesai
        if ($visit->visitSchedule) {
            $totalVisits = $visit->visitSchedule->visits()->count();
            $completedVisits = $visit->visitSchedule->visits()->where('status', 'completed')->count();
            
            if ($totalVisits === $completedVisits) {
                $visit->visitSchedule->update(['status' => 'completed']);
            } else {
                $visit->visitSchedule->update(['status' => 'in_progress']);
            }
        }

        return response()->json(['success' => true, 'visit' => $visit->load('photos', 'userPlace.masterPlace')]);
    }

    public function publicSubmitLeaveRequest(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:attendance_employees,id',
            'leave_type' => 'required|string|max:50',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
            'attachment' => 'nullable|image|max:5120', // Max 5MB image
        ]);

        $employee = \Modules\Attendance\Models\AttendanceEmployee::findOrFail($request->employee_id);

        $path = null;
        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('leave_attachments', 'public');
        }

        $startDate = \Carbon\Carbon::parse($request->start_date);
        $endDate = \Carbon\Carbon::parse($request->end_date);
        $totalDays = $startDate->diffInDays($endDate) + 1;

        $leave = \Modules\Attendance\Models\HrLeaveRequest::create([
            'user_id' => $employee->user_id,
            'employee_id' => $employee->id,
            'leave_type' => $request->leave_type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_days' => $totalDays,
            'reason' => $request->reason,
            'attachment_path' => $path,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true, 
            'message' => 'Pengajuan berhasil dikirim.',
            'data' => $leave
        ]);
    }

    /**
     * Endpoint untuk Polling Real-time Dashboard
     */
    public function get_today_logs(Request $request)
    {
        $userId = auth()->id();
        
        $date = $request->get('date') ? Carbon::parse($request->get('date'))->toDateString() : Carbon::today()->toDateString();

        $todayLogs = AttendanceLog::where('user_id', $userId)
            ->where('date', $date)
            ->with('employee')
            ->orderBy('updated_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $todayLogs
        ]);
    }

    // ============ SALARY GROUPS CRUD ============

    public function storeSalaryGroup(Request $request)
    {
        $request->validate([
            'name'                   => 'required|string|max:100',
            'salary_type'            => 'required|in:daily,weekly,monthly',
            'base_salary'            => 'required|numeric|min:0',
            'overtime_rate'          => 'nullable|numeric|min:0',
            'late_penalty'           => 'nullable|numeric|min:0',
            'absence_penalty'        => 'nullable|numeric|min:0',
            'leave_daily_pay'        => 'nullable|numeric|min:0',
            'absence_mode'           => 'nullable|in:flat,proportional',
            'working_days_per_month' => 'nullable|integer|min:1|max:31',
            'working_days_per_week'  => 'nullable|integer|min:1|max:7',
        ]);

        HrSalaryGroup::create([
            'user_id'                => auth()->id(),
            'name'                   => $request->name,
            'salary_type'            => $request->salary_type,
            'base_salary'            => $request->base_salary,
            'overtime_rate'          => $request->overtime_rate ?? 0,
            'late_penalty'           => $request->late_penalty ?? 0,
            'absence_penalty'        => $request->absence_penalty ?? 0,
            'leave_daily_pay'        => $request->leave_daily_pay ?? 0,
            'absence_mode'           => $request->absence_mode ?? 'flat',
            'working_days_per_month' => $request->working_days_per_month ?? 22,
            'working_days_per_week'  => $request->working_days_per_week ?? 6,
        ]);

        return redirect()->back();
    }

    public function updateSalaryGroup(Request $request, $id)
    {
        $group = HrSalaryGroup::where('user_id', auth()->id())->findOrFail($id);

        $request->validate([
            'name'                   => 'required|string|max:100',
            'salary_type'            => 'required|in:daily,weekly,monthly',
            'base_salary'            => 'required|numeric|min:0',
            'overtime_rate'          => 'nullable|numeric|min:0',
            'late_penalty'           => 'nullable|numeric|min:0',
            'absence_penalty'        => 'nullable|numeric|min:0',
            'leave_daily_pay'        => 'nullable|numeric|min:0',
            'absence_mode'           => 'nullable|in:flat,proportional',
            'working_days_per_month' => 'nullable|integer|min:1|max:31',
            'working_days_per_week'  => 'nullable|integer|min:1|max:7',
        ]);

        $group->update([
            'name'                   => $request->name,
            'salary_type'            => $request->salary_type,
            'base_salary'            => $request->base_salary,
            'overtime_rate'          => $request->overtime_rate ?? 0,
            'late_penalty'           => $request->late_penalty ?? 0,
            'absence_penalty'        => $request->absence_penalty ?? 0,
            'leave_daily_pay'        => $request->leave_daily_pay ?? 0,
            'absence_mode'           => $request->absence_mode ?? 'flat',
            'working_days_per_month' => $request->working_days_per_month ?? 22,
            'working_days_per_week'  => $request->working_days_per_week ?? 6,
        ]);

        return redirect()->back();
    }

    public function destroySalaryGroup($id)
    {
        $group = HrSalaryGroup::where('user_id', auth()->id())->findOrFail($id);
        $group->delete();

        return redirect()->back();
    }

    // --- SUPERVISOR PORTAL METHODS ---
    public function spv_view(Request $request)
    {
        $merchantId = $request->merchant_id;
        if (!$merchantId) {
            return abort(404, 'Merchant ID tidak ditemukan atau tidak valid.');
        }

        $merchant = \App\Models\User::find($merchantId);
        if (!$merchant) {
            return abort(404, 'Merchant tidak ditemukan.');
        }

        $supervisors = \Modules\Attendance\Models\AttendanceSupervisor::where('merchant_id', $merchantId)
            ->orderBy('name', 'asc')
            ->get(['id', 'name']); // Do not send PINs to frontend!

        return Inertia::render('Attendance::SpvPortal', [
            'merchantId' => (int)$merchantId,
            'merchantName' => $merchant->name,
            'supervisors' => $supervisors,
        ]);
    }

    public function spvLogin(Request $request)
    {
        $request->validate([
            'merchant_id' => 'required',
            'supervisor_id' => 'required',
            'pin' => 'required'
        ]);

        $spv = \Modules\Attendance\Models\AttendanceSupervisor::where('merchant_id', $request->merchant_id)
            ->where('id', $request->supervisor_id)
            ->first();

        if (!$spv || $spv->pin !== $request->pin) {
            return response()->json(['success' => false, 'message' => 'PIN salah.'], 401);
        }

        $departments = $spv->departments ?: []; // if empty, they can access all? Or restrict? Let's check logic: if empty, maybe all.

        // Get leaves
        $leavesQuery = \Modules\Attendance\Models\HrLeaveRequest::with('employee')
            ->where('user_id', $request->merchant_id)
            ->where('status', 'pending');
            
        // Get overtimes
        $overtimesQuery = \Modules\Attendance\Models\HrOvertimeRequest::with('employee')
            ->where('user_id', $request->merchant_id)
            ->where('status', 'pending');

        if (!empty($departments)) {
            $leavesQuery->whereHas('employee', function($q) use ($departments) {
                $q->whereIn('department_or_class', $departments);
            });
            $overtimesQuery->whereHas('employee', function($q) use ($departments) {
                $q->whereIn('department_or_class', $departments);
            });
        }

        $leaves = $leavesQuery->orderBy('created_at', 'desc')->get();
        $overtimes = $overtimesQuery->orderBy('created_at', 'desc')->get();

        // Get employees for creating overtime
        $employeesQuery = AttendanceEmployee::where('user_id', $request->merchant_id);
        if (!empty($departments)) {
            $employeesQuery->whereIn('department_or_class', $departments);
        }
        $employees = $employeesQuery->orderBy('name', 'asc')->get(['id', 'name', 'department_or_class']);

        return response()->json([
            'success' => true,
            'leaves' => $leaves,
            'overtimes' => $overtimes,
            'employees' => $employees,
            'supervisor' => [
                'id' => $spv->id,
                'name' => $spv->name,
                'departments' => $spv->departments
            ]
        ]);
    }

    private function checkSpvAuth(Request $request)
    {
        if (!$request->supervisor_id || !$request->pin) {
            abort(401, 'Unauthorized');
        }
        $spv = \Modules\Attendance\Models\AttendanceSupervisor::where('merchant_id', $request->merchant_id)
            ->where('id', $request->supervisor_id)
            ->where('pin', $request->pin)
            ->first();
        if (!$spv) {
            abort(401, 'Unauthorized');
        }
        return $spv;
    }

    public function spvApproveOvertime($id, Request $request)
    {
        $this->checkSpvAuth($request);
        $merchantId = $request->merchant_id;
        $overtime = \Modules\Attendance\Models\HrOvertimeRequest::where('user_id', $merchantId)->findOrFail($id);
        $overtime->status = 'Disetujui';
        $overtime->save();
        return response()->json(['success' => true]);
    }

    public function spvRejectOvertime($id, Request $request)
    {
        $this->checkSpvAuth($request);
        $merchantId = $request->merchant_id;
        $overtime = \Modules\Attendance\Models\HrOvertimeRequest::where('user_id', $merchantId)->findOrFail($id);
        $overtime->status = 'Ditolak';
        $overtime->save();
        return response()->json(['success' => true]);
    }

    public function spvApproveLeave($id, Request $request)
    {
        $this->checkSpvAuth($request);
        $merchantId = $request->merchant_id;
        $leave = \Modules\Attendance\Models\HrLeaveRequest::where('user_id', $merchantId)->findOrFail($id);
        $leave->status = 'Disetujui';
        $leave->save();
        return response()->json(['success' => true]);
    }

    public function spvRejectLeave($id, Request $request)
    {
        $this->checkSpvAuth($request);
        $merchantId = $request->merchant_id;
        $leave = \Modules\Attendance\Models\HrLeaveRequest::where('user_id', $merchantId)->findOrFail($id);
        $leave->status = 'Ditolak';
        $leave->save();
        return response()->json(['success' => true]);
    }

    public function spvStoreOvertime(Request $request)
    {
        $this->checkSpvAuth($request);
        $merchantId = $request->merchant_id;
        $request->validate([
            'employee_id' => 'required',
            'date' => 'required|date',
            'expected_start' => 'required',
            'expected_end' => 'required',
        ]);

        $employee = AttendanceEmployee::where('user_id', $merchantId)->findOrFail($request->employee_id);

        \Modules\Attendance\Models\HrOvertimeRequest::updateOrCreate(
            ['employee_id' => $employee->id, 'date' => $request->date],
            [
                'user_id' => $merchantId,
                'expected_start' => $request->expected_start,
                'expected_end' => $request->expected_end,
                'reason' => $request->reason,
                'status' => 'Disetujui',
            ]
        );

        return response()->json(['success' => true]);
    }

    // --- SUPERVISOR CRUD (HRD) ---
    public function storeSupervisor(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'pin' => 'required|string|min:4|max:10',
            'departments' => 'nullable|array',
        ]);
        
        \Modules\Attendance\Models\AttendanceSupervisor::create([
            'merchant_id' => $request->user()->id,
            'name' => $request->name,
            'pin' => $request->pin,
            'departments' => $request->departments,
        ]);

        return redirect()->back()->with('success', 'Supervisor berhasil ditambahkan');
    }

    public function updateSupervisor($id, Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'pin' => 'nullable|string|min:4|max:10',
            'departments' => 'nullable|array',
        ]);
        
        $spv = \Modules\Attendance\Models\AttendanceSupervisor::where('merchant_id', $request->user()->id)->findOrFail($id);
        
        $updateData = [
            'name' => $request->name,
            'departments' => $request->departments,
        ];
        
        if ($request->filled('pin')) {
            $updateData['pin'] = $request->pin;
        }

        $spv->update($updateData);

        return redirect()->back()->with('success', 'Supervisor berhasil diupdate');
    }

    public function deleteSupervisor($id, Request $request)
    {
        $spv = \Modules\Attendance\Models\AttendanceSupervisor::where('merchant_id', $request->user()->id)->findOrFail($id);
        $spv->delete();

        return redirect()->back()->with('success', 'Supervisor berhasil dihapus');
    }
    public function storeWorkPattern(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:fixed,rotating,flexible',
            'shifts' => 'required|array',
            'shifts.*.code' => 'required|string|max:20',
            'shifts.*.name' => 'required|string|max:100',
            'shifts.*.start' => 'required|date_format:H:i',
            'shifts.*.end' => 'required|date_format:H:i',
        ]);

        $pattern = \Modules\Attendance\Models\HrWorkPattern::create([
            'user_id' => $request->user()->id,
            'name' => $request->name,
            'type' => $request->type,
            'description' => $request->description,
        ]);

        foreach ($request->shifts as $shift) {
            \Modules\Attendance\Models\HrShiftDefinition::create([
                'pattern_id' => $pattern->id,
                'shift_code' => $shift['code'],
                'name' => $shift['name'],
                'start_time' => $shift['start'] . ':00',
                'end_time' => $shift['end'] . ':00',
            ]);
        }

        return redirect()->back()->with('success', 'Pola Kerja berhasil dibuat');
    }

    public function updateWorkPattern(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:fixed,rotating,flexible',
            'shifts' => 'required|array',
            'shifts.*.code' => 'required|string|max:20',
            'shifts.*.name' => 'required|string|max:100',
            'shifts.*.start' => 'required|date_format:H:i',
            'shifts.*.end' => 'required|date_format:H:i',
        ]);

        $pattern = \Modules\Attendance\Models\HrWorkPattern::where('user_id', $request->user()->id)->findOrFail($id);
        $pattern->update([
            'name' => $request->name,
            'type' => $request->type,
            'description' => $request->description,
        ]);

        // Re-create shifts
        $pattern->shifts()->delete();
        foreach ($request->shifts as $shift) {
            \Modules\Attendance\Models\HrShiftDefinition::create([
                'pattern_id' => $pattern->id,
                'shift_code' => $shift['code'],
                'name' => $shift['name'],
                'start_time' => $shift['start'] . (strlen($shift['start']) == 5 ? ':00' : ''),
                'end_time' => $shift['end'] . (strlen($shift['end']) == 5 ? ':00' : ''),
            ]);
        }

        return redirect()->back()->with('success', 'Pola Kerja berhasil diperbarui');
    }

    public function destroyWorkPattern($id, Request $request)
    {
        $pattern = \Modules\Attendance\Models\HrWorkPattern::where('user_id', $request->user()->id)->findOrFail($id);
        $pattern->delete();

        return redirect()->back()->with('success', 'Pola Kerja berhasil dihapus');
    }

    public function assignWorkPattern(Request $request, $id)
    {
        $request->validate([
            'employee_ids' => 'required|array',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $pattern = \Modules\Attendance\Models\HrWorkPattern::where('user_id', $request->user()->id)->findOrFail($id);
        
        $startDate = \Carbon\Carbon::parse($request->start_date);
        $endDate = \Carbon\Carbon::parse($request->end_date);
        
        // Loop over the date range
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $dateString = $date->format('Y-m-d');
            
            // For now, in a "fixed" pattern, we assign the first shift defined.
            // If there are multiple shifts, they could be used based on day of week.
            // For simplicity, we just take the first shift.
            $shift = $pattern->shifts->first();
            
            if ($shift) {
                foreach ($request->employee_ids as $empId) {
                    \Illuminate\Support\Facades\DB::table('hr_employee_schedules')->updateOrInsert(
                        [
                            'user_id' => $request->user()->id,
                            'employee_id' => $empId,
                            'date' => $dateString
                        ],
                        [
                            'shift_id' => $shift->id,
                            'is_day_off' => false,
                            'notes' => 'Assigned via Pola Kerja: ' . $pattern->name,
                            'updated_at' => now(),
                        ]
                    );
                }
            }
        }

        return redirect()->back()->with('success', 'Pola Kerja berhasil ditugaskan');
    }
}
