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
        Schema::create('tbl_order_activity', function (Blueprint $table) {
            $table->id('activity_id');           // Primary key
            $table->integer('order_id');           // Primary key
            $table->string('order_type');        // e.g., "Online", "COD", etc.
            $table->tinyInteger('order_status'); // e.g., 0 = Ready, 1 = Dispatched, etc.
            $table->timestamp('datetime')->useCurrent(); // Defaults to now
            $table->softDeletes();               // Adds deleted_at column for soft deletes
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_order_activity');
    }
};
