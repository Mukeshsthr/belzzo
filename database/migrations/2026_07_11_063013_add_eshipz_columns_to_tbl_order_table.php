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
            $table->text('eshipz_response')->nullable()->after('one_delevery_res');
            $table->timestamp('eshipz_pushed_at')->nullable()->after('eshipz_response');
            $table->string('eshipz_status', 20)->nullable()->after('eshipz_pushed_at');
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
            $table->dropColumn(['eshipz_response', 'eshipz_pushed_at', 'eshipz_status']);
        });
    }
};
