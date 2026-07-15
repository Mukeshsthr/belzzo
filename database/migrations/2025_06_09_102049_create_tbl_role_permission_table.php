<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblRolePermissionTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tbl_role_permission', function (Blueprint $table) {
            $table->id();
            $table->string('role_nm')->unique();
            $table->longText('permission_nm');
            $table->unsignedBigInteger('user_id');
            $table->timestamps();

            // Foreign key constraint (optional, only if user_id links to tbl_user)
            $table->foreign('user_id')->references('user_id')->on('tbl_user')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_role_permission');
    }
}
