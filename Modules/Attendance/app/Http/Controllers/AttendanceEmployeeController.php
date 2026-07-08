<?php

namespace Modules\Attendance\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Attendance\Models\AttendanceEmployee;
use Modules\Attendance\Models\AttendanceCommand;

class AttendanceEmployeeController extends Controller
{
    /**
     * Tampilan Utama Manajemen Karyawan / Siswa
     */
    public function index()
    {
        $userId = auth()->id();
        $employees = AttendanceEmployee::where('user_id', $userId)->orderBy('created_at', 'desc')->get();

        return Inertia::render('Attendance::Employees/Index', [
            'employees' => $employees,
        ]);
    }

    /**
     * Mendapatkan daftar semua kontak dari CRM untuk dipasang di dropdown Vue
     */
    public function getCrmContacts()
    {
        $userId = auth()->id();
        $tableName = "zu{$userId}_contacts";
        if (\Illuminate\Support\Facades\Schema::hasTable($tableName)) {
            $contacts = \Illuminate\Support\Facades\DB::table($tableName)
                ->select('id', 'name', 'phone', 'email')
                ->orderBy('name', 'asc')
                ->get();
            return response()->json($contacts);
        }
        return response()->json([]);
    }

    /**
     * Simpan Karyawan / Siswa Baru & Sinkronkan ke CRM
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'                 => 'required|string|max:255',
            'pin'                  => 'nullable|string|max:50',
            'phone'                => 'nullable|string|max:25',
            'parent_phone'         => 'nullable|string|max:25',
            'email'                => 'nullable|email|max:255',
            'department_or_class'  => 'nullable|string|max:100',
            'position'             => 'nullable|string|max:100',
            'contact_id'           => 'nullable|integer',
            // Sprint A
            'nik_ktp'              => 'nullable|string|max:20',
            'npwp'                 => 'nullable|string|max:25',
            'birth_date'           => 'nullable|date',
            'gender'               => 'nullable|in:L,P',
            'address'              => 'nullable|string',
            'emergency_contact'    => 'nullable|string|max:100',
            'emergency_phone'      => 'nullable|string|max:25',
            'employment_status'    => 'nullable|in:kontrak,tetap,magang,freelance',
            'joined_date'          => 'nullable|date',
            'contract_end_date'    => 'nullable|date',
            'employee_id_number'   => 'nullable|string|max:30',
            'basic_salary_override'=> 'nullable|numeric',
            'photo_profile'        => 'nullable|image|max:2048',
            'photo_ktp'            => 'nullable|image|max:2048',
            'photo_ijazah'         => 'nullable|file|max:5120',
            // Regional Fields
            'nationality'          => 'nullable|in:WNI,WNA',
            'province_id'          => 'nullable|string|max:2|exists:provinsis,id',
            'city_id'              => 'nullable|string|max:4|exists:kabupatens,id',
            'district_id'          => 'nullable|string|max:7|exists:kecamatans,id',
            'village_id'           => 'nullable|string|max:10',
            // Custom Salary Components
            'custom_salary_components' => 'nullable|array',
            'kasbon_balance'       => 'nullable|numeric|min:0',
            'ptkp_status'          => 'nullable|string|max:10',
            // Salary Group
            'salary_group_id'      => 'nullable|integer|exists:hr_salary_groups,id',
        ]);

        $userId = auth()->id();

        $pin = $request->pin;
        if (empty($pin)) {
            // Generate sequential PIN
            $maxPin = \Modules\Attendance\Models\AttendanceEmployee::where('user_id', $userId)->max(\Illuminate\Support\Facades\DB::raw('CAST(pin AS UNSIGNED)'));
            $pin = (string)($maxPin ? ((int)$maxPin + 1) : 1001);
        }

        $exists = AttendanceEmployee::where('user_id', $userId)->where('pin', $pin)->exists();
        if ($exists) {
            return redirect()->back()->withErrors(['pin' => 'PIN/ID Sidik Jari sudah digunakan oleh karyawan lain.']);
        }

        // CRM Sync (Mandatory)
        $contactId = $request->contact_id;
        $formattedPhone = $request->phone ? \App\Helpers\MyFunction::phone_format($request->phone) : null;
        $tableName = "zu{$userId}_contacts";
        if (\Illuminate\Support\Facades\Schema::hasTable($tableName)) {
            $categoryVal = ($request->position && strtolower($request->position) === 'siswa') ? 'Student' : 'Attendance';
            $tagVal = $request->position ?: 'Karyawan';
            
            if ($contactId) {
                // Update existing
                \Illuminate\Support\Facades\DB::table($tableName)->where('id', $contactId)->update([
                    'name' => $request->name,
                    'phone' => $formattedPhone,
                    'category' => $categoryVal,
                    'tags' => $tagVal,
                    'parameter_1' => $request->employee_id_number,
                    'pekerjaan' => $request->position ?: $request->department_or_class,
                    'jenis_kelamin' => $request->gender,
                    'tgl_lahir' => $request->birth_date,
                    'alamat' => $request->address,
                    'updated_at' => now()
                ]);
            } else {
                // If phone is provided, check if existing
                $existing = null;
                if ($formattedPhone) {
                    $existing = \Illuminate\Support\Facades\DB::table($tableName)->where('phone', $formattedPhone)->first();
                }
                
                if ($existing) {
                    $contactId = $existing->id;
                    \Illuminate\Support\Facades\DB::table($tableName)->where('id', $contactId)->update([
                        'name' => $request->name,
                        'category' => $categoryVal,
                        'tags' => $tagVal,
                        'parameter_1' => $request->employee_id_number,
                        'pekerjaan' => $request->position ?: $request->department_or_class,
                        'jenis_kelamin' => $request->gender,
                        'tgl_lahir' => $request->birth_date,
                        'alamat' => $request->address,
                        'updated_at' => now()
                    ]);
                } else {
                    $contactId = \Illuminate\Support\Facades\DB::table($tableName)->insertGetId([
                        'name' => $request->name,
                        'phone' => $formattedPhone,
                        'category' => $categoryVal,
                        'tags' => $tagVal,
                        'parameter_1' => $request->employee_id_number,
                        'pekerjaan' => $request->position ?: $request->department_or_class,
                        'jenis_kelamin' => $request->gender,
                        'tgl_lahir' => $request->birth_date,
                        'alamat' => $request->address,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
            }
        }

        // File Uploads
        $photoProfile = $request->hasFile('photo_profile') ? $request->file('photo_profile')->store("hr_docs/{$userId}", 'public') : null;
        $photoKtp     = $request->hasFile('photo_ktp')     ? $request->file('photo_ktp')->store("hr_docs/{$userId}", 'public') : null;
        $photoIjazah  = $request->hasFile('photo_ijazah')  ? $request->file('photo_ijazah')->store("hr_docs/{$userId}", 'public') : null;

        $employee = AttendanceEmployee::create([
            'user_id'              => $userId,
            'contact_id'           => $contactId,
            'name'                 => $request->name,
            'phone'                => $request->phone ? \App\Helpers\MyFunction::phone_format($request->phone) : null,
            'email'                => $request->email,
            'pin'                  => $request->pin,
            'department_or_class'  => $request->department_or_class,
            'position'             => $request->position,
            'parent_phone'         => $request->parent_phone ? \App\Helpers\MyFunction::phone_format($request->parent_phone) : null,
            // Sprint A
            'nik_ktp'              => $request->nik_ktp,
            'npwp'                 => $request->npwp,
            'birth_date'           => $request->birth_date,
            'gender'               => $request->gender,
            'address'              => $request->address,
            'emergency_contact'    => $request->emergency_contact,
            'emergency_phone'      => $request->emergency_phone ? \App\Helpers\MyFunction::phone_format($request->emergency_phone) : null,
            'employment_status'    => $request->employment_status ?? 'tetap',
            'joined_date'          => $request->joined_date,
            'contract_end_date'    => $request->contract_end_date,
            'employee_id_number'   => $request->employee_id_number,
            'basic_salary_override'=> $request->basic_salary_override,
            'photo_profile'        => $photoProfile,
            'photo_ktp'            => $photoKtp,
            'photo_ijazah'         => $photoIjazah,
            'bank_name'            => $request->bank_name,
            'bank_account_number'  => $request->bank_account_number,
            'bank_account_holder'  => $request->bank_account_holder,
            // Regional Fields
            'nationality'          => $request->nationality ?? 'WNI',
            'province_id'          => $request->province_id,
            'city_id'              => $request->city_id,
            'district_id'          => $request->district_id,
            'villge_id'            => $request->village_id,
            'custom_salary_components' => $request->custom_salary_components,
            'salary_group_id'      => $request->salary_group_id,
            'kasbon_balance'       => $request->kasbon_balance ?? 0,
            'ptkp_status'          => $request->ptkp_status ?? 'TK/0',
        ]);

        $devices = \Modules\Attendance\Models\AttendanceDevice::where('user_id', $userId)->get();
        foreach ($devices as $device) {
            AttendanceCommand::create(['device_sn' => $device->sn, 'user_id' => $userId, 'command_content' => "DATA USER PIN={$employee->pin}|Name={$employee->name}|Pri=0|Pass=", 'return_code' => 0]);
        }

        return redirect()->back();
    }

    /**
     * Perbarui Karyawan / Siswa & Sinkronkan ke CRM
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'                 => 'required|string|max:255',
            'pin'                  => 'required|string|max:50',
            'phone'                => 'nullable|string|max:25',
            'parent_phone'         => 'nullable|string|max:25',
            'email'                => 'nullable|email|max:255',
            'department_or_class'  => 'nullable|string|max:100',
            'position'             => 'nullable|string|max:100',
            'contact_id'           => 'nullable|integer',
            'nik_ktp'              => 'nullable|string|max:20',
            'npwp'                 => 'nullable|string|max:25',
            'birth_date'           => 'nullable|date',
            'gender'               => 'nullable|in:L,P',
            'address'              => 'nullable|string',
            'emergency_contact'    => 'nullable|string|max:100',
            'emergency_phone'      => 'nullable|string|max:25',
            'employment_status'    => 'nullable|in:kontrak,tetap,magang,freelance',
            'joined_date'          => 'nullable|date',
            'contract_end_date'    => 'nullable|date',
            'employee_id_number'   => 'nullable|string|max:30',
            'basic_salary_override'=> 'nullable|numeric',
            'photo_profile'        => 'nullable|image|max:2048',
            'photo_ktp'            => 'nullable|image|max:2048',
            'photo_ijazah'         => 'nullable|file|max:5120',
            'bank_name'            => 'nullable|string|max:100',
            'bank_account_number'  => 'nullable|string|max:50',
            'bank_account_holder'  => 'nullable|string|max:100',
            // Regional Fields
            'nationality'          => 'nullable|in:WNI,WNA',
            'province_id'          => 'nullable|string|max:2|exists:provinsis,id',
            'city_id'              => 'nullable|string|max:4|exists:kabupatens,id',
            'district_id'          => 'nullable|string|max:7|exists:kecamatans,id',
            'village_id'           => 'nullable|string|max:10',
            // Custom Salary Components
            'custom_salary_components' => 'nullable|array',
            'kasbon_balance'       => 'nullable|numeric|min:0',
            'ptkp_status'          => 'nullable|string|max:10',
            // Salary Group
            'salary_group_id'      => 'nullable|integer|exists:hr_salary_groups,id',
        ]);

        $userId = auth()->id();
        $employee = AttendanceEmployee::where('user_id', $userId)->findOrFail($id);

        $pin = $request->pin;
        if (empty($pin)) {
            $pin = $employee->pin; // keep existing PIN if not provided
        }

        $exists = AttendanceEmployee::where('user_id', $userId)
            ->where('pin', $pin)
            ->where('id', '!=', $id)
            ->exists();
        if ($exists) {
            return redirect()->back()->withErrors(['pin' => 'PIN/ID Sidik Jari sudah digunakan oleh karyawan lain.']);
        }

        // CRM Sync (Mandatory)
        $contactId = $request->contact_id ?: $employee->contact_id;
        $formattedPhone = $request->phone ? \App\Helpers\MyFunction::phone_format($request->phone) : null;
        $tableName = "zu{$userId}_contacts";
        if (\Illuminate\Support\Facades\Schema::hasTable($tableName)) {
            $categoryVal = ($request->position && strtolower($request->position) === 'siswa') ? 'Student' : 'Attendance';
            $tagVal = $request->position ?: 'Karyawan';
            
            if ($contactId) {
                // Update existing
                \Illuminate\Support\Facades\DB::table($tableName)->where('id', $contactId)->update([
                    'name' => $request->name,
                    'phone' => $formattedPhone,
                    'category' => $categoryVal,
                    'tags' => $tagVal,
                    'parameter_1' => $request->employee_id_number,
                    'pekerjaan' => $request->position ?: $request->department_or_class,
                    'jenis_kelamin' => $request->gender,
                    'tgl_lahir' => $request->birth_date,
                    'alamat' => $request->address,
                    'updated_at' => now()
                ]);
            } else {
                // Check if existing by phone (if provided)
                $existing = null;
                if ($formattedPhone) {
                    $existing = \Illuminate\Support\Facades\DB::table($tableName)->where('phone', $formattedPhone)->first();
                }
                
                if ($existing) {
                    $contactId = $existing->id;
                    \Illuminate\Support\Facades\DB::table($tableName)->where('id', $contactId)->update([
                        'name' => $request->name,
                        'category' => $categoryVal,
                        'tags' => $tagVal,
                        'parameter_1' => $request->employee_id_number,
                        'pekerjaan' => $request->position ?: $request->department_or_class,
                        'jenis_kelamin' => $request->gender,
                        'tgl_lahir' => $request->birth_date,
                        'alamat' => $request->address,
                        'updated_at' => now()
                    ]);
                } else {
                    // Create new
                    $contactId = \Illuminate\Support\Facades\DB::table($tableName)->insertGetId([
                        'name' => $request->name,
                        'phone' => $formattedPhone,
                        'category' => $categoryVal,
                        'tags' => $tagVal,
                        'parameter_1' => $request->employee_id_number,
                        'pekerjaan' => $request->position ?: $request->department_or_class,
                        'jenis_kelamin' => $request->gender,
                        'tgl_lahir' => $request->birth_date,
                        'alamat' => $request->address,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
            }
        }

        // File Uploads (hanya timpa jika ada file baru)
        if ($request->hasFile('photo_profile')) $employee->photo_profile = $request->file('photo_profile')->store("hr_docs/{$userId}", 'public');
        if ($request->hasFile('photo_ktp'))     $employee->photo_ktp     = $request->file('photo_ktp')->store("hr_docs/{$userId}", 'public');
        if ($request->hasFile('photo_ijazah'))  $employee->photo_ijazah  = $request->file('photo_ijazah')->store("hr_docs/{$userId}", 'public');

        $employee->update([
            'contact_id'           => $contactId,
            'name'                 => $request->name,
            'phone'                => $request->phone ? \App\Helpers\MyFunction::phone_format($request->phone) : null,
            'email'                => $request->email,
            'pin'                  => $pin,
            'department_or_class'  => $request->department_or_class,
            'position'             => $request->position,
            'parent_phone'         => $request->parent_phone ? \App\Helpers\MyFunction::phone_format($request->parent_phone) : null,
            'nik_ktp'              => $request->nik_ktp,
            'npwp'                 => $request->npwp,
            'birth_date'           => $request->birth_date,
            'gender'               => $request->gender,
            'address'              => $request->address,
            'emergency_contact'    => $request->emergency_contact,
            'emergency_phone'      => $request->emergency_phone ? \App\Helpers\MyFunction::phone_format($request->emergency_phone) : null,
            'employment_status'    => $request->employment_status ?? $employee->employment_status,
            'joined_date'          => $request->joined_date,
            'contract_end_date'    => $request->contract_end_date,
            'employee_id_number'   => $request->employee_id_number,
            'basic_salary_override'=> $request->basic_salary_override,
            'bank_name'            => $request->bank_name,
            'bank_account_number'  => $request->bank_account_number,
            'bank_account_holder'  => $request->bank_account_holder,
            // Regional Fields
            'nationality'          => $request->nationality ?? 'WNI',
            'province_id'          => $request->province_id,
            'city_id'              => $request->city_id,
            'district_id'          => $request->district_id,
            'villge_id'            => $request->village_id,
            'custom_salary_components' => $request->custom_salary_components,
            'salary_group_id'      => $request->salary_group_id,
            'kasbon_balance'       => $request->kasbon_balance ?? 0,
            'ptkp_status'          => $request->ptkp_status ?? 'TK/0',
        ]);

        $devices = \Modules\Attendance\Models\AttendanceDevice::where('user_id', $userId)->get();
        foreach ($devices as $device) {
            AttendanceCommand::create(['device_sn' => $device->sn, 'user_id' => $userId, 'command_content' => "DATA USER PIN={$employee->pin}|Name={$employee->name}|Pri=0|Pass=", 'return_code' => 0]);
        }

        return redirect()->back();
    }

    /**
     * Hapus Karyawan / Siswa
     */
    public function destroy($id)
    {
        $userId = auth()->id();
        $employee = AttendanceEmployee::where('user_id', $userId)->findOrFail($id);

        // Kirim perintah hapus user di mesin ADMS
        $devices = \Modules\Attendance\Models\AttendanceDevice::where('user_id', $userId)->get();
        foreach ($devices as $device) {
            AttendanceCommand::create([
                'device_sn' => $device->sn,
                'user_id' => $userId,
                'command_content' => "DATA DELUSER PIN={$employee->pin}",
                'return_code' => 0,
            ]);
        }

        $employee->delete();

        return redirect()->back();
    }

    /**
     * Update the employee's face descriptor template.
     */
    public function updateFaceDescriptor(Request $request, $id)
    {
        $userId = auth()->id();
        $employee = AttendanceEmployee::where('user_id', $userId)->findOrFail($id);

        $request->validate([
            'face_descriptor' => 'nullable|string',
        ]);

        $employee->update([
            'face_descriptor' => $request->face_descriptor,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Template wajah berhasil disimpan.',
        ]);
    }
    /**
     * Download CSV template for importing employees
     */
    public function downloadImportTemplate(\Illuminate\Http\Request $request)
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $user = auth()->user();
        $profile = strtolower($user->industry_profile ?? 'corporate');
        $isEducation = in_array($profile, ['education', 'school', 'pendidikan', 'sekolah']);

        // Dynamic Headers based on industry profile
        $colDept = $isEducation ? 'Kelas / Jurusan' : 'Divisi / Departemen';
        $colPos = $isEducation ? 'Status (Guru/Siswa/Staf)' : 'Jabatan / Posisi';
        $colEmgName = $isEducation ? 'Nama Wali Murid' : 'Nama Kontak Darurat';
        $colEmgPhone = $isEducation ? 'No. HP Wali Murid' : 'No. HP Darurat';

        $isSimple = $request->query('type') === 'simple';
        $isAbsensi = $request->query('type') === 'absensi';

        if ($isAbsensi) {
            $headers = [
                'ID Karyawan', 'Nama Lengkap', 'PIN Mesin Absen', 'No. HP', $colEmgPhone,
                $colDept, $colPos, 'Status Karyawan', 'Tanggal Masuk'
            ];
        } else if ($isSimple) {
            $headers = [
                'ID Karyawan', 'Nama Lengkap', 'PIN Mesin Absen', 'No. HP', $colDept,
                $colPos, 'Email'
            ];
        } else {
            $headers = [
                'ID Karyawan', 'Nama Lengkap', 'PIN Mesin Absen', 'No. HP', $colDept,
                $colPos, 'Email', $colEmgPhone, 'NIK KTP', 'NPWP', 'Tanggal Lahir',
                'Jenis Kelamin', 'Alamat Lengkap', $colEmgName, 'Status', 'Tanggal Bergabung',
                'Akhir Kontrak', 'Override Gaji Pokok', 'Status PTKP', 'Nama Bank', 'No. Rekening Bank',
                'Saldo Kasbon Awal'
            ];
        }
        
        // Example Row
        $exDept = $isEducation ? 'Kelas 10 IPA 1' : 'IT & Development';
        $exPos = $isEducation ? 'Guru' : 'Staff IT';
        
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF4F46E5'], // Indigo-600
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],
        ];

        // Set headers
        foreach ($headers as $index => $header) {
            $col = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
            $sheet->setCellValue($col . '1', $header);
            $sheet->getColumnDimension($col)->setAutoSize(true);
            $sheet->getStyle($col . '1')->applyFromArray($headerStyle);
        }
        
        // Kunci Format Kolom (Agar Excel tidak asal mengubah angka panjang / tanggal)
        if ($isAbsensi) {
            $textColumns = [1, 3, 4, 5, 9];
        } else if ($isSimple) {
            $textColumns = [1, 3, 4];
        } else {
            $textColumns = [1, 3, 4, 8, 9, 10, 11, 16, 17, 21];
        }
        foreach ($textColumns as $colIndex) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex);
            $sheet->getStyle($colLetter . '2:' . $colLetter . '500')
                  ->getNumberFormat()
                  ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);
        }
        
        // Format Angka Rupiah
        // 18:Override Gaji, 22:Saldo Kasbon
        $currencyColumns = [18, 22];
        foreach ($currencyColumns as $colIndex) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex);
            $sheet->getStyle($colLetter . '2:' . $colLetter . '500')
                  ->getNumberFormat()
                  ->setFormatCode('#,##0');
        }
        
        // Example Row
        $exDept = $isEducation ? 'Kelas 10 IPA 1' : 'IT & Development';
        $exPos = $isEducation ? 'Guru' : 'Staff IT';
        
        if ($isAbsensi) {
            $exampleRow = [
                'EMP-001', 'Budi Santoso', '1001', '081234567890', '089876543210',
                $exDept, $exPos, 'tetap', '2023-01-10'
            ];
        } else if ($isSimple) {
            $exampleRow = [
                'EMP-001', 'Budi Santoso', '1001', '081234567890', $exDept,
                $exPos, 'budi@example.com'
            ];
        } else {
            $exampleRow = [
                'EMP-001', 'Budi Santoso', '1001', '081234567890', $exDept,
                $exPos, 'budi@example.com', '08987654321', '327101010101', '12.345.678.9-000.000', '1995-08-17',
                'L', 'Jl. Kebon Jeruk No. 5', 'Bapak Joko (Ayah)', 'tetap', '2023-01-10',
                '', '5000000', 'TK/0', 'BCA', '1234567890',
                '0'
            ];
        }
        
        foreach ($exampleRow as $index => $value) {
            $colIndex = $index + 1;
            $col = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex);
            
            if (in_array($colIndex, [18, 22])) {
                // Insert as number so currency format applies
                $sheet->setCellValue($col . '2', (int)$value);
            } else {
                $sheet->setCellValueExplicit($col . '2', $value, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            }
        }

        if (!$isSimple) {
            // Add Dropdowns (Data Validation) from row 2 to 500 for full template
            $validation = new \PhpOffice\PhpSpreadsheet\Cell\DataValidation();
            $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
            $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_INFORMATION);
            $validation->setAllowBlank(true);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setShowDropDown(true);

            if ($isAbsensi) {
                // Status in absensi template is column index 8 (H)
                $statusCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(8);
                $validationStatus = clone $validation;
                $validationStatus->setFormula1('"tetap,kontrak,magang,freelance"');
                for ($i = 2; $i <= 500; $i++) {
                    $sheet->getCell($statusCol . $i)->setDataValidation(clone $validationStatus);
                }
            } else {
                // Gender (Index 11: L, P)
                $genderCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(12);
                $validationGender = clone $validation;
                $validationGender->setFormula1('"L,P"');
                for ($i = 2; $i <= 500; $i++) {
                    $sheet->getCell($genderCol . $i)->setDataValidation(clone $validationGender);
                }

                // Status (Index 14: tetap, kontrak, magang, freelance)
                $statusCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(15);
                $validationStatus = clone $validation;
                $validationStatus->setFormula1('"tetap,kontrak,magang,freelance"');
                for ($i = 2; $i <= 500; $i++) {
                    $sheet->getCell($statusCol . $i)->setDataValidation(clone $validationStatus);
                }

                // PTKP (Index 18: TK/0, TK/1, K/0, etc.)
                $ptkpCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(19);
                $validationPtkp = clone $validation;
                $validationPtkp->setFormula1('"TK/0,TK/1,TK/2,TK/3,K/0,K/1,K/2,K/3,K/I/0,K/I/1,K/I/2,K/I/3"');
                for ($i = 2; $i <= 500; $i++) {
                    $sheet->getCell($ptkpCol . $i)->setDataValidation(clone $validationPtkp);
                }
            }
        }

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $fileName = ($isSimple ? 'Template_Absensi_Sederhana_' : 'Template_Data_Karyawan_Lengkap_') . ($isEducation ? 'Sekolah' : 'Perusahaan') . '.xlsx';
        $tempFile = tempnam(sys_get_temp_dir(), 'excel');
        $writer->save($tempFile);

        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }

    /**
     * Handle CSV import
     */
    public function importCsv(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt,xlsx,xls|max:10240'
        ]);

        $file = $request->file('file');
        $filePath = $file->getRealPath();
        
        $userId = auth()->id();
        $importedCount = 0;
        $errors = [];
        $rowNumber = 2; // Data starts at row 2
        $newPinsGenerated = [];

        $tableName = "zu{$userId}_contacts";
        $hasCrmTable = \Illuminate\Support\Facades\Schema::hasTable($tableName);

        $collection = (new \Rap2hpoutre\FastExcel\FastExcel)->import($filePath);
        $isAbsensiTemplate = $request->input('type') === 'absensi';

        $aiMapping = null;
        if ($request->input('use_ai') === 'true' && !$collection->isEmpty()) {
            $user = auth()->user();
            $cost = 250;
            if ($user->credit_balance >= $cost) {
                $firstRow = $collection->first();
                $headers = array_keys($firstRow);
                
                $sysInstruct = $isAbsensiTemplate 
                    ? "Map header Excel ini ke index (0-8): 0=ID Karyawan, 1=Nama, 2=PIN, 3=NoHP, 4=NoHPWali, 5=Departemen, 6=Jabatan, 7=StatusKerja, 8=TglMasuk. Return JSON murni dgn key=nama header aslinya, value=index angka (0-8). Jangan berikan teks lain selain JSON."
                    : "Map header Excel ini ke index (0-21) sesuai form HRD (0=ID, 1=Nama, 2=PIN, 3=HP, 4=Dept, 5=Posisi, dll). Return JSON murni dgn key=nama header, value=index angka. Jangan berikan teks lain selain JSON.";
                $prompt = "Headers: " . json_encode($headers);
                
                try {
                    $geminiResponse = \App\Helpers\Gemini::generateContent($user->id, $prompt, $sysInstruct, null, $user->name);
                    $contentStr = $geminiResponse['choices'][0]['message']['content'] ?? '';
                    $contentStr = str_replace(['```json', '```'], '', $contentStr);
                    $aiMapping = json_decode($contentStr, true);
                    
                    if (is_array($aiMapping)) {
                        \Modules\SettingAi\Models\AiTransaction::logAndDeduct($user->id, 'attendance_ai_smart_import', $cost, 'AI Smart Excel Mapping');
                    } else {
                        $aiMapping = null;
                    }
                } catch (\Exception $e) {
                    // fall back
                }
            }
        }

        foreach ($collection as $row) {
            // Using array_values to get by column index instead of header name, 
            // making it resilient to slight header name changes.
            $values = array_values($row);
            
            if ($aiMapping) {
                $newValues = array_fill(0, 22, '');
                foreach ($row as $header => $val) {
                    if (isset($aiMapping[$header]) && is_numeric($aiMapping[$header])) {
                        $newValues[(int)$aiMapping[$header]] = $val;
                    }
                }
                $values = $newValues;
            }

            // Ensure row has enough columns based on template
            if (count($values) < 2) {
                $rowNumber++;
                continue;
            }

            $isAbsensiTemplate = $request->input('type') === 'absensi';

            if ($isAbsensiTemplate) {
                $employeeId = trim($values[0] ?? '');
                $name = trim($values[1] ?? '');
                $pin = trim($values[2] ?? '');
                $phone = trim($values[3] ?? '');
                $parentPhone = trim($values[4] ?? '');
                $dept = trim($values[5] ?? '');
                $position = trim($values[6] ?? '');
                $status = trim(strtolower($values[7] ?? 'tetap'));
                $joinedDate = trim($values[8] ?? '');
                
                // Set default empty values for HRD fields
                $email = ''; $nikKtp = ''; $npwp = ''; $birthDate = '';
                $gender = 'L'; $address = ''; $emergencyContact = '';
                $contractEndDate = ''; $basicSalary = '';
                $ptkpStatus = 'TK/0'; $bankName = ''; $bankAccount = '';
                $kasbonBalance = '';
            } else {
                $employeeId = trim($values[0] ?? '');
                $name = trim($values[1] ?? '');
                $pin = trim($values[2] ?? '');
                $phone = trim($values[3] ?? '');
                $dept = trim($values[4] ?? '');
                $position = trim($values[5] ?? '');
                $email = trim($values[6] ?? '');
                $parentPhone = trim($values[7] ?? '');
                $nikKtp = trim($values[8] ?? '');
                $npwp = trim($values[9] ?? '');
                $birthDate = trim($values[10] ?? '');
                $gender = trim(strtoupper($values[11] ?? 'L'));
                $address = trim($values[12] ?? '');
                $emergencyContact = trim($values[13] ?? '');
            }

            if (!$isAbsensiTemplate) {
                $status = trim(strtolower($values[14] ?? 'tetap'));
                $joinedDate = trim($values[15] ?? '');
                $contractEndDate = trim($values[16] ?? '');
                $basicSalary = trim($values[17] ?? '');
                $ptkpStatus = trim(strtoupper($values[18] ?? 'TK/0'));
                $bankName = trim($values[19] ?? '');
                $bankAccount = trim($values[20] ?? '');
                $kasbonBalance = trim($values[21] ?? '');
            }
            
            if (!in_array($status, ['tetap', 'kontrak', 'magang', 'freelance'])) {
                $status = 'tetap';
            }
            if (!in_array($gender, ['L', 'P'])) {
                $gender = 'L';
            }

            if (empty($name)) {
                $errors[] = "Baris {$rowNumber}: Nama wajib diisi.";
                $rowNumber++;
                continue;
            }

            if (empty($pin)) {
                // Auto generate PIN for this row
                $maxPinQuery = \Modules\Attendance\Models\AttendanceEmployee::where('user_id', $userId)->max(\Illuminate\Support\Facades\DB::raw('CAST(pin AS UNSIGNED)'));
                $maxPin = $maxPinQuery ? ((int)$maxPinQuery + 1) : 1001;
                // Avoid conflicts with newly generated pins in this loop
                while (in_array((string)$maxPin, $newPinsGenerated)) {
                    $maxPin++;
                }
                $newPinsGenerated[] = (string)$maxPin;
                $pin = (string)$maxPin;
            }

            // Check duplicate PIN
            if (AttendanceEmployee::where('user_id', $userId)->where('pin', $pin)->exists()) {
                $errors[] = "Baris {$rowNumber}: PIN {$pin} sudah digunakan.";
                $rowNumber++;
                continue;
            }

            $contactId = null;
            $formattedPhone = $phone ? \App\Helpers\MyFunction::phone_format($phone) : null;
            $formattedParentPhone = $parentPhone ? \App\Helpers\MyFunction::phone_format($parentPhone) : null;

            // CRM Sync
            if ($hasCrmTable) {
                $categoryVal = ($position && strtolower($position) === 'siswa') ? 'Student' : 'Attendance';
                $tagVal = $position ?: 'Karyawan';

                $existing = null;
                if ($formattedPhone) {
                    $existing = \Illuminate\Support\Facades\DB::table($tableName)->where('phone', $formattedPhone)->first();
                }

                if ($existing) {
                    $contactId = $existing->id;
                    \Illuminate\Support\Facades\DB::table($tableName)->where('id', $contactId)->update([
                        'name' => $name,
                        'email' => $email ?: $existing->email,
                        'category' => $categoryVal,
                        'tags' => $tagVal,
                        'pekerjaan' => $position ?: $dept,
                        'jenis_kelamin' => $gender,
                        'tgl_lahir' => $birthDate ?: $existing->tgl_lahir,
                        'alamat' => $address ?: $existing->alamat,
                        'parameter_1' => $employeeId ?: $existing->parameter_1,
                        'updated_at' => now()
                    ]);
                } else {
                    $contactId = \Illuminate\Support\Facades\DB::table($tableName)->insertGetId([
                        'name' => $name,
                        'phone' => $formattedPhone,
                        'email' => $email,
                        'category' => $categoryVal,
                        'tags' => $tagVal,
                        'pekerjaan' => $position ?: $dept,
                        'jenis_kelamin' => $gender,
                        'tgl_lahir' => $birthDate ?: null,
                        'alamat' => $address ?: null,
                        'parameter_1' => $employeeId ?: null,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
            }

            // Create Employee
            $employee = AttendanceEmployee::create([
                'user_id'              => $userId,
                'contact_id'           => $contactId,
                'name'                 => $name,
                'pin'                  => $pin,
                'phone'                => $formattedPhone,
                'email'                => $email,
                'department_or_class'  => $dept,
                'position'             => $position,
                'parent_phone'         => $formattedParentPhone,
                'nik_ktp'              => $nikKtp,
                'npwp'                 => $npwp,
                'birth_date'           => $birthDate ?: null,
                'gender'               => $gender,
                'address'              => $address,
                'emergency_contact'    => $emergencyContact,
                'employment_status'    => $status,
                'joined_date'          => $joinedDate ?: null,
                'contract_end_date'    => $contractEndDate ?: null,
                'employee_id_number'   => $employeeId,
                'basic_salary_override'=> is_numeric($basicSalary) ? $basicSalary : null,
                'nationality'          => 'WNI',
                'kasbon_balance'       => is_numeric($kasbonBalance) ? $kasbonBalance : 0,
                'ptkp_status'          => $ptkpStatus ?: 'TK/0',
                'bank_name'            => $bankName,
                'bank_account_no'      => $bankAccount
            ]);

            // Sync ADMS
            $devices = \Modules\Attendance\Models\AttendanceDevice::where('user_id', $userId)->get();
            foreach ($devices as $device) {
                AttendanceCommand::create([
                    'device_sn' => $device->sn, 
                    'user_id' => $userId, 
                    'command_content' => "DATA USER PIN={$employee->pin}|Name={$employee->name}|Pri=0|Pass=", 
                    'return_code' => 0
                ]);
            }

            $importedCount++;
            $rowNumber++;
        }

        return response()->json([
            'success' => true,
            'message' => "Berhasil mengimpor {$importedCount} data karyawan.",
            'errors' => $errors
        ]);
    }
}
