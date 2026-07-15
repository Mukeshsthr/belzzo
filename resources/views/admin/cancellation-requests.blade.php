@extends('admin.include.layout')
@section('admin-content')
    <script>
            page_active_id = "Cancellation-Request";
        </script>
    
    <style>
        #cancellationTabs .nav-link {
            color: #6c757d;
            border: 1px solid transparent;
            border-radius: 0.25rem 0.25rem 0 0;
            padding: 0.5rem 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        #cancellationTabs .nav-link:hover {
            background-color: #f8f9fa;
            border-color: #dee2e6 #dee2e6 #fff;
        }
        
        #cancellationTabs .nav-link.active {
            color: #495057;
            background-color: #fff;
            border-color: #dee2e6 #dee2e6 #fff;
            font-weight: 600;
        }
        
        #cancellationTabs {
            border-bottom: 1px solid #dee2e6;
        }
    </style>
    
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card">
            <div class="card-header p-4">
                <h5 class="card-title mb-0">Cancellation Requests</h5>
                <p class="text-muted mb-0 mt-1" style="font-size: 13px;">
                    <i class="fas fa-info-circle"></i> Orders are automatically updated every minute
                </p>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <ul class="nav nav-tabs mb-3" id="cancellationTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-type="pending" href="#">
                            <i class="fas fa-clock"></i>&nbsp; Pending Refund
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-type="completed" href="#">
                            <i class="fas fa-check-circle"></i>&nbsp; Complete Refund
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-type="cod" href="#">
                            <i class="fas fa-money-bill-wave"></i>&nbsp; Cash on Delivery
                        </a>
                    </li>
                </ul>
                
                <table id="CancellationRequestsDataTable" class="table table-sm table-striped table-hover">
                    <thead class="border-top">
                        <tr>
                            <th>Cancellation ID</th>
                            <th>Sales Invoice No.</th>
                            <th>Customer Name</th>
                            <th>Cancellation Date</th>
                            <th>Total Refund Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- / Content -->

    <!-- Issue Refund Modal -->
    <div class="modal fade" id="issueRefundModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Issue Refund</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="issueRefundBody">
                        <p><strong>Order:</strong> <span id="ir_order_no"></span></p>
                        <p><strong>Amount:</strong> <span id="ir_amount"></span></p>
                        <p><strong>Payment Method:</strong> <span id="ir_payment_method"></span></p>
                        <div id="ir_payment_details" class="card p-2 mt-2" style="background:#fafafa;border:1px solid #eee;">
                            <div><strong>Method:</strong> <span id="ir_pd_method">-</span></div>
                            <div><strong>VPA:</strong> <span id="ir_pd_vpa">-</span></div>
                            <div><strong>Bank/UPI Payer:</strong> <span id="ir_pd_bank">-</span></div>
                            <div><strong>Payment ID:</strong> <span id="ir_pd_pid">-</span></div>
                        </div>
                        <input type="hidden" id="ir_order_id" value="">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" id="ir_submit" class="btn btn-primary">Submit Refund</button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Refund Details Modal -->
    <div class="modal fade" id="viewRefundModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Refund Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="viewRefundBody">
                        <p><strong>Order:</strong> <span id="vd_order_no"></span></p>
                        <p><strong>Original Payment:</strong> <span id="vd_payment_method"></span></p>
                        <div class="row gx-2 gy-2">
                            <div class="col-12 col-md-6">
                                <div class="card p-3" style="border:1px solid #e9ecef;">
                                    <h6 class="mb-2">Refund Summary</h6>
                                    <div><strong>Refund ID:</strong> <span id="vd_refund_id">-</span></div>
                                    <div><strong>Status:</strong> <span id="vd_refund_status">-</span></div>
                                    <div><strong>Amount:</strong> <span id="vd_refund_amount">-</span></div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="card p-3" style="border:1px solid #e9ecef;">
                                    <h6 class="mb-2">Timing</h6>
                                    <div><strong>Issued on:</strong> <span id="vd_issued_on">-</span></div>
                                    <div><strong>Expected deposit by:</strong> <span id="vd_expected_deposit">-</span></div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="card p-3 mt-2" style="border:1px solid #e9ecef;">
                                    <h6 class="mb-2">Original Payment</h6>
                                    <div><strong>Method:</strong> <span id="vd_payment_method_fmt">-</span></div>
                                    <div><strong>UPI/VPA:</strong> <span id="vd_payment_vpa">-</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var currentType = 'pending';

            function encodeOrderSegment(value) {
                return btoa(String(value)).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
            }

            function adminViewOrderUrl(orderId, orderStatus) {
                return '{{ url('/admin/view-order') }}/' + encodeOrderSegment(orderStatus || 2) + '/' + encodeOrderSegment(orderId);
            }

            var table = $('#CancellationRequestsDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ url('/admin/cancellation-requests-action') }}',
                    type: 'POST',
                    data: function (d) {
                        d._token = '{{ csrf_token() }}';
                        d.flag = 'List';
                        d.type = currentType; // Add type parameter
                    }
                },
                columns: [
                    { data: 'cancel_id', name: 'cancel_id' },
                    { data: 'order_no', name: 'order_no' },
                    { data: 'name', name: 'name' },
                    { data: 'cancel_date', name: 'cancel_date', render: function(data) { return formatDateToSimple(data); } },
                    { data: 'final_amount', name: 'final_amount', render: function (data) { return '₹ ' + parseFloat(data).toFixed(2); } },
                    { data: null, orderable: false, searchable: false, render: function (row) {
                        // Status column - determine status based on order_activity and payment_mode
                        var orderActivity = row.order_activity ? parseInt(row.order_activity) : 1;
                        var paymentMode = (row.payment_mode || '').toString().toLowerCase();
                        
                        // For COD orders
                        if (paymentMode === 'cod' || paymentMode === 'cash on delivery' || paymentMode === 'cash on delevery') {
                            if (orderActivity >= 2) {
                                return '<span class="badge bg-success"><i class="fas fa-check-circle"></i> Order Cancelled</span>';
                            }
                            return '<span class="badge bg-info"><i class="fas fa-money-bill-wave"></i> COD Order</span>';
                        }
                        
                        // For prepaid orders - based on order_activity
                        switch (orderActivity) {
                            case 1:
                                return '<span class="badge bg-warning"><i class="fas fa-exclamation-circle"></i> Cancellation Requested</span>';
                            case 2:
                                return '<span class="badge bg-info"><i class="fas fa-sync-alt"></i> Refund Processing</span>';
                            case 3:
                                return '<span class="badge bg-success"><i class="fas fa-check-circle"></i> Refund Completed</span>';
                            case 4:
                                return '<span class="badge bg-success"><i class="fas fa-check-circle"></i> Order Cancelled</span>';
                            default:
                                return '<span class="badge bg-secondary"><i class="fas fa-info-circle"></i> Pending</span>';
                        }
                    } },
                    { data: null, orderable: false, searchable: false, render: function (row) {
                        // Actions column - show modal buttons based on tab + view icon
                        var html = '';
                        var orderActivity = row.order_activity ? parseInt(row.order_activity) : 1;
                        var paymentMode = (row.payment_mode || '').toString().toLowerCase();
                        
                        // Add modal buttons based on current tab
                        if (currentType === 'pending') {
                            // Pending Refund tab - show Issue Refund button (only for non-COD)
                            if (paymentMode !== 'cod') {
                                html += '<button class="btn btn-sm btn-primary issue-refund me-1" data-orderid="' + row.order_id + '" title="Issue Refund"><i class="fas fa-money-check-alt"></i></button>';
                            }
                        } else if (currentType === 'completed') {
                            // Complete Refund tab - show View Details button
                            html += '<button class="btn btn-sm btn-info view-details me-1" data-orderid="' + row.order_id + '" title="View Refund Details"><i class="fas fa-info-circle"></i></button>';
                        }
                        // COD tab - no modal button needed
                        
                        // Always show view icon
                        html += '<a class="btn btn-sm btn-outline-primary" href="' + adminViewOrderUrl(row.order_id, 2) + '" title="View Order Details"><i class="fas fa-eye"></i></a>';
                        
                        return html;
                    } }
                ]
            });

            // Helper: format Date to '12 Jan 2025' style
            function formatDateToSimple(input) {
                if (!input) return '-';
                try {
                    var d;
                    if (typeof input === 'number') {
                        // assume timestamp in seconds
                        d = new Date(input * 1000);
                    } else if (/^\d+$/.test(input)) {
                        // numeric string
                        d = new Date(parseInt(input, 10) * 1000);
                    } else {
                        d = new Date(input);
                    }
                    if (isNaN(d.getTime())) return input;
                    var day = d.getDate();
                    var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                    var mon = months[d.getMonth()];
                    var year = d.getFullYear();
                    return day + ' ' + mon + ' ' + year;
                } catch (e) {
                    return input;
                }
            }

            // Issue Refund click
            $(document).on('click', '.issue-refund', function () {
                var orderId = $(this).data('orderid');
                $('#ir_order_id').val(orderId);
                // fetch payment info
                $.post('{{ config('app.url') }}admin/admin-get-payment-info', {_token: '{{ csrf_token() }}', order_id: orderId}, function (res) {
                    if (res.status === 1) {
                        var d = res.data;
                        $('#ir_order_no').text(d.order_no);
                        $('#ir_amount').text('₹ ' + parseFloat(d.final_amount).toFixed(2));
                        var pm = d.payment_mode || '';
                        if (d.response_data) {
                            var rd = d.response_data;
                            // Try to pick a friendly payment method name
                            if (rd.method) pm = rd.method;
                            if (rd.vpa) pm += ' (VPA: ' + rd.vpa + ')';
                        }
                        $('#ir_payment_method').text(pm);
                        // populate payment details card
                        try {
                            var rd = d.response_data || {};
                            $('#ir_pd_method').text(rd.method || rd.payment_method || '-');
                            $('#ir_pd_vpa').text(rd.vpa || rd.upi || '-');
                            $('#ir_pd_bank').text(rd.bank || rd.payer_account_type || '-');
                            $('#ir_pd_pid').text(d.razorpay_payment_id || rd.id || '-');
                        } catch (e) {
                            $('#ir_pd_method').text('-');
                            $('#ir_pd_vpa').text('-');
                            $('#ir_pd_bank').text('-');
                            $('#ir_pd_pid').text('-');
                        }
                        var modal = new bootstrap.Modal(document.getElementById('issueRefundModal'));
                        modal.show();
                    } else {
                        alert(res.message || 'Could not fetch payment info');
                    }
                }, 'json').fail(function () { alert('Server error'); });
            });

            // Submit refund
            $('#ir_submit').on('click', function () {
                var orderId = $('#ir_order_id').val();
                if (!orderId) return alert('Order missing');
                var btn = $(this);
                btn.prop('disabled', true).text('Processing...');
                $.post('{{ config('app.url') }}admin/admin-issue-refund', {_token: '{{ csrf_token() }}', order_id: orderId}, function (res) {
                    btn.prop('disabled', false).text('Submit Refund');
                    if (res.status === 1) {
                        alert('Refund initiated');
                        var modalEl = document.getElementById('issueRefundModal');
                        var modal = bootstrap.Modal.getInstance(modalEl);
                        modal.hide();
                        table.ajax.reload();
                    } else {
                        alert(res.message || 'Refund failed');
                    }
                }, 'json').fail(function () { btn.prop('disabled', false).text('Submit Refund'); alert('Server error'); });
            });

            // View Details click
            $(document).on('click', '.view-details', function () {
                var orderId = $(this).data('orderid');
                $.post('{{ config('app.url') }}admin/admin-get-payment-info', {_token: '{{ csrf_token() }}', order_id: orderId}, function (res) {
                    if (res.status === 1) {
                        var d = res.data;
                        $('#vd_order_no').text(d.order_no);
                        var pm = d.payment_mode || '';
                        if (d.response_data) { pm = d.response_data.method || pm; }
                        $('#vd_payment_method').text(pm);
                        var refund = d.refund_response_data;
                        try {
                            var fr = refund;
                            if (typeof fr === 'string') fr = JSON.parse(fr);
                            // prefer object or first item
                            if (Array.isArray(fr) && fr.length) fr = fr[0];

                            var id = fr && (fr.id || fr.refund_id) ? (fr.id || fr.refund_id) : '';
                            var status = fr && (fr.status || fr.refund_status) ? (fr.status || fr.refund_status) : '';
                            var created = fr && (fr.created_at) ? fr.created_at : null;
                            var amount = fr && (fr.amount || fr.refund_amount) ? (fr.amount || fr.refund_amount) : null;

                            $('#vd_refund_id').text(id || '-');
                            $('#vd_refund_status').text(status || '-');
                            $('#vd_refund_amount').text(amount ? '₹ ' + (amount/100).toFixed(2) : '-');

                            if (created) {
                                var dts;
                                if (isNaN(created)) {
                                    dts = new Date(created);
                                } else {
                                    dts = new Date(created * 1000);
                                }
                                $('#vd_issued_on').text(formatDateToSimple(dts));
                                var dep = new Date(dts.getTime() + (2 * 24 * 60 * 60 * 1000));
                                $('#vd_expected_deposit').text(formatDateToSimple(dep));
                            } else {
                                $('#vd_issued_on').text('-');
                                $('#vd_expected_deposit').text('-');
                            }

                            // original payment method info
                            var pd = d.response_data || {};
                            $('#vd_payment_method_fmt').text(pd.method || pd.payment_method || d.payment_mode || '-');
                            $('#vd_payment_vpa').text(pd.vpa || pd.upi || '-');
                        } catch (e) {
                            $('#vd_refund_id').text('-');
                            $('#vd_refund_status').text('-');
                            $('#vd_refund_amount').text('-');
                            $('#vd_issued_on').text('-');
                            $('#vd_expected_deposit').text('-');
                            $('#vd_payment_method_fmt').text('-');
                            $('#vd_payment_vpa').text('-');
                        }

                        var modal = new bootstrap.Modal(document.getElementById('viewRefundModal'));
                        modal.show();
                    } else {
                        alert(res.message || 'Could not fetch details');
                    }
                }, 'json').fail(function () { alert('Server error'); });
            });
            
            // Tab click handler
            $('#cancellationTabs .nav-link').on('click', function(e) {
                e.preventDefault();
                $('#cancellationTabs .nav-link').removeClass('active');
                $(this).addClass('active');
                currentType = $(this).data('type');
                table.ajax.reload();
            });
        });
    </script>
@endsection
