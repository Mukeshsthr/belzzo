<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
        // Make product_id and product_sell_id nullable (raw SQL — no Doctrine DBAL needed)
        DB::statement('ALTER TABLE tbl_order_details MODIFY COLUMN product_id BIGINT UNSIGNED NULL');
        DB::statement('ALTER TABLE tbl_order_details MODIFY COLUMN product_sell_id BIGINT UNSIGNED NULL');

        Schema::table('tbl_order_details', function (Blueprint $table) {
            $table->unsignedBigInteger('accessory_id')->nullable()->after('product_sell_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_order_details', function (Blueprint $table) {
            $table->dropColumn('accessory_id');
        });
        DB::statement('ALTER TABLE tbl_order_details MODIFY COLUMN product_id BIGINT UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE tbl_order_details MODIFY COLUMN product_sell_id BIGINT UNSIGNED NOT NULL');
    }
};
