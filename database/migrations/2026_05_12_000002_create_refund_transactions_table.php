<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('refund_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id')->index();
            $table->unsignedBigInteger('user_id')->index();
            $table->enum('refund_mode', ['razorpay', 'bank', 'upi'])->default('razorpay');
            $table->decimal('refund_amount', 10, 2)->default(0);
            $table->string('razorpay_refund_id', 120)->nullable();
            $table->string('razorpay_payment_id', 120)->nullable();
            $table->enum('refund_status', ['pending', 'processing', 'refunded', 'failed'])->default('pending');
            $table->json('refund_response')->nullable()->comment('Full Razorpay/bank refund API response');
            $table->text('admin_note')->nullable();
            $table->timestamps();

            $table->index(['order_id', 'refund_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refund_transactions');
    }
};
