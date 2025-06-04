# 聊天室模組

## 引用
在 `config/app.php` 的 `providers` 中 加入下方 `code` 後, 即可啟用 `migration`, 與 `route`
```
App\Modules\ChatRoom\Providers\ChatRoomServiceProvider::class
```

## 加入 Channel
在 `routes/channels.php` 加入
```
Broadcast::channel('chat.{chat_uuid}', function ($user, $chat_uuid) {
    return ChatUser::query()
        ->where('user_id', $user->id)
        ->whereHas('chat', fn ($query) => $query->where('uuid', $chat_uuid))
        ->exists();
});
```

