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
        Schema::create('tbl_stock_variant', function (Blueprint $table) {
            $table->id('stock_variant_id');

            $table->unsignedBigInteger('stock_id');
            $table->unsignedBigInteger('color_id');
            $table->unsignedBigInteger('size_id');

            $table->integer('qty_purchase');
            $table->decimal('price_per_unit', 10, 2);
            $table->decimal('total_amt', 10, 2);

            $table->timestamps();
            $table->softDeletes(); // ✅ Soft delete support
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_stock_variant');
    }
};
