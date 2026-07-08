<?php
 
use Illuminate\Support\Facades\Route;
use Modules\Attendance\Http\Controllers\AttendanceController;
 
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/
 
Route::group(['middleware' => 'auth'], function () {
    Route::post('attendance/ai/chat', [\Modules\Attendance\Http\Controllers\AttendanceAiController::class, 'chat'])->name('attendance.ai.chat');
    Route::post('attendance/ai/scan-anomaly', [\Modules\Attendance\Http\Controllers\AttendanceAiController::class, 'scanAnomaly'])->name('attendance.ai.scan-anomaly');
    Route::post('attendance/ai/predictive-analytics', [\Modules\Attendance\Http\Controllers\AttendanceAiController::class, 'predictiveAnalytics'])->name('attendance.ai.predictive-analytics');
    Route::post('attendance/ai/smart-approval', [\Modules\Attendance\Http\Controllers\AttendanceAiController::class, 'smartApproval'])->name('attendance.ai.smart-approval');
    Route::post('attendance/ai/generate-schedule', [\Modules\Attendance\Http\Controllers\AttendanceAiController::class, 'generateSchedule'])->name('attendance.ai.generate-schedule');
    Route::post('attendance/ai/parse-document', [\Modules\Attendance\Http\Controllers\AttendanceAiController::class, 'parseDocument'])->name('attendance.ai.parse-document');
    Route::post('attendance/ai/flight-risk', [\Modules\Attendance\Http\Controllers\AttendanceAiController::class, 'flightRisk'])->name('attendance.ai.flight-risk');
    Route::post('attendance/ai/generate-kpi', [\Modules\Attendance\Http\Controllers\AttendanceAiController::class, 'generateKpi'])->name('attendance.ai.generate-kpi');
    Route::post('attendance/ai/generate-document-template', [\Modules\Attendance\Http\Controllers\AttendanceAiController::class, 'generateDocumentTemplate'])->name('attendance.ai.generate-document-template');
    
    Route::resource('attendance', AttendanceController::class)->names('attendance');
    Route::get('absensi', [AttendanceController::class, 'absensi'])->name('absensi.index');
    Route::get('attendance-logs/today', [AttendanceController::class, 'get_today_logs'])->name('attendance-logs.today');
    Route::get('attendance-employees/crm-contacts', [\Modules\Attendance\Http\Controllers\AttendanceEmployeeController::class, 'getCrmContacts'])->name('attendance-employees.crm-contacts');

    Route::get('attendance-employees/import-template', [\Modules\Attendance\Http\Controllers\AttendanceEmployeeController::class, 'downloadImportTemplate'])->name('attendance-employees.import-template');
    Route::post('attendance-employees/import', [\Modules\Attendance\Http\Controllers\AttendanceEmployeeController::class, 'importCsv'])->name('attendance-employees.import');
    Route::post('attendance-employees/{id}/face', [\Modules\Attendance\Http\Controllers\AttendanceEmployeeController::class, 'updateFaceDescriptor'])->name('attendance-employees.face');
    Route::resource('attendance-employees', \Modules\Attendance\Http\Controllers\AttendanceEmployeeController::class)->names('attendance-employees');
    Route::resource('attendance-devices', \Modules\Attendance\Http\Controllers\AttendanceDeviceController::class)->names('attendance-devices');
    Route::post('attendance-devices/{id}/resync', [\Modules\Attendance\Http\Controllers\AttendanceDeviceController::class, 'resync'])->name('attendance-devices.resync');
    
    // KPI & Performance Management
    Route::get('attendance-kpi', [\Modules\Attendance\Http\Controllers\HrKpiController::class, 'index'])->name('attendance-kpi.index');
    Route::post('attendance-kpi', [\Modules\Attendance\Http\Controllers\HrKpiController::class, 'store'])->name('attendance-kpi.store');
    Route::post('attendance-payroll/send-slip-wa', [\Modules\Attendance\Http\Controllers\HrKpiController::class, 'sendSlipWa'])->name('attendance-payroll.send-slip-wa');
    Route::get('attendance-payroll/preview-pdf', [\Modules\Attendance\Http\Controllers\HrKpiController::class, 'previewPdf'])->name('attendance-payroll.preview-pdf');
    Route::get('attendance-payroll/print-slip/{id}', [\Modules\Attendance\Http\Controllers\HrKpiController::class, 'printSlipPdf'])->name('attendance-payroll.print-slip');
    Route::post('attendance/upload-logo', [AttendanceController::class, 'uploadCompanyLogo'])->name('attendance.upload-logo');
    Route::post('attendance-payroll/test-slip', [\Modules\Attendance\Http\Controllers\HrKpiController::class, 'sendTestSlip'])->name('attendance-payroll.test-slip');
    Route::get('attendance-payroll/blast-history', [\Modules\Attendance\Http\Controllers\HrKpiController::class, 'getBlastHistory'])->name('attendance-payroll.blast-history');
    Route::post('attendance-payroll/save-payroll', [\Modules\Attendance\Http\Controllers\HrKpiController::class, 'savePayrollRun'])->name('attendance-payroll.save-payroll');

    // Overtime (Lembur) Management
    Route::post('attendance-overtime', [AttendanceController::class, 'storeOvertime'])->name('attendance-overtime.store');
    Route::post('attendance-overtime/{id}/approve', [AttendanceController::class, 'approveOvertime'])->name('attendance-overtime.approve');
    Route::post('attendance-overtime/{id}/reject', [AttendanceController::class, 'rejectOvertime'])->name('attendance-overtime.reject');
    Route::delete('attendance-overtime/{id}', [AttendanceController::class, 'destroyOvertime'])->name('attendance-overtime.destroy');

    // Leave (Cuti/Izin) Management
    Route::post('attendance-leaves', [AttendanceController::class, 'storeLeave'])->name('attendance-leaves.store');
    Route::post('attendance-leaves/{id}/approve', [AttendanceController::class, 'approveLeave'])->name('attendance-leaves.approve');
    Route::post('attendance-leaves/{id}/reject', [AttendanceController::class, 'rejectLeave'])->name('attendance-leaves.reject');
    Route::delete('attendance-leaves/{id}', [AttendanceController::class, 'destroyLeave'])->name('attendance-leaves.destroy');

    // Schedule update (roster cell)
    Route::post('attendance-schedule/update-cell', [AttendanceController::class, 'updateScheduleCell'])->name('attendance-schedule.update-cell');
    
    // Pola Kerja (Work Patterns)
    Route::post('attendance-patterns', [AttendanceController::class, 'storeWorkPattern'])->name('attendance-patterns.store');
    Route::put('attendance-patterns/{id}', [AttendanceController::class, 'updateWorkPattern'])->name('attendance-patterns.update');
    Route::delete('attendance-patterns/{id}', [AttendanceController::class, 'destroyWorkPattern'])->name('attendance-patterns.destroy');
    Route::post('attendance-patterns/{id}/assign', [AttendanceController::class, 'assignWorkPattern'])->name('attendance-patterns.assign');

    // Salary Groups (Kelompok Gaji) Management
    Route::post('attendance-salary-groups', [AttendanceController::class, 'storeSalaryGroup'])->name('attendance-salary-groups.store');
    Route::put('attendance-salary-groups/{id}', [AttendanceController::class, 'updateSalaryGroup'])->name('attendance-salary-groups.update');
    Route::delete('attendance-salary-groups/{id}', [AttendanceController::class, 'destroySalaryGroup'])->name('attendance-salary-groups.destroy');

    // Manual Payroll Management
    Route::get('attendance-payroll/manual', [\Modules\Attendance\Http\Controllers\ManualPayrollController::class, 'index'])->name('attendance-payroll.manual.index');
    Route::post('attendance-payroll/manual', [\Modules\Attendance\Http\Controllers\ManualPayrollController::class, 'store'])->name('attendance-payroll.manual.store');
    Route::post('attendance-payroll/manual/import-csv', [\Modules\Attendance\Http\Controllers\ManualPayrollController::class, 'importCsv'])->name('attendance-payroll.manual.import-csv');
    Route::get('attendance-payroll/manual/download-template', [\Modules\Attendance\Http\Controllers\ManualPayrollController::class, 'downloadTemplate'])->name('attendance-payroll.manual.download-template');

    // Supervisors (HRD Management)
    Route::post('attendance-supervisors', [AttendanceController::class, 'storeSupervisor'])->name('attendance-supervisors.store');
    Route::put('attendance-supervisors/{id}', [AttendanceController::class, 'updateSupervisor'])->name('attendance-supervisors.update');
    Route::delete('attendance-supervisors/{id}', [AttendanceController::class, 'deleteSupervisor'])->name('attendance-supervisors.destroy');
});

// Rute Absensi Publik untuk Karyawan (Tanpa Login / Scan GPS & Selfie dari HP)
Route::get('attendance-tap', [AttendanceController::class, 'tap_view'])->name('attendance.tap');
Route::post('attendance-tap/submit', [AttendanceController::class, 'absen_public_store'])->name('attendance.tap.submit');

// Rute Kunjungan Lapangan Sales Karyawan (Public Token-based)
Route::get('attendance-tap/employee/{employee_id}/schedules', [AttendanceController::class, 'getEmployeeSchedules'])->name('attendance.tap.schedules');
Route::post('attendance-tap/visit/check-in', [AttendanceController::class, 'publicCheckInVisit'])->name('attendance.tap.visit.checkin');
Route::post('attendance-tap/visit/{id}/update', [AttendanceController::class, 'publicUpdateVisit'])->name('attendance.tap.visit.update');
Route::post('attendance-tap/visit/{id}/photo', [AttendanceController::class, 'publicUploadVisitPhoto'])->name('attendance.tap.visit.photo');
Route::post('attendance-tap/visit/{id}/check-out', [AttendanceController::class, 'publicCheckOutVisit'])->name('attendance.tap.visit.checkout');

// Rute Pengajuan Izin/Sakit Mobile (Public Token-based)
Route::post('attendance-tap/leave-request', [AttendanceController::class, 'publicSubmitLeaveRequest'])->name('attendance.tap.leave.submit');

// Rute Portal Supervisor (Public Magic Link Token-based)
Route::get('attendance-spv', [AttendanceController::class, 'spv_view'])->name('attendance.spv');
Route::post('attendance-spv/login', [AttendanceController::class, 'spvLogin'])->name('attendance.spv.login');
Route::post('attendance-spv/overtime/{id}/approve', [AttendanceController::class, 'spvApproveOvertime'])->name('attendance.spv.overtime.approve');
Route::post('attendance-spv/overtime/{id}/reject', [AttendanceController::class, 'spvRejectOvertime'])->name('attendance.spv.overtime.reject');
Route::post('attendance-spv/leave/{id}/approve', [AttendanceController::class, 'spvApproveLeave'])->name('attendance.spv.leave.approve');
Route::post('attendance-spv/leave/{id}/reject', [AttendanceController::class, 'spvRejectLeave'])->name('attendance.spv.leave.reject');
Route::post('attendance-spv/overtime', [AttendanceController::class, 'spvStoreOvertime'])->name('attendance.spv.overtime.store');
