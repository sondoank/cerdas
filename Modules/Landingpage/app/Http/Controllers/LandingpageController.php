<?php

namespace Modules\Landingpage\Http\Controllers;

use App\Helpers\MyFunction;
use App\Helpers\NewWa;
use App\Http\Controllers\Controller;
use App\Models\Landingpage;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Modules\Device\Models\Device;
use Modules\Order\Models\Order;
use Modules\Whatsapp\Models\Berkala;

class LandingpageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // dd('k');
        $user = Auth::user();
        $isSuperAdmin = $user->role_id == 1; // role_id 1 = Super Admin
        $email = $user->email;
        // dd($email);
        // $order = Order::where('email', $email)->where('produk', 'Corporate')->first();
        if ($user->role_id == 2) {
            $lp = Landingpage::where('user_id', $user->id)->with('user')->get();
            if ($user->lp != 1) {
                return redirect()->route('dashboard');
            }
        } else {
            $lp = Landingpage::with('user')->get();
        }
        
        // Add user_name for super admin view
        if ($isSuperAdmin) {
            foreach ($lp as $page) {
                $page->user_name = $page->user->name ?? 'Unknown';
            }
        }
        
        // dd($lp);
        //return view('landingpage::index');
        return Inertia::render('Landingpage::Index', [
            'lp' => $lp,
            'isSuperAdmin' => $isSuperAdmin
        ]);
    }

    public function form(Request $request)
    {

        $user = Auth::user();
        $lp = Landingpage::where('id', $request->id)->first();
        $devices = Device::where('user_id', $user->id)->get();
        $berkala = [];
        if ($lp) {
            if ($lp->berkala_id != null) {
                $berkala = Berkala::where('proses_id', $lp->berkala_id)->get();
            }
        }

        // dd($lp);
        return Inertia::render(
            'Landingpage::FormLp',
            [
                'lp' => $lp,
                'devices' => $devices,
                'berkala' => $berkala
            ]
        );
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $user_id = Auth::user()->id;
        $device_id = Device::where('user_id', $user_id)->first()->id;
        // Log::info($request->all());

        if (!$request->id) {
            $request->validate([
                'url' => 'unique:landingpages,url'
            ]);
        }

        $lp = Landingpage::find($request->id) ?? new Landingpage();

        $paths = [
            'section_1_foto' => $lp->section_1_foto ?? null,
            'section_2_foto' => $lp->section_2_foto ?? null,
            'section_3_foto' => $lp->section_3_foto ?? null,
        ];
        // Log::info($paths);

        foreach (['section_1_foto', 'section_2_foto', 'section_3_foto'] as $section) {
            if ($request->hasFile($section)) {
                // Log::info('oke');
                // Hapus file lama jika ada
                if (!empty($lp->$section) && Storage::disk('public')->exists($lp->$section)) {
                    Storage::disk('public')->delete($lp->$section);
                }

                // Simpan file baru
                $file = $request->file($section);
                $fileName = time() . '_' . $file->getClientOriginalName();
                $paths[$section] = $file->storeAs('landingpage-image', $fileName, 'public');
            }
        }

        $dinamis = json_decode($request->dynamicForms, true);
        // $dinamis = $request->dynamicForms;
        // Log::info(['dinamis', $dinamis]);
        // return response()->json($dinamis);
        $uuid = uniqid();
        // return response()->json($uuid);
        if (is_array($dinamis)) {
            foreach ($dinamis as $key => $value) {
                // return response()->json($value['id']);
                $data = [
                    'user_id' => $user_id,
                    'category' => 'landingpage',
                    'device_id' => $request->devices ?? $device_id,
                    'message' => $value['message'],
                    'hari' => $value['hari'],
                    'jam' => $value['jam'],
                    'status' => 0,
                    'proses_id' => $uuid
                ];
                if (!empty($value['id'])) {
                    // Update existing record
                    Berkala::where('id', $value['id'])->update($data);
                    $berkala = Berkala::where('id', $value['id'])->first();
                } else {
                    // Create new record
                    $berkala =         Berkala::create($data);
                }
            }
        }

        // Simpan atau update data
        Landingpage::updateOrCreate(
            ['id' => $request->id], // Jika ID ada, update; jika tidak, buat baru
            array_merge(
                $request->except(['id', 'section_1_foto', 'section_2_foto', 'section_3_foto', 'devices', 'form_message', 'isDirty', 'errors', 'hasErrors', 'processing', 'progress', 'wasSuccessful', 'recentlySuccessful', 'dynamicForms']),
                [
                    'user_id' => $user_id,
                    'device_id' => $request->devices ?? $device_id,
                    'message' => $request->form_message,
                    'section_1_foto' => $paths['section_1_foto'],
                    'section_2_foto' => $paths['section_2_foto'],
                    'section_3_foto' => $paths['section_3_foto'],
                    'berkala_id' => $berkala->proses_id ?? ''
                ]
            )
        );

        return response()->json(['message' => 'data berhasil disimpan', 'status' => 200]);
    }
    public function delete(Request $request)
    {
        $lp =  Landingpage::where('id', $request->id)->first();
        if ($lp->berkala_id != '') {
            Berkala::where('proses_id', $lp->berkala_id)->delete();
        }
        $lp->delete();
        return response()->json(['status' => 200, 'message' => 'Berhasil']);
    }

    public function lp($url)
    {
        $lp = Landingpage::where('url', $url)->first();
        // dd($lp);
        return view('lp-customer', compact('lp'));
    }

    public function lpForm($url)
    {
        $lp = Landingpage::where('url', $url)->first();

        return view('lp-form', compact('lp'));
    }

    public function contact(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|max:15'
        ]);


        $table = 'zu' . $request->user_id .  '_contacts';

        $formatPhone = MyFunction::phone_format($request->phone);




        $lp = Landingpage::where('id', $request->id)->first();
        $kontak = DB::table($table)->where('phone', $formatPhone)->where('category', 'landingpage ' . $lp->judul)->first();
        // dd($kontak);
        if ($lp->type_input == 1) {
            if ($kontak) {
                return redirect()->back()->with('error', 'Nomor sudah pernah di input');
            }
        }


        // dd('1');
        // dd($lp);
        // dd('null');

        $exist = DB::table($table)
            ->where('phone', $formatPhone)
            ->where('category', 'landingpage ' . $lp->judul)
            ->first();
        // dd($exist);
        $data = [
            'sapaan' => $request->sapaan,
            'panggilan' => $request->panggilan,
            'name' => $request->nama,
            'phone' => $formatPhone,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'tgl_lahir' => $request->tgl_lahir,
            'category' => 'landingpage ' . $lp->judul,
            'provinsi' => $request->provinsi,
            'kabupaten' => $request->kabupaten,
            'kecamatan' => $request->kecamatan,
            'pekerjaan' => $request->pekerjaan,
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama' => $request->agama,
            'parameter_1' => $request->parameter_1,
            'parameter_2' => $request->parameter_2,
            'parameter_3' => $request->parameter_3,
            'parameter_4' => $request->parameter_4,
            'parameter_5' => $request->parameter_5,
            'created_at' => Carbon::now(),
            // 'category' => 'landingpage ' . $lp->judul,
        ];

        $updateData = array_filter($data, function ($value) {
            return !is_null($value);
        });

        $tableAntrian = 'zu' . $request->user_id . '_antrians';

        if ($exist) {
            if (!empty($updateData)) {
                // Update hanya jika ada data yang tidak null
                DB::table($table)
                    ->where('phone', $formatPhone)
                    ->where('category', 'landingpage ' . $lp->judul)
                    ->update($updateData);
            }
        } else {

            $kontakid =   DB::table($table)->insertGetId($data);
        }

        $kontak = DB::table($table)
            ->where('phone', $formatPhone)
            ->where('category', 'landingpage ' . $lp->judul)
            ->first();

        $antrianExist =    DB::table($tableAntrian)->where('judul', 'landingpage')->where('user_id', $request->user_id)->where('phone', $formatPhone)->first();

        if ($lp->type_pesan == 1) {

            if (!$antrianExist) {
                // dd('2');
                if ($lp->message != null) {
                    $message = MyFunction::replace_daerah($lp->message, $kontak);
                    $message = MyFunction::ReplaceArray(collect($kontak)->toArray(), $message);
                    $data = [
                        'token' => $lp->device_id,
                        'phone' => $formatPhone,
                        'message' => $message,
                    ];
                    $json =   NewWa::send($data);
                    // dd($json);
                    $json = json_decode($json, true);
                    // dd($json);
                    if ($json['message'] !== 'Terkirim') {
                        DB::table($tableAntrian)->insert([
                            'user_id' => $lp->user_id,
                            'device_id' => $lp->id,
                            'phone' => $formatPhone,
                            'message' => $message,
                            'status' => 1,
                            'pause' => 1,
                            'judul' => 'landingpage' . $lp->judul,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } else {
                        // dd('Terkirim');
                        DB::table($tableAntrian)->insert([
                            'user_id' => $lp->user_id,
                            'device_id' => $lp->device_id,
                            'phone' => $formatPhone,
                            'message' => $message,
                            'status' => 2,
                            'pause' => 1,
                            'judul' => 'landingpage' . $lp->judul,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            if ($lp->berkala_id != null) {

                $berkalas = Berkala::where('proses_id', $lp->berkala_id)->get();
                $today = new DateTime();
                // dd($message);
                foreach ($berkalas as $b) {
                    // dd($b->id);
                    $today->modify('+' . $b->hari . ' days');
                    $message = MyFunction::replace_daerah($b->message, $kontak);
                    $message = MyFunction::ReplaceArray(collect($kontak), $message);

                    $dataBerkala = [
                        'user_id' => $lp->user_id,
                        'device_id' => $lp->device_id,
                        'category' => $formatPhone,
                        'message' => $message,
                        'jam' => $b->jam,
                        'tanggal' => $today->format('Y-m-d'),
                        'status' => 0,
                    ];
                    // dd($dataBerkala);
                    Berkala::create($dataBerkala);
                }
            }
        } else {
            if ($lp->message != null) {
                $message = MyFunction::replace_daerah($lp->message, $kontak);
                $message = MyFunction::ReplaceArray(collect($kontak)->toArray(), $message);

                $message = str_replace('[nama]', $kontak->name, $message);
                $data = [
                    'token' => $lp->device_id,
                    'phone' => $formatPhone,
                    'message' => $message,
                ];
                $json =   NewWa::send($data);

                $json = json_decode($json, true);

                if ($json['message'] !== 'Terkirim') {
                    DB::table($tableAntrian)->insert([
                        'user_id' => $lp->user_id,
                        'device_id' => $lp->device_id,
                        'phone' => $formatPhone,
                        'message' => $message,
                        'status' => 1,
                        'pause' => 1,
                        'judul' => 'landingpage' . $lp->judul,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    DB::table($tableAntrian)->insert([
                        'user_id' => $lp->user_id,
                        'device_id' => $lp->device_id,
                        'phone' => $formatPhone,
                        'message' => $message,
                        'status' => 2,
                        'pause' => 1,
                        'judul' => 'landingpage' . $lp->judul,
                        'report' => 'Terkirim',
                        'sent_at' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
            if ($lp->berkala_id != null) {

                $berkalas = Berkala::where('proses_id', $lp->berkala_id)->get();
                $today = new DateTime();
                // dd($message);
                foreach ($berkalas as $b) {
                    // dd($b->id);
                    $today->modify('+' . $b->hari . ' days');
                    $message = MyFunction::replace_daerah($b->message, $kontak);
                    $message = MyFunction::ReplaceArray(collect($kontak), $message);

                    $dataBerkala = [
                        'user_id' => $lp->user_id,
                        'device_id' => $lp->device_id,
                        'category' => $formatPhone,
                        'message' => $message,
                        'jam' => $b->jam,
                        'tanggal' => $today->format('Y-m-d'),
                        'status' => 0,
                    ];
                    // dd($dataBerkala);
                    Berkala::create($dataBerkala);
                }
            }
        }

        return redirect()->back()->with('success', 'Data Berhasil Di simpan.');
    }

    public function prov()
    {
        $prov = DB::table('provinsis')->select('id', 'name')->get();

        return response()->json($prov);
    }

    public function kab(Request $request)
    {
        // return response()->json($request->all());
        $kab = DB::table('kabupatens')->where('province_id', $request->provinsi_id)->select('id', 'full_name')->get();

        return response()->json($kab);
    }

    public function kec(Request $request)
    {

        $kec = DB::table('kecamatans')->where('regency_id', $request->kab_id)->select('id', 'name')->get();

        return response()->json($kec);
    }
}
