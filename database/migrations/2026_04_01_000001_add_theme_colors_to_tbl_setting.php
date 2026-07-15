<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_setting', function (Blueprint $table) {
            $table->string('primary_color')->nullable()->default('#f59e0b')->after('footer_logo');
            $table->string('secondary_color')->nullable()->default('#1f2937')->after('primary_color');
            $table->string('button_color')->nullable()->default('#f59e0b')->after('secondary_color');
        });
    }

    public function down(): void
    {
        Schema::table('tbl_setting', function (Blueprint $table) {
            $table->dropColumn(['primary_color', 'secondary_color', 'button_color']);
        });
    }
};
