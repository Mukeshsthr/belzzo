<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tbl_vender extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'tbl_vender'; // Custom table name

    protected $primaryKey = 'vender_id'; // Custom primary key

    public $timestamps = true; // Enable created_at and updated_at

  protected $dates = ['deleted_at']; // For soft delete

    protected $fillable = [
        'vender_nm',
        'contact_person_name',
        'mobile_number',
        'alternate_phone',
        'email_address',
        'gst_number',
        'pan_number',
        'country',
        'state',
        'city',
        'address',
        'status',
    ];

}
