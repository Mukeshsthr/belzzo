<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tbl_hero_banner', function (Blueprint $table) {
            $table->string('animated_title')->nullable()->after('subtitle')->default('BELZZO');
            $table->string('animated_subtitle')->nullable()->after('animated_title')->default('LITTLE DREAMERS');
        });
    }

    public function down()
    {
        Schema::table('tbl_hero_banner', function (Blueprint $table) {
            $table->dropColumn(['animated_title', 'animated_subtitle']);
        });
    }
};
