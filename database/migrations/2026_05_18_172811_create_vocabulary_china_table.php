<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('vocabulary_china', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->boolean('is_public')->default(false);
            
            // Dữ liệu cơ bản
            $table->string('word', 50);                     // Chữ Hán
            $table->string('meaning', 255);                 // Nghĩa tiếng Việt
            $table->string('type', 20);                     // Loại từ
            
            // Đặc trưng tiếng Trung
            $table->string('pinyin', 50);                   // Phiên âm
            $table->unsignedTinyInteger('tone');            // Thanh điệu (1,2,3,4,0)
            $table->foreignId('radical_id')->nullable()->constrained('radicals')->nullOnDelete();
            $table->integer('stroke_count')->default(0);
            $table->text('examples')->nullable();
            $table->string('audio_url', 255)->nullable();
            $table->string('pronunciation')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index('user_id');
            $table->index('pinyin');
            $table->index('tone');
            $table->index('radical_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('vocabulary_china');
    }
};