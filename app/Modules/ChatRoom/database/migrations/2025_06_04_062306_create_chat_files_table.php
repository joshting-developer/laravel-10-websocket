<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('chat_files', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique(); // 對外用的 UUID
            $table->foreignId('chat_id')->constrained()->onDelete('cascade');
            $table->foreignId('uploader_id')->constrained('users')->onDelete('cascade');
            $table->string('type'); // image / file / video 等 MIME 類型或分類
            $table->string('path'); // 儲存路徑
            $table->string('original_name'); // 上傳時的檔名
            $table->unsignedBigInteger('size'); // 檔案大小（bytes）
            $table->timestamps();
        });        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat_files');
    }
};
