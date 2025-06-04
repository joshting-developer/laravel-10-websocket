<?php

namespace App\Modules\ChatRoom\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\ChatRoom\Models\Chat;
use App\Modules\ChatRoom\Models\ChatUser;
use App\Modules\ChatRoom\Services\ChatService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function __construct(private readonly ChatService $service)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $chats = Chat::with(['users:id,account', 'latestMessage'])
            ->whereHas('users', fn (Builder $query) => $query->where('user_id', Auth::user()->id))
            ->get();

        return $this->responseSuccess($chats);
    }

    /**
     * 建立聊天室
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $params = $request->all();

        $chat = $this->service->createChatRoom(Arr::get($params, 'chat_name', 'default-chat-name'));

        $this->service->addUsersToChatRoom($chat, Auth::user()->id);

        return $this->responseSuccess($chat);
    }
}
