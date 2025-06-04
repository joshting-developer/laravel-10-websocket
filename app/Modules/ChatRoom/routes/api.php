<?php

use App\Modules\ChatRoom\Http\Controllers\ChatController;
use App\Modules\ChatRoom\Http\Controllers\ChatFileController;
use App\Modules\ChatRoom\Http\Controllers\ChatMessageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::prefix('chat-room')->group(function () {
    Route::get('/file-download/{file}', [ChatFileController::class, 'show'])->name('download-chat-file');
    Route::post('/', [ChatController::class, 'store']);
    Route::get('/', [ChatController::class, 'index']);
    Route::post('/{chat}/message', [ChatMessageController::class, 'store']);
    Route::get('/{chat}/message', [ChatMessageController::class, 'index']);
    Route::resource('message', ChatMessageController::class)->only(['update', 'delete', 'destroy']);
});
