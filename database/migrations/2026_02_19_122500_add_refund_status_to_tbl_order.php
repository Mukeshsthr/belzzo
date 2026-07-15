<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRefundStatusToTblOrder extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_order', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_order', 'refund_status')) {
                // 0 = none/pending, 1 = initiated, 2 = completed
                $table->tinyInteger('refund_status')->default(0)->after('refund_response_data');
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
            if (Schema::hasColumn('tbl_order', 'refund_status')) {
                $table->dropColumn('refund_status');
            }
        });
    }
}
