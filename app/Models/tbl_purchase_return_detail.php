<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_purchase_return_detail extends Model
{
    use HasFactory;

    protected $table = 'tbl_purchase_return_detail'; // Custom table name

    protected $primaryKey = 'return_detail_id'; // Custom primary key

    public $timestamps = true; // Enable created_at and updated_at


    protected $fillable = [
        'return_id',
        'product_sell_id',
        'return_qty',
    ];

}
