@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Purchase-Stock";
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

            .is-invalid {
                border-color: red !important;
            }

            .border {
                border: 2px solid #dee2e6 !important;
            }

            .border-danger {
                border-color: red !important;
            }
        </style>

        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-lg-6">
                        <h5 class="card-title mb-0">Purchase Stock</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        <a href="{{ config('app.url') }}admin/stock-purchases" class="btn btn-sm btn-primary"
                            onclick="backtoList()"><i class='fa fa-long-arrow-left'></i>&nbsp; Back</a>
                    </div>
                </div>
            </div>
            <div class="card-body table-responsive">
                <div class="row">
                    <div class="col-lg-2">
                        <div class="mb-6">
                            <label class="form-label" for="basic-default-fullname">Product Name <span
                                    class="bg-red"><b>*</b></span> </label>
                            <input type="text" class="form-control" id="ProductName" name="ProductName"
                                value="{{ $ProductData->product_nm }}" disabled>
                        </div>

                        <input type="hidden" id="product_id" name="product_id" value="{{ $ProductData->product_id }}">
                    </div>
                    <div class="col-lg-2">
                        <div class="mb-6">
                            <label class="form-label" for="TotalQuantityOfPurchase">Total Quantity Of Purchase <span
                                    class="bg-red"><b>*</b></span></label>
                            <input type="text" class="form-control" id="TotalQuantityOfPurchase"
                                name="TotalQuantityOfPurchase" placeholder="Enter Total Quantity">
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="basic-default-fullname">Select Invoice <span
                                    class="bg-red"><b>*</b></span></label>
                            <input id="InvoiceSelect" class="form-control typeahead" name="InvoiceSelect" type="text"
                                autocomplete="off" placeholder="Enter Invoice No." />
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label for="select2Basic" class="form-label">Vender Name <span
                                    class="bg-red"><b>*</b></span></label>
                            <select id="VenderName" name="VenderName" class="select2 form-select " data-allow-clear="true">
                                @foreach ($VenderData as $row)
                                    <option value="{{ $row->vender_id }}">{{ $row->vender_nm }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-2">
                        <div class="mb-6">
                            <label for="select2Basic" class="DateOfPurchase">Purchase Date <span
                                    class="bg-red"><b>*</b></span></label>
                            <input type="date" class="form-control" id="DateOfPurchase" name="DateOfPurchase">
                        </div>
                    </div>
                </div>

                <div id="productPurchaseContainer">
                    <div class="row">
                        <div class="col-lg-12">
                            <h5 class="mb-3">Add Product Purchase Details</h5>

                            <div class="card shadow-sm p-3 mb-4">
                                <label class="form-check-label mb-2">Select Product Color</label>
                                <hr class="my-1">

                                <div class="d-flex flex-wrap gap-4 mt-3">
                                    @foreach ($ColorData as $row)
                                        <div class="form-check">
                                            <input class="form-check-input color-checkbox" type="checkbox"
                                                value="{{ $row->color_id }}" id="color_{{ $row->color_id }}">
                                            <label class="form-check-label" for="color_{{ $row->color_id }}">
                                                {{ $row->color_nm }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>


                            <!-- Hidden Template Row -->
                            <div class="template-row d-none">
                                <div class="row align-items-end g-3 mt-3 product-row">
                                    <div class="col-md-2">
                                        <input type="text" class="form-control" readonly> <!-- for color name -->
                                        <input type="hidden" class="color-input"> <!-- for color_id -->

                                    </div>
                                    <div class="col-md-2">
                                        <select class="form-select size-select">
                                            <option value="" selected>Select Size</option>
                                            @foreach ($SizeData as $row)
                                                <option value="{{ $row->size_id }}">{{ $row->size }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-1">
                                        <input type="number" class="form-control qty-input" placeholder="Qty">
                                    </div>
                                   <div class="col-md-2">
                                        <input type="number" class="form-control weight-input" name="weight" placeholder="Weight (kg)" min="0.001" step="0.001" required>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" class="form-control price-input" placeholder="₹ per unit">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" class="form-control total-input" readonly
                                            placeholder="₹ Total">
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-danger p-2 remove-row">
                                            <i class="bx bx-minus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>


                            @foreach ($ColorData as $row)
                                <!-- Red Card -->
                                <div class="card shadow-sm p-3 mb-4" data-color="{{ $row->color_nm }}"
                                    id="section_color_{{ $row->color_id }}" style="display: none;">
                                    <div class="row align-items-end g-3 product-row">
                                        <div class="col-md-2">
                                            <label class="form-label">Color</label>
                                            <input type="text" class="form-control" value="{{ $row->color_nm }}"
                                                readonly>
                                            <input type="hidden" class="color-input" value="{{ $row->color_id }}">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Size</label>
                                            <select class="form-select size-select">
                                                <option value="" selected>Select Size</option>
                                                @foreach ($SizeData as $row)
                                                    <option value="{{ $row->size_id }}">{{ $row->size }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-1">
                                            <label class="form-label">Quantity</label>
                                            <input type="number" class="form-control qty-input" placeholder="Qty">
                                        </div>
                                          <div class="col-md-2">
                                              <label class="form-label">Weight (gram)</label>
                                        <input type="number" class="form-control weight-input" name="weight" placeholder="Weight (kg)" min="0.001" step="0.001" required>
                                    </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Price/Unit (₹)</label>
                                            <input type="number" class="form-control price-input" placeholder="₹ per unit">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Total Price</label>
                                            <input type="number" class="form-control total-input" placeholder="₹ Total" readonly>
                                        </div>
                                        <div class="col-md-1">
                                            <label class="form-label d-block">&nbsp;</label>
                                            <button type="button" class="btn btn-primary p-2 add-row">
                                                <i class="bx bx-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>


                <div class="col-lg-12 mt-5">
                    <input type="hidden" id="grandTotal" name="grand_total">
                    <button type="button" id="submitPurchase" class="btn btn-primary">Save</button>
                </div>
            </div>
        </div>
    </div>
    <!-- / Content -->
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const templateRow = document.querySelector('.template-row .product-row');

            // Auto total calculation
            function setupAutoTotalCalculation() {
                document.querySelectorAll('.product-row').forEach(row => {
                    const qtyInput = row.querySelector('.qty-input');
                    const priceInput = row.querySelector('.price-input');
                    const totalInput = row.querySelector('.total-input');

                    if (qtyInput && priceInput && totalInput) {
                        const calculateTotal = () => {
                            const qty = parseFloat(qtyInput.value);
                            const price = parseFloat(priceInput.value);
                            if (!isNaN(qty) && !isNaN(price)) {
                                totalInput.value = (qty * price).toFixed(2);
                            } else {
                                totalInput.value = '';
                            }
                        };

                        qtyInput.addEventListener('input', calculateTotal);
                        priceInput.addEventListener('input', calculateTotal);
                    }
                });
            }

            document.querySelectorAll('.add-row').forEach(btn => {
                btn.addEventListener('click', function() {
                    const card = this.closest('.card');

                    // Get color name and ID from existing visible row in card
                    const colorName = card.querySelector('input[readonly]')?.value;
                    const colorId = card.querySelector('.color-input')?.value;

                    // Clone the hidden template row
                    const templateRow = document.querySelector('.template-row .product-row');
                    const clone = templateRow.cloneNode(true);

                    // Fill in color name and hidden ID
                    clone.querySelector('input[readonly]').value = colorName;
                    clone.querySelector('.color-input').value = colorId;

                    // Optionally reset the rest of the inputs (optional but recommended)
                    clone.querySelector('.size-select').value = '';
                    clone.querySelector('.qty-input').value = '';
                    clone.querySelector('.price-input').value = '';
                    clone.querySelector('.total-input').value = '';
                    clone.querySelector('.weight-input').value = '';

                    // Append the new row to the same card
                    card.appendChild(clone);

                    // Enable auto calculation for this row
                    setupAutoTotalCalculation();
                });
            });



            // Remove row
            document.addEventListener('click', function(e) {
                if (e.target.closest('.remove-row')) {
                    e.target.closest('.product-row').remove();
                }
            });

            // Submit
            document.getElementById('submitPurchase').addEventListener('click', function() {

                var product_id = document.getElementById("product_id");
                var total_qty_purchase = document.getElementById("TotalQuantityOfPurchase");
                var invoice_no = document.getElementById("InvoiceSelect");
                var vender_name = document.getElementById("VenderName");
                var purchase_date = document.getElementById("DateOfPurchase");


                total_qty_purchase.style.borderColor = "#E3E3E3"
                invoice_no.style.borderColor = "#E3E3E3"
                vender_name.style.borderColor = "#E3E3E3"
                purchase_date.style.borderColor = "#E3E3E3"

                if (total_qty_purchase.value.trim().length < 1) {
                    toastr.warning('Please Enter Total Quantity Of Purchase!', 'Warning');
                    total_qty_purchase.focus();
                    total_qty_purchase.style.borderColor = "#FF0000"
                    return false;
                } else if (invoice_no.value.trim().length < 1) {
                    toastr.warning('Please Enter Invoice No.!', 'Warning');
                    invoice_no.focus();
                    invoice_no.style.borderColor = "#FF0000"
                    return false;
                } else if (vender_name.value.trim().length < 1) {
                    toastr.warning('Please Select Vender Name!', 'Warning');
                    vender_name.focus();
                    vender_name.style.borderColor = "#FF0000"
                    return false;
                } else if (purchase_date.value.trim().length < 1) {
                    toastr.warning('Please Select Purchase Date!', 'Warning');
                    purchase_date.focus();
                    purchase_date.style.borderColor = "#FF0000"
                    return false;
                } else {
                    const container = document.getElementById('productPurchaseContainer');
                    const cards = container.querySelectorAll('.card');

                    const purchaseData = [];
                    let hasError = false;
                    let grandTotal = 0; // Reset total
                    let totalQty = 0;

                    // Reset errors
                    container.querySelectorAll('input, select').forEach(input => {
                        input.classList.remove('is-invalid');
                    });
                    cards.forEach(card => {
                        card.classList.remove('border', 'border-danger');
                    });

                    cards.forEach(card => {
                        const rows = card.querySelectorAll('.product-row');
                        let cardHasValidData = false;

                        rows.forEach(row => {
                            const color = row.querySelector('.color-input')?.value.trim();
                            const sizeField = row.querySelector('.size-select');
                            const qtyField = row.querySelector('.qty-input');
                            const priceField = row.querySelector('.price-input');
                            const totalField = row.querySelector('.total-input');
                            const weightField = row.querySelector('.weight-input');

                            const size = sizeField?.value.trim();
                            const qty = qtyField?.value.trim();
                            const price = priceField?.value.trim();
                            const total = totalField?.value.trim();
                            const weight = weightField?.value.trim();
                            

                            const anyValueFilled = size || qty || price || total || weight;

                            // Validation
                            if (anyValueFilled) {
                                if (!size) {
                                    sizeField.classList.add('is-invalid');
                                    hasError = true;
                                }
                                if (!qty || isNaN(qty) || qty <= 0) {
                                    qtyField.classList.add('is-invalid');
                                    hasError = true;
                                }
                                if (!price || isNaN(price) || price <= 0) {
                                    priceField.classList.add('is-invalid');
                                    hasError = true;
                                }
                                if (!total || isNaN(total) || total <= 0) {
                                    totalField.classList.add('is-invalid');
                                    hasError = true;
                                }
                                
                                if (!weight || isNaN(weight) || weight <= 0) {
                                    weightField.classList.add('is-invalid');
                                    hasError = true;
                                }
                            }

                            // Valid row data
                            if (size && qty && !isNaN(total)) {
                                const totalValue = parseFloat(total);
                                grandTotal += totalValue;

                                const qtyValue = parseInt(qty);
                                totalQty += qtyValue;

                                cardHasValidData = true;
                                purchaseData.push({
                                    color: color,
                                    size: size,
                                    qty: qty,
                                    weight:weight,
                                    price_per_unit: price,
                                    total_price: total
                                });
                            }
                        });

                        // Highlight empty card
                        if (purchaseData.length === 0) {
                            card.classList.add('border', 'border-danger');
                            return false;
                        }
                    });


                    // Set grand total in hidden input
                    document.getElementById('grandTotal').value = grandTotal.toFixed(2);
                    console.log('Purchase Data:', purchaseData);
                    console.log('Grand Total:', grandTotal.toFixed(2));

                    // Validate if TotalQuantityOfPurchase matches totalQty
                    const enteredTotalQty = parseInt(document.getElementById(
                        'TotalQuantityOfPurchase').value);
                    if (isNaN(enteredTotalQty) || enteredTotalQty !== totalQty) {
                        alert(
                            `Total quantity mismatch. You entered ${enteredTotalQty}, but total from products is ${totalQty}.`
                        );
                        return false;
                    }

                    if (hasError) {
                        alert('Please fill all required fields correctly for filled rows.');
                        return;
                    }

                    if (purchaseData.length === 0) {
                        alert('Please fill at least one product row.');
                        return;
                    }




                    var data = {
                        'product_id': product_id.value,
                        'total_qty_purchase': total_qty_purchase.value,
                        'invoice_no': invoice_no.value,
                        'vender_name': vender_name.value,
                        'purchase_date': purchase_date.value,
                        'total_amt': grandTotal,
                        'purchase_data': purchaseData,
                        'flag': 'A'
                    }

                    loaderShow()

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        type: "POST",
                        url: base_url + 'add-stock-action',
                        data: data,
                        dataType: "json",
                        success: function(response) {
                            loaderHide()
                            if (response.status == '1') {
                                toastr.success(response.message, 'Success');
                                setInterval(function() {
                                    window.location.replace(base_url +
                                        "stock-purchases");
                                }, 500);
                            } else {
                                toastr.error(response.message, 'Error');
                            }
                        }
                    });
                    return false;
                }
            });

            // Clear borders on body click
            document.body.addEventListener('click', function(e) {
                if (e.target.closest('#submitPurchase')) return;

                document.querySelectorAll('.card').forEach(card => {
                    card.classList.remove('border', 'border-danger');
                });
            });

            // Setup auto total for initial rows
            setupAutoTotalCalculation();
        });
    </script>
@endsection
