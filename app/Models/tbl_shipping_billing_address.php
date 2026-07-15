<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tbl_shipping_billing_address extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'tbl_shipping_billing_address'; // Custom table name

    protected $primaryKey = 'address_id'; // Custom primary key

    public $timestamps = true; // Enable created_at and updated_at

  protected $dates = ['deleted_at']; // For soft delete

    protected $fillable = [
        'first_name',
        'address_type',
        'phone_no',
        'last_name',
        'user_id',
        'company_name',
        'country',
        'street_address_1',
        'street_address_2',
        'city',
        'state',
        'pincode',
        'email_address',
    ];

}
