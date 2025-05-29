<?php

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

Broadcast::channel('chat-room.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});
