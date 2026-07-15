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
         Schema::create('tbl_color', function (Blueprint $table) {
            $table->id('color_id'); // Primary key, auto-incrementing, named 'color_id'
            $table->string('color_nm');    // Column for the color name (e.g., "Red", "Blue")
            $table->string('color_cd');    // Column for the color code (e.g., "#FF0000", "0000FF")
            $table->integer('seq_no')->default(0); // Sequence number with a default of 0

            // Explicitly define created_at and updated_at as NOT NULL
            // useCurrent() sets the default value to the current timestamp on creation
            $table->timestamp('created_at')->useCurrent();
            // useCurrentOnUpdate() automatically updates the timestamp on record modification
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            // Add Soft Deletes
            $table->softDeletes(); // Adds nullable 'deleted_at' column
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_color');
    }
};
