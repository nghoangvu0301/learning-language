<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('vocabularies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->boolean('is_public')->default(false); 
            $table->string('word');          
            $table->string('type', 20);      
            $table->text('meaning');         
            $table->string('pronunciation')->nullable(); 
            $table->timestamps();
            
            // Index cho tìm kiếm nhanh
            $table->index(['user_id', 'is_public']);
            $table->index('word');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vocabularies');
    }
};