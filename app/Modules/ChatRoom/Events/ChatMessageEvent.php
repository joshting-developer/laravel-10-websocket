<?php

namespace App\Modules\ChatRoom\Events;

use App\Modules\ChatRoom\Enums\EventType;
use App\Modules\ChatRoom\Models\Chat;
use App\Modules\ChatRoom\Models\ChatMessage;
use App\Models\User;
use App\Modules\ChatRoom\Transformers\ChatMessageTransformer;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;

/**
 * 聊天室訊息發送事件
 */
class ChatMessageEvent implements ShouldBroadcastNow
{
    use SerializesModels;

    public function __construct(
        private readonly Chat $chat,
        private readonly ChatMessage $message,
        private readonly EventType $type,
        private readonly User $sender,
        private readonly ChatMessageTransformer $transformer
    ) {
    }

    /**
     * 訂閱頻道
     */
    public function broadcastOn()
    {
        return new PrivateChannel("chat.{$this->chat->uuid}");
    }

    /**
     * 事件名稱
     */
    public function broadcastAs()
    {
        return 'ChatEvent';
    }

    /**
     * 回傳結構
     */
    public function broadcastWith()
    {
        $this->message->setAttribute('chat', $this->chat);
        $this->message->setAttribute('user', $this->sender);

        return $this->transformer->transform($this->message);
    }
}
