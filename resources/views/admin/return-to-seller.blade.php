@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Return-To-Seller";
    </script>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header p-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="card-title mb-0">Return to Seller - Non Delivered Orders</h5>
                    <p class="text-muted mb-0 mt-1" style="font-size: 13px;">
                        <i class="fas fa-info-circle"></i> Data is synced from OneDelivery/Delhivery for orders that are not delivered yet.
                    </p>
                </div>
                <button type="button" class="btn btn-sm btn-primary" id="syncReturnToSellerBtn">
                    <i class="fas fa-sync-alt"></i> Sync Now
                </button>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <table id="ReturnToSellerDataTable" class="table table-sm table-striped table-hover w-100">
                    <thead class="border-top">
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>AWB</th>
                            <th>Sub Total</th>
                            <th>Discount</th>
                            <th>Total</th>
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

    @push('scripts')
 <script>
        // Define base_url if not already defined
        if (typeof base_url === 'undefined') {
            base_url = '{{ config("app.url") }}admin/';
        }

        (function() {
            if (typeof page_active_id === 'undefined' || page_active_id !== 'Return-To-Seller') {
                return;
            }

            var table;

            function statusBadge(orderActivity, fallbackText) {
                var status = parseInt(orderActivity || 1);
                switch (status) {
                    case 1:
                        return '<span class="badge" style="background-color: #17a2b8; color: white;">Order Placed</span>';
                    case 2:
                        return '<span class="badge" style="background-color: #007bff; color: white;">Ready for Shipment</span>';
                    case 3:
                        return '<span class="badge" style="background-color: #fd7e14; color: white;">Picked Up</span>';
                    case 4:
                        return '<span class="badge" style="background-color: #6f42c1; color: white;">In Transit</span>';
                    case 5:
                        return '<span class="badge" style="background-color: #e83e8c; color: white;">Out for Delivery</span>';
                    case 6:
                        return '<span class="badge" style="background-color: #28a745; color: white;">Delivered</span>';
                    default:
                        return '<span class="badge" style="background-color: #6c757d; color: white;">' + (fallbackText || 'Unknown') + '</span>';
                }
            }

            function initReturnToSellerTable() {
                if ($.fn.DataTable.isDataTable('#ReturnToSellerDataTable')) {
                    $('#ReturnToSellerDataTable').DataTable().destroy();
                }

                table = $('#ReturnToSellerDataTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: base_url + 'return-to-seller-action',
                        type: 'POST',
                        data: function(d) {
                            d.flag = 'List';
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        error: function(xhr, error, thrown) {
                            console.error('DataTable AJAX error', xhr.status, thrown);
                            console.error('Response:', xhr.responseText);
                        }
                    },
                    columns: [
                        { data: 'order_id', defaultContent: '-' },
                        { data: 'customer', defaultContent: '-' },
                        { data: 'order_date', defaultContent: '-' },
                        { data: 'awb_no', defaultContent: '-' },
                        { data: 'total_amount', defaultContent: '-' },
                        { data: 'discount_amount', defaultContent: '-' },
                        { data: 'final_amount', defaultContent: '-' },
                        { data: 'payment_mode', defaultContent: '-' },
                        {
                            data: 'order_status_text',
                            defaultContent: '-',
                            render: function(data, type, row) {
                                return statusBadge(row.order_activity, data);
                            }
                        },
                        { data: 'actions', orderable: false, searchable: false, defaultContent: '-' }
                    ],
                    order: [[0, 'desc']],
                    pageLength: 10,
                    language: {
                        processing: '<i class="fas fa-spinner fa-spin fa-2x"></i>',
                        emptyTable: 'No non-delivered orders found',
                        zeroRecords: 'No matching orders found'
                    }
                });
            }

            function syncAndReload() {
                var $btn = $('#syncReturnToSellerBtn');
                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Syncing...');

                $.ajax({
                    type: 'POST',
                    url: base_url + 'return-to-seller-action',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: { flag: 'Sync', limit: 100 },
                    success: function(response) {
                        console.log('Sync response:', response);
                        if (response && response.status == 1 && table) {
                            table.ajax.reload(null, false);
                        }
                    },
                    error: function(xhr, error, thrown) {
                        console.error('Sync error:', xhr.status, thrown);
                        console.error('Response:', xhr.responseText);
                        // Still reload table even if sync API fails
                        if (table) table.ajax.reload(null, false);
                    },
                    complete: function() {
                        $btn.prop('disabled', false).html('<i class="fas fa-sync-alt"></i> Sync Now');
                    }
                });
            }

            $(function() {
                initReturnToSellerTable();
                // Auto-sync once on page load to get fresh OneDelivery data
                setTimeout(function() {
                    syncAndReload();
                }, 500);

                $('#syncReturnToSellerBtn').on('click', function() {
                    syncAndReload();
                });
            });
        })();
    </script>
    @endpush
   
@endsection
