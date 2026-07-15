@extends('include.layout')
@section('content')
    <style>
        /* Premium Order Success Styles */
        .order-success-wrapper {
            min-height: 100vh;
            background: #FDFEFF;
            padding: 60px 20px;
        }

        .order-success-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .success-card {
            background: white;
            border-radius: 24px;
            padding: 48px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
            margin-bottom: 32px;
            animation: fadeInUp 0.6s ease-out;
        }

        .confirmed-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 24px;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .confirmed-badge::before {
            content: '✓';
            display: flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            background: white;
            color: #10b981;
            border-radius: 50%;
            font-size: 12px;
            font-weight: bold;
        }

        .thank-you-heading {
            font-size: 48px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 16px;
            line-height: 1.2;
        }

        .thank-you-heading .beautiful {
            background: linear-gradient(135deg, #ff7eb3 0%, #ff758c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .thank-you-description {
            font-size: 18px;
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 32px;
        }

        .track-order-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, #ff7eb3 0%, #ff758c 100%);
            color: white;
            padding: 16px 36px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(255, 126, 179, 0.3);
        }

        .track-order-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(255, 126, 179, 0.4);
            color: white;
        }

        .track-order-btn svg {
            width: 20px;
            height: 20px;
        }

        .order-summary-section {
            margin-top: 48px;
        }

        .section-title {
            font-size: 24px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 24px;
        }

        .section-title .item-count {
            color: #6b7280;
            font-weight: 500;
            font-size: 20px;
        }

        .order-item {
            display: flex;
            gap: 20px;
            padding: 20px;
            background: #f9fafb;
            border-radius: 16px;
            margin-bottom: 16px;
            transition: all 0.3s ease;
        }

        .order-item:hover {
            background: #f3f4f6;
            transform: translateX(4px);
        }

        .order-item-image {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            object-fit: cover;
            flex-shrink: 0;
            background: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .order-item-details {
            flex: 1;
        }

        .order-item-name {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 6px;
        }

        .order-item-variant {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 4px;
        }

        .order-item-price {
            font-size: 18px;
            font-weight: 700;
            background: linear-gradient(135deg, #ff7eb3 0%, #ff758c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .order-details-card {
            background: white;
            border-radius: 20px;
            padding: 36px;
            box-shadow: 0 2px 16px rgba(0, 0, 0, 0.05);
            height: fit-content;
            position: sticky;
            top: 20px;
            animation: fadeInRight 0.6s ease-out;
        }

        .details-section {
            margin-bottom: 32px;
            padding-bottom: 32px;
            border-bottom: 1px solid #e5e7eb;
        }

        .details-section:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .details-section-title {
            font-size: 12px;
            font-weight: 700;
            color: #ff7eb3;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 16px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 15px;
        }

        .detail-label {
            color: #6b7280;
            font-weight: 500;
        }

        .detail-value {
            color: #111827;
            font-weight: 600;
            text-align: right;
        }

        .detail-value.highlight {
            color: #22c55e;
        }

        .shipping-address {
            font-size: 15px;
            color: #111827;
            line-height: 1.8;
        }

        .pricing-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, #e5e7eb, transparent);
            margin: 20px 0;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 2px solid #f3f4f6;
        }

        .total-label {
            font-size: 18px;
            font-weight: 700;
            color: #111827;
        }

        .total-amount {
            font-size: 28px;
            font-weight: 800;
            background: linear-gradient(135deg, #ff7eb3 0%, #ff758c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
		/* Partial Payment Styles */
        .payment-status-box {
            padding: 12px 14px;
            border-radius: 10px;
            margin-top: 12px;
            font-size: 14px;
            line-height: 1.6;
        }

        .payment-status-box.paid {
            background: linear-gradient(135deg, #e8f5e9 0%, #f1f8f4 100%);
            border: 1px solid #c8e6c9;
        }

        .payment-status-box.partial {
            background: linear-gradient(135deg, #e8f5e9 0%, #f1f8f4 100%);
            border: 1px solid #c8e6c9;
        }

        .payment-status-box.cod-remaining {
            background: linear-gradient(135deg, #fff3e0 0%, #fff8e1 100%);
            border: 1px solid #ffcc80;
        }

        .payment-info-text {
            font-size: 12px;
            color: #555;
            margin-top: 10px;
            padding: 10px 12px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 3px solid #ff9800;
            line-height: 1.6;
        }

        .payment-info-text svg {
            width: 14px;
            height: 14px;
            display: inline-block;
            vertical-align: middle;
            margin-right: 5px;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 991px) {
            .success-card {
                padding: 32px;
            }

            .thank-you-heading {
                font-size: 36px;
            }

            .order-details-card {
                position: static;
                margin-top: 32px;
            }
        }

        @media (max-width: 767px) {
            .order-success-wrapper {
                padding: 30px 15px;
            }

            .success-card {
                padding: 24px;
            }

            .thank-you-heading {
                font-size: 28px;
            }

            .thank-you-description {
                font-size: 16px;
            }

            .track-order-btn {
                width: 100%;
                justify-content: center;
                padding: 14px 24px;
            }

            .order-item {
                flex-direction: column;
                gap: 12px;
            }

            .order-item-image {
                width: 100%;
                height: 200px;
            }

            .order-details-card {
                padding: 24px;
            }

            .total-amount {
                font-size: 24px;
            }
        }
    </style>

    <div class="order-success-wrapper">
        <div class="order-success-container">
            <div class="row">
                <!-- Left Section: Thank You Card + Order Summary -->
                <div class="col-lg-7">
                    <!-- Thank You Card -->
                    <div class="success-card">
                        <span class="confirmed-badge">Confirmed</span>
                        
                        <h1 class="thank-you-heading">
                            Thank You,<br>
                            @php
                                $displayName = optional(auth()->user())->name ?? null;
                                if (!$displayName) {
                                    $websiteUserId = session('website_user_id') ?? null;
                                    if ($websiteUserId) {
                                        $u = \App\Models\tbl_user::where('user_id', $websiteUserId)->first();
                                        if ($u) {
                                            $displayName = $u->name ?? (isset($u->first_nm) ? trim(($u->first_nm ?? '') . ' ' . ($u->last_nm ?? '')) : null) ?? ($u->user_name ?? null);
                                        }
                                    }
                                }
                            @endphp
                            <span class="beautiful"><i>{{ $displayName ?? 'Beautiful' }}</i></span>
                        </h1>
                        
                        <p class="thank-you-description">
                            Your curated selection is on its way to becoming your new favorite staple. 
                            We're hand-packing it with care.
                        </p>
                        
                        <a href="{{ config('app.url') }}dashboard/home" class="track-order-btn">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Track Your Order
                        </a>
                    </div>

                    <!-- Order Summary Section -->
                    <div class="order-summary-section">
                        <h2 class="section-title">
                            Order Summary 
                            <span class="item-count">({{ count($orderItems) }} {{ count($orderItems) > 1 ? 'Items' : 'Item' }})</span>
                        </h2>

                        @foreach($orderItems as $item)
                        <div class="order-item">
                            @if(!empty($item->accessory_id))
                                @php
                                    $imageUrl = !empty($item->accessory_img)
                                        ? config('app.url') . 'resources/assets/upload/accessory_img/' . $item->accessory_img
                                        : config('app.url') . 'resources/assets/images/no-image.png';
                                @endphp
                                <img src="{{ $imageUrl }}" alt="{{ $item->accessory_nm }}" class="order-item-image">
                                <div class="order-item-details">
                                    <div class="order-item-name">{{ $item->accessory_nm }}</div>
                                    <div class="order-item-variant">
                                        <span style="background:#fce4ec;color:#e91e8c;padding:2px 8px;border-radius:50px;font-size:11px;font-weight:600;">Accessory</span>
                                    </div>
                                    <div class="order-item-variant">Quantity: {{ $item->qty }}</div>
                                    <div class="order-item-price">₹{{ number_format($item->product_price * $item->qty, 2) }}</div>
                                </div>
                            @else
                                @php
                                    $imageUrl = !empty($item->image_nm)
                                        ? config('app.url') . 'resources/assets/upload/product_img/' . $item->image_nm
                                        : config('app.url') . 'resources/assets/images/no-image.png';
                                @endphp
                                <img src="{{ $imageUrl }}" alt="{{ $item->product_nm }}" class="order-item-image">
                                <div class="order-item-details">
                                    <div class="order-item-name">{{ $item->product_nm }}</div>
                                    <div class="order-item-variant">
                                        @if($item->size)Size: {{ $item->size }}@endif
                                        @if($item->size && $item->color_nm) / @endif
                                        @if($item->color_nm)Color: {{ $item->color_nm }}@endif
                                    </div>
                                    <div class="order-item-variant">Quantity: {{ $item->qty }}</div>
                                    <div class="order-item-price">₹{{ number_format($item->product_price * $item->qty, 2) }}</div>
                                </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Right Section: Order Details Card -->
                <div class="col-lg-5">
                    <div class="order-details-card">
                        <!-- Order Info -->
                        <div class="details-section">
                            <div class="details-section-title">Order Details</div>
                            
                            <div class="detail-row">
                                <span class="detail-label">Order Number</span>
                                <span class="detail-value">#{{ $order->order_no }}</span>
                            </div>
                            
                            <div class="detail-row">
                                <span class="detail-label">Date</span>
                                <span class="detail-value">{{ \Carbon\Carbon::parse($order->order_date)->format('F d, Y') }}</span>
                            </div>
                            
                            <div class="detail-row">
                                <span class="detail-label">Estimated Arrival</span>
                                <span class="detail-value highlight">{{ $estimatedStart }} - {{ $estimatedEnd }}</span>
                            </div>

                            <div class="detail-row">
                                <span class="detail-label">Payment Method</span>
                                <span class="detail-value">{{ $order->payment_mode }}</span>
                            </div>
                        </div>

                        <!-- Shipping Address -->
                        <div class="details-section">
                            <div class="details-section-title">Shipping To</div>
                            
                            <div class="shipping-address">
                                <strong>{{ $order->shipping_first_nm }} {{ $order->shipping_last_nm }}</strong><br>
                                {{ $order->shipping_address_1 }}@if($order->shipping_address_2), {{ $order->shipping_address_2 }}@endif<br>
                                {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_pincode }}<br>
                                {{ $order->shipping_country }}<br>
                                <strong>Phone:</strong> {{ $order->shipping_phone }}
                            </div>
                        </div>

                        <!-- Pricing -->
                        <div class="details-section">
                            <div class="details-section-title">Pricing</div>
                            
                            <div class="detail-row">
                                <span class="detail-label">Original Price</span>
                                <span class="detail-value">₹{{ number_format($originalSubtotal, 2) }}</span>
                            </div>

                            @if($productDiscount > 0)
                            <div class="detail-row">
                                <span class="detail-label">Discount</span>
                                <span class="detail-value" style="color: #ff7eb3;">-₹{{ number_format($productDiscount, 2) }}</span>
                            </div>
                            @endif

                            @if($discount > 0)
                            <div class="detail-row">
                                <span class="detail-label">Coupon Discount</span>
                                <span class="detail-value" style="color: #e45792;">-₹{{ number_format($discount, 2) }}</span>
                            </div>
                            @endif

                            <div class="detail-row">
                                <span class="detail-label">Subtotal</span>
                                <span class="detail-value">₹{{ number_format($subtotal, 2) }}</span>
                            </div>

                            @if($taxableAmount > 0)
                            <div class="detail-row">
                                <span class="detail-label">Taxable Value <small style="color:#94a5c5;">(Excl. GST)</small></span>
                                <span class="detail-value">₹{{ number_format($taxableAmount, 2) }}</span>
                            </div>
                            @endif

                            @if($showIgst)
                            <div class="detail-row">
                                <span class="detail-label">IGST @ {{ $igstPct }}%</span>
                                <span class="detail-value">₹{{ number_format($igstAmount, 2) }}</span>
                            </div>
                            @else
                                @if($cgstAmount > 0)
                                <div class="detail-row">
                                    <span class="detail-label">CGST @ {{ $cgstPct }}%</span>
                                    <span class="detail-value">₹{{ number_format($cgstAmount, 2) }}</span>
                                </div>
                                @endif
                                @if($sgstAmount > 0)
                                <div class="detail-row">
                                    <span class="detail-label">SGST @ {{ $sgstPct }}%</span>
                                    <span class="detail-value">₹{{ number_format($sgstAmount, 2) }}</span>
                                </div>
                                @endif
                            @endif

                            @if($gstAmount > 0)
                            <div class="detail-row">
                                <span class="detail-label">Total GST <small style="color:#94a5c5;">(Added to total)</small></span>
                                <span class="detail-value">₹{{ number_format($gstAmount, 2) }}</span>
                            </div>
                            @endif
                            
                            <div class="detail-row">
                                <span class="detail-label">Shipping</span>
                                <span class="detail-value highlight">
                                    @if($shipping == 0)
                                        <span style="color:#52c41a; font-weight:700;">₹0.00 <small style="font-size:0.72rem;">(FREE)</small></span>
                                    @else
                                        ₹{{ number_format($shipping, 2) }}
                                    @endif
                                </span>
                            </div>

                            @if($codCharges > 0)
                            <div class="detail-row">
                                <span class="detail-label">COD Charges</span>
                                <span class="detail-value">₹{{ number_format($codCharges, 2) }}</span>
                            </div>
                            @endif

                            <div class="total-row">
                                <span class="total-label">TOTAL</span>
                                <span class="total-amount">₹{{ number_format($total, 2) }}</span>
                            </div>
							
							@php
                                $paymentStatus = $order->payment_status ?? 0;
                            @endphp

                            @if($isPartialCod)
                                {{-- Partial COD: Show amount paid and remaining --}}
                                <div class="detail-row" style="background:#e8f5e9; padding:10px 12px; border-radius:8px; margin-top:12px;">
                                    <span class="detail-label" style="color:#2e7d32; font-weight:600;">Paid (Pre-paid)</span>
                                    <span class="detail-value" style="color:#2e7d32; font-weight:700;">₹{{ number_format($partialCodAmount, 2) }}</span>
                                </div>
                                <div class="detail-row" style="background:#fff3e0; padding:10px 12px; border-radius:8px; margin-top:8px;">
                                    <span class="detail-label" style="color:#e65100; font-weight:600;">Remaining Amount (COD)</span>
                                    <span class="detail-value" style="color:#e65100; font-weight:700;">₹{{ number_format($remainingCodAmount, 2) }}</span>
                                </div>
                                <p style="font-size:12px; color:#666; margin-top:12px; line-height:1.5;">
                                    <svg style="width:14px; height:14px; display:inline-block; vertical-align:middle; margin-right:4px;" viewBox="0 0 24 24" fill="#ff9800">
                                        <path d="M11 7h2v2h-2zm0 4h2v6h-2zm1-9C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/>
                                    </svg>
                                    You've paid <strong>₹{{ number_format($partialCodAmount, 2) }}</strong> in advance. Please pay the remaining <strong>₹{{ number_format($remainingCodAmount, 2) }}</strong> to the delivery person on delivery.
                                </p>
                            @elseif($paymentStatus == 1)
                                {{-- Full Pre-paid --}}
                                <div class="detail-row" style="background:#e8f5e9; padding:10px 12px; border-radius:8px; margin-top:12px;">
                                    <span class="detail-label" style="color:#2e7d32; font-weight:600;">Payment Status</span>
                                    <span class="detail-value" style="color:#2e7d32; font-weight:700;">
                                        <svg style="width:16px; height:16px; display:inline-block; vertical-align:middle; margin-right:4px;" viewBox="0 0 24 24" fill="#2e7d32">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                        </svg>
                                        Paid
                                    </span>
                                </div>
                            @elseif(strtoupper($order->payment_mode) == 'COD')
                                {{-- Traditional COD --}}
                                <div class="detail-row" style="background:#fff3e0; padding:10px 12px; border-radius:8px; margin-top:12px;">
                                    <span class="detail-label" style="color:#e65100; font-weight:600;">Amount to Pay on Delivery</span>
                                    <span class="detail-value" style="color:#e65100; font-weight:700;">₹{{ number_format($total, 2) }}</span>
                                </div>
                                <p style="font-size:12px; color:#666; margin-top:12px; line-height:1.5;">
                                    <svg style="width:14px; height:14px; display:inline-block; vertical-align:middle; margin-right:4px;" viewBox="0 0 24 24" fill="#ff9800">
                                        <path d="M11 7h2v2h-2zm0 4h2v6h-2zm1-9C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/>
                                    </svg>
                                    Please pay <strong>₹{{ number_format($total, 2) }}</strong> to the delivery person when your order arrives.
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
