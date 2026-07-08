<?php

namespace Modules\Whatsapp\Http\Controllers;

use App\Helpers\MyFunction;
use App\Http\Controllers\Controller;
use App\Jobs\ImportExcelJob;
use App\Models\Contact;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Provinsi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Rap2hpoutre\FastExcel\Facades\FastExcel;
use Rap2hpoutre\FastExcel\FastExcel as fe;
use App\Jobs\TestJob;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;
use Carbon\Carbon;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        // $contacts = Contact::select('id', 'name', 'phone', 'email', 'alamat', 'category', 'sapaan', 'panggilan')->get();
        // // $category = Contact::select('category')->distinct()->get();
        // $category = Contact::select('category')->distinct()
        //     ->orderBy('category', 'asc')
        //     ->get();

        // // dd($category);
        // return Inertia::render('Whatsapp::Contact', [
        //     'contacts' => $contacts,
        //     'category' => $category
        // ]);

        $userId = Auth::user()->id;

        $perPage = $request->get('per_page', 10);
        $search  = $request->get('search', '');
        $categoryFilter = $request->get('category', '');

        $query = DB::table('zu' . $userId . '_contacts')->orderBy('id', 'desc');

        // 🔍 filter pencarian
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        // 🏷️ filter kategori spesifik
        if (!empty($categoryFilter)) {
            $query->where('category', $categoryFilter);
        }

        $tableName = 'zu' . $userId . '_contacts';
        $totalContacts = DB::table($tableName)->count();
        $totalCategories = DB::table($tableName)
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->count('category');

        $newContactsThisWeek = 0;
        try {
            $newContactsThisWeek = DB::table($tableName)
                ->where('created_at', '>=', now()->subDays(7))
                ->count();
        } catch (\Exception $e) {
            $newContactsThisWeek = 0;
        }

        $contacts = $query->paginate($perPage)->withQueryString();
        $category = DB::table($tableName)->select('category')->distinct()
            ->orderBy('category', 'asc')
            ->get();

        $provinsi = \Illuminate\Support\Facades\Cache::rememberForever('provinsi_list', function () {
            return DB::table('provinsis')->select('id', 'name')->get();
        });
        
        $kabupaten = \Illuminate\Support\Facades\Cache::rememberForever('kabupaten_list', function () {
            return DB::table('kabupatens')->select('id', 'province_id', 'full_name')->get();
        });
        
        $kecamatan = \Illuminate\Support\Facades\Cache::rememberForever('kecamatan_list', function () {
            return DB::table('kecamatans')->select('id', 'regency_id', 'name')->get();
        });

        return Inertia::render('Whatsapp::Kontak', [
            'contacts' => $contacts,
            'category' => $category,
            'provinsi' => $provinsi,
            'kabupaten' => $kabupaten,
            'kecamatan' => $kecamatan,
            'stats' => [
                'total_contacts' => $totalContacts,
                'total_categories' => $totalCategories,
                'new_contacts_this_week' => $newContactsThisWeek,
            ],
            'filters' => [
                'per_page' => $perPage,
                'search'   => $search,
                'category' => $categoryFilter,
            ]
        ]);
    }


    // public function createContact()
    // {
    //     return Inertia::render('Whatsapp::ContactCreate');
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {


        // $queueName = 'ooo';

        // // Cek apakah proses artisan queue:work untuk queue ini sedang berjalan
        // $checkProcess = new Process(['pgrep', '-f', "artisan queue:work --queue={$queueName}"]);
        // $checkProcess->run();

        // $isRunning = $checkProcess->isSuccessful(); // true = sudah jalan

        // if (!$isRunning) {
        //     Log::info("Worker belum berjalan, memulai worker untuk queue: $queueName");

        //     $process = Process::fromShellCommandline(
        //         '/usr/bin/php artisan queue:work --queue=' . $queueName .
        //             ' --timeout=300 --sleep=3 > ' . storage_path('logs/worker_out.log') . ' 2>&1'
        //     );

        //     $process->setWorkingDirectory(base_path());
        //     $process->start();
        // } else {
        //     Log::info("Worker untuk queue: $queueName sudah berjalan, tidak dijalankan ulang.");
        // }

        // Cache administrative divisions to avoid loading 8,000+ DB rows on every click!
        $provinsi = \Illuminate\Support\Facades\Cache::rememberForever('provinsi_list', function () {
            return DB::table('provinsis')->select('id', 'name')->get();
        });
        
        $kabupaten = \Illuminate\Support\Facades\Cache::rememberForever('kabupaten_list', function () {
            return DB::table('kabupatens')->select('id', 'province_id', 'full_name')->get();
        });
        
        $kecamatan = \Illuminate\Support\Facades\Cache::rememberForever('kecamatan_list', function () {
            return DB::table('kecamatans')->select('id', 'regency_id', 'name')->get();
        });

        $tableName = 'zu' . $userId . '_contacts';
        if (\Illuminate\Support\Facades\Schema::hasTable($tableName)) {
            $category = DB::table($tableName)->select('category')->distinct()->whereNotNull('category')->where('category', '!=', '')->orderBy('category', 'asc')->get();
        } else {
            $category = collect();
        }

        return Inertia::render('Whatsapp::ContactCreate', [
            'provinsi' => $provinsi,
            'kabupaten' => $kabupaten,
            'kecamatan' => $kecamatan,
            'category' => $category
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $userId = Auth::user()->id;

        // dd($request->all());
        if ($request->file('file')) {
            $request->validate([
                'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
            ]);

            $uploadedFile = $request->file('file');
            $filename = 'uid' . $userId . '__' . uniqid() . '.' . $uploadedFile->getClientOriginalExtension();
            $filePath = 'imports/'  . $filename;

            // Simpan file ke storage/public/imports
            Storage::disk('public')->put($filePath, file_get_contents($uploadedFile));
            // $collection = (new fe())->import(storage_path('app/public/' . $filePath));
            // $cleaned = collect($collection)->map(function ($row) {
            //     return [
            //         'phone' => MyFunction::phone_format($row['phone'] ?? ''),
            //         'name' => $row['name'] ?? '',
            //         'email' => $row['email'] ?? '',
            //     ];
            // });
            // TestJob::dispatchSync($filePath);

            // Log::info('1');
            // $process = new Process([
            //     '/usr/bin/php',
            //     base_path('artisan'),
            //     'queue:work',
            //     '--queue=ooo',
            //     // '--stop-when-empty',
            //     '--timeout=300',      // Maksimum waktu eksekusi worker: 300 detik (5 menit)
            //     '--sleep=3'
            // ]);
            // dd($filePath);

            $process = Process::fromShellCommandline(
                '/usr/bin/php artisan queue:work --queue=ooo --timeout=300 --sleep=3 > ' .
                    storage_path('logs/worker_out.log') . ' 2>&1'
            );

            $process->setWorkingDirectory(base_path());
            // $process->setWorkingDirectory(base_path());
            // $stdoutPath = storage_path('logs/worker_stdout.log');
            // $stderrPath = storage_path('logs/worker_stderr.log');

            // $process->setOutput(fopen($stdoutPath, 'w'));
            // $process->setErrorOutput(fopen($stderrPath, 'w'));
            // $process->disableOutput(); // Jangan nunggu output
            $process->start();

            // $process->setWorkingDirectory(base_path());
            // // // Log::info('2');
            // $process->run();
            // // Log::info($filePath);
            // TestJob::dispatch($filename, $cleaned->toArray())->onQueue('ooo');
            TestJob::dispatch($filePath, $filename)->onQueue('ooo');
            // dd('oke');
            // dd($xx);
            // $file = FastExcel::import($request->file('file'));
            // set_time_limit(0);
            // foreach ($file as $key => $value) {
            //     $formatPhone = MyFunction::phone_format($value['phone']);
            //     $prov_id = DB::table('provinsis')
            //         ->where('name', 'LIKE', '%' . $value['provinsi'] . '%')
            //         ->first();

            //     $kab_id = DB::table('kabupatens')
            //         ->where('full_name', 'LIKE', '%' . $value['kabupaten'] . '%')
            //         ->first();

            //     $kec_id = DB::table('kecamatans')
            //         ->where('name', 'LIKE', '%' . $value['kecamatan'] . '%')
            //         ->first();
            //     $tgl_lahir = !empty($value['tgl_lahir']) ? $value['tgl_lahir'] : null;

            //     $existingContact = Contact::where('phone', $formatPhone)
            //         ->where('category', $value['category'])
            //         ->first();

            //     $data = [
            //         'sapaan' => $value['sapaan'] ?? null,
            //         'panggilan' => $value['panggilan'] ?? null,
            //         'name' => $value['name'] ?? null,
            //         'phone' => $formatPhone,
            //         'email' => $value['email'] ?? null,
            //         'alamat' => $value['alamat'] ?? null,
            //         'category' => $value['category'] ?? null,
            //         'tgl_lahir' => $tgl_lahir,
            //         'provinsi' => $prov_id->id ?? $value['provinsi'] ?? null,
            //         'kabupaten' => $kab_id->id ?? $value['kabupaten']  ?? null,
            //         'kecamatan' =>  $kec_id->id ?? $value['kecamatan'] ?? null,
            //         'pekerjaan' => $value['pekerjaan'] ?? null,
            //         'jenis_kelamin' => $value['jenis_kelamin'] ?? null,
            //         'agama' => $value['agama'] ?? null,
            //         'parameter_1' => $value['parameter_1'] ?? null,
            //         'parameter_2' => $value['parameter_2'] ?? null,
            //         'parameter_3' => $value['parameter_3'] ?? null,
            //         'parameter_4' => $value['parameter_4'] ?? null,
            //         'parameter_5' => $value['parameter_5'] ?? null,
            //     ];

            //     if ($existingContact) {
            //         // dd('oke');
            //         foreach ($data as $key => $val) {
            //             // dd($val);
            //             if (!is_null($val) && is_null($existingContact->$key) || empty($existingContact->$key)) {
            //                 $existingContact->$key = $val;
            //             }
            //         }
            //         $existingContact->save();
            //     } else {
            //         Contact::create($data);
            //     }
            // }
            // dd('oke');
        } else {

            $request->validate([
                'phone' => 'required|max:15'
            ]);
            $formatPhone = MyFunction::phone_format($request->phone);
            
            $bulanIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            $bulanStr = $bulanIndo[date('n') - 1];
            $defaultCategory = "Input Manual ({$bulanStr} " . date('Y') . ")";

            $data = [
                'sapaan' => $request->sapaan ?? null,
                'panggilan' => $request->panggilan ?? null,
                'name' => $request->name ?? null,
                'phone' => $formatPhone,
                'email' => $request->email ?? null,
                'alamat' => $request->alamat ?? null,
                'category' => !empty($request->category) ? $request->category : $defaultCategory,
                'tgl_lahir' => $request->tgl_lahir ?? null,
                'provinsi' => $request->provinsi ?? null,
                'kabupaten' => $request->kabupaten ?? null,
                'kecamatan' => $request->kecamatan ?? null,
                'pekerjaan' => $request->pekerjaan ?? null,
                'jenis_kelamin' => $request->jenis_kelamin ?? null,
                'agama' => $request->agama ?? null,
                'parameter_1' => $request->parameter_1 ?? null,
                'parameter_2' => $request->parameter_2 ?? null,
                'parameter_3' => $request->parameter_3 ?? null,
                'parameter_4' => $request->parameter_4 ?? null,
                'parameter_5' => $request->parameter_5 ?? null,
            ];
            if (!empty($request->id)) {
                $contact = Contact::where('id', $request->id)->first();
            } else {
                $contact = Contact::where('phone', $formatPhone)->first();
            }

            if ($contact) {
                $contact->update($data);
            } else {
                Contact::create($data);
            }
        }

        return redirect()->route('contact.index')->with('success', 'Data berhasil disimpan');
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
    public function edit(Request $request)
    {
        return redirect()->route('contact.index', ['edit_id' => $request->id]);
    }

    /**
     * Get single contact details via JSON.
     */
    public function getDetail(Request $request)
    {
        $contact = Contact::where('id', $request->id)->first();

        if (!$contact) {
            return response()->json([
                'status' => 404,
                'message' => 'Contact not found'
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'data' => $contact
        ]);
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
    public function delete(Request $request)
    {
        // Hapus per ID (dari tombol Delete di baris tabel — tidak perlu password)
        if ($request->id) {
            Contact::where('id', $request->id)->delete();
            return response()->json(['status' => 200, 'message' => 'Data berhasil dihapus']);
        }

        // Hapus per kategori (dari modal Delete — wajib verifikasi password)
        if ($request->has('all_categories')) {
            // Verifikasi password
            $user = auth()->user();
            if (!$user || !\Hash::check($request->input('password', ''), $user->password)) {
                return response()->json(['message' => 'Password salah. Silakan coba lagi.'], 401);
            }

            $allCategories = $request->boolean('all_categories');
            $categories    = $request->input('categories', []);

            $query = Contact::query();

            if (!$allCategories && count($categories) > 0) {
                $query->whereIn('category', $categories);
            }

            $deleted = $query->delete();

            return response()->json([
                'status'  => 200,
                'message' => "Berhasil menghapus {$deleted} kontak",
            ]);
        }

        // Legacy: hapus satu kategori
        if ($request->category) {
            Contact::where('category', $request->category)->delete();
            return response()->json(['status' => 200, 'message' => 'Data berhasil dihapus']);
        }

    }

    public function updateCategory(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'category' => 'nullable|string'
        ]);

        $contact = Contact::where('id', $request->id)->first();
        if ($contact) {
            $contact->update([
                'category' => $request->category
            ]);
            return response()->json([
                'status' => 200,
                'message' => 'Kategori berhasil diperbarui'
            ]);
        }

        return response()->json([
            'status' => 404,
            'message' => 'Kontak tidak ditemukan'
        ], 404);
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'required|integer',
        ]);

        $deletedCount = Contact::whereIn('id', $request->ids)->delete();

        return response()->json([
            'status' => 200,
            'message' => "Berhasil menghapus {$deletedCount} kontak"
        ]);
    }

    public function bulkUpdateCategory(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'required|integer',
            'category' => 'nullable|string',
        ]);

        $updatedCount = Contact::whereIn('id', $request->ids)->update([
            'category' => $request->category
        ]);

        return response()->json([
            'status' => 200,
            'message' => "Berhasil memperbarui kategori {$updatedCount} kontak"
        ]);
    }

    public function export()
    {
        $contacts = Contact::get();

        $data = [];
        foreach ($contacts as $cont) {
            $lahir = Carbon::parse($cont->tgl_lahir)->format('d-m-Y');
            $data[] = [
                'sapaan' => $cont->sapaan,
                'panggilan' => $cont->panggilan,
                'name' => $cont->name,
                'phone' => $cont->phone,
                'email' => $cont->email,
                'tgl_lahir' => $lahir,
                'alamat' => $cont->alamat,
                'category' => $cont->category,
                'provinsi'  => optional(Provinsi::find($cont->provinsi))->name ?? '-',
                'kabupaten' => optional(Kabupaten::find($cont->kabupaten))->name ?? '-',
                'kecamatan' => optional(Kecamatan::find($cont->kecamatan))->name ?? '-',
                'agama' => $cont->agama,
                'pekerjaan' => $cont->pekerjaan,
                'jenis_kelamin' => $cont->jenis_kelamin,
                'parameter_1' => $cont->parameter_1,
                'parameter_2' => $cont->parameter_2,
                'parameter_3' => $cont->parameter_3,
                'parameter_4' => $cont->parameter_4,
                'parameter_5' => $cont->parameter_5
            ];
        }

        FastExcel::data($data)->export('contact.xlsx');

        return response()->download('contact.xlsx');
    }

    /**
     * Export kontak via POST — dengan filter kategori & verifikasi password.
     */
    public function exportPost(Request $request)
    {
        // 1. Verifikasi password
        $user = Auth::user();
        if (!\Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Password salah. Periksa kembali password Anda.'], 401);
        }

        $userId = $user->id;
        $table  = 'zu' . $userId . '_contacts';

        // 2. Ambil data sesuai filter kategori
        $query = DB::table($table)->orderBy('id', 'asc');

        if (!$request->boolean('all_categories') && !empty($request->categories)) {
            $query->whereIn('category', $request->categories);
        }

        $contacts = $query->get();

        // 3. Bangun array untuk FastExcel
        $data = [];
        foreach ($contacts as $cont) {
            $lahir = !empty($cont->tgl_lahir) ? Carbon::parse($cont->tgl_lahir)->format('d-m-Y') : '-';
            $data[] = [
                'Sapaan'        => $cont->sapaan ?? '',
                'Panggilan'     => $cont->panggilan ?? '',
                'Nama'          => $cont->name ?? '',
                'Nomor'         => $cont->phone ?? '',
                'Email'         => $cont->email ?? '',
                'Tgl Lahir'     => $lahir,
                'Alamat'        => $cont->alamat ?? '',
                'Kategori'      => $cont->category ?? '',
                'Provinsi'      => optional(Provinsi::find($cont->provinsi))->name ?? '-',
                'Kabupaten'     => optional(Kabupaten::find($cont->kabupaten))->name ?? '-',
                'Kecamatan'     => optional(Kecamatan::find($cont->kecamatan))->name ?? '-',
                'Agama'         => $cont->agama ?? '',
                'Pekerjaan'     => $cont->pekerjaan ?? '',
                'Jenis Kelamin' => $cont->jenis_kelamin ?? '',
                'Parameter 1'   => $cont->parameter_1 ?? '',
                'Parameter 2'   => $cont->parameter_2 ?? '',
                'Parameter 3'   => $cont->parameter_3 ?? '',
                'Parameter 4'   => $cont->parameter_4 ?? '',
                'Parameter 5'   => $cont->parameter_5 ?? '',
            ];
        }

        // 4. Generate & stream file
        $filename = 'contacts_' . now()->format('Ymd_His') . '.xlsx';
        $filePath = storage_path('app/' . $filename);

        FastExcel::data($data)->export($filePath);

        return response()->download($filePath, $filename)->deleteFileAfterSend(true);
    }
}

