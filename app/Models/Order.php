<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table      = 'tbl_order';
    protected $primaryKey = 'order_id';
    public    $timestamps = false;

    protected $casts = [
        'order_activity' => 'integer',
    ];
}
