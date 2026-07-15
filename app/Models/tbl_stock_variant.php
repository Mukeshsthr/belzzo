<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tbl_stock_variant extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'tbl_stock_variant'; // Custom table name

    protected $primaryKey = 'stock_variant_id'; // Custom primary key

    public $timestamps = true; // Enable created_at and updated_at

  protected $dates = ['deleted_at']; // For soft delete

    protected $fillable = [
        'stock_id',
        'color_id',
        'size_id',
        'qty_purchase',
        'weight',
        'price_per_unit',
        'total_amt'
    ];

}
