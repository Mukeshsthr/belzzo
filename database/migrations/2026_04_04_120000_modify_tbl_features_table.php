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
        Schema::table('tbl_features', function (Blueprint $table) {
            // Drop icon and description_line_2 columns
            $table->dropColumn(['icon', 'description_line_2']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_features', function (Blueprint $table) {
            // Restore columns if rollback is needed
            $table->string('icon', 255)->after('id');
            $table->text('description_line_2')->after('description_line_1');
        });
    }
};
