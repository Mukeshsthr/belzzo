<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_order_step extends Model
{
    use HasFactory;

    protected $table = 'tbl_order_step'; // Custom table name

    protected $primaryKey = 'step_id'; // Custom primary key

    public $timestamps = true; // Enable created_at and updated_at


    protected $fillable = [
        'step_name',
        'step_desc',
        'order_type',
        'seq_no',
    ];

}
