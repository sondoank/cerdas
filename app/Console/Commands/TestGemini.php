<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Modules\Attendance\Models\AttendanceEmployee;
use Illuminate\Support\Facades\DB;

class TestGemini extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:gemini';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $user = User::where('name', 'like', '%Sony%')->first();
        if (!$user) return;
        
        $employees = AttendanceEmployee::where('user_id', $user->id)->select('id', 'name')->get()->toJson();
        $systemPrompt = "Anda adalah AI HR Penjadwalan Cerdas. Buatlah jadwal acak yang adil untuk karyawan selama 7 hari ke depan. Pertimbangkan keseimbangan beban kerja. Kembalikan JSON murni berisi array objek dengan key 'employee_id', 'date' (YYYY-MM-DD), dan 'shift' (Pagi/Siang/Malam/Libur). Jangan berikan teks lain selain JSON.";
        $prompt = "Berikut adalah daftar karyawan: " . $employees . ". Tolong buatkan jadwal untuk 7 hari dimulai dari " . today()->toDateString();
        
        $resp = \App\Helpers\Gemini::generateContent($user->id, $prompt, $systemPrompt, null, $user->name);
        $contentStr = $resp['choices'][0]['message']['content'] ?? '';
        
        preg_match('/\[.*\]/s', $contentStr, $matches);
        $jsonString = $matches[0] ?? '[]';
        $schedules = json_decode($jsonString, true);
        
        if (is_array($schedules) && count($schedules) > 0) {
            foreach ($schedules as $s) {
                if (!isset($s['employee_id']) || !isset($s['date'])) continue;
                $isOff = isset($s['shift']) && strtolower($s['shift']) === 'libur';
                $notes = $isOff ? 'Libur (AI)' : 'Shift ' . ($s['shift'] ?? 'Pagi') . ' (AI)';
                
                DB::table('hr_employee_schedules')->updateOrInsert(
                    ['user_id' => $user->id, 'employee_id' => $s['employee_id'], 'date' => $s['date']],
                    ['is_day_off' => $isOff, 'notes' => $notes, 'updated_at' => now()]
                );
            }
            $this->info("INSERT SUCCESS: " . count($schedules) . " SCHEDULES");
        } else {
            $this->error("JSON INVALID OR EMPTY");
        }
    }
}
