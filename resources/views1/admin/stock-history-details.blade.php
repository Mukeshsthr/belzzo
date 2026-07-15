@extends('admin.include.layout')
@section('admin-content')
<script>
    page_active_id = "Purchase-Stock-History";
</script>

<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-6 row-gap-4">
            <div class="d-flex flex-column justify-content-center">
                <div class="mb-1">
                    <span class="h5">Invoice No. #{{ $invoice_no }}</span>
                </div>
            </div>
            <div class="d-flex align-content-center flex-wrap gap-2">
                <a href="{{ config('app.url') }}admin/stock-history" class="btn btn-label-secondary delete-order">Back</a>
            </div>
        </div>

        <!-- Order Details Table -->

        <input type="hidden" id="invoice_no" name="invoice_no" value="{{ $invoice_no }}">
        <div class="row">
            <div class="col-12 col-lg-12">
                <div class="card mb-6">
                    <div class="card-header p-4">
                        <div class="row">
                            <div class="col-lg-6">
                                <h5 class="card-title m-0">Stock Purchase History</h5>
                            </div>
                            <div class="col-lg-6" style="text-align: right;">
                                <button class="btn btn-primary"><i class="bx bx-receipt"></i>&nbsp; View Invoice</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="mb-4 text-muted">
                            Keep a detailed record of all stock purchases from vendors. Easily monitor inventory inflow, pricing per variant, and vendor order volumes in a centralized log.
                        </h5>

                        <table id="InvoicePurchaseHistoryDataTable" class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Puchase Date</th>
                                    <th scope="col">Product Info</th>
                                    <th scope="col">Quantity Purchased</th>
                                    <th scope="col">Total Price (₹)</th>
                                </tr>
                            </thead>
                            <tbody>


                            </tbody>
                        </table>

                        <hr>

                        <div class="d-flex justify-content-end align-items-center mt-4">
                            <h5 class="me-3 mb-0 text-muted">Grand Total:</h5>
                            <h4 class="text-primary mb-0">
                                <strong id="grandTotal">₹ 0.00</strong>
                            </h4>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
    <!-- / Content -->


</div>

@endsection