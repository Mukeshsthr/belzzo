<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_setting', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_setting', 'return_policy_days')) {
                $table->unsignedSmallInteger('return_policy_days')->default(7)->after('invoice_customer_care');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tbl_setting', function (Blueprint $table) {
            if (Schema::hasColumn('tbl_setting', 'return_policy_days')) {
                $table->dropColumn('return_policy_days');
            }
        });
    }
};
