<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class tbl_user extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $table = 'tbl_user'; // Custom table name

    protected $primaryKey = 'user_id'; // Custom primary key

    public $timestamps = true; // Enable created_at and updated_at

    protected $dates = ['deleted_at']; // For soft delete

    protected $fillable = [
        'name',
        'user_common_id',
        'email',
        'contact_no',
        'state',
        'city',
        'area',
        'pincode',
        'password',
        'current_login',
        'last_login',
        'role_nm',
        'role_id',
        'otp',
        'create_by',
        'address',
        'active_sts',
        'delete_sts',
        'register_date'
    ];

    protected $hidden = [
        'password'
    ];
}
