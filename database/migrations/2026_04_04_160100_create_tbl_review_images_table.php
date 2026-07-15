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
        Schema::create('tbl_review_images', function (Blueprint $table) {
            $table->id('image_id');
            $table->unsignedBigInteger('review_id');
            $table->string('image_path', 255);
            $table->tinyInteger('display_order')->default(1);
            $table->timestamps();
            
            $table->foreign('review_id')->references('review_id')->on('tbl_product_review')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_review_images');
    }
};
