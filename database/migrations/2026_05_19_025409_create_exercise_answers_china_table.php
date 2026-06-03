<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercise_answers_china', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('exercise_sessions_china')->onDelete('cascade');
            $table->foreignId('exercise_question_id')->constrained('exercise_questions_china')->onDelete('cascade');
            $table->timestamp('answered_at')->useCurrent();
            $table->text('user_answer')->nullable();
            $table->boolean('is_correct')->default(false);
            $table->unsignedInteger('points')->default(0);
            $table->text('scoring_detail')->nullable();
            $table->timestamps();
            
            // Unique constraint: một session chỉ có 1 answer cho mỗi question
            $table->unique(['session_id', 'exercise_question_id'], 'unique_answer_per_session_china');
            
            // Indexes
            $table->index('exercise_question_id');
            $table->index('session_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercise_answers_china');
    }
};