<?php

namespace Modules\Attendance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Attendance\Models\AttendanceEmployee;
use Modules\Attendance\Models\HrSetting;
use Modules\Attendance\Models\HrPayrollRun;
use Modules\Attendance\Models\HrPayrollDetail;
use App\Models\User;
use App\Jobs\ProsesJob;
use Carbon\Carbon;

class PayrollWebhookController extends Controller
{
    public function handleIncomingMessage(Request $request)
    {
        // Expecting payload from APIWA:
        // {
        //    "device_id": "...",
        //    "phone": "...",
        //    "message": "...",
        //    "sender": "..."
        // }
        
        $deviceId = $request->input('device_id');
        $phone = $request->input('phone');
        $messageText = trim(strtolower($request->input('message')));

        if (!$deviceId || !$phone || !$messageText) {
            return response()->json(['success' => false, 'message' => 'Invalid payload.']);
        }

        // Clean phone number (strip + or @s.whatsapp.net)
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($cleanPhone) > 13) {
             // In case it has suffix
             $cleanPhone = substr($cleanPhone, 0, 13);
        }

        // 1. Cari merchant (user) yang memiliki device ini
        $device = DB::table('devices')->where('id', $deviceId)->first();
        if (!$device) {
            return response()->json(['success' => false, 'message' => 'Device not found.']);
        }
        $userId = $device->user_id;

        // 2. Cek pengaturan Chatbot HRD
        $settings = HrSetting::where('user_id', $userId)->first();
        if (!$settings) {
            return response()->json(['success' => false, 'message' => 'HR Settings not found.']);
        }

        $keywords = explode(',', strtolower($settings->wa_autoreply_keyword ?? 'slip gaji'));
        $keywords = array_map('trim', $keywords);
        
        // 3. Apakah pesan cocok dengan keyword?
        $isMatch = false;
        foreach ($keywords as $kw) {
            if ($kw && strpos($messageText, $kw) !== false) {
                $isMatch = true;
                break;
            }
        }

        if (!$isMatch) {
            // Not a payroll request, ignore silently
            return response()->json(['success' => true, 'message' => 'Ignored, not a match.']);
        }

        // 4. Cari karyawan berdasarkan nomor HP
        // We will try exact match, or '62' vs '08' match
        $altPhone1 = '';
        $altPhone2 = '';
        if (substr($cleanPhone, 0, 2) === '62') {
            $altPhone1 = '08' . substr($cleanPhone, 2);
            $altPhone2 = $cleanPhone; // 62xxx
        } else if (substr($cleanPhone, 0, 2) === '08') {
            $altPhone1 = $cleanPhone;
            $altPhone2 = '628' . substr($cleanPhone, 2);
        } else {
            $altPhone1 = $cleanPhone;
            $altPhone2 = $cleanPhone;
        }

        $employee = AttendanceEmployee::where('user_id', $userId)
            ->where(function($q) use ($altPhone1, $altPhone2) {
                $q->where('phone', 'like', "%{$altPhone1}%")
                  ->orWhere('phone', 'like', "%{$altPhone2}%");
            })
            ->first();

        if (!$employee) {
            // No employee found with this phone number. Ignore for security.
            Log::warning("Payroll webhook: Request from unknown number {$cleanPhone} for device {$deviceId}");
            return response()->json(['success' => true, 'message' => 'Unknown number.']);
        }

        // 5. Cek apakah ada rilis gaji bulan ini
        $currentYear = date('Y');
        $currentMonth = date('n');
        
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $monthName = $months[$currentMonth];
        
        $userObj = User::find($userId);
        $timezone = $userObj->timezone ?? 'Asia/Jakarta';
        $hour = Carbon::now($timezone)->format('H');
        if ($hour < 10) $waktu = 'Selamat Pagi';
        elseif ($hour < 15) $waktu = 'Selamat Siang';
        elseif ($hour < 18) $waktu = 'Selamat Sore';
        else $waktu = 'Selamat Malam';

        $run = HrPayrollRun::where('user_id', $userId)
            ->where('year', $currentYear)
            ->where('month', $currentMonth)
            ->first();

        if (!$run) {
            // Belum dirilis, kirim balasan gagal
            $rawFailMsg = $settings->wa_autoreply_failed ?? 'Maaf, Slip Gaji bulan ini belum diterbitkan oleh HRD.';
            $failMsg = str_replace(
                ['[nama]', '[bulan]', '[tahun]', '[gaji_bersih]', '[waktu]'],
                [$employee->name, $monthName, $currentYear, '0', $waktu],
                $rawFailMsg
            );
            $this->replyMessage($userId, $deviceId, $cleanPhone, $failMsg);
            return response()->json(['success' => true, 'message' => 'Not released yet.']);
        }

        $detail = HrPayrollDetail::where('payroll_run_id', $run->id)
            ->where('employee_id', $employee->id)
            ->first();

        if (!$detail) {
            // Data karyawan tidak ada di payroll bulan ini
            $rawFailMsg = $settings->wa_autoreply_failed ?? 'Maaf, data gaji Anda tidak ditemukan untuk bulan ini.';
            $failMsg = str_replace(
                ['[nama]', '[bulan]', '[tahun]', '[gaji_bersih]', '[waktu]'],
                [$employee->name, $monthName, $currentYear, '0', $waktu],
                $rawFailMsg
            );
            $this->replyMessage($userId, $deviceId, $cleanPhone, $failMsg);
            return response()->json(['success' => true, 'message' => 'No detail found.']);
        }

        // 6. Generate PDF (Replicate the logic from HrKpiController)
        
        // Re-generate document number (does not matter for resend, we can just use the name)
        $docNumber = $settings->pdf_doc_prefix . str_pad($settings->pdf_doc_counter ?? 1, 3, '0', STR_PAD_LEFT);
        $show_components = json_decode($settings->pdf_show_components, true) ?? [
            'lembur' => true, 'denda_telat' => true, 'denda_mangkir' => true, 'bonus_kpi' => true, 'bpjs_kes' => false, 'bpjs_tk' => false
        ];
        
        $gajiPokok = $detail->amount_basic_salary ?? 0;
        $bpjsKes = $detail->amount_bpjs_deduction ?? 0;
        $bpjsTk = 0; // if it was separate

        $pdfData = [
            'doc_number' => $docNumber,
            'show_components' => $show_components,
            'bpjs_kes' => $bpjsKes,
            'bpjs_tk' => $bpjsTk,
            'bpjs_kes_pct' => $settings->bpjs_kes_pct,
            'bpjs_tk_pct' => $settings->bpjs_tk_pct,
            'company_name' => User::find($userId)->company_name ?: (User::find($userId)->name ?? 'AiWhat Official'),
            'nip_label' => $settings->nip_label ?? 'NIP/NIK',
            'company_logo' => User::find($userId)->company_logo ? url('storage/' . User::find($userId)->company_logo) : null,
            'employee' => $employee,
            'period' => "{$monthName} {$currentYear}",
            'gaji_pokok' => $detail->amount_basic_salary,
            'overtime_hours' => $detail->total_overtime_minutes / 60, // approximate
            'upah_lembur' => $detail->amount_overtime_pay,
            'late_min' => $detail->total_late_minutes,
            'denda_telat' => $detail->amount_late_deduction,
            'alpha_days' => $detail->days_absent,
            'denda_mangkir' => $detail->amount_absence_deduction,
            'bonus_pct' => 100,
            'bonus_amount' => $detail->amount_bonus,
            'clean_salary' => $detail->net_salary,
            'theme_color' => $settings->pdf_theme_color ?? '#2563eb',
            'signature_name' => $settings->pdf_signature_name ?? 'Manajemen / HRD',
            'footer_text' => $settings->pdf_footer_text ?? 'Dokumen slip gaji ini diterbitkan secara otomatis oleh sistem AiWhat. Dokumen ini sah dan tidak memerlukan cap perusahaan.',
            'kop_surat' => $settings->pdf_kop_surat ?? '',
        ];

        // Render PDF dari template HTML
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.salary_slip', $pdfData);
        
        $fileName = "Slip_Gaji_" . \Illuminate\Support\Str::slug($employee->name) . "_{$monthName}_{$currentYear}.pdf";
        $filePath = 'slips/' . $fileName;
        \Illuminate\Support\Facades\Storage::disk('public')->put($filePath, $pdf->output());
        $fileUrl = url('storage/' . $filePath);

        // Success message
        $userObj = User::find($userId);
        $timezone = $userObj->timezone ?? 'Asia/Jakarta';
        $hour = Carbon::now($timezone)->format('H');
        if ($hour < 10) $waktu = 'Selamat Pagi';
        elseif ($hour < 15) $waktu = 'Selamat Siang';
        elseif ($hour < 18) $waktu = 'Selamat Sore';
        else $waktu = 'Selamat Malam';

        $rawMessage = $settings->wa_autoreply_success ?? "Berikut adalah slip gaji Anda:";
        $message = str_replace(
            ['[nama]', '[bulan]', '[tahun]', '[gaji_bersih]', '[waktu]'],
            [$employee->name, $monthName, $currentYear, number_format($detail->net_salary, 0, ',', '.'), $waktu],
            $rawMessage
        );

        DB::table('antrians')->insert([
            'user_id' => $userId,
            'device_id' => $deviceId,
            'phone' => $cleanPhone,
            'message' => $message,
            'file' => $fileUrl,
            'status' => 1,
            'sending_mode' => 'cloud',
            'pause' => 0,
            'created_at' => now(),
            'processed_at' => now(), // so it's not delayed
        ]);

        // Mark as sent
        $detail->update(['wa_sent_at' => now()]);

        ProsesJob::dispatch($deviceId)->onQueue('whatsapp-messages');

        return response()->json(['success' => true, 'message' => 'Slip sent successfully.']);
    }

    private function replyMessage($userId, $deviceId, $phone, $messageText)
    {
        DB::table('antrians')->insert([
            'user_id' => $userId,
            'device_id' => $deviceId,
            'phone' => $phone,
            'message' => $messageText,
            'file' => null,
            'status' => 1,
            'sending_mode' => 'cloud',
            'pause' => 0,
            'created_at' => now(),
            'processed_at' => now(),
        ]);
        ProsesJob::dispatch($deviceId)->onQueue('whatsapp-messages');
    }
}
