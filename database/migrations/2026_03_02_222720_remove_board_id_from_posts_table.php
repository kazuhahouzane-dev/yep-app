<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('posts', function (Blueprint $table) {
        $table->dropForeign(['board_id']);
        $table->dropColumn('board_id');
    });
}

public function down()
{
    Schema::table('posts', function (Blueprint $table) {
        $table->foreignId('board_id')->constrained('boards');
    });
}
};