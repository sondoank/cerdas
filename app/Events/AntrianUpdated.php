<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class AntrianUpdated implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public $data;

    public function __construct($data)
    {
        // Only keep user_id and maybe a flag, avoid sending full counts/data
        $this->data = [
            'user_id' => $data['user_id'] ?? $data,
        ];
    }

    public function broadcastOn()
    {
        return new Channel('antrian');
    }

    public function broadcastWith()
    {
        return is_array($this->data) ? $this->data : (array) $this->data;
        // return $this->data;
    }
}
