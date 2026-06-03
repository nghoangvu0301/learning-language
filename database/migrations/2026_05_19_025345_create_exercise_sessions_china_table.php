<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercise_sessions_china', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->tinyInteger('direction')->comment('1: 汉字→越南语, 2: 越南语→汉字');
            $table->enum('scoring_mode', ['A', 'C', 'MCQ', 'FILL'])->default('A');
            $table->string('session_type', 50)->default('hanzi_meaning');
            $table->unsignedBigInteger('parent_session_id')->nullable();
            $table->integer('version')->default(1);
            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('finished_at')->nullable();
            $table->unsignedInteger('total_questions')->default(20);
            $table->unsignedInteger('correct_count')->default(0);
            $table->unsignedInteger('score_points')->default(0);
            $table->json('snapshot_questions')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('user_id');
            $table->index(['user_id', 'finished_at']);
            $table->index('parent_session_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercise_sessions_china');
    }
};