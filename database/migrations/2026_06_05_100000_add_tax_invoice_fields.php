<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_order', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_order', 'invoice_no')) {
                $table->string('invoice_no', 50)->nullable()->after('order_no');
            }
            if (!Schema::hasColumn('tbl_order', 'invoice_date')) {
                $table->date('invoice_date')->nullable()->after('invoice_no');
            }
            if (!Schema::hasColumn('tbl_order', 'amount_in_words')) {
                $table->string('amount_in_words', 500)->nullable()->after('final_amount_with_gst');
            }
            if (!Schema::hasColumn('tbl_order', 'invoice_pdf_path')) {
                $table->string('invoice_pdf_path', 500)->nullable()->after('amount_in_words');
            }
        });

        Schema::table('tbl_setting', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_setting', 'seller_legal_name')) {
                $table->string('seller_legal_name', 250)->nullable()->after('invoice_customer_care');
            }
            if (!Schema::hasColumn('tbl_setting', 'seller_gstin')) {
                $table->string('seller_gstin', 20)->nullable()->after('seller_legal_name');
            }
            if (!Schema::hasColumn('tbl_setting', 'seller_state')) {
                $table->string('seller_state', 100)->nullable()->after('seller_gstin');
            }
            if (!Schema::hasColumn('tbl_setting', 'seller_pincode')) {
                $table->string('seller_pincode', 10)->nullable()->after('seller_state');
            }
            if (!Schema::hasColumn('tbl_setting', 'toll_free_number')) {
                $table->string('toll_free_number', 30)->nullable()->after('seller_pincode');
            }
            if (!Schema::hasColumn('tbl_setting', 'default_hsn_code')) {
                $table->string('default_hsn_code', 20)->nullable()->default('64029990')->after('toll_free_number');
            }
            if (!Schema::hasColumn('tbl_setting', 'invoice_signature')) {
                $table->string('invoice_signature', 250)->nullable()->after('default_hsn_code');
            }
            if (!Schema::hasColumn('tbl_setting', 'company_seal')) {
                $table->string('company_seal', 250)->nullable()->after('invoice_signature');
            }
        });

        Schema::table('tbl_product', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_product', 'hsn_code')) {
                $table->string('hsn_code', 20)->nullable()->after('product_cd');
            }
        });

        Schema::table('tbl_shipping_billing_address', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_shipping_billing_address', 'gst_number')) {
                $table->string('gst_number', 20)->nullable()->after('email_address');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tbl_order', function (Blueprint $table) {
            foreach (['invoice_no', 'invoice_date', 'amount_in_words', 'invoice_pdf_path'] as $col) {
                if (Schema::hasColumn('tbl_order', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('tbl_setting', function (Blueprint $table) {
            foreach (['seller_legal_name', 'seller_gstin', 'seller_state', 'seller_pincode', 'toll_free_number', 'default_hsn_code', 'invoice_signature', 'company_seal'] as $col) {
                if (Schema::hasColumn('tbl_setting', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('tbl_product', function (Blueprint $table) {
            if (Schema::hasColumn('tbl_product', 'hsn_code')) {
                $table->dropColumn('hsn_code');
            }
        });

        Schema::table('tbl_shipping_billing_address', function (Blueprint $table) {
            if (Schema::hasColumn('tbl_shipping_billing_address', 'gst_number')) {
                $table->dropColumn('gst_number');
            }
        });
    }
};
