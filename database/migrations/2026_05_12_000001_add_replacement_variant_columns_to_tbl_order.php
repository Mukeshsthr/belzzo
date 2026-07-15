<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_order', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_order', 'new_product_sell_id')) {
                $table->unsignedBigInteger('new_product_sell_id')->nullable()->comment('New variant selected for replacement');
            }
            if (!Schema::hasColumn('tbl_order', 'payment_difference')) {
                $table->decimal('payment_difference', 10, 2)->default(0)->comment('Price difference for replacement');
            }
            if (!Schema::hasColumn('tbl_order', 'replacement_payment_id')) {
                $table->string('replacement_payment_id', 100)->nullable()->comment('Razorpay payment ID for replacement price difference');
            }
            if (!Schema::hasColumn('tbl_order', 'pickup_awb_no')) {
                $table->string('pickup_awb_no', 100)->nullable()->comment('Delhivery reverse pickup AWB number');
            }
            if (!Schema::hasColumn('tbl_order', 'reverse_delivery_response')) {
                $table->longText('reverse_delivery_response')->nullable()->comment('Delhivery reverse pickup API response JSON');
            }
            if (!Schema::hasColumn('tbl_order', 'return_approved_at')) {
                $table->timestamp('return_approved_at')->nullable();
            }
            if (!Schema::hasColumn('tbl_order', 'return_rejected_at')) {
                $table->timestamp('return_rejected_at')->nullable();
            }
            if (!Schema::hasColumn('tbl_order', 'admin_note')) {
                $table->text('admin_note')->nullable()->comment('Admin note for approve/reject');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tbl_order', function (Blueprint $table) {
            $table->dropColumn([
                'new_product_sell_id',
                'payment_difference',
                'replacement_payment_id',
                'pickup_awb_no',
                'reverse_delivery_response',
                'return_approved_at',
                'return_rejected_at',
                'admin_note',
            ]);
        });
    }
};
