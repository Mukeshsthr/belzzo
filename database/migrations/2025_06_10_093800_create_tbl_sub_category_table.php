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
        Schema::create('tbl_sub_category', function (Blueprint $table) {
            $table->id('sub_category_id'); 
            $table->unsignedBigInteger('category_id'); 

            $table->foreign('category_id')
                ->references('category_id') 
                ->on('tbl_category')
                ->onDelete('cascade'); 

            $table->string('sub_category_nm'); // Sub-category name
            $table->integer('seq_no')->default(0); // Sequence number with default 0
            $table->timestamps(); // Adds 'created_at' and 'updated_at' columns
            // Add Soft Deletes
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
        Schema::dropIfExists('tbl_sub_category');
    }
};
