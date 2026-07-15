<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tbl_order', function (Blueprint $table) {
            $table->unsignedBigInteger('replacement_new_order_id')->nullable()->after('return_reason');
        });
    }

    public function down()
    {
        Schema::table('tbl_order', function (Blueprint $table) {
            $table->dropColumn('replacement_new_order_id');
        });
    }
};
