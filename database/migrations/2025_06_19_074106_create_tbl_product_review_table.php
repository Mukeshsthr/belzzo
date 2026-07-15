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
        Schema::create('tbl_product_review', function (Blueprint $table) {
            $table->bigIncrements('review_id');
            $table->unsignedBigInteger('product_id');
            $table->string('name');
            $table->string('email');
            $table->string('star');
            $table->text('description');
            $table->timestamps();

            // Foreign key (optional, if product table exists and you want to enforce constraint)
            // $table->foreign('product_id')->references('product_id')->on('tbl_product')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_product_review');
    }
};
