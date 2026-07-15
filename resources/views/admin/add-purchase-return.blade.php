@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Return";
    </script>

    <style>
        .shadow-sm {
            box-shadow: 0 0.125rem 0.375rem 0 rgb(34 48 62 / 37%) !important;
        }
    </style>
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Product List Table -->
        <div class="card">
            <div class="card-header p-4">
                <div class="row">
                    <div class="col-lg-6">
                        <h5 class="card-title mb-0">Purchase Return</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        <a href="{{ config('app.url') }}admin/purchase-return" class="btn btn-sm btn-primary"><i
                                class='bx bx-left'></i> Back</a>
                    </div>
                </div>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="InvoiceSelect">Purchase Invoice No. <span
                                    class="bg-red"><b>*</b></span></label>
                            <input id="InvoiceSelect" class="form-control typeahead" name="InvoiceSelect" type="text"
                                autocomplete="off" placeholder="Enter Invoice No." onchange="CheckInvoice()" />
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="VendorName">Vendor Name <span
                                    class="bg-red"><b>*</b></span></label>
                            <input type="text" class="form-control" id="VendorName" name="VendorName"
                                placeholder="Enter Vendor Name" readonly>
                            <input type="hidden" id="vender_id" name="vender_id">
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="ReturnDate">Return Date <span
                                    class="bg-red"><b>*</b></span></label>
                            <input type="date" class="form-control" id="ReturnDate" name="ReturnDate">
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="QuantityReturned">Quantity Returned <span
                                    class="bg-red"><b>*</b></span></label>
                            <input type="text" class="form-control" id="QuantityReturned" name="QuantityReturned"
                                placeholder="Enter Quantity Returned">
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="ReturnReason">Return Reason <span
                                    class="bg-red"><b>*</b></span></label>
                            <select name="ReturnReason" class="form-control" id="ReturnReason">
                                <option value="">-Select Return Reason-</option>
                                <option value="Damaged">Damaged</option>
                                <option value="Wrong Product">Wrong Product</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div id="ColorCheckboxSection"></div>
                        <div id="ProductColorDetailsSection"></div>
                    </div>

                    <div class="col-lg-12">
                        <div class="mb-6">
                            <label class="form-label" for="ReturnRemarks">Remarks</label>
                            <textarea name="ReturnRemarks" class="form-control" id="ReturnRemarks" rows="5"></textarea>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <button type="button" class="btn btn-primary" onclick="AddReturnReq()">Save</button>
                    </div>
                </div>
            </div>
        </div>


    </div>
    <!-- / Content -->


    <script>
        function AddReturnReq() {
            const InvoiceSelect = document.getElementById("InvoiceSelect");
            const VendorName = document.getElementById("VendorName");
            const VendorId = document.getElementById("vender_id");
            const ReturnDate = document.getElementById("ReturnDate");
            const QuantityReturned = document.getElementById("QuantityReturned");
            // const ReturnStatus = document.getElementById("ReturnStatus");
            const ReturnReason = document.getElementById("ReturnReason");
            const ReturnRemarks = document.getElementById("ReturnRemarks");

            // ✅ Field Validations
            if (InvoiceSelect.value.trim().length < 1) {
                toastr.warning('Please Enter Invoice No.!', 'Warning');
                InvoiceSelect.focus();
                InvoiceSelect.style.borderColor = "#FF0000";
                return false;
            } else if (ReturnDate.value.trim().length < 1) {
                toastr.warning('Please Select Return Date!', 'Warning');
                ReturnDate.focus();
                ReturnDate.style.borderColor = "#FF0000";
                return false;
            } else if (QuantityReturned.value.trim().length < 1) {
                toastr.warning('Please Enter Return Quantity!', 'Warning');
                QuantityReturned.focus();
                QuantityReturned.style.borderColor = "#FF0000";
                return false;
            } else if (ReturnReason.value.trim().length < 1) {
                toastr.warning('Please Select Return Reason!', 'Warning');
                ReturnReason.focus();
                ReturnReason.style.borderColor = "#FF0000";
                return false;
            }


            const published_product_data = [];
            let hasError = false;
            let totalReserve = 0;

            document.querySelectorAll(".card[data-color]").forEach(card => {
                const color = card.getAttribute("data-color");

                card.querySelectorAll(".product-row").forEach(row => {
                    const size = row.querySelector("select")?.value || '';
                    const row_id = row.querySelector('input[name="row_id"]')?.value || '';
                    const qty_purchased = row.querySelector('input[name="qty_purchased"]')?.value || '';
                    const purchase_price = row.querySelector('input[name="purchase_price"]')?.value || '';
                    const remaining_qty = row.querySelector('input[name="remaining_qty"]')?.value || '';
                    const return_qty = row.querySelector('input[name="return_qty"]')?.value || '';
                    const checkbox = row.querySelector('input[type="checkbox"]');
                    const isReturn = checkbox?.checked ? 1 : 0;

                    // Optional: Validate return_qty only if checkbox is checked
                    if (isReturn) {
                        if (!return_qty || isNaN(return_qty) || parseFloat(return_qty) === 0) {
                            row.querySelector('input[name="return_qty"]')?.classList.add('is-invalid');
                            hasError = true;
                        }

                        // Check if return_qty is greater than remaining_qty
                        if (parseInt(return_qty) > parseInt(remaining_qty)) {
                            row.querySelector('input[name="return_qty"]')?.classList.add('is-invalid');
                            toastr.warning('Return quantity cannot be greater than remaining quantity!',
                                'Warning');
                            hasError = true;
                        }

                        // Push data into final array
                        published_product_data.push({
                            color: color,
                            row_id: row_id,
                            size: size,
                            qty_purchased: qty_purchased,
                            purchase_price: purchase_price,
                            remaining_qty: remaining_qty,
                            return_qty: return_qty,
                            is_return: isReturn
                        });

                        totalReserve += parseInt(return_qty ||
                            0); // assuming totalReserve is sum of return quantities
                    }
                });

            });

            const enteredReserveQty = parseInt(document.getElementById('QuantityReturned').value);
            if (!isNaN(enteredReserveQty) && enteredReserveQty !== totalReserve) {
                alert(
                    `Total quantity mismatch. You entered ${enteredReserveQty}, but total from products is ${totalReserve}.`
                );
                return false;
            }

            if (hasError) {
                toastr.error("Please fix errors before submitting.", "Validation Error");
                return false;
            }

            // ✅ Everything Valid – Prepare Data to Submit
            const data = {
                'invoice_no': InvoiceSelect.value,
                'vender_id': VendorId.value,
                'return_date': ReturnDate.value,
                'return_qty': enteredReserveQty,
                'return_reason': ReturnReason.value,
                'return_remarks': ReturnRemarks.value,
                'product_data': published_product_data,
                'flag': 'Add-Request'
            };

            loaderShow()

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + 'purchase-return-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    loaderHide()
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');
                        setInterval(function() {
                            window.location.replace(base_url + "purchase-return");
                        }, 500);
                    } else {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
            return false;
        }




        function CheckInvoice() {
            var invoice = document.getElementById("InvoiceSelect").value;

            var data = {
                'invoice': invoice,
                'flag': 'Check-Invoice'
            }

            loaderShow();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + 'purchase-return-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    console.log(response);
                    loaderHide()
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');

                        var invoice_data = response.invoice_data;
                        var vender_data = response.vender_data;

                        document.getElementById("vender_id").value = vender_data.vender_id;
                        document.getElementById("VendorName").value = vender_data.vender_nm;

                        let productData = response.product_data;
                        let finalHTML = ''; // Combine both checkbox and detail content

                        productData.forEach(product => {
                            // ✅ Start Product Card
                            finalHTML += `
        <div class="card shadow-sm p-3 mb-4">
            <h6 class="fw-bold mb-3">${product.product_nm}</h6>
            <div class="d-flex flex-wrap gap-3 mb-3">
    `;

                            // ✅ Group by color_id
                            let colorMap = {};
                            product.colors.forEach(colorObj => {
                                const colorId = colorObj.color_id;
                                if (!colorMap[colorId]) {
                                    colorMap[colorId] = {
                                        color_id: colorId,
                                        color: colorObj.color,
                                        product_data: []
                                    };
                                }
                                colorMap[colorId].product_data.push(...colorObj.product_data);
                            });

                            // ✅ Checkboxes + Details (inside same card)
                            Object.values(colorMap).forEach(colorObj => {
                                let colorId = `color_${product.product_nm}_${colorObj.color_id}`
                                    .replace(/\s+/g, '_');

                                // Checkbox
                                finalHTML += `
            <div class="form-check me-3 mb-2">
                <input class="form-check-input color-checkbox" type="checkbox" value="${colorObj.color_id}" id="${colorId}" data-target="${colorId}_row">
                <label class="form-check-label" for="${colorId}">${colorObj.color}</label>
            </div>
        `;

                                // Detail rows (initially hidden)
                                finalHTML += `
            <div class="card shadow-sm p-3 mb-4 color-detail-row" id="${colorId}_row" style="display:none;" data-color="${colorObj.color}">
        `;

                                colorObj.product_data.forEach(productItem => {
                                    finalHTML += `
                <div class="row align-items-end g-3 product-row mb-2">
                    <input type="hidden" name="row_id" value="${productItem.product_sell_id}">

                    <div class="col-md-2">
                        <label class="form-label">Color</label>
                        <input type="text" class="form-control color-input" value="${colorObj.color}" disabled>
                    </div>

                    <div class="col-md-1">
                        <label class="form-label">Size</label>
                        <select class="form-select" disabled>
                            <option selected>${productItem.size}</option>
                        </select>
                    </div>

                    <div class="col-md-1">
                        <label class="form-label">Qty Purchased</label>
                        <input type="number" class="form-control" name="qty_purchased" value="${productItem.qty}" disabled>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Purchase Price/Unit (₹)</label>
                        <input type="text" class="form-control" name="purchase_price" value="${productItem.purchase_price || ''}" disabled>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Remaining Qty</label>
                        <input type="text" class="form-control" name="remaining_qty" disabled value="${productItem.remain_qty || ''}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Return Qty</label>
                        <input type="text" class="form-control" name="return_qty" placeholder="Enter Return Qty">
                    </div>

                    <div class="col-md-1">
                        <label class="form-label" style="font-size: 14px; font-weight:600;">Return</label>
                        <div class="form-check form-check-success form-switch mt-2 mb-2">
                            <input class="form-check-input" type="checkbox" style="width: 51px; height: 24px;">
                        </div>
                    </div>
                </div>
            `;
                                });

                                finalHTML += `</div>`; // End detail section
                            });

                            finalHTML += `</div></div>`; // End checkbox + detail card
                        });

                        // ✅ Render All Together
                        $('#ColorCheckboxSection').html(finalHTML);
                        $('#ProductColorDetailsSection').html(
                            ''); // Clear if you're no longer using separate section


                    } else {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
            return false;
        }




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
