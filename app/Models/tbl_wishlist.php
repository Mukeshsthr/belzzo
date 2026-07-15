<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_wishlist extends Model
{
  use HasFactory;

  protected $table = 'tbl_wishlist'; // Custom table name

  protected $primaryKey = 'wishlist_id'; // Custom primary key

  public $timestamps = true; // Enable created_at and updated_at


  protected $fillable = [
    'usertemp_id',
    'user_id',
    'product_id',
    'accessory_id',
  ];
}
