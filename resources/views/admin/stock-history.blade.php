@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Purchase-Stock";
    </script>
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Product List Table -->
    <div class="card">
        <div class="card-header p-4">
            <div class="row">
                <div class="col-lg-6">
                    <h5 class="card-title mb-0">Stock History</h5>
                </div>
                <div class="col-lg-6" style="text-align: right;">
                    <a href="{{ config('app.url') }}admin/stock-purchases" class="btn btn-sm btn-primary"><i class="fa fa-long-arrow-left"></i>&nbsp; Back</a>
                </div>
            </div>
        </div>
        <hr class="my-1">
        <div class="card-body table-responsive p-4">
            <table id="StockPurchaseHistoryDataTable" class="table table-sm table-bordered table-striped table-hover">
                <thead class="border-top">
                    <tr>
                        <th style="width: 5%;">Sr. No.</th>
                        <th style="width: 10%;">Invoice No.</th>
                        <th style="width: 10%;">Purchase Date</th>
                        <th style="width: 40%;">Stock Details</th>
                        <th style="width: 10%;">Quantity</th>
                        <th style="width: 10%;">Total Price</th>
                        <th style="width: 15%;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- <tr>
                        <td>1</td>
                        <td>IN007801</td>
                        <td>12-12-2025</td>
                        <td><span class="badge bg-secondary">Size - 12
                                <hr class="my-2"> Red - 10 QTY
                                <hr class="my-2"> Green - 10 QTY
                                <hr class="my-2"> Pink - 30 QTY
                            </span>
                            <span class="badge bg-secondary">Size - 4
                                <hr class="my-2"> Red - 5 QTY
                                <hr class="my-2"> Green - 8 QTY
                                <hr class="my-2"> Pink - 9 QTY
                            </span>
                            <span class="badge bg-secondary">Size - 5
                                <hr class="my-2"> Red - 12 QTY
                                <hr class="my-2"> Green - 15 QTY
                                <hr class="my-2"> Pink - 20 QTY
                            </span>
                        </td>
                        <td>10</td>
                        <td>₹ 1000.00</td>
                        <td>
                            <a href="#" class="btn btn-sm btn-primary">
                                Download Invoice
                            </a>
                            <a href="{{ config('app.url') }}admin/stock-history-details" class="btn btn-sm btn-secondary p-1">
                                <i class="bx bx-show"></i>
                            </a>
                        </td>
                    </tr> --}}
                </tbody>
            </table>
        </div>
    </div>



</div>
<!-- / Content -->




@endsection