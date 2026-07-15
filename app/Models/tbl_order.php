<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_order extends Model
{
    use HasFactory;

    protected $table = 'tbl_order';

    protected $primaryKey = 'order_id';

    public $timestamps = false;

    protected $fillable = [
        'order_no',
        'invoice_no',
        'invoice_date',
        'invoice_pdf_path',
        'awb_no',
        'child_awb_nos',
        'return_id',
        'cancel_id',
        'order_date',
        'replace_date',
        'return_date',
        'cancel_date',
        'order_dt_id',
        'user_id',
        'coupon_code_id',
        'total_amount',
        'discount_amount',
        'final_amount',
        'payment_mode',
        'payment_status',
        'order_status',
        'order_activity',
        'complete_status',
        'billing_id',
        'shipping_first_nm',
        'shipping_last_nm',
        'shipping_address_1',
        'shipping_address_2',
        'shipping_city',
        'shipping_state',
        'shipping_country',
        'shipping_pincode',
        'shipping_phone',
        'shipping_email',
        'customer_gst_number',
        'order_notes',
        'cancel_reason',
        'replacement_reason',
        'return_reason',
        'replacement_new_order_id',
        'razorpay_signature',
        'response_data',
        'refund_response_data',
        'one_delevery_res',
        'refund_status',
        'razorpay_order_id',
        'razorpay_payment_id',
        'delivery_charges',
        'cod_charges',
        'taxable_amount',
        'cgst_percentage',
        'cgst_amount',
        'sgst_percentage',
        'sgst_amount',
        'igst_percentage',
        'igst_amount',
        'gst_percentage',
        'gst_amount',
        'final_amount_with_gst',
        'amount_in_words',
        'shipping_type',
        'pickup_awb_no',
        'replacement_forward_awb',
        'replacement_fwd_response',
        'reverse_delivery_response',
        'new_product_sell_id',
        'payment_difference',
        'replacement_payment_id',
        'return_approved_at',
        'return_rejected_at',
        'admin_note',
        'return_type',
        'return_status',
        'return_requested_at',
        'return_completed_at',
        'rto_date',
        'rto_reason',
        'is_return',
        'is_rto',
        'last_tracking_status',
        'last_tracking_time',
        'shipment_status',
        'shipment_status_code',
        'shipment_remark',
		'eshipz_response',
        'eshipz_pushed_at',
        'eshipz_status',
		'partial_cod_amount',
        'remaining_cod_amount',
    ];

    /**
     * Cast JSON columns to array automatically
     */
    protected $casts = [
        'one_delevery_res' => 'array',
        'response_data' => 'array',
        'refund_response_data' => 'array',
        'is_return' => 'boolean',
        'is_rto' => 'boolean',
        'return_requested_at' => 'datetime',
        'return_completed_at' => 'datetime',
        'rto_date' => 'datetime',
        'last_tracking_time' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(tbl_user::class, 'user_id', 'user_id');
    }

    public function isCodOrder(): bool
    {
        return self::isCodPaymentMode($this->payment_mode ?? null);
    }

    public static function isCodPaymentMode(?string $paymentMode): bool
    {
        $payment = strtolower(trim((string) $paymentMode));

        return in_array($payment, ['cod', 'cash on delivery', 'cash on delevery'], true);
    }

    /**
     * Customer-facing label for cancelled orders (order_status = 2).
     */
    public function cancelledStatusLabel(): string
    {
        return self::cancelledStatusLabelFor(
            $this->payment_mode ?? null,
            (int) ($this->order_activity ?? 0)
        );
    }

    public static function cancelledStatusLabelFor(?string $paymentMode, int $activity): string
    {
        if (self::isCodPaymentMode($paymentMode)) {
            return $activity <= 1 ? 'Cancellation Requested' : 'Order Cancelled';
        }

        return match (true) {
            $activity <= 1 => 'Cancellation Requested',
            $activity === 2 => 'Refund Processing',
            $activity === 3 => 'Refund Complete',
            $activity >= 4 => 'Order Cancelled',
            default => 'Cancelled',
        };
    }

    /**
     * Target order_activity after a successful cancellation.
     */
    public function cancelledActivityAfterCancel(): int
    {
        return $this->isCodOrder() ? 2 : 1;
    }
}
