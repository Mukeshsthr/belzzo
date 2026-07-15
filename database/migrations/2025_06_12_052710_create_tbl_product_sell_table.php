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
        Schema::create('tbl_product_sell', function (Blueprint $table) {
            $table->id('product_sell_id');

            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('vender_id');
            $table->unsignedBigInteger('stock_id');
            $table->unsignedBigInteger('color_id');
            $table->unsignedBigInteger('size_id');

            $table->integer('total_qty');
            $table->decimal('purchase_price', 10, 2);

            $table->integer('reserve_qty')->default(0);
            $table->decimal('sell_price', 10, 2)->nullable();
            $table->decimal('offer_price', 10, 2)->nullable();
            $table->integer('remain_qty')->default(0);
            $table->integer('sell_qty')->default(0);

            $table->boolean('status')->default(false); // true = active, false = inactive

            $table->timestamps();
            $table->softDeletes(); // ➕ Soft deletes column
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_product_sell');
    }
};
