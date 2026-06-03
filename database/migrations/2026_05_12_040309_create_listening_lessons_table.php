<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('listening_lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('language', 10)->default('english')->after('user_id');
            $table->string('title')->nullable();
            $table->text('content');
            $table->text('content_html')->nullable();
            $table->foreignId('topic_id')->nullable()->constrained('listening_topics')->onDelete('set null');
            $table->timestamps();
            
            // Indexes
            $table->index('user_id');
            $table->index('language');
        });
    }

    public function down()
    {
        Schema::table('listening_lessons', function (Blueprint $table) {
            $table->dropForeign(['topic_id']);
        });
        Schema::dropIfExists('listening_lessons');
    }
};