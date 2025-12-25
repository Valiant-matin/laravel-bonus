<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->bigInteger('telegram_chat_id')->nullable()->after('email');
            $table->string('avatar')->nullable()->after('telegram_chat_id');
            $table->integer('external_id')->nullable()->after('avatar');
            
            $table->index('external_id');
            $table->index('telegram_chat_id');
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'telegram_chat_id',
                'avatar',
                'external_id',
            ]);

            $table->dropSoftDeletes();
        });
    }
};
