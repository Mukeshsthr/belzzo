<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentHistory extends Model
{
    use HasFactory;

    protected $table = 'tbl_payment_history';

    protected $fillable = [
        'user_id',
        'primary_order_id',
        'order_ids',
        'primary_order_no',
        'razorpay_order_id',
        'razorpay_payment_id',
        'razorpay_signature',
        'amount',
        'amount_paise',
        'currency',
        'status',
        'method',
        'payment_mode',
        'bank',
        'wallet',
        'vpa',
        'card_id',
        'email',
        'contact',
        'fee',
        'tax',
        'captured_at',
        'raw_response',
    ];

    protected $casts = [
        'order_ids'    => 'array',
        'raw_response' => 'array',
        'amount'       => 'float',
        'fee'          => 'float',
        'tax'          => 'float',
        'captured_at'  => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(tbl_user::class, 'user_id', 'user_id');
    }

    public function primaryOrder()
    {
        return $this->belongsTo(tbl_order::class, 'primary_order_id', 'order_id');
    }
}
