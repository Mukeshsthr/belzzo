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
        Schema::table('tbl_product_review', function (Blueprint $table) {
            // Add star rating column if not exists
            if (!Schema::hasColumn('tbl_product_review', 'star')) {
                $table->tinyInteger('star')->default(5)->after('description')->comment('Rating 1-5 stars');
            }
            
            // Add status column for admin approval
            if (!Schema::hasColumn('tbl_product_review', 'status')) {
                $table->tinyInteger('status')->default(0)->after('star')->comment('0=Pending, 1=Approved, 2=Rejected');
            }
            
            // Add user_id column
            if (!Schema::hasColumn('tbl_product_review', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('order_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_product_review', function (Blueprint $table) {
            $table->dropColumn(['star', 'status', 'user_id']);
        });
    }
};
