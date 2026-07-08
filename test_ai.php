<?php
$user = \App\Models\User::first();
$employees = \Modules\Attendance\Models\AttendanceEmployee::where('user_id', $user->id)->select('id', 'name')->get()->toJson();
$systemPrompt = "Anda adalah AI HR Penjadwalan Cerdas. Buatlah jadwal acak yang adil untuk karyawan selama 7 hari ke depan. Pertimbangkan keseimbangan beban kerja. Kembalikan JSON murni berisi array objek dengan key 'employee_id', 'date' (YYYY-MM-DD), dan 'shift' (Pagi/Siang/Malam/Libur). Jangan berikan teks lain selain JSON.";
$prompt = "Berikut adalah daftar karyawan: " . $employees . ". Tolong buatkan jadwal untuk 7 hari dimulai dari " . today()->toDateString();
$resp = \App\Helpers\Gemini::generateContent($user->id, $prompt, $systemPrompt, null, $user->name);
$contentStr = $resp['choices'][0]['message']['content'] ?? '';
echo "Content length: " . strlen($contentStr) . "\n";
echo substr($contentStr, -100) . "\n"; // See end of string
preg_match('/\[.*\]/s', $contentStr, $matches);
$jsonString = $matches[0] ?? '[]';
$schedules = json_decode($jsonString, true);
if (is_array($schedules)) {
    echo "DECODED! count: " . count($schedules) . "\n";
} else {
    echo "DECODE FAILED: " . json_last_error_msg() . "\n";
}
