<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_purchase_return extends Model
{
    use HasFactory;

    protected $table = 'tbl_purchase_return'; // Custom table name

    protected $primaryKey = 'return_id'; // Custom primary key

    public $timestamps = true; // Enable created_at and updated_at


    protected $fillable = [
        'invoice_no',
        'vender_id',
        'return_date',
        'qty_return',
        'return_reason',
        'status',
        'remarks',
    ];

}
