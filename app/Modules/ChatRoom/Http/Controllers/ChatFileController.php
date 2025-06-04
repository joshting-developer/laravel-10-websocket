<?php

namespace App\Modules\ChatRoom\Http\Controllers;

use App\Exceptions\FileNotFoundException;
use App\Http\Controllers\Controller;
use App\Modules\ChatRoom\Models\ChatFile;
use Illuminate\Support\Facades\Storage;

class ChatFileController extends Controller
{
    /**
     * 下載檔案
     *
     * @param ChatFile $chat_file
     *
     * @return 
     */
    public function show(ChatFile $file)
    {
        if (! Storage::disk('public')->exists($file->path)) {
            throw new FileNotFoundException();
        }

        return Storage::disk('public')->download($file->path, $file->original_name);
    }
}
