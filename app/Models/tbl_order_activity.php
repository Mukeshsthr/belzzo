<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tbl_order_activity extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'tbl_order_activity'; // Custom table name

    protected $primaryKey = 'activity_id'; // Custom primary key

    public $timestamps = false;

  protected $dates = ['deleted_at']; // For soft delete

    protected $fillable = [
        'order_type',
        'order_id',
        'order_status',
        'datetime',
    ];

}
