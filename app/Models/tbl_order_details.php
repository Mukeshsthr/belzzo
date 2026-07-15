<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tbl_order_details extends Model
{
  use HasFactory;

  protected $table = 'tbl_order_details';

  protected $primaryKey = 'order_detail_id';

  protected $fillable = [
    'product_id',
    'awb_no',
    'product_sell_id',
    'accessory_id',
    'qty',
    'product_price',
    'delivery_charge',
  ];

  public $timestamps = true;
}
