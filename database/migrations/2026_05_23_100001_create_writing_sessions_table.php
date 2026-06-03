<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('writing_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Loại bài tập
            $table->enum('type', ['listening', 'free'])->default('listening');
            
            // Liên kết đến listening lesson (nếu type = 'listening')
            $table->foreignId('listening_lesson_id')->nullable()->constrained('listening_lessons')->nullOnDelete();
            $table->foreignId('topic_id')->nullable()->constrained('listening_topics')->nullOnDelete();
            
            // Nội dung
            $table->text('original_content');           // Đoạn văn gốc
            $table->text('masked_content');             // JSON segments [{text, original, blanks: [{index, correct_word, meaning}]}]
            
            // Kết quả
            $table->text('user_answer')->nullable();    // JSON câu trả lời
            $table->text('result')->nullable();         // JSON kết quả chi tiết
            $table->float('score')->nullable();         // Điểm 0-100
            $table->integer('total_blank')->default(0);
            $table->integer('correct_blank')->default(0);
            
            // Trạng thái
            $table->enum('status', ['in_progress', 'completed'])->default('in_progress');
            
            $table->timestamps();
            
            // Indexes
            $table->index('user_id');
            $table->index('type');
            $table->index('topic_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('writing_sessions');
    }
};