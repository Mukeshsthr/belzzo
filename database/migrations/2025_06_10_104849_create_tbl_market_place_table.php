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
       Schema::create('tbl_market_place', function (Blueprint $table) {
            $table->id('market_place_id'); // Primary key, auto-incrementing, named 'market_place_id'
            $table->string('place_nm');    // Column for the market place name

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
        Schema::dropIfExists('tbl_market_place');
    }
};
