<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_order', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_order', 'taxable_amount')) {
                $table->decimal('taxable_amount', 10, 2)->default(0)->after('delivery_charges');
            }
            if (!Schema::hasColumn('tbl_order', 'cgst_percentage')) {
                $table->decimal('cgst_percentage', 5, 2)->default(0)->after('taxable_amount');
            }
            if (!Schema::hasColumn('tbl_order', 'cgst_amount')) {
                $table->decimal('cgst_amount', 10, 2)->default(0)->after('cgst_percentage');
            }
            if (!Schema::hasColumn('tbl_order', 'sgst_percentage')) {
                $table->decimal('sgst_percentage', 5, 2)->default(0)->after('cgst_amount');
            }
            if (!Schema::hasColumn('tbl_order', 'sgst_amount')) {
                $table->decimal('sgst_amount', 10, 2)->default(0)->after('sgst_percentage');
            }
            if (!Schema::hasColumn('tbl_order', 'igst_percentage')) {
                $table->decimal('igst_percentage', 5, 2)->default(0)->after('sgst_amount');
            }
            if (!Schema::hasColumn('tbl_order', 'igst_amount')) {
                $table->decimal('igst_amount', 10, 2)->default(0)->after('igst_percentage');
            }
            if (!Schema::hasColumn('tbl_order', 'gst_percentage')) {
                $table->decimal('gst_percentage', 5, 2)->default(0)->after('igst_amount');
            }
            if (!Schema::hasColumn('tbl_order', 'gst_amount')) {
                $table->decimal('gst_amount', 10, 2)->default(0)->after('gst_percentage');
            }
            if (!Schema::hasColumn('tbl_order', 'final_amount_with_gst')) {
                $table->decimal('final_amount_with_gst', 10, 2)->default(0)->after('gst_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tbl_order', function (Blueprint $table) {
            $cols = [
                'taxable_amount',
                'cgst_percentage',
                'cgst_amount',
                'sgst_percentage',
                'sgst_amount',
                'igst_percentage',
                'igst_amount',
                'gst_percentage',
                'gst_amount',
                'final_amount_with_gst',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('tbl_order', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
