<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tbl_hero_banner', function (Blueprint $table) {
            $table->string('title_highlight')->nullable()->after('title');
            $table->text('description')->nullable()->after('title_highlight');
            $table->string('point1_title')->nullable()->after('description');
            $table->text('point1_desc')->nullable()->after('point1_title');
            $table->string('point2_title')->nullable()->after('point1_desc');
            $table->text('point2_desc')->nullable()->after('point2_title');
            $table->string('point3_title')->nullable()->after('point2_desc');
            $table->text('point3_desc')->nullable()->after('point3_title');
            $table->string('point4_title')->nullable()->after('point3_desc');
            $table->text('point4_desc')->nullable()->after('point4_title');
            $table->string('button_text')->nullable()->after('point4_desc');
            $table->string('button_link')->nullable()->after('button_text');
            $table->string('image')->nullable()->after('button_link');
        });
    }

    public function down()
    {
        Schema::table('tbl_hero_banner', function (Blueprint $table) {
            $table->dropColumn([
                'title_highlight', 'description',
                'point1_title', 'point1_desc',
                'point2_title', 'point2_desc',
                'point3_title', 'point3_desc',
                'point4_title', 'point4_desc',
                'button_text', 'button_link', 'image',
            ]);
        });
    }
};
