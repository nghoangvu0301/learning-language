<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('writing_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('writing_session_id')->constrained()->onDelete('cascade');
            $table->integer('segment_index');
            $table->integer('blank_index');
            $table->string('correct_word');
            $table->string('user_word')->nullable();
            $table->boolean('is_correct')->default(false);
            $table->timestamps();

            // Indexes
            $table->index('writing_session_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('writing_answers');
    }
};