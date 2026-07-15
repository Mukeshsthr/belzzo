@extends('./include.layout')
@section('content')
 <script>
        Page_id = "Dashboard-Order-Details";
    </script>

    @include('include.dashboard-theme')

        <style>
            .order-details-page .belzzo-dash-hero {
                align-items: flex-start;
                margin-bottom: 22px;
            }

            .order-details-page .belzzo-dash-title {
                font-size: clamp(34px, 4.8vw, 68px);
                line-height: 1.02;
                margin-top: 14px;
                margin-bottom: 10px;
            }

            .order-details-page .belzzo-dash-subtitle {
                max-width: 760px;
            }

            .order-details-page .belzzo-dash-metric {
                min-width: 0;
                width: 300px;
                flex: 0 0 300px;
            }

            .order-details-page .belzzo-dash-grid > aside,
            .order-details-page .belzzo-dash-grid > section {
                min-width: 0;
            }

            .order-details-page .belzzo-dash-grid > aside {
                width: 100%;
            }

            .order-details-page .belzzo-dash-grid > section {
                width: 100%;
            }

            .order-details-page .order-details {
                overflow: hidden;
            }

            .order-details-page .row.mb-sm-4.mb-2 {
                margin-bottom: 1.25rem !important;
            }

            .order-details-page .order-cancel-content {
                min-width: 0;
            }

            .order-details-page .order-cancel-content .title {
                font-size: 28px;
                font-weight: 800;
                line-height: 1.1;
                margin-bottom: 10px !important;
            }

            .order-details-page .content-btn {
                display: flex;
                flex-wrap: wrap;
                gap: 12px;
                margin-bottom: 22px !important;
            }

            .product-box {
                border: 1px solid #c8c8c8;
                border-bottom: 1px solid #c8c8c8 !important;
                padding: 10px;
                border-radius: 10px;
                background: #fff;
            }

            .order-details .order-head .badge,
            .order-details .order-head .badge-success {
                display: inline-flex;
                align-items: center;
                padding: 8px 14px;
                border-radius: 999px;
                font-size: 11px;
                font-weight: 800;
                letter-spacing: 0.16em;
                text-transform: uppercase;
                margin-bottom: 12px;
            }

            .order-details .order-head .badge {
                background: rgba(30, 185, 128, 0.12);
                color: #1eb980;
            }

            .order-details .order-head .badge-success {
                background: rgba(82, 115, 255, 0.12);
                color: #425bd6;
            }

            .order-details .content-btn .btn-outline-danger {
                border-radius: 999px;
                background: #18233d;
                border-color: #18233d;
                color: #fff;
                padding: 14px 22px;
                font-size: 12px;
                font-weight: 800;
                letter-spacing: 0.18em;
                text-transform: uppercase;
            }

            .order-details .widget-timeline,
            .order-details .tracking-wrapper,
            .order-details .tracking-item-content,
            .order-details .tracking-receiver {
                color: #43546f;
            }

            @media (max-width: 1199px) {
                .order-details-page .belzzo-dash-metric {
                    width: 100%;
                    flex: 1 1 auto;
                }
            }

            @media (max-width: 767px) {
                .order-details-page .order-cancel-content .title {
                    font-size: 22px;
                }
            }
        </style>

    <div class="page-content belzzo-dash-shell order-details-page">
        <div class="container belzzo-dash-container">
            <div class="belzzo-dash-hero">
                <div>
                    <span class="belzzo-dash-kicker">Order Support</span>
                    <h1 class="belzzo-dash-title">Order <em>Details</em></h1>
                    <p class="belzzo-dash-subtitle">Track the order journey, item details, and next actions in one premium view.</p>
                </div>

                <div class="belzzo-dash-panel belzzo-dash-metric">
                    <div class="belzzo-dash-eyebrow">Order Number</div>
                    <div class="belzzo-dash-big">#{{ $OrderData->order_no }}</div>
                </div>
            </div>

            <div class="belzzo-dash-grid">
                    <aside>
                        @include('include.dashboard-profile')
                    </aside>
                    <section class="account-wrapper">
                        <div class="belzzo-dash-detail-card order-details">
                            <div class="order-head">
                                <div class="clearfix">
                                    @php
                                        $orderStatusLabel = 'Unknown';
                                        $orderStatusClass = 'neutral';

                                        if ($OrderData->order_status == 1) {
                                            $orderStatusLabel = match ((int) $OrderData->order_activity) {
                                                1 => 'Order Placed',
                                                2 => 'Ready for Shipment',
                                                3 => 'Picked Up',
                                                4 => 'In Transit',
                                                5 => 'Out for Delivery',
                                                6 => 'Delivered',
                                                default => ((int) $OrderData->complete_status === 1) ? 'Delivered' : 'In Progress',
                                            };
                                            $orderStatusClass = 'live';
                                        } elseif ($OrderData->order_status == 2) {
                                            $orderStatusLabel = $OrderData->cancelledStatusLabel();
                                            $orderStatusClass = 'cancelled';
                                        } elseif ($OrderData->order_status == 3) {
                                            $orderStatusLabel = 'Replacement';
                                            $orderStatusClass = 'live';
                                        } elseif ($OrderData->order_status == 4) {
                                            [$orderStatusLabel, $orderStatusClass] = match (true) {
                                                (int) $OrderData->order_activity >= 26 || $OrderData->refund_status == 2 => ['Refund Completed', 'live'],
                                                (int) $OrderData->order_activity >= 25 => ['Refund Initiated', 'live'],
                                                (int) $OrderData->order_activity >= 24 => ['Item Received', 'live'],
                                                (int) $OrderData->order_activity >= 23 => ['Picked Up', 'live'],
                                                (int) $OrderData->order_activity >= 22 => ['Pickup Scheduled', 'live'],
                                                (int) $OrderData->order_activity >= 21 => ['Return Approved', 'live'],
                                                default => ['Return Requested', 'cancelled'],
                                            };
                                        }
                                    @endphp
                                    <div class="belzzo-dash-pill {{ $orderStatusClass }}">{{ $orderStatusLabel }}</div>

                                    <h4 class="mb-0">Order #{{ $OrderData->order_no }}</h4>
                                </div>
                            </div>
                            <div class="row mb-sm-4 mb-2">

                                @foreach ($OrderproductData as $row)
                                    <div class="col-12 mb-3">
                                        @if(!empty($row->accessory_id))
                                            <h6 class="mb-1">Accessory</h6>
                                            <div class="belzzo-dash-product-card">
                                                <div class="order-cancel-box">
                                                    <div class="cancel-media">
                                                        <img src="{{ asset('resources/assets/upload/accessory_img/' . $row->accessory_img) }}"
                                                            alt="Accessory Image">
                                                    </div>
                                                    <div class="order-cancel-content">
                                                        <h5 class="title mb-0">{{ $row->accessory_nm }}</h5>
                                                        <p class="mb-0">Quantity: <strong class="text-black">{{ $row->qty }}</strong></p>
                                                        <span style="background:#fce4ec;color:#e91e8c;padding:2px 8px;border-radius:50px;font-size:11px;font-weight:600;">Accessory</span>
                                                        <h6 class="mb-0">₹ {{ $row->product_price }}</h6>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <h6 class="mb-1">Product Code -: {{ $row->product_cd }}</h6>
                                            <div class="belzzo-dash-product-card">
                                                <a href="{{ config('app.url') }}product-details/{{ $row->slug }}"
                                                    class="order-cancel-box">
                                                    <div class="cancel-media">
                                                        <img src="{{ asset('resources/assets/upload/product_thumbnail_img/' . $row->product_thumbnail_img) }}"
                                                            alt="Product Image">
                                                    </div>
                                                    <div class="order-cancel-content">
                                                        <h5 class="title mb-0">{{ $row->product_nm }}</h5>
                                                        <p class="mb-0">Quantity: <strong class="text-black">{{ $row->qty }}</strong></p>
                                                        <h6 class="mb-0">Color -: {{ $row->color_nm }} | Size -: {{ $row->size }}</h6>
                                                        <h6 class="mb-0">₹ {{ $row->product_price }}</h6>
                                                    </div>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div class="content-btn m-b15">
                                {{-- <a href="#" class="btn btn-outline-secondary m-b15 me-xl-3 me-2 btnhover20">Request
                                    Confirmation</a> --}}
                                @if ($OrderData->complete_status == 0 && $OrderData->order_status == 1 && (int) $OrderData->order_activity < 5)
                                    <a href="{{ config('app.url') }}dashboard/cancellation-request/{{ base64_encode($OrderData->order_id) }}"
                                        class="btn btn-outline-danger m-b15 btnhover20">Cancel Order</a>
                                @endif

                                {{-- Return allowed only within return policy days from delivery date --}}
                                @if (!empty($canReturn))
                                    <a href="{{ config('app.url') }}dashboard/return-request-detail/{{ base64_encode(1) }}/{{ base64_encode($OrderData->order_id) }}"
                                        class="btn btn-outline-danger m-b15 btnhover20">Return & Refund</a>
                                @elseif (!empty($isDelivered) && empty($OrderData->return_id) && !$alreadyReplaced && !empty($returnDeadline))
                                    <span class="d-inline-block m-b15 text-muted" style="font-size:13px;">
                                        Return window closed ({{ $returnPolicyDays ?? 7 }} days from delivery).
                                    </span>
                                @endif

                            </div>
                            <div class="clearfix">
                                <div class="dz-tabs style-3">
                                    <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                        <button class="nav-link active" id="nav-order-history-tab" data-bs-toggle="tab"
                                            data-bs-target="#nav-order-history" role="tab"
                                            aria-controls="nav-order-history" aria-selected="true">Order History</button>
                                        <button class="nav-link" id="nav-Item-tab" data-bs-toggle="tab"
                                            data-bs-target="#nav-Item" role="tab" aria-controls="nav-Item"
                                            aria-selected="false">Item Details</button>
                                        @if ((int) $OrderData->order_status !== 2)
                                            <button class="nav-link" id="nav-invoice-tab" data-bs-toggle="tab"
                                                data-bs-target="#nav-invoice" role="tab" aria-controls="nav-invoice"
                                                aria-selected="false">Invoice</button>
                                        @endif
                                        {{-- <button class="nav-link" id="nav-courier-tab" data-bs-toggle="tab"
                                            data-bs-target="#nav-courier" role="tab" aria-controls="nav-courier"
                                            aria-selected="false">Courier</button> --}}

                                        @if ($OrderData->order_status == 1 || $OrderData->order_status == 3)
                                            @if ($OrderData->order_activity == 18 || $OrderData->order_activity == 5)
                                                <button class="nav-link" id="nav-receiver-tab" data-bs-toggle="tab"
                                                    data-bs-target="#nav-receiver" role="tab"
                                                    aria-controls="nav-receiver" aria-selected="false">Receiver</button>
                                            @endif
                                        @endif

                                    </div>
                                </div>
                                <div class="tab-content" id="nav-tabContent">
                                    <div class="tab-pane fade show active" id="nav-order-history" role="tabpanel"
                                        aria-labelledby="nav-order-history-tab" tabindex="0">
                                        <div class="widget-timeline style-1">
                                    
                                        @if($OrderData->order_status == 1 || $OrderData->order_status == 2)
                                            @if($OrderData->order_status == 1)
                                                @php
                                                    $deliveredDate = null;
                                                    if (!empty($statusTime[5])) {
                                                        try {
                                                            $deliveredDate = \Carbon\Carbon::parse($statusTime[5])->format('d M Y');
                                                        } catch (\Exception $e) {
                                                            $deliveredDate = $statusTime[5];
                                                        }
                                                    }
                                                    
                                                    if (empty($deliveredDate) && isset($OrderData) && $OrderData->complete_status == 1 && !empty($PromisedDeliveryDate)) {
                                                        try {
                                                            $deliveredDate = \Carbon\Carbon::parse($PromisedDeliveryDate)->format('d M Y');
                                                        } catch (\Exception $e) {
                                                            $deliveredDate = $PromisedDeliveryDate;
                                                        }
                                                    }
                                                @endphp

                                                @if (!empty($deliveredDate))
                                                    <h3 style="background: #eee;padding: 16px;text-align: center;font-size: 17px; color:green;">
                                                        Your order was delivered on {{ $deliveredDate }}
                                                    </h3>
                                                @else
                                                    @if(!empty($PromisedDeliveryDate))
                                                        <h3 style="background: #eee;padding: 16px;text-align: center;font-size: 17px;">
                                                            Estimated delivery date is 
                                                            {{ !empty($PromisedDeliveryDate) ? \Carbon\Carbon::parse($PromisedDeliveryDate)->format('d M Y') : '---' }}.
                                                            Our delivery partner will contact you before delivery.
                                                        </h3>
                                                     @endif
                                                @endif
                                            @endif

                                            <ul class="timeline">
                                                @foreach ($timelineSteps as $index => $step)
                                                    @php
                                                        $isCompleted = $index < $currentStepIndex;
                                                        $isCurrent   = $index === $currentStepIndex;

                                                        // Per-step raw values
                                                        $rawTime = $statusTime[$index] ?? null;
                                                        $loc = $locations[$index] ?? null;

                                                        // Show timestamp when step is completed OR current
                                                        if (($isCompleted || $isCurrent) && !empty($rawTime)) {
                                                            try {
                                                                $timestamp = \Carbon\Carbon::parse($rawTime)->format('D, M d h:i A');
                                                            } catch (\Exception $e) {
                                                                $timestamp = $rawTime;
                                                            }
                                                        } else {
                                                            $timestamp = '---';
                                                        }

                                                        // --- Refund detection (view-only) ---
                                                        $refundDetected = false;
                                                        $refundFully = false;
                                                        $refundCreatedRaw = null;
                                                        $refundUpi = null;

                                                        if (isset($refundInfo)) {
                                                            // normalize object/array
                                                            $r = is_array($refundInfo) ? $refundInfo : (array) $refundInfo;

                                                            // If this looks like a payment object (contains amount_refunded/refund_status)
                                                            if (isset($r['amount_refunded']) || isset($r['refund_status'])) {
                                                                $refundDetected = ($r['amount_refunded'] ?? 0) > 0 || !empty($r['refund_status']);
                                                                $refundCreatedRaw = $r['created_at'] ?? null;
                                                                $refundUpi = $r['upi'] ?? null;
                                                                $refundFully = (isset($r['refund_status']) && strtolower($r['refund_status']) === 'full') || (isset($r['amount_refunded'],$r['amount']) && $r['amount_refunded'] >= $r['amount']) || (isset($r['status']) && strtolower($r['status']) === 'refunded');
                                                            } else {
                                                                // fallback: treat as refund object
                                                                $refundDetected = true;
                                                                $refundCreatedRaw = $r['created_at'] ?? $r['created_at'] ?? null;
                                                                $refundUpi = $r['upi'] ?? null;
                                                                $refundFully = in_array(strtolower($r['status'] ?? ''), ['processed','success','completed','succeeded','refunded','processed_manual']);
                                                            }
                                                        }
                                                    @endphp
                                            
                                                    <li>
                                                        @php
                                                            // Default badge class
                                                            $badgeClass = $isCompleted ? 'success' : ($isCurrent ? 'primary' : '');

                                                            // If this is a refund-related step, override based on refund detection
                                                            $isRefundStep = stripos($step, 'refund') !== false;
                                                            if ($isRefundStep && isset($refundInfo) && $refundDetected) {
                                                                // 'Refund Processing' should be green once refund is detected
                                                                if (stripos($step, 'processing') !== false) {
                                                                    $badgeClass = 'success';
                                                                }

                                                                // 'Refund Completed' green only when fully refunded
                                                                if (stripos($step, 'completed') !== false && $refundFully) {
                                                                    $badgeClass = 'success';
                                                                }
                                                            }

                                                            // Mark 'Order Cancelled' green after refund is fully completed
                                                            if (stripos($step, 'order cancelled') !== false && isset($refundInfo) && $refundFully) {
                                                                $badgeClass = 'success';
                                                            }
                                                        @endphp

                                                        <div class="timeline-badge {{ $badgeClass }}">
                                                        </div>
                                            
                                                        <div class="timeline-box">
                                                            <a class="timeline-panel" href="javascript:void(0);">
                                                                <h6 class="mb-0">{{ $step }}</h6>
                                            
                                                                    @php
                                                                        // Recompute refund step timestamp display using variables computed above
                                                                        $isRefundStep = stripos($step, 'refund') !== false;
                                                                        $refundDateDisplay = null;
                                                                        $expectedDepositSimple = null;

                                                                        if ($isRefundStep && isset($refundInfo) && $refundDetected && !empty($refundCreatedRaw) && $isCompleted) {
                                                                            $raw = $refundCreatedRaw;
                                                                            if (is_numeric($raw)) {
                                                                                $refundDateDisplay = \Carbon\Carbon::createFromTimestamp($raw)->format('D, M d, Y h:i A');
                                                                                $expectedDepositSimple = \Carbon\Carbon::createFromTimestamp($raw)->addDays(2)->format('d M Y');
                                                                            } elseif (!empty($raw)) {
                                                                                try {
                                                                                    $refundDateDisplay = \Carbon\Carbon::parse($raw)->format('D, M d, Y h:i A');
                                                                                    $expectedDepositSimple = \Carbon\Carbon::parse($raw)->addDays(2)->format('d M Y');
                                                                                } catch (\Exception $e) {
                                                                                    $refundDateDisplay = null;
                                                                                    $expectedDepositSimple = null;
                                                                                }
                                                                            }
                                                                        }

                                                                        // Fallback: try to read refund created date from DB-stored JSON `refund_response_data`
                                                                        if (empty($expectedDepositSimple) && !empty($OrderData->refund_response_data)) {
                                                                            try {
                                                                                // refund_response_data is already cast as array in model
                                                                                $dbJson = is_array($OrderData->refund_response_data) 
                                                                                    ? $OrderData->refund_response_data 
                                                                                    : json_decode($OrderData->refund_response_data, true);
                                                                                $candidate = null;

                                                                                if (is_array($dbJson)) {
                                                                                    if (!empty($dbJson['created_at'])) {
                                                                                        $candidate = $dbJson['created_at'];
                                                                                    } elseif (!empty($dbJson['refunds']) && is_array($dbJson['refunds'])) {
                                                                                        $first = reset($dbJson['refunds']);
                                                                                        $candidate = $first['created_at'] ?? $first['created_at'] ?? null;
                                                                                    } elseif (!empty($dbJson[0]['created_at'])) {
                                                                                        $candidate = $dbJson[0]['created_at'];
                                                                                    }
                                                                                }

                                                                                if (!empty($candidate)) {
                                                                                    if (is_numeric($candidate)) {
                                                                                        $expectedDepositSimple = \Carbon\Carbon::createFromTimestamp($candidate)->addDays(2)->format('d M Y');
                                                                                    } else {
                                                                                        $expectedDepositSimple = \Carbon\Carbon::parse($candidate)->addDays(2)->format('d M Y');
                                                                                    }
                                                                                }
                                                                            } catch (\Exception $e) {
                                                                                // ignore and keep existing fallback
                                                                            }
                                                                        }
                                                                    @endphp

                                                                    <span>
                                                                        @if($isRefundStep && $refundDateDisplay && $isCompleted)
                                                                            Issued on {{ $refundDateDisplay }}
                                                                        @else
                                                                            {{ $timestamp }}
                                                                        @endif
                                                                    </span>

                                                                    @if ($isRefundStep && !empty($refundUpi))
                                                                        @php
                                                                            $u = is_array($refundUpi) ? $refundUpi : (array) $refundUpi;
                                                                        @endphp
                                                                        <div class="text-muted mt-1">
                                                                            <small style="color: #6c757d; font-weight: 600; display:block;">Payment Method: {{ $u['payer_account_type'] ?? ($refundInfo->method ?? '') }} @if(!empty($u['vpa'])) — VPA: {{ $u['vpa'] }} @endif</small>
                                                                        </div>
                                                                        @php
                                                                            // Show expected receiving/deposit date: approximate +2 days from refund created
                                                                            if (!empty($refundCreatedRaw) && is_numeric($refundCreatedRaw)) {
                                                                                $depositDate = \Carbon\Carbon::createFromTimestamp($refundCreatedRaw)->addDays(2)->format('D, M d, Y h:i A');
                                                                            } elseif (!empty($refundCreatedRaw)) {
                                                                                try {
                                                                                    $depositDate = \Carbon\Carbon::parse($refundCreatedRaw)->addDays(2)->format('D, M d, Y h:i A');
                                                                                } catch (\Exception $e) {
                                                                                    $depositDate = null;
                                                                                }
                                                                            } else {
                                                                                $depositDate = null;
                                                                            }
                                                                        @endphp

                                                                        @if(!empty($depositDate))
                                                                            <div class="text-muted mt-1">
                                                                                <small style="color: #6c757d; font-weight: 500; display:block;">To be deposited by: {{ $depositDate }}</small>
                                                                            </div>
                                                                        @endif
                                                                    @endif

                                                                {{-- Location for completed steps only --}}
                                                                @if ($isCompleted && !empty($loc))
                                                                    <div class="text-muted mt-1">
                                                                        <small style="color: #afa69a;font-weight: 500;">
                                                                            <i class="fas fa-map-marker-alt"></i>
                                                                            {{ $loc }}
                                                                        </small>
                                                                    </div>
                                                                @endif

                                                                @php
                                                                    $isRefundProcessingStep = stripos($step, 'processing') !== false;
                                                                    $isRefundCompletedStep = stripos($step, 'completed') !== false;
                                                                    $isOrderCancelledStep = stripos($step, 'order cancelled') !== false;
                                                                @endphp

                                                                @if($isRefundStep && isset($refundInfo))
                                                                    @php
                                                                        $r = is_array($refundInfo) ? $refundInfo : (array) $refundInfo;
                                                                        $displayRefundId = $r['id'] ?? $r['refund_id'] ?? null;
                                                                        $displayRefundStatus = $r['status'] ?? $r['refund_status'] ?? $refundStatus ?? null;
                                                                    @endphp

                                                                    {{-- Refund Processing: show only Issued on (handled above) and UPI/deposit info; skip ID/status line --}}
                                                                    @if($isRefundProcessingStep)
                                                                        {{-- nothing extra here; Issued on is already displayed above --}}

                                                                    {{-- Refund Completed: friendly message about credit timeline --}}
                                                                    @elseif($isRefundCompletedStep)
                                                                        <div class="text-muted mt-1">
                                                                            <small style="color: #6c757d; font-weight: 600; display:block;">Refund will be credited to your original payment method within 5-6 working days.</small>
                                                                            @if(!empty($expectedDepositSimple))
                                                                                <small style="color: #6c757d; font-weight: 600; display:block;">Expected deposit by: {{ $expectedDepositSimple }}</small>
                                                                            @endif
                                                                        </div>

                                                                    {{-- Fallback: show refund id/status when applicable for other refund-related steps --}}
                                                                    @else
                                                                        <div class="text-muted mt-1">
                                                                            <small style="color: #6c757d; font-weight: 600; display:block;">
                                                                                @if($displayRefundId)
                                                                                    Refund ID: {{ $displayRefundId }} —
                                                                                @else
                                                                                    Payment ID: {{ (($r['entity'] ?? '') === 'payment') ? ($r['id'] ?? '') : ($OrderData->razorpay_payment_id ?? '') }} —
                                                                                @endif
                                                                                Status: {{ ucfirst($displayRefundStatus ?? 'Unknown') }}
                                                                            </small>
                                                                        </div>
                                                                    @endif
                                                                @endif

                                                                {{-- Order Cancelled: show cancel date/time if available --}}
                                                                @if($isOrderCancelledStep && $isCompleted)
                                                                    @php
                                                                        $cancelDisplayRaw = $statusTime[3] ?? $statusTime[0] ?? $OrderData->cancel_date ?? null;
                                                                        $cancelDisplay = null;
                                                                        if (!empty($cancelDisplayRaw)) {
                                                                            try {
                                                                                // if stored as date only, try to parse
                                                                                if (is_numeric($cancelDisplayRaw)) {
                                                                                    $cancelDisplay = \Carbon\Carbon::createFromTimestamp($cancelDisplayRaw)->format('D, M d, Y h:i A');
                                                                                } else {
                                                                                    $cancelDisplay = \Carbon\Carbon::parse($cancelDisplayRaw)->format('D, M d, Y h:i A');
                                                                                }
                                                                            } catch (\Exception $e) {
                                                                                $cancelDisplay = $cancelDisplayRaw;
                                                                            }
                                                                        }
                                                                    @endphp
                                                                    @if(!empty($cancelDisplay))
                                                                        <div class="text-muted mt-1">
                                                                            <small style="color: #6c757d; font-weight: 600; display:block;">Order cancelled on {{ $cancelDisplay }}</small>
                                                                        </div>
                                                                    @endif
                                                                @endif

                                                                @if($isRefundStep && empty($refundDetected) && !empty($razorpayError))
                                                                    <div class="text-muted mt-1">
                                                                        <small style="color: #d9534f; font-weight: 600; display:block;">Razorpay: {{ $razorpayError }}</small>
                                                                    </div>
                                                                @endif
                                            
                                                            </a>
                                                        </div>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @elseif($OrderData->order_status == 2)
                                            <h3 style="background: red;padding: 16px;text-align: center;font-size: 17px;color:#fff">
                                                Order Cancel
                                            </h3>
                                        @elseif($OrderData->order_status == 3)
                                            {{-- ══ REPLACEMENT STEP TRACKER (same design as normal order) ══ --}}
                                            @php
                                                $rAct = (int) $OrderData->order_activity;
                                                $hasNewOrd = !empty($replacementNewOrder);

                                                $replDone = [
                                                    0 => $rAct >= 11,  // Request
                                                    1 => $rAct >= 12,  // Approved
                                                    2 => $rAct >= 13,  // Return Pickup scheduled
                                                    3 => $rAct >= 14,  // Picked Up by courier
                                                    4 => $rAct >= 15,  // Received at warehouse
                                                    5 => $rAct >= 17,  // Dispatched
                                                    6 => $rAct >= 18,  // Delivered
                                                ];
                                                $replCurrent = 0;
                                                foreach ($replDone as $si => $d) { if ($d) $replCurrent = $si + 1; }

                                                $replTimes2 = [
                                                    0 => $orderActivities[11]->datetime ?? $OrderData->replace_date ?? null,
                                                    1 => $orderActivities[12]->datetime ?? null,
                                                    2 => $orderActivities[13]->datetime ?? null,
                                                    3 => $orderActivities[14]->datetime ?? null,
                                                    4 => $orderActivities[15]->datetime ?? null,
                                                    5 => $orderActivities[17]->datetime ?? null,
                                                    6 => $orderActivities[18]->datetime ?? null,
                                                ];

                                                $replLabels2 = ['Request', 'Approved', 'Return Pickup', 'Picked Up', 'Received', 'Dispatched', 'Delivered'];
                                                $replNewAwb2 = $hasNewOrd ? ($replacementNewOrder->awb_no ?? null) : null;
                                                $replEdd2 = $hasNewOrd ? ($replacementNewOrder->edd ?? null) : null;
                                            @endphp

                                            @if ($hasNewOrd)
                                                <p class="text-muted mb-3" style="font-size:13px">New Order: <strong>{{ $replacementNewOrder->order_no }}</strong></p>
                                            @endif

                                            <ul class="timeline">
                                                @foreach ($replLabels2 as $si => $slabel)
                                                    @php
                                                        $sDone = $replDone[$si] ?? false;
                                                        $sCurr = ($si + 1) === $replCurrent && !$sDone;
                                                        $sRaw  = $replTimes2[$si] ?? null;
                                                        try { $sTs = $sRaw ? \Carbon\Carbon::parse($sRaw)->format('D, M d h:i A') : '---'; }
                                                        catch(\Exception $e) { $sTs = $sRaw ?? '---'; }
                                                        $sBadgeClass = $sDone ? 'success' : ($sCurr ? 'primary' : '');
                                                    @endphp
                                                    <li>
                                                        <div class="timeline-badge {{ $sBadgeClass }}"></div>
                                                        <div class="timeline-box">
                                                            <a class="timeline-panel" href="javascript:void(0);">
                                                                <h6 class="mb-0">{{ $slabel }}</h6>
                                                                <span>{{ ($sDone || $sCurr) ? $sTs : '---' }}</span>
                                                                @if ($si === 5 && $sDone)
                                                                    @if (!empty($replNewAwb2))
                                                                        <div class="text-muted mt-1">
                                                                            <small style="color:#6c757d;font-weight:600;display:block;">AWB: {{ $replNewAwb2 }}</small>
                                                                        </div>
                                                                    @endif
                                                                    @if (!empty($replEdd2))
                                                                        <div class="text-muted mt-1">
                                                                            <small style="color:#6c757d;font-weight:600;display:block;">Estimated delivery by: {{ \Carbon\Carbon::parse($replEdd2)->format('d M Y') }}</small>
                                                                        </div>
                                                                    @endif
                                                                @endif
                                                                @if ($si === 6 && $sDone)
                                                                    <div class="text-muted mt-1">
                                                                        <small style="color:#1eb980;font-weight:600;display:block;">Replacement delivered successfully.</small>
                                                                    </div>
                                                                @endif
                                                            </a>
                                                        </div>
                                                    </li>
                                                @endforeach
                                            </ul>

                                        @elseif($OrderData->order_status == 4)
                                            {{-- ══ RETURN & REFUND STEP TRACKER ══ --}}
                                            @php
                                                $retAct = (int) $OrderData->order_activity;

                                                // 5-step tracker: activities 19/21/23/24/25
                                                // Step 2 (Picked Up) goes green only after courier confirms pickup (activity 23),
                                                // not when pickup is merely scheduled (activity 22).
                                                $retDone = [
                                                    0 => $retAct >= 19,   // Return Request submitted
                                                    1 => $retAct >= 21,   // Approved by admin
                                                    2 => $retAct >= 23,   // Picked Up from customer
                                                    3 => $retAct >= 24,   // Refund Initiated (warehouse received)
                                                    4 => $retAct >= 25 || ($OrderData->refund_status ?? 0) == 2,  // Refund Completed
                                                ];
                                                $retCurrent = 0;
                                                foreach ($retDone as $ri => $d) { if ($d) $retCurrent = $ri + 1; }

                                                $retTimes2 = [
                                                    0 => $orderActivities[19]->datetime ?? $OrderData->return_date ?? null,
                                                    1 => $orderActivities[21]->datetime ?? null,
                                                    // Only show pickup time when courier has actually scanned (activity 23)
                                                    2 => $orderActivities[23]->datetime ?? null,
                                                    3 => $orderActivities[24]->datetime ?? null,
                                                    4 => $orderActivities[25]->datetime ?? null,
                                                ];

                                                $retLabels2 = ['Return Request', 'Approved', 'Picked Up', 'Refund Initiated', 'Refund Completed'];

                                                // When pickup scheduled but not yet confirmed by courier, surface the scheduled date
                                                $retPickupScheduledAt2 = !empty($orderActivities[22]->datetime)
                                                    ? \Carbon\Carbon::parse($orderActivities[22]->datetime)->format('D, M d h:i A')
                                                    : null;

                                                // Refund info for display
                                                $retRefundAmt  = null;
                                                $retRefundDate2 = null;
                                                $retExpected2  = null;
                                                if (!empty($orderRefundInfo)) {
                                                    $rawCr2  = $orderRefundInfo->created_at ?? null;
                                                    $rawAmt2 = $orderRefundInfo->amount ?? null;
                                                    if ($rawAmt2) $retRefundAmt = '₹' . number_format($rawAmt2 / 100, 2);
                                                    if ($rawCr2) {
                                                        try {
                                                            $rC2 = is_numeric($rawCr2)
                                                                ? \Carbon\Carbon::createFromTimestamp($rawCr2)
                                                                : \Carbon\Carbon::parse($rawCr2);
                                                            $retRefundDate2 = $rC2->format('d M Y, h:i A');
                                                            $retExpected2   = $rC2->copy()->addDays(5)->format('d M Y');
                                                        } catch(\Exception $e) {}
                                                    }
                                                }
                                            @endphp

                                            @if (!empty($OrderData->return_id))
                                                <p class="text-muted mb-3" style="font-size:13px">Return ID: <strong>{{ $OrderData->return_id }}</strong></p>
                                            @endif

                                            <ul class="timeline">
                                                @foreach ($retLabels2 as $ri => $rlabel)
                                                    @php
                                                        $rDone = $retDone[$ri] ?? false;
                                                        $rCurr = ($ri + 1) === $retCurrent && !$rDone;
                                                        $rRaw  = $retTimes2[$ri] ?? null;
                                                        try { $rTs = $rRaw ? \Carbon\Carbon::parse($rRaw)->format('D, M d h:i A') : '---'; }
                                                        catch(\Exception $e) { $rTs = $rRaw ?? '---'; }
                                                        $rBadgeClass = $rDone ? 'success' : ($rCurr ? 'primary' : '');
                                                    @endphp
                                                    <li>
                                                        <div class="timeline-badge {{ $rBadgeClass }}"></div>
                                                        <div class="timeline-box">
                                                            <a class="timeline-panel" href="javascript:void(0);">
                                                                <h6 class="mb-0">{{ $rlabel }}</h6>
                                                                @if ($ri === 2 && $rCurr && !$rDone)
                                                                    {{-- Pickup scheduled but courier hasn't scanned yet --}}
                                                                    @if ($retPickupScheduledAt2)
                                                                        <span style="color:#6c757d">Scheduled on {{ $retPickupScheduledAt2 }}</span>
                                                                    @endif
                                                                    <div class="mt-1"><small style="color:#e67e22;font-weight:600;">⏳ Our delivery partner will pick up your return item soon. Please keep the package ready.</small></div>
                                                                @elseif ($ri === 2 && $rDone && $rTs === '---')
                                                                    {{-- Picked Up: done but no scan timestamp recorded --}}
                                                                    <span style="color:#1eb980;font-weight:600;">Picked up by courier</span>
                                                                @elseif ($rDone && $rTs === '---')
                                                                    {{-- Any done step with no timestamp --}}
                                                                    <span style="color:#1eb980;font-weight:600;">Completed</span>
                                                                @else
                                                                    <span>{{ ($rDone || $rCurr) ? $rTs : '---' }}</span>
                                                                @endif
                                                                @if ($ri === 3 && $rDone)
                                                                    @if (!empty($retRefundAmt))
                                                                        <div class="text-muted mt-1">
                                                                            <small style="color:#6c757d;font-weight:600;display:block;">Refund Amount: {{ $retRefundAmt }}</small>
                                                                        </div>
                                                                    @endif
                                                                    @if (!empty($retRefundDate2))
                                                                        <div class="text-muted mt-1">
                                                                            <small style="color:#6c757d;font-weight:600;display:block;">Initiated on: {{ $retRefundDate2 }}</small>
                                                                        </div>
                                                                    @endif
                                                                    @if (!empty($retExpected2))
                                                                        <div class="text-muted mt-1">
                                                                            <small style="color:#e67e22;font-weight:600;display:block;">Expected credit by: {{ $retExpected2 }}</small>
                                                                        </div>
                                                                    @endif
                                                                @endif
                                                                @if ($ri === 4 && $rDone)
                                                                    <div class="text-muted mt-1">
                                                                        <small style="color:#6c757d;font-weight:600;display:block;">Refund will be credited to your original payment method within 5-6 working days.</small>
                                                                    </div>
                                                                @endif
                                                            </a>
                                                        </div>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif


        
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="nav-Item" role="tabpanel" aria-labelledby="nav-Item-tab"
                                        tabindex="0">
                                        <h5>Item Details</h5>
                                        <div class="row tracking-item">
                                            @foreach ($OrderproductData as $row)
                                                <div class="col-12 mb-3">
                                                    <div class="order-cancel-card">
                                                        @if(!empty($row->accessory_id))
                                                            <div class="order-cancel-box">
                                                                <div class="cancel-media">
                                                                    <img src="{{ asset('resources/assets/upload/accessory_img/' . $row->accessory_img) }}" alt="">
                                                                </div>
                                                                <div class="order-cancel-content">
                                                                    <h5 class="title mb-0">{{ $row->accessory_nm }}</h5>
                                                                    <p class="mb-0">Quantity: <strong class="text-black">{{ $row->qty }}</strong></p>
                                                                    <span style="background:#fce4ec;color:#e91e8c;padding:2px 8px;border-radius:50px;font-size:11px;font-weight:600;">Accessory</span>
                                                                    <h6 class="mb-0">₹ {{ $row->product_price }}</h6>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <a href="{{ config('app.url') }}product-details/{{ $row->slug }}"
                                                                class="order-cancel-box">
                                                                <div class="cancel-media">
                                                                    <img src="{{ asset('resources/assets/upload/product_thumbnail_img/' . $row->product_thumbnail_img) }}" alt="">
                                                                </div>
                                                                <div class="order-cancel-content">
                                                                    <h5 class="title mb-0">{{ $row->product_nm }}</h5>
                                                                    <p class="mb-0">Quantity: <strong class="text-black">{{ $row->qty }}</strong></p>
                                                                    <h6 class="mb-0">Color -: {{ $row->color_nm }} | Size -: {{ $row->size }}</h6>
                                                                    <h6 class="mb-0">₹ {{ $row->product_price }}</h6>
                                                                </div>
                                                            </a>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        @php
                                            $itemInv = $invoiceData ?? [];
                                            $itemIsSameState = !empty($itemInv['is_same_state']);
                                        @endphp
                                        <div class="tracking-item-content">
                                            <span>Total Price</span>
                                            <h6>+ ₹ {{ number_format((float) ($itemInv['product_total'] ?? $OrderData->total_amount), 2) }}</h6>
                                        </div>
                                        @if(($itemInv['discount_amount'] ?? $OrderData->discount_amount) > 0)
                                            <div class="tracking-item-content">
                                                <span class="text-success">
                                                    Discount
                                                    @if(!empty($itemInv['coupon_code']))
                                                        ({{ $itemInv['coupon_code'] }})
                                                    @endif
                                                </span>
                                                <h6 class="text-success">- ₹ {{ number_format((float) ($itemInv['discount_amount'] ?? $OrderData->discount_amount), 2) }}</h6>
                                            </div>
                                        @endif
                                        <div class="tracking-item-content">
                                            <span>Taxable Value</span>
                                            <h6>₹ {{ number_format((float) ($itemInv['taxable_amount'] ?? $OrderData->taxable_amount ?? 0), 2) }}</h6>
                                        </div>
                                        @if($itemIsSameState)
                                            <div class="tracking-item-content">
                                                <span>CGST ({{ number_format((float) ($itemInv['cgst_percentage'] ?? 0), 1) }}%)</span>
                                                <h6>₹ {{ number_format((float) ($itemInv['cgst_amount'] ?? $OrderData->cgst_amount ?? 0), 2) }}</h6>
                                            </div>
                                            <div class="tracking-item-content">
                                                <span>SGST ({{ number_format((float) ($itemInv['sgst_percentage'] ?? 0), 1) }}%)</span>
                                                <h6>₹ {{ number_format((float) ($itemInv['sgst_amount'] ?? $OrderData->sgst_amount ?? 0), 2) }}</h6>
                                            </div>
                                        @else
                                            <div class="tracking-item-content">
                                                <span>IGST ({{ number_format((float) ($itemInv['igst_percentage'] ?? $itemInv['gst_percentage'] ?? 0), 1) }}%)</span>
                                                <h6>₹ {{ number_format((float) ($itemInv['igst_amount'] ?? $OrderData->igst_amount ?? 0), 2) }}</h6>
                                            </div>
                                        @endif
                                        <div class="tracking-item-content">
                                            <span>Total GST <small style="color:#94a5c5;">(Added to total)</small></span>
                                            <h6>₹ {{ number_format((float) ($itemInv['gst_amount'] ?? $OrderData->gst_amount ?? 0), 2) }}</h6>
                                        </div>
                                        <div class="tracking-item-content">
                                            <span>Shipping Charges</span>
                                            <h6>+ ₹ {{ number_format((float) ($itemInv['delivery_charges'] ?? $OrderData->delivery_charges ?? 0), 2) }}</h6>
                                        </div>
                                        @if(($itemInv['cod_charges'] ?? $OrderData->cod_charges ?? 0) > 0)
                                            <div class="tracking-item-content">
                                                <span>COD Charges</span>
                                                <h6>+ ₹ {{ number_format((float) ($itemInv['cod_charges'] ?? $OrderData->cod_charges), 2) }}</h6>
                                            </div>
                                        @endif
                                        <div class="tracking-item-content border-top border-light pt-2 mt-2">
                                            <span><strong>Order Total</strong></span>
                                            <h6><strong>₹ {{ number_format((float) ($itemInv['grand_total'] ?? $OrderData->final_amount), 2) }}</strong></h6>
                                        </div>
                                        <div class="tracking-item-content" style="font-size:12px;color:#6c757d;">
                                            <span>Payment Mode</span>
                                            <h6 style="font-size:13px;">{{ $OrderData->payment_mode ?? '-' }}</h6>
                                        </div>
                                    </div>
                                    {{-- <div class="tab-pane fade" id="nav-courier" role="tabpanel"
                                        aria-labelledby="nav-courier-tab" tabindex="0">
                                        <p>Commyolk Suspendisse et justo. Praesent mattis augue Aliquam ornare hendrerit
                                            augue Cras tellus In pulvinar lectus a est Curabitur eget orci Cras laoreet.
                                            Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Suspendisse et justo.
                                            Praesent mattis commyolk augue aliquam ornare.</p>
                                    </div> --}}
                                    @if ((int) $OrderData->order_status !== 2)
                                    <div class="tab-pane fade" id="nav-invoice" role="tabpanel"
                                        aria-labelledby="nav-invoice-tab" tabindex="0">
                                        <style>
                                            .invoice-mobile-panel {
                                                display: none;
                                                background: #f9e8ef;
                                                border: 1px solid #e8b8c8;
                                                border-radius: 12px;
                                                padding: 20px 16px;
                                                text-align: center;
                                                margin-bottom: 16px;
                                            }

                                            .invoice-mobile-panel .invoice-mobile-icon {
                                                font-size: 36px;
                                                color: #c9225f;
                                                margin-bottom: 10px;
                                            }

                                            .invoice-mobile-panel h6 {
                                                color: #c9225f;
                                                font-weight: 700;
                                                margin-bottom: 8px;
                                            }

                                            .invoice-mobile-panel p {
                                                color: #444;
                                                font-size: 13px;
                                                line-height: 1.5;
                                                margin-bottom: 16px;
                                            }

                                            .invoice-desktop-panel {
                                                display: block;
                                            }

                                            @media (max-width: 767.98px) {
                                                .invoice-mobile-panel {
                                                    display: block;
                                                }

                                                .invoice-desktop-panel {
                                                    display: none !important;
                                                }
                                            }
                                        </style>

                                        <div class="invoice-mobile-panel">
                                            <div class="invoice-mobile-icon">&#128196;</div>
                                            <h6>Invoice Ready</h6>
                                            <p>
                                                Invoice preview is not available on mobile view.
                                                Tap the button below to print or save your tax invoice as PDF.
                                            </p>
                                            @include('invoices.partials.invoice-toolbar', [
                                                'printTargetId' => 'invoicePrintArea',
                                                'centered' => true,
                                            ])
                                            <p style="font-size:11px;color:#777;margin:0;">
                                                Tip: In the print dialog, turn off <strong>Headers and footers</strong> for a clean invoice.
                                            </p>
                                        </div>

                                        <div class="invoice-desktop-panel">
                                            @include('invoices.partials.invoice-toolbar', [
                                                'printTargetId' => 'invoicePrintArea',
                                            ])
                                            <div class="belzzo-invoice-panel"
                                                style="background:#e8e8e8;border-radius:12px;padding:20px;overflow-x:auto;display:flex;justify-content:center;">
                                                @include('invoices.partials.tax-invoice-web', ['invoice' => $invoiceData])
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="tab-pane fade" id="nav-receiver" role="tabpanel"
                                        aria-labelledby="nav-receiver-tab" tabindex="0">
                                        <h5 class="text-success mb-4">Thank you Your order has been received</h5>
                                        <ul class="tracking-receiver">
                                            <li>Order Number : <strong>#{{ $OrderData->order_no }}</strong></li>
                                            <li>Order Date : <strong>{{ $OrderData->order_date }}</strong></li>
                                            <li>Total : <strong>{{ $OrderData->final_amount }}</strong></li>
                                            <li>Payment Methods : <strong>{{ $OrderData->payment_mode }}</strong></li>
                                        </ul>
                                    </div>  
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
    </div>
@endsection
