<?php

namespace Modules\Whatsapp\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Jobs\ScheduleProccess;
use App\Models\Contact;
use App\Models\Schedule;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Inertia\Inertia;
use Modules\Device\Models\Device;
use Modules\Whatsapp\Models\Berkala;
use Modules\Whatsapp\Models\CrmActivityLog;

use function Termwind\render;

class CrmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //return view('whatsapp::index');
        return Inertia::render('Whatsapp::Index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('whatsapp::create');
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
        return view('whatsapp::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('whatsapp::edit');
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

    public function schedule()
    {
        $user_id = Auth::user()->id;
        $schedules = Schedule::where('user_id', $user_id)->get();
        
        $tableName = 'zu' . $user_id . '_contacts';
        
        // Optimize contact fields queries to use user-specific table
        if (\Illuminate\Support\Facades\Schema::hasTable($tableName)) {
            $category = DB::table($tableName)->select('category')->distinct()->whereNotNull('category')->where('category', '!=', '')->orderBy('category', 'asc')->get();
            $jenisKelamin = DB::table($tableName)->select('jenis_kelamin')->distinct()->whereNotNull('jenis_kelamin')->where('jenis_kelamin', '!=', '')->get();
            $agama = DB::table($tableName)->select('agama')->distinct()->whereNotNull('agama')->where('agama', '!=', '')->get();
            $formPekerjaan = DB::table($tableName)->select('pekerjaan')->distinct()->whereNotNull('pekerjaan')->where('pekerjaan', '!=', '')->get();
        } else {
            $category = collect();
            $jenisKelamin = collect();
            $agama = collect();
            $formPekerjaan = collect();
        }
        
        $devices = Device::where('user_id', $user_id)->whereNull('meta_phone_number_id')->get();
        $notif = DB::table('notifications')->where('id', '>', 3)->get();
        
        $regions = \App\Models\Contact::getActiveRegions($user_id);
        $provinsi = $regions['provinsi'];
        $kabupaten = $regions['kabupaten'];
        $kecamatan = $regions['kecamatan'];

        return Inertia::render('Whatsapp::Schedule', [
            'schedules' => $schedules,
            'category' => $category,
            'devices' => $devices,
            'notif' => $notif,
            'jenisKelamin' => $jenisKelamin,
            'agama' => $agama,
            'formPekerjaan' => $formPekerjaan,
            'provinsi' => $provinsi,
            'kabupaten' => $kabupaten,
            'kecamatan' => $kecamatan,
        ]);
    }

    public function createSchedule()
    {
        $category = Contact::select('category')->groupBy('category')->get();
        $user_id = Auth::user()->id;
        $devices = Device::where('user_id', $user_id)->whereNull('meta_phone_number_id')->get();
        $notif = DB::table('notifications')->where('id', '>', 3)->get();
        $jenisKelamin = Contact::select('jenis_kelamin')->distinct()->get();
        $agama = Contact::select('agama')->distinct()->get();
        $formPekerjaan = Contact::select('pekerjaan')->distinct()->get();
        // dd($formPekerjaan);
        $regions = \App\Models\Contact::getActiveRegions($user_id);
        $provinsi = $regions['provinsi'];
        $kabupaten = $regions['kabupaten'];
        $kecamatan = $regions['kecamatan'];

        return Inertia::render('Whatsapp::ScheduleCreate', [
            'category' => $category,
            'devices' => $devices,
            'notif' => $notif,
            'jenisKelamin' => $jenisKelamin,
            'agama' => $agama,
            'formPekerjaan' => $formPekerjaan,
            'provinsi' => $provinsi,
            'kabupaten' => $kabupaten,
            'kecamatan' => $kecamatan,
        ]);
    }

    public function editSchedule(Request $request)
    {
        $user_id = Auth::user()->id;
        $devices = Device::where('user_id', $user_id)->whereNull('meta_phone_number_id')->get();
        $schedule = Schedule::where('id', $request->id)->where('user_id', $user_id)->first();

        if (!$schedule) {
            return redirect()->route('schedule')->with('error', 'Data tidak ditemukan');
        }

        $category = Contact::select('category')->groupBy('category')->get();
        $notif = DB::table('notifications')->where('id', '>', 3)->get();
        $jenisKelamin = Contact::select('jenis_kelamin')->distinct()->get();
        $agama = Contact::select('agama')->distinct()->get();
        $formPekerjaan = Contact::select('pekerjaan')->distinct()->get();
        // dd($formPekerjaan);
        $regions = \App\Models\Contact::getActiveRegions($user_id);
        $provinsi = $regions['provinsi'];
        $kabupaten = $regions['kabupaten'];
        $kecamatan = $regions['kecamatan'];

        return Inertia::render('Whatsapp::ScheduleEdit', [
            'category' => $category,
            'devices' => $devices,
            'schedule' => $schedule,
            'notif' => $notif,
            'jenisKelamin' => $jenisKelamin,
            'agama' => $agama,
            'formPekerjaan' => $formPekerjaan,
            'provinsi' => $provinsi,
            'kabupaten' => $kabupaten,
            'kecamatan' => $kecamatan,
        ]);
    }

    public function storeSchedule(Request $request)
    {
        // dd($request->all());
        if ($request->oldImage) {
            $image_url = $request->oldImage;
        }

        if ($request->file('image')) {

            $image = $request->file('image');
            $imageName = $image->getClientOriginalName();

            $relativePath = 'file_terjadwal';
            $fullPath = public_path($relativePath);

            // dd($fullPath);
            if (!File::exists($fullPath)) {
                File::makeDirectory($fullPath, 0755, true);
            }

            // Pindahkan file ke folder tujuan
            $image->move($fullPath, $imageName);

            // Buat URL untuk diakses secara publik
            $image_url = asset($relativePath . '/' . $imageName);
        }

        if ($request->type === 'Mingguan') {
            $run_at = $request->hari;
        } elseif ($request->type === 'Tahunan') {
            $run_at = $request->bulan . '-' . $request->tanggal;
        } else {
            $run_at = $request->tanggal;
        }

        //  $message = MyFunction::spintax($message);
        $user_id = Auth::user()->id;
        $data = [
            'user_id' => $user_id,
            'target' => $request->category,
            'device_id' => $request->device,
            'message' => $request->message,
            'type' => $request->type,
            'run_at' => $run_at,
            'status' => 0,
            'delay' => $request->min . ',' . $request->max,
            'jam' => $request->jam,
            'interval' => $request->interval,
            'file' => $image_url ?? '',
            'sending_mode' => $request->sending_mode ?? 'cloud',
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama' => $request->agama,
            'pekerjaan' => $request->pekerjaan,
            'provinsi' => $request->provinsi,
            'kabupaten' => $request->kabupaten,
            'kecamatan' => $request->kecamatan
        ];

        Schedule::updateOrCreate(['id' => $request->id], $data);
        // ScheduleProccess::dispatch();

        // Log Activity
        CrmActivityLog::create([
            'user_id' => $user_id,
            'device_id' => $request->device,
            'target' => 'Schedule (' . $request->type . ')',
            'message' => 'Schedule Created/Updated: ' . substr($request->message, 0, 50) . '...',
            'status' => 'Created',
            'type' => 'Schedule'
        ]);

        return redirect()->route('schedule')->with('success', 'Data berhasil disimpan');
    }

    public function deleteSchedule(Request $request)
    {
        $user_id = Auth::user()->id;
        $schedule = Schedule::where('id', $request->id)->where('user_id', $user_id)->first();
        if (!$schedule) {
            return redirect()->route('schedule')->with('error', 'Data tidak ditemukan');
        }

        $schedule->delete();

        return redirect()->route('schedule')->with('success', 'Data berhasil dihapus');
    }

    public function continous()
    {
        $user_id = Auth::user()->id;
        $berkala = Berkala::where('user_id', $user_id)
            ->select(
                'proses_id', 
                'device_id', 
                'category',  
                'sending_mode',
                DB::raw('COUNT(*) as total'),
                DB::raw('MIN(CASE WHEN status = 0 THEN CONCAT(tanggal, " ", jam) ELSE NULL END) as next_send')
            )
            ->groupBy('proses_id', 'device_id', 'category', 'sending_mode')
            ->get();

        $tableName = 'zu' . $user_id . '_contacts';
        
        // Optimize contact fields queries to use user-specific table
        if (\Illuminate\Support\Facades\Schema::hasTable($tableName)) {
            $category = DB::table($tableName)->select('category')->distinct()->whereNotNull('category')->where('category', '!=', '')->orderBy('category', 'asc')->get();
            $jenisKelamin = DB::table($tableName)->select('jenis_kelamin')->distinct()->whereNotNull('jenis_kelamin')->where('jenis_kelamin', '!=', '')->get();
            $agama = DB::table($tableName)->select('agama')->distinct()->whereNotNull('agama')->where('agama', '!=', '')->get();
            $formPekerjaan = DB::table($tableName)->select('pekerjaan')->distinct()->whereNotNull('pekerjaan')->where('pekerjaan', '!=', '')->get();
        } else {
            $category = collect();
            $jenisKelamin = collect();
            $agama = collect();
            $formPekerjaan = collect();
        }
        
        $devices = Device::where('user_id', $user_id)->whereNull('meta_phone_number_id')->get();
        
        $regions = \App\Models\Contact::getActiveRegions($user_id);
        $provinsi = $regions['provinsi'];
        $kabupaten = $regions['kabupaten'];
        $kecamatan = $regions['kecamatan'];

        return Inertia::render('Whatsapp::Berkala', [
            'berkala' => $berkala,
            'category' => $category,
            'devices' => $devices,
            'jenisKelamin' => $jenisKelamin,
            'agama' => $agama,
            'formPekerjaan' => $formPekerjaan,
            'provinsi' => $provinsi,
            'kabupaten' => $kabupaten,
            'kecamatan' => $kecamatan,
        ]);
    }

    public function createContinous()
    {
        $category = Contact::select('category')->groupBy('category')->get();
        $user_id = Auth::user()->id;
        $devices = Device::where('user_id', $user_id)->whereNull('meta_phone_number_id')->get();
        $jenisKelamin = Contact::select('jenis_kelamin')->distinct()->get();
        $agama = Contact::select('agama')->distinct()->get();
        $formPekerjaan = Contact::select('pekerjaan')->distinct()->get();
        // dd($formPekerjaan);
        $regions = \App\Models\Contact::getActiveRegions($user_id);
        $provinsi = $regions['provinsi'];
        $kabupaten = $regions['kabupaten'];
        $kecamatan = $regions['kecamatan'];
        return Inertia::render('Whatsapp::BerkalaCreate', [
            'category' => $category,
            'devices' => $devices,
            'jenisKelamin' => $jenisKelamin,
            'agama' => $agama,
            'formPekerjaan' => $formPekerjaan,
            'provinsi' => $provinsi,
            'kabupaten' => $kabupaten,
            'kecamatan' => $kecamatan,
        ]);
    }

    public function editContinous(Request $request)
    {
        $berkala = Berkala::where('proses_id', $request->id)->get();
        if ($request->wantsJson()) {
            return response()->json($berkala);
        }
        $category = Contact::select('category')->distinct()
            ->orderBy('category', 'asc')
            ->get();
        $user_id = Auth::user()->id;
        $devices = Device::where('user_id', $user_id)->whereNull('meta_phone_number_id')->get();
        $jenisKelamin = Contact::select('jenis_kelamin')->distinct()->get();
        $agama = Contact::select('agama')->distinct()->get();
        $formPekerjaan = Contact::select('pekerjaan')->distinct()->get();
        // dd($formPekerjaan);
        $regions = \App\Models\Contact::getActiveRegions($user_id);
        $provinsi = $regions['provinsi'];
        $kabupaten = $regions['kabupaten'];
        $kecamatan = $regions['kecamatan'];
        // dd($berkala);
        return Inertia::render('Whatsapp::BerkalaEdit', [
            'berkala' => $berkala,
            'category' => $category,
            'devices' => $devices,
            'jenisKelamin' => $jenisKelamin,
            'agama' => $agama,
            'formPekerjaan' => $formPekerjaan,
            'provinsi' => $provinsi,
            'kabupaten' => $kabupaten,
            'kecamatan' => $kecamatan,
        ]);
    }

    public function storeContinous(Request $request)
    {
        // return response()->json($request->all());
        $dinamis = $request->dynamicForms;
        $user_id = Auth::user()->id;
        $today = new DateTime();
        $uuid = uniqid();
        // return response()->json($today);
        foreach ($dinamis as $key => $value) {
            $today->modify('+' . $value['hari'] . ' days');
            
            $image_url = null;
            // Handle file upload
            if ($request->hasFile("dynamicForms.$key.image")) {
                $image = $request->file("dynamicForms.$key.image");
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $relativePath = 'file_berkala';
                $fullPath = public_path($relativePath);

                if (!File::exists($fullPath)) {
                    File::makeDirectory($fullPath, 0755, true);
                }

                $image->move($fullPath, $imageName);
                $image_url = asset($relativePath . '/' . $imageName);
            }

            $data = [
                'user_id' => $user_id,
                'category' => $request->category,
                'device_id' => $request->device,
                'message' => $value['message'],
                'hari' => $value['hari'],
                'jam' => $value['jam'],
                'status' => 0,
                'tanggal' => $today->format('Y-m-d'),
                'proses_id' => $uuid,
                'last_run' => null,
                'sending_mode' => $request->sending_mode ?? 'cloud',
                'jenis_kelamin' => $request->jenis_kelamin,
                'agama' => $request->agama,
                'pekerjaan' => $request->pekerjaan,
                'provinsi' => $request->provinsi,
                'kabupaten' => $request->kabupaten,
                'kecamatan' => $request->kecamatan
            ];

            if ($image_url) {
                $data['file'] = $image_url;
            }
            if (!empty($value['id'])) {
                // Update existing record
                Berkala::where('id', $value['id'])->update($data);
            } else {
                // Create new record
                Berkala::create($data);
            }
        }

        // Log Activity
        CrmActivityLog::create([
            'user_id' => $user_id,
            'device_id' => $request->device,
            'target' => 'Periodic Message',
            'message' => 'Periodic Message Sequence Created/Updated with ' . count($dinamis) . ' messages.',
            'status' => 'Created',
            'type' => 'Periodic'
        ]);
        
        return response()->json(['status' => 200, 'message' => 'Data berhasil disimpan']);
    }



    public function deleteContinous(Request $request)
    {
        $user_id = Auth::user()->id;
        $berkala = Berkala::where('proses_id', $request->id)->where('user_id', $user_id)->get();

        // return response()->json($berkala);
        if (!$berkala) {
            return response()->json(['status' => 400, 'message' => 'Data tidak ditemukan']);
        }

        foreach ($berkala as $b) {
            $b->delete();
        }

        return response()->json(['status' => 200, 'message' => 'Data berhasil dihapus']);
    }
}
