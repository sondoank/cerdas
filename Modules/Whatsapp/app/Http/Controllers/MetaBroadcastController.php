<?php

namespace Modules\Whatsapp\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Modules\Device\Models\Device;
use Modules\Whatsapp\Models\MetaTemplate;
use App\Models\Antrian;
use App\Models\Contact;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MetaBroadcastController extends Controller
{
    /**
     * Display a listing of official broadcasts.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();
        $query = Antrian::where('user_id', $userId)
            ->whereNotNull('meta_template_id');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('phone', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $perPage = $request->input('perPage', 15);
        if ($perPage === 'all') {
            $broadcasts = $query->orderBy('created_at', 'desc')->paginate(100000);
        } else {
            $broadcasts = $query->orderBy('created_at', 'desc')->paginate((int) $perPage);
        }
        
        $baseQuery = Antrian::where('user_id', $userId)->whereNotNull('meta_template_id');

        // Statistik
        $stats = [
            'total' => (clone $baseQuery)->count(),
            'terkirim' => (clone $baseQuery)->where('status', 2)->count(),
            'gagal' => (clone $baseQuery)->whereIn('status', [3, 4])->count(),
            'proses' => (clone $baseQuery)->whereIn('status', [1, 9])->count(),
            'antre' => (clone $baseQuery)->where('status', 0)->count(),
        ];

        $broadcasts->appends($request->all());

        return Inertia::render('Whatsapp::MetaBroadcastIndex', [
            'broadcasts' => $broadcasts,
            'stats' => $stats,
            'filters' => [
                'search' => $request->search ?? '',
                'perPage' => $perPage
            ]
        ]);
    }

    /**
     * Show the form for creating a new broadcast.
     */
    public function create()
    {
        $userId = Auth::id();
        
        $devices = Device::where(function($query) use ($userId) {
                $query->where('user_id', $userId)
                      ->orWhere('shared_user_id', $userId);
            })
            ->where('provider', 'official')
            ->get();

        $templates = MetaTemplate::where('user_id', $userId)
            ->where('status', 'APPROVED')
            ->get();

        $categories = Contact::select('category')->distinct()
            ->orderBy('category', 'asc')
            ->get();

        return Inertia::render('Whatsapp::MetaBroadcastCreate', [
            'devices' => $devices,
            'templates' => $templates,
            'categories' => $categories
        ]);
    }

    /**
     * Store a newly created broadcast in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'device_id' => 'required',
            'template_id' => 'required',
            'audience_type' => 'required', // 'category', 'manual', 'excel'
            'variables' => 'array'
        ]);

        $userId = Auth::id();
        $device = Device::find($request->device_id);
        $metaTemplate = MetaTemplate::find($request->template_id);

        if (!$device || !$metaTemplate) {
            return redirect()->back()->with('error', 'Device atau Template tidak valid.');
        }

        $contacts = [];
        Log::info('Meta Broadcast Store Request', [
            'audience_type' => $request->audience_type,
            'has_excel' => $request->hasFile('excel_file'),
            'device_id' => $request->device_id
        ]);

        if ($request->audience_type === 'category') {
            $contacts = Contact::where('category', $request->category)->get();
        } elseif ($request->audience_type === 'manual') {
            // Logic for manual numbers
            $numbers = explode(',', $request->manual_numbers);
            foreach ($numbers as $num) {
                $contacts[] = (object)['phone' => trim($num), 'name' => 'Custom'];
            }
        } elseif ($request->audience_type === 'excel' && $request->hasFile('excel_file')) {
            $path = $request->file('excel_file')->getRealPath();
            $excelData = (new \Rap2hpoutre\FastExcel\FastExcel)->import($path);
            
            Log::info('Excel Data Parsed', [
                'count' => count($excelData),
                'first_row' => $excelData->first() ?? 'empty'
            ]);
            
            foreach ($excelData as $row) {
                $rowArray = (array)$row;
                $phone = null;
                
                // First try headers
                $rowLower = [];
                foreach ($rowArray as $k => $v) {
                    $rowLower[strtolower(trim($k))] = $v;
                }
                
                foreach (['phone', 'no hp', 'no_hp', 'nomor hp', 'nomor_hp', 'nomor', 'whatsapp', 'wa'] as $possibleKey) {
                    if (isset($rowLower[$possibleKey]) && !empty($rowLower[$possibleKey])) {
                        $phone = $rowLower[$possibleKey];
                        break;
                    }
                }
                
                // If not found, scan all columns for anything resembling a phone number
                if (!$phone) {
                    foreach ($rowArray as $val) {
                        $valStr = trim((string)$val);
                        if (preg_match('/^[0-9\-\+\s]{9,16}$/', $valStr)) {
                            $phone = $valStr;
                            break;
                        }
                    }
                }

                if ($phone) {
                    // Collect dynamic variables from excel columns (var1, var2, etc) regardless of casing
                    $excelVars = [];
                    for ($i = 1; $i <= 10; $i++) {
                        $targetVar = 'var' . $i;
                        $targetNum = (string)$i;
                        $varVal = null;
                        foreach ($rowArray as $key => $value) {
                            $lowerKey = strtolower(trim((string)$key));
                            if ($lowerKey === $targetVar || $lowerKey === $targetNum) {
                                $varVal = $value;
                                break;
                            }
                        }
                        if ($varVal !== null) $excelVars[] = $varVal;
                    }
                    
                    // Find name column regardless of casing (name or nama)
                    $customerName = 'Pelanggan';
                    foreach ($rowArray as $key => $value) {
                        if (in_array(strtolower(trim($key)), ['name', 'nama'])) {
                            $customerName = $value;
                            break;
                        }
                    }
                    
                    $contacts[] = (object)[
                        'phone' => $phone,
                        'name' => $customerName,
                        'excel_vars' => $excelVars
                    ];
                }
            }
        }

        $mediaUrl = null;
        $mediaType = null;
        if ($request->hasFile('media_file')) {
            $file = $request->file('media_file');
            $extension = $file->getClientOriginalExtension();
            $fileName = time() . '_' . uniqid() . '.' . $extension;
            $file->move(public_path('uploads/wom'), $fileName);
            $mediaUrl = url('uploads/wom/' . $fileName);
            
            // Determine type
            if (in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif'])) $mediaType = 'image';
            elseif (in_array(strtolower($extension), ['mp4', 'mov', 'avi'])) $mediaType = 'video';
            else $mediaType = 'document';
        }

        // Get the device owner for billing
        $billUser = DB::table('users')->where('id', $device->user_id)->first();
        if (!$billUser) {
            return redirect()->back()->with('error', 'Device owner not found.');
        }

        $localRate = $billUser->wa_rate_local ?? 850;
        $globalRate = $billUser->wa_rate_global ?? 1500;
        $totalCost = 0;
        
        Log::info('Contacts Count Before Cost', ['count' => count($contacts ?? [])]);
        
        foreach ($contacts as $contact) {
            $formattedPhone = \App\Helpers\MyFunction::phone_format($contact->phone);
            $totalCost += str_starts_with($formattedPhone, '62') ? $localRate : $globalRate;
        }
        
        Log::info('Total Cost Calculated', ['cost' => $totalCost, 'saldo' => $billUser->saldo]);
        
        // Only enforce balance check if not admin
        if ($billUser->id !== 1 && $billUser->saldo < $totalCost) {
            return redirect()->back()->with('error', 'Saldo klien tidak cukup. Saldo: Rp ' . number_format($billUser->saldo) . ', Dibutuhkan: Rp ' . number_format($totalCost));
        }

        // Deduct Saldo from Device Owner
        if ($totalCost > 0) {
            DB::table('users')->where('id', $billUser->id)->decrement('saldo', $totalCost);
        }

        $batchJudul = "Meta Broadcast: " . $metaTemplate->name . " (" . date('d M Y H:i') . ")";
        
        foreach ($contacts as $contact) {
            $formattedPhone = \App\Helpers\MyFunction::phone_format($contact->phone);
            $rateUsed = str_starts_with($formattedPhone, '62') ? $localRate : $globalRate;

            // Mapping variables: prioritize Excel variables if available
            $processedVariables = [];
            if (isset($contact->excel_vars) && !empty($contact->excel_vars)) {
                $processedVariables = $contact->excel_vars;
            } else {
                $processedVariables = $request->variables ?? [];
                foreach ($processedVariables as $key => $val) {
                    if ($val === '[nama]') $processedVariables[$key] = $contact->name ?? 'Pelanggan';
                }
            }

            $components = [
                [
                    'type' => 'body',
                    'parameters' => array_map(function($v) {
                        return ['type' => 'text', 'text' => $v];
                    }, $processedVariables)
                ]
            ];

            // Add Header Media if exists
            if ($mediaUrl) {
                $mediaParams = ['link' => $mediaUrl];
                if ($mediaType === 'document') {
                    $mediaParams['filename'] = 'Undangan';
                }
                $components[] = [
                    'type' => 'header',
                    'parameters' => [
                        [
                            'type' => $mediaType,
                            $mediaType => $mediaParams
                        ]
                    ]
                ];
            }

            $data[] = [
                'user_id' => $userId,
                'device_id' => $device->id,
                'phone' => $formattedPhone,
                'message' => $metaTemplate->name,
                'meta_template_id' => $metaTemplate->meta_template_id,
                'sending_mode' => 'cloud',
                'payload' => json_encode([
                    'template_name' => $metaTemplate->name,
                    'language' => $metaTemplate->language,
                    'components' => $components
                ]),
                'judul' => $batchJudul,
                'status' => 1,
                'created_at' => $request->schedule_at ? \Carbon\Carbon::parse($request->schedule_at) : now(),
                'updated_at' => now()
            ];
        }

        // Insert into device owner's antrians table
        $tableName = "zu{$device->user_id}_antrians";
        DB::table($tableName)->insert($data);
        
        \App\Jobs\ProsesJob::dispatch($device->id)->onQueue('que-aiwhat-' . $device->id);

        return redirect()->route('wom.broadcast')->with('success', count($data) . ' Pesan broadcast berhasil dijadwalkan.');
    }

    /**
     * Delete a broadcast item.
     */
    public function destroy($id)
    {
        $userId = Auth::id();
        $tableName = "zu{$userId}_antrians";
        DB::table($tableName)->where('id', $id)->delete();

        return redirect()->route('wom.broadcast')->with('success', 'Broadcast berhasil dihapus.');
    }
}
