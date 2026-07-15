<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_shop_videos', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('video_url', 500); // YouTube/Vimeo URL or local video path
            $table->string('thumbnail_img', 255)->nullable();
            $table->string('button_text', 100)->default('SHOP NOW');
            $table->string('button_link', 500)->nullable();
            $table->integer('display_order')->default(0);
            $table->tinyInteger('status')->default(1)->comment('1=Active, 0=Inactive');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_shop_videos');
    }
};
