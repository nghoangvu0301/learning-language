<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercise_questions_china', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exercise_session_id')->constrained('exercise_sessions_china')->onDelete('cascade');
            $table->foreignId('vocabulary_id')->constrained('vocabulary_china')->onDelete('cascade');
            $table->string('question_type', 50);
            $table->integer('question_index');
            $table->string('prompt', 255);
            $table->string('expected', 255);
            $table->string('pinyin_hint', 100)->nullable();
            $table->string('type', 20)->nullable();
            $table->string('pronunciation', 255)->nullable();
            $table->timestamps();
            
            // 🔥 SỬA: Đặt tên index ngắn hơn
            $table->index(['exercise_session_id', 'question_index'], 'eq_china_session_idx');
            $table->index('vocabulary_id', 'eq_china_vocab_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercise_questions_china');
    }
};