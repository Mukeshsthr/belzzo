<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tbl_product', function (Blueprint $table) {
            $table->text('return_policy')->nullable()->after('meta_description');
        });
    }

    public function down()
    {
        Schema::table('tbl_product', function (Blueprint $table) {
            $table->dropColumn(['return_policy']);
        });
    }
};
