<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Fix star from varchar(250) to tinyint
        DB::statement("ALTER TABLE tbl_product_review MODIFY COLUMN star TINYINT NOT NULL DEFAULT 5 COMMENT 'Rating 1-5 stars'");

        // Make order_id nullable for safety
        DB::statement("ALTER TABLE tbl_product_review MODIFY COLUMN order_id BIGINT UNSIGNED NULL DEFAULT NULL");

        // Add performance index on (product_id, status)
        try {
            Schema::table("tbl_product_review", function (Blueprint $table) {
                $table->index(["product_id", "status"], "idx_product_status");
            });
        } catch (\Exception $e) { /* already exists */ }
    }

    public function down()
    {
        DB::statement("ALTER TABLE tbl_product_review MODIFY COLUMN star VARCHAR(250) NOT NULL");
        DB::statement("ALTER TABLE tbl_product_review MODIFY COLUMN order_id INT NOT NULL");
    }
};
