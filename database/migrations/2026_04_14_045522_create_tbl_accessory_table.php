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
        Schema::create('tbl_accessory', function (Blueprint $table) {
            $table->bigIncrements('accessory_id');
            $table->string('accessory_nm');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('category')->default('general'); // socks, care, gifts, general
            $table->string('accessory_img')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->decimal('offer_price', 10, 2)->default(0);
            $table->integer('total_qty')->default(0);
            $table->integer('sell_qty')->default(0);
            $table->integer('reserve_qty')->default(0);
            $table->boolean('status')->default(1); // 1=Active, 0=Inactive
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_accessory');
    }
};
