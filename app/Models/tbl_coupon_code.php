<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tbl_coupon_code extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'tbl_coupon_code'; // Custom table name

    protected $primaryKey = 'code_id'; // Custom primary key

    public $timestamps = true; // Enable created_at and updated_at

  protected $dates = ['deleted_at']; // For soft delete

    protected $fillable = [
        'coupon_code',
        'valid_from',
        'valid_till',
        'discount_type',
        'discount',
        'min_purchase_amount',
        'applicable_for',
        'total_usage_limit',
        'use_time_limit',
        'active_status',
        'coupon_desc',
    ];

}
