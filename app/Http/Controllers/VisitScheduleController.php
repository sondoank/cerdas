<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VisitSchedule;
use App\Models\Visit;
use Modules\Attendance\Models\AttendanceEmployee;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VisitScheduleController extends Controller
{
    /**
     * Tampilkan daftar sesi kunjungan milik supervisor.
     */
    public function index()
    {
        $userId = Auth::id();
        $schedules = VisitSchedule::where('user_id', $userId)
            ->with(['employee:id,name,department_or_class,position', 'visits.userPlace.masterPlace'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'schedules' => $schedules
        ]);
    }

    /**
     * Simpan sesi kunjungan baru dan tugaskan rute lokasi ke karyawan.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'employee_id' => 'required|exists:attendance_employees,id',
            'place_ids' => 'required|array|min:1',
            'place_ids.*' => 'exists:user_places,id',
            'total_distance' => 'nullable|numeric',
            'estimated_cost' => 'nullable|numeric',
        ]);

        $userId = Auth::id();

        // Pastikan karyawan ini adalah milik supervisor ini
        $employee = AttendanceEmployee::where('id', $request->employee_id)
            ->where('user_id', $userId)
            ->firstOrFail();

        $schedule = DB::transaction(function () use ($request, $userId) {
            // 1. Buat Sesi Kunjungan
            $schedule = VisitSchedule::create([
                'user_id' => $userId,
                'employee_id' => $request->employee_id,
                'name' => $request->name,
                'date' => $request->date,
                'status' => 'pending',
                'total_distance' => $request->total_distance,
                'estimated_cost' => $request->estimated_cost,
            ]);

            // 2. Buat Kunjungan Individual (Visits) sesuai urutan rute
            foreach ($request->place_ids as $index => $placeId) {
                Visit::create([
                    'user_place_id' => $placeId,
                    'user_id' => $userId,
                    'visit_schedule_id' => $schedule->id,
                    'employee_id' => $request->employee_id,
                    'status' => 'queued',
                    'order_index' => $index + 1,
                ]);
            }

            return $schedule;
        });

        return response()->json([
            'success' => true,
            'message' => 'Sesi kunjungan berhasil ditugaskan!',
            'schedule' => $schedule->load(['employee', 'visits.userPlace.masterPlace'])
        ]);
    }

    /**
     * Tampilkan detail sesi kunjungan untuk pemantauan.
     */
    public function show($id)
    {
        $userId = Auth::id();
        $schedule = VisitSchedule::where('id', $id)
            ->where('user_id', $userId)
            ->with([
                'employee:id,name,department_or_class,position',
                'visits' => function($q) {
                    $q->orderBy('order_index');
                },
                'visits.userPlace.masterPlace',
                'visits.photos'
            ])
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'schedule' => $schedule
        ]);
    }

    /**
     * Hapus sesi kunjungan dan kunjungan terkait.
     */
    public function destroy($id)
    {
        $userId = Auth::id();
        $schedule = VisitSchedule::where('id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();

        // Kunjungan terkait akan terhapus otomatis karena cascade onDelete
        $schedule->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sesi kunjungan berhasil dihapus.'
        ]);
    }

    /**
     * Ambil daftar karyawan (sales/PIC) milik supervisor.
     */
    public function getEmployees()
    {
        $userId = Auth::id();
        $employees = AttendanceEmployee::where('user_id', $userId)
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'pin', 'department_or_class', 'position']);

        return response()->json([
            'success' => true,
            'employees' => $employees
        ]);
    }
}
