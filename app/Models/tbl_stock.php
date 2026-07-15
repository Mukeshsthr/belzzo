<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tbl_stock extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'tbl_stock'; // Custom table name

    protected $primaryKey = 'stock_id'; // Custom primary key

    public $timestamps = true; // Enable created_at and updated_at

  protected $dates = ['deleted_at']; // For soft delete

    protected $fillable = [
        'prodct_id',
        'purchase_total_qty',
        'invoice_no',
        'vender_id',
        'purchase_date',
        'total_amt',
    ];

}
