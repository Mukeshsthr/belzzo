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
        Schema::create('tbl_user', function (Blueprint $table) {
            $table->id('user_id');
            $table->string('name');
            $table->string('user_common_id', 250)->nullable();
            $table->string('email')->unique();
            $table->string('contact_no')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('area')->nullable();
            $table->string('pincode', 10)->nullable();
            $table->string('address')->nullable();
            $table->string('password');
            $table->string('current_login')->nullable();
            $table->timestamp('last_login')->nullable();
            $table->string('role_nm');
            $table->unsignedBigInteger('role_id')->comment('User, Super-Admin, Other');
            $table->integer('otp')->nullable();;
            $table->boolean('active_sts')->default(1);
            $table->boolean('delete_sts')->default(0);
            $table->integer('create_by')->default(0);
            $table->date(column: 'register_date')->nullable();
            $table->softDeletes(); // adds deleted_at column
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
        Schema::dropIfExists('tbl_user');
    }
};
