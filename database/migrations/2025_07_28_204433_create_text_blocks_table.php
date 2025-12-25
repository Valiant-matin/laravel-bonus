<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('text_blocks', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Название блока');
            $table->string('code')->unique()->comment('Уникальный код для обращения');
            $table->text('description')->nullable()->comment('Содержимое блока');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('text_blocks');
    }
};