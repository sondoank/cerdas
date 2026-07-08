<?php

namespace Modules\Notification\Http\Controllers;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //return view('notification::index');
        $notifications = DB::table('notifications')->get();

        return Inertia::render('Notification::Index', [
            'notifications' => $notifications,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return Inertia::render('Notification::Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            DB::table('notifications')->insert([
                'title' => $request->title,
                'content' => $request->content,
                'content_email' => $request->content_email,
                'status' => $request->status,
                'hari' => $request->hari,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            return redirect()->route('notification.create')->with('success', 'Data berhasil disimpan');
        } catch (\Exception $e) {
            return redirect()->route('notification.create')->with('error', 'Data gagal disimpan');
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('notification::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // dd($id);
        $notification = DB::table('notifications')->where('id', $id)->first();
        return Inertia::render('Notification::Edit', ['notification' => $notification]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // dd($request->all());
        try {
            DB::table('notifications')->where('id', $id)->update([
                'title' => $request->title,
                'content' => $request->content,
                'content_email' => $request->content_email,
                'status' => $request->status,
                'hari' => $request->hari,
                'updated_at' => now(),
            ]);
            return redirect()->route('notification.index')->with('success', 'Data berhasil diupdate');
        } catch (\Exception $e) {
            return redirect()->route('notification.index')->with('error', 'Data gagal diupdate');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            DB::table('notifications')->where('id', $id)->delete();

            // return redirect()->route('notification.index')->with('success', 'Data berhasil dihapus');
            return response()->json(['success' => 'Data berhasil dihapus'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Data gagal dihapus'], 500);
        }
    }
}
