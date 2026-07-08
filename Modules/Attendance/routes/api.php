<?php
 
use Illuminate\Support\Facades\Route;
use Modules\Attendance\Http\Controllers\AttendanceController;
 
/*
 *--------------------------------------------------------------------------
 * API Routes
 *--------------------------------------------------------------------------
 */
 
// 1. ADMS Biometric Machine Push Endpoints (Public)
Route::prefix('adms')->group(function () {
    Route::post('attendance', [AttendanceController::class, 'attendance_adms']);
    Route::post('fingerprint', [AttendanceController::class, 'update_finger_adms']);
    Route::post('face', [AttendanceController::class, 'update_face_adms']);
});
 
// 2. Authenticated API Routes (Geofencing & Selfie Absensi Mobile)
Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::post('attendance/store', [AttendanceController::class, 'absen_store']);
});

// 3. Webhooks
Route::post('whatsapp/payroll-webhook', [\Modules\Attendance\Http\Controllers\PayrollWebhookController::class, 'handleIncomingMessage']);
