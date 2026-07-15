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
        Schema::create('tbl_cart', function (Blueprint $table) {
            $table->id('cart_id'); // Primary key
            $table->string('usertemp_id')->nullable(); // For guest users
            $table->unsignedBigInteger('user_id')->nullable(); // For logged-in users
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('product_sell_id');
            $table->integer('qty')->default(1);
            $table->timestamps();

            // Optional: Foreign keys (if tables exist)
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            // $table->foreign('product_id')->references('product_id')->on('tbl_product');
            // $table->foreign('product_sell_id')->references('product_sell_id')->on('tbl_product_sell');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_cart');
    }
};
