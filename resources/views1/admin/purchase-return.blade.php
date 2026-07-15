@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Purchase-Return";
    </script>


    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Product List Table -->
        <div class="card mb-5">
            <div class="card-body  p-4">
                <div class="row">
                    <div class="col-lg-3">
                        <label for="nameBackdrop" class="form-label mb-2">Invoice No.</label>
                        <input type="text" class="form-control" id="InvoiceNo" name="InvoiceNo"
                            placeholder="Enter Invoice No.">
                    </div>
                    <div class="col-lg-3">
                        <label for="nameBackdrop" class="form-label mb-2">Vender Name</label>
                        <select name="VenderName" class="select2 form-select" id="VenderName">
                            <option value="" selected>-Select Vender-</option>
                            @foreach ($VenderList as $row)
                                  <option value="{{ $row->vender_id }}">{{ $row->vender_nm }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2">
                        <label for="nameBackdrop" class="form-label mb-2">Status</label>
                        <select name="ReturnStatus" class="form-control" id="ReturnStatus">
                            <option value="" selected>-Select-</option>
                            <option value="Pending">Pending</option>
                            <option value="Approved ">Approved</option>
                            <option value="Refunded">Refunded</option>
                            <option value="Rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="col-lg-3">
                        <button type="button" class="btn btn-primary mt-5" onclick="GetPurchaseReturnequest()">Filter</button>
                         <button type="button" class="btn btn-secondary mt-5" onclick="location.reload();">Reset</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header p-4">
                <div class="row">
                    <div class="col-lg-6">
                        <h5 class="card-title mb-0">Purchase Return</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        <a href="{{ config('app.url') }}admin/add-purchase-return" class="btn btn-sm btn-primary">Add New
                            Return</a>
                    </div>
                </div>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <table id="PurchaseReturnOrderDataTable" class="table table-sm table-striped table-hover">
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
                        {{-- <tr>
                            <td>RETURN00065</td>
                            <td>ORDI8006388</td>
                            <td>Mukesh Suthar</td>
                            <td>12-12-2024</td>
                            <td>Tiny Treads</td>
                            <td>25 Qty</td>
                            <td>₹ 1500.00</td>
                            <td>₹ 37500.00</td>
                            <td>Damaged</td>
                            <td><span class="badge bg-warning">Pending </span></td>
                            <td>
                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                    data-bs-target="#ViewPurchaseReturnDetails"
                                    class="btn btn-sm rounded-pill btn-icon btn-secondary"><span
                                        class="tf-icons bx bx-show bx-18px"></span></a>
                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                    data-bs-target="#PurchaseReturnStatusModal" class="btn btn-sm btn-info">Update</a>
                            </td>
                        </tr> --}}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- / Content -->
    </div>





@endsection
