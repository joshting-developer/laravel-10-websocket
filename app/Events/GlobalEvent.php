<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class GlobalEvent implements ShouldBroadcast
{
    use SerializesModels;

    public $message;

    public function __construct(string $message)
    {
        $this->message = $message;
    }

    /**
     * 訂閱頻道
     */
    public function broadcastOn()
    {
        return new Channel('global');
    }

    /**
     * 事件名稱
     */
    public function broadcastAs()
    {
        return 'GlobalEvent';
    }

    /**
     * 回傳結構
     */
    public function broadcastWith()
    {
        return [
            'message' => $this->message,
            'timestamp' => now()->toDateTimeString(),
        ];
    }
}
