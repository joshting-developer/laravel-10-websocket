<?php

use App\Modules\ChatRoom\Models\ChatUser;
use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('global', function () {
    return true; // 任何人都能訂閱
});

Broadcast::channel('chat.{chat_uuid}', function ($user, $chat_uuid) {
    return ChatUser::query()
        ->where('user_id', $user->id)
        ->whereHas('chat', fn ($query) => $query->where('uuid', $chat_uuid))
        ->exists();
});
