<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('strokes', function (Blueprint $table) {
            $table->id();
            $table->string('character', 5)->unique();           // 一, 丨, 丿, 丶
            $table->string('name', 50);                          // nét ngang, nét sổ
            $table->integer('stroke_order')->default(0);         // thứ tự nét
            $table->string('image_url', 255)->nullable();        // hình ảnh minh họa
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('strokes');
    }
};