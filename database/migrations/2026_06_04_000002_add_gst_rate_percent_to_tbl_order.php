<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_order', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_order', 'gst_rate_percent')) {
                $table->decimal('gst_rate_percent', 5, 2)->default(0)->after('gst_supply_type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tbl_order', function (Blueprint $table) {
            if (Schema::hasColumn('tbl_order', 'gst_rate_percent')) {
                $table->dropColumn('gst_rate_percent');
            }
        });
    }
};
