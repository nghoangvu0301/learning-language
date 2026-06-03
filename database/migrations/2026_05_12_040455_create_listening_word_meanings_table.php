<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('listening_word_meanings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lesson_id');
            $table->string('word');                         // Từ hoặc cụm từ
            $table->integer('start_pos');                   // Vị trí bắt đầu
            $table->integer('end_pos');                     // Vị trí kết thúc
            $table->text('user_meaning');                   // Nghĩa do người dùng nhập
            $table->string('status')->default('learning');  // learning, learned, reviewing
            $table->timestamps();
            
            $table->foreign('lesson_id')->references('id')->on('listening_lessons')->onDelete('cascade');
            $table->index(['lesson_id', 'word']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('listening_word_meanings');
    }
};