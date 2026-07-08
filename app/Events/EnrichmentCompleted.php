<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EnrichmentCompleted implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $userId;
    public $successCount;
    public $failedCount;
    public $message;

    /**
     * Create a new event instance.
     *
     * @param int $userId
     * @param int $successCount
     * @param int $failedCount
     * @param string $message
     */
    public function __construct(int $userId, int $successCount, int $failedCount, string $message)
    {
        $this->userId = $userId;
        $this->successCount = $successCount;
        $this->failedCount = $failedCount;
        $this->message = $message;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('data-jelajah'),
        ];
    }

    /**
     * The event's broadcast name.
     *
     * @return string
     */
    public function broadcastAs(): string
    {
        return 'EnrichmentCompleted';
    }
}
