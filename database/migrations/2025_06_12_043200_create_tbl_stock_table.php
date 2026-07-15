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
        Schema::create('tbl_stock', function (Blueprint $table) {
            $table->id('stock_id');
            $table->unsignedBigInteger('prodct_id');
            $table->integer('purchase_total_qty')->default(0);
            $table->string('invoice_no')->nullable();
            $table->unsignedBigInteger('vender_id');
            $table->date('purchase_date');
            $table->decimal('total_amt', 10, 2)->default(0.00);
            $table->timestamps();
            $table->softDeletes();

            // Optional: Add foreign keys if required
            // $table->foreign('prodct_id')->references('id')->on('products')->onDelete('cascade');
            // $table->foreign('vender_id')->references('id')->on('vendors')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_stock');
    }
};
