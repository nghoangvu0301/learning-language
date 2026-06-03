<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tones', function (Blueprint $table) {
            $table->id();
            $table->string('name', 20);                         // thanh 1, thanh 2...
            $table->string('symbol', 10);                        // ā, á, ǎ, à, a
            $table->string('mark', 10)->nullable();              // ¯, ´, ˇ, `, ·
            $table->string('description', 100);                  // cao đều, lên cao...
            $table->string('example_char', 10);                  // mā, má, mǎ, mà, ma
            $table->string('example_word', 50);                  // 妈妈, 麻, 马, 骂, 吗
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tones');
    }
};