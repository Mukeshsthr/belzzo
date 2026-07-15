<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRefundResponseDataToTblOrder extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_order', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_order', 'refund_response_data')) {
                // place the new column after existing `response_data` if possible
                $table->text('refund_response_data')->nullable()->after('response_data');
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
            if (Schema::hasColumn('tbl_order', 'refund_response_data')) {
                $table->dropColumn('refund_response_data');
            }
        });
    }
}
