<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderConfirmationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $orders;
    public $orderItems;
    public $customerName;
    public $customerEmail;
    public $subtotal;
    public $discount;
    public $shipping;
    public $total;
    public $settingData;

    /**
     * @param \Illuminate\Support\Collection $orders      All sub-orders for this checkout session
     * @param \Illuminate\Support\Collection $orderItems  All order line items with product details
     * @param string                          $customerName
     * @param string                          $customerEmail
     * @param float                           $subtotal
     * @param float                           $discount
     * @param float                           $shipping
     * @param float                           $total
     * @param mixed                           $settingData  tbl_setting row (company info)
     */
    public function __construct($orders, $orderItems, $customerName, $customerEmail, $subtotal, $discount, $shipping, $total, $settingData = null)
    {
        $this->orders        = $orders;
        $this->orderItems    = $orderItems;
        $this->customerName  = $customerName;
        $this->customerEmail = $customerEmail;
        $this->subtotal      = $subtotal;
        $this->discount      = $discount;
        $this->shipping      = $shipping;
        $this->total         = $total;
        $this->settingData   = $settingData;
    }

    public function envelope(): Envelope
    {
        $firstOrder = $this->orders->first();
        $orderNo    = $firstOrder ? $firstOrder->order_no : '';

        return new Envelope(
            subject: 'Order Confirmed – ' . $orderNo . ' | ' . config('app.name'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-confirmation',
        );
    }
}
