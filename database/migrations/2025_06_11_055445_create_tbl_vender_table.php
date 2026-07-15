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
        Schema::create('tbl_vender', function (Blueprint $table) {
            $table->bigIncrements('vender_id');                    // Primary key
            $table->string('vender_nm');                           // Vendor name
            $table->string('contact_person_name')->nullable();     // Contact person name
            $table->string('mobile_number', 15)->nullable();       // Mobile number
            $table->string('alternate_phone', 15)->nullable();     // Alternate phone
            $table->string('email_address')->nullable();           // Email
            $table->string('gst_number', 20)->nullable();          // GST number
            $table->string('pan_number', 20)->nullable();          // PAN number
            $table->string('country')->nullable();                 // Country
            $table->string('state')->nullable();                   // State
            $table->string('city')->nullable();                    // City
            $table->text('address')->nullable();                   // Full address
            $table->tinyInteger('status')->default(1)->comment('1=Active, 0=Deactive'); // Status
            $table->timestamps();                                  // created_at, updated_at
            $table->softDeletes();                                 // deleted_at for soft deletes
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_vender');
    }
};
