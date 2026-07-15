<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_cart', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_cart', 'whatsapp_reminder_sent_at')) {
                $table->timestamp('whatsapp_reminder_sent_at')->nullable()->after('updated_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tbl_cart', function (Blueprint $table) {
            if (Schema::hasColumn('tbl_cart', 'whatsapp_reminder_sent_at')) {
                $table->dropColumn('whatsapp_reminder_sent_at');
            }
        });
    }
};
