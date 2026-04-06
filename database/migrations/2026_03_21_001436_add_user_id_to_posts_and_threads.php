<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add user_id to posts
        // Schema::table('posts', function (Blueprint $table) {
        //     $table->foreignId('user_id')->nullable()->after('parent_id')->constrained('users')->nullOnDelete();
        // });

        // Add user_id to threads
        Schema::table('threads', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('board_id')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        // Schema::table('posts', function (Blueprint $table) {
        //     $table->dropForeign(['user_id']);
        //     $table->dropColumn('user_id');
        // });

        Schema::table('threads', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};