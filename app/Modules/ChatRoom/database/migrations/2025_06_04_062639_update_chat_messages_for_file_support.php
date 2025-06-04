<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('chat_messages', function (Blueprint $table) {
            $table->text('content')->nullable()->change(); // 將 content 改為 nullable
            $table->foreignId('chat_file_id')
                  ->nullable()
                  ->constrained('chat_files')
                  ->nullOnDelete()
                  ->after('user_id');
        });
    }

    public function down(): void
    {
        Schema::table('chat_messages', function (Blueprint $table) {
            $table->dropForeign(['chat_file_id']);
            $table->dropColumn('chat_file_id');
        });
    }
};

