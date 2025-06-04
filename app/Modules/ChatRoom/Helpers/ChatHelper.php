<?php

namespace App\Modules\ChatRoom\Helpers;

use App\Modules\ChatRoom\Enums\EventType;
use App\Modules\ChatRoom\Events\ChatMessageEvent;
use App\Modules\ChatRoom\Models\Chat;
use App\Modules\ChatRoom\Models\ChatMessage;
use App\Modules\ChatRoom\Transformers\ChatMessageTransformer;

class ChatHelper
{
    public function __construct(private readonly ChatMessageTransformer $transformer)
    {
    }

    /**
     * 發送聊天室訊息事件
     *
     * @param Chat $chat
     * @param ChatMessage $message
     * @param EventType $type
     *
     * @return void
     */
    public function sendMessageEvent(Chat $chat, ChatMessage $message, EventType $type): void
    {
        $sender = $message->user;
        $message->load('file');

        broadcast(new ChatMessageEvent($chat, $message, $type, $sender, $this->transformer));
    }
}
