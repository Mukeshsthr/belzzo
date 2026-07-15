<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_order', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_order', 'replacement_forward_awb')) {
                $table->string('replacement_forward_awb', 100)->nullable()
                    ->after('pickup_awb_no')
                    ->comment('Delhivery forward shipment AWB for replacement new order delivery');
            }
            if (!Schema::hasColumn('tbl_order', 'replacement_fwd_response')) {
                $table->longText('replacement_fwd_response')->nullable()
                    ->after('replacement_forward_awb')
                    ->comment('Delhivery forward shipment full API response JSON');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tbl_order', function (Blueprint $table) {
            $cols = [];
            if (Schema::hasColumn('tbl_order', 'replacement_forward_awb')) {
                $cols[] = 'replacement_forward_awb';
            }
            if (Schema::hasColumn('tbl_order', 'replacement_fwd_response')) {
                $cols[] = 'replacement_fwd_response';
            }
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
