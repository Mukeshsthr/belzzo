@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Manage-Stock";
    </script>
    <div class="container-xxl flex-grow-1 container-p-y">


        <style>
            .product-details-section {
                border: 1px solid #e5e5e5;
                padding: 10px;
                border-radius: 7px;
                background: #eee;
            }

            .product-details-section label {
                font-weight: 600;
            }

            .shadow-sm {
                box-shadow: 0 0.125rem 0.375rem 0 rgb(34 48 62 / 37%) !important;
            }
        </style>

        <input type="hidden" id="product_id" name="product_id" value="{{ $id }}">

        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-lg-6">
                        <h5 class="card-title mb-0">Published Stock</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        <a href="{{ config('app.url') }}admin/stock" class="btn btn-sm btn-primary"
                            onclick="backtoList()"><i class='fa fa-long-arrow-left'></i>&nbsp; Back</a>
                    </div>
                </div>
            </div>
            <style>
                .product-thumnail-image {
                    border: 1px solid #c6c6c6;
                    border-radius: 9px;
                    background: #eee;
                    overflow: hidden;
                    text-align: center
                }
            </style>
            <div class="card-body table-responsive">
                <div class="row">
                    <div class="col-lg-8">
                        <label class="col-form-label">Product Details</label>
                        <div class="product-details-section mb-0">
                            <div class="row">
                                <div class="col-lg-6 mb-3">
                                    <label for="">Product Name</label>
                                    <p class="mb-0">{{ $productData->product_nm }}</p>
                                </div>

                                <div class="col-lg-6 mb-3">
                                    <label for="">Category</label>
                                    <p class="mb-0">{{ $productData->category_nm }}</p>
                                </div>

                                <hr>

                                <div class="col-lg-6 mb-3">
                                    <label for="">Sub Category</label>
                                    <p class="mb-0">{{ $productData->sub_category_nm }}</p>
                                </div>

                                <div class="col-lg-6 mb-3">
                                    <label for="">Available Quantity</label>
                                    <p class="mb-0" id="product_remaining_qty" data-original="{{ $productData->remaining_qty }}">{{ $productData->remaining_qty }}</p>
                                </div>
                            </div>
                        </div>
                        @if (!empty($ProductMoreInfo))
                            <div class="row mt-2 mb-5">
                                <div class="col-lg-6">
                                    <label class="col-form-label">Reserve Quantity <span
                                            style="color: red;">*</span></label>
                                    <input type="text" class="form-control " id="Reserve_Quantity"
                                        name="Reserve_Quantity" placeholder="Enter Reserve Quantity"
                                        value="{{ $productData->reserve_qty }}">
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="col-lg-4">
                        <label class="col-form-label">Product thumbnail Image (500 X 500) <span
                                style="color: red;">*</span></label>
                        <div class="product-thumnail-image" id="thumbnail_image_area"
                            onclick="document.getElementById('UploadProductThumbnailImage').click();">
                            <img id="PreviewProductThumbnailImage"
                                src="{{ config('app.url') }}resources/assets/upload/product_thumbnail_img/{{ $productData->product_thumbnail_img }}"
                                alt="" style="max-width:55%;">
                        </div>

                        <input type="file" style="visibility: hidden" id="UploadProductThumbnailImage"
                            name="UploadProductThumbnailImage"
                            onchange="image_show(0,this, 'PreviewProductThumbnailImage')">
                        <input type="hidden" id="ImageUploadOrNot" name="ImageUploadOrNot"
                            value="{{ $productData->product_thumbnail_img === 'image-upload.png' ? 0 : 1 }}">
                    </div>
                </div>



                <div class="row mt-5">
                    <div class="col-lg-12">
                        @if (!empty($ProductMoreInfo))
                            <h5 class="mb-3">Add Published Product Details</h5>
                        @endif
                        @if (!empty($ProductMoreInfo))
                            <div class="card shadow-sm p-3 mb-4">
                                <label class="form-check-label mb-2">Select Product Color For Published</label>
                                <hr class="my-1">

                                <div class="d-flex flex-wrap gap-4 mt-3">
                                    @php
                                        $shownColors = [];
                                    @endphp

                                    @foreach ($ProductMoreInfo as $group)
                                        @if (!in_array($group['color_id'], $shownColors))
                                            <div class="form-check">
                                                <input class="form-check-input color-checkbox" type="checkbox"
                                                    value="{{ $group['color_id'] }}" id="color_{{ $group['color_id'] }}"
                                                    @if (!empty($group['product_data']) && $group['product_data'][0]['status'] == 1) checked @endif>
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

                        <!-- Hidden Template Row -->
                        <div class="template-row d-none">
                            <div class="row align-items-end g-3 mt-3 product-row">
                                <div class="col-md-2">
                                    <input type="text" class="form-control color-input" value="" disabled>
                                </div>
                                <div class="col-md-2">
                                    <select class="form-select">
                                        <option value="">Select Size</option>
                                        <option>1</option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                        <option>6</option>
                                        <option>7</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <input type="number" class="form-control" placeholder="Qty">
                                </div>
                                <div class="col-md-2">
                                    <input type="number" class="form-control" placeholder="₹ per unit">
                                </div>

                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger p-2 remove-row">
                                        <i class="bx bx-minus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>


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
                                    id="section_color_{{ $group['color_id'] }}"
                                    style="display: {{ $isVisible ? 'block' : 'none' }};">
                                    <div class="row mb-2">
                                        <div class="col-12">
                                            <h5 class="text-primary">{{ $group['color'] }} Variants</h5>
                                        </div>
                                    </div>


                                    @foreach ($group['product_data'] as $product)
                                        <div class="row align-items-end g-3 product-row mb-2">
                                            
                                            <input type="hidden" id="row_id" name="row_id"
                                                value="{{ $product['product_sell_id'] }}">
                                            <div class="col-md-1">
                                                <label class="form-label">Color</label>
                                                <input type="text" name="color_name" id="color_name"
                                                    class="form-control color-input" value="{{ $group['color'] }}"
                                                    disabled>
                                            </div>

                                            <div class="col-md-1">
                                                <label class="form-label">Size</label>
                                                <select class="form-select" disabled>
                                                    <option value="">Select Size</option>
                                                    <option selected>{{ $product['size'] }}</option>
                                                    {{-- You can add all sizes here if needed --}}
                                                </select>
                                            </div>

                                            <div class="col-md-1">
                                                <label class="form-label">Qty Purchased</label>
                                                <input type="number" class="form-control qty-purchased-display" name="qty_purchased"
                                                    value="{{ $product['total_qty'] }}"
                                                    data-original-total="{{ $product['total_qty'] }}"
                                                    placeholder="Qty" disabled>
                                            </div>

                                            <div class="col-md-1">
                                                <label class="form-label">Purchase <br>Price/Unit (₹)</label>
                                                <input type="text" onkeypress="return isNumber(event);"
                                                    name="purchase_price" id="purchase_price" class="form-control"
                                                    value="{{ $product['purchase_price'] }}" placeholder="₹ per unit"
                                                    disabled>
                                            </div>


                                            <div class="col-md-2">
                                                <label class="form-label">Offer Price (₹)</label>
                                                <input type="text" onkeypress="return isNumber(event);"
                                                    name="offer_price" id="offer_price" class="form-control"
                                                    value="{{ $product['offer_price'] }}" placeholder="₹ offer price">
                                            </div>

                                            <div class="col-md-2">
                                                <label class="form-label">Sell Price/Unit (₹)</label>
                                                <input type="text" onkeypress="return isNumber(event);"
                                                    name="sell_price" id="sell_price" class="form-control"
                                                    value="{{ $product['sell_price'] }}" placeholder="₹ Sell price">
                                            </div>
                                            <div class="col-md-1">
                                                <label class="form-label">Weight (kg)</label>
                                                <input type="text" onkeypress="return isNumber(event);"
                                                    name="weight" id="weight" class="form-control"
                                                    value="{{ $product['weight'] !== null && $product['weight'] !== '' ? number_format((float) $product['weight'], 3, '.', '') : '' }}"
                                                    placeholder="e.g. 0.970">
                                            </div>
                                            <div class="col-md-1">
                                                <label class="form-label">Reserve Qty </label>
                                                <input type="text" onkeypress="return isNumber(event);"
                                                    name="reserve_qty" id="reserve_qty" class="form-control"
                                                    value="{{ $product['reserve_qty'] }}"
                                                    placeholder="Enter Reserve Qty">
                                            </div>

                                            <div class="col-md-1">
                                                <label class="form-label mt-4">Add Qty <br> Remain: <span class="remain-qty-display">{{ $product['remain_qty'] ?? 0 }}</span></label>
                                                <input type="text" name="add_qty"
                                                    class="form-control add-qty-input" value="0" placeholder="+5 / -5"
                                                    data-original-remain="{{ $product['remain_qty'] ?? 0 }}">
                                                <small class="text-muted d-block" style="font-size: 10px;">+ add, - less</small>
                                            </div>

                                            <div class="col-md-1">
                                                <label class="form-label" style="font-size: 14px;font-weight:600;"
                                                    for="flexSwitchCheckChecked">Published <br>
                                                    On Website</label>
                                                <div class="form-check form-check-success form-switch mt-2 mb-2">
                                                    <input class="form-check-input" type="checkbox"
                                                        id="flexSwitchCheckChecked" <?php if ($product['status'] == 1) {
                                                            echo 'checked';
                                                        } ?>
                                                        style="width: 51px;height: 24px;" />

                                                </div>
                                            </div>
                                        </div>
                                    @endforeach


                                </div>
                            @endforeach
                        @else
                            <h3 style="text-align: center;font-weight: 600;margin-top: 33px;color: #ffffff;background: #ff0000de;padding: 10px;">
                                Stock Not Available</h3>
                        @endif

                    </div>
                </div>

                <div class="col-lg-12 mt-5">
                    <button type="button" class="btn btn-primary" onclick="getAllColorVariantData()">Published
                        Now</button>
                </div>
            </div>
        </div>
    </div>
    <!-- / Content -->

    <input type="hidden" id="ProductImageUploadStatus" name="ProductImageUploadStatus"
        value="{{ $ProductImageUploadPopup }}">

    <div class="modal fade show" id="ProductImageUploadAlert" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="shoesCategoryTitle">Warning</h5>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12 text-center">
                            <img src="{{ config('app.url') }}resources/admin-assets/img/error.png" alt="Error"
                                style="max-width: 70%;">
                            <h5 style="color:red;font-weight:600;">Please upload a product image to display for the
                                published product on your website.</h5>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="{{ config('app.url') }}admin/product-more-info/{{ $id }}"
                        class="btn btn-primary">Upload Now</a>
                </div>
            </form>
        </div>
    </div>


    <script>
        function image_show(id, input, id, ) {
            $('#thumbnail_image_area').removeClass('border border-danger');
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var setimg = document.getElementById(id).src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function parseAddQty(value) {
            const trimmed = (value ?? '0').toString().trim();
            if (trimmed === '' || trimmed === '0') {
                return 0;
            }
            if (/^[+-]?\d+$/.test(trimmed)) {
                return parseInt(trimmed, 10);
            }
            return null;
        }

        function updateRowQtyPreview(row) {
            const addQtyInput = row.querySelector('.add-qty-input');
            const qtyInput = row.querySelector('.qty-purchased-display');
            const remainDisplay = row.querySelector('.remain-qty-display');

            if (!addQtyInput || !qtyInput || !remainDisplay) {
                return;
            }

            const addQty = parseAddQty(addQtyInput.value);
            const originalTotal = parseInt(qtyInput.dataset.originalTotal || qtyInput.value, 10) || 0;
            const originalRemain = parseInt(addQtyInput.dataset.originalRemain || remainDisplay.textContent, 10) || 0;

            if (addQty === null) {
                qtyInput.value = originalTotal;
                remainDisplay.textContent = originalRemain;
                return;
            }

            qtyInput.value = originalTotal + addQty;
            remainDisplay.textContent = originalRemain + addQty;
        }

        function updateProductRemainingPreview() {
            const productRemainEl = document.getElementById('product_remaining_qty');
            if (!productRemainEl) {
                return;
            }

            const originalProductRemain = parseInt(productRemainEl.dataset.original || productRemainEl.textContent, 10) || 0;
            let totalAddQty = 0;

            document.querySelectorAll('.add-qty-input').forEach(input => {
                const parsed = parseAddQty(input.value);
                if (parsed !== null) {
                    totalAddQty += parsed;
                }
            });

            productRemainEl.textContent = originalProductRemain + totalAddQty;
        }

        document.addEventListener('input', function(e) {
            if (!e.target.classList.contains('add-qty-input')) {
                return;
            }

            const row = e.target.closest('.product-row');
            if (row) {
                updateRowQtyPreview(row);
            }
            updateProductRemainingPreview();
        });

        function getAllColorVariantData() {
            const published_product_data = [];
            let hasError = false;
            let addQtyError = false;

            let totalReserve = 0;

            document.querySelectorAll(".card[data-color]").forEach(card => {
                const color = card.getAttribute("data-color");
                const product_data = [];

                card.querySelectorAll(".product-row").forEach(row => {
                    const size = row.querySelector("select")?.value || '';

                    const row_id = row.querySelector('input[name="row_id"]');
                    const color_name = row.querySelector('input[name="color_name"]');

                    const qtyInput = row.querySelector('input[name="qty_purchased"]');
                    const purchasePriceInput = row.querySelector('input[name="purchase_price"]');
                    const offerPriceInput = row.querySelector('input[name="offer_price"]');
                    const sellPriceInput = row.querySelector('input[name="sell_price"]');
                    const weightInput = row.querySelector('input[name="weight"]');
                    const reserveQtyInput = row.querySelector('input[name="reserve_qty"]');
                    const addQtyInput = row.querySelector('input[name="add_qty"]');
                    const checkbox = row.querySelector('input[type="checkbox"]');
                    const isSell = checkbox?.checked ? 1 : 0;

                    // Remove old error classes
                    offerPriceInput.classList.remove('is-invalid');
                    sellPriceInput.classList.remove('is-invalid');
                    addQtyInput.classList.remove('is-invalid');

                    const offerVal = offerPriceInput?.value || '';
                    const sellVal = sellPriceInput?.value || '';

                    // Apply validation only if "Sell" checkbox is checked
                    if (isSell) {
                        if (!offerVal || isNaN(offerVal) || parseFloat(offerVal) === 0) {
                            offerPriceInput.classList.add('is-invalid');
                            hasError = true;
                        }
                        if (!sellVal || isNaN(sellVal) || parseFloat(sellVal) === 0) {
                            sellPriceInput.classList.add('is-invalid');
                            hasError = true;
                        }
                    }

                    const qtyReserveValue = parseInt(reserveQtyInput?.value || 0);
                    totalReserve += qtyReserveValue;

                    const parsedAddQty = parseAddQty(addQtyInput?.value);
                    if (parsedAddQty === null) {
                        addQtyInput.classList.add('is-invalid');
                        addQtyError = true;
                    }

                    published_product_data.push({
                        color: color,
                        row_id: row_id?.value || '',
                        size: size,
                        total_qty: qtyInput?.value || '',
                        purchase_price: purchasePriceInput?.value || '',
                        offer_price: offerVal,
                        sell_price: sellVal,
                        weight: weightInput?.value || '',
                        reserve_qty: reserveQtyInput?.value || '',
                        add_qty: parsedAddQty ?? 0,
                        is_sell: isSell
                    });

                });
            });

            // Validate if TotalQuantityOfPurchase matches totalQty
            const enteredReserveQty = parseInt(document.getElementById('Reserve_Quantity').value);
            if (isNaN(enteredReserveQty) || enteredReserveQty !== totalReserve) {
                alert(
                    `Total quantity mismatch. You entered ${enteredReserveQty}, but total from products is ${totalReserve}.`
                );
                return false;
            }

            if (hasError) {
                alert("Please correct the offer/sell prices for rows marked to be sold.");
                return false;
            }

            if (addQtyError) {
                alert("Invalid Add Qty. Use +5 to add stock or -5 to reduce stock.");
                return false;
            }


            var product_id = document.getElementById("product_id").value;
            var reserve_quantity = document.getElementById("Reserve_Quantity").value;


            var UploadProductThumbnailImage = document.getElementById("UploadProductThumbnailImage");

            img_value = 0;
            if (UploadProductThumbnailImage.files.length != 0) {
                var image_src = document.getElementById("PreviewProductThumbnailImage");
                var image = compress(image_src, 100, 'image/webp', 500, 500).src;
                image = image.split(",")[1];


                img_value = 1;
                document.getElementById("ImageUploadOrNot").value = 1;
            }

            var ImageUploadOrNot = document.getElementById("ImageUploadOrNot").value;


            if (ImageUploadOrNot == 0) {
                toastr.warning("Please Select Product Thumbnail Image!", 'Warning');
                $('#thumbnail_image_area').addClass('border border-danger');
                return false;
            }


            var data = {
                'product_id': product_id,
                'reserve_quantity': reserve_quantity,
                'published_product_data': published_product_data,
                'img_value': img_value,
                'image': image,
                'flag': 'Stock-Published'
            }


            loaderShow()

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + 'manage-stock-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    loaderHide()
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');
                        setInterval(function() {
                            window.location.href = base_url + "stock";
                        }, 500);
                    } else {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
            return false;
        }
    </script>
@endsection
