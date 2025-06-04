<?php

namespace App\Modules\ChatRoom\Http\Controllers;

use App\Modules\ChatRoom\Enums\MessageType;
use App\Http\Controllers\Controller;
use App\Modules\ChatRoom\Http\Requests\MessageRequest;
use App\Modules\ChatRoom\Models\Chat;
use App\Modules\ChatRoom\Models\ChatMessage;
use App\Modules\ChatRoom\Services\ChatFileService;
use App\Modules\ChatRoom\Services\ChatMessageService;
use App\Modules\ChatRoom\Transformers\ChatMessageTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class ChatMessageController extends Controller
{
    public function __construct(
        private readonly ChatMessageService $message_service,
        private readonly ChatFileService $chat_file_service,
        private readonly ChatMessageTransformer $transformer
    ) {
    }

    /**
     * 聊天室的所有訊息
     *
     * @return JsonResponse
     */
    public function index(Chat $chat): JsonResponse
    {
        $data = $this->message_service->getChatMessages($chat);
        $data->setCollection($data->getCollection()->transform($this->transformer->transform(...)));

        return $this->responsePaginate($data);
    }

    /**
     * 建立訊息
     *
     * @param Chat $chat
     * @param MessageRequest $request
     *
     * @return JsonResponse
     */
    public function store(Chat $chat, MessageRequest $request): JsonResponse
    {
        $params = $request->validated();
        $file_result = [];
        $sender = Auth::user();

        if ($request->hasFile('file')) {
            $file_result = $this->chat_file_service->storeFile($chat, $sender->id, $request->file('file'));

            $params['type'] = $file_result['type'];
            $params['file_id'] = $file_result['file']->id;
        }


        $message = $this->message_service->createChatMessage(
            $chat,
            $sender->id,
            Arr::get($params, 'type', MessageType::TEXT),
            Arr::get($params, 'content'),
            Arr::get($params, 'file_id')
        );

        return $this->responseSuccess($message);
    }

    /**
     * 更新訊息
     *
     * @param ChatMessage $message
     * @param MessageRequest $request
     *
     * @return JsonResponse
     */
    public function update(ChatMessage $message, MessageRequest $request): JsonResponse
    {
        $params = $request->validated();

        $this->message_service->updateChatMessage(
            $message,
            MessageType::from($params['type']),
            $params['content']
        );

        return $this->responseUpdated($params);
    }

    /**
     * 刪除訊息
     *
     * @param ChatMessage $message
     *
     * @return JsonResponse
     */
    public function destroy(ChatMessage $message): JsonResponse
    {
        $this->message_service->deleteChatMessage($message);

        return $this->responseDeleted();
    }
}
