<?php

namespace App\Modules\ChatRoom\Transformers;

use App\Modules\ChatRoom\Models\Chat;
use App\Modules\ChatRoom\Models\ChatFile;
use App\Modules\ChatRoom\Models\ChatMessage;
use App\Models\User;
use App\Transformers\TransformerInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * 聊天室訊息格式轉換器
 */
class ChatMessageTransformer implements TransformerInterface
{
    public function transform($data) {
        $result = [
            'type'    => $data->type,
            'chat'    => $this->transformChat($data->chat),
            'message' => $this->transformMessage($data),
            'sender'  => $this->transformSender($data->user),
            'file'    => $this->transformFile($data->file)
        ];

        return $result;
    }

    /**
     * 整理聊天室回傳格式
     * 
     * @param Chat $chat
     *
     * @return array
     */
    private function transformChat(Chat $chat): array
    {
        return [
            'uuid' => $chat->uuid,
            'name' => $chat->name,
        ];
    }

    /**
     * 整理訊息回傳格式
     *
     * @param ChatMessage $message
     *
     * @return array
     */
    private function transformMessage(ChatMessage $message)
    {
        return [
            'uuid'       => $message->uuid,
            'type'       => $message->type,
            'content'    => $message->content,
            'created_at' => Carbon::parse($message->created_at)->format('Y-m-d H:i:s')
        ];
    }

    /**
     * 整理發送者回傳格式
     *
     * @param User $user
     *
     * @return array
     */
    private function transformSender(User $user): array
    {
        return [
            'uuid'    => $user->uuid,
            'account' => $user->account
        ];
    }

    /**
     * 整理檔案回傳格式
     *
     * @param ChatFile|null $file
     *
     * @return array
     */
    private function transformFile(?ChatFile $file): array
    {
        if (is_null($file)) {
            return [];
        }

        return [
            'uuid'         => $file->uuid,
            'type'         => $file->type,
            'name'         => $file->original_name,
            'url'          => Storage::disk('public')->url($file->path),
            'download_url' => url(config('app.url') . route('download-chat-file', $file->uuid, false))
        ];
    }
}