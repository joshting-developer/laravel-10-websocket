<?php
namespace App\Modules\ChatRoom\Models;

use App\Models\User;
use App\Traits\UseDateSerialize;
use App\Traits\UseUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ChatFile extends Model
{
    use UseUuid, UseDateSerialize;

    protected $fillable = [
        'chat_id',
        'uploader_id',
        'type',
        'path',
        'original_name',
        'size',
    ];

    /**
     * 所屬的聊天室
     *
     * @return BelongsTo
     */
    public function chat(): BelongsTo
    {
        return $this->belongsTo(Chat::class);
    }

    /**
     * 所屬的上傳者
     *
     * @return BelongsTo
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploader_id');
    }

    /**
     * 所屬的訊息
     *
     * @return HasOne
     */
    public function message(): HasOne
    {
        return $this->hasOne(ChatMessage::class);
    }
}

