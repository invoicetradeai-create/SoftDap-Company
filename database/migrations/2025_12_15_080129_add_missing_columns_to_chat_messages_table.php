<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // ...
public function up()
{
    Schema::table('chat_messages', function (Blueprint $table) {
        // Missing columns add kiye gaye:
        $table->string('user_name', 100)->nullable()->after('user_ip');
        $table->string('user_email', 100)->nullable();
        $table->string('user_phone', 20)->nullable();
        $table->boolean('is_read')->default(false);
    });
}

public function down()
{
    Schema::table('chat_messages', function (Blueprint $table) {
        // Rollback ke liye columns drop kiye gaye:
        $table->dropColumn(['user_name', 'user_email', 'user_phone', 'is_read']);
    });
}};