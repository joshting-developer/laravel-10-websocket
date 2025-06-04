<?php

namespace App\Modules\ChatRoom\Models;

use App\Traits\UseDateSerialize;
use App\Traits\UseUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatUser extends Model
{ 
    use UseUuid, UseDateSerialize;

    protected $fillable = [
        'chat_id',          // 房間ID
        'user_id',          // 成員ID
        'role',             // 角色 (admin / member)
        'joined_at',        // 加入時間
        'last_read_message_id',     // 最後已讀訊息
    ];

    /**
     * 所屬的聊天室
     */
    public function chat(): BelongsTo
    {
        return $this->belongsTo(Chat::class);
    }
}

