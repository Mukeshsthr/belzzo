<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tbl_product_sell extends Model
{
  use HasFactory;
  use SoftDeletes;

  protected $table = 'tbl_product_sell'; // Custom table name

  protected $primaryKey = 'product_sell_id'; // Custom primary key

  public $timestamps = true; // Enable created_at and updated_at

  protected $dates = ['deleted_at']; // For soft delete

  protected $fillable = [
    'product_id',
    'vender_id',
    'stock_id',
    'color_id',
    'size_id',
    'total_qty',
    'weight',
    'purchase_price',
    'reserve_qty',
    'sell_price',
    'offer_price',
    'remain_qty',
    'status',
  ];
}
