@extends('./include.layout')

@section('content')
    <script>
        Page_id = "Dashboard-Orders";
    </script>

    @include('include.dashboard-theme')

    <style>
        /* ── Mobile order cards (shown only ≤767px, hidden on desktop) ── */
        .mob-order-list { display: none; }

        @media (max-width: 767px) {
            /* Hide desktop table, show card list */
            .belzzo-dash-table { display: none; }
            .mob-order-list { display: grid; gap: 12px; }

            .mob-order-card {
                background: #fff;
                border: 1px solid #edf1f7;
                border-radius: 20px;
                padding: 16px 18px;
                display: grid;
                grid-template-columns: 1fr auto;
                gap: 4px 12px;
                align-items: start;
            }

            .mob-order-ref {
                font-size: 15px;
                font-weight: 800;
                color: #17213a;
                text-decoration: none;
                grid-column: 1;
            }

            .mob-order-pill-wrap {
                grid-column: 2;
                grid-row: 1 / 3;
                display: flex;
                align-items: center;
            }

            .mob-order-date {
                font-size: 12px;
                color: #8ea0bf;
                font-weight: 600;
                grid-column: 1;
            }

            .mob-order-footer {
                grid-column: 1 / -1;
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-top: 10px;
                padding-top: 10px;
                border-top: 1px solid #f0f3f8;
            }

            .mob-order-amount {
                font-size: 16px;
                font-weight: 800;
                color: #17213a;
            }

            .mob-order-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 9px 20px;
                border-radius: 999px;
                background: #18233d;
                color: #fff !important;
                font-size: 11px;
                font-weight: 800;
                letter-spacing: 0.14em;
                text-transform: uppercase;
                text-decoration: none;
            }
        }
    </style>

    <div class="page-content belzzo-dash-shell">
        <div class="container belzzo-dash-container">
            <div class="belzzo-dash-hero">
                <div>
                    <span class="belzzo-dash-kicker">Dashboard Archive</span>
                    <h1 class="belzzo-dash-title">Order <em>History</em></h1>
                    <p class="belzzo-dash-subtitle">Every purchase, progress update, and order detail in one place.</p>
                </div>

                <div class="belzzo-dash-panel belzzo-dash-metric">
                    <div class="belzzo-dash-eyebrow">Orders Overview</div>
                    <div class="belzzo-dash-big">{{ $Orders->total() }}</div>
                    <div class="belzzo-dash-progress"><span style="width: 78%;"></span></div>
                </div>
            </div>

            <div class="belzzo-dash-grid">
                <aside>
                    @include('include.dashboard-profile')
                </aside>

                <section>
                    <div class="belzzo-dash-head">
                        <h2 class="belzzo-dash-section-title">All Orders</h2>
                    </div>

                    {{-- Desktop table --}}
                    <div class="belzzo-dash-table">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Date Purchased</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($Orders as $order)
    @php
        $statusLabel = 'Unknown';
        $statusClass = 'neutral';

        if ($order->order_status == 1) {
            $statusLabel = match ((int) $order->order_activity) {
                1 => 'Order Placed',
                2 => 'Ready for Shipment',
                3 => 'Picked Up',
                4 => 'In Transit',
                5 => 'Out for Delivery',
                6 => 'Delivered',
                default => 'Unknown',
            };
            $statusClass = 'live';
        } elseif ($order->order_status == 2) {
            $statusLabel = \App\Models\tbl_order::cancelledStatusLabelFor(
                $order->payment_mode ?? null,
                (int) $order->order_activity
            );
            $statusClass = 'cancelled';
        } elseif ($order->order_status == 3) {
            $statusLabel = 'Replacement';
            $statusClass = 'live';
        } elseif ($order->order_status == 4) {
            [$statusLabel, $statusClass] = match (true) {
                (int) $order->order_activity >= 26 || $order->refund_status == 2 => ['Refund Completed', 'live'],
                (int) $order->order_activity >= 25 => ['Refund Initiated',   'live'],
                (int) $order->order_activity >= 24 => ['Item Received',       'live'],
                (int) $order->order_activity >= 23 => ['Picked Up',           'live'],
                (int) $order->order_activity >= 22 => ['Pickup Scheduled',    'live'],
                (int) $order->order_activity >= 21 => ['Return Approved',     'live'],
                default                             => ['Return Requested',    'cancelled'],
            };
        }
    @endphp

    <tr class="align-middle">
        <td>
            <a href="{{ url('dashboard/order-details/' . rtrim(base64_encode($order->order_status), '=') . '/' . rtrim(base64_encode($order->order_id), '=')) }}">
                #{{ $order->order_no }}
            </a>
        </td>
        <td>{{ \Carbon\Carbon::parse($order->order_date)->format('F d, Y') }}</td>
        <td><strong>&#8377; {{ number_format($order->final_amount, 2) }}</strong></td>
        <td><span class="belzzo-dash-pill {{ $statusClass }}">{{ $statusLabel }}</span></td>
        <td>
    <a class="belzzo-dash-btn"
       href="{{ url('dashboard/order-details/' . rtrim(base64_encode($order->order_status), '=') . '/' . rtrim(base64_encode($order->order_id), '=')) }}">
        Details
    </a>
</td>
    </tr>

@empty
    <tr>
        <td colspan="5" class="text-center py-4">
            <strong>No Orders Found</strong>
        </td>
    </tr>
@endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Mobile card list --}}
                    <div class="mob-order-list">
                        @foreach ($Orders as $order)
                            @php
                                $statusLabel = 'Unknown';
                                $statusClass = 'neutral';

                                if ($order->order_status == 1) {
                                    $statusLabel = match ((int) $order->order_activity) {
                                        1 => 'Order Placed',
                                        2 => 'Ready for Shipment',
                                        3 => 'Picked Up',
                                        4 => 'In Transit',
                                        5 => 'Out for Delivery',
                                        6 => 'Delivered',
                                        default => 'Unknown',
                                    };
                                    $statusClass = 'live';
                                } elseif ($order->order_status == 2) {
                                    $statusLabel = \App\Models\tbl_order::cancelledStatusLabelFor(
                                        $order->payment_mode ?? null,
                                        (int) $order->order_activity
                                    );
                                    $statusClass = 'cancelled';
                                } elseif ($order->order_status == 3) {
                                    $statusLabel = 'Replacement';
                                    $statusClass = 'live';
                                } elseif ($order->order_status == 4) {
                                    [$statusLabel, $statusClass] = match (true) {
                                        (int) $order->order_activity >= 26 || $order->refund_status == 2 => ['Refund Completed', 'live'],
                                        (int) $order->order_activity >= 25 => ['Refund Initiated',   'live'],
                                        (int) $order->order_activity >= 24 => ['Item Received',       'live'],
                                        (int) $order->order_activity >= 23 => ['Picked Up',           'live'],
                                        (int) $order->order_activity >= 22 => ['Pickup Scheduled',    'live'],
                                        (int) $order->order_activity >= 21 => ['Return Approved',     'live'],
                                        default                             => ['Return Requested',    'cancelled'],
                                    };
                                }
                            @endphp
                            <div class="mob-order-card">
                                <a class="mob-order-ref" href="{{ url('dashboard/order-details/' . base64_encode($order->order_status) . '/' . base64_encode($order->order_id)) }}">#{{ $order->order_no }}</a>
                                <div class="mob-order-pill-wrap">
                                    <span class="belzzo-dash-pill {{ $statusClass }}">{{ $statusLabel }}</span>
                                </div>
                                <div class="mob-order-date">{{ \Carbon\Carbon::parse($order->order_date)->format('M d, Y') }}</div>
                                <div class="mob-order-footer">
                                    <span class="mob-order-amount">&#8377;{{ number_format($order->final_amount, 2) }}</span>
                                    <a class="mob-order-btn" href="{{ url('dashboard/order-details/' . base64_encode($order->order_status) . '/' . base64_encode($order->order_id)) }}">Details</a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="justify-content-center mt-4">
                        {{ $Orders->links('pagination::bootstrap-5') }}
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection
