@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Dashboard";
    </script>


    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="row mb-6 g-6">
            @if (array_intersect(['Dashboard-Order-Management'], $Permissions_arr) || $role_nm == 'Super-Admin')
                <div class="col-sm-6 col-xl-2 ">
                    <div class="card"
                        style="background: #e7e7ff;border: 2px solid #3f447866;border-radius: 12px;overflow: hidden;">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="content-left">
                                    <h5 class="mb-1" id="dashboardNewOrderCount" style="font-size: 25px;font-weight: 700;">
                                        {{ $OrderCount->ReadyToDispatch }}</h5>
                                    <small style="font-size: 16px;font-weight: 600;">New Order</small>
                                </div>
                                <span class="badge bg-label-primary rounded-circle p-2">
                                    <i class="bx bx-check-circle bx-lg"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-2">
                    <div class="card"
                        style="background: #ffe0db;border: 2px solid #ff3e1d4a;border-radius: 12px;overflow: hidden;">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="content-left">
                                    <h5 class="mb-1" style="font-size: 25px;font-weight: 700;">
                                        {{ $OrderCount->DeliveredOrder }}</h5>
                                    <small style="font-size: 16px;font-weight: 600;">Delivered Order</small>
                                </div>
                                <span class="badge bg-label-danger rounded-circle p-2">
                                    <i class="bx bx-check-circle bx-lg"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-2">
                    <div class="card"
                        style="background: #d7f5fc;border: 2px solid #11c6ed73;border-radius: 12px;overflow: hidden;">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="content-left">
                                    <h5 class="mb-1" style="font-size: 25px;font-weight: 700;">
                                        {{ $OrderCount->CancelOrder }}</h5>
                                    <small style="font-size: 16px;font-weight: 600;">Cancel Order</small>
                                </div>
                                <span class="badge bg-label-info rounded-circle p-2">
                                    <i class="bx bx-x-circle bx-lg"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-2">
                    <div class="card"
                        style="background: #f874a987;border: 2px solid #f874a987;border-radius: 12px;overflow: hidden;">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="content-left">
                                    <h5 class="mb-1" style="font-size: 25px;font-weight: 700;">
                                        {{ $OrderCount->RefundOrder }}</h5>
                                    <small style="font-size: 16px;font-weight: 600;">Refund Order</small>
                                </div>
                                <span class="badge bg-label-info rounded-circle p-2">
                                    <i class="bx bx-rotate-left bx-lg"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-2">
                    <a href="{{ config('app.url') }}admin/manage-order" style="text-decoration: none; color: inherit;">
                        <div class="card"
                            style="background: #d4edda;border: 2px solid #28a74566;border-radius: 12px;overflow: hidden;">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="content-left">
                                        <h5 class="mb-1" id="dashboardCustomerReturnCount" style="font-size: 25px;font-weight: 700;">
                                            {{ $OrderCount->CustomerReturnOrder ?? 0 }}</h5>
                                        <small style="font-size: 16px;font-weight: 600;">Customer Returns</small>
                                    </div>
                                    <span class="badge bg-label-success rounded-circle p-2">
                                        <i class="bx bx-undo bx-lg"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-sm-6 col-xl-2">
                    <a href="{{ config('app.url') }}admin/manage-order" style="text-decoration: none; color: inherit;">
                        <div class="card"
                            style="background: #f8d7da;border: 2px solid #dc354566;border-radius: 12px;overflow: hidden;">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="content-left">
                                        <h5 class="mb-1" id="dashboardRtoOrderCount" style="font-size: 25px;font-weight: 700;">
                                            {{ $OrderCount->RtoOrder ?? 0 }}</h5>
                                        <small style="font-size: 16px;font-weight: 600;">RTO Orders</small>
                                    </div>
                                    <span class="badge bg-label-danger rounded-circle p-2">
                                        <i class="bx bx-error-circle bx-lg"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-sm-6 col-xl-2">
                    <a href="{{ config('app.url') }}admin/cart-products" style="text-decoration: none; color: inherit;">
                        <div class="card"
                            style="background: #c6c3bd6b;border: 2px solid #c6c3bd6b;border-radius: 12px;overflow: hidden;">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="content-left">
                                        <h5 class="mb-1" style="font-size: 25px;font-weight: 700;">{{ $CartCount }}</h5>
                                        <small style="font-size: 16px;font-weight: 600;">Cart Product</small>
                                    </div>
                                    <span class="badge bg-label-info rounded-circle p-2">
                                        <i class="bx bx-cart bx-lg"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endif

            @if (array_intersect(['Dashboard-Stock-Management'], $Permissions_arr))
                <div class="col-sm-6 col-xl-3">
                    <div class="card"
                        style="background: #e7e7ff;border: 2px solid #3f447866;border-radius: 12px;overflow: hidden;">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="content-left">
                                    <h5 class="mb-1" style="font-size: 25px;font-weight: 700;">{{ $TotalProductCount }}
                                    </h5>
                                    <small style="font-size: 16px;font-weight: 600;">Total Product</small>
                                </div>
                                <span class="badge bg-label-primary rounded-circle p-2">
                                    <i class="bx bx-box bx-lg"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="card"
                        style="background: #e8fadf;border: 2px solid #75de3d7d;border-radius: 12px;overflow: hidden;">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="content-left">
                                    <h5 class="mb-1" style="font-size: 25px;font-weight: 700;">{{ $TotalVenderCount }}
                                    </h5>
                                    <small style="font-size: 16px;font-weight: 600;">Total Vender</small>
                                </div>
                                <span class="badge bg-label-success rounded-circle p-2">
                                    <i class="bx bx-store bx-lg"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="card"
                        style="background: #ffe0db;border: 2px solid #ff3e1d4a;border-radius: 12px;overflow: hidden;">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="content-left">
                                    <h5 class="mb-1" style="font-size: 25px;font-weight: 700;">{{ $TotalInvoice }}</h5>
                                    <small style="font-size: 16px;font-weight: 600;">Total Purchase Invoice</small>
                                </div>
                                <span class="badge bg-label-danger rounded-circle p-2">
                                    <i class="bx bx-receipt bx-lg"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <a href="{{ config('app.url') }}admin/stock-purchases">
                        <div class="card"
                            style="background: #d7f5fc;border: 2px solid #11c6ed73;border-radius: 12px;overflow: hidden;">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="content-left">
                                        <h5 class="mb-1" style="font-size: 25px;font-weight: 700;">Add Stock</h5>
                                        <small style="font-size: 16px;font-weight: 600;">Product entry with stock
                                            details</small>
                                    </div>
                                    <span class="badge bg-label-info rounded-circle p-2">
                                        <i class="bx bx-plus-circle bx-lg"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
        </div>

        <style>
            .view-all-btn {
                background-color: #fff;
                color: #f874a9;
                font-weight: 600;
            }

            .view-all-btn:hover {
                background-color: #fff !important;
                color: #f874a9 !important;
            }

            .tab-menu-index {
                background-color: #eee;
                padding: 8px;
                border-radius: 12px;
            }
        </style>

        <div class="row">
            @if (array_intersect(['Dashboard-Order-Management'], $Permissions_arr) || $role_nm == 'Super-Admin')
                <div class="col-md-12 col-lg-12 order-2 mb-6">
                    <div class="card h-100">
                        <div class="card-header p-3 d-flex align-items-center justify-content-between"
                            style="background: #f874a9;">
                            <h5 class="card-title m-0 me-2" style="color: #fff;">Manage Order</h5>
                            <div class="dropdown">
                                <a class="btn btn-sm btn-secondary view-all-btn"
                                    href="{{ config('app.url') }}admin/manage-order">View All</a>
                            </div>
                        </div>
                        <div class="card-body table-responsive pt-4"
                            style="border: 2px solid #f874a9;border-radius: 0px 0px 12px 12px;">
                            <div class="row">
                                <div class="col-lg-12">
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
                                </div>

                                <div class="col-lg-12">
                                    <div id="section-orders" class="mb-0 order-section">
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
                                                        <th>Customer</th>
                                                        <th>Mobile</th>
                                                        <th>AWB</th>
                                                        <th>Courier</th>
                                                        <th>Product</th>
                                                        <th>Amount</th>
                                                        <th>Return Type</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>


                                    <div id="section-market-place" class="mb-0 order-section d-none   ">
                                        <table id="MarketPlaceOrderIndexDataTable"
                                            class="table table-sm table-striped table-hover">
                                            <thead class="border-top">
                                                <tr>
                                                    <th>Sr. No.</th>
                                                    <th>Market Place</th>
                                                    <th>Invoice No.</th>
                                                    <th>Contact No.</th>
                                                    <th>Email Id</th>
                                                    <th>Sell Date</th>
                                                    <th>Total Amount</th>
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
                        </div>
                    </div>
                </div>

                <div class="col-md-12 col-lg-12 order-2 mb-6">
                    <div class="card h-100">
                        <div class="card-header p-3 d-flex align-items-center justify-content-between"
                            style="background: #f874a9;">
                            <h5 class="card-title m-0 me-2" style="color: #fff;">Manage Payment</h5>
                            <div class="dropdown">
                                <a class="btn btn-sm btn-secondary view-all-btn"
                                    href="{{ config('app.url') }}admin/order-payment-history">View All</a>
                            </div>
                        </div>
                        <div class="card-body p-4 table-responsive"
                            style="border: 2px solid #f874a9;border-radius: 0px 0px 12px 12px;">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="nav-align-top tab-menu-index mb-4">
                                        <ul class="nav nav-pills menu-bar manage-payment" role="tablist" id="paymentTabs">
                                            <li class="nav-item">
                                                <a href="javascript:void(0);" class="nav-link active" data-type="received">
                                                    <i class="fas fa-check-circle"></i>&nbsp; Received Payment
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="javascript:void(0);" class="nav-link" data-type="refund">
                                                    <i class="fas fa-undo"></i>&nbsp; Refund Payment
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div id="section-payment-history" class="mb-0 payment-section">
                                        <table id="PaymentHistoryDataTable"
                                            class="table table-sm table-striped table-hover">
                                            <thead class="border-top">
                                                <tr>
                                                    <th>Order No.</th>
                                                    <th>Customer Name</th>
                                                    <th>Contact No.</th>
                                                    <th>Email</th>
                                                    <th>Amount</th>
                                                    <th>Payment Date</th>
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
                        </div>
                    </div>
                </div>
            @endif
            @if (array_intersect(['Dashboard-Stock-Management'], $Permissions_arr) || $role_nm == 'Super-Admin')
                <div class="col-md-12 col-lg-12 order-2 mb-6">
                    <div class="card h-100">
                        <div class="card-header p-3 d-flex align-items-center justify-content-between"
                            style="background: #f874a9;">
                            <h5 class="card-title m-0 me-2" style="color: #fff;">Manage Stock</h5>
                            <div class="dropdown">
                                <a class="btn btn-sm btn-secondary view-all-btn"
                                    href="{{ config('app.url') }}admin/stock-purchases">Add Stock</a>

                            </div>
                        </div>
                        <div class="card-body p-4 table-responsive"
                            style="border: 2px solid #f874a9;border-radius: 0px 0px 12px 12px;">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="nav-align-top tab-menu-index mb-4">
                                        <ul class="nav nav-pills manage-stock menu-bar" role="tablist">
                                            <li class="nav-item">
                                                <a href="#" class="nav-link active" data-section="low-stock-alert">
                                                    Low Stock Alert
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="#" class="nav-link" data-section="pending-stock-return">
                                                    Pending Stock Return
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div id="section-low-stock-alert" class="mb-0 stock-section ">
                                        <table id="LowStockAlertDataTable"
                                            class="table table-sm table-striped table-hover">
                                            <thead class="border-top">
                                                <tr>
                                                    <th>Sr. NO.</th>
                                                    <th>Product No.</th>
                                                    <th>Category</th>
                                                    <th>Sub Category</th>
                                                    <th>Available Quantity</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                        </table>
                                    </div>

                                    <div id="section-pending-stock-return" class="mb-0 stock-section d-none">
                                        <table id="IndexPurchaseReturnOrderDataTable"
                                            class="table table-sm table-striped table-hover">
                                            <thead class="border-top">
                                                <tr>
                                                    <th>Sr. No</th>
                                                    <th>Invoice No.</th>
                                                    <th>Vendor Name</th>
                                                    <th>Return Date</th>
                                                    <th>Quantity Returned</th>
                                                    <th>Return Reason</th>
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


                        </div>
                    </div>
                </div>
            @endif
        </div>







        <script>
            // document.querySelectorAll('.manage-order .nav-link').forEach(link => {
            //     link.addEventListener('click', function(e) {
            //         e.preventDefault();

            //         // Remove active class from all tabs
            //         document.querySelectorAll('.manage-order .nav-link').forEach(nav => nav.classList.remove(
            //             'active'));

            //         // Hide all sections
            //         document.querySelectorAll('.order-section').forEach(section => section.classList.add(
            //             'd-none'));

            //         // Add active class to clicked tab
            //         this.classList.add('active');

            //         // Show corresponding section
            //         const sectionId = this.getAttribute('data-section');
            //         document.getElementById(`section-${sectionId}`).classList.remove('d-none');
            //     });
            // });



            document.querySelectorAll('.manage-payment .nav-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();

                    // Remove active class from all tabs
                    document.querySelectorAll('.manage-payment .nav-link').forEach(nav => nav.classList.remove(
                        'active'));

                    // Add active class to clicked tab
                    this.classList.add('active');

                    // Get type and reload table
                    const type = this.getAttribute('data-type');
                    if (window.indexPaymentTable) {
                        window.indexPaymentTable.ajax.reload();
                    }
                });
            });

            document.querySelectorAll('.manage-stock .nav-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();

                    // Remove active class from all tabs
                    document.querySelectorAll('.manage-stock .nav-link').forEach(nav => nav.classList.remove(
                        'active'));

                    // Hide all sections
                    document.querySelectorAll('.stock-section').forEach(section => section.classList.add(
                        'd-none'));

                    // Add active class to clicked tab
                    this.classList.add('active');

                    // Show corresponding section
                    const sectionId = this.getAttribute('data-section');
                    document.getElementById(`section-${sectionId}`).classList.remove('d-none');
                });
            });
            
            $(document).ready(function() {
                // Initialize IndexPaymentHistoryDataTable on index page
                if ($('#IndexPaymentHistoryDataTable').length > 0 && $('#indexPaymentTabs').length > 0) {
                    var currentPaymentType = 'received'; // Default tab
                    
                    window.indexPaymentTable = $('#IndexPaymentHistoryDataTable').DataTable({
                        processing: true,
                        serverSide: true,
                        ajax: {
                            url: '{{ config('app.url') }}admin/payment-history-action',
                            type: 'POST',
                            data: function (d) {
                                d._token = '{{ csrf_token() }}';
                                d.flag = 'List';
                                d.type = $('#indexPaymentTabs .nav-link.active').data('type') || currentPaymentType;
                            }
                        },
                        columns: [
                            { data: 'order_no', name: 'order_no' },
                            { data: 'customer_name', name: 'customer_name' },
                            { data: 'contact', name: 'contact' },
                            { data: 'email', name: 'email' },
                            { data: 'amount', name: 'amount', render: function(data) { return '₹ ' + parseFloat(data).toFixed(2); } },
                            { data: 'payment_date', name: 'payment_date', render: function(data) { 
                                if (!data) return '-';
                                try {
                                    var d = new Date(data * 1000);
                                    if (isNaN(d.getTime())) return data;
                                    var day = d.getDate();
                                    var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                                    var mon = months[d.getMonth()];
                                    var year = d.getFullYear();
                                    return day + ' ' + mon + ' ' + year;
                                } catch (e) {
                                    return data;
                                }
                            } },
                            { 
                                data: 'status', 
                                name: 'status', 
                                orderable: false, 
                                searchable: false,
                                render: function(data, type, row) {
                                    var activeType = $('#indexPaymentTabs .nav-link.active').data('type') || currentPaymentType;
                                    if (activeType === 'received') {
                                        return '<span class="badge" style="background-color: #28a745; color: white;"><i class="fas fa-check-circle"></i> Received</span>';
                                    } else {
                                        return '<span class="badge" style="background-color: #ffc107; color: #000;"><i class="fas fa-undo"></i> Refunded</span>';
                                    }
                                }
                            },
                            { 
                                data: 'actions', 
                                name: 'actions', 
                                orderable: false, 
                                searchable: false,
                                render: function(data, type, row) {
                                    var paymentData = JSON.stringify(row).replace(/"/g, '&quot;');
                                    return '<a href="{{ config('app.url') }}admin/order-payment-history" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i> View</a>';
                                }
                            }
                        ],
                        pageLength: 5,
                        lengthChange: false
                    });
                }
            });

            // Sync dashboard order counts (delivery + return) on load
            if (typeof base_url !== 'undefined') {
                function applyDashboardOrderCounts(counts) {
                    if (!counts) return;
                    if ($('#dashboardNewOrderCount').length) {
                        $('#dashboardNewOrderCount').text(counts.new_orders ?? 0);
                    }
                    if ($('#dashboardCustomerReturnCount').length) {
                        $('#dashboardCustomerReturnCount').text(counts.customer_returns ?? 0);
                    }
                    if ($('#dashboardRtoOrderCount').length) {
                        $('#dashboardRtoOrderCount').text(counts.rto_orders ?? 0);
                    }
                }

                $.ajax({
                    type: 'POST',
                    url: base_url + 'sync-delivery-status',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    dataType: 'json',
                    timeout: 120000,
                    complete: function(xhr) {
                        try {
                            const res = xhr.responseJSON;
                            if (res && res.counts) {
                                applyDashboardOrderCounts(res.counts);
                            }
                        } catch (e) {}
                    }
                });

                $.ajax({
                    type: 'POST',
                    url: base_url + 'sync-return-status',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    dataType: 'json',
                    timeout: 120000,
                    complete: function(xhr) {
                        try {
                            const res = xhr.responseJSON;
                            if (res && res.counts) {
                                applyDashboardOrderCounts(res.counts);
                            }
                        } catch (e) {}
                        if (typeof window.reloadReturnOrderTable === 'function') {
                            const activeTab = $('#orderStatusTabs .nav-link.active').data('status');
                            if (String(activeTab || '').trim().toLowerCase() === 'return') {
                                window.reloadReturnOrderTable();
                            }
                        }
                    }
                });
            }
        </script>
    @endsection
