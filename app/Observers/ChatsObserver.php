<?php

namespace App\Observers;

use App\Events\ChatUpdated;
use App\Models\Chat;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Device\Models\Device;

class ChatsObserver
{
    /**
     * Handle the Chat "created" event.
     */
    public function created(Chat $chat): void
    {

        $chat = $chat->fresh();
        $device_id = $chat->token;
        $phone = $chat->phone;
        // Only send essential IDs for the frontend to fetch more if needed
        event(new ChatUpdated([
            'device_id' => $device_id,
            'phone' => $phone
        ]));
    }

    /**
     * Handle the Chat "updated" event.
     */
    public function updated(Chat $chat): void
    {
        $chat = $chat->fresh();
        event(new ChatUpdated([
            'device_id' => $chat->token,
            'phone' => $chat->phone
        ]));
    }

    /**
     * Handle the Chat "deleted" event.
     */
    public function deleted(Chat $chat): void
    {
        //
    }

    /**
     * Handle the Chat "restored" event.
     */
    public function restored(Chat $chat): void
    {
        //
    }

    /**
     * Handle the Chat "force deleted" event.
     */
    public function forceDeleted(Chat $chat): void
    {
        //
    }
}
