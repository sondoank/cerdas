<?php

namespace Modules\Whatsapp\Http\Controllers;

use App\Events\AntrianUpdated;
use App\Events\ChatUpdate;
use App\Events\ChatUpdated;
use App\Helpers\MyFunction;
use App\Http\Controllers\Controller;
use App\Jobs\ProsesJob;
use App\Jobs\ProsesPesan;
use App\Models\Antrian;
use App\Models\Chat;
use App\Models\Contact;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Modules\Device\Models\Device;
use Modules\Whatsapp\Models\CrmActivityLog;
use Rap2hpoutre\FastExcel\Facades\FastExcel;
use Symfony\Component\Process\Process;

class WhatsappController extends Controller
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

        public function chat()
    {
        $user_id = Auth::user()->id;
        $devices = Device::where('user_id', $user_id)->orWhere('shared_user_id', $user_id)->get();
        $owners = $devices->pluck('user_id')->unique()->toArray();
        
        $chatQueries = [];
        foreach ($owners as $owner_id) {
            $tableName = 'zu' . $owner_id . '_responses';
            $tableContact = 'zu' . $owner_id . '_contacts';
            
            if (!\Illuminate\Support\Facades\Schema::hasTable($tableName)) continue;

            $owner_device_ids = $devices->where('user_id', $owner_id)->pluck('id')->toArray();

            Chat::init($tableName);
            
            $latestPerPhone = DB::table($tableName)
                ->selectRaw('MAX(id) as id, phone')
                ->whereIn('token', $owner_device_ids)
                ->groupBy('phone');

            $firstContact = DB::table($tableContact)
                ->selectRaw("MIN(id) as cid, phone as cphone")
                ->groupBy('phone');

            $query = DB::table($tableName)
                ->joinSub($latestPerPhone, 'subquery', "$tableName.id", '=', 'subquery.id')
                ->leftJoinSub($firstContact, 'first_contact', "$tableName.phone", '=', 'first_contact.cphone')
                ->leftJoin("$tableContact as ct", 'ct.id', '=', 'first_contact.cid')
                ->whereIn("$tableName.token", $owner_device_ids)
                ->select(
                    "$tableName.phone",
                    "$tableName.name",
                    "$tableName.message",
                    "$tableName.id",
                    "$tableName.created_at",
                    "$tableName.token",
                    "$tableName.from_me",
                    "ct.category",
                    "ct.name as contact_name",
                    "ct.ai_paused"
                );
            $chatQueries[] = $query;
        }

        if (empty($chatQueries)) {
            $chats = collect();
        } else {
            $mainQuery = array_shift($chatQueries);
            foreach ($chatQueries as $q) {
                $mainQuery->union($q);
            }
            $chats = DB::table(DB::raw("({$mainQuery->toSql()}) as combined"))
                ->mergeBindings($mainQuery)
                ->orderBy('id', 'desc')
                ->limit(50)
                ->get()
                ->map(function ($chat) {
                    $createdAt = Carbon::parse($chat->created_at);
                    $chat->formatted_date = $createdAt->isToday()
                        ? $createdAt->format('H:i')
                        : $createdAt->diffForHumans();
                    return $chat;
                });
        }

        $messages = (object) [];
        $labels = Contact::select('category')->distinct()->orderBy('category', 'asc')->get();

        $user = Auth::user();
        $isTrial = ($user->produk === 'Trial');
        $todaySentCount = 0;
        if ($isTrial) {
            $tableName = 'zu' . $user_id . '_responses';
            if (\Illuminate\Support\Facades\Schema::hasTable($tableName)) {
                $todaySentCount = DB::table($tableName)
                    ->where('from_me', 'Y')
                    ->whereDate('created_at', Carbon::today())
                    ->count();
            }
        }

        $wabaIds = Device::where('user_id', $user_id)->pluck('meta_waba_id')->filter()->toArray();
        $templateQuery = DB::table('meta_templates')->whereIn('waba_id', $wabaIds);
        if (stripos($user->name, 'tdw') !== false) {
            $templateQuery->where('name', 'like', '%tdw%');
        }
        $metaTemplates = $templateQuery->get();

        return Inertia::render('Whatsapp::Chat', [
            'chats' => $chats,
            'messages' => $messages,
            'devices' => $devices,
            'labels' => $labels,
            'templates' => \Modules\Whatsapp\Models\MessageTemplate::where('user_id', $user_id)->get(),
            'metaTemplates' => $metaTemplates,
            'is_trial' => $isTrial,
            'trial_limit' => 25,
            'today_sent' => $todaySentCount
        ]);
    }

        public function chatsData(Request $request)
    {
        $user_id = Auth::user()->id;
        $deviceType = $request->device_type;
        $deviceId = $request->device_id;

        $deviceQuery = Device::where(function($q) use ($user_id) {
            $q->where('user_id', $user_id)->orWhere('shared_user_id', $user_id);
        });
        
        if ($deviceId) {
            $deviceQuery->where('id', $deviceId);
        } else {
            if ($deviceType === 'official') {
                $deviceQuery->whereNotNull('meta_phone_number_id');
            } elseif ($deviceType === 'scan') {
                $deviceQuery->whereNull('meta_phone_number_id');
            }
        }
        
        $devices = $deviceQuery->get();
        $owners = $devices->pluck('user_id')->unique()->toArray();

        $chatQueries = [];
        foreach ($owners as $owner_id) {
            $tableName = 'zu' . $owner_id . '_responses';
            $tableContact = 'zu' . $owner_id . '_contacts';
            
            if (!\Illuminate\Support\Facades\Schema::hasTable($tableName)) continue;

            $owner_device_ids = $devices->where('user_id', $owner_id)->pluck('id')->toArray();

            $latestPerPhone = DB::table($tableName)
                ->selectRaw('MAX(id) as id, phone')
                ->whereIn('token', $owner_device_ids)
                ->groupBy('phone');

            $firstContact = DB::table($tableContact)
                ->selectRaw("MIN(id) as cid, phone as cphone")
                ->groupBy('phone');

            $query = DB::table($tableName)
                ->joinSub($latestPerPhone, 'subquery', "$tableName.id", '=', 'subquery.id')
                ->leftJoinSub($firstContact, 'first_contact', "$tableName.phone", '=', 'first_contact.cphone')
                ->leftJoin("$tableContact as ct", 'ct.id', '=', 'first_contact.cid')
                ->whereIn("$tableName.token", $owner_device_ids)
                ->select(
                    "$tableName.phone",
                    "$tableName.name",
                    "$tableName.message",
                    "$tableName.id",
                    "$tableName.created_at",
                    "$tableName.token",
                    "$tableName.from_me",
                    "ct.category",
                    "ct.name as contact_name",
                    "ct.ai_paused"
                );
            $chatQueries[] = $query;
        }

        if (empty($chatQueries)) {
            $chats = collect();
        } else {
            $mainQuery = array_shift($chatQueries);
            foreach ($chatQueries as $q) {
                $mainQuery->union($q);
            }
            $chats = DB::table(DB::raw("({$mainQuery->toSql()}) as combined"))
                ->mergeBindings($mainQuery)
                ->orderBy('id', 'desc')
                ->get()
                ->map(function ($chat) {
                    $createdAt = Carbon::parse($chat->created_at);
                    $chat->formatted_date = $createdAt->isToday()
                        ? $createdAt->format('H:i')
                        : $createdAt->diffForHumans();
                    return $chat;
                });
        }

        return response()->json($chats);
    }

    public function messagesData(Request $request)
    {
        $user_id = Auth::user()->id;
        $phone = $request->phone;
        
        $devices = Device::where('user_id', $user_id)->orWhere('shared_user_id', $user_id)->get();
        $owners = $devices->pluck('user_id')->unique()->toArray();
        
        $messages = collect();
        foreach ($owners as $owner_id) {
            $tableName = 'zu' . $owner_id . '_responses';
            if (\Illuminate\Support\Facades\Schema::hasTable($tableName)) {
                $owner_device_ids = $devices->where('user_id', $owner_id)->pluck('id')->toArray();
                $msgs = DB::table($tableName)
                    ->whereIn('token', $owner_device_ids)
                    ->where('phone', $phone)
                    ->get();
                $messages = $messages->concat($msgs);
            }
        }
        
        $messages = $messages->sortBy('id')->values()->map(function ($message) {
            $createdAt = Carbon::parse($message->created_at);
            $message->formatted_date = $createdAt->isToday()
                ? $createdAt->format('H:i')
                : $createdAt->diffForHumans();
            return $message;
        });

        return response()->json($messages);
    }

    public function bulkAction(Request $request)
    {
        $uid = Auth::user()->id;
        $action = $request->action;
        $phones = $request->phones;
        $payload = $request->payload;

        if (!$phones || count($phones) === 0) {
            return response()->json(['status' => 'error', 'message' => 'No phones selected']);
        }

        if ($action === 'delete') {
            $table = 'zu' . $uid . '_responses';
            DB::table($table)->whereIn('phone', $phones)->delete();
            return response()->json(['status' => 'success', 'message' => 'Berhasil menghapus ' . count($phones) . ' obrolan.']);
        }

        if ($action === 'label') {
            $tableContact = 'zu' . $uid . '_contacts';
            DB::table($tableContact)->whereIn('phone', $phones)->update(['category' => $payload]);
            return response()->json(['status' => 'success', 'message' => 'Berhasil mengganti kategori untuk ' . count($phones) . ' obrolan.']);
        }

        return response()->json(['status' => 'error', 'message' => 'Invalid action']);
    }
    public function storeReminder(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'remind_at' => 'required|date',
            'note' => 'nullable|string'
        ]);

        $uid = Auth::user()->id;
        
        \App\Models\ChatReminder::create([
            'user_id' => $uid,
            'phone' => $request->phone,
            'remind_at' => $request->remind_at,
            'note' => $request->note,
            'status' => 'pending'
        ]);

        return response()->json(['status' => 'success', 'message' => 'Pengingat berhasil disimpan']);
    }

        public function deleteChat(Request $request)
    {
        $user = Auth::user();
        $phone = $request->phone;
        $devices = Device::where('user_id', $user->id)->orWhere('shared_user_id', $user->id)->get();
        $owners = $devices->pluck('user_id')->unique()->toArray();
        
        $deleted = false;
        foreach ($owners as $owner_id) {
            $table = 'zu' . $owner_id . '_responses';
            if (\Illuminate\Support\Facades\Schema::hasTable($table)) {
                $resp = DB::table($table)->where('phone', $phone)->delete();
                if ($resp) $deleted = true;
            }
        }

        return response()->json([$deleted, 'status' => 200]);
    }

        public function saveNote(Request $request)
    {
        $user = Auth::user();
        $phone = $request->phone;
        $note = $request->note;
        $devices = Device::where('user_id', $user->id)->orWhere('shared_user_id', $user->id)->get();
        $owners = $devices->pluck('user_id')->unique()->toArray();
        
        foreach ($owners as $owner_id) {
            $table = 'zu' . $owner_id . '_contacts';
            if (\Illuminate\Support\Facades\Schema::hasTable($table)) {
                DB::table($table)->where('phone', $phone)->update(['note' => $note]);
            }
        }

        return response()->json(['status' => 'success']);
    }

        public function toggleAi(Request $request)
    {
        $user = Auth::user();
        $phone = $request->phone;
        $status = $request->status;
        $devices = Device::where('user_id', $user->id)->orWhere('shared_user_id', $user->id)->get();
        $owners = $devices->pluck('user_id')->unique()->toArray();
        
        foreach ($owners as $owner_id) {
            $table = 'zu' . $owner_id . '_contacts';
            if (\Illuminate\Support\Facades\Schema::hasTable($table)) {
                DB::table($table)->where('phone', $phone)->update(['ai_paused' => $status]);
            }
        }

        return response()->json(['status' => 'success', 'ai_paused' => $status]);
    }

    public function uploadFile(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240', // Max 10MB
            'phone' => 'required'
        ]);

        $user = Auth::user();
        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/chat'), $fileName);
        $fileUrl = asset('uploads/chat/' . $fileName);

        $mimeType = $file->getClientMimeType();
        $type = 'document';
        if (str_contains($mimeType, 'image')) $type = 'image';
        elseif (str_contains($mimeType, 'video')) $type = 'video';
        elseif (str_contains($mimeType, 'audio')) $type = 'audio';

        // Prepare request for storeChat logic
        $request->merge([
            'image' => $fileUrl,
            'message' => $request->message ?? '',
            'type' => $type
        ]);

        return $this->storeChat($request);
    }

        public function storeChat(Request $request)
    {
        $oke = $request->all();

        $user = Auth::user();
        $phone = MyFunction::phone_format($request->phone);
        $message = $request->message;
        
        $devices = Device::where('user_id', $user->id)->orWhere('shared_user_id', $user->id)->get();
        $device_id = null;
        $owner_id = $user->id;

        foreach ($devices as $dev) {
            $tableName = 'zu' . $dev->user_id . '_responses';
            if (\Illuminate\Support\Facades\Schema::hasTable($tableName)) {
                $lastMsg = DB::table($tableName)
                    ->where('phone', $phone)
                    ->where('token', $dev->id)
                    ->latest('id')
                    ->first();
                if ($lastMsg) {
                    $device_id = $dev->id;
                    $owner_id = $dev->user_id;
                    break;
                }
            }
        }
        
        if (!$device_id) {
            $defaultDevice = Device::where('user_id', $user->id)->first();
            $device_id = $defaultDevice ? $defaultDevice->id : null;
        }

        $data = [
            'user_id' => $owner_id,
            'device_id' => $device_id,
            'phone' => $phone,
            'message' => $message,
            'file' => $request->image ?? null,
            'type' => $request->type ?? 'text',
            'status' => 1,
            'sending_mode' => 'cloud',
            'created_at' => now(),
        ];

        $antrianTableName = 'zu' . $owner_id . '_antrians';
        if (!\Illuminate\Support\Facades\Schema::hasTable($antrianTableName)) {
            \App\Models\Antrian::init($antrianTableName);
        }
        DB::table($antrianTableName)->insert($data);

        $tableName = 'zu' . $owner_id . '_responses';
        Chat::init($tableName);
        $chat = new Chat();
        $chat->setTable($tableName);
        $chat->create([
            'token' => $device_id,
            'phone' => MyFunction::phone_format($phone),
            'name' => 'Me',
            'message' => $message,
            'from_me' => 'Y',
            'status' => 'pending',
            'created_at' => now(),
        ]);

        event(new ChatUpdated([
            'user_id' => $owner_id,
            'phone' => $phone
        ]));
        
        if ($owner_id !== $user->id) {
            event(new ChatUpdated([
                'user_id' => $user->id,
                'phone' => $phone
            ]));
        }

        return response()->json(['status' => 'success']);
    }

    public function sendCrmTemplate(Request $request)
    {
        $user = Auth::user();
        $phone = MyFunction::phone_format($request->phone);
        $templateName = $request->template;
        $device_id = $request->device_id;
        
        if (!$templateName) {
            return response()->json(['success' => false, 'message' => 'Template harus dipilih.']);
        }

        $device = Device::where(function($q) use ($user) {
            $q->where('user_id', $user->id)->orWhere('shared_user_id', $user->id);
        });
        if ($device_id) {
            $device = $device->where('id', $device_id);
        }
        $device = $device->first();
        
        if (!$device || $device->provider !== 'official') {
            return response()->json(['success' => false, 'message' => 'Hanya device Official API yang dapat mengirim template.']);
        }
        
        $biaya = $user->biaya_pesan > 0 ? $user->biaya_pesan : 200;
        if ($user->saldo < $biaya) {
            return response()->json(['success' => false, 'message' => 'Saldo Anda tidak cukup untuk mengirim template. Saldo: Rp ' . number_format($user->saldo) . ', Biaya: Rp ' . number_format($biaya)]);
        }
        
        $templateData = DB::table('meta_templates')
            ->where('waba_id', $device->meta_waba_id)
            ->where('name', $templateName)
            ->first();
            
        $templateLang = $templateData ? $templateData->language : 'id';
        
        $data = [
            'device_id' => $device->id,
            'token' => $device->id,
            'phone' => $phone,
            'type' => 'template',
            'template' => [
                'name' => $templateName,
                'language' => ['code' => $templateLang],
                'components' => [],
            ],
        ];
        
        try {
            $json = \App\Helpers\NewWa::send($data);
            $result = json_decode($json, true);
            
            if (isset($result['status']) && $result['status'] === true) {
                DB::table('users')->where('id', $user->id)->decrement('saldo', $biaya);
                
                $antrianTableName = 'zu' . $user->id . '_antrians';
                if (!\Illuminate\Support\Facades\Schema::hasTable($antrianTableName)) {
                    \App\Models\Antrian::init($antrianTableName);
                }
                
                DB::table($antrianTableName)->insert([
                    'user_id' => $user->id,
                    'device_id' => $device->id,
                    'phone' => $phone,
                    'message' => 'Template: ' . $templateName,
                    'type' => 'template',
                    'status' => 2,
                    'judul' => 'Balasan CRM (Template)',
                    'sending_mode' => 'cloud',
                    'created_at' => now(),
                ]);
                
                $tableName = 'zu' . $user->id . '_responses';
                \App\Models\Chat::init($tableName);
                $chat = new \App\Models\Chat();
                $chat->setTable($tableName);
                $chat->create([
                    'token' => $device->id,
                    'phone' => $phone,
                    'name' => 'Me',
                    'message' => 'Template: ' . $templateName,
                    'from_me' => 'Y',
                    'status' => 'sent',
                    'created_at' => now(),
                ]);
                
                event(new \App\Events\ChatUpdated([
                    'user_id' => $user->id,
                    'phone' => $phone
                ]));
                
                return response()->json(['success' => true, 'message' => 'Template berhasil dikirim', 'biaya' => $biaya]);
            } else {
                return response()->json(['success' => false, 'message' => 'Gagal mengirim template: ' . ($result['error'] ?? $result['message'] ?? 'Unknown error')]);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'System error: ' . $e->getMessage()]);
        }
    }

    public function message()
    {
        return Inertia::render('Whatsapp::Message');
    }

    public function platform()
    {
        return Inertia::render('Whatsapp::Platform');
    }

    public function blast()
    {
        $user_id = Auth::user()->id;
        $device_id = Device::where('user_id', $user_id)->first();
        // dd($user_id);

        $statusCounts = Antrian::where('user_id', $user_id)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $draft      = $statusCounts[0] ?? 0;
        $pending    = $statusCounts[1] ?? 0;
        $terkirim   = $statusCounts[2] ?? 0;
        $gagal      = $statusCounts[3] ?? 0;
        $pause      = $statusCounts[5] ?? 0;
        $diproses   = $statusCounts[9] ?? 0;
        $total_pesan= $statusCounts->sum();

        $settings   = Antrian::where('user_id', $user_id)
            ->select('id', 'phone', DB::raw('LEFT(message, 60) as message'), 'status', 'sending_mode', 'created_at')
            ->orderBy('id', 'desc')
            ->paginate(request('per_page', 10));

        // $process = Process::fromShellCommandline(
        //     '/usr/bin/php artisan queue:work --queue=did' . $device_id . ' --timeout=300 --sleep=3 > ' .
        //         storage_path('logs/worker_out.log') . ' 2>&1'
        // );

        // $process->setWorkingDirectory(base_path());

        // $process->start();

        // event(new AntrianUpdated(['draft' => $draft, 'pending' => $pending, 'terkirim' => $terkirim, 'gagal' => $gagal]));

        // Trial Usage Logic
        $user = Auth::user();
        $isTrial = ($user->produk === 'Trial');
        $todaySentCount = 0;
        if ($isTrial) {
            $tableName = 'zu' . $user_id . '_responses';
            $todaySentCount = DB::table($tableName)
                ->where('from_me', 'Y')
                ->whereDate('created_at', Carbon::today())
                ->count();
        }

        $devices = Device::where('user_id', $user_id)->whereNull('meta_phone_number_id')->get();

        return Inertia::render(
            'Whatsapp::Blast',
            [
                'settings' => $settings,
                'draft' => $draft,
                'pending' => $pending,
                'terkirim' => $terkirim,
                'gagal' => $gagal,
                'pause' => $pause,
                'diproses' => $diproses,
                'total_pesan' => $total_pesan,
                'uid' => $user_id,
                'is_trial' => $isTrial,
                'trial_limit' => 25,
                'today_sent' => $todaySentCount,
                'devices' => $devices,
                'category' => Inertia::lazy(function () use ($user_id) {
                    $tableName = 'zu' . $user_id . '_contacts';
                    return \Illuminate\Support\Facades\Schema::hasTable($tableName) ? DB::table($tableName)->select('category')->distinct()->whereNotNull('category')->where('category', '!=', '')->orderBy('category', 'asc')->get() : collect();
                }),
                'jenisKelamin' => Inertia::lazy(function () use ($user_id) {
                    $tableName = 'zu' . $user_id . '_contacts';
                    return \Illuminate\Support\Facades\Schema::hasTable($tableName) ? DB::table($tableName)->select('jenis_kelamin')->distinct()->whereNotNull('jenis_kelamin')->where('jenis_kelamin', '!=', '')->get() : collect();
                }),
                'formPekerjaan' => Inertia::lazy(function () use ($user_id) {
                    $tableName = 'zu' . $user_id . '_contacts';
                    return \Illuminate\Support\Facades\Schema::hasTable($tableName) ? DB::table($tableName)->select('pekerjaan')->distinct()->whereNotNull('pekerjaan')->where('pekerjaan', '!=', '')->get() : collect();
                }),
                'provinsi' => Inertia::lazy(fn () => \App\Models\Contact::getActiveRegions($user_id)['provinsi']),
                'agama' => Inertia::lazy(function () use ($user_id) {
                    $tableName = 'zu' . $user_id . '_contacts';
                    return \Illuminate\Support\Facades\Schema::hasTable($tableName) ? DB::table($tableName)->select('agama')->distinct()->whereNotNull('agama')->where('agama', '!=', '')->get() : collect();
                }),
            ]
        );
    }


    public function createBlast()
    {

        // Log::info('halo');
        $user_id = Auth::user()->id;
        $devices = Device::where('user_id', $user_id)->whereNull('meta_phone_number_id')->get();
        // $category = Contact::select('category')->distinct()->get();
        $category = Contact::select('category')->distinct()
            ->orderBy('category', 'asc')
            ->get();

        // dd($categoryResponse);
        $jenisKelamin = Contact::select('jenis_kelamin')->distinct()->get();
        $formPekerjaan = Contact::select('pekerjaan')->distinct()->get();
        // dd($formPekerjaan);
        $provinsi = \App\Models\Contact::getActiveRegions($user_id)['provinsi'];
        $agama = Contact::select('agama')->distinct()->get();

        return Inertia::render(
            'Whatsapp::BlastCreate',
            [
                'devices' => $devices,
                'category' => $category,
                'jenisKelamin' => $jenisKelamin,
                'formPekerjaan' => $formPekerjaan,
                'provinsi' => $provinsi,
                'agama' => $agama
            ]
        );
    }

    public function storeBlast(Request $request)
    {
        // dd($request->all());
        // $validate = $request->validate(
        //     [
        //         'file' => 'mimes:xlsx,xls',
        //         // 'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        //         'message' => 'required',
        //     ],
        //     [
        //         'file.mimes' => 'File harus berupa file excel',
        //         'message.required' => 'Pesan harus diisi',
        //     ]
        // );
        // // dd($request->all());
        // if (!$validate) {
        //     return redirect()->back()->with('error', 'Gagal menyimpan data');
        // }

        // dd($request->all());

        $user_id = Auth::user()->id;
        $device_ids = (array) $request->device;
        $device_id = $device_ids[0] ?? null; // For logging or fallback
        $device_count = count($device_ids);


        if ($request->file('image')) {

            $thisYear = Carbon::now()->format('Y');
            $thisMonth = Carbon::now()->format('m');
            $thisDay = Carbon::now()->format('d');

            $image = $request->file('image');
            $imageName = $image->getClientOriginalName();

            $relativePath = 'file_blast/' . $thisYear . '/' . $thisMonth . '/' . $thisDay;
            $fullPath = public_path($relativePath);


            if (!File::exists($fullPath)) {
                File::makeDirectory($fullPath, 0755, true);
            }

            // Pindahkan file ke folder tujuan
            $image->move($fullPath, $imageName);

            // Buat URL untuk diakses secara publik
            $image_url = asset($relativePath . '/' . $imageName);
        }

        // dd($pause);
        // dd($request->all());

        $data = [];

        if ($request->file) {
            $file = FastExcel::import($request->file('file'));
            $i = 1;

            foreach ($file as $row) {
                // Normalize column keys to lowercase for flexible matching
                $rowLower = array_change_key_case($row, CASE_LOWER);

                // Try to find the phone column with common names
                $phoneValue = $rowLower['phone'] 
                    ?? $rowLower['no_hp'] 
                    ?? $rowLower['nomor'] 
                    ?? $rowLower['no_telp'] 
                    ?? $rowLower['no_telepon'] 
                    ?? $rowLower['whatsapp'] 
                    ?? $rowLower['wa'] 
                    ?? $rowLower['hp'] 
                    ?? $rowLower['telepon'] 
                    ?? $rowLower['nomer'] 
                    ?? null;

                if (empty($phoneValue)) {
                    continue; // Skip rows without a valid phone number
                }

                $pause = rand($request->min, $request->max);

                if ($request->jumlah_pesan > 0 && $i % $request->jumlah_pesan == 0) {
                    $pause += $request->jeda;
                }
                // dd($row);
                $message = MyFunction::ReplaceArray($row, $request->message);
                $message = str_replace('[salam]', MyFunction::salam('salam'), $message);
                $message = MyFunction::spintax($message);
                
                $target_device_id = null;
                if ($device_count > 0) {
                    $target_device_id = $device_ids[($i - 1) % $device_count];
                }

                $data[] = [
                    'phone' => MyFunction::phone_format($phoneValue),
                    'message' => $message,
                    'file' => $image_url ?? null,
                    'file_name' => $imageName ?? null,
                    'user_id' => $user_id,
                    'device_id' => $target_device_id,
                    'status' => 0,
                    'sending_mode' => $request->sending_mode ?? 'cloud',
                    'created_at' => now(),
                    'pause' => $pause,
                    'processed_at' => now(),
                ];
                $i++;
            }
        }

        if ($request->metode == 'Kontak') {
            // $message = str_replace('[nama]', '[name]', $request->message);

            $category = $request->category;
            // if ($category == 'response') {
            //     $contacts = Contact::where('category', $category)->whereBetween('created_at', [$request->dari_tgl, $request->ke_tgl])->get();
            //     // dd($contacts);
            // } else {
            $filters = ['agama', 'pekerjaan', 'jenis_kelamin', 'provinsi', 'kabupaten', 'kecamatan'];

            $contacts = Contact::where('category', $category);

            foreach ($filters as $filter) {
                if ($request->filled($filter)) {
                    $contacts->where($filter, $request->$filter);
                }
            }

            $contacts = $contacts->get();

            // }
            // dd($contacts);
            $i = 1;

            foreach ($contacts as $contact) {
                // dd($contact);
                // Log::info([$request->jeda, $request->jumlah_pesan]);
                // Log::info(['i', $i]);
                $pause = rand($request->min, $request->max);
                if ($request->jumlah_pesan > 0 && $i % $request->jumlah_pesan == 0) {
                    $pause += $request->jeda;
                    // Log::info(['p', $pause]);
                }

                $messa = MyFunction::replace_daerah($request->message, $contact);
                $message = MyFunction::ReplaceArray($contact->toArray(), $messa);
                $message = str_replace('[salam]', MyFunction::salam('salam'), $message);
                $message = MyFunction::spintax($message);
                $mess = str_replace('[nama]', $contact->name, $message);

                $target_device_id = null;
                if ($device_count > 0) {
                    $target_device_id = $device_ids[($i - 1) % $device_count];
                }

                // dd($message);
                $data[] = [
                    'phone' => MyFunction::phone_format($contact->phone),
                    'message' => $mess,
                    'file' => $image_url ?? null,
                    'file_name' => $imageName ?? null,
                    'user_id' => $user_id,
                    'device_id' => $target_device_id,
                    'status' => 0,
                    'sending_mode' => $request->sending_mode ?? 'cloud',
                    'created_at' => now(),
                    'pause' => $pause,
                    'processed_at' => now(),
                ];

                $i++;
            }
        }

        if ($request->metode == 'Manual') {
            $message = $request->message;
            $message = str_replace('[salam]', MyFunction::salam('salam'), $request->message);
            $message = MyFunction::spintax($message);
            // dd($message);

            $data[] = [
                'phone' => MyFunction::phone_format($request->nomor),
                'message' => $message,
                'file' => $image_url ?? null,
                'file_name' => $imageName ?? null,
                'user_id' => $user_id,
                'device_id' => $device_ids[0] ?? null,
                'status' => 0,
                'sending_mode' => $request->sending_mode ?? 'cloud',
                'created_at' => now(),
                'processed_at' => now(),
            ];
        }


        Antrian::insert($data);

        // Log Activity
        CrmActivityLog::create([
            'user_id' => $user_id,
            'device_id' => $device_id,
            'target' => 'Blast (' . $request->metode . ')',
            'message' => 'Blast Created with ' . count($data) . ' messages.',
            'status' => 'Created',
            'type' => 'Blast'
        ]);

        return redirect()->route('blast.draft')->with('success', 'Blast Berhasil disimpan');
    }


    public function hapusBlast(Request $request)
    {
        $userId = Auth::id();

        if ($request->id) {
            Antrian::where('id', $request->id)->where('user_id', $userId)->delete();
        } elseif ($request->type === 'all') {
            Antrian::where('user_id', $userId)->delete();
        } elseif ($request->type == '0') {
            Antrian::where('status', 0)->where('user_id', $userId)->delete();
        } elseif ($request->type == '3') {
            Antrian::whereIn('status', [3, 4])->where('user_id', $userId)->delete();
        } elseif ($request->type) {
            Antrian::where('status', $request->type)->where('user_id', $userId)->delete();
        } else {
            $ids = $request->input('ids');
            if (!empty($ids)) {
                Antrian::whereIn('id', $ids)->where('user_id', $userId)->delete();
            }
        }

        return redirect()->route('blast')->with('success', 'Blast Berhasil dihapus');
    }

    public function draftBlast()
    {

        $user_id = Auth::user()->id;
        // $device_id = Device::where('user_id', $user_id)->first()->id;
        $settings = Antrian::where('status', 0)->paginate(10000);



        return Inertia::render('Whatsapp::BlastDraft', ['settings' => $settings]);
    }


    public function prosesBlast(Request $request)
    {
        $user_id = Auth::user()->id;

        if ($request->type !== null) {

            $device_id = Device::where('user_id', $user_id)->first()->id;
            if ($request->type == '3') {
                $antrians = Antrian::whereIn('status', [3, 4])
                    ->where('user_id', $user_id)
                    ->update(['status' => 1]);
            } else {
                $antrians = Antrian::where('status', $request->type)
                    ->where('user_id', $user_id)
                    ->update(['status' => 1]);
            }

            // foreach ($antrians as $antrian) {
            //     $antrian->update(['status' => 1]);
            //     // event(new AntrianUpdated($user_id));
            // }
        } elseif ($request->input('ids')) {

            $antrians = Antrian::whereIn('id', $request->input('ids'))->update(['status' => 1]);
            // foreach ($antrians as $antrian) {
            //     $antrian->update(['status' => 1]);
            //     // event(new AntrianUpdated($user_id));
            // }
        } elseif ($request->id) {

            $antrian = Antrian::find($request->id);
            if ($antrian) {
                $antrian->update(['status' => 1]);
                if ($antrian->device_id && $antrian->sending_mode === 'cloud') {
                    \App\Jobs\ProsesJob::dispatch($antrian->device_id)->onQueue('whatsapp-messages');
                }
            }
            return redirect('/crm/blast');
        }

        // Automatic Queue Processing via Supervisor
        // No manual worker spawning needed as Supervisor monitors the 'whatsapp-messages' queue.
        
        $did = Antrian::where('status', 1)
            ->where('sending_mode', 'cloud')
            ->whereNotNull('device_id')
            ->select('device_id')
            ->groupBy('device_id')
            ->get();
            
        foreach ($did as $data) {
            $device_id = $data->device_id;
            ProsesJob::dispatch($device_id)->onQueue('whatsapp-messages');
        }


        // Log Activity
        CrmActivityLog::create([
            'user_id' => $user_id,
            'device_id' => $device_id,
            'target' => 'Blast Process',
            'message' => 'Blast Processed/Resumed.',
            'status' => 'Processing',
            'type' => 'Blast'
        ]);

        return response()->json([
            'status' => 200,
            'message' => 'Proses pesan berhasil',
        ]);
    }


    protected function getAntrianCounts()
    {
        return [
            'draft' => Antrian::where('status', 0)->count(),
            'pending' => Antrian::where('status', 1)->count(),
            'terkirim' => Antrian::where('status', 2)->count(),
            'gagal' => Antrian::where('status', 3)->count(),
        ];
    }

    public function pauseBlast(Request $request)
    {
        $user_id = Auth::user()->id;
        // dd($user_id);
        // $device_id = Device::where('user_id', $user_id)->first()->id;
        if ($request->id) {
            // dd($request->id);
            Antrian::where('id', $request->id)
                ->whereIn('status', [1, 9])
                ->update(['status' => 5]);
        } else {
            Antrian::where('user_id', $user_id)
                ->whereIn('status', [1, 9])
                ->update(['status' => 5]);
            // dd($na);
        }


        // Log Activity
        CrmActivityLog::create([
            'user_id' => $user_id,
            'device_id' => null,
            'target' => 'Blast Process',
            'message' => 'Blast Paused.',
            'status' => 'Paused',
            'type' => 'Blast'
        ]);

        return redirect()->route('blast')->with('success', 'Blast Berhasil di pause');
    }

    public function mobileAgent()
    {
        $user_id = Auth::user()->id;
        $agents = \App\Models\MobileAgent::where('user_id', $user_id)->get();

        // Update status online/offline berdasarkan last_seen_at (timeout 3 menit)
        foreach ($agents as $agent) {
            if ($agent->last_seen_at && \Carbon\Carbon::parse($agent->last_seen_at)->diffInMinutes(now()) > 3) {
                if ($agent->is_online) {
                    $agent->is_online = false;
                    $agent->save();
                }
            }
        }

        return Inertia::render('Whatsapp::MobileAgent', [
            'agents' => $agents
        ]);
    }

    public function deleteMobileAgent(Request $request)
    {
        $user_id = Auth::user()->id;
        $agent = \App\Models\MobileAgent::where('user_id', $user_id)->where('id', $request->id)->first();

        if ($agent) {
            // Cabut akses token Sanctum agar APK otomatis ter-logout (Mencegah Ghost Agent)
            if ($agent->agent_token) {
                $tokenId = explode('|', $agent->agent_token)[0];
                Auth::user()->tokens()->where('id', $tokenId)->delete();
            }
            $agent->delete();
        }

        return redirect()->back()->with('success', 'Agent berhasil dihapus dan koneksi diputus permanen.');
    }
}
