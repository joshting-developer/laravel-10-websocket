<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class PrivateTestEvent implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public $message;

    public function __construct($message)
    {
        $this->message = $message;
    }

    /**
     * 訂閱頻道
     */
    public function broadcastOn()
    {
        return new PrivateChannel('chat-room.1');
    }

    /**
     * 事件名稱
     */
    public function broadcastAs()
    {
        return 'ChatRoom';
    }
}
