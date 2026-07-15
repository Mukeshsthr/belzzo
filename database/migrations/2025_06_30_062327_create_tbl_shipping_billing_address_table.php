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
        Schema::create('tbl_shipping_billing_address', function (Blueprint $table) {
            $table->bigIncrements('address_id');
            $table->integer('user_id');
            $table->string('address_type');
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('company_name')->nullable();
            $table->string('phone_no');
            $table->string('country');
            $table->string('street_address_1');
            $table->string('street_address_2')->nullable();
            $table->string('city');
            $table->string('state');
            $table->string('pincode');
            $table->string('email_address');

            $table->timestamps();
            $table->softDeletes(); // Enables soft delete
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_shipping_billing_address');
    }
};
