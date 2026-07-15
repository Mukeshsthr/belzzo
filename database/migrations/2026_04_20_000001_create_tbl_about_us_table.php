<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_about_us', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('user_name')->nullable();
            $table->string('designation')->nullable();
            $table->string('user_img')->nullable();
            $table->string('about_img')->nullable();
            $table->timestamps();
        });

        // Insert default row so about() always has a record
        DB::table('tbl_about_us')->insert([
            'title'       => 'At Belzzo, We Don\'t Just Make Shoes — We Create Companions For Childhood Adventures.',
            'description' => 'Founded with love and purpose, Belzzo is a children\'s footwear brand dedicated to delivering comfort, style, and reliability for growing feet.',
            'user_name'   => 'Belzzo',
            'designation' => 'Ceo and founder',
            'user_img'    => '',
            'about_img'   => '',
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_about_us');
    }
};
