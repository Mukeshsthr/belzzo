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
        Schema::create('tbl_order_step', function (Blueprint $table) {
            $table->id('step_id');           // Primary key
            $table->string('step_name');     // e.g., 'Requested', 'Approved'
            $table->string('step_desc', 250);   
            $table->string('order_type');    // e.g., 'order', 'cancel', etc.
            $table->integer('seq_no');       // Step sequence number
            $table->timestamps();            // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_order_step');
    }
};
