<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tbl_product_img extends Model
{
  use HasFactory;
  use SoftDeletes;

  protected $table = 'tbl_product_img'; // Custom table name

  protected $primaryKey = 'img_id'; // Custom primary key

  public $timestamps = true; // Enable created_at and updated_at

  protected $dates = ['deleted_at']; // For soft delete

  protected $fillable = [
    'product_id',
    'color_id',
    'image_nm',
    'status',
  ];
}
