<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$employee = new \stdClass();
$employee->name = 'Budi Gunawan';
$employee->position = 'Manajer HRD';
$employee->department_or_class = 'Human Resources';
$employee->employee_id_number = 'EMP-2026-001';

$pdfData = [
    'company_name' => 'PT AiWhat Teknologi Nusantara',
    'company_logo' => 'https://aiwhat.in/assets/images/logo.png', // Or null
    'employee' => $employee,
    'period' => 'Juni 2026',
    'gaji_pokok' => 5000000,
    'overtime_hours' => 10,
    'upah_lembur' => 250000,
    'late_min' => 45,
    'denda_telat' => 45000,
    'alpha_days' => 1,
    'denda_mangkir' => 100000,
    'bonus_pct' => 100,
    'bonus_amount' => 500000,
    'clean_salary' => 5605000,
    'theme_color' => '#2563eb',
    'signature_name' => 'Budi Gunawan - Direktur Utama',
    'footer_text' => 'Dokumen slip gaji ini diterbitkan secara otomatis oleh Sistem HRIS AiWhat. Dokumen ini sah dan tidak memerlukan cap perusahaan.'
];

$pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.salary_slip', $pdfData);
file_put_contents(public_path('storage/slips/preview_slip_gaji.pdf'), $pdf->output());
echo "PDF created at " . url('storage/slips/preview_slip_gaji.pdf') . "\n";
