@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Sell-On-Market-Place-List";
    </script>
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Product List Table -->
        <div class="row">
            <div class="col-lg-12">
                <div class="nav-align-top ">
                    <ul class="nav nav-pills mb-4 menu-bar" role="tablist">
                        @php $first = true; @endphp
                        @foreach ($marketPlace as $row)
                            <li class="nav-item">
                                <a href="javascript:void(0);" onclick="SelectMarketPlace(this, {{ $row->market_place_id }})"
                                    class="nav-link market-place-nav {{ $first ? 'active' : '' }}"
                                    id="marketPlaceTab{{ $row->market_place_id }}">
                                    {{ $row->place_nm }}
                                </a>
                            </li>
                            @if ($first)
                                @php $defaultMarketPlaceId = $row->market_place_id; @endphp
                                @php $first = false; @endphp
                            @endif
                        @endforeach

                        @if (isset($defaultMarketPlaceId))
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    const defaultTab = document.getElementById('marketPlaceTab{{ $defaultMarketPlaceId }}');
                                    if (defaultTab) {
                                        SelectMarketPlace(defaultTab, {{ $defaultMarketPlaceId }});
                                    }
                                });
                            </script>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
        <div class="card mb-5">
            <div class="card-body p-4">
                <div class="row">

                    <div class="col-lg-3">
                        <label for="nameBackdrop" class="form-label mb-2">Invoice No.</label>
                        <input type="text" class="form-control" id="InvoiceNo" name="InvoiceNo"
                            placeholder="Enter Invoice No.">
                    </div>
                    <div class="col-lg-2">
                        <label for="nameBackdrop" class="form-label mb-2">Customer Name</label>
                        <input type="text" class="form-control" id="CustomerName" name="CustomerName"
                            placeholder="Enter Customer Name">
                    </div>
                    <div class="col-lg-2">
                        <label for="nameBackdrop" class="form-label mb-2">Status</label>
                        <select name="OrderStatus" class="select2 form-select" id="OrderStatus">
                            <option value="" selected>-Select-</option>
                            <option value="0">Pending</option>
                            <option value="1">Compelete</option>
                            {{-- <option value="2">Cancel</option> --}}
                        </select>
                    </div>
                    <div class="col-lg-2">
                        <label for="nameBackdrop" class="form-label mb-2">Start Date</label>
                        <input type="date" class="form-control" id="StartDate" name="StartDate">
                    </div>
                    <div class="col-lg-2">
                        <label for="nameBackdrop" class="form-label mb-2">End Date</label>
                        <input type="date" class="form-control" id="EndDate" name="EndDate">
                    </div>
                    <div class="col-lg-1">
                        <button type="button" class="btn btn-primary mt-5"
                            onclick="FilterMarketPlaceOrder()">Filter</button>
                        <input type="hidden" id="MarketPlaceId" name="MarketPlaceId">
                    </div>
                </div>
            </div>
        </div>


        <div class="card">
            <div class="card-header p-4">
                <h5 class="card-title mb-0">Manage Market Place Order</h5>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <table id="MarketPlaceOrderDataTable" class="table table-sm table-striped table-hover">
                    <thead class="border-top">
                        <tr>
                            <th>Invoice No.</th>
                            <th>Customer Name</th>
                            <th>Contact No.</th>
                            <th>Email</th>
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
    <!-- / Content -->



    





@endsection
