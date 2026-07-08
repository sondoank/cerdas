<?php

$file = '/www/wwwroot/aiwhat.in/aiweb/Modules/Whatsapp/app/Http/Controllers/WhatsappController.php';
$content = file_get_contents($file);

// Replace chat()
$chatNew = <<<EOD
    public function chat()
    {
        \$user_id = Auth::user()->id;
        \$devices = Device::where('user_id', \$user_id)->orWhere('shared_user_id', \$user_id)->get();
        \$owners = \$devices->pluck('user_id')->unique()->toArray();
        
        \$chatQueries = [];
        foreach (\$owners as \$owner_id) {
            \$tableName = 'zu' . \$owner_id . '_responses';
            \$tableContact = 'zu' . \$owner_id . '_contacts';
            
            if (!\Illuminate\Support\Facades\Schema::hasTable(\$tableName)) continue;

            \$owner_device_ids = \$devices->where('user_id', \$owner_id)->pluck('id')->toArray();

            Chat::init(\$tableName);
            
            \$latestPerPhone = DB::table(\$tableName)
                ->selectRaw('MAX(id) as id, phone')
                ->whereIn('token', \$owner_device_ids)
                ->groupBy('phone');

            \$firstContact = DB::table(\$tableContact)
                ->selectRaw("MIN(id) as cid, phone as cphone")
                ->groupBy('phone');

            \$query = DB::table(\$tableName)
                ->joinSub(\$latestPerPhone, 'subquery', "\$tableName.id", '=', 'subquery.id')
                ->leftJoinSub(\$firstContact, 'first_contact', "\$tableName.phone", '=', 'first_contact.cphone')
                ->leftJoin("\$tableContact as ct", 'ct.id', '=', 'first_contact.cid')
                ->whereIn("\$tableName.token", \$owner_device_ids)
                ->select(
                    "\$tableName.phone",
                    "\$tableName.name",
                    "\$tableName.message",
                    "\$tableName.id",
                    "\$tableName.created_at",
                    "\$tableName.token",
                    "ct.category",
                    "ct.name as contact_name",
                    "ct.ai_paused"
                );
            \$chatQueries[] = \$query;
        }

        if (empty(\$chatQueries)) {
            \$chats = collect();
        } else {
            \$mainQuery = array_shift(\$chatQueries);
            foreach (\$chatQueries as \$q) {
                \$mainQuery->union(\$q);
            }
            \$chats = DB::table(DB::raw("({\$mainQuery->toSql()}) as combined"))
                ->mergeBindings(\$mainQuery)
                ->orderBy('id', 'desc')
                ->limit(50)
                ->get()
                ->map(function (\$chat) {
                    \$createdAt = Carbon::parse(\$chat->created_at);
                    \$chat->formatted_date = \$createdAt->isToday()
                        ? \$createdAt->format('H:i')
                        : \$createdAt->diffForHumans();
                    return \$chat;
                });
        }

        \$messages = (object) [];
        \$labels = Contact::select('category')->distinct()->orderBy('category', 'asc')->get();

        \$user = Auth::user();
        \$isTrial = (\$user->produk === 'Trial');
        \$todaySentCount = 0;
        if (\$isTrial) {
            \$tableName = 'zu' . \$user_id . '_responses';
            if (\Illuminate\Support\Facades\Schema::hasTable(\$tableName)) {
                \$todaySentCount = DB::table(\$tableName)
                    ->where('from_me', 'Y')
                    ->whereDate('created_at', Carbon::today())
                    ->count();
            }
        }

        return Inertia::render('Whatsapp::Chat', [
            'chats' => \$chats,
            'messages' => \$messages,
            'devices' => \$devices,
            'labels' => \$labels,
            'templates' => \Modules\Whatsapp\Models\MessageTemplate::where('user_id', \$user_id)->get(),
            'is_trial' => \$isTrial,
            'trial_limit' => 25,
            'today_sent' => \$todaySentCount
        ]);
    }
EOD;
$content = preg_replace('/public function chat\(\)[\s\S]*?(?=public function chatsData)/', $chatNew . "\n\n    ", $content);

// Replace chatsData()
$chatsDataNew = <<<EOD
    public function chatsData(Request \$request)
    {
        \$user_id = Auth::user()->id;
        \$deviceType = \$request->device_type;
        \$deviceId = \$request->device_id;

        \$deviceQuery = Device::where(function(\$q) use (\$user_id) {
            \$q->where('user_id', \$user_id)->orWhere('shared_user_id', \$user_id);
        });
        
        if (\$deviceId) {
            \$deviceQuery->where('id', \$deviceId);
        } else {
            if (\$deviceType === 'official') {
                \$deviceQuery->whereNotNull('meta_phone_number_id');
            } elseif (\$deviceType === 'scan') {
                \$deviceQuery->whereNull('meta_phone_number_id');
            }
        }
        
        \$devices = \$deviceQuery->get();
        \$owners = \$devices->pluck('user_id')->unique()->toArray();

        \$chatQueries = [];
        foreach (\$owners as \$owner_id) {
            \$tableName = 'zu' . \$owner_id . '_responses';
            \$tableContact = 'zu' . \$owner_id . '_contacts';
            
            if (!\Illuminate\Support\Facades\Schema::hasTable(\$tableName)) continue;

            \$owner_device_ids = \$devices->where('user_id', \$owner_id)->pluck('id')->toArray();

            \$latestPerPhone = DB::table(\$tableName)
                ->selectRaw('MAX(id) as id, phone')
                ->whereIn('token', \$owner_device_ids)
                ->groupBy('phone');

            \$firstContact = DB::table(\$tableContact)
                ->selectRaw("MIN(id) as cid, phone as cphone")
                ->groupBy('phone');

            \$query = DB::table(\$tableName)
                ->joinSub(\$latestPerPhone, 'subquery', "\$tableName.id", '=', 'subquery.id')
                ->leftJoinSub(\$firstContact, 'first_contact', "\$tableName.phone", '=', 'first_contact.cphone')
                ->leftJoin("\$tableContact as ct", 'ct.id', '=', 'first_contact.cid')
                ->whereIn("\$tableName.token", \$owner_device_ids)
                ->select(
                    "\$tableName.phone",
                    "\$tableName.name",
                    "\$tableName.message",
                    "\$tableName.id",
                    "\$tableName.created_at",
                    "\$tableName.token",
                    "ct.category",
                    "ct.name as contact_name",
                    "ct.ai_paused"
                );
            \$chatQueries[] = \$query;
        }

        if (empty(\$chatQueries)) {
            \$chats = collect();
        } else {
            \$mainQuery = array_shift(\$chatQueries);
            foreach (\$chatQueries as \$q) {
                \$mainQuery->union(\$q);
            }
            \$chats = DB::table(DB::raw("({\$mainQuery->toSql()}) as combined"))
                ->mergeBindings(\$mainQuery)
                ->orderBy('id', 'desc')
                ->get()
                ->map(function (\$chat) {
                    \$createdAt = Carbon::parse(\$chat->created_at);
                    \$chat->formatted_date = \$createdAt->isToday()
                        ? \$createdAt->format('H:i')
                        : \$createdAt->diffForHumans();
                    return \$chat;
                });
        }

        return response()->json(\$chats);
    }
EOD;
$content = preg_replace('/public function chatsData\(Request \$request\)[\s\S]*?(?=public function messagesData)/', $chatsDataNew . "\n\n    ", $content);

// Replace messagesData()
$messagesDataNew = <<<EOD
    public function messagesData(Request \$request)
    {
        \$user_id = Auth::user()->id;
        \$phone = \$request->phone;

        \$devices = Device::where('user_id', \$user_id)->orWhere('shared_user_id', \$user_id)->get();
        \$owners = \$devices->pluck('user_id')->unique()->toArray();

        \$msgQueries = [];
        foreach (\$owners as \$owner_id) {
            \$tableName = 'zu' . \$owner_id . '_responses';
            if (!\Illuminate\Support\Facades\Schema::hasTable(\$tableName)) continue;
            
            \$owner_device_ids = \$devices->where('user_id', \$owner_id)->pluck('id')->toArray();
            
            \$query = DB::table(\$tableName)
                ->whereIn('token', \$owner_device_ids)
                ->where('phone', \$phone);
                
            \$msgQueries[] = \$query;
        }

        if (empty(\$msgQueries)) {
            \$messages = collect();
        } else {
            \$mainQuery = array_shift(\$msgQueries);
            foreach (\$msgQueries as \$q) {
                \$mainQuery->union(\$q);
            }
            \$messages = DB::table(DB::raw("({\$mainQuery->toSql()}) as combined"))
                ->mergeBindings(\$mainQuery)
                // Remove order by here because vue handles ordering, but we can order asc
                ->orderBy('created_at', 'asc')
                ->get()
                ->map(function (\$message) {
                    \$createdAt = Carbon::parse(\$message->created_at);
                    \$message->formatted_date = \$createdAt->isToday()
                        ? \$createdAt->format('H:i')
                        : \$createdAt->diffForHumans();
                    return \$message;
                });
        }

        return response()->json(\$messages);
    }
EOD;
$content = preg_replace('/public function messagesData\(Request \$request\)[\s\S]*?(?=public function readStory)/', $messagesDataNew . "\n\n    ", $content);

// Replace storeChat()
$storeChatNew = <<<EOD
    public function storeChat(Request \$request)
    {
        \$oke = \$request->all();

        \$user = Auth::user();
        \$phone = MyFunction::phone_format(\$request->phone);
        \$message = \$request->message;
        
        \$devices = Device::where('user_id', \$user->id)->orWhere('shared_user_id', \$user->id)->get();
        \$device_id = null;
        \$owner_id = \$user->id;

        foreach (\$devices as \$dev) {
            \$tableName = 'zu' . \$dev->user_id . '_responses';
            if (\Illuminate\Support\Facades\Schema::hasTable(\$tableName)) {
                \$lastMsg = DB::table(\$tableName)
                    ->where('phone', \$phone)
                    ->where('token', \$dev->id)
                    ->latest('id')
                    ->first();
                if (\$lastMsg) {
                    \$device_id = \$dev->id;
                    \$owner_id = \$dev->user_id;
                    break;
                }
            }
        }
        
        if (!\$device_id) {
            \$defaultDevice = Device::where('user_id', \$user->id)->first();
            \$device_id = \$defaultDevice ? \$defaultDevice->id : null;
        }

        \$data = [
            'user_id' => \$owner_id,
            'device_id' => \$device_id,
            'phone' => \$phone,
            'message' => \$message,
            'file' => \$request->image ?? null,
            'type' => \$request->type ?? 'text',
            'status' => 1,
            'sending_mode' => 'cloud',
            'created_at' => now(),
        ];

        Antrian::insert(\$data);

        \$tableName = 'zu' . \$owner_id . '_responses';
        Chat::init(\$tableName);
        \$chat = new Chat();
        \$chat->setTable(\$tableName);
        \$chat->create([
            'token' => \$device_id,
            'phone' => MyFunction::phone_format(\$phone),
            'name' => 'Me',
            'message' => \$message,
            'from_me' => 'Y',
            'status' => 'pending',
            'created_at' => now(),
        ]);

        event(new ChatUpdated([
            'user_id' => \$owner_id,
            'phone' => \$phone
        ]));

        return response()->json(['status' => 'success']);
    }
EOD;
$content = preg_replace('/public function storeChat\(Request \$request\)[\s\S]*?(?=public function message\(\))/', $storeChatNew . "\n\n    ", $content);

file_put_contents($file, $content);
echo "SUCCESS_UPDATE";
?>
