<?php

namespace App\Modules\ChatRoom\Services;

use App\Modules\ChatRoom\Models\Chat;

/**
 * 聊天室邏輯
 */
class ChatService
{
    /**
     * 建立聊天室
     *
     * @param string $name
     *
     * @return Chat
     */
    public function createChatRoom(string $name): Chat
    {
        $chat = Chat::query()->create(['name', $name]);

        return $chat;
    }

    /**
     * 將一個或多個使用者加入指定聊天室。
     *
     * @param Chat $chat
     * @param int ...$user_id 要加入聊天室的使用者 ID（可傳多個）
     *
     * @return void
     * 
     * @example $this->addUsersToChatRoom($chat, 1, 2, 3);
     */
    public function addUsersToChatRoom(Chat $chat, ...$user_id)
    {
        $user_id = array_filter($user_id, fn($id) => is_numeric($id) && $id > 0);

        $chat->users()->attach($user_id);
    }
}
