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
        Schema::create('tbl_product', function (Blueprint $table) {
            $table->id('product_id');
            $table->string('product_cd')->nullable();
            $table->string('product_nm');
            $table->string('slug')->unique(); // ❌ removed ->after()

            $table->string('product_thumbnail_img')->default('image-upload.png');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('sub_category_id')->nullable();
            $table->integer('low_stock_qty')->default(0);
            $table->string('product_live_area')->nullable();
            $table->decimal('discount', 8, 2)->default(0.00);
            $table->string('meta_title')->nullable();
            $table->string('meta_keyword')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('product_tag')->nullable();
            $table->text('product_description')->nullable();
            $table->integer('total_qty')->default(0);
            $table->integer('remaining_qty')->default(0);
            $table->integer('reserve_qty')->default(0);
            $table->integer('sell_qty')->default(0);
            $table->boolean('status')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('category_id')->references('category_id')->on('tbl_category')->onDelete('cascade');
            $table->foreign('sub_category_id')->references('sub_category_id')->on('tbl_sub_category')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_product');
    }
};
