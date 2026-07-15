<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RefundTransaction extends Model
{
    use HasFactory;

    protected $table = 'refund_transactions';

    protected $fillable = [
        'order_id',
        'user_id',
        'refund_mode',
        'refund_amount',
        'razorpay_refund_id',
        'razorpay_payment_id',
        'refund_status',
        'refund_response',
        'admin_note',
    ];

    protected $casts = [
        'refund_response' => 'array',
        'refund_amount'   => 'float',
    ];
}
