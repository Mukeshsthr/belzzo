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
        Schema::table('tbl_order', function (Blueprint $table) {
            $table->decimal('partial_cod_amount', 10, 2)->default(0)->after('cod_charges')->comment('Amount paid online for partial COD orders');
            $table->decimal('remaining_cod_amount', 10, 2)->default(0)->after('partial_cod_amount')->comment('Remaining amount to be collected on delivery for partial COD orders');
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
            $table->dropColumn(['partial_cod_amount', 'remaining_cod_amount']);
        });
    }
};
