@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Manage-Order";
    </script>
    
    <style>
        #orderStatusTabs .nav-link {
            color: #6c757d;
            border: 1px solid transparent;
            border-radius: 0.25rem 0.25rem 0 0;
            padding: 0.5rem 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        #orderStatusTabs .nav-link:hover {
            background-color: #f8f9fa;
            border-color: #dee2e6 #dee2e6 #fff;
        }
        
        #orderStatusTabs .nav-link.active {
            color: #495057;
            background-color: #fff;
            border-color: #dee2e6 #dee2e6 #fff;
            font-weight: 600;
        }
        
        #orderStatusTabs {
            border-bottom: 1px solid #dee2e6;
        }

        #returnOrderFilters {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 12px 16px;
        }
    </style>
    
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header p-4">
                <h5 class="card-title mb-0">Manage Order - Track by Delivery Status</h5>
                <p class="text-muted mb-0 mt-1" style="font-size: 13px;">
                    <i class="fas fa-info-circle"></i> Orders are automatically updated every 15 minutes from Delhivery API
                </p>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <ul class="nav nav-tabs mb-3" id="orderStatusTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-status="Ready for Shipment" href="#">
                            <i class="fas fa-clipboard-check"></i>&nbsp; Ready for Shipment
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-status="Picked Up" href="#">
                            <i class="fas fa-hand-holding-box"></i>&nbsp; Picked Up
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-status="In Transit" href="#">
                            <i class="fas fa-shipping-fast"></i>&nbsp; In Transit
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-status="Out for Delivery" href="#">
                            <i class="fas fa-truck"></i>&nbsp; Out for Delivery
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-status="Delivered" href="#">
                            <i class="fas fa-check-circle"></i>&nbsp; Delivered
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-status="Lost Order" href="#">
                            <i class="fas fa-exclamation-triangle"></i>&nbsp; Lost Order
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-status="Return" href="#">
                            <i class="fas fa-undo"></i>&nbsp; Return
                        </a>
                    </li>
                </ul>

                <div id="returnOrderFilters" class="mb-3 d-none">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-2">
                            <label class="form-label mb-1 small">Return Type</label>
                            <select id="filterReturnType" class="form-select form-select-sm">
                                <option value="">All</option>
                                <option value="Customer Return">Customer Return</option>
                                <option value="RTO">RTO</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label mb-1 small">Return Status</label>
                            <select id="filterReturnStatus" class="form-select form-select-sm">
                                <option value="">All</option>
                                <option value="Return Requested">Return Requested</option>
                                <option value="Pickup Scheduled">Pickup Scheduled</option>
                                <option value="Picked Up">Picked Up</option>
                                <option value="In Transit">In Transit</option>
                                <option value="Received">Received</option>
                                <option value="Completed">Completed</option>
                                <option value="RTO Initiated">RTO Initiated</option>
                                <option value="RTO In Transit">RTO In Transit</option>
                                <option value="RTO Delivered">RTO Delivered</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label mb-1 small">Date From</label>
                            <input type="date" id="filterDateFrom" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label mb-1 small">Date To</label>
                            <input type="date" id="filterDateTo" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3">
                            <button type="button" id="applyReturnFilters" class="btn btn-sm btn-primary me-1">
                                <i class="fas fa-filter"></i> Apply
                            </button>
                            <button type="button" id="resetReturnFilters" class="btn btn-sm btn-outline-secondary">
                                Reset
                            </button>
                        </div>
                    </div>
                </div>

                <div id="deliveryOrderTableWrap">
                    <table id="ManageOrderDataTable" class="table table-sm table-striped table-hover">
                        <thead class="border-top">
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Sub Total</th>
                                <th>Discount Total</th>
                                <th>Total Pay Amount</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

                <div id="returnOrderTableWrap" class="d-none">
                    <table id="ManageOrderReturnDataTable" class="table table-sm table-striped table-hover w-100">
                        <thead class="border-top">
                            <tr>
                                <th>Order ID</th>
                                <th>Customer Name</th>
                                <th>Mobile Number</th>
                                <th>AWB Number</th>
                                <th>Courier Name</th>
                                <th>Product Name</th>
                                <th>Order Amount</th>
                                <th>Return Type</th>
                                <th>Current Return Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            if (typeof page_active_id === 'undefined' || page_active_id !== 'Manage-Order') {
                return;
            }

            function reloadActiveTable() {
                const activeStatus = $('#orderStatusTabs .nav-link.active').data('status') || 'Ready for Shipment';
                if (String(activeStatus).trim().toLowerCase() === 'return') {
                    if (typeof window.initReturnOrderTable === 'function') {
                        window.initReturnOrderTable(true);
                    }
                } else if (typeof window.initOrderStatusTable === 'function') {
                    window.initOrderStatusTable(activeStatus);
                }
            }

            function syncReturnStatusAndReload() {
                $.ajaxSetup({
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                });
                $.ajax({
                    type: 'POST',
                    url: base_url + 'sync-return-status',
                    dataType: 'json',
                    timeout: 120000,
                    success: function (response) {
                        if (response && response.status == 1) {
                            if (typeof window.reloadReturnOrderTable === 'function') {
                                window.reloadReturnOrderTable();
                            } else {
                                reloadActiveTable();
                            }
                        }
                    }
                });
            }

            function syncDeliveryStatusAndReloadTable() {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: 'POST',
                    url: base_url + 'sync-delivery-status',
                    dataType: 'json',
                    success: function (response) {
                        if (response && response.status == 1) {
                            reloadActiveTable();
                        }
                    }
                });
            }

            $(function () {
                const activeStatus = $('#orderStatusTabs .nav-link.active').data('status') || 'Ready for Shipment';
                if (String(activeStatus).trim().toLowerCase() === 'return') {
                    if (typeof window.initReturnOrderTable === 'function') {
                        window.initReturnOrderTable(true);
                    }
                    syncReturnStatusAndReload();
                } else {
                    syncDeliveryStatusAndReloadTable();
                }
                setInterval(function () {
                    const tab = $('#orderStatusTabs .nav-link.active').data('status') || '';
                    if (String(tab).trim().toLowerCase() === 'return') {
                        syncReturnStatusAndReload();
                    } else {
                        syncDeliveryStatusAndReloadTable();
                    }
                }, 900000);
            });
        })();
    </script>
@endsection
