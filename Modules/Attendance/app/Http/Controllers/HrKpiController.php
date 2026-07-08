<?php

namespace Modules\Attendance\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Modules\Attendance\Models\AttendanceEmployee;
use Modules\Attendance\Models\AttendanceLog;
use Modules\Attendance\Models\HrKpiTarget;
use Modules\Attendance\Models\HrKpiScore;
use Modules\Attendance\Models\HrLeaveRequest;
use Modules\Attendance\Models\HrOvertimeRequest;
use App\Jobs\ProsesJob;
use Illuminate\Support\Facades\Log;

class HrKpiController extends Controller
{
    /**
     * Display the KPI Dashboard & Evaluation list
     */
    public function index(Request $request)
    {
        $userId = auth()->id();
        $year = $request->input('year', Carbon::now()->year);
        $month = $request->input('month', Carbon::now()->month);

        // 1. Fetch all employees
        $employees = AttendanceEmployee::where('user_id', $userId)
            ->orderBy('name', 'asc')
            ->get();

        // 2. Fetch existing KPI scores & targets for isolation
        $kpiScores = HrKpiScore::where('user_id', $userId)
            ->where('period_year', $year)
            ->where('period_month', $month)
            ->get()
            ->keyBy('employee_id');

        $kpiTargets = HrKpiTarget::where('user_id', $userId)
            ->where('period_year', $year)
            ->where('period_month', $month)
            ->get()
            ->keyBy('employee_id');

        // Determine timeframe for discipline calculation
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth();
        
        // If current month, only calculate up to today
        $calculationEnd = Carbon::now()->isSameMonth($startDate) ? Carbon::now() : $endDate;

        // Calculate working days in period (excluding Saturdays and Sundays by default)
        $totalWeekdays = 0;
        $tempDate = $startDate->copy();
        while ($tempDate->lte($calculationEnd)) {
            if (!$tempDate->isWeekend()) {
                $totalWeekdays++;
            }
            $tempDate->addDay();
        }

        $processedKpi = [];

        foreach ($employees as $employee) {
            // Count actual present days
            $presentCount = AttendanceLog::where('employee_id', $employee->id)
                ->whereBetween('date', [$startDate->toDateString(), $calculationEnd->toDateString()])
                ->whereNotNull('time_in')
                ->count();

            // Count late check-ins
            $lateCount = AttendanceLog::where('employee_id', $employee->id)
                ->whereBetween('date', [$startDate->toDateString(), $calculationEnd->toDateString()])
                ->where('status_in', 'Telat')
                ->count();

            // Count approved leaves overlapping this period
            $leavesCount = HrLeaveRequest::where('employee_id', $employee->id)
                ->where('status', 'approved')
                ->where(function ($query) use ($startDate, $calculationEnd) {
                    $query->whereBetween('start_date', [$startDate->toDateString(), $calculationEnd->toDateString()])
                          ->orWhereBetween('end_date', [$startDate->toDateString(), $calculationEnd->toDateString()]);
                })
                ->sum('total_days');

            // Count approved overtime requests in this period
            $overtimeCount = HrOvertimeRequest::where('employee_id', $employee->id)
                ->where('status', 'approved')
                ->whereBetween('date', [$startDate->toDateString(), $calculationEnd->toDateString()])
                ->count();

            // Calculate Alpha days
            $alphaDays = max(0, $totalWeekdays - ($presentCount + $leavesCount));

            // Discipline Score calculation
            $disciplineScore = 100 - ($lateCount * 2) - ($alphaDays * 10) + ($overtimeCount * 5);
            $disciplineScore = max(0, min(100, $disciplineScore));

            // Get existing score inputs if saved in database
            $savedScore = $kpiScores->get($employee->id);
            $target = $kpiTargets->get($employee->id);

            $achievementPct = $savedScore ? $savedScore->achievement_pct : null;
            $qualityRating = $savedScore ? $savedScore->quality_rating : null;
            $managerNotes = $savedScore ? $savedScore->manager_notes : '';
            $finalScore = $savedScore ? $savedScore->final_score : null;
            $bonusPct = $savedScore ? $savedScore->bonus_pct : null;

            // If not saved yet, we can do live forecast of final score if manager inputs are simulated
            if ($savedScore) {
                // Keep the saved scores
                $disciplineScore = $savedScore->score_discipline;
            } else {
                // If there's an active draft input, final score is calculated dynamically
                if ($achievementPct !== null) {
                    $finalScore = ($disciplineScore * 0.4) + ($achievementPct * 0.6);
                    if ($finalScore >= 90) $bonusPct = 10.0;
                    elseif ($finalScore >= 75) $bonusPct = 5.0;
                    elseif ($finalScore >= 60) $bonusPct = 0.0;
                    else $bonusPct = -5.0;
                }
            }

            $processedKpi[] = [
                'employee_id' => $employee->id,
                'employee_name' => $employee->name,
                'department' => $employee->department_or_class ?: 'Umum',
                'position' => $employee->position ?: 'Staf',
                'photo_profile' => $employee->photo_profile,
                'target_desc' => $target ? $target->monthly_target : '',
                'score_discipline' => $disciplineScore,
                'achievement_pct' => $achievementPct,
                'quality_rating' => $qualityRating,
                'manager_notes' => $managerNotes,
                'final_score' => $finalScore !== null ? round($finalScore, 1) : null,
                'bonus_pct' => $bonusPct !== null ? round($bonusPct, 1) : null,
                'late_count' => $lateCount,
                'alpha_count' => $alphaDays,
                'overtime_count' => $overtimeCount,
                'present_count' => $presentCount,
            ];
        }

        if ($request->wantsJson() || $request->input('json')) {
            return response()->json([
                'kpis' => $processedKpi,
                'selectedYear' => (int)$year,
                'selectedMonth' => (int)$month,
            ]);
        }

        return Inertia::render('Attendance::Kpi/Index', [
            'kpis' => $processedKpi,
            'selectedYear' => (int)$year,
            'selectedMonth' => (int)$month,
        ]);
    }

    /**
     * Store or update KPI Target and Manager Performance Scores
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:attendance_employees,id',
            'year' => 'required|integer',
            'month' => 'required|integer|between:1,12',
            'monthly_target' => 'nullable|string',
            'score_discipline' => 'required|numeric|between:0,100',
            'achievement_pct' => 'nullable|integer|between:0,100',
            'quality_rating' => 'nullable|integer|between:1,5',
            'manager_notes' => 'nullable|string',
        ]);

        $userId = auth()->id();
        $employeeId = $request->employee_id;
        $year = $request->year;
        $month = $request->month;

        // 1. Save or Update Target
        HrKpiTarget::updateOrCreate(
            [
                'user_id' => $userId,
                'employee_id' => $employeeId,
                'period_year' => $year,
                'period_month' => $month,
            ],
            [
                'monthly_target' => $request->monthly_target,
            ]
        );

        // 2. Save or Update Performance Score
        $achievementPct = $request->achievement_pct;
        $qualityRating = $request->quality_rating;
        $disciplineScore = $request->score_discipline;
        $managerNotes = $request->manager_notes;

        if ($achievementPct !== null) {
            // Calculate final scores
            $finalScore = ($disciplineScore * 0.4) + ($achievementPct * 0.6);
            
            if ($finalScore >= 90) $bonusPct = 10.0;
            elseif ($finalScore >= 75) $bonusPct = 5.0;
            elseif ($finalScore >= 60) $bonusPct = 0.0;
            else $bonusPct = -5.0;

            HrKpiScore::updateOrCreate(
                [
                    'user_id' => $userId,
                    'employee_id' => $employeeId,
                    'period_year' => $year,
                    'period_month' => $month,
                ],
                [
                    'score_discipline' => $disciplineScore,
                    'achievement_pct' => $achievementPct,
                    'quality_rating' => $qualityRating,
                    'manager_notes' => $managerNotes,
                    'final_score' => $finalScore,
                    'bonus_pct' => $bonusPct,
                ]
            );
        }

        return redirect()->back()->with('success', 'KPI & Evaluasi berhasil disimpan.');
    }

    /**
     * Send Payroll Slip to Employee via WhatsApp
     */
    public function sendSlipWa(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:attendance_employees,id',
            'year' => 'required|integer',
            'month' => 'required|integer|between:1,12',
            'present' => 'required|numeric',
            'overtime' => 'required|numeric',
            'lateMin' => 'required|numeric',
            'alpha' => 'required|numeric',
            'bonusPct' => 'required|numeric',
            'bonusAmount' => 'required|numeric',
            'cleanSalary' => 'required|numeric',
            'skip_if_sent' => 'nullable|boolean'
        ]);

        $userId = auth()->id();
        $settings = \Modules\Attendance\Models\HrSetting::where('user_id', $userId)->first();
        $employee = AttendanceEmployee::where('user_id', $userId)
            ->where('id', $request->employee_id)
            ->firstOrFail();
            
        // Check if Smart Blast mode is enabled
        if ($request->skip_if_sent) {
            $run = \Modules\Attendance\Models\HrPayrollRun::where('user_id', $userId)
                ->where('year', $request->year)
                ->where('month', $request->month)
                ->first();
            if ($run) {
                $detail = \Modules\Attendance\Models\HrPayrollDetail::where('payroll_run_id', $run->id)
                    ->where('employee_id', $employee->id)
                    ->first();
                if ($detail && $detail->wa_sent_at !== null) {
                    return response()->json([
                        'success' => true,
                        'skipped' => true,
                        'message' => 'Skipped because already sent.'
                    ]);
                }
            }
        }

        $phone = $employee->phone;
        if (!$phone) {
            return response()->json([
                'success' => false,
                'message' => 'Karyawan tidak memiliki nomor WhatsApp terdaftar.'
            ], 400);
        }

        // Get WhatsApp notification device
        $deviceId = DB::table('devices')
            ->where('user_id', $userId)
            ->first()->id ?? null;

        if (!$deviceId) {
            return response()->json([
                'success' => false,
                'message' => 'Merchant tidak memiliki device WhatsApp yang aktif / terhubung di AiWhat.'
            ], 400);
        }

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $monthName = $months[$request->month] ?? 'Bulan';

        $dailyRate = 150000;
        $overtimeRate = 25000;
        $latePenalty = 1000;
        $absencePenalty = 100000;

        $gajiPokok = $request->present * $dailyRate;
        $upahLembur = $request->overtime * $overtimeRate;
        $dendaTelat = $request->lateMin * $latePenalty;
        $dendaMangkir = $request->alpha * $absencePenalty;
        $baseSalary = $gajiPokok + $upahLembur - $dendaTelat - $dendaMangkir;
        $plusMinus = $request->bonusAmount >= 0 ? '+' : '';

        $userObj = \App\Models\User::find($userId);
        $timezone = $userObj->timezone ?? 'Asia/Jakarta';
        $hour = \Carbon\Carbon::now($timezone)->format('H');
        if ($hour < 10) $waktu = 'Selamat Pagi';
        elseif ($hour < 15) $waktu = 'Selamat Siang';
        elseif ($hour < 18) $waktu = 'Selamat Sore';
        else $waktu = 'Selamat Malam';

        $rawMessage = $settings->wa_template_slip ?? "Halo [nama],\nBerikut adalah rincian slip gaji Anda untuk bulan [bulan] [tahun].\n\nGaji Bersih: Rp [gaji_bersih]\n\nTerima kasih atas kerja keras Anda!";
        $message = str_replace(
            ['[nama]', '[bulan]', '[tahun]', '[gaji_bersih]', '[waktu]'],
            [$employee->name, $monthName, $request->year, number_format($request->cleanSalary, 0, ',', '.'), $waktu],
            $rawMessage
        );
        try {
            $settings = \Modules\Attendance\Models\HrSetting::where('user_id', $userId)->first();

            $settings->increment('pdf_doc_counter');
            $docNumber = $settings->pdf_doc_prefix . str_pad($settings->pdf_doc_counter, 3, '0', STR_PAD_LEFT);
            $show_components = json_decode($settings->pdf_show_components, true) ?? [
                'lembur' => true, 'denda_telat' => true, 'denda_mangkir' => true, 'bonus_kpi' => true, 'bpjs_kes' => false, 'bpjs_tk' => false
            ];
            
            $bpjsKes = $show_components['bpjs_kes'] ? ($gajiPokok * ($settings->bpjs_kes_pct / 100)) : 0;
            $bpjsTk = $show_components['bpjs_tk'] ? ($gajiPokok * ($settings->bpjs_tk_pct / 100)) : 0;

            // 1. Generate PDF Slip Gaji
            $pdfData = [
                'doc_number' => $docNumber,
                'show_components' => $show_components,
                'bpjs_kes' => $bpjsKes,
                'bpjs_tk' => $bpjsTk,
                'bpjs_kes_pct' => $settings->bpjs_kes_pct,
                'bpjs_tk_pct' => $settings->bpjs_tk_pct,
                'company_name' => auth()->user()->company_name ?: (auth()->user()->name ?? 'AiWhat Official'),
                'nip_label' => $settings->nip_label ?? 'NIP/NIK',
                'company_logo' => auth()->user()->company_logo ? url('storage/' . auth()->user()->company_logo) : null,
                'employee' => $employee,
                'period' => "{$monthName} {$request->year}",
                'gaji_pokok' => $gajiPokok,
                'overtime_hours' => $request->overtime,
                'upah_lembur' => $upahLembur,
                'late_min' => $request->lateMin,
                'denda_telat' => $dendaTelat,
                'alpha_days' => $request->alpha,
                'denda_mangkir' => $dendaMangkir,
                'bonus_pct' => $request->bonusPct,
                'bonus_amount' => $request->bonusAmount,
                'clean_salary' => $request->cleanSalary,
                'theme_color' => $settings->pdf_theme_color ?? '#2563eb',
                'signature_name' => $settings->pdf_signature_name ?? 'Manajemen / HRD',
                'footer_text' => $settings->pdf_footer_text ?? 'Dokumen slip gaji ini diterbitkan secara otomatis oleh sistem AiWhat. Dokumen ini sah dan tidak memerlukan cap perusahaan.',
                'kop_surat' => $settings->pdf_kop_surat ?? '',
            ];

            // Render PDF dari template HTML
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.salary_slip', $pdfData);
            
            // Simpan file PDF ke public storage secara permanen
            $fileName = "Slip_Gaji_" . \Illuminate\Support\Str::slug($employee->name) . "_{$monthName}_{$request->year}.pdf";
            $filePath = 'slips/' . $fileName;
            \Illuminate\Support\Facades\Storage::disk('public')->put($filePath, $pdf->output());
            
            // Dapatkan URL publik untuk dikirim oleh Engine WA
            $fileUrl = url('storage/' . $filePath);

            $index = $request->index !== null ? (int)$request->index : 0;
            $minPause = $settings->wa_blast_interval_min ?? 30;
            $maxPause = $settings->wa_blast_interval_max ?? 60;
            $pauseBatch = $settings->wa_blast_pause_batch ?? 10;
            $pauseDuration = $settings->wa_blast_pause_duration ?? 120;
            
            // Validate min/max to avoid error in rand()
            if ($minPause > $maxPause) {
                $temp = $minPause;
                $minPause = $maxPause;
                $maxPause = $temp;
            }
            
            $calculatedPause = rand(max(1, $minPause), max(1, $maxPause));
            
            // Add long pause for every N-th message
            if ($pauseBatch > 0 && ($index + 1) % $pauseBatch === 0) {
                $calculatedPause += $pauseDuration;
            }

            DB::table('antrians')->insert([
                'user_id' => $userId,
                'device_id' => $deviceId,
                'phone' => $phone,
                'message' => $message,
                'file' => $fileUrl, // Lampirkan file PDF
                'status' => 1,
                'sending_mode' => 'cloud',
                'pause' => $calculatedPause,
                'created_at' => now(),
                'processed_at' => now(),
            ]);

            // Dispatch instant job for quick 1-second delivery
            ProsesJob::dispatch($deviceId)->onQueue('whatsapp-messages');

            // Update wa_sent_at in HrPayrollDetail
            $run = \Modules\Attendance\Models\HrPayrollRun::where('user_id', $userId)
                ->where('year', $request->year)
                ->where('month', $request->month)
                ->first();
            if ($run) {
                \Modules\Attendance\Models\HrPayrollDetail::where('payroll_run_id', $run->id)
                    ->where('employee_id', $employee->id)
                    ->update(['wa_sent_at' => now()]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Slip Gaji berhasil masuk antrean WhatsApp dan segera dikirim!'
            ]);
        } catch (\Throwable $th) {
            Log::error("Gagal kirim WA slip: " . $th->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem saat mengirim slip WhatsApp.'
            ], 500);
        }
    }

    public function previewPdf(Request $request)
    {
        $employee = new \stdClass();
        $employee->name = 'Budi Gunawan';
        $employee->position = 'Manajer / Pimpinan';
        $employee->department_or_class = 'Manajemen';
        $employee->employee_id_number = 'EMP-' . date('Y') . '-001';
        $employee->custom_salary_components = [
            ['type' => 'earning', 'name' => 'Tunjangan Transport', 'amount' => 500000],
            ['type' => 'deduction', 'name' => 'Cicilan Koperasi', 'amount' => 200000]
        ];

        $show_components = json_decode($request->show_components, true) ?? [
            'lembur' => true, 'denda_telat' => true, 'denda_mangkir' => true, 'bonus_kpi' => true, 'bpjs_kes' => false, 'bpjs_tk' => false
        ];
        
        $gajiPokok = 5000000;
        $bpjsKes = $show_components['bpjs_kes'] ? ($gajiPokok * ($request->bpjs_kes_pct / 100)) : 0;
        $bpjsTk = $show_components['bpjs_tk'] ? ($gajiPokok * ($request->bpjs_tk_pct / 100)) : 0;
        $cleanSalary = $gajiPokok + 250000 - 45000 - 100000 + 500000 - $bpjsKes - $bpjsTk;

        $pdfData = [
            'doc_number' => ($request->pdf_doc_prefix ?? 'SLIP/HR/') . '000',
            'show_components' => $show_components,
            'bpjs_kes' => $bpjsKes,
            'bpjs_tk' => $bpjsTk,
            'bpjs_kes_pct' => $request->bpjs_kes_pct ?? 1.00,
            'bpjs_tk_pct' => $request->bpjs_tk_pct ?? 2.00,
            'company_name' => auth()->user()->company_name ?: (auth()->user()->name ?? 'AiWhat Official'),
            'nip_label' => $request->nip_label ?? 'NIP/NIK',
            'company_logo' => auth()->user()->company_logo ? url('storage/' . auth()->user()->company_logo) : null,
            'employee' => $employee,
            'period' => 'Juni 2026',
            'gaji_pokok' => $gajiPokok,
            'overtime_hours' => 10,
            'upah_lembur' => 250000,
            'late_min' => 45,
            'denda_telat' => 45000,
            'alpha_days' => 1,
            'denda_mangkir' => 100000,
            'bonus_pct' => 100,
            'bonus_amount' => 500000,
            'clean_salary' => $cleanSalary,
            'theme_color' => $request->theme_color ?? '#2563eb',
            'signature_name' => $request->signature_name ?? 'Manajemen / HRD',
            'footer_text' => $request->footer_text ?? 'Dokumen slip gaji ini diterbitkan secara otomatis oleh sistem AiWhat. Dokumen ini sah dan tidak memerlukan cap perusahaan.',
            'kop_surat' => $request->kop_surat ?? '',
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.salary_slip', $pdfData);
        return $pdf->stream('preview_slip_gaji.pdf');
    }

    public function sendTestSlip(Request $request)
    {
        $userId = auth()->id();
        $user = auth()->user();
        $phone = $request->phone;
        $device = \Illuminate\Support\Facades\DB::table('devices')
            ->where('user_id', $userId)
            ->whereIn('status', ['Connected', 'connected', 'ONLINE', 'online', 'Authenticated'])
            ->first();

        if (!$device) {
            return response()->json(['success' => false, 'message' => 'Tidak ada device WA yang terkoneksi!']);
        }

        $settings = \Modules\Attendance\Models\HrSetting::where('user_id', $userId)->first();
        
        $employee = new \stdClass();
        $employee->name = 'Test Karyawan';
        $employee->position = 'Posisi Uji Coba';
        $employee->department_or_class = 'Quality Assurance';
        $employee->employee_id_number = 'TEST-001';

        $show_components = json_decode($settings->pdf_show_components, true) ?? [
            'lembur' => true, 'denda_telat' => true, 'denda_mangkir' => true, 'bonus_kpi' => true, 'bpjs_kes' => false, 'bpjs_tk' => false
        ];
        
        $gajiPokok = 5000000;
        $bpjsKes = $show_components['bpjs_kes'] ? ($gajiPokok * ($settings->bpjs_kes_pct / 100)) : 0;
        $bpjsTk = $show_components['bpjs_tk'] ? ($gajiPokok * ($settings->bpjs_tk_pct / 100)) : 0;
        $cleanSalary = $gajiPokok + 250000 - 45000 - 100000 + 500000 - $bpjsKes - $bpjsTk;

        $pdfData = [
            'doc_number' => ($settings->pdf_doc_prefix ?? 'SLIP/') . 'TEST',
            'show_components' => $show_components,
            'bpjs_kes' => $bpjsKes,
            'bpjs_tk' => $bpjsTk,
            'bpjs_kes_pct' => $settings->bpjs_kes_pct,
            'bpjs_tk_pct' => $settings->bpjs_tk_pct,
            'company_name' => $user->company_name ?: ($user->name ?? 'AiWhat Official'),
            'nip_label' => $settings->nip_label ?? 'NIP/NIK',
            'company_logo' => $user->company_logo ? url('storage/' . $user->company_logo) : null,
            'employee' => $employee,
            'period' => date('F Y'),
            'gaji_pokok' => $gajiPokok,
            'overtime_hours' => 10,
            'upah_lembur' => 250000,
            'late_min' => 45,
            'denda_telat' => 45000,
            'alpha_days' => 1,
            'denda_mangkir' => 100000,
            'bonus_pct' => 100,
            'bonus_amount' => 500000,
            'clean_salary' => $cleanSalary,
            'theme_color' => $settings->pdf_theme_color ?? '#2563eb',
            'signature_name' => $settings->pdf_signature_name ?? 'Manajemen / HRD',
            'footer_text' => $settings->pdf_footer_text ?? 'Dokumen slip gaji ini diterbitkan secara otomatis oleh sistem AiWhat. Dokumen ini sah dan tidak memerlukan cap perusahaan.',
            'kop_surat' => $settings->pdf_kop_surat ?? '',
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.salary_slip', $pdfData);
        $fileName = "Test_Slip_Gaji.pdf";
        $filePath = 'slips/' . $fileName;
        \Illuminate\Support\Facades\Storage::disk('public')->put($filePath, $pdf->output());
        $fileUrl = url('storage/' . $filePath);

        $userObj = \App\Models\User::find($userId);
        $timezone = $userObj->timezone ?? 'Asia/Jakarta';
        $hour = \Carbon\Carbon::now($timezone)->format('H');
        if ($hour < 10) $waktu = 'Selamat Pagi';
        elseif ($hour < 15) $waktu = 'Selamat Siang';
        elseif ($hour < 18) $waktu = 'Selamat Sore';
        else $waktu = 'Selamat Malam';

        $rawMessage = $settings->wa_template_slip ?? "Halo [nama],\nBerikut adalah rincian slip gaji Anda untuk bulan [bulan] [tahun].\n\nGaji Bersih: Rp [gaji_bersih]\n\nTerima kasih atas kerja keras Anda!";
        $message = str_replace(
            ['[nama]', '[bulan]', '[tahun]', '[gaji_bersih]', '[waktu]'],
            ['Test Karyawan', date('F'), date('Y'), number_format($cleanSalary, 0, ',', '.'), $waktu],
            $rawMessage
        );

        DB::table('zu' . $userId . '_antrians')->insert([
            'user_id' => $userId,
            'device_id' => $device->id,
            'phone' => $phone,
            'message' => $message,
            'file' => $fileUrl,
            'status' => 1,
            'sending_mode' => 'cloud',
            'created_at' => now(),
            'processed_at' => null,
            'pause' => 0,
        ]);
        
        \App\Jobs\ProsesJob::dispatch($device->id)->onQueue('whatsapp-messages');

        return response()->json(['success' => true, 'message' => 'Slip test berhasil dikirim ke antrean!']);
    }

    public function getBlastHistory()
    {
        $userId = auth()->id();
        $history = DB::table('zu' . $userId . '_antrians')
            ->where('file', 'like', '%Slip_Gaji_%')
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get(['id', 'phone', 'status', 'created_at', 'file']);
            
        return response()->json($history);
    }
    
    public function savePayrollRun(Request $request)
    {
        $userId = auth()->id();
        $data = $request->validate([
            'year' => 'required|integer',
            'month' => 'required|integer',
            'period_start' => 'required|date',
            'period_end' => 'required|date',
            'payroll_details' => 'required|array',
        ]);
        
        DB::beginTransaction();
        try {
            // Cek apakah sudah ada run bulan ini, jika ada kita hapus dulu
            $existingRun = \Modules\Attendance\Models\HrPayrollRun::where('user_id', $userId)
                ->where('year', $data['year'])
                ->where('month', $data['month'])
                ->first();
                
            if ($existingRun) {
                \Modules\Attendance\Models\HrPayrollDetail::where('run_id', $existingRun->id)->delete();
                $existingRun->delete();
            }
            
            $run = \Modules\Attendance\Models\HrPayrollRun::create([
                'user_id' => $userId,
                'year' => $data['year'],
                'month' => $data['month'],
                'period_start' => $data['period_start'],
                'period_end' => $data['period_end'],
                'run_date' => now(),
                'status' => 'final',
                'notes' => 'Generated from Payroll Dashboard'
            ]);
            
            foreach ($data['payroll_details'] as $detail) {
                // If there's a kasbon deduction, update the employee's kasbon_balance
                if (!empty($detail['kasbon_deduct']) && $detail['kasbon_deduct'] > 0) {
                    $emp = \Modules\Attendance\Models\AttendanceEmployee::where('id', $detail['employee_id'])
                        ->where('user_id', $userId)
                        ->first();
                    if ($emp) {
                        $emp->kasbon_balance = max(0, $emp->kasbon_balance - $detail['kasbon_deduct']);
                        $emp->save();
                    }
                }
                
                \Modules\Attendance\Models\HrPayrollDetail::create([
                    'payroll_run_id' => $run->id,
                    'employee_id' => $detail['employee_id'],
                    'days_present' => $detail['days_present'] ?? 0,
                    'total_overtime_minutes' => ($detail['overtime_hours'] ?? 0) * 60,
                    'total_late_minutes' => $detail['late_minutes'] ?? 0,
                    'days_absent' => $detail['days_absent'] ?? 0,
                    'total_leave_days' => $detail['days_leave'] ?? 0,
                    
                    'amount_basic_salary' => $detail['base_salary'] ?? 0,
                    'amount_overtime_pay' => $detail['overtime_pay'] ?? 0,
                    'amount_allowances' => $detail['allowances'] ?? 0,
                    'custom_components_json' => json_encode($detail['custom_components_list'] ?? []),
                    'amount_bonus' => $detail['bonus_amount'] ?? 0,
                    'amount_thr' => $detail['thr_amount'] ?? 0,
                    'amount_reimbursement' => $detail['reimbursement_amount'] ?? 0,
                    
                    'amount_late_deduction' => $detail['late_deduction'] ?? 0,
                    'amount_absence_deduction' => $detail['absence_deduction'] ?? 0,
                    'amount_bpjs_deduction' => 0,
                    'amount_pph21_deduction' => $detail['pph21_deduction'] ?? 0,
                    'amount_kasbon_deduction' => $detail['kasbon_deduct'] ?? 0,
                    
                    'net_salary' => $detail['net_salary'] ?? 0
                ]);
            }
            
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Payroll berhasil difinalisasi dan disimpan.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function printSlipPdf(Request $request, $id)
    {
        $userId = auth()->id();
        $employee = \Modules\Attendance\Models\AttendanceEmployee::where('user_id', $userId)
            ->where('id', $id)
            ->firstOrFail();

        $settings = \Modules\Attendance\Models\HrSetting::where('user_id', $userId)->first();
        if (!$settings) {
            $settings = new \Modules\Attendance\Models\HrSetting();
        }

        $show_components = json_decode($settings->pdf_show_components, true) ?? [
            'lembur' => true, 'denda_telat' => true, 'denda_mangkir' => true, 'bonus_kpi' => true, 'bpjs_kes' => false, 'bpjs_tk' => false, 'thr' => true, 'reimburse' => true, 'pph21' => true, 'kasbon' => true, 'tunjangan' => true
        ];
        
        $pdfData = [
            'doc_number' => ($settings->pdf_doc_prefix ?? 'SLIP/HR/') . str_pad($employee->id, 3, '0', STR_PAD_LEFT),
            'show_components' => $show_components,
            'bpjs_kes' => $request->bpjs_kes ?? 0,
            'bpjs_tk' => $request->bpjs_tk ?? 0,
            'bpjs_kes_pct' => $settings->bpjs_kes_pct ?? 1.00,
            'bpjs_tk_pct' => $settings->bpjs_tk_pct ?? 2.00,
            'company_name' => auth()->user()->company_name ?: (auth()->user()->name ?? 'AiWhat Official'),
            'nip_label' => $settings->nip_label ?? 'NIP/NIK',
            'company_logo' => auth()->user()->company_logo ? url('storage/' . auth()->user()->company_logo) : null,
            'employee' => $employee,
            'period' => $request->month_name . ' ' . $request->year,
            'gaji_pokok' => $request->gaji_pokok ?? 0,
            'overtime_hours' => $request->overtime ?? 0,
            'upah_lembur' => $request->upah_lembur ?? 0,
            'late_min' => $request->late_min ?? 0,
            'denda_telat' => $request->denda_telat ?? 0,
            'alpha_days' => $request->alpha ?? 0,
            'denda_mangkir' => $request->denda_mangkir ?? 0,
            'bonus_pct' => $request->bonus_pct ?? 0,
            'bonus_amount' => $request->bonus_amount ?? 0,
            'clean_salary' => $request->clean_salary ?? 0,
            'thr_amount' => $request->thr_amount ?? 0,
            'reimbursement_amount' => $request->reimbursement_amount ?? 0,
            'kasbon_deduct' => $request->kasbon_deduction ?? 0,
            'allowances' => $request->allowances_total ?? 0,
            'pph21_deduct' => $request->pph21_deduction ?? 0,
            'theme_color' => $settings->pdf_theme_color ?? '#2563eb',
            'signature_name' => $settings->pdf_signature_name ?? 'Manajemen / HRD',
            'footer_text' => $settings->pdf_footer_text ?? 'Dokumen slip gaji ini diterbitkan secara otomatis oleh sistem AiWhat. Dokumen ini sah dan tidak memerlukan cap perusahaan.',
            'kop_surat' => $settings->pdf_kop_surat ?? '',
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.salary_slip', $pdfData);
        return $pdf->stream('slip_gaji_' . str_replace(' ', '_', $employee->name) . '.pdf');
    }
}
