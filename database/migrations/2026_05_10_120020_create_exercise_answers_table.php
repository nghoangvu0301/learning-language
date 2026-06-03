<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercise_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('exercise_sessions')->onDelete('cascade'); // 🔥 THÊM session_id
            $table->foreignId('exercise_question_id')->constrained('exercise_questions')->onDelete('cascade');
            $table->timestamp('answered_at')->useCurrent();
            $table->text('user_answer')->nullable();
            $table->boolean('is_correct')->default(false);
            $table->unsignedInteger('points')->default(0);
            $table->text('scoring_detail')->nullable();
            $table->timestamps();

            // 🔥 XÓA unique cũ, thêm composite unique
            $table->unique(['session_id', 'exercise_question_id'], 'unique_answer_per_session');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercise_answers');
    }
};