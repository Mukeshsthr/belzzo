<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_order', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_order', 'customer_gst_number')) {
                $table->string('customer_gst_number', 20)->nullable()->after('shipping_email');
            }
            if (!Schema::hasColumn('tbl_order', 'cod_charges')) {
                $table->decimal('cod_charges', 10, 2)->default(0)->after('delivery_charges');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tbl_order', function (Blueprint $table) {
            foreach (['customer_gst_number', 'cod_charges'] as $col) {
                if (Schema::hasColumn('tbl_order', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
