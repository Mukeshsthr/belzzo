@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Return";
        window.returnTableSelfManaged = true;
    </script>

    <div class="container-xxl flex-grow-1 container-p-y">

        {{-- Tab Navigation --}}
        <div class="row">
            <div class="col-lg-12">
                <div class="nav-align-top">
                    <ul class="nav nav-pills mb-4 menu-bar" role="tablist">
                        <li class="nav-item">
                            <a href="{{ config('app.url') }}admin/sales-return" class="nav-link active">Return Order Request</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ config('app.url') }}admin/sales-replacement" class="nav-link">Replacement Order Request</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Filter Card --}}
        <div class="card mb-4">
            <div class="card-body p-4">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-3">
                        <label class="form-label mb-1">Return ID</label>
                        <input type="text" class="form-control" id="return_id" placeholder="Enter Return ID">
                    </div>
                    <div class="col-lg-2">
                        <label class="form-label mb-1">Order No.</label>
                        <input type="text" class="form-control" id="order_no" placeholder="Enter Order No.">
                    </div>
                    <div class="col-lg-3">
                        <label class="form-label mb-1">Customer Name</label>
                        <select class="select2 form-select" id="customer_name">
                            <option value="">— Select Customer —</option>
                            @foreach ($UserList as $row)
                                <option value="{{ $row->user_id }}">{{ $row->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2">
                        <label class="form-label mb-1">Status</label>
                        <select class="select2 form-select" id="return_status">
                            <option value="">— All —</option>
                            @foreach ($StepData as $row)
                                <option value="{{ $row->step_id }}">{{ $row->step_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 d-flex gap-2">
                        <button type="button" class="btn btn-primary" onclick="GetReturnOrderRequest()">Filter</button>
                        <button type="button" class="btn btn-secondary" onclick="location.reload()">Reset</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- DataTable Card --}}
        <div class="card">
            <div class="card-header p-4">
                <h5 class="card-title mb-0">Sales Return Requests</h5>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <table id="ReturnOrderDataTable" class="table table-sm table-striped table-hover">
                    <thead class="border-top">
                        <tr>
                            <th>Return ID</th>
                            <th>Order No.</th>
                            <th>Customer</th>
                            <th>Return Date</th>
                            <th>Amount</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- Detail Modal --}}
    <div class="modal modal-xl fade" id="ReturnDetailModal" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Return Request Details &mdash;
                        <span class="badge bg-secondary" id="md_return_id"></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6 class="fw-bold mb-2">Customer Info</h6>
                                <p class="mb-1"><strong>Name:</strong> <span id="md_cust_name">-</span></p>
                                <p class="mb-1"><strong>Email:</strong> <span id="md_cust_email">-</span></p>
                                <p class="mb-0"><strong>Phone:</strong> <span id="md_cust_phone">-</span></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6 class="fw-bold mb-2">Order Info</h6>
                                <p class="mb-1"><strong>Order No.:</strong> <span id="md_order_no">-</span></p>
                                <p class="mb-1"><strong>Return Date:</strong> <span id="md_return_date">-</span></p>
                                <p class="mb-1"><strong>Payment Mode:</strong> <span id="md_payment_mode">-</span></p>
                                <p class="mb-1"><strong>Amount:</strong> <span id="md_final_amount">-</span></p>
                                <p class="mb-0"><strong>Return Reason:</strong> <span id="md_return_reason">-</span></p>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-2">Products</h6>
                    <div class="table-responsive mb-3">
                        <table class="table table-bordered table-sm mb-0">
                            <thead class="table-light">
                                <tr><th>Image</th><th>Product</th><th>Color / Size</th><th>Qty</th><th>Price</th></tr>
                            </thead>
                            <tbody id="md_products"></tbody>
                        </table>
                    </div>

                    <h6 class="fw-bold mb-2">Uploaded Product Images</h6>
                    <div id="md_images" class="d-flex flex-wrap gap-2 mb-3">
                        <p class="text-muted">No images uploaded.</p>
                    </div>

                    <div id="md_refund_section" class="d-none mb-3">
                        <h6 class="fw-bold mb-2">Customer Refund Bank Details</h6>
                        <div class="border rounded p-3" id="md_refund_detail_card">
                            <p class="text-muted mb-0">No refund details saved.</p>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-2">Return Progress</h6>
                    <div id="md_steps" class="d-flex flex-wrap gap-2 mb-2"></div>
                </div>
                <div class="modal-footer flex-wrap gap-2">
                    <input type="hidden" id="md_order_id">
                    <input type="hidden" id="md_is_cod">
                    <button type="button" class="btn btn-danger" id="btn_reject_return" onclick="RejectReturn()">
                        <i class="fas fa-times me-1"></i> Reject Return
                    </button>
                    <button type="button" class="btn btn-warning d-none" id="btn_issue_refund" onclick="IssueOnlineRefund()">
                        <i class="fas fa-money-check me-1"></i> Issue Refund
                    </button>
                    <button type="button" class="btn btn-info d-none" id="btn_cod_refund"
                        data-bs-toggle="modal" data-bs-target="#CodRefundModal">
                        <i class="fas fa-university me-1"></i> Mark Refund Paid
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    {{-- COD Refund Transaction Modal --}}
    <div class="modal fade" id="CodRefundModal" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Mark COD Refund as Paid</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-3">Enter the bank/UPI transaction ID after manually transferring the refund amount.</p>
                    <div class="mb-3">
                        <label class="form-label">Transaction / UTR ID <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="cod_transaction_id" placeholder="e.g. UTR1234567890">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="SaveCodRefund()">Save &amp; Complete Refund</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('script')
    <script>
        var returnTable;
        var baseUrl = '{{ config("app.url") }}';
        var csrfToken = '{{ csrf_token() }}';

        function formatReturnDate(dateStr) {
            if (!dateStr) return '-';
            var d = new Date(dateStr);
            if (isNaN(d.getTime())) return dateStr;
            return d.toLocaleDateString('en-IN');
        }

        function formatReturnAmount(amount) {
            return 'Rs. ' + parseFloat(amount || 0).toFixed(2);
        }

        function encodeOrderParam(val) {
            return btoa(String(val)).replace(/=+$/, '');
        }

        function buildViewOrderUrl(orderId) {
            return baseUrl + 'admin/view-order/' + encodeOrderParam(4) + '/' + encodeOrderParam(orderId);
        }

        $(document).ready(function () {
            returnTable = $('#ReturnOrderDataTable').DataTable({
                processing: true,
                serverSide: true,
                autoWidth: false,
                ajax: {
                    url: baseUrl + 'admin/order-return-request-action',
                    type: 'POST',
                    data: function (d) {
                        d._token = csrfToken;
                        d.flag = 'List';
                        d.return_id = $('#return_id').val();
                        d.order_no = $('#order_no').val();
                        d.customer_name = $('#customer_name').val();
                        d.return_status = $('#return_status').val();
                    },
                    error: function (xhr) {
                        toastr.error('Failed to load return requests.', 'Error');
                        console.error('Return DataTable AJAX error:', xhr.responseText);
                    }
                },
                columns: [
                    { data: 'return_id', name: 'a.return_id', defaultContent: '-' },
                    { data: 'order_no', name: 'a.order_no', defaultContent: '-' },
                    { data: 'name', name: 'c.name', defaultContent: '-' },
                    {
                        data: 'return_date',
                        name: 'a.return_date',
                        render: function (d) { return formatReturnDate(d); }
                    },
                    {
                        data: 'final_amount',
                        name: 'a.final_amount',
                        render: function (d) { return formatReturnAmount(d); }
                    },
                    { data: 'payment_mode', name: 'a.payment_mode', defaultContent: '-' },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function (row) {
                            var act = parseInt(row.order_activity) || 0;
                            var name = row.step_name || 'Requested';
                            var cls = act >= 25 ? 'bg-success' : (act >= 21 ? 'bg-primary' : 'bg-warning text-dark');
                            return '<span class="badge ' + cls + '">' + name + '</span>';
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function (row) {
                            var btnView = '<button class="btn btn-sm btn-outline-primary me-1" onclick="ViewReturnDetail(' + row.order_id + ')" title="View Details"><i class="fas fa-eye"></i></button>';
                            var btnOrder = '<a href="' + buildViewOrderUrl(row.order_id) + '" class="btn btn-sm btn-outline-secondary" title="View Full Order"><i class="fas fa-external-link-alt"></i></a>';
                            return btnView + btnOrder;
                        }
                    }
                ],
                order: [[3, 'desc']]
            });
        });

        function GetReturnOrderRequest() {
            if (returnTable) returnTable.ajax.reload();
        }

        function ViewReturnDetail(orderId) {
            $.post(baseUrl + 'admin/order-return-request-action', {
                _token: csrfToken, flag: 'Get-Detail', order_id: orderId
            }, function (res) {
                if (res.status !== 1) { alert(res.message || 'Error loading detail'); return; }
                var o = res.order;
                var c = res.customer || {};

                $('#md_order_id').val(orderId);

                var approved = parseInt(o.order_activity) >= 21;
                $('#btn_reject_return').toggleClass('d-none', approved);

                var isCod = ['cod', 'cash on delivery', 'cash on delevery'].indexOf(
                    String(o.payment_mode || '').toLowerCase().trim()) !== -1;
                $('#md_is_cod').val(isCod ? '1' : '0');

                var refunded = parseInt(o.refund_status) === 2;
                $('#btn_issue_refund').addClass('d-none');
                $('#btn_cod_refund').addClass('d-none');
                if (!refunded && approved) {
                    if (isCod) { $('#btn_cod_refund').removeClass('d-none'); }
                    else { $('#btn_issue_refund').removeClass('d-none'); }
                }

                $('#md_return_id').text(o.return_id || '-');
                $('#md_cust_name').text(c.name || '-');
                $('#md_cust_email').text(c.email || '-');
                $('#md_cust_phone').text(c.contact_no || '-');
                $('#md_order_no').text(o.order_no || '-');
                $('#md_return_date').text(o.return_date ? new Date(o.return_date).toLocaleDateString('en-IN') : '-');
                $('#md_payment_mode').text(o.payment_mode || '-');
                $('#md_final_amount').text('Rs. ' + parseFloat(o.final_amount || 0).toFixed(2));
                $('#md_return_reason').text(o.return_reason || '-');

                var prodHtml = '';
                (res.products || []).forEach(function (p) {
                    var imgSrc = p.product_thumbnail_img
                        ? baseUrl + 'resources/assets/upload/product_thumbnail_img/' + p.product_thumbnail_img
                        : '';
                    prodHtml += '<tr>'
                        + '<td>' + (imgSrc ? '<img src="' + imgSrc + '" style="width:50px;height:50px;object-fit:cover;border-radius:6px;">' : '-') + '</td>'
                        + '<td>' + (p.product_nm || '-') + '</td>'
                        + '<td>' + (p.color_nm || '-') + ' / ' + (p.size || '-') + '</td>'
                        + '<td>' + (p.qty || 0) + '</td>'
                        + '<td>Rs. ' + parseFloat(p.product_price || 0).toFixed(2) + '</td>'
                        + '</tr>';
                });
                $('#md_products').html(prodHtml || '<tr><td colspan="5" class="text-center text-muted">No products.</td></tr>');

                var imgHtml = '';
                (res.images || []).forEach(function (img) {
                    imgHtml += '<div style="width:80px;height:80px;">'
                        + '<img src="' + baseUrl + 'resources/assets/upload/return_img/' + img.image + '" '
                        + 'style="width:100%;height:100%;object-fit:cover;border-radius:6px;border:1px solid #ddd;"></div>';
                });
                $('#md_images').html(imgHtml || '<p class="text-muted mb-0">No images uploaded.</p>');

                if (isCod) {
                    $('#md_refund_section').removeClass('d-none');
                    var rd = res.refund_detail;
                    var rdHtml = '';
                    if (rd) {
                        rdHtml = '<p class="mb-1"><strong>Type:</strong> ' + String(rd.refund_type || '').toUpperCase() + '</p>';
                        if (String(rd.refund_type || '').toLowerCase() === 'bank') {
                            rdHtml += '<p class="mb-1"><strong>Account Holder:</strong> ' + (rd.account_holder_name || '-') + '</p>'
                                + '<p class="mb-1"><strong>Bank:</strong> ' + (rd.bank_name || '-') + '</p>'
                                + '<p class="mb-1"><strong>Account No.:</strong> ' + (rd.account_number || '-') + '</p>'
                                + '<p class="mb-0"><strong>IFSC:</strong> ' + (rd.ifsc_code || '-') + '</p>';
                        } else {
                            rdHtml += '<p class="mb-0"><strong>UPI ID:</strong> ' + (rd.upi_id || '-') + '</p>';
                        }
                        if (rd.transaction_id) {
                            rdHtml += '<hr><p class="mb-0 text-success"><strong>Transaction ID:</strong> ' + rd.transaction_id + '</p>';
                        }
                    } else {
                        rdHtml = '<p class="text-danger mb-0">Customer has not added refund bank/UPI details yet.</p>';
                    }
                    $('#md_refund_detail_card').html(rdHtml);
                } else {
                    $('#md_refund_section').addClass('d-none');
                }

                var stepHtml = '';
                (res.steps || []).forEach(function (s) {
                    var cls = s.completed ? 'bg-success text-white' : 'bg-light text-secondary border';
                    stepHtml += '<span class="badge p-2 ' + cls + '" style="font-size:12px;">'
                        + (s.completed ? '&#10003; ' : '') + s.step_name + '</span>';
                });
                $('#md_steps').html(stepHtml || '<p class="text-muted">No steps recorded.</p>');

                var modal = new bootstrap.Modal(document.getElementById('ReturnDetailModal'));
                modal.show();
            }, 'json').fail(function () { alert('Server error. Could not load details.'); });
        }

        function RejectReturn() {
            var orderId = $('#md_order_id').val();
            if (!orderId) return;
            if (!confirm('Reject this return request? The order will be reverted to delivered state.')) return;
            $('#btn_reject_return').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Rejecting...');
            $.post(baseUrl + 'admin/order-return-request-action', {
                _token: csrfToken, flag: 'Reject-Return', order_id: orderId
            }, function (res) {
                $('#btn_reject_return').prop('disabled', false).html('<i class="fas fa-times me-1"></i> Reject Return');
                if (res.status === 1) {
                    toastr.warning(res.message, 'Rejected');
                    bootstrap.Modal.getInstance(document.getElementById('ReturnDetailModal')).hide();
                    returnTable.ajax.reload();
                } else { toastr.error(res.message, 'Error'); }
            }, 'json').fail(function () {
                $('#btn_reject_return').prop('disabled', false).html('<i class="fas fa-times me-1"></i> Reject Return');
                toastr.error('Server error.', 'Error');
            });
        }

        function IssueOnlineRefund() {
            var orderId = $('#md_order_id').val();
            if (!orderId) return;
            if (!confirm('Initiate Razorpay refund for this order?')) return;
            $('#btn_issue_refund').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Processing...');
            $.post(baseUrl + 'admin/admin-issue-refund', {
                _token: csrfToken, order_id: orderId
            }, function (res) {
                $('#btn_issue_refund').prop('disabled', false).html('<i class="fas fa-money-check me-1"></i> Issue Refund');
                if (res.status === 1) {
                    toastr.success('Refund initiated successfully!', 'Success');
                    $('#btn_issue_refund').addClass('d-none');
                    returnTable.ajax.reload();
                } else { toastr.error(res.message || 'Refund failed.', 'Error'); }
            }, 'json').fail(function () {
                $('#btn_issue_refund').prop('disabled', false).html('<i class="fas fa-money-check me-1"></i> Issue Refund');
                toastr.error('Server error.', 'Error');
            });
        }

        function SaveCodRefund() {
            var orderId = $('#md_order_id').val();
            var txnId = $('#cod_transaction_id').val().trim();
            if (!txnId) { toastr.warning('Please enter a transaction / UTR ID.', 'Warning'); return; }
            $.post(baseUrl + 'admin/order-return-request-action', {
                _token: csrfToken, flag: 'Add-COD-Refund-Details', order_id: orderId, transaction_id: txnId
            }, function (res) {
                if (res.status === 1) {
                    toastr.success(res.message, 'Success');
                    bootstrap.Modal.getInstance(document.getElementById('CodRefundModal')).hide();
                    $('#cod_transaction_id').val('');
                    bootstrap.Modal.getInstance(document.getElementById('ReturnDetailModal')).hide();
                    returnTable.ajax.reload();
                } else { toastr.error(res.message, 'Error'); }
            }, 'json').fail(function () { toastr.error('Server error.', 'Error'); });
        }
    </script>
@endpush
