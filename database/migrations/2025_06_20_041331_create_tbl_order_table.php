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
        Schema::create('tbl_order', function (Blueprint $table) {
            $table->id('order_id');
            $table->string('order_no', 250);
            $table->string('return_id', 250)->nullable();
            $table->string('cancel_id', 250)->nullable();
            $table->string('order_dt_id', 250);
            $table->date('order_date')->nullable();
            $table->date('replace_date')->nullable();
            $table->date('return_date')->nullable();
            $table->date('cancel_date')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('coupon_code_id')->nullable();
            $table->decimal('total_amount', 10, 2);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('final_amount', 10, 2);
            $table->string('payment_mode', 250);
            $table->tinyInteger('payment_status')->default(0); // 0 - pending, 1 - paid, 2 - failed
            $table->tinyInteger('order_status')->default(0);   // 1: Order Placed 2:Order Cancle 3:Order Replacement 4: Order Return
            $table->tinyInteger('order_activity')->default(0); // Order -: 0: Ready to Dispatch, 1: Dispatched , 3: In Transit, 4: Out for Delivery, 5: Delivered cancel -: 0: Requested, 1: Approved, 2: Initiated, 3: Refund Credited, 4: Cancelled replacement -: 0: Requested, 1: Approved, 2: Pickup Scheduled, 3: Item Picked Up, 4: Dispatched, 5: In Transit, 6: Out for Delivery, 7: Delivered return -: 0: Requested, 1: Request Under Review, 2: Return Approved, 3: Pickup Scheduled, 4: Item Picked Up, 5: Refund Initiated, 6: Refund Credited
            $table->tinyInteger('complete_status')->default(0); // 0: Uncomplete 1:Complete
            $table->integer('billing_id', 11)->default(0);
            $table->string('shipping_first_nm', 250);
            $table->string('shipping_last_nm', 250);
            $table->string('shipping_address_1', 250);
            $table->string('shipping_address_2', 250)->nullable();
            $table->string('shipping_city', 250);
            $table->string('shipping_state', 250);
            $table->string('shipping_country', 250);
            $table->string('shipping_pincode', 250);
            $table->string('shipping_phone', 250);
            $table->string('shipping_email', 250);
            $table->string('order_notes', 250)->nullable();
            $table->string('cancel_reason', 250)->nullable();
            $table->string('replacement_reason', 250)->nullable();
            $table->string('return_reason', 250)->nullable();
            $table->string('discount_charges', 250)->nullable();
            $table->string('shipping_type', 250)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_order');
    }
};
