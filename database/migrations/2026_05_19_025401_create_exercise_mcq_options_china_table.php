<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercise_mcq_options_china', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('exercise_questions_china')->onDelete('cascade');
            $table->string('option_text', 255);
            $table->boolean('is_correct')->default(false);
            $table->integer('temp_index')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('question_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercise_mcq_options_china');
    }
};