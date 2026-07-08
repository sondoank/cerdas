<?php
 
use Illuminate\Support\Facades\Route;
use Modules\Attendance\Http\Controllers\AttendanceController;
 
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/
 
Route::group(['middleware' => 'auth'], function () {
    Route::resource('attendance', AttendanceController::class)->names('attendance');
    Route::get('attendance-employees/crm-contacts', [\Modules\Attendance\Http\Controllers\AttendanceEmployeeController::class, 'getCrmContacts'])->name('attendance-employees.crm-contacts');
    Route::post('attendance-employees/sync-all', [\Modules\Attendance\Http\Controllers\AttendanceEmployeeController::class, 'syncAllToCrm'])->name('attendance-employees.sync-all');
    Route::resource('attendance-employees', \Modules\Attendance\Http\Controllers\AttendanceEmployeeController::class)->names('attendance-employees');
    Route::resource('attendance-devices', \Modules\Attendance\Http\Controllers\AttendanceDeviceController::class)->names('attendance-devices');
    Route::post('attendance-devices/{id}/resync', [\Modules\Attendance\Http\Controllers\AttendanceDeviceController::class, 'resync'])->name('attendance-devices.resync');
    
    // KPI & Performance Management
    Route::get('attendance-kpi', [\Modules\Attendance\Http\Controllers\HrKpiController::class, 'index'])->name('attendance-kpi.index');
    Route::post('attendance-kpi', [\Modules\Attendance\Http\Controllers\HrKpiController::class, 'store'])->name('attendance-kpi.store');
    Route::post('attendance-payroll/send-slip-wa', [\Modules\Attendance\Http\Controllers\HrKpiController::class, 'sendSlipWa'])->name('attendance-payroll.send-slip-wa');
});

// Rute Absensi Publik untuk Karyawan (Tanpa Login / Scan GPS & Selfie dari HP)
Route::get('attendance-tap', [AttendanceController::class, 'tap_view'])->name('attendance.tap');
Route::post('attendance-tap/submit', [AttendanceController::class, 'absen_public_store'])->name('attendance.tap.submit');
