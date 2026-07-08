<?php

namespace Modules\Report\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\Chat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Rap2hpoutre\FastExcel\Facades\FastExcel;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $antrianPending = Antrian::select('phone', 'status', 'message', 'id', 'user_id', 'device_id')
            ->where('status', 1)
            ->get();

        $antrianSuccess = Antrian::select('phone', 'status', 'message', 'id', 'user_id', 'device_id')
            ->where('status', 2)
            ->get();

        $antrianFailed = Antrian::select('phone', 'status', 'message', 'id', 'user_id', 'device_id')
            ->where('status', 3)
            ->get();

        $pendingCount = $antrianPending->count();
        $successCount = $antrianSuccess->count();
        $failedCount = $antrianFailed->count();

        // Mobile Agent Stats
        $cloudSuccessCount = Antrian::where('status', 2)->where('sending_mode', 'cloud')->count();
        $mobileSuccessCount = Antrian::where('status', 2)->where('sending_mode', 'mobile')->count();

        $aiCount = Chat::where('ai', 1)
            ->select(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d') as date"), DB::raw("COUNT(*) as total"))
            ->groupBy('date')
            ->get();
        // dd($aiCount);
        // dd($pendingCount, $successCount, $failedCount);
        // dd($antrian);
        return Inertia::render('Report::Index', [
            'antrianPending' => $antrianPending,
            'antrianSuccess' => $antrianSuccess,
            'antrianFailed' => $antrianFailed,
            'pendingCount' => $pendingCount,
            'successCount' => $successCount,
            'failedCount' => $failedCount,
            'cloudSuccessCount' => $cloudSuccessCount,
            'mobileSuccessCount' => $mobileSuccessCount,
            'aiCount' => $aiCount
        ]);
    }

    public function export()
    {
        // dd('export');
        $antrian = Antrian::select('phone', 'report', 'message', 'sent_at')
            ->get()->toArray();
        // dd($antrian);
        return FastExcel::data($antrian)->download('report.xlsx');
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('report::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('report::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('report::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
