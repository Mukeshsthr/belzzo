<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_cart extends Model
{
    use HasFactory;

    protected $table = 'tbl_cart'; // Custom table name

    protected $primaryKey = 'cart_id'; // Custom primary key

    public $timestamps = true; // Enable created_at and updated_at


    protected $fillable = [
        'usertemp_id',
        'user_id',
        'product_id',
        'product_sell_id',
        'accessory_id',
        'qty',
    ];

}
