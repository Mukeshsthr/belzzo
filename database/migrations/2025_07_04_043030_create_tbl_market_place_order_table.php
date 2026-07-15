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
        Schema::create('tbl_market_place_order', function (Blueprint $table) {
            $table->bigIncrements('sell_id');
            $table->unsignedBigInteger('order_dt_id')->nullable();
            $table->unsignedBigInteger('place_id')->nullable();
            $table->integer('sell_qty')->default(0);
            $table->string('invoice_no', 100)->nullable();
            $table->string('total_amt', 250);
            $table->string('customer_nm', 150)->nullable();
            $table->string('contact_no', 20)->nullable();
            $table->string('email_id', 150)->nullable();
            $table->date('sell_date')->nullable();
            $table->tinyInteger('order_status')->default(0); // 0 = pending, 1 = completed, etc.

            $table->softDeletes(); // adds `deleted_at`
            $table->timestamps();  // adds `created_at` and `updated_at`
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_market_place_order');
    }
};
