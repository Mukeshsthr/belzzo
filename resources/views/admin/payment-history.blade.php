@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Payment-History";
    </script>
    
    <style>
        #paymentTabs .nav-link {
            color: #6c757d;
            border: 1px solid transparent;
            border-radius: 0.25rem 0.25rem 0 0;
            padding: 0.5rem 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        #paymentTabs .nav-link:hover {
            background-color: #f8f9fa;
            border-color: #dee2e6 #dee2e6 #fff;
        }
        
        #paymentTabs .nav-link.active {
            color: #495057;
            background-color: #fff;
            border-color: #dee2e6 #dee2e6 #fff;
            font-weight: 600;
        }
        
        #paymentTabs {
            border-bottom: 1px solid #dee2e6;
        }
        
        .purchase-return-vender-info {
            border: 1px solid #ececec;
            background: #eee;
            border-radius: 12px;
            padding: 12px;
        }
    </style>
    
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card">
            <div class="card-header p-4">
                <h5 class="card-title mb-0">Payment History</h5>
                <p class="text-muted mb-0 mt-1" style="font-size: 13px;">
                    <i class="fas fa-info-circle"></i> Payment data fetched from Razorpay API
                </p>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <ul class="nav nav-tabs mb-3" id="paymentTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-type="received" href="#">
                            <i class="fas fa-check-circle"></i>&nbsp; Received Payment
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-type="refund" href="#">
                            <i class="fas fa-undo"></i>&nbsp; Refund Payment
                        </a>
                    </li>
                </ul>
                
                <table id="PaymentHistoryDataTable" class="table table-sm table-striped table-hover">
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
    <!-- / Content -->

    <!-- Payment Details Modal -->
    <div class="modal modal-lg fade" id="PaymentDetailsModal" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Payment Details <span class="badge bg-secondary" style="font-size:13px;" id="modal_order_no"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="payment-details-section">
                        <div class="purchase-return-vender-info">
                            <div class="row">
                                <div class="col-lg-6">
                                    <label style="font-weight:600;">Customer Name</label>
                                    <p id="modal_customer_name">-</p>
                                </div>
                                <div class="col-lg-6">
                                    <label style="font-weight:600;">Contact Number</label>
                                    <p id="modal_contact">-</p>
                                </div>
                                <div class="col-lg-6">
                                    <label style="font-weight:600;">Email</label>
                                    <p id="modal_email">-</p>
                                </div>
                                <div class="col-lg-6">
                                    <label style="font-weight:600;">Payment Date</label>
                                    <p id="modal_payment_date">-</p>
                                </div>
                                <div class="col-lg-6">
                                    <label style="font-weight:600;">Amount</label>
                                    <p id="modal_amount">-</p>
                                </div>
                                <div class="col-lg-6">
                                    <label style="font-weight:600;">Payment Method</label>
                                    <p id="modal_payment_method">-</p>
                                </div>
                                <div class="col-lg-6">
                                    <label style="font-weight:600;">Payment ID</label>
                                    <p id="modal_payment_id">-</p>
                                </div>
                                <div class="col-lg-6">
                                    <label style="font-weight:600;">Status</label>
                                    <p id="modal_status">-</p>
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

    
@endsection
