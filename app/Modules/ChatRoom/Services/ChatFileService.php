<?php

namespace App\Modules\ChatRoom\Services;

use App\Modules\ChatRoom\Enums\MessageType;
use App\Modules\ChatRoom\Models\Chat;
use App\Modules\ChatRoom\Models\ChatFile;
use Illuminate\Http\UploadedFile;

/**
 * 聊天室檔案邏輯
 */
class ChatFileService
{
    /**
     * 儲存檔案
     *
     * @param Chat $chat
     * @param int $sender_id 發送者 id
     * @param UploadedFile $file
     *
     * @return array
     */
    public function storeFile(Chat $chat, int $sender_id, UploadedFile $file): array
    {
        $type = str_starts_with($file->getMimeType(), 'image/') ? MessageType::IMAGE : MessageType::FILE;

        $file_result = ChatFile::query()->create([
            'chat_id'       => $chat->id,
            'uploader_id'   => $sender_id,
            'type'          => $type->value,
            'path'          => $file->store("chat/{$chat->uuid}/files", 'public'),
            'original_name' => $file->getClientOriginalName(),
            'size'          => $file->getSize(),
        ]);

        return [
            'type' => $type,
            'file' => $file_result
        ];
    }
}
