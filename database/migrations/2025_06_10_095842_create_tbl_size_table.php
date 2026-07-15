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
        Schema::create('tbl_size', function (Blueprint $table) {
            $table->id('size_id'); // Primary key, auto-incrementing, named 'size_no'
            $table->string('size');    // Column for the size value (e.g., "S", "M", "L", "XL", "9", "10")
            $table->integer('seq_no')->default(0); // Sequence number with a default of 0
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes(); // Adds 'deleted_at' column
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_size');
    }
};
