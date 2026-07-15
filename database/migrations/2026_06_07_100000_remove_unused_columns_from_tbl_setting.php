<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_setting', function (Blueprint $table) {
            $columns = [
                'default_hsn_code',
                'about',
                'primary_color',
                'secondary_color',
                'button_color',
                'seller_pincode',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('tbl_setting', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('tbl_setting', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_setting', 'about')) {
                $table->text('about')->nullable()->after('website_title');
            }
            if (!Schema::hasColumn('tbl_setting', 'primary_color')) {
                $table->string('primary_color')->nullable()->default('#f59e0b')->after('footer_logo');
            }
            if (!Schema::hasColumn('tbl_setting', 'secondary_color')) {
                $table->string('secondary_color')->nullable()->default('#1f2937')->after('primary_color');
            }
            if (!Schema::hasColumn('tbl_setting', 'button_color')) {
                $table->string('button_color')->nullable()->default('#f59e0b')->after('secondary_color');
            }
            if (!Schema::hasColumn('tbl_setting', 'seller_pincode')) {
                $table->string('seller_pincode', 10)->nullable()->after('seller_state');
            }
            if (!Schema::hasColumn('tbl_setting', 'default_hsn_code')) {
                $table->string('default_hsn_code', 20)->nullable()->after('toll_free_number');
            }
        });
    }
};
