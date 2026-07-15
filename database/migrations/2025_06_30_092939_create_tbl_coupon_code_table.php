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
        Schema::create('tbl_coupon_code', function (Blueprint $table) {
            $table->bigIncrements('code_id');
            $table->string('coupon_code')->unique();
            $table->date('valid_from')->nullable();
            $table->date('valid_till')->nullable();
            $table->string('discount_type', 250)->default('0'); // default should be string, not integer
            $table->string('discount')->default('0'); // Removed comma
            $table->string('min_purchase_amount')->default('0'); // Removed comma
            $table->integer('applicable_for')->default(0)->comment('1:All Users 2:New Users Only 3:Second-Time Buyers 4:First 5 Orders'); // Removed second argument
            $table->integer('total_usage_limit')->default(0); // 0 = unlimited
            $table->integer('use_time_limit')->default(1); // how many times a user can use
            $table->boolean('active_status')->default(true);
            $table->string('coupon_desc', 250)->nullable();
            $table->timestamps();
            $table->softDeletes(); // for soft delete support
        }); 
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_coupon_code');
    }
};
