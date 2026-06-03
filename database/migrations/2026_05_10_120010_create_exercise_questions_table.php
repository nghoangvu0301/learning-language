<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('exercise_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exercise_session_id')->constrained()->onDelete('cascade');
            $table->foreignId('vocabulary_id')->constrained();
            $table->enum('question_type', ['fill', 'mcq'])->default('fill')->after('vocabulary_id');
            $table->integer('question_index');
            $table->string('prompt_en');
            $table->string('prompt_vi');
            $table->string('answer_en');
            $table->string('answer_vi');
            $table->timestamps();
            
            $table->index(['exercise_session_id', 'question_index']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('exercise_questions');
    }
};