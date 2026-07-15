@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Return";
        window.replacementTableSelfManaged = true;
    </script>

    <style>
        #ReplacementOrderDataTable thead th {
            white-space: nowrap;
            font-size: 13px;
            font-weight: 600;
            vertical-align: middle;
        }
        #ReplacementOrderDataTable tbody td {
            vertical-align: middle;
            font-size: 13px;
        }
    </style>

    <div class="container-xxl flex-grow-1 container-p-y">

        {{-- Tab Navigation --}}
        <div class="row">
            <div class="col-lg-12">
                <div class="nav-align-top">
                    <ul class="nav nav-pills mb-4 menu-bar" role="tablist">
                        <li class="nav-item">
                            <a href="{{ config('app.url') }}admin/sales-return" class="nav-link">
                                <i class="fas fa-undo-alt me-1"></i>Return Order Request
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ config('app.url') }}admin/sales-replacement" class="nav-link active">
                                <i class="fas fa-exchange-alt me-1"></i>Replacement Order Request
                            </a>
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
                        <label class="form-label mb-1 fw-semibold">Order No.</label>
                        <input type="text" class="form-control" id="order_no" placeholder="e.g. BLZ-2024-001">
                    </div>
                    <div class="col-lg-3">
                        <label class="form-label mb-1 fw-semibold">Customer Name</label>
                        <select class="select2 form-select" id="customer_name">
                            <option value="">— Select Customer —</option>
                            @foreach ($UserList as $row)
                                <option value="{{ $row->user_id }}">{{ $row->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2">
                        <label class="form-label mb-1 fw-semibold">Status</label>
                        <select class="select2 form-select" id="return_status">
                            <option value="">— All Statuses —</option>
                            @foreach ($StepData as $row)
                                <option value="{{ $row->step_id }}">{{ $row->step_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 d-flex gap-2">
                        <button type="button" class="btn btn-primary" onclick="GetReplacementOrderRequest()">
                            <i class="fas fa-filter me-1"></i>Filter
                        </button>
                        <button type="button" class="btn btn-outline-secondary" onclick="location.reload()">
                            <i class="fas fa-redo me-1"></i>Reset
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- DataTable Card --}}
        <div class="card">
            <div class="card-header p-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
                <h5 class="card-title mb-0">
                    <i class="fas fa-exchange-alt me-2 text-primary"></i>Sales Replacement Requests
                </h5>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <table id="ReplacementOrderDataTable" class="table table-sm table-striped table-hover">
                    <thead class="border-top">
                        <tr>
                            <th>Order No.</th>
                            <th>Customer</th>
                            <th>Replace Date</th>
                            <th>Amount</th>
                            <th>Reason</th>
                            <th>New Order</th>
                            <th>New Order AWB</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

    </div>

@endsection

@push('script')
    <script>
        var replacementTable;
        var baseUrl   = '{{ config("app.url") }}';
        var csrfToken = '{{ csrf_token() }}';

        function encodeOrderParam(val) {
            return btoa(String(val)).replace(/=+$/, '');
        }

        function buildViewOrderUrl(orderId) {
            return baseUrl + 'admin/view-order/' + encodeOrderParam(3) + '/' + encodeOrderParam(orderId);
        }

        function formatManageOrderDate(dateStr) {
            if (!dateStr) return '-';
            var d = new Date(dateStr);
            if (isNaN(d.getTime())) return dateStr;
            var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            return d.getDate() + ' ' + months[d.getMonth()] + ' ' + d.getFullYear();
        }

        function formatManageOrderAmount(amount) {
            return '₹ ' + parseFloat(amount || 0).toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function renderReplacementStatus(activityId, stepName) {
            var act = parseInt(activityId) || 0;
            var label = stepName || 'Requested';
            var bg = '#6c757d';
            var color = '#fff';

            if (act >= 20) {
                bg = '#28a745';
            } else if (act >= 18) {
                bg = '#28a745';
            } else if (act >= 17) {
                bg = '#e83e8c';
            } else if (act >= 16) {
                bg = '#6f42c1';
            } else if (act >= 15) {
                bg = '#fd7e14';
            } else if (act >= 13) {
                bg = '#17a2b8';
            } else if (act >= 12) {
                bg = '#007bff';
            } else if (act >= 11) {
                bg = '#ffc107';
                color = '#000';
            }

            return '<span class="badge" style="background-color: ' + bg + '; color: ' + color + ';">' + label + '</span>';
        }

        $(document).ready(function () {
            replacementTable = $('#ReplacementOrderDataTable').DataTable({
                processing: true,
                serverSide: true,
                autoWidth: false,
                ajax: {
                    url: baseUrl + 'admin/order-replacment-request-action',
                    type: 'POST',
                    data: function (d) {
                        d._token = csrfToken;
                        d.flag = 'List';
                        d.order_no = $('#order_no').val();
                        d.customer_name = $('#customer_name').val();
                        d.return_status = $('#return_status').val();
                    },
                    error: function (xhr) {
                        toastr.error('Failed to load replacement data.', 'Error');
                        console.error('DataTable AJAX error:', xhr.responseText);
                    }
                },
                columns: [
                    { data: 'order_no', name: 'a.order_no', defaultContent: '-' },
                    { data: 'name', name: 'c.name', defaultContent: '-' },
                    {
                        data: 'replace_date',
                        name: 'a.replace_date',
                        render: function (d) { return formatManageOrderDate(d); }
                    },
                    {
                        data: 'final_amount',
                        name: 'a.final_amount',
                        render: function (d) { return formatManageOrderAmount(d); }
                    },
                    {
                        data: 'replacement_reason',
                        name: 'a.replacement_reason',
                        defaultContent: '-',
                        render: function (d) { return d && d !== 'null' ? d : '-'; }
                    },
                    {
                        data: 'replacement_new_order_id',
                        name: 'a.replacement_new_order_id',
                        defaultContent: '-',
                        render: function (d) {
                            return (d && d !== 'null') ? ('#' + d) : '-';
                        }
                    },
                    {
                        data: 'replacement_forward_awb',
                        name: 'a.replacement_forward_awb',
                        defaultContent: '-',
                        render: function (d) {
                            return (d && d !== 'null') ? d : '-';
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function (row) {
                            return renderReplacementStatus(row.order_activity, row.step_name);
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function (row) {
                            var act = parseInt(row.order_activity) || 0;
                            var approved = (act >= 12);
                            var html = '<a href="' + buildViewOrderUrl(row.order_id) + '" class="btn btn-sm btn-primary me-1">'
                                + '<i class="fas fa-eye"></i> View</a>';

                            if (!approved) {
                                html += '<button type="button" class="btn btn-sm btn-success me-1" onclick="ApproveReplacementInline(' + row.order_id + ')" title="Approve">'
                                    + '<i class="fas fa-check"></i></button>';
                                html += '<button type="button" class="btn btn-sm btn-danger" onclick="RejectReplacementInline(' + row.order_id + ')" title="Reject">'
                                    + '<i class="fas fa-times"></i></button>';
                            }

                            return html;
                        }
                    }
                ],
                order: [[2, 'desc']]
            });
        });

        function GetReplacementOrderRequest() {
            if (replacementTable) replacementTable.ajax.reload();
        }

        function ApproveReplacementInline(orderId) {
            if (!confirm('Approve replacement for this order?\n\nThis will create Delhivery shipments.')) return;
            doApprove(orderId, function () { replacementTable.ajax.reload(); });
        }

        function doApprove(orderId, onSuccess) {
            $.post(baseUrl + 'admin/order-replacment-request-action', {
                _token: csrfToken,
                flag: 'Approve-Replacement',
                order_id: orderId
            }, function (res) {
                if (res.status === 1) {
                    var msg = res.message;
                    if (res.forward_awb) msg += '<br><strong>Forward AWB:</strong> ' + res.forward_awb;
                    if (res.reverse_awb) msg += '<br><strong>Reverse AWB:</strong> ' + res.reverse_awb;
                    toastr.success(msg, 'Approved', { timeOut: 8000, escapeHtml: false });
                    if (onSuccess) onSuccess();
                } else {
                    toastr.error(res.message, 'Error');
                }
            }, 'json').fail(function () {
                toastr.error('Server error during approval.', 'Error');
            });
        }

        function RejectReplacementInline(orderId) {
            if (!confirm('Reject this replacement request?\n\nThe order will be reverted to delivered state.')) return;
            doReject(orderId, function () { replacementTable.ajax.reload(); });
        }

        function doReject(orderId, onSuccess) {
            $.post(baseUrl + 'admin/order-replacment-request-action', {
                _token: csrfToken,
                flag: 'Reject-Replacement',
                order_id: orderId
            }, function (res) {
                if (res.status === 1) {
                    toastr.warning(res.message, 'Rejected');
                    if (onSuccess) onSuccess();
                } else {
                    toastr.error(res.message, 'Error');
                }
            }, 'json').fail(function () {
                toastr.error('Server error during rejection.', 'Error');
            });
        }
    </script>
@endpush
