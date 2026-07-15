<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tbl_market_place_order extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'tbl_market_place_order'; // Custom table name

    protected $primaryKey = 'sell_id'; // Custom primary key

    public $timestamps = true; // Enable created_at and updated_at

  protected $dates = ['deleted_at']; // For soft delete

    protected $fillable = [
        'order_dt_id',
        'place_id',
        'sell_qty',
        'total_amt',
        'invoice_no',
        'customer_nm',
        'contact_no',
        'email_id',
        'sell_date',
        'order_status'
    ];

}
