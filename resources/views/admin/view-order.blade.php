@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "{{ $page_id }}";
    </script>
    <style>
        .progressbar {
            counter-reset: step;
            margin: 0;
            padding: 0;
        }

        .progressbar .step {
            position: relative;
            text-align: center;
            flex: 1;
            color: #6c757d;
            font-weight: 500;
            font-size: 14px;
        }

        .progressbar .step small {
            display: block;
            font-size: 11px;
            color: #6c757d;
            margin-top: 5px;
            line-height: 1.4;
        }

        .progressbar .step::before {
            content: counter(step);
            counter-increment: step;
            width: 28px;
            height: 28px;
            border: 2px solid #dee2e6;
            display: block;
            margin: 0 auto 10px;
            border-radius: 50%;
            line-height: 24px;
            background-color: #fff;
            color: #6c757d;
            font-weight: bold;
        }

        .progressbar .step::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 4px;
            background-color: #dee2e6;
            top: 14px;
            left: -50%;
            z-index: -5;
            /* sits just below the circles but above the background */
        }

        .progressbar .step:first-child::after {
            content: none;
        }

        .progressbar .step.completed::before {
            border-color: #28a745;
            background-color: #28a745;
            color: #fff;
        }

        .progressbar .step.completed::after {
            background-color: #28a745;
        }

        .progressbar .step.active::before {
            border-color: #17a2b8;
            background-color: #17a2b8;
            color: #fff;
        }

        .progressbar .step.active::after {
            background-color: #17a2b8;
        }

        .order-tracking {
            background: #eee;
            border-radius: 10px;
            padding: 1rem;
            position: relative;
            z-index: 1;
            /* ensures the container doesn't sit above the connecting line */
        }
    </style>
    <!-- Content wrapper -->
    <div class="content-wrapper">
        <!-- Content -->

        <input type="hidden" id="order_id" name="order_id" value="{{ $OrderData->order_id }}">
        <input type="hidden" id="order_status" name="order_status" value="{{ $OrderData->order_status }}">
        <input type="hidden" id="cancelled_order_url"
            value="{{ \App\Support\AdminOrderUrl::viewOrder((int) $OrderData->order_id, 2) }}">
        @php
            $isCodPayment = in_array(strtolower(trim((string) $OrderData->payment_mode)), ['cod', 'cash on delivery', 'cash on delevery'], true);
            $returnActivity = (int) $OrderData->order_activity;
            $isReturnOrder = (int) $OrderData->order_status === 4;
            $refundAlreadyDone = $isReturnOrder && ($OrderData->refund_status == 2);
            $isLostForwardOrder = (int) $OrderData->order_status === 1
                && (int) ($OrderData->order_activity ?? 0) === 7;
            $canCancelOrder = (int) $OrderData->order_status === 1
                && (int) $OrderData->order_activity < 6
                && (int) $OrderData->complete_status !== 1
                && !$isLostForwardOrder;
            $isRtoOrder = (int) ($OrderData->is_rto ?? 0) === 1
                || strtolower(trim((string) ($OrderData->return_type ?? ''))) === 'rto';
            $trackingUpdatedAt = !empty($OrderData->last_tracking_time)
                ? \Carbon\Carbon::parse($OrderData->last_tracking_time)
                : null;
		
			// Detect Partial COD Payment (payment_status = 2)
            $isPartialCodPayment = $isCodPayment && (int) $OrderData->payment_status === 2;

            $isPrepaidPayment = !$isCodPayment && (
                strcasecmp(trim((string) $OrderData->payment_mode), 'Pre-paid') === 0
                || !empty($OrderData->razorpay_payment_id)
                || (int) $OrderData->payment_status === 1
            );

            $paymentResponseData = null;
            if (!empty($OrderData->response_data)) {
                $rawPaymentData = $OrderData->response_data;
                if (is_string($rawPaymentData)) {
                    $decodedPaymentData = json_decode($rawPaymentData, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $paymentResponseData = is_string($decodedPaymentData)
                            ? json_decode($decodedPaymentData, true)
                            : $decodedPaymentData;
                    }
                } elseif (is_array($rawPaymentData)) {
                    $paymentResponseData = $rawPaymentData;
                }
            }

            $prepaidPaymentId = $OrderData->razorpay_payment_id
                ?: ($paymentResponseData['id'] ?? null);
            $prepaidOrderId = $OrderData->razorpay_order_id
                ?: ($paymentResponseData['order_id'] ?? null);
            $prepaidMethod = $paymentResponseData['method']
                ?? $paymentResponseData['payment_method']
                ?? $OrderData->payment_mode;
            $prepaidVpa = $paymentResponseData['vpa']
                ?? ($paymentResponseData['upi']['vpa'] ?? null);
            $prepaidRrn = $paymentResponseData['acquirer_data']['rrn']
                ?? ($paymentResponseData['rrn'] ?? null);
            $prepaidStatus = $paymentResponseData['status']
                ?? ((int) $OrderData->payment_status === 1 ? 'paid' : 'pending');
            $prepaidAmount = isset($paymentResponseData['amount'])
                ? ((float) $paymentResponseData['amount'] / 100)
                : (float) $OrderData->final_amount;
            $prepaidPaymentDate = null;
            if (!empty($paymentResponseData['created_at'])) {
                try {
                    $prepaidPaymentDate = \Carbon\Carbon::createFromTimestamp((int) $paymentResponseData['created_at'])
                        ->format('d M Y, h:i A');
                } catch (\Exception $e) {
                    $prepaidPaymentDate = null;
                }
            }
            if (!$prepaidPaymentDate && !empty($OrderData->order_date)) {
                try {
                    $prepaidPaymentDate = \Carbon\Carbon::parse($OrderData->order_date)->format('d M Y');
                } catch (\Exception $e) {
                    $prepaidPaymentDate = $OrderData->order_date;
                }
            }
        @endphp

        <div class="container-xxl flex-grow-1 container-p-y">
            <div
                class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-6 row-gap-4">
                <div class="d-flex flex-column justify-content-center">
                    <div class="mb-1">
                        <span class="h5">Order #{{ $OrderData->order_no }} | AWB# {{ $OrderData->awb_no }}<br> Order
                            Date -:
                            {{ \Carbon\Carbon::parse($OrderData->order_date)->format('F d, Y') }}</span>

                        @if ($isReturnOrder && !empty($OrderData->pickup_awb_no))
                            <span class="h6 d-block mt-1 text-warning">
                                <i class="bx bx-undo"></i> Return Pickup AWB# {{ $OrderData->pickup_awb_no }}
                            </span>
                        @elseif ((int)$OrderData->order_status === 3 && !empty($OrderData->pickup_awb_no))
                            <span class="h6 d-block mt-1 text-info">
                                <i class="bx bx-undo"></i> Replacement Reverse Pickup AWB# {{ $OrderData->pickup_awb_no }}
                            </span>
                        @elseif ($isReturnOrder && $returnActivity == 21)
                            @php
                                $delvErrMsg = null;
                                $delvErrRmk = null;
                                if (!empty($OrderData->reverse_delivery_response)) {
                                    $drRaw = $OrderData->reverse_delivery_response;
                                    $drResp = is_array($drRaw) ? $drRaw : json_decode($drRaw, true);
                                    if (is_array($drResp)) {
                                        $drPkg = $drResp['packages'][0] ?? null;
                                        if ($drPkg && !empty($drPkg['remarks'])) {
                                            $delvErrMsg = implode('; ', (array) $drPkg['remarks']);
                                        }
                                        $delvErrRmk = $drResp['rmk'] ?? null;
                                    }
                                }
                            @endphp
                            <div class="d-block mt-2 p-2 rounded" style="background:#fff0f0;border:1px solid #f5c6cb;">
                                <span class="badge bg-danger me-1" style="font-size:11px;">
                                    <i class="bx bx-error-circle me-1"></i>Delhivery Reverse Pickup Failed
                                </span>
                                @if ($delvErrMsg)
                                    <small class="d-block text-danger mt-1 fw-semibold">{{ $delvErrMsg }}</small>
                                @endif
                                <small class="d-block text-muted mt-1">
                                    <strong>Fix:</strong> Contact
                                    <a href="mailto:client.support@delhivery.com">client.support@delhivery.com</a>
                                    to enable <strong>Reverse Pickup</strong> for your "BELZZO LLP" account. Then
                                    <a href="javascript:void(0)" onclick="approveReturnFromView({{ (int)$OrderData->order_id }})" class="text-success fw-semibold">retry auto-create</a>
                                    or create manually in the
                                    <a href="https://app.delhivery.com" target="_blank">Delhivery dashboard</a>
                                    and
                                    <a href="javascript:void(0)" onclick="openSetAwbModal({{ (int)$OrderData->order_id }})" class="text-primary fw-semibold">set AWB here</a>.
                                </small>
                            </div>
                        @endif

                        @if ($OrderData->payment_mode == 'Pre-paid')
                            <span class="badge bg-success me-1 ms-2">Paid</span>
                        @elseif ($isPartialCodPayment)
                            <span class="badge bg-warning me-1 ms-2">Partial COD Payment</span>
                        @else
                            <span class="badge bg-danger me-1 ms-2">Cash On Delivery</span>
                        @endif

                        @if ($OrderData->order_status == 3 && (int) $OrderData->order_activity == 11 && empty($OrderData->replacement_new_order_id))
                            <button type="button" class="btn btn-sm btn-success ms-2"
                                onclick="approveReplacementFromView({{ (int) $OrderData->order_id }})">
                                <i class="bx bx-check"></i> Approve Replacement
                            </button>
                        @elseif ((int)$OrderData->order_status === 3 && !empty($OrderData->replacement_new_order_id))
                            {{-- Replacement approved: show new order link and forward AWB --}}
                            @php $replNewOrd = $replacementNewOrder; @endphp
                            <span class="badge bg-success ms-2 py-2 px-3" style="font-size:13px;">
                                <i class="bx bx-check-circle me-1"></i>Replacement Approved
                            </span>
                            @if ($replNewOrd)
                                <span class="badge bg-info ms-1 py-2 px-3" style="font-size:12px;">
                                    New Order #{{ $replNewOrd->order_no }}
                                </span>
                                @if (!empty($replNewOrd->awb_no))
                                    <span class="badge bg-secondary ms-1 py-2 px-2" style="font-size:12px;">
                                        <i class="bx bx-package"></i> Forward AWB# {{ $replNewOrd->awb_no }}
                                    </span>
                                @endif
                            @endif
                        @elseif ($isReturnOrder && in_array($returnActivity, [19, 20]))
                            <button type="button" class="btn btn-sm btn-success ms-2"
                                onclick="approveReturnFromView({{ (int) $OrderData->order_id }})">
                                <i class="bx bx-check"></i> Approve Return
                            </button>
                        @elseif ($isReturnOrder && $returnActivity >= 21 && $returnActivity < 23)
                            {{-- Pickup scheduled but courier has not picked up yet --}}
                            <button type="button" class="btn btn-sm btn-secondary ms-2" disabled>
                                <i class="bx bx-time-five"></i> Waiting for Pickup
                            </button>
                            @if (!empty($OrderData->pickup_awb_no))
                                <button type="button" class="btn btn-sm btn-info ms-2"
                                    onclick="syncReturnStatus({{ (int) $OrderData->order_id }})">
                                    <i class="bx bx-refresh"></i> Check Status
                                </button>
                            @endif
                        @elseif ($isReturnOrder && $returnActivity >= 23)
                            {{-- Item picked up — allow admin to approve refund --}}
                            @if (!$isCodPayment)
                                {{-- Pre-paid: Razorpay refund button --}}
                                @if (!$refundAlreadyDone)
                                    <button type="button" class="btn btn-sm btn-warning ms-2"
                                        onclick="approveRefund({{ (int) $OrderData->order_id }})">
                                        <i class="bx bx-credit-card"></i> Approve Refund
                                    </button>
                                @else
                                    <span class="badge bg-success ms-2 py-2 px-3" style="font-size:13px;">
                                        <i class="bx bx-check-circle"></i> Refund Completed
                                    </span>
                                @endif
                            @else
                                {{-- COD: manual refund recording button --}}
                                @if (empty($refundDetail) || empty($refundDetail->transaction_id))
                                    <button type="button" class="btn btn-sm btn-warning ms-2"
                                        onclick="openCodRefundModal({{ (int) $OrderData->order_id }})">
                                        <i class="bx bx-money"></i> Add Refund Details
                                    </button>
                                @else
                                    <span class="badge bg-success ms-2 py-2 px-3" style="font-size:13px;">
                                        <i class="bx bx-check-circle"></i> Refund Recorded
                                    </span>
                                @endif
                            @endif
                        @endif

                        @if ($canCancelOrder)
                            <button type="button" class="btn btn-sm btn-danger ms-2" onclick="CancelOrder()">
                                <i class="bx bx-x-circle"></i> Cancel Order
                            </button>
                        @endif


                        {{-- Carrier-provided timeline shown below; local OrderStep/UpdateActivity removed. --}}
                    </div>
                </div>


            </div>






            <div class="tracking-box mb-5">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="order-tracking px-4 py-3">

    @if (!$isLostForwardOrder)
    <ul class="progressbar d-flex justify-content-between list-unstyled position-relative">

        {{-- ═══════════════════════════════════════════════════════════
             ORDER STATUS 1 — Normal Forward Order Tracking
        ═══════════════════════════════════════════════════════════ --}}
        @if ($OrderData->order_status == 1)
            @foreach ($timelineSteps as $index => $step)
                @php
                    $isCompleted = $index < $currentStepIndex;
                    $isCurrent   = $index === $currentStepIndex;
                    $rawTime     = $statusTime[$index] ?? null;
                    $loc         = $locations[$index] ?? null;
                    $hasScanData = !empty($rawTime);

                    if (($isCompleted || $isCurrent || $hasScanData) && !empty($rawTime)) {
                        try {
                            $timestamp = \Carbon\Carbon::parse($rawTime)->format('D, M d h:i A');
                        } catch (\Exception $e) {
                            $timestamp = $rawTime;
                        }
                    } else {
                        $timestamp = '---';
                    }

                    if ($hasScanData && $index < $currentStepIndex) {
                        $isCompleted = true;
                    }
                @endphp

                <li class="step {{ $isCompleted ? 'completed' : ($isCurrent ? 'active' : '') }}">
                    <div style="font-weight:600">{{ $step }}</div>
                    <div class="mt-1">
                        <small style="color: #6c757d;">{{ $timestamp }}</small>
                        @if (!empty($loc))
                            <small style="color: #afa69a;">
                                <i class="fas fa-map-marker-alt"></i> {{ $loc }}
                            </small>
                        @endif
                    </div>
                </li>
            @endforeach

        {{-- ═══════════════════════════════════════════════════════════
             ORDER STATUS 2 — Cancellation Timeline
        ═══════════════════════════════════════════════════════════ --}}
        @elseif ($OrderData->order_status == 2)
            @foreach ($timelineSteps as $index => $step)
                @php
                    $isCompleted = $index < $currentStepIndex;
                    $isCurrent   = $index === $currentStepIndex;
                    $rawTime     = $statusTime[$index] ?? null;
                    $loc         = $locations[$index] ?? null;

                    if (($isCompleted || $isCurrent) && !empty($rawTime)) {
                        try {
                            $timestamp = \Carbon\Carbon::parse($rawTime)->format('D, M d h:i A');
                        } catch (\Exception $e) {
                            $timestamp = $rawTime;
                        }
                    } else {
                        $timestamp = '---';
                    }

                    // ── Refund detection ──────────────────────────────
                    $refundDetected         = false;
                    $refundFully            = false;
                    $refundCreatedRaw       = null;
                    $refundUpi              = null;
                    $isRefundStep           = stripos($step, 'refund') !== false;
                    $isRefundProcessingStep = stripos($step, 'processing') !== false;
                    $isRefundCompletedStep  = stripos($step, 'completed') !== false;
                    $isOrderCancelledStep   = stripos($step, 'order cancelled') !== false;

                    if (isset($refundInfo)) {
                        $r = is_array($refundInfo) ? $refundInfo : (array) $refundInfo;
                        if (isset($r['amount_refunded']) || isset($r['refund_status'])) {
                            $refundDetected   = ($r['amount_refunded'] ?? 0) > 0 || !empty($r['refund_status']);
                            $refundCreatedRaw = $r['created_at'] ?? null;
                            $refundUpi        = $r['upi'] ?? null;
                            $refundFully      =
                                (isset($r['refund_status']) && strtolower($r['refund_status']) === 'full') ||
                                (isset($r['amount_refunded'], $r['amount']) && $r['amount_refunded'] >= $r['amount']) ||
                                (isset($r['status']) && strtolower($r['status']) === 'refunded');
                        } else {
                            $refundDetected   = true;
                            $refundCreatedRaw = $r['created_at'] ?? null;
                            $refundUpi        = $r['upi'] ?? null;
                            $refundFully      = in_array(strtolower($r['status'] ?? ''), [
                                'processed', 'success', 'completed',
                                'succeeded', 'refunded', 'processed_manual',
                            ]);
                        }
                    }

                    // ── Refund date display ───────────────────────────
                    $refundDateDisplay      = null;
                    $expectedDepositSimple  = null;

                    if ($isRefundStep && isset($refundInfo) && $refundDetected && !empty($refundCreatedRaw)) {
                        $raw = $refundCreatedRaw;
                        if (is_numeric($raw)) {
                            $refundDateDisplay     = \Carbon\Carbon::createFromTimestamp($raw)->format('D, M d, Y h:i A');
                            $expectedDepositSimple = \Carbon\Carbon::createFromTimestamp($raw)->addDays(2)->format('d M Y');
                        } elseif (!empty($raw)) {
                            try {
                                $refundDateDisplay     = \Carbon\Carbon::parse($raw)->format('D, M d, Y h:i A');
                                $expectedDepositSimple = \Carbon\Carbon::parse($raw)->addDays(2)->format('d M Y');
                            } catch (\Exception $e) {}
                        }
                    }

                    // ── Fallback from DB ──────────────────────────────
                    if (empty($expectedDepositSimple) && !empty($OrderData->refund_response_data)) {
                        try {
                            $dbJson    = is_array($OrderData->refund_response_data)
                                ? $OrderData->refund_response_data
                                : json_decode($OrderData->refund_response_data, true);
                            $candidate = null;
                            if (is_array($dbJson)) {
                                if (!empty($dbJson['created_at'])) {
                                    $candidate = $dbJson['created_at'];
                                } elseif (!empty($dbJson['refunds']) && is_array($dbJson['refunds'])) {
                                    $first     = reset($dbJson['refunds']);
                                    $candidate = $first['created_at'] ?? null;
                                } elseif (!empty($dbJson[0]['created_at'])) {
                                    $candidate = $dbJson[0]['created_at'];
                                }
                            }
                            if (!empty($candidate)) {
                                $expectedDepositSimple = is_numeric($candidate)
                                    ? \Carbon\Carbon::createFromTimestamp($candidate)->addDays(2)->format('d M Y')
                                    : \Carbon\Carbon::parse($candidate)->addDays(2)->format('d M Y');
                            }
                        } catch (\Exception $e) {}
                    }
                @endphp

                <li class="step {{ $isCompleted ? 'completed' : ($isCurrent ? 'active' : '') }}">
                    <div style="font-weight:600">{{ $step }}</div>
                    <div class="mt-1">
                        @if ($isRefundStep && $refundDateDisplay)
                            <small style="color: #6c757d;">
                                <i class="fas fa-clock"></i> Issued on {{ $refundDateDisplay }}
                            </small>
                        @elseif ($isOrderCancelledStep)
                            {{-- Intentionally omit datetime for Order Cancelled step --}}
                        @else
                            <small style="color: #6c757d;">
                                <i class="fas fa-clock"></i> {{ $timestamp }}
                            </small>
                        @endif

                        @if ($isCompleted && !empty($loc) && !$isRefundStep)
                            <small style="color: #6c757d;">
                                <i class="fas fa-map-marker-alt"></i> {{ $loc }}
                            </small>
                        @endif
                    </div>

                    @if ($isRefundStep && !empty($refundUpi))
                        @php $u = is_array($refundUpi) ? $refundUpi : (array) $refundUpi; @endphp
                        <br>
                        <small style="color: #6c757d;">
                            {{ $u['payer_account_type'] ?? ($refundInfo->method ?? '') }}
                            @if (!empty($u['vpa'])) — VPA: {{ $u['vpa'] }} @endif
                        </small>
                        @if (!empty($expectedDepositSimple))
                            <small style="color: #6c757d;">
                                Expected deposit by: {{ $expectedDepositSimple }}
                            </small>
                        @endif
                    @endif

                    @if ($isRefundStep && isset($refundInfo) && $isRefundCompletedStep)
                        <small style="color: #6c757d;">
                            Refund will be credited to your original payment method within 5-6 working days.
                        </small>
                        @if (!empty($expectedDepositSimple))
                            <small style="color: #6c757d;">
                                Expected deposit by: {{ $expectedDepositSimple }}
                            </small>
                        @endif
                    @endif

                    @if ($isOrderCancelledStep && $isCompleted)
                        @php
                            $cancelDisplayRaw = $statusTime[3] ?? ($statusTime[0] ?? ($OrderData->cancel_date ?? null));
                            $cancelDisplay    = null;
                            if (!empty($cancelDisplayRaw)) {
                                try {
                                    $cancelDisplay = is_numeric($cancelDisplayRaw)
                                        ? \Carbon\Carbon::createFromTimestamp($cancelDisplayRaw)->format('D, M d, Y h:i A')
                                        : \Carbon\Carbon::parse($cancelDisplayRaw)->format('D, M d, Y h:i A');
                                } catch (\Exception $e) {
                                    $cancelDisplay = $cancelDisplayRaw;
                                }
                            }
                        @endphp
                        @if (!empty($cancelDisplay))
                            <small style="color: #6c757d;">Order cancelled on {{ $cancelDisplay }}</small>
                        @endif
                    @endif
                </li>
            @endforeach

        {{-- ═══════════════════════════════════════════════════════════
             ORDER STATUS 3 — Replacement Timeline (Same Order)
             Steps: 11=Request, 12=Approved, 13=Return Pickup,
                    14=Picked Up, 15=Received, 16=Processing,
                    17=Dispatched, 18=Delivered
        ═══════════════════════════════════════════════════════════ --}}
        @elseif ($OrderData->order_status == 3)
            @php
                $act = (int) $OrderData->order_activity;

                $replLabels = [
                    11 => 'Request',
                    12 => 'Approved',
                    13 => 'Return Pickup',
                    14 => 'Picked Up',
                    15 => 'Received',
                    16 => 'Processing',
                    17 => 'Dispatched',
                    18 => 'Delivered',
                ];

                $replStepsDone = [
                    11 => $act >= 11,
                    12 => $act >= 12,
                    13 => $act >= 13,
                    14 => $act >= 14,
                    15 => $act >= 15,
                    16 => $act >= 16,
                    17 => $act >= 17,
                    18 => $act >= 18,
                ];

                $replTimes = [
                    11 => ($orderActivities[11] ?? null)?->datetime ?? $OrderData->replace_date ?? null,
                    12 => ($orderActivities[12] ?? null)?->datetime ?? null,
                    13 => ($orderActivities[13] ?? null)?->datetime ?? null,
                    14 => ($orderActivities[14] ?? null)?->datetime ?? null,
                    15 => ($orderActivities[15] ?? null)?->datetime ?? null,
                    16 => ($orderActivities[16] ?? null)?->datetime ?? null,
                    17 => ($orderActivities[17] ?? null)?->datetime ?? null,
                    18 => ($orderActivities[18] ?? null)?->datetime ?? null,
                ];

                $replPickupAwb  = $OrderData->pickup_awb_no ?? null;
                $replForwardAwb = $OrderData->replacement_forward_awb ?? null;
                $replKeys       = array_keys($replLabels);
            @endphp

            @foreach ($replLabels as $stepKey => $label)
                @php
                    $done    = $replStepsDone[$stepKey] ?? false;
                    $pos     = array_search($stepKey, $replKeys);
                    $prevKey = $pos > 0 ? $replKeys[$pos - 1] : null;
                    $isCurr  = !$done && ($pos === 0 || ($replStepsDone[$prevKey] ?? false));
                    $rawT    = $replTimes[$stepKey] ?? null;
                    try {
                        $ts = $rawT ? \Carbon\Carbon::parse($rawT)->format('D, M d h:i A') : '---';
                    } catch (\Exception $e) {
                        $ts = '---';
                    }
                @endphp

                <li class="step {{ $done ? 'completed' : ($isCurr ? 'active' : '') }}">
                    <div style="font-weight:600">{{ $label }}</div>
                    <div class="mt-1">

                        {{-- Step 13: Return Pickup — show reverse AWB --}}
                        @if ($stepKey === 13)
                            @if ($done || $isCurr)
                                <small style="color:#6c757d">
                                    <i class="fas fa-clock"></i> {{ $ts }}
                                </small>
                                @if ($replPickupAwb)
                                    <br>
                                    <small style="color:#6c757d;">
                                        Pickup AWB: <strong>{{ $replPickupAwb }}</strong>
                                    </small>
                                @endif
                            @else
                                <small style="color:#6c757d">---</small>
                            @endif
                            @if ($isCurr)
                                <br>
                                <small style="color:#e67e22; font-weight:600;">
                                    ⏳ Awaiting courier pickup from customer
                                </small>
                            @endif

                        {{-- Step 14: Picked Up --}}
                        @elseif ($stepKey === 14)
                            @if ($done || $isCurr)
                                <small style="color:#6c757d">
                                    <i class="fas fa-clock"></i> {{ $ts }}
                                </small>
                            @else
                                <small style="color:#6c757d">---</small>
                            @endif
                            @if ($isCurr)
                                <br>
                                <small style="color:#e67e22; font-weight:600;">
                                    ⏳ Delhivery agent picking up item from customer
                                </small>
                            @endif

                        {{-- Step 15: Received at Warehouse --}}
                        @elseif ($stepKey === 15)
                            @if ($done || $isCurr)
                                <small style="color:#6c757d">
                                    <i class="fas fa-clock"></i> {{ $ts }}
                                </small>
                            @else
                                <small style="color:#6c757d">---</small>
                            @endif
                            @if ($isCurr)
                                <br>
                                <small style="color:#e67e22; font-weight:600;">
                                    ⏳ Item in transit to warehouse
                                </small>
                            @endif

                        {{-- Step 16: Processing --}}
                        @elseif ($stepKey === 16)
                            @if ($done || $isCurr)
                                <small style="color:#6c757d">
                                    <i class="fas fa-clock"></i> {{ $ts }}
                                </small>
                            @else
                                <small style="color:#6c757d">---</small>
                            @endif
                            @if ($isCurr)
                                <br>
                                <small style="color:#e67e22; font-weight:600;">
                                    ⏳ Replacement product being prepared
                                </small>
                            @endif

                        {{-- Step 17: Dispatched — show forward AWB --}}
                        @elseif ($stepKey === 17)
                            @if ($done || $isCurr)
                                <small style="color:#6c757d">
                                    <i class="fas fa-clock"></i> {{ $ts }}
                                </small>
                            @else
                                <small style="color:#6c757d">---</small>
                            @endif
                            @if ($done && $replForwardAwb)
                                <br>
                                <small style="color:#6c757d;">
                                    Forward AWB: <strong>{{ $replForwardAwb }}</strong>
                                </small>
                            @endif
                            @if ($isCurr)
                                <br>
                                <small style="color:#e67e22; font-weight:600;">
                                    ⏳ Replacement being prepared for dispatch
                                </small>
                            @endif

                        {{-- Step 18: Delivered --}}
                        @elseif ($stepKey === 18)
                            @if ($done)
                                <small style="color:#28a745; font-weight:600;">
                                    <i class="fas fa-check-circle"></i>
                                    Replacement delivered on {{ $ts }}
                                </small>
                            @else
                                <small style="color:#6c757d">---</small>
                            @endif

                        {{-- Steps 11, 12: Default --}}
                        @else
                            @if ($done || $isCurr)
                                <small style="color:#6c757d">
                                    <i class="fas fa-clock"></i> {{ $ts }}
                                </small>
                            @else
                                <small style="color:#6c757d">---</small>
                            @endif
                        @endif

                    </div>
                </li>
            @endforeach

        {{-- ═══════════════════════════════════════════════════════════
             ORDER STATUS 4 — Return Timeline
             Steps: 19=Request, 20=Under Review, 21=Approved, 22=Pickup Scheduled,
                    23=Picked Up, 24=Received, 25=Refund Initiated, 26=Refund Completed
        ═══════════════════════════════════════════════════════════ --}}
        @elseif ($OrderData->order_status == 4)
            @php
                $rAct = (int) $OrderData->order_activity;

                $retLabels = [
                    0 => 'Return Request',
                    1 => 'Under Review',
                    2 => 'Approved',
                    3 => 'Picked Up',
                    4 => 'Refund Initiated',
                    5 => 'Refund Completed',
                ];

                $retStepsDone = [
                    0 => $rAct >= 19,
                    1 => $rAct >= 20,
                    2 => $rAct >= 21,
                    3 => $rAct >= 23,
                    4 => $rAct >= 25,
                    5 => $rAct >= 26 || ($OrderData->refund_status ?? 0) == 2,
                ];

                $retTimes = [
                    0 => ($orderActivities[19] ?? null)?->datetime ?? $OrderData->return_date ?? null,
                    1 => ($orderActivities[20] ?? null)?->datetime ?? null,
                    2 => ($orderActivities[21] ?? null)?->datetime ?? null,
                    3 => ($orderActivities[23] ?? null)?->datetime ?? null,
                    4 => ($orderActivities[25] ?? null)?->datetime ?? (($orderActivities[24] ?? null)?->datetime ?? null),
                    5 => ($orderActivities[26] ?? null)?->datetime ?? null,
                ];

                $retPickupScheduledAt = !empty(($orderActivities[22] ?? null)?->datetime)
                    ? \Carbon\Carbon::parse($orderActivities[22]->datetime)->format('D, M d h:i A')
                    : null;
            @endphp

            @foreach ($retLabels as $ri => $label)
                @php
                    $done   = $retStepsDone[$ri] ?? false;
                    $isCurr = !$done && ($ri === 0 || ($retStepsDone[$ri - 1] ?? false));
                    $rawT   = $retTimes[$ri] ?? null;
                    try {
                        $ts = $rawT ? \Carbon\Carbon::parse($rawT)->format('D, M d h:i A') : '---';
                    } catch (\Exception $e) {
                        $ts = '---';
                    }
                @endphp

                <li class="step {{ $done ? 'completed' : ($isCurr ? 'active' : '') }}">
                    <div style="font-weight:600">{{ $label }}</div>
                    <div class="mt-1">

                        {{-- Step 3 (Picked Up): show scheduled message if not yet picked --}}
                        @if ($ri === 3 && $isCurr && !$done)
                            @if ($retPickupScheduledAt)
                                <small style="color:#6c757d">
                                    Scheduled on {{ $retPickupScheduledAt }}
                                </small>
                                <br>
                            @endif
                            <small style="color:#e67e22; font-weight:600;">
                                ⏳ Waiting for Delhivery agent to pick up the item from customer.
                            </small>

                        {{-- Step 3 done but timestamp missing (activity was set without API scan record) --}}
                        @elseif ($ri === 3 && $done && $ts === '---')
                            <small style="color:#28a745; font-weight:600;">
                                <i class="fas fa-check-circle"></i> Picked up by courier
                            </small>

                        {{-- Step 5 (Refund Completed) --}}
                        @elseif ($ri === 5 && $done)
                            <small style="color:#28a745; font-weight:600;">
                                <i class="fas fa-check-circle"></i> {{ $ts }}
                            </small>
                            <br>
                            <small style="color:#6c757d;">
                                Refund credited to your original payment method.
                            </small>

                        {{-- Step 4 (Refund Initiated) --}}
                        @elseif ($ri === 4 && $done)
                            <small style="color:#6c757d">
                                <i class="fas fa-clock"></i> {{ $ts }}
                            </small>
                            <br>
                            <small style="color:#6c757d;">
                                Refund will be credited within 5-6 working days.
                            </small>

                        {{-- All other steps (Return Request, Approved, etc.) --}}
                        @else
                            @if ($done && $ts === '---')
                                <small style="color:#28a745; font-weight:600;">
                                    <i class="fas fa-check-circle"></i> Completed
                                </small>
                            @elseif ($done || $isCurr)
                                <small style="color:#6c757d">
                                    <i class="fas fa-clock"></i> {{ $ts }}
                                </small>
                            @else
                                <small style="color:#6c757d">---</small>
                            @endif
                        @endif

                    </div>
                </li>
            @endforeach

        @endif
    </ul>

    <hr style="border-color: #d7d7d7;">
    @endif

    {{-- ═══════════════════════════════════════════════════════════
         DELIVERY DATE — Only for normal forward orders
    ═══════════════════════════════════════════════════════════ --}}
    @php
        $deliveredDate = null;
        if (!empty($statusTime[5])) {
            try {
                $deliveredDate = \Carbon\Carbon::parse($statusTime[5])->format('d F Y');
            } catch (\Exception $e) {
                $deliveredDate = $statusTime[5];
            }
        }
        if (
            empty($deliveredDate) &&
            isset($OrderData) &&
            $OrderData->complete_status == 1 &&
            !empty($PromisedDeliveryDate)
        ) {
            try {
                $deliveredDate = \Carbon\Carbon::parse($PromisedDeliveryDate)->format('d F Y');
            } catch (\Exception $e) {
                $deliveredDate = $PromisedDeliveryDate;
            }
        }
    @endphp

    @if ($OrderData->order_status == 1)
        @if ($isLostForwardOrder)
            <h3 style="text-align:center; font-size:17px; margin:0; color:#dc3545;">
                <i class="fas fa-exclamation-triangle"></i>
                Shipment Lost
                @if (!empty($OrderData->shipment_remark))
                    — {{ $OrderData->shipment_remark }}
                @elseif (!empty($OrderData->last_tracking_status))
                    — {{ $OrderData->last_tracking_status }}
                @endif
            </h3>
        @elseif (!empty($deliveredDate))
            <h3 style="text-align:center; font-size:17px; margin:0; color:green;">
                Delivered on {{ $deliveredDate }}.
            </h3>
        @elseif (!empty($PromisedDeliveryDate))
            <h3 style="text-align:center; font-size:17px; margin:0; color:green;">
                Estimated delivery date is
                {{ \Carbon\Carbon::parse($PromisedDeliveryDate)->format('d M Y') }}.
                Our delivery partner will contact you before delivery.
            </h3>
        @endif
    @endif

</div>
                    </div>
                </div>
            </div>

            <style>
                .return-reason {
                    background-color: #eee;
                    border-radius: 10px;
                    padding: 1rem;
                }
            </style>
            <style>
                .product-image-upload-box {
                    border: 1px solid #e7e7e7;
                    border-radius: 9px;
                    background: #eee;
                    overflow: hidden;
                }

                .horizontal-scroll {
                    overflow-x: auto;
                    white-space: nowrap;
                    -ms-overflow-style: none;
                    /* IE and Edge */
                    scrollbar-width: none;
                    /* Firefox */
                }

                .horizontal-scroll::-webkit-scrollbar {
                    display: none;
                    /* Chrome, Safari, Opera */
                }

                .return-reason-photo {
                    background-color: #eee;
                    border-radius: 10px;
                    padding: 1rem;
                }

                .img-thumbnail-return-img {
                    border: 4px solid #adadad;
                    border-radius: 9px;
                }
            </style>

            @if ($OrderData->order_status == 2)
                <div class="return-reason mt-5 mb-5">
                    <div class="row">
                        <div class="col-lg-12">
                            <label for="exampleFormControlTextarea1" class="form-label"
                                style="font-weight:600;font-size:14px;">Cancellation Reason</label>
                            <p>{{ $OrderData->cancel_reason }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if ($OrderData->order_status == 3)
                <div class="return-reason-photo mt-5 mb-5">
                    <div class="row">
                        <div class="col-lg-12 mb-5">
                            <label for="exampleFormControlTextarea1" class="form-label"
                                style="font-weight:600;font-size:14px;">Replacement Product Image </label>
                            <div class="horizontal-scroll px-2">
                                <div style="display: flex; gap: 1rem;">
                                    @foreach ($retuenImages as $row)
                                        <div class="text-center">
                                            <div class="product-image-upload-box">
                                                <a href="{{ config('app.url') }}resources/assets/upload/return_img/{{ $row->image }}"
                                                    class="fancybox" data-fancybox="gallery1" data-caption="Gallery">
                                                    <img class="img-thumbnail-return-img"
                                                        src="{{ config('app.url') }}resources/assets/upload/return_img/{{ $row->image }}"
                                                        alt="Product Retuen Image" style="width: 150px;height:150px;">
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                    <!-- Repeat as needed -->
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <label for="exampleFormControlTextarea1" class="form-label"
                                style="font-weight:600;font-size:14px;">Replacement Reason</label>
                            <p>{{ $OrderData->replacement_reason }}</p>
                        </div>
                    </div>
                </div>
            @elseif($OrderData->order_status == 4)
                <div class="return-reason-photo mt-5 mb-5">
                    <div class="row">
                        <div class="col-lg-12 mb-5">
                            <label for="exampleFormControlTextarea1" class="form-label"
                                style="font-weight:600;font-size:14px;">Return Product Image </label>
                            <div class="horizontal-scroll px-2">
                                <div style="display: flex; gap: 1rem;">
                                    @foreach ($retuenImages as $row)
                                        <div class="text-center">
                                            <div class="product-image-upload-box">
                                                <a href="{{ config('app.url') }}resources/assets/upload/return_img/{{ $row->image }}"
                                                    class="fancybox" data-fancybox="gallery1" data-caption="Gallery">
                                                    <img class="img-thumbnail-return-img"
                                                        src="{{ config('app.url') }}resources/assets/upload/return_img/{{ $row->image }}"
                                                        alt="Product Retuen Image" style="width: 150px;height:150px;">
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <label for="exampleFormControlTextarea1" class="form-label"
                                style="font-weight:600;font-size:14px;">Return Reason</label>
                            <p>{{ $OrderData->return_reason }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if ($isRtoOrder)
                <div class="card mb-6">
                    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h5 class="card-title m-0">Return Details</h5>
                        <span class="badge bg-danger">Return To Origin (RTO)</span>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <small class="text-muted d-block">Return Type</small>
                                <strong><span class="badge bg-danger">RTO</span></strong>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted d-block">Current Status</small>
                                <strong>{{ $OrderData->return_status ?? $OrderData->last_tracking_status ?? '-' }}</strong>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted d-block">AWB Number</small>
                                <strong>{{ $OrderData->awb_no ?? '-' }}</strong>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted d-block">Return Reason</small>
                                <strong>{{ $OrderData->rto_reason ?? $OrderData->return_reason ?? '-' }}</strong>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted d-block">Pickup Date</small>
                                <strong>{{ !empty($OrderData->return_requested_at) ? \Carbon\Carbon::parse($OrderData->return_requested_at)->format('d M Y') : '-' }}</strong>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted d-block">Return Delivery Date</small>
                                <strong>{{ !empty($OrderData->return_completed_at) ? \Carbon\Carbon::parse($OrderData->return_completed_at)->format('d M Y') : (!empty($OrderData->rto_date) ? \Carbon\Carbon::parse($OrderData->rto_date)->format('d M Y') : '-') }}</strong>
                            </div>
                            <div class="col-md-8">
                                <small class="text-muted d-block">Latest Tracking Remark</small>
                                <strong>{{ $OrderData->shipment_remark ?? $OrderData->last_tracking_status ?? '-' }}</strong>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted d-block">Last Updated Time</small>
                                <strong>{{ $trackingUpdatedAt ? $trackingUpdatedAt->format('d M Y h:i A') : '-' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            @endif


            <!-- Invoice + Customer Info -->

            <div class="row">
                <div class="col-12 col-lg-8">
                    <div class="card mb-6">
                        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <h5 class="mb-0">Tax Invoice</h5>
                            <div class="d-flex flex-wrap gap-2">
                                @if ($canCancelOrder)
                                    <button type="button" class="btn btn-sm btn-danger"
                                        onclick="CancelOrder()">
                                        <i class="bx bx-x-circle"></i> Cancel Order
                                    </button>
                                @endif
                                <button type="button" class="btn btn-sm"
                                    style="background:#c9225f;color:#fff;border:none;font-weight:600;"
                                    onclick="printInvoiceSection('invoicePrintArea')">
                                    Print Invoice
                                </button>
                            </div>
                        </div>
                        <div class="card-body belzzo-invoice-panel p-0" id="invoiceContent"
                            style="background:#e8e8e8;overflow-x:auto;display:flex;justify-content:center;padding:20px !important;">
                            @include('invoices.partials.tax-invoice-web', ['invoice' => $invoiceData])
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="card mb-6">
                        <div class="card-header">
                            <h5 class="card-title m-0">Customer Info</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-start align-items-center mb-4">
                                <div class="avatar me-3">
                                    <img src="{{ config('app.url') }}resources/admin-assets/img/user.png" alt="Avatar"
                                        class="rounded-circle" />
                                </div>
                                <div class="d-flex flex-column">
                                    <a href="{{ \App\Support\AdminOrderUrl::customerProfile($UserData->user_id) }}"
                                        class="text-body text-nowrap">
                                        <h6 class="mb-0">{{ $UserData->name }}</h6>
                                    </a>
                                </div>
                            </div>
                            <p class="mb-1"><strong>Email:</strong> {{ $UserData->email }}</p>
                            <p class="mb-1"><strong>Mobile:</strong> {{ $UserData->contact_no }}</p>
                            <p class="mb-1"><strong>Order No:</strong> {{ $OrderData->order_no }}</p>
                            <p class="mb-1"><strong>Payment:</strong> {{ $OrderData->payment_mode }}</p>
							@if ($isPartialCodPayment)
                                <div class="card mt-3 mb-3" style="border-left:4px solid #ff9800;background:#fff9e6;">
                                    <div class="card-body p-3">
                                        <h6 class="mb-3" style="color:#ff6f00;font-weight:bold;font-size:14px;">
                                            <i class="bx bx-wallet"></i> Partial COD Payment
                                        </h6>
                                        <div class="row">
                                            <div class="col-12 mb-2">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span style="color:#666;font-size:13px;">Paid Online:</span>
                                                    <span class="badge bg-success" style="font-size:13px;padding:5px 10px;">
                                                        ✓ ₹{{ number_format((float)$OrderData->partial_cod_amount, 2) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-12 mb-2">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span style="color:#666;font-size:13px;">Remaining (COD):</span>
                                                    <span class="badge bg-warning" style="font-size:13px;padding:5px 10px;">
                                                        💵 ₹{{ number_format((float)$OrderData->remaining_cod_amount, 2) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <hr class="my-2">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span style="color:#333;font-size:13px;font-weight:600;">Order Total:</span>
                                                    <span style="color:#333;font-size:14px;font-weight:bold;">
                                                        ₹{{ number_format((float)$OrderData->final_amount, 2) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        @if (!empty($OrderData->razorpay_payment_id))
                                            <div class="mt-2 pt-2" style="border-top:1px solid #ffe0b2;">
                                                <small style="color:#888;font-size:11px;">
                                                    <i class="bx bx-check-circle"></i> Payment ID: 
                                                    <code style="font-size:10px;color:#666;">{{ $OrderData->razorpay_payment_id }}</code>
                                                </small>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                            <p class="mb-0"><strong>GST No:</strong> {{ $invoiceData['customer_gst_number'] ?: '-' }}</p>
                        </div>
                    </div>

                    @if ($isPrepaidPayment)
                        <div class="card mb-6" style="border: 1px solid #d1e7dd;">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="card-title m-0">Payment Details</h5>
                                <span class="badge bg-success">Paid</span>
                            </div>
                            <div class="card-body">
                                <p class="mb-1">
                                    <strong>Amount:</strong>
                                    ₹ {{ number_format($prepaidAmount, 2) }}
                                </p>
                                <p class="mb-1">
                                    <strong>Payment Method:</strong>
                                    {{ $prepaidMethod ? strtoupper((string) $prepaidMethod) : '-' }}
                                </p>
                                <p class="mb-1">
                                    <strong>Payment Status:</strong>
                                    {{ $prepaidStatus ? ucfirst((string) $prepaidStatus) : '-' }}
                                </p>
                                @if ($prepaidPaymentDate)
                                    <p class="mb-1"><strong>Payment Date:</strong> {{ $prepaidPaymentDate }}</p>
                                @endif
                                <p class="mb-1">
                                    <strong>Payment ID:</strong>
                                    {{ $prepaidPaymentId ?: '-' }}
                                </p>
                                @if ($prepaidOrderId)
                                    <p class="mb-1"><strong>Razorpay Order ID:</strong> {{ $prepaidOrderId }}</p>
                                @endif
                                @if ($prepaidVpa)
                                    <p class="mb-1"><strong>UPI / VPA:</strong> {{ $prepaidVpa }}</p>
                                @endif
                                @if ($prepaidRrn)
                                    <p class="mb-0"><strong>RRN / UTR:</strong> {{ $prepaidRrn }}</p>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="card mb-6">
                        <div class="card-header d-flex justify-content-between">
                            <h5 class="card-title m-0">Shipping address</h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-0">{{ $OrderData->shipping_first_nm . ' ' . $OrderData->shipping_last_nm }}</p>
                            <p class="mb-0">
                                {{ $OrderData->shipping_address_1 . ' ' . $OrderData->shipping_address_2 . ', ' . $OrderData->shipping_city . ', ' . $OrderData->shipping_state . ', ' . $OrderData->shipping_country . ', ' . $OrderData->shipping_pincode }}
                            </p>
                            <p class="mb-0">Mo. {{ $OrderData->shipping_phone }}</p>
                            <p class="mb-0">{{ $OrderData->shipping_email }}</p>
                        </div>
                    </div>

                    <div class="card mb-6">
                        <div class="card-header d-flex justify-content-between pb-2">
                            <h5 class="card-title m-0">Billing address</h5>
                        </div>
                        <div class="card-body">
                            @if (!empty($billingAddress))
                                <p class="mb-0">{{ $billingAddress->first_name . ' ' . $billingAddress->last_name }}</p>
                                <p class="mb-0">
                                    {{ $billingAddress->street_address_1 . ' ' . $billingAddress->street_address_2 . ', ' . $billingAddress->city . ', ' . $billingAddress->state . ', ' . $billingAddress->country . ' ' . $billingAddress->pincode }}
                                </p>
                                <p class="mb-0">Mo. {{ $billingAddress->phone_no }}</p>
                                <p class="mb-0">{{ $billingAddress->email_address }}</p>
                                @if(!empty($billingAddress->gst_number))
                                    <p class="mb-0">GST: {{ $billingAddress->gst_number }}</p>
                                @endif
                            @else
                                <p class="mb-0">{{ $OrderData->shipping_first_nm . ' ' . $OrderData->shipping_last_nm }}</p>
                                <p class="mb-0">
                                    {{ $OrderData->shipping_address_1 . ' ' . $OrderData->shipping_address_2 . ', ' . $OrderData->shipping_city . ', ' . $OrderData->shipping_state . ', ' . $OrderData->shipping_country . ', ' . $OrderData->shipping_pincode }}
                                </p>
                                <p class="mb-0">Mo. {{ $OrderData->shipping_phone }}</p>
                                <p class="mb-0">{{ $OrderData->shipping_email }}</p>
                            @endif
                            
                            
                            
                        </div>
                    </div>
                    
                    
                    @if ($coupon_code_info)
                        <div class="card mb-6">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between">
                                    <h5 class="mb-1">Coupon Code -: <b>{{ $coupon_code_info->coupon_code }}</b></h5>
                                </div>
                                <p class="mb-1">📅 Valid From :
                                    {{ \Carbon\Carbon::parse($coupon_code_info->valid_from)->format('F d, Y') }} <br> 📅
                                    Valid
                                    Till : {{ \Carbon\Carbon::parse($coupon_code_info->valid_till)->format('F d, Y') }}
                                </p>
                                <p class="mb-1">🏷️ Discount Type : {{ $coupon_code_info->discount_type }}</p>

                                @if ($coupon_code_info->discount_type == 'Percentage')
                                    <p class="mb-1">💰 Discount : {{ $coupon_code_info->discount . '% Off' }}</p>
                                @else
                                    <p class="mb-1">💰 Discount : {{ 'Flat ₹' . $coupon_code_info->discount . ' Off' }}
                                    </p>
                                @endif


                                <div class="d-flex justify-content-between">
                                    <h6 class="mb-1">Discount On This Order -: ₹ {{ $OrderData->discount_amount }}</h6>
                                </div>
                            </div>
                        </div>
                    @endif


                    @if ($OrderData->order_status == 2 || $OrderData->order_status == 4)
                        @if (!$isCodPayment)
                            <div class="card mb-6"
                                style="border: 2px solid #dc3545;border-radius: 12px;background: #fff5f5;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1"><b>Total Refund</b></h6>
                                            <p class="mb-2">₹{{ (float)$OrderData->final_amount - (float)$OrderData->delivery_charges }} will be refunded to the customer via Razorpay.</p>
                                        </div>
                                        @if ($isReturnOrder && $returnActivity >= 21)
                                            @if (!$refundAlreadyDone)
                                                <button type="button" class="btn btn-sm btn-danger ms-2"
                                                    onclick="initiateOnlineRefund({{ (int) $OrderData->order_id }}, {{ $OrderData->final_amount }})">
                                                    <i class="bx bx-credit-card"></i> Approve Refund
                                                </button>
                                            @else
                                                <span class="badge bg-success py-2 px-3">Refund Done</span>
                                            @endif
                                        @endif
                                    </div>
                                    @if ($refundAlreadyDone && !empty($OrderData->refund_response_data))
                                        @php
                                            $rd = is_array($OrderData->refund_response_data)
                                                ? $OrderData->refund_response_data
                                                : json_decode($OrderData->refund_response_data, true);
                                            $rdId = $rd['id'] ?? ($rd['items'][0]['id'] ?? null);
                                        @endphp
                                        @if ($rdId)
                                            <p class="mb-0 text-success" style="font-size:12px;"><i class="bx bx-check"></i> Razorpay Refund ID: <strong>{{ $rdId }}</strong></p>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="card mb-6"
                                style="border: 2px solid #dc3545;border-radius: 12px;background: #fff5f5;">
                                <div class="card-body">
                                    <h6 class="mb-1"><b>Cash on Delivery Order</b></h6>
                                    <p class="mb-0">Manual refund required. Use the customer's bank/UPI details below.</p>
                                </div>
                            </div>
                        @endif
                    @endif

                    @if ($isCodPayment && $isReturnOrder)
                        <div class="card mb-6">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="card-title m-0">Customer Refund Details</h5>
                                @if ($returnActivity >= 21)
                                    <button type="button" class="btn btn-sm btn-primary"
                                        onclick="openCodRefundModal({{ (int) $OrderData->order_id }})"
                                        {{ !empty($refundDetail) && !empty($refundDetail->transaction_id) ? 'disabled' : '' }}>
                                        <i class="bx bx-plus"></i> Add Refund Details
                                    </button>
                                @endif
                            </div>
                            <div class="card-body">
                                @if (!empty($refundDetail))
                                    <p class="mb-1"><strong>Type:</strong> {{ strtoupper($refundDetail->refund_type) }}</p>
                                    @if ($refundDetail->refund_type === 'bank')
                                        <p class="mb-1"><strong>Account Holder:</strong> {{ $refundDetail->account_holder_name }}</p>
                                        <p class="mb-1"><strong>Bank Name:</strong> {{ $refundDetail->bank_name }}</p>
                                        <p class="mb-1"><strong>Account No.:</strong> {{ $refundDetail->account_number }}</p>
                                        <p class="mb-1"><strong>IFSC:</strong> {{ $refundDetail->ifsc_code }}</p>
                                    @else
                                        <p class="mb-1"><strong>UPI ID:</strong> {{ $refundDetail->upi_id }}</p>
                                    @endif

                                    @if (!empty($refundDetail->transaction_id))
                                        <div class="alert alert-success py-2 mt-2 mb-0">
                                            <i class="bx bx-check-circle"></i>
                                            <strong>Refund Transaction ID:</strong> {{ $refundDetail->transaction_id }}
                                        </div>
                                    @else
                                        <div class="alert alert-warning py-2 mt-2 mb-0">
                                            <i class="bx bx-info-circle"></i> Transfer funds to the above account and record the UTR/Transaction ID.
                                        </div>
                                    @endif
                                @else
                                    <p class="mb-0 text-muted"><i class="bx bx-time-five"></i> Customer has not submitted refund bank/UPI details yet.</p>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>

          


            <!-- Update-order-activity modal removed: carrier timeline only -->
        </div>
        <!-- / Content -->

        {{-- Manual Pickup AWB Modal --}}
        <div class="modal fade" id="setPickupAwbModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title"><i class="bx bx-barcode me-2"></i>Set Pickup AWB Manually</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="set_awb_order_id">
                        <div class="alert alert-info py-2 mb-3">
                            <i class="bx bx-info-circle me-1"></i>
                            Create a <strong>Reverse Pickup</strong> in your <a href="https://app.delhivery.com" target="_blank">Delhivery dashboard</a>, then paste the AWB number here.
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Delhivery AWB Number <span class="text-danger">*</span></label>
                            <input type="text" id="set_awb_number" class="form-control form-control-lg"
                                placeholder="e.g. 1234567890123">
                            <small class="text-muted">Enter the AWB / waybill number from Delhivery after creating the pickup.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-warning" onclick="savePickupAwb()">
                            <i class="bx bx-save me-1"></i> Save AWB
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="codRefundTxnModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title"><i class="bx bx-money me-2"></i>Record Manual Refund</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="cod_refund_order_id">

                        {{-- Customer bank/UPI details --}}
                        @if (!empty($refundDetail))
                            <div class="alert alert-info mb-4 py-3">
                                <h6 class="alert-heading mb-2"><i class="bx bx-user me-1"></i>Customer Refund Account</h6>
                                @if ($refundDetail->refund_type === 'bank')
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <small class="text-muted d-block">Account Holder</small>
                                            <strong>{{ $refundDetail->account_holder_name }}</strong>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted d-block">Bank Name</small>
                                            <strong>{{ $refundDetail->bank_name }}</strong>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted d-block">Account Number</small>
                                            <strong>{{ $refundDetail->account_number }}</strong>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted d-block">IFSC Code</small>
                                            <strong>{{ $refundDetail->ifsc_code }}</strong>
                                        </div>
                                    </div>
                                @else
                                    <small class="text-muted d-block">UPI ID</small>
                                    <strong style="font-size:16px;">{{ $refundDetail->upi_id }}</strong>
                                @endif
                                <hr class="my-2">
                                <small class="text-muted">Refund Amount: </small>
                                <strong class="text-danger">₹{{ $OrderData->final_amount }}</strong>
                            </div>
                        @else
                            <div class="alert alert-warning mb-4">
                                <i class="bx bx-info-circle me-1"></i>
                                Customer has not submitted their bank/UPI details yet. You can still record a transaction ID manually.
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label fw-semibold">UTR / Transaction ID <span class="text-danger">*</span></label>
                            <input type="text" id="cod_refund_transaction_id" class="form-control form-control-lg"
                                placeholder="Enter UTR number or transaction ID after transferring funds">
                            <small class="text-muted">Enter the bank UTR / UPI transaction reference number after completing the transfer.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" onclick="saveCodRefundTransaction()">
                            <i class="bx bx-save me-1"></i> Save & Mark Refunded
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <script>
        function CancelOrder() {

            Swal.fire({
                title: 'Cancel this order?',
                text: 'The order will be cancelled in admin panel and Delhivery portal.',
                icon: 'warning',
                input: 'textarea',
                inputLabel: 'Cancellation Reason',
                inputPlaceholder: 'Enter reason for cancellation...',
                inputAttributes: {
                    'aria-label': 'Cancellation reason'
                },
                showCancelButton: true,
                confirmButtonText: 'Yes, cancel order',
                customClass: {
                    confirmButton: 'btn btn-danger me-3',
                    cancelButton: 'btn btn-label-secondary'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    var order_id = document.getElementById("order_id").value;

                    var data = {
                        'order_id': order_id,
                        'cancel_reason': result.value || 'Cancelled by admin',
                    }


                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        type: "POST",
                        url: base_url + 'cancel-order-action',
                        data: data,
                        dataType: "json",
                        success: function(response) {
                            console.log(response);
                            if (response.status == '1') {
                                toastr.success(response.message, 'Success');

                                setTimeout(function() {
                                    var cancelledUrl = document.getElementById('cancelled_order_url');
                                    window.location.href = cancelledUrl ? cancelledUrl.value : window.location.href;
                                }, 1000);

                            } else {
                                toastr.error(response.message, 'Error');
                            }
                        },
                        error: function(xhr) {
                            var msg = 'Something went wrong while cancelling the order.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                msg = xhr.responseJSON.message;
                            }
                            toastr.error(msg, 'Error');
                        }
                    });
                    return false;
                }
            });


        }

        function approveReplacementFromView(order_id) {
            Swal.fire({
                title: 'Approve replacement request?',
                text: 'A new replacement order will be created for this customer.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, approve',
                customClass: {
                    confirmButton: 'btn btn-success me-3',
                    cancelButton: 'btn btn-label-secondary'
                }
            }).then((result) => {
                if (!result.isConfirmed) return;

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: 'POST',
                    url: base_url + 'order-replacment-request-action',
                    data: { flag: 'Approve-Replacement', order_id: order_id },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status == '1') {
                            toastr.success(response.message, 'Success');
                            setTimeout(function() { window.location.reload(); }, 800);
                        } else {
                            toastr.error(response.message, 'Error');
                        }
                    },
                    error: function() {
                        toastr.error('Something went wrong!', 'Error');
                    }
                });
            });
        }

        function approveReturnFromView(order_id) {
            Swal.fire({
                title: 'Approve return request?',
                text: 'Pickup for return shipment will be scheduled via Delhivery.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, approve',
                customClass: {
                    confirmButton: 'btn btn-success me-3',
                    cancelButton: 'btn btn-label-secondary'
                }
            }).then((result) => {
                if (!result.isConfirmed) return;

                Swal.fire({
                    title: 'Processing...',
                    text: 'Approving return and scheduling pickup. Please wait.',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: 'POST',
                    url: base_url + 'order-return-request-action',
                    data: { flag: 'Approve-Return', order_id: order_id },
                    dataType: 'json',
                    success: function(response) {
                        Swal.close();
                        if (response.status == '1') {
                            if (response.awb) {
                                toastr.success(response.message, 'Approved & Pickup Scheduled');
                            } else {
                                // Return approved but Delhivery pickup failed
                                toastr.warning(response.message, 'Return Approved — Delhivery Pickup Failed');
                            }
                            setTimeout(function() { window.location.reload(); }, 1500);
                        } else {
                            toastr.error(response.message, 'Error');
                        }
                    },
                    error: function() {
                        Swal.close();
                        toastr.error('Something went wrong!', 'Error');
                    }
                });
            });
        }

        function initiateOnlineRefund(order_id, amount) {
            Swal.fire({
                title: 'Initiate Razorpay Refund?',
                html: 'This will refund <strong>₹' + amount + '</strong> to the customer via Razorpay.<br><small class="text-muted">This action cannot be undone.</small>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Refund Now',
                cancelButtonText: 'Cancel',
                customClass: {
                    confirmButton: 'btn btn-danger me-3',
                    cancelButton: 'btn btn-label-secondary'
                }
            }).then((result) => {
                if (!result.isConfirmed) return;

                // Show loading
                Swal.fire({
                    title: 'Processing...',
                    text: 'Initiating refund on Razorpay. Please wait.',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });

                $.ajaxSetup({
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                });

                $.ajax({
                    type: 'POST',
                    url: base_url + 'order-return-request-action',
                    data: { order_id: order_id, flag: 'Approve-Refund'},
                    dataType: 'json',
                    success: function(response) {
                        Swal.close();
                        if (response.status == '1') {
                            toastr.success(response.message || 'Refund initiated successfully!', 'Refund Success');
                            setTimeout(function() { window.location.reload(); }, 1200);
                        } else {
                            toastr.error(response.message || 'Refund failed.', 'Error');
                        }
                    },
                    error: function(xhr) {
                        Swal.close();
                        toastr.error('Server error. Please try again.', 'Error');
                    }
                });
            });
        }


        // Order-activity update removed — carrier is authoritative for timeline.

        // Sync return shipment status from Delhivery on demand.
        // Shows Swal loading spinner, calls GET /sync-return-status/{order_id},
        // then toastr notification and page reload.
        function syncReturnStatus(order_id) {
            Swal.fire({
                title: 'Checking Status…',
                text: 'Querying Delhivery for latest pickup status.',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            $.ajax({
                type: 'GET',
                url: base_url + 'sync-return-status/' + order_id,
                dataType: 'json',
                success: function(response) {
                    Swal.close();
                    if (response.status == '1') {
                        toastr.success(
                            'Delhivery status: ' + response.delhivery_status +
                            ' | Activity: ' + response.order_activity,
                            'Status Updated'
                        );
                        setTimeout(function() { window.location.reload(); }, 1200);
                    } else {
                        toastr.warning(response.message || 'No update from Delhivery.', 'Status Check');
                    }
                },
                error: function() {
                    Swal.close();
                    toastr.error('Could not reach server. Try again.', 'Error');
                }
            });
        }

        // Approve refund for pre-paid return orders (activity >= 23).
        // Confirms via Swal, then POSTs Approve-Refund flag, initiates Razorpay refund.
        function approveRefund(order_id) {
            Swal.fire({
                title: 'Approve Refund?',
                html: 'This will initiate a Razorpay refund for the customer.<br><small class="text-muted">This action cannot be undone.</small>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Refund Now',
                cancelButtonText: 'Cancel',
                customClass: {
                    confirmButton: 'btn btn-danger me-3',
                    cancelButton: 'btn btn-label-secondary'
                }
            }).then((result) => {
                if (!result.isConfirmed) return;

                Swal.fire({
                    title: 'Processing…',
                    text: 'Initiating refund on Razorpay. Please wait.',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });

                $.ajaxSetup({
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                });

                $.ajax({
                    type: 'POST',
                    url: base_url + 'order-return-request-action',
                    data: { flag: 'Approve-Refund', order_id: order_id },
                    dataType: 'json',
                    success: function(response) {
                        Swal.close();
                        if (response.status == '1') {
                            toastr.success(response.message, 'Refund Approved');
                            setTimeout(function() { window.location.reload(); }, 1200);
                        } else {
                            toastr.error(response.message || 'Refund failed.', 'Error');
                        }
                    },
                    error: function() {
                        Swal.close();
                        toastr.error('Server error. Please try again.', 'Error');
                    }
                });
            });
        }

        function openSetAwbModal(order_id) {
            document.getElementById('set_awb_order_id').value = order_id;
            document.getElementById('set_awb_number').value = '';
            $('#setPickupAwbModal').modal('show');
        }

        function savePickupAwb() {
            var order_id = document.getElementById('set_awb_order_id').value;
            var awb = document.getElementById('set_awb_number').value.trim();

            if (awb.length < 1) {
                toastr.error('Please enter the AWB number.', 'Error');
                return false;
            }

            $.ajaxSetup({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
            });

            $.ajax({
                type: 'POST',
                url: base_url + 'order-return-request-action',
                data: { flag: 'Set-Pickup-AWB', order_id: order_id, awb_no: awb },
                dataType: 'json',
                success: function(response) {
                    if (response.status == '1') {
                        toastr.success(response.message, 'AWB Saved');
                        $('#setPickupAwbModal').modal('hide');
                        setTimeout(function() { window.location.reload(); }, 700);
                    } else {
                        toastr.error(response.message, 'Error');
                    }
                },
                error: function() {
                    toastr.error('Something went wrong!', 'Error');
                }
            });
        }

        function openCodRefundModal(order_id) {
            document.getElementById('cod_refund_order_id').value = order_id;
            document.getElementById('cod_refund_transaction_id').value = '';
            $('#codRefundTxnModal').modal('show');
        }

        function saveCodRefundTransaction() {
            var order_id = document.getElementById('cod_refund_order_id').value;
            var transaction_id = document.getElementById('cod_refund_transaction_id').value.trim();

            if (transaction_id.length < 1) {
                toastr.error('Please enter transaction ID.', 'Error');
                return false;
            }

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: 'POST',
                url: base_url + 'order-return-request-action',
                data: {
                    flag: 'Add-COD-Refund-Details',
                    order_id: order_id,
                    transaction_id: transaction_id
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');
                        $('#codRefundTxnModal').modal('hide');
                        setTimeout(function() { window.location.reload(); }, 700);
                    } else {
                        toastr.error(response.message, 'Error');
                    }
                },
                error: function() {
                    toastr.error('Something went wrong!', 'Error');
                }
            });
        }


    </script>
    @include('invoices.partials.invoice-print-script')
@endsection
