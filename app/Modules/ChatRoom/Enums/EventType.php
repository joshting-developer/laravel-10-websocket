<?php

namespace App\Modules\ChatRoom\Enums;

/**
 * 聊天室 WebSocket 事件類型
 */
enum EventType: string
{
    /**
     * 新增訊息
     */
    case CREATE = 'create';

    /**
     * 更新訊息
     */
    case UPDATE = 'update';

    /**
     * 刪除訊息
     */
    case DELETE = 'delete';
}
