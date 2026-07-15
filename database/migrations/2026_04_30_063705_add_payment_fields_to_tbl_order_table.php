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
            // Add payment response fields
            $table->text('payment_response')->nullable()->after('payment_status');
            $table->string('transaction_id', 255)->nullable()->after('payment_response');
            $table->string('razorpay_payment_id', 255)->nullable()->after('transaction_id');
            $table->string('razorpay_order_id', 255)->nullable()->after('razorpay_payment_id');
            $table->decimal('delivery_charges', 10, 2)->default(0)->after('discount_amount');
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
            // Drop payment response fields
            $table->dropColumn([
                'payment_response',
                'transaction_id',
                'razorpay_payment_id',
                'razorpay_order_id',
                'delivery_charges'
            ]);
        });
    }
};
