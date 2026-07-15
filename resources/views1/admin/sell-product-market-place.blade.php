@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Manage-Stock";
    </script>
    <div class="container-xxl flex-grow-1 container-p-y">


        <style>
            .product-box-seperate {
                border: 1px solid #e6e6e6;
                padding: 10px;
                border-radius: 7px;
                background-color: #f5f5f5;
            }

            .shadow-sm {
                box-shadow: 0 0.125rem 0.375rem 0 rgb(34 48 62 / 37%) !important;
            }
        </style>

        <div class="card">
            <input type="hidden" id="product_id" name="product_id" value="{{ $ProductData->product_id }}">
            <div class="card-header">
                <div class="row">
                    <div class="col-lg-6">
                        <h5 class="card-title mb-0">Sell On Market Place</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        <a href="{{ config('app.url') }}admin/stock-purchases" class="btn btn-sm btn-primary"
                            onclick="backtoList()"><i class='fa fa-long-arrow-left'></i>&nbsp; Back</a>
                    </div>
                </div>
            </div>
            <div class="card-body table-responsive">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="ProductName">Product Name <span class="bg-red"><b>*</b></span>
                            </label>
                            <input type="text" class="form-control" id="ProductName" name="ProductName"
                                value="{{ $ProductData->product_nm }}" readonly>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="MarketPlace">Market Place <span
                                    class="bg-red"><b>*</b></span></label>
                            <select name="MarketPlace" class="select2 form-select" id="MarketPlace">
                                <option value="" selected>-Select Market Place-</option>
                                @foreach ($MarketPlace as $row)
                                    <option value="{{ $row->market_place_id }}">{{ $row->place_nm }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="QuantityOfSell">Quantity Of Sell <span
                                    class="bg-red"><b>*</b></span></label>
                            <input type="text" class="form-control" id="QuantityOfSell" name="QuantityOfSell"
                                placeholder="Enter Total Quantity">
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="InvoiceNo">Invoice No. <span
                                    class="bg-red"><b>*</b></span></label>
                            <input type="text" class="form-control" id="InvoiceNo" name="InvoiceNo"
                                placeholder="Enter Invoice No.">
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="CustomerName">Customer Name <span
                                    class="bg-red"><b>*</b></span></label>
                            <input type="text" class="form-control" id="CustomerName" name="CustomerName" placeholder="Enter Customer Name">
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="ContactNo">Contact No. </label>
                            <input type="text" class="form-control" id="ContactNo" name="ContactNo" placeholder="Enter Contact No.">
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="EmailAddress">Email Address </label>
                            <input type="text" class="form-control" id="EmailAddress" name="EmailAddress"
                                placeholder="Enter Email Address">
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="DateOfSell">Date Of Sell <span
                                    class="bg-red"><b>*</b></span></label>
                            <input type="date" class="form-control" id="DateOfSell" name="DateOfSell">
                        </div>
                    </div>
                </div>

                <div id="MarketPlaceProductContainer">
                    <div class="row">
                        <div class="col-lg-12">
                            @if (!empty($ProductMoreInfo))
                                <div class="card shadow-sm p-3 mb-4">
                                    <label class="form-check-label mb-2">Select Product Color For Sell</label>
                                    <hr class="my-1">

                                    <div class="d-flex flex-wrap gap-4 mt-3">
                                        @php
                                            $shownColors = [];
                                        @endphp

                                        @foreach ($ProductMoreInfo as $group)
                                            @if (!in_array($group['color_id'], $shownColors))
                                                <div class="form-check">
                                                    <input class="form-check-input color-checkbox" type="checkbox"
                                                        value="{{ $group['color_id'] }}"
                                                        id="color_{{ $group['color_id'] }}">
                                                    <label class="form-check-label" for="color_{{ $group['color_id'] }}">
                                                        {{ $group['color'] }}
                                                    </label>
                                                </div>
                                                @php
                                                    $shownColors[] = $group['color_id'];
                                                @endphp
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="col-lg-12">
                            {{-- <h5 class="mb-3">Add Product Purchase Details</h5> --}}

                            @if (!empty($ProductMoreInfo))
                                @foreach ($ProductMoreInfo as $group)
                                    @php
                                        $isVisible = false;
                                        foreach ($group['product_data'] as $product) {
                                            if ($product['status'] == 1) {
                                                $isVisible = true;
                                                break;
                                            }
                                        }
                                    @endphp


                                    <div class="card shadow-sm p-3 mb-4" data-color="{{ $group['color'] }}"
                                        id="section_color_{{ $group['color_id'] }}" style="display: none;">
                                        <div class="row mb-2">
                                            <div class="col-12">
                                                <h5 class="text-primary">{{ $group['color'] }} Variants</h5>
                                            </div>
                                        </div>


                                        @foreach ($group['product_data'] as $index => $product)
                                            <div class="row align-items-end g-3 product-row mb-2">
                                                <input type="hidden" name="row_id[]" class="product-sell-id"
                                                    value="{{ $product['product_sell_id'] }}">

                                                <div class="col-md-1">
                                                    <label class="form-label">Color</label>
                                                    <input type="text" name="color_name[]"
                                                        class="form-control color-input" value="{{ $group['color'] }}"
                                                        disabled>
                                                </div>

                                                <div class="col-md-1">
                                                    <label class="form-label">Size</label>
                                                    <input type="text" name="size_id[]"
                                                        class="form-control size-input" value="{{ $product['size'] }}"
                                                        disabled>
                                                </div>

                                                <div class="col-md-1">
                                                    <label class="form-label">Qty Purchased</label>
                                                    <input type="number" class="form-control qty-purchased-input"
                                                        name="qty_purchased[]" value="{{ $product['total_qty'] }}"
                                                        placeholder="Qty" disabled>
                                                </div>

                                                <div class="col-md-1">
                                                    <label class="form-label">Available Qty</label>
                                                    <input type="number" class="form-control available-qty-input"
                                                        name="available_qty[]" value="{{ $product['remain_qty'] }}"
                                                        placeholder="Qty" disabled>
                                                </div>

                                                <div class="col-md-2">
                                                    <label class="form-label">Purchase Price/Unit (₹)</label>
                                                    <input type="text" name="purchase_price[]"
                                                        onkeypress="return isNumber(event);"
                                                        class="form-control purchase-price-input"
                                                        value="{{ $product['purchase_price'] }}" placeholder="₹ per unit"
                                                        disabled>
                                                </div>

                                                <div class="col-md-2">
                                                    <label class="form-label">Sell Price/Unit (₹)</label>
                                                    <input type="text" name="sell_price[]"
                                                        onkeypress="return isNumber(event);"
                                                        class="form-control sell-price-input" placeholder="₹ Sell price">
                                                </div>

                                                <div class="col-md-2">
                                                    <label class="form-label">Sell Qty</label>
                                                    <input type="text" name="sell_qty[]"
                                                        class="form-control sell-qty-input" placeholder="Enter Sell Qty">
                                                </div>

                                                <div class="col-md-2">
                                                    <label class="form-label">Total Amount</label>
                                                    <input type="text" name="total_amt[]"
                                                        class="form-control total-input" placeholder="Total Amount"
                                                        readonly>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            @else
                                <h3
                                    style="text-align: center;font-weight: 600;margin-top: 33px;color: #ffffff;background: #ff0000de;padding: 10px;">
                                    Stock Not Available</h3>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-8 mt-5">
                        <button type="button" class="btn btn-primary" id="SubmitMarketPlaceStockSell">Save</button>
                    </div>
                    <div class="col-lg-4" style="text-align: right;">
                        <h4 class="mb-0" style="font-weight: 600;">Total Amount - <span id="grandTotal">₹ 0.00</span>
                        </h4>
                        <input type="hidden" id="h_grand_total" name="h_grand_total" value="0.00">
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- / Content -->
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function setupAutoTotalCalculation() {
                function updateGrandTotal() {
                    let grandTotal = 0;
                    document.querySelectorAll('.product-row').forEach(row => {
                        const qtyInput = row.querySelector('.sell-qty-input');
                        const priceInput = row.querySelector('.sell-price-input');

                        const qty = parseFloat(qtyInput?.value) || 0;
                        const price = parseFloat(priceInput?.value) || 0;

                        if (!isNaN(qty) && !isNaN(price)) {
                            grandTotal += qty * price;
                        }
                    });

                    const grandTotalInput = document.getElementById('grandTotal');
                    if (grandTotalInput) {
                        grandTotalInput.innerHTML = "₹ " + grandTotal.toFixed(2);
                        document.getElementById("h_grand_total").value = grandTotal.toFixed(2);
                    }
                }





                document.querySelectorAll('.product-row').forEach(row => {
                    const qtyInput = row.querySelector('.sell-qty-input');
                    const priceInput = row.querySelector('.sell-price-input');
                    const totalInput = row.querySelector('.total-input');

                    const calculateTotal = () => {
                        const qty = parseFloat(qtyInput.value) || 0;
                        const price = parseFloat(priceInput.value) || 0;
                        const total = qty * price;

                        if (!isNaN(total)) {
                            totalInput.value = total.toFixed(2);
                        } else {
                            totalInput.value = '';
                        }

                        updateGrandTotal();
                    };

                    if (qtyInput && priceInput && totalInput) {
                        qtyInput.addEventListener('input', calculateTotal);
                        priceInput.addEventListener('input', calculateTotal);
                    }
                });

                updateGrandTotal();
            }


            document.getElementById('SubmitMarketPlaceStockSell').addEventListener('click', function() {

                var product_id = document.getElementById("product_id");
                var ProductName = document.getElementById("ProductName");
                var MarketPlace = document.getElementById("MarketPlace");
                var QuantityOfSell = document.getElementById("QuantityOfSell");
                var InvoiceNo = document.getElementById("InvoiceNo");

                var CustomerName = document.getElementById("CustomerName");
                var ContactNo = document.getElementById("ContactNo");
                var EmailAddress = document.getElementById("EmailAddress");
                var DateOfSell = document.getElementById("DateOfSell");
                var GrandTotal = document.getElementById("h_grand_total")



                ProductName.style.borderColor = "#E3E3E3"
                MarketPlace.style.borderColor = "#E3E3E3"
                QuantityOfSell.style.borderColor = "#E3E3E3"
                InvoiceNo.style.borderColor = "#E3E3E3"
                CustomerName.style.borderColor = "#E3E3E3"
                DateOfSell.style.borderColor = "#E3E3E3"

                if (MarketPlace.value.trim().length < 1) {
                    toastr.warning('Please Select Market Place!', 'Warning');
                    MarketPlace.focus();
                    MarketPlace.style.borderColor = "#FF0000"
                    return false;
                } else if (QuantityOfSell.value.trim().length < 1) {
                    toastr.warning('Please Enter Sell Quantity!', 'Warning');
                    QuantityOfSell.focus();
                    QuantityOfSell.style.borderColor = "#FF0000"
                    return false;
                } else if (InvoiceNo.value.trim().length < 1) {
                    toastr.warning('Please Enter Invoice No.!', 'Warning');
                    InvoiceNo.focus();
                    InvoiceNo.style.borderColor = "#FF0000"
                    return false;
                } else if (CustomerName.value.trim().length < 1) {
                    toastr.warning('Please Enter Customer Name!', 'Warning');
                    CustomerName.focus();
                    CustomerName.style.borderColor = "#FF0000"
                    return false;
                } else if (DateOfSell.value.trim().length < 1) {
                    toastr.warning('Please Select Date Of Sell!', 'Warning');
                    DateOfSell.focus();
                    DateOfSell.style.borderColor = "#FF0000"
                    return false;
                } else {
                    const container = document.getElementById('MarketPlaceProductContainer');
                    const cards = container.querySelectorAll('.card');

                    const purchaseData = [];
                    let hasError = false;
                    let grandTotal = 0;
                    let totalQty = 0;

                    // Reset errors
                    container.querySelectorAll('input, select').forEach(input => {
                        input.classList.remove('is-invalid');
                    });
                    cards.forEach(card => {
                        card.classList.remove('border', 'border-danger');
                    });

                    let hasAtLeastOneFilledRow = false;
                    let TotalSell = 0; // initialize before outer loop

                    cards.forEach(card => {
                        const rows = card.querySelectorAll('.product-row');
                        let cardValid = false;

                        rows.forEach(row => {
                            const product_sell_id = row.querySelector('.product-sell-id')
                                ?.value?.trim();
                            const color = row.querySelector('.color-input')?.value?.trim();
                            const size = row.querySelector('.size-input')?.value?.trim();
                            const qtyPurchased = row.querySelector('.qty-purchased-input')
                                ?.value?.trim();
                            const availableQty = row.querySelector('.available-qty-input')
                                ?.value?.trim();
                            const purchasePrice = row.querySelector('.purchase-price-input')
                                ?.value?.trim();
                            const sellPriceInput = row.querySelector('.sell-price-input');
                            const sellQtyInput = row.querySelector('.sell-qty-input');
                            const totalInput = row.querySelector('.total-input');

                            const sellPrice = sellPriceInput?.value.trim();
                            const sellQty = sellQtyInput?.value.trim();
                            const totalAmt = totalInput?.value.trim();

                            const isSellQtyFilled = sellQty !== "" && !isNaN(sellQty);
                            const isSellPriceFilled = sellPrice !== "" && !isNaN(sellPrice);

                            // If all fields are blank, skip the row (user didn't touch it)
                            if (sellQty === "" && sellPrice === "") {
                                return; // Skip this row
                            }

                            if (isSellQtyFilled) {
                                TotalSell += parseInt(sellQty);
                            }

                            hasAtLeastOneFilledRow = true; // At least one row touched

                            // Validate individual fields
                            if (!isSellQtyFilled) {
                                sellQtyInput?.classList.add('is-invalid');
                                hasError = true;
                            }
                            if (!isSellPriceFilled) {
                                sellPriceInput?.classList.add('is-invalid');
                                hasError = true;
                            }


                            // If valid data
                            if (isSellQtyFilled && isSellPriceFilled && !isNaN(totalAmt)) {
                                grandTotal += parseFloat(totalAmt);
                                totalQty += parseInt(sellQty);
                                cardValid = true;

                                purchaseData.push({
                                    product_sell_id: product_sell_id || '',
                                    color: color || '',
                                    sizeField: size || '',
                                    qtyPurchased: qtyPurchased || '',
                                    availableQty: availableQty || '',
                                    purchasePrice: purchasePrice || '',
                                    sellPrice: sellPrice || '',
                                    sellQty: sellQty || '',
                                    totalAmt: totalAmt || ''
                                });
                            }
                        });

                        if (!cardValid) {
                            card.classList.add('border', 'border-danger');
                        }
                    });

                    const enteredQty = parseInt(QuantityOfSell.value);
                    if (!isNaN(enteredQty) && enteredQty !== TotalSell) {
                        toastr.error('Sell Quantity does not match total entered quantities.', 'Error');
                        return false;
                    }

                    // ✅ Final error handling
                    if (!hasAtLeastOneFilledRow) {
                        toastr.error('Please fill at least one product row.', 'Error');
                        return false;
                    }

                    if (hasError) {
                        toastr.error('Please correct the invalid inputs.', 'Error');
                        return false;
                    }

                    var data = {
                        'product_id': product_id.value,
                        'product_name': ProductName.value,
                        'market_place': MarketPlace.value,
                        'quantity_sell': QuantityOfSell.value,
                        'invoice_no': InvoiceNo.value,
                        'customer_name': CustomerName.value,
                        'contact_no': ContactNo.value,
                        'email_address': EmailAddress.value,
                        'date_sell': DateOfSell.value,
                        'grand_total': GrandTotal.value,
                        'purchase_data': purchaseData,
                        'flag': 'A'
                    }


                    loaderShow();

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        type: "POST",
                        url: base_url + 'market-place-order-action',
                        data: data,
                        dataType: "json",
                        success: function(response) {
                            loaderHide()
                            if (response.status == '1') {
                                toastr.success(response.message, 'Success');
                                setInterval(function() {
                                    window.location.replace(base_url + "stock");
                                }, 500);
                            } else {
                                toastr.error(response.message, 'Error');
                            }
                        }
                    });
                    return false;
                }
            });

            setupAutoTotalCalculation();
        });




        document.addEventListener('DOMContentLoaded', function() {
            const template = document.querySelector('.template-row');

            document.querySelectorAll('.add-row').forEach(btn => {
                btn.addEventListener('click', function() {
                    const card = this.closest('.card');
                    const color = card.getAttribute('data-color');
                    const clone = template.cloneNode(true);
                    clone.classList.remove('d-none', 'template-row');
                    clone.querySelector('.color-input').value = color;
                    card.appendChild(clone);
                });
            });

            document.addEventListener('click', function(e) {
                if (e.target.closest('.remove-row')) {
                    e.target.closest('.product-row').remove();
                }
            });
        });
    </script>
@endsection
