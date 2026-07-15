@extends('include.layout')
@section('content')
    <script>
        Page_id = "Dashboard-Return-Request";
    </script>

    @include('include.dashboard-theme')

    <style>
        /* ── Mobile responsive table ── */
        @media (max-width: 767px) {
            .belzzo-dash-grid > section {
                min-width: 0;
            }

            .belzzo-dash-table {
                padding: 14px 10px;
                border-radius: 20px;
                min-width: 0;
            }

            .belzzo-dash-table .table-responsive {
                border: 0;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                padding-bottom: 4px;
            }

            .belzzo-dash-table .table-responsive::-webkit-scrollbar {
                height: 4px;
            }

            .belzzo-dash-table .table-responsive::-webkit-scrollbar-thumb {
                background: #d4d9e4;
                border-radius: 4px;
            }

            .belzzo-dash-table .table {
                width: 100%;
                margin-bottom: 0;
                font-size: 13px;
            }

            .belzzo-dash-table th {
                font-size: 10px;
                letter-spacing: 0.12em;
                padding: 0 8px 10px;
                white-space: nowrap;
            }

            .belzzo-dash-table td {
                padding: 14px 8px;
                font-size: 13px;
                white-space: nowrap;
            }

            .belzzo-dash-table td a {
                font-size: 13px;
            }

            .belzzo-dash-table .belzzo-dash-pill {
                font-size: 9px;
                padding: 6px 10px;
                letter-spacing: 0.1em;
            }

            .belzzo-dash-table .belzzo-dash-btn {
                min-height: 38px;
                padding: 8px 16px;
                font-size: 10px;
                letter-spacing: 0.1em;
            }

            .belzzo-dash-table th,
            .belzzo-dash-table td {
                border-bottom-color: #f2f4f8;
            }

            .belzzo-dash-table td:first-child a {
                color: #eb5b99;
            }
        }
    </style>

    <div class="page-content belzzo-dash-shell">
        <div class="container belzzo-dash-container">
            <div class="belzzo-dash-hero">
                <div>
                    <span class="belzzo-dash-kicker">Aftercare</span>
                    <h1 class="belzzo-dash-title">Return <em>Requests</em></h1>
                    <p class="belzzo-dash-subtitle">Review eligible orders and start returns in the same dashboard style.</p>
                </div>

                <div class="belzzo-dash-panel belzzo-dash-metric">
                    <div class="belzzo-dash-eyebrow">Eligible Orders</div>
                    <div class="belzzo-dash-big">{{ $Orders->total() }}</div>
                    <div class="belzzo-dash-progress"><span style="width: 64%;"></span></div>
                </div>
            </div>

            <div class="belzzo-dash-grid">
                <aside>
                    @include('include.dashboard-profile')
                </aside>

                <section>
                    <div class="belzzo-dash-head">
                        <h2 class="belzzo-dash-section-title">Request For Product Return</h2>
                    </div>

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
                                    @foreach ($Orders as $order)
                                        @php
                                            $statusClass = $order->order_status == 1 ? 'live' : ($order->order_status == 2 || $order->order_status == 4 ? 'cancelled' : 'neutral');
                                        @endphp
                                        <tr class="align-middle">
                                            <td><a href="{{ url('dashboard/order-details/' . base64_encode($order->order_status) . '/' . base64_encode($order->order_id)) }}">#{{ $order->order_no }}</a></td>
                                            <td>{{ \Carbon\Carbon::parse($order->order_date)->format('F d, Y') }}</td>
                                            <td><strong>&#8377; {{ number_format($order->final_amount, 2) }}</strong></td>
                                            <td><span class="belzzo-dash-pill {{ $statusClass }}">{{ $order->step_name }}</span></td>
                                            <td><a class="belzzo-dash-btn" href="{{ url('dashboard/order-details/' . base64_encode($order->order_status) . '/' . base64_encode($order->order_id)) }}">View</a></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="justify-content-center mt-4">
                        {{ $Orders->links('pagination::bootstrap-5') }}
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection
