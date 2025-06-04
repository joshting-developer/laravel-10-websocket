<?php

namespace App\Modules\ChatRoom\Enums;

/**
 * 聊天室訊息類型
 */
enum MessageType: string
{
    /**
     * 文字
     */
    case TEXT = 'text';

    /**
     * 檔案
     */
    case FILE = 'file';

    /**
     * 圖片
     */
    case IMAGE = 'image';
}
