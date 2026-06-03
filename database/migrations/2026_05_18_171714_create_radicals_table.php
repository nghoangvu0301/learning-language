<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('radicals', function (Blueprint $table) {
            $table->id();
            $table->string('character', 5)->unique();
            $table->string('meaning', 100);
            $table->integer('stroke_count')->default(0);
            $table->string('pinyin', 20)->nullable();
            $table->timestamps();
            
            $table->index('character');
        });
    }

    public function down()
    {
        Schema::dropIfExists('radicals');
    }
};