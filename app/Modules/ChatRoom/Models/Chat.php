<?php

namespace App\Modules\ChatRoom\Models;

use App\Models\User;
use App\Traits\UseDateSerialize;
use App\Traits\UseUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Chat extends Model
{
    use UseUuid, UseDateSerialize;

    protected $fillable = [
        'uuid',
        'name',     // 聊天室名稱（群組名稱 / 私聊名稱）
        'type',     // 類型（private, group, system）
    ];

    /**
     * 聊天室的使用者
     *
     * @return BelongsToMany
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'chat_users')
                    ->withPivot(['role', 'joined_at', 'last_read_message_id'])
                    ->withTimestamps();
    }

    /**
     * 聊天室的最後一則訊息
     *
     * @return HasOne
     */
    public function latestMessage(): HasOne
    {
        return $this->hasOne(ChatMessage::class)->latestOfMany();
    }

    /**
     * 聊天室的所有訊息
     */
    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class);
    }
}
