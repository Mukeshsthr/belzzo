<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tbl_category', function (Blueprint $table) {
            $table->bigIncrements('category_id');              // Primary key: category_id (auto-increment)
            $table->string('category_nm');                     // Category name (VARCHAR 255 by default)
            $table->string('category_img', 250)->nullable();   // Category image path or URL (nullable if optional)
            $table->integer('seq_no')->default(0);             // Sort order / sequence number
            $table->timestamps();                              // created_at and updated_at
            $table->softDeletes();                             // deleted_at for soft deletes
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_category');
    }
};
