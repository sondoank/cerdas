<?php

$file = '/www/wwwroot/aiwhat.in/aiweb/Modules/Whatsapp/app/Http/Controllers/WhatsappController.php';
$content = file_get_contents($file);

function replaceMethod($name, $newContent, $content) {
    return preg_replace('/public function ' . $name . '\(Request \$request\)[\s\S]*?(?=public function (saveNote|toggleAi|uploadFile|storeChat|message|storeReminder|deleteChat|bulkAction))/', $newContent . "\n\n    ", $content);
}

$deleteChatNew = <<<EOD
    public function deleteChat(Request \$request)
    {
        \$user = Auth::user();
        \$phone = \$request->phone;
        \$devices = Device::where('user_id', \$user->id)->orWhere('shared_user_id', \$user->id)->get();
        \$owners = \$devices->pluck('user_id')->unique()->toArray();
        
        \$deleted = false;
        foreach (\$owners as \$owner_id) {
            \$table = 'zu' . \$owner_id . '_responses';
            if (\Illuminate\Support\Facades\Schema::hasTable(\$table)) {
                \$resp = DB::table(\$table)->where('phone', \$phone)->delete();
                if (\$resp) \$deleted = true;
            }
        }

        return response()->json([\$deleted, 'status' => 200]);
    }
EOD;

$saveNoteNew = <<<EOD
    public function saveNote(Request \$request)
    {
        \$user = Auth::user();
        \$phone = \$request->phone;
        \$note = \$request->note;
        \$devices = Device::where('user_id', \$user->id)->orWhere('shared_user_id', \$user->id)->get();
        \$owners = \$devices->pluck('user_id')->unique()->toArray();
        
        foreach (\$owners as \$owner_id) {
            \$table = 'zu' . \$owner_id . '_contacts';
            if (\Illuminate\Support\Facades\Schema::hasTable(\$table)) {
                DB::table(\$table)->where('phone', \$phone)->update(['note' => \$note]);
            }
        }

        return response()->json(['status' => 'success']);
    }
EOD;

$toggleAiNew = <<<EOD
    public function toggleAi(Request \$request)
    {
        \$user = Auth::user();
        \$phone = \$request->phone;
        \$status = \$request->status;
        \$devices = Device::where('user_id', \$user->id)->orWhere('shared_user_id', \$user->id)->get();
        \$owners = \$devices->pluck('user_id')->unique()->toArray();
        
        foreach (\$owners as \$owner_id) {
            \$table = 'zu' . \$owner_id . '_contacts';
            if (\Illuminate\Support\Facades\Schema::hasTable(\$table)) {
                DB::table(\$table)->where('phone', \$phone)->update(['ai_paused' => \$status]);
            }
        }

        return response()->json(['status' => 'success', 'ai_paused' => \$status]);
    }
EOD;

$content = replaceMethod('deleteChat', $deleteChatNew, $content);
$content = replaceMethod('saveNote', $saveNoteNew, $content);
$content = preg_replace('/public function toggleAi\(Request \$request\)[\s\S]*?(?=public function uploadFile)/', $toggleAiNew . "\n\n    ", $content);

file_put_contents($file, $content);
echo "SUCCESS_OTHER_UPDATE";
?>
