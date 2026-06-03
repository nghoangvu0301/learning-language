<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('character_strokes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vocabulary_id')->constrained()->onDelete('cascade');
            $table->foreignId('stroke_id')->constrained()->onDelete('cascade');
            $table->integer('order_number');                    // thứ tự nét (1, 2, 3...)
            $table->timestamps();
            
            $table->unique(['vocabulary_id', 'order_number']);
            $table->index('stroke_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('character_strokes');
    }
};