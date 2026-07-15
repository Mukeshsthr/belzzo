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
        Schema::create('tbl_purchase_return', function (Blueprint $table) {
            $table->id('return_id');
            $table->string('invoice_no')->index();
            $table->unsignedBigInteger('vender_id');
            $table->date('return_date');
            $table->integer('qty_return')->default(0);
            $table->string('return_reason')->nullable();
            $table->string('remarks')->nullable();
            $table->string('status')->default('Pending'); // or enum if needed
            $table->timestamps();

            // Optional: Add foreign key if vendor_id links to a vendor table
            // $table->foreign('vendor_id')->references('vender_id')->on('tbl_vender')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_purchase_return');
    }
};
