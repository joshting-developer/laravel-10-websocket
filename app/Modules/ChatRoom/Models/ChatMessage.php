<?php

namespace App\Modules\ChatRoom\Models;

use App\Models\User;
use App\Traits\UseDateSerialize;
use App\Traits\UseUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatMessage extends Model
{
    use UseUuid, UseDateSerialize;

    protected $fillable = [
        'uuid',
        'chat_id',      // 房間ID
        'user_id',      // 發送者ID
        'content',      // 訊息內容
        'type',         // 訊息類型 (text, image, file...)
        'chat_file_id'
    ];

    /**
     * 發出訊息的使用者
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 訊息所屬的聊天室
     *
     * @return BelongsTo
     */
    public function chat(): BelongsTo
    {
        return $this->belongsTo(Chat::class);
    }

    /**
     * 取得訊息關聯的檔案（若有）
     *
     * @return BelongsTo
     */
    public function file(): BelongsTo
    {
        return $this->belongsTo(ChatFile::class, 'chat_file_id');
    }
}
