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
        // Add awb_no to tbl_order (no migration ever created this column)
        if (!Schema::hasColumn('tbl_order', 'awb_no')) {
            Schema::table('tbl_order', function (Blueprint $table) {
                $table->string('awb_no', 100)->nullable()->after('order_no');
            });
        }

        // Add child_awb_nos to tbl_order if missing
        if (!Schema::hasColumn('tbl_order', 'child_awb_nos')) {
            Schema::table('tbl_order', function (Blueprint $table) {
                $table->text('child_awb_nos')->nullable()->after('awb_no');
            });
        }

        // Add awb_no and delivery_charge to tbl_order_details
        Schema::table('tbl_order_details', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_order_details', 'awb_no')) {
                $table->string('awb_no', 100)->nullable()->after('product_sell_id');
            }
            if (!Schema::hasColumn('tbl_order_details', 'delivery_charge')) {
                $table->decimal('delivery_charge', 10, 2)->default(0)->after('product_price');
            }
            // Make product_no nullable if it exists so missing values don't cause errors
            if (Schema::hasColumn('tbl_order_details', 'product_no')) {
                $table->string('product_no', 250)->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_order', function (Blueprint $table) {
            $table->dropColumn(['awb_no', 'child_awb_nos']);
        });

        Schema::table('tbl_order_details', function (Blueprint $table) {
            $cols = [];
            if (Schema::hasColumn('tbl_order_details', 'awb_no'))        $cols[] = 'awb_no';
            if (Schema::hasColumn('tbl_order_details', 'delivery_charge')) $cols[] = 'delivery_charge';
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
