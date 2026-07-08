<?php

namespace Modules\Attendance\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Modules\Attendance\Models\ManualPayrollEntry;
use Modules\Attendance\Models\AttendanceEmployee;

class ManualPayrollController extends Controller
{
    /**
     * Get manual payroll entries for a given period
     */
    public function index(Request $request)
    {
        $userId = Auth::id();
        $year   = $request->input('year', now()->year);
        $month  = $request->input('month', now()->month);

        $entries = ManualPayrollEntry::where('user_id', $userId)
            ->where('period_year', $year)
            ->where('period_month', $month)
            ->get()
            ->keyBy('employee_id');

        return response()->json([
            'success' => true,
            'data'    => $entries,
        ]);
    }

    /**
     * Save (upsert) manual payroll entries for multiple employees at once
     */
    public function store(Request $request)
    {
        $userId = Auth::id();

        $validator = Validator::make($request->all(), [
            'year'                      => 'required|integer|min:2020|max:2099',
            'month'                     => 'required|integer|min:1|max:12',
            'entries'                   => 'required|array',
            'entries.*.employee_id'     => 'required|integer',
            'entries.*.days_present'    => 'required|integer|min:0',
            'entries.*.overtime_hours'  => 'required|numeric|min:0',
            'entries.*.late_minutes'    => 'required|integer|min:0',
            'entries.*.days_absent'     => 'required|integer|min:0',
            'entries.*.bonus_pct'       => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        $year  = (int) $request->input('year');
        $month = (int) $request->input('month');

        foreach ($request->input('entries') as $entry) {
            ManualPayrollEntry::updateOrCreate(
                [
                    'user_id'      => $userId,
                    'employee_id'  => (int) $entry['employee_id'],
                    'period_year'  => $year,
                    'period_month' => $month,
                ],
                [
                    'days_present'   => (int) $entry['days_present'],
                    'overtime_hours' => (float) $entry['overtime_hours'],
                    'late_minutes'   => (int) $entry['late_minutes'],
                    'days_absent'    => (int) $entry['days_absent'],
                    'bonus_pct'      => (float) ($entry['bonus_pct'] ?? 0),
                    'source'         => 'manual',
                ]
            );
        }

        return response()->json(['success' => true, 'message' => 'Data payroll manual berhasil disimpan.']);
    }

    /**
     * Import payroll data from CSV file
     */
    public function importCsv(Request $request)
    {
        $userId = Auth::id();

        $validator = Validator::make($request->all(), [
            'file'  => 'required|file|mimes:xlsx,xls,csv|max:5120',
            'year'  => 'required|integer|min:2020|max:2099',
            'month' => 'required|integer|min:1|max:12',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        $year  = (int) $request->input('year');
        $month = (int) $request->input('month');
        $file  = $request->file('file');

        try {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray();
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal membaca file Excel/CSV: ' . $e->getMessage()], 422);
        }

        if (count($rows) < 2) {
            return response()->json(['success' => false, 'message' => 'File kosong atau tidak memiliki data.'], 422);
        }

        // Get header row
        $headerRow = array_shift($rows);
        $headerMap = [];
        foreach ($headerRow as $index => $colName) {
            if (!empty($colName)) {
                $headerMap[strtolower(trim($colName))] = $index;
            }
        }

        // Check mandatory columns
        $mandatoryCols = ['id_karyawan', 'nama', 'phone', 'hadir'];
        foreach ($mandatoryCols as $mCol) {
            if (!isset($headerMap[$mCol])) {
                return response()->json(['success' => false, 'message' => "Kolom wajib '{$mCol}' tidak ditemukan di baris header (baris pertama)."], 422);
            }
        }

        // Get all employees for this user to match by ID_Karyawan
        $employees = AttendanceEmployee::where('user_id', $userId)->get();
        $employeeMap = [];
        foreach ($employees as $emp) {
            if (!empty($emp->employee_id_number)) {
                $employeeMap[strtolower(trim($emp->employee_id_number))] = $emp->id;
            }
        }

        $imported = 0;
        $skipped  = [];

        $rowNum = 1; // 1 for header
        foreach ($rows as $cols) {
            $rowNum++;
            
            // Check if row is completely empty
            $isEmptyRow = true;
            foreach ($cols as $col) {
                if ($col !== null && trim($col) !== '') {
                    $isEmptyRow = false;
                    break;
                }
            }
            if ($isEmptyRow) continue;

            $idKaryawan = $cols[$headerMap['id_karyawan']] ?? null;
            $nama = $cols[$headerMap['nama']] ?? null;
            $hadir = $cols[$headerMap['hadir']] ?? null;

            // Skip if ID Karyawan or nama or hadir is missing
            if (empty(trim((string)$idKaryawan)) || empty(trim((string)$nama)) || trim((string)$hadir) === '') {
                $skipped[] = "Baris {$rowNum}: Kolom wajib (ID_Karyawan/nama/hadir) ada yang kosong";
                continue;
            }

            $idKaryawanKey = strtolower(trim((string)$idKaryawan));
            if (!isset($employeeMap[$idKaryawanKey])) {
                $skipped[] = "Baris {$rowNum}: Karyawan dengan ID '{$idKaryawan}' tidak ditemukan di sistem";
                continue;
            }

            $empId = $employeeMap[$idKaryawanKey];

            $lembur = isset($headerMap['lembur']) ? ($cols[$headerMap['lembur']] ?? 0) : 0;
            $telat = isset($headerMap['telat']) ? ($cols[$headerMap['telat']] ?? 0) : 0;
            $mangkir = isset($headerMap['mangkir']) ? ($cols[$headerMap['mangkir']] ?? 0) : 0;
            $bonus = isset($headerMap['bonus_kpi']) ? ($cols[$headerMap['bonus_kpi']] ?? 0) : 0;

            ManualPayrollEntry::updateOrCreate(
                [
                    'user_id'      => $userId,
                    'employee_id'  => $empId,
                    'period_year'  => $year,
                    'period_month' => $month,
                ],
                [
                    'days_present'   => (int) $hadir,
                    'overtime_hours' => (float) ($lembur === '' || $lembur === null ? 0 : $lembur),
                    'late_minutes'   => (int) ($telat === '' || $telat === null ? 0 : $telat),
                    'days_absent'    => (int) ($mangkir === '' || $mangkir === null ? 0 : $mangkir),
                    'bonus_pct'      => (float) ($bonus === '' || $bonus === null ? 0 : $bonus),
                    'source'         => 'excel_import',
                ]
            );
            $imported++;
        }

        $msg = "{$imported} data karyawan berhasil diimpor.";
        if (count($skipped) > 0) {
            $msg .= " " . count($skipped) . " baris dilewati: " . implode('; ', array_slice($skipped, 0, 5));
        }

        return response()->json(['success' => true, 'message' => $msg, 'imported' => $imported, 'skipped' => $skipped]);
    }

    /**
     * Download CSV template with employee identity columns.
     * Auto-fills existing employee data if available.
     */
    public function downloadTemplate()
    {
        $userId = Auth::id();
        $employees = AttendanceEmployee::where('user_id', $userId)->get();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Manual Payroll');

        // Headers
        $headers = [
            'ID_Karyawan', 'nama', 'departemen', 'jabatan', 'phone', 
            'hadir', 'lembur', 'telat', 'mangkir', 'bonus_kpi'
        ];

        // Apply headers
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $col++;
        }

        // Style header row (Black background, white text)
        $headerStyleArray = [
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF000000'],
            ],
        ];
        $sheet->getStyle('A1:J1')->applyFromArray($headerStyleArray);

        // Style mandatory columns (Red background, black text for data rows)
        $mandatoryStyleArray = [
            'font' => [
                'color' => ['argb' => 'FF000000'],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFFF0000'], // Standard Red
            ],
        ];

        $row = 2;
        if ($employees->isEmpty()) {
            // Sample Data
            $sheet->setCellValue('A2', 'NIP001');
            $sheet->setCellValue('B2', 'Budi Santoso');
            $sheet->setCellValue('C2', 'IT');
            $sheet->setCellValue('D2', 'Staff');
            $sheet->setCellValue('E2', '628123456789');
            $sheet->setCellValue('F2', 22);
            $sheet->setCellValue('G2', 8);
            $sheet->setCellValue('H2', 30);
            $sheet->setCellValue('I2', 1);
            $sheet->setCellValue('J2', 5);

            $sheet->setCellValue('A3', 'NIP002');
            $sheet->setCellValue('B3', 'Siti Rahayu');
            $sheet->setCellValue('C3', 'HRD');
            $sheet->setCellValue('D3', 'Manager');
            $sheet->setCellValue('E3', '628198765432');
            $sheet->setCellValue('F3', 20);
            $sheet->setCellValue('G3', 4);
            $sheet->setCellValue('H3', 0);
            $sheet->setCellValue('I3', 0);
            $sheet->setCellValue('J3', 10);
            
            // Apply mandatory style to sample rows
            $sheet->getStyle('A2:A3')->applyFromArray($mandatoryStyleArray);
            $sheet->getStyle('B2:B3')->applyFromArray($mandatoryStyleArray);
            $sheet->getStyle('E2:E3')->applyFromArray($mandatoryStyleArray);
            $sheet->getStyle('F2:F3')->applyFromArray($mandatoryStyleArray);
        } else {
            foreach ($employees as $emp) {
                // Auto-fill existing employee data
                $sheet->setCellValueExplicit('A' . $row, $emp->employee_id_number, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValueExplicit('B' . $row, $emp->name, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValueExplicit('C' . $row, $emp->department_or_class, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValueExplicit('D' . $row, $emp->position, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValueExplicit('E' . $row, $emp->phone, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                
                // Hadir default 0, the rest can be left empty as requested
                $sheet->setCellValue('F' . $row, 0); 
                
                $row++;
            }
            // Apply mandatory style to all data rows
            if ($row > 2) {
                $lastRow = $row - 1;
                $sheet->getStyle('A2:A' . $lastRow)->applyFromArray($mandatoryStyleArray);
                $sheet->getStyle('B2:B' . $lastRow)->applyFromArray($mandatoryStyleArray);
                $sheet->getStyle('E2:E' . $lastRow)->applyFromArray($mandatoryStyleArray);
                $sheet->getStyle('F2:F' . $lastRow)->applyFromArray($mandatoryStyleArray);
            }
        }

        // Auto-size columns
        foreach (range('A', 'J') as $colId) {
            $sheet->getColumnDimension($colId)->setAutoSize(true);
        }

        // Create temporary file and stream it
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $fileName = 'template_payroll_manual.xlsx';
        $tempFile = tempnam(sys_get_temp_dir(), $fileName);
        $writer->save($tempFile);

        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }
}
