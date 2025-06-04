<?php

namespace App\Modules\ChatRoom\Services;

use App\Modules\ChatRoom\Enums\EventType;
use App\Modules\ChatRoom\Enums\MessageType;
use App\Modules\ChatRoom\Helpers\ChatHelper;
use App\Modules\ChatRoom\Models\Chat;
use App\Modules\ChatRoom\Models\ChatMessage;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * 聊天室邏輯
 */
class ChatMessageService
{
    public function __construct(private readonly ChatHelper $helper)
    {
    }

    /**
     * 獲得聊天室的訊息
     */
    public function getChatMessages(Chat $chat): LengthAwarePaginator
    {
        return $chat->messages()
            ->select(['id', 'uuid', 'chat_id', 'chat_file_id', 'user_id', 'content', 'type', 'created_at'])
            ->with(['chat:id,uuid,name', 'user:id,uuid,account', 'file:id,uuid,original_name,path,type'])
            ->orderByDesc('id')  // 最新的訊息在上面
            ->paginate();
    }

    /**
     * 建立聊天訊息
     *
     * @param Chat $chat
     * @param int $user_id
     * @param MessageType $type
     * @param string|null $content
     * @param int|null $chat_file_id
     *
     * @return ChatMessage
     */
    public function createChatMessage(
        Chat $chat,
        int $user_id,
        MessageType $type,
        ?string $content = null,
        ?int $chat_file_id = null
    ): ChatMessage {
        /** @var ChatMessage */
        $message = $chat->messages()->create(
            [
                'user_id'      => $user_id,
                'type'         => $type->value,
                'content'      => $content,
                'chat_file_id' => $chat_file_id
            ]
        );

        $this->helper->sendMessageEvent($chat, $message, EventType::CREATE);

        return $message;
    }
    
    /**
     * 更新訊息
     *
     * @param ChatMessage $message
     * @param MessageType $type
     * @param string $content
     *
     * @return ChatMessage
     */
    public function updateChatMessage(ChatMessage $message, MessageType $type, string $content): ChatMessage
    {
        $message->update(
            [
                'type'    => $type->value,
                'content' => $content
            ]
        );

        $this->helper->sendMessageEvent($message->chat, $message, EventType::UPDATE);

        return $message;
    }

    /**
     * 刪除訊息
     *
     * @param ChatMessage $message
     *
     * @return void
     */
    public function deleteChatMessage(ChatMessage $message): void
    {
        $message->delete();

        $this->helper->sendMessageEvent($message->chat, $message, EventType::DELETE);
    }
}
