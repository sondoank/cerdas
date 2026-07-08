<?php

namespace Modules\Attendance\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AiTransaction;
use App\Helpers\Gemini;
use Illuminate\Support\Facades\Auth;

class AttendanceAiController extends Controller
{
    /**
     * AI Copilot Chatbot using Gemini/OpenAI
     */
    public function chat(Request $request)
    {
        try {
            $request->validate([
                'prompt' => 'required|string',
            ]);

            $cost = 50; // Set cost to 50 credits per chat
            $user = Auth::user();

            if ($user->credit_balance < $cost) {
                return response()->json(['error' => 'Saldo AI tidak mencukupi (Butuh ' . $cost . ' kredit). Silakan top up.'], 402);
            }

            $prompt = $request->input('prompt');

            // 1. Inject Context
            $employeesCount = \Modules\Attendance\Models\AttendanceEmployee::where('user_id', $user->id)->count();
            $todayLogIds = \Modules\Attendance\Models\AttendanceLog::where('user_id', $user->id)->whereDate('date', today())->pluck('id');
            $todayPresent = count($todayLogIds);
            $todayLate = \Modules\Attendance\Models\AttendanceLog::where('user_id', $user->id)->whereDate('date', today())->where('status_in', 'Telat')->count();

            $systemPrompt = "Anda adalah Asisten AI Profesional untuk HR (Human Resources) bernama 'AiWhat Copilot'. 
Tugas Anda adalah menjawab pertanyaan HR seputar absensi dan kepegawaian. 
Data saat ini:
- Total Karyawan: $employeesCount
- Hadir Hari Ini: $todayPresent
- Terlambat Hari Ini: $todayLate

Gunakan data di atas untuk menjawab pertanyaan jika relevan. Jika pertanyaannya tentang rekap data yang tidak ada di daftar atas, jawablah secara umum atau berikan saran analitik.
Gunakan bahasa Indonesia yang profesional dan sopan.";

            // 2. Call AI Helper (Gemini)
            $geminiResponse = Gemini::generateContent($user->id, $systemPrompt, $prompt, null, $user->name);
            
            $contentStr = $geminiResponse['choices'][0]['message']['content'] ?? '';

            if (empty($contentStr)) {
                return response()->json(['error' => 'Gagal mendapatkan respon dari AI.'], 500);
            }

            // Deduct balance only after successful response
            AiTransaction::logAndDeduct($user->id, 'attendance_copilot_chat', $cost, 'AI Copilot Chat (Absensi)');

            return response()->json([
                'status' => 'success',
                'message' => $contentStr,
                'cost' => $cost,
                'remaining_balance' => $user->credit_balance - $cost
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * 1. Deteksi Anomali Absensi (Fraud Detection)
     */
    public function scanAnomaly(Request $request)
    {
        try {
            $cost = 250; // Rp 250 per scan
            $user = Auth::user();

            if ($user->credit_balance < $cost) {
                return response()->json(['error' => 'Saldo tidak mencukupi (Butuh Rp ' . number_format($cost, 0, ',', '.') . '). Silakan top up.'], 402);
            }

            // Ambil log hari ini
            $logs = \Modules\Attendance\Models\AttendanceLog::where('user_id', $user->id)->whereDate('date', today())->get();
            $logData = $logs->map(function ($log) {
                return [
                    'id' => $log->id,
                    'employee_id' => $log->employee_id,
                    'time_in' => $log->time_in,
                    'time_out' => $log->time_out,
                    'lat_in' => $log->lat_in,
                    'lon_in' => $log->lon_in,
                    'lat_out' => $log->lat_out,
                    'lon_out' => $log->lon_out,
                    'status_in' => $log->status_in,
                ];
            })->toJson();

            $systemPrompt = "Anda adalah AI Deteksi Kecurangan (Fraud Detection) untuk HR. Tugas Anda menganalisa log absensi dan mencari anomali (seperti absen dari jarak/lokasi yang tidak wajar atau perbedaan waktu ekstrem). Kembalikan response dalam format JSON murni yang berisi array objek dengan key 'log_id' dan 'reason' (alasan dicurigai). Jangan berikan teks lain selain JSON.";
            $prompt = "Berikut adalah data absensi hari ini: " . $logData;

            $geminiResponse = Gemini::generateContent($user->id, $systemPrompt, $prompt, null, $user->name);
            $contentStr = $geminiResponse['choices'][0]['message']['content'] ?? '';

            if (empty($contentStr)) {
                return response()->json(['error' => 'Gagal mendapatkan respon dari AI.'], 500);
            }

            // Bersihkan format jika ada markdown
            $contentStr = str_replace(['```json', '```'], '', $contentStr);

            AiTransaction::logAndDeduct($user->id, 'attendance_ai_anomaly', $cost, 'AI Fraud Detection (Absensi)');

            return response()->json([
                'status' => 'success',
                'data' => json_decode($contentStr, true),
                'cost' => $cost,
                'remaining_balance' => $user->credit_balance - $cost
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * 2. Analitik Prediktif & Risiko (Predictive Analytics)
     */
    public function predictiveAnalytics(Request $request)
    {
        try {
            $cost = 300; // Rp 300 per analisa
            $user = Auth::user();

            if ($user->credit_balance < $cost) {
                return response()->json(['error' => 'Saldo tidak mencukupi (Butuh Rp ' . number_format($cost, 0, ',', '.') . '). Silakan top up.'], 402);
            }

            $last30Days = now()->subDays(30);
            $logs = \Modules\Attendance\Models\AttendanceLog::where('user_id', $user->id)->whereDate('date', '>=', $last30Days)->get();
            $logData = $logs->groupBy('employee_id')->map(function ($employeeLogs) {
                return [
                    'total_hadir' => $employeeLogs->count(),
                    'total_terlambat' => $employeeLogs->where('status_in', 'Telat')->count(),
                ];
            })->toJson();

            $systemPrompt = "Anda adalah Data Scientist HR. Berdasarkan tren absensi 30 hari terakhir, prediksi persentase kehadiran minggu depan dan deteksi risiko turnover (kemungkinan resign) berdasarkan pola keterlambatan/indisipliner. Kembalikan format JSON murni dengan key 'predicted_attendance_percent', 'high_risk_employee_ids' (array), dan 'summary' (kesimpulan). Jangan berikan teks lain selain JSON.";
            $prompt = "Berikut adalah rekap absensi 30 hari terakhir (dikelompokkan per employee_id): " . $logData;

            $geminiResponse = Gemini::generateContent($user->id, $systemPrompt, $prompt, null, $user->name);
            $contentStr = $geminiResponse['choices'][0]['message']['content'] ?? '';

            if (empty($contentStr)) return response()->json(['error' => 'Gagal mendapatkan respon dari AI.'], 500);
            $contentStr = str_replace(['```json', '```'], '', $contentStr);

            AiTransaction::logAndDeduct($user->id, 'attendance_ai_predictive', $cost, 'AI Predictive Analytics (Absensi)');

            return response()->json([
                'status' => 'success',
                'data' => json_decode($contentStr, true),
                'cost' => $cost,
                'remaining_balance' => $user->credit_balance - $cost
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * 3. Smart Approval Izin & Cuti
     */
    public function smartApproval(Request $request)
    {
        try {
            $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date',
                'employee_id' => 'required|integer'
            ]);

            $cost = 150; // Rp 150 per request
            $user = Auth::user();

            if ($user->credit_balance < $cost) {
                return response()->json(['error' => 'Saldo tidak mencukupi (Butuh Rp ' . number_format($cost, 0, ',', '.') . '). Silakan top up.'], 402);
            }

            $systemPrompt = "Anda adalah Asisten Manajer HR. Analisa permintaan cuti ini terhadap jadwal. Apakah akan menyebabkan kekurangan staf di hari tersebut? Kembalikan JSON murni dengan key 'recommendation' (nilai: 'Aman Disetujui' atau 'Perlu Ditinjau') dan 'reason' (alasan spesifik). Jangan berikan teks lain selain JSON.";
            $prompt = "Karyawan ID {$request->employee_id} meminta cuti dari {$request->start_date} hingga {$request->end_date}. Tolong berikan rekomendasi.";

            $geminiResponse = Gemini::generateContent($user->id, $systemPrompt, $prompt, null, $user->name);
            $contentStr = $geminiResponse['choices'][0]['message']['content'] ?? '';

            if (empty($contentStr)) return response()->json(['error' => 'Gagal mendapatkan respon dari AI.'], 500);
            $contentStr = str_replace(['```json', '```'], '', $contentStr);

            AiTransaction::logAndDeduct($user->id, 'attendance_ai_smart_approval', $cost, 'AI Smart Approval (Cuti)');

            return response()->json([
                'status' => 'success',
                'data' => json_decode($contentStr, true),
                'cost' => $cost,
                'remaining_balance' => $user->credit_balance - $cost
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * 4. Smart Scheduling (Optimasi Jadwal)
     */
    public function generateSchedule(Request $request)
    {
        try {
            $cost = 500; // Rp 500 per generate
            $user = Auth::user();

            if ($user->credit_balance < $cost) {
                return response()->json(['error' => 'Saldo tidak mencukupi (Butuh Rp ' . number_format($cost, 0, ',', '.') . '). Silakan top up.'], 402);
            }

            $employeeIds = $request->input('employee_ids', []);
            $query = \Modules\Attendance\Models\AttendanceEmployee::where('user_id', $user->id)->select('id', 'name');
            
            if (!empty($employeeIds)) {
                $query->whereIn('id', $employeeIds);
            }
            
            $employees = $query->get()->toJson();
            
            $startDate = $request->input('start_date', today()->toDateString());
            $endDate = $request->input('end_date', today()->addDays(6)->toDateString());
            $mode = $request->input('mode', 'fill_empty'); // 'fill_empty' or 'overwrite_all'

            $diffDays = \Carbon\Carbon::parse($startDate)->diffInDays(\Carbon\Carbon::parse($endDate)) + 1;
            
            $systemPrompt = "Anda adalah AI HR Penjadwalan Cerdas. Buatlah jadwal acak yang adil untuk karyawan selama periode yang ditentukan. Pertimbangkan keseimbangan beban kerja. Kembalikan JSON murni berisi array objek dengan key 'employee_id', 'date' (YYYY-MM-DD), dan 'shift' (Pagi/Siang/Malam/Libur). Jangan berikan teks lain selain JSON.";
            $prompt = "Berikut adalah daftar karyawan: " . $employees . ". Tolong buatkan jadwal untuk $diffDays hari, dimulai dari tanggal $startDate hingga $endDate.";

            $geminiResponse = Gemini::generateContent($user->id, $systemPrompt, $prompt, null, $user->name);
            $contentStr = $geminiResponse['choices'][0]['message']['content'] ?? '';

            if (empty($contentStr)) return response()->json(['error' => 'Gagal mendapatkan respon dari AI.'], 500);
            
            // Extract JSON array using regex to avoid markdown formatting issues
            preg_match('/\[.*\]/s', $contentStr, $matches);
            $jsonString = $matches[0] ?? '[]';
            
            $schedules = json_decode($jsonString, true);
            if (is_array($schedules)) {
                foreach ($schedules as $s) {
                    if (!isset($s['employee_id']) || !isset($s['date'])) continue;
                    
                    // Check if schedule already exists
                    $existing = \Illuminate\Support\Facades\DB::table('hr_employee_schedules')
                        ->where('user_id', $user->id)
                        ->where('employee_id', $s['employee_id'])
                        ->where('date', $s['date'])
                        ->first();

                    // If mode is 'fill_empty' and schedule exists, skip it
                    if ($mode === 'fill_empty' && $existing) {
                        continue;
                    }

                    $isOff = isset($s['shift']) && strtolower($s['shift']) === 'libur';
                    $notes = $isOff ? 'Libur (AI)' : 'Shift ' . ($s['shift'] ?? 'Pagi') . ' (AI)';
                    \Illuminate\Support\Facades\DB::table('hr_employee_schedules')->updateOrInsert(
                        ['user_id' => $user->id, 'employee_id' => $s['employee_id'], 'date' => $s['date']],
                        [
                            'is_day_off' => $isOff,
                            'notes' => $notes,
                            'updated_at' => now()
                        ]
                    );
                }
            }

            AiTransaction::logAndDeduct($user->id, 'attendance_ai_scheduling', $cost, 'AI Smart Scheduling (Absensi)');

            return response()->json([
                'status' => 'success',
                'data' => json_decode($contentStr, true),
                'cost' => $cost,
                'remaining_balance' => $user->credit_balance - $cost
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Schedule AI Error: " . $e->getMessage());
            return response()->json(['status' => 'error', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * 5. Parse Document (KTP/CV Auto Fill)
     */
    public function parseDocument(Request $request)
    {
        try {
            $request->validate([
                'document' => 'required|file|max:3072'
            ]);

            $cost = 200; // Rp 200 per scan
            $user = Auth::user();

            if ($user->credit_balance < $cost) {
                return response()->json(['error' => 'Saldo tidak mencukupi (Butuh Rp ' . number_format($cost, 0, ',', '.') . '). Silakan top up.'], 402);
            }

            $file = $request->file('document');
            $mimeType = $file->getMimeType();
            $fileData = base64_encode(file_get_contents($file->getRealPath()));
            $imageData = "data:{$mimeType};base64,{$fileData}";

            $systemPrompt = "Anda adalah AI HR Assistant. Ekstrak data diri dari dokumen ini (KTP/CV). Kembalikan dalam format JSON murni dengan key: 'name', 'pin' (4 angka acak jika tidak ada), 'phone', 'address', 'department' (jika ada), 'position' (jika ada). Jangan berikan teks lain selain JSON murni.";
            $prompt = "Tolong ekstrak data dari dokumen ini.";

            $geminiResponse = Gemini::generateContent($user->id, $systemPrompt, $prompt, $imageData, $user->name);
            $contentStr = $geminiResponse['choices'][0]['message']['content'] ?? '';

            if (empty($contentStr)) return response()->json(['error' => 'Gagal mendapatkan respon dari AI.'], 500);
            $contentStr = str_replace(['```json', '```'], '', $contentStr);
            
            $parsedData = json_decode($contentStr, true);

            AiTransaction::logAndDeduct($user->id, 'attendance_ai_parse_doc', $cost, 'AI Ekstrak Data Karyawan');

            return response()->json([
                'status' => 'success',
                'data' => $parsedData,
                'cost' => $cost,
                'remaining_balance' => $user->credit_balance - $cost
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("AttendanceAiController Error: " . $e->getMessage() . " on line " . $e->getLine());
            return response()->json(['status' => 'error', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * 6. Flight Risk Predictor
     */
    public function flightRisk(Request $request)
    {
        try {
            $request->validate([
                'employee_id' => 'required|integer'
            ]);

            $cost = 150; 
            $user = Auth::user();

            if ($user->credit_balance < $cost) {
                return response()->json(['error' => 'Saldo tidak mencukupi (Butuh Rp ' . number_format($cost, 0, ',', '.') . '). Silakan top up.'], 402);
            }

            $employee = \Modules\Attendance\Models\AttendanceEmployee::where('user_id', $user->id)->findOrFail($request->employee_id);
            $last90Days = now()->subDays(90);
            $logs = \Modules\Attendance\Models\AttendanceLog::where('user_id', $user->id)
                ->where('employee_id', $employee->id)
                ->whereDate('date', '>=', $last90Days)
                ->get();
            
            $logSummary = [
                'total_hadir' => $logs->count(),
                'total_telat' => $logs->where('status_in', 'Telat')->count(),
                'total_lembur' => $logs->where('is_overtime', true)->count(),
            ];

            $systemPrompt = "Anda adalah Analis SDM Cerdas. Hitung Flight Risk (risiko resign) karyawan ini berdasarkan data absensi 90 hari terakhir. Kembalikan format JSON murni dengan key 'risk_level' (Rendah/Sedang/Tinggi), 'percentage' (angka 0-100), dan 'analysis_reason' (alasan singkat). Jangan berikan teks lain selain JSON.";
            $prompt = "Nama: {$employee->name}, Jabatan: {$employee->position}. Data 90 hari: " . json_encode($logSummary);

            $geminiResponse = Gemini::generateContent($user->id, $systemPrompt, $prompt, null, $user->name);
            $contentStr = $geminiResponse['choices'][0]['message']['content'] ?? '';

            if (empty($contentStr)) return response()->json(['error' => 'Gagal mendapatkan respon dari AI.'], 500);
            $contentStr = str_replace(['```json', '```'], '', $contentStr);

            AiTransaction::logAndDeduct($user->id, 'attendance_ai_flight_risk', $cost, 'AI Prediksi Flight-Risk');

            return response()->json([
                'status' => 'success',
                'data' => json_decode($contentStr, true),
                'cost' => $cost,
                'remaining_balance' => $user->credit_balance - $cost
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * 7. Generate KPI & JobDesc
     */
    public function generateKpi(Request $request)
    {
        try {
            $request->validate([
                'employee_id' => 'required|integer'
            ]);

            $cost = 250; 
            $user = Auth::user();

            if ($user->credit_balance < $cost) {
                return response()->json(['error' => 'Saldo tidak mencukupi (Butuh Rp ' . number_format($cost, 0, ',', '.') . '). Silakan top up.'], 402);
            }

            $employee = \Modules\Attendance\Models\AttendanceEmployee::where('user_id', $user->id)->findOrFail($request->employee_id);

            $systemPrompt = "Anda adalah Konsultan HR. Buatkan Deskripsi Pekerjaan (JobDesc) dan Indikator Kinerja Utama (KPI) profesional untuk karyawan ini. Kembalikan format JSON murni dengan key 'job_descriptions' (array of strings, 3-5 poin) dan 'kpis' (array of strings, 3-5 poin). Jangan berikan teks lain selain JSON.";
            $prompt = "Nama: {$employee->name}, Jabatan: {$employee->position}, Departemen: {$employee->department}. Buatkan JobDesc dan KPI.";

            $geminiResponse = Gemini::generateContent($user->id, $systemPrompt, $prompt, null, $user->name);
            $contentStr = $geminiResponse['choices'][0]['message']['content'] ?? '';

            if (empty($contentStr)) return response()->json(['error' => 'Gagal mendapatkan respon dari AI.'], 500);
            $contentStr = str_replace(['```json', '```'], '', $contentStr);

            AiTransaction::logAndDeduct($user->id, 'attendance_ai_generate_kpi', $cost, 'AI Generator KPI & JobDesc');

            return response()->json([
                'status' => 'success',
                'data' => json_decode($contentStr, true),
                'cost' => $cost,
                'remaining_balance' => $user->credit_balance - $cost
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
    /**
     * 8. Generate Document Template (HR Copilot)
     */
    public function generateDocumentTemplate(Request $request)
    {
        try {
            $request->validate([
                'prompt' => 'required|string'
            ]);

            $cost = 100; 
            $user = Auth::user();

            if ($user->credit_balance < $cost) {
                return response()->json(['error' => 'Saldo tidak mencukupi (Butuh Rp ' . number_format($cost, 0, ',', '.') . '). Silakan top up.'], 402);
            }

            $systemPrompt = "Anda adalah AI HR Document Generator profesional. Tugas Anda adalah membuatkan draf dokumen HR (seperti Surat Peringatan, Perjanjian Kerja, Pengumuman, dll) berdasarkan permintaan pengguna. Gunakan format Markdown untuk menebalkan teks yang penting, atau untuk membuat list/tabel jika diperlukan. Buat dokumennya resmi, profesional, dan berbahasa Indonesia yang baku.";
            $prompt = $request->input('prompt');

            $geminiResponse = Gemini::generateContent($user->id, $systemPrompt, $prompt, null, $user->name);
            $contentStr = $geminiResponse['choices'][0]['message']['content'] ?? '';

            if (empty($contentStr)) return response()->json(['error' => 'Gagal mendapatkan respon dari AI.'], 500);

            AiTransaction::logAndDeduct($user->id, 'attendance_ai_generate_template', $cost, 'AI HR Document Generator');

            return response()->json([
                'status' => 'success',
                'data' => [
                    'document_markdown' => $contentStr
                ],
                'cost' => $cost,
                'remaining_balance' => $user->credit_balance - $cost
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
