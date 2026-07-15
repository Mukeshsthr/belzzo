<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tbl_coupon_code_history extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'tbl_coupon_code_history'; // Custom table name

    protected $primaryKey = 'history_id'; // Custom primary key

    public $timestamps = true; // Enable created_at and updated_at

  protected $dates = ['deleted_at']; // For soft delete

    protected $fillable = [
        'coupon_code_id',
        'order_id',
        'apply_date',
        'user_id',
        'status',
    ];

}
