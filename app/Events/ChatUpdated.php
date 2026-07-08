<?php

namespace App\Events;

use App\Models\Chat;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;


class ChatUpdated implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public $data;

    public function __construct($data)
    {
        if (is_array($data)) {
            $this->data = $data;
        } else {
            $this->data = [
                'user_id' => $data,
            ];
        }
    }

    public function broadcastOn()
    {
        $userId = $this->data['user_id'] ?? null;
        if ($userId) {
            return new Channel('chat.' . $userId);
        }
        return new Channel('chat');
    }

    public function broadcastWith()
    {

        return $this->data;
    }
}
