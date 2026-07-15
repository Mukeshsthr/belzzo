<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOneDeleveryResToTblOrder extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_order', function (Blueprint $table) {
            // Store OneDelivery tracking full JSON/response. Nullable by default.
            $table->longText('one_delevery_res')->nullable()->after('refund_response_data');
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
            if (Schema::hasColumn('tbl_order', 'one_delevery_res')) {
                $table->dropColumn('one_delevery_res');
            }
        });
    }
}
