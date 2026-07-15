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
        Schema::table('tbl_cart', function (Blueprint $table) {
            $table->unsignedBigInteger('accessory_id')->nullable()->after('product_sell_id');
        });

        Schema::table('tbl_wishlist', function (Blueprint $table) {
            $table->unsignedBigInteger('accessory_id')->nullable()->after('product_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_cart', function (Blueprint $table) {
            $table->dropColumn('accessory_id');
        });

        Schema::table('tbl_wishlist', function (Blueprint $table) {
            $table->dropColumn('accessory_id');
        });
    }
};
