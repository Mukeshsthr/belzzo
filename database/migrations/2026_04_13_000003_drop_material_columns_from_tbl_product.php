<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tbl_product', function (Blueprint $table) {
            $table->dropColumn(['material_care', 'midsole_outsole', 'support_fit']);
        });
    }

    public function down()
    {
        Schema::table('tbl_product', function (Blueprint $table) {
            $table->text('material_care')->nullable();
            $table->text('midsole_outsole')->nullable();
            $table->text('support_fit')->nullable();
        });
    }
};
