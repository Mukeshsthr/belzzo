<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RefundDetail extends Model
{
    use HasFactory;

    protected $table = 'refund_details';

    protected $fillable = [
        'order_id',
        'user_id',
        'refund_type',
        'account_holder_name',
        'bank_name',
        'account_number',
        'ifsc_code',
        'upi_id',
        'transaction_id',
    ];
}

