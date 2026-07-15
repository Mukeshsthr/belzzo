@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Purchase-Stock";
    </script>


    <style>
        #AddProduct {
            display: none;
        }
    </style>
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Product List Table -->
        <div class="card" id="ListOfProduct">
            <div class="card-header p-4">
                <div class="row">
                    <div class="col-lg-6">
                        <h5 class="card-title mb-0">Purchase Stock</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        <button type="button" class="btn btn-sm btn-primary" onclick="AddProduct()"><i
                                class='bx bx-plus'></i> Add New Product</button>
                    </div>
                </div>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <table id="ProductListDataTable" class="table table-sm table-striped table-hover">
                    <thead class="border-top">
                        <tr>
                            <th>Sr. NO.</th>
                            <th>Product Code</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Sub Category</th>
                            <th>Available Qty</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>


        <style>
            .product-box-seperate {
                border: 1px solid #e6e6e6;
                padding: 10px;
                border-radius: 7px;
                background-color: #f5f5f5;
            }
        </style>

        <div class="card" id="AddProduct">
            <div class="card-header">
                <div class="row">
                    <div class="col-lg-6">
                        <h5 class="card-title mb-0">Purchase Stock</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        <button type="button" class="btn btn-sm btn-primary" onclick="location.reload();"><i
                                class='fa fa-long-arrow-left'></i>&nbsp; Back</button>
                    </div>
                </div>
            </div>
            <div class="card-body table-responsive">
                <div class="row">


                    <div class="col-lg-2">
                        <div class="mb-6">
                            <label class="form-label" for="ProductName">Product Code <span class="bg-red">*</span></label>
                            <input type="text" class="form-control" id="ProductCode" name="ProductCode" placeholder="Enter Product Code">
                        </div>
                    </div>

                    <div class="col-lg-2">
                        <div class="mb-6">
                            <label class="form-label" for="HsnCode">HSN CODE</label>
                            <input type="text" class="form-control" id="HsnCode" name="HsnCode" placeholder="e.g. 64029990" maxlength="20">
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="mb-6">
                            <label class="form-label" for="ProductName">Product Name <span class="bg-red">*</span></label>
                            <input type="text" class="form-control" id="ProductName" name="ProductName"
                                placeholder="Enter Product Name">
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="ProductCategory">Category <span class="bg-red">*</span></label>
                            <select name="ProductCategory" class="select2 form-select" id="ProductCategory"
                                onchange="FetchSubCategory(null)">
                                <option value="" selected>-Select Category-</option>
                                @foreach ($CategoryData as $row)
                                    <option value="{{ $row->category_id }}">{{ $row->category_nm }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="ProductSubCategory">Sub Category <span
                                    class="bg-red">*</span></label>
                            <select name="ProductSubCategory" class="select2 form-select" id="ProductSubCategory">
                                <option value="" selected>-Select Sub Category-</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-2">
                        <div class="mb-6">
                            <label class="form-label" for="LowStockQuantity">Low Stock Quantity</label>
                            <input type="number" class="form-control" id="LowStockQuantity"
                                placeholder="Enter threshold quantity">
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="mb-6">
                            <label class="form-label" for="ProductLiveArea">Select Product Live Area
                                (Optional)</label>
                            <select name="ProductLiveArea" class="select2 form-select" multiple id="ProductLiveArea">
                                <option value="" selected>-Select Area-</option>
                                <option value="5">Newest Drops</option>
                                <option value="6">Signature Additions</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-6">
                            <label class="form-label" for="ProductDiscount">Discount (Optional)</label>
                            <input type="text" class="form-control" id="ProductDiscount" name="ProductDiscount"
                                placeholder="Enter Discount">
                        </div>
                    </div>

                    <hr>

                    <div class="col-lg-6">
                        <div class="mb-6">
                            <label class="form-label" for="ProductMetaTitle">Meta Title </label>
                            <input type="text" class="form-control" id="ProductMetaTitle"
                                placeholder="Enter Meta Title">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-6">
                            <label class="form-label" for="ProductMetakeyword">Meta keyword</label>
                            <input type="text" class="form-control" id="ProductMetakeyword" name="ProductMetakeyword"
                                placeholder="Enter Meta keyword">
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="mb-6">
                            <label class="form-label" for="ProductMetaDescription">Meta Description </label>
                            <textarea name="ProductMetaDescription" class="form-control" id="ProductMetaDescription" rows="5"></textarea>
                        </div>
                    </div>

                    <hr>

                    <div class="col-lg-12">
                        <div class="mb-6">
                            <label class="form-label" for="ReturnPolicy">Return Policy Line <span class="text-muted">(shown on product page)</span></label>
                            <textarea name="ReturnPolicy" class="form-control" id="ReturnPolicy" rows="2" placeholder="e.g. This product is eligible for return or exchange under our 30-day return or exchange policy. No questions asked."></textarea>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="mb-6">
                            <label class="form-label">Product Detail Sections <span class="text-muted small">(collapse items shown on product page)</span></label>
                            <div id="AccordionItemsContainer"></div>
                            <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="addAccordionItem()">
                                <i class="bx bx-plus"></i> Add Section
                            </button>
                        </div>
                    </div>

                    <div class="col-lg-12 mt-5">
                        <input type="hidden" id="flag" name="flag" value="A">
                        <input type="hidden" id="row_id" name="row_id">
                        <button type="button" class="btn btn-primary" onclick="AddSubmitProduct()"
                            id="ProductAddActionBtn">Add</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- / Content -->
    </div>


    <script>
        function DeleteProductData(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Are you sure to delete Product?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, confirm!',
                customClass: {
                    confirmButton: 'btn btn-primary me-3',
                    cancelButton: 'btn btn-label-secondary'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    var data = {
                        'flag': "D",
                        'id': id
                    }

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        type: "POST",
                        url: base_url + 'product-add-action',
                        data: data,
                        dataType: "json",
                        success: function(response) {
                            if (response.status == '1') {
                                toastr.success(response.message, 'Success');
                                setInterval(function() {
                                    location.reload();
                                }, 500);
                            } else {
                                toastr.error(response.message, 'Error');
                            }
                        }
                    });
                    return false;
                }
            });
        }

        function EditProductData(id) {
            var data = {
                'id': id,
                'flag': "GD"
            }


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + 'product-add-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    console.log(response);
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');

                        AddProduct()
                        document.getElementById("flag").value = "U";
                        document.getElementById("row_id").value = response.data.product_id;

                        document.getElementById("ProductCode").value = response.data.product_cd;
                        document.getElementById("HsnCode").value = response.data.hsn_code ?? '';
                        document.getElementById("ProductName").value = response.data.product_nm;

                        $('#ProductCategory').val(response.data.category_id).trigger('change');

                        FetchSubCategory(response.data.sub_category_id);

                        document.getElementById("LowStockQuantity").value = response.data.low_stock_qty;

                        var areaString = response.data.product_live_area
                        var areaArray = areaString.split(',');
                        $('#ProductLiveArea').val(areaArray).trigger('change');

                        document.getElementById("ProductDiscount").value = response.data.discount;
                        document.getElementById("ProductMetaTitle").value = response.data.meta_title;
                        document.getElementById("ProductMetakeyword").value = response.data.meta_keyword;
                        document.getElementById("ProductMetaDescription").value = response.data.meta_description;
                        document.getElementById("ReturnPolicy").value = response.data.return_policy ?? '';

                        // Populate dynamic accordion items
                        document.getElementById("AccordionItemsContainer").innerHTML = '';
                        var items = response.accordion_items ?? [];
                        if (items.length === 0) {
                            addAccordionItem();
                        } else {
                            items.forEach(function(item) {
                                addAccordionItem(item.title, item.description);
                            });
                        }

                        document.getElementById("ProductAddActionBtn").innerHTML = "Update";

                    } else {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
            return false;
        }




        function FetchSubCategory(selectedSubCategoryId = null) {
            var product_category = document.getElementById("ProductCategory").value;

            var data = {
                'product_category': product_category,
                'flag': "Fetch-Sub-Category"
            }

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + 'product-add-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    if (response.status == '1') {
                        var data = response.data;
                        var option = '<option value="" selected>-Select Sub Category-</option>';
                        data.forEach(val => {
                            option += '<option value="' + val.sub_category_id + '">' + val
                                .sub_category_nm + '</option>';
                        });

                        $("#ProductSubCategory").html(option);

                        // Set selected sub-category if provided
                        if (selectedSubCategoryId) {
                            $('#ProductSubCategory').val(selectedSubCategoryId).trigger('change');
                        }

                    } else {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
        }


        function AddSubmitProduct() {
            var product_name = document.getElementById("ProductName");
            var product_category = document.getElementById("ProductCategory");
            var product_sub_category = document.getElementById("ProductSubCategory");
            var low_stock_quantity = document.getElementById("LowStockQuantity");
            var product_live_area = document.getElementById("ProductLiveArea");
            var product_discount = document.getElementById("ProductDiscount");
            var product_meta_title = document.getElementById("ProductMetaTitle");
            var product_meta_keyword = document.getElementById("ProductMetakeyword");
            var product_meta_description = document.getElementById("ProductMetaDescription");
            var product_code = document.getElementById("ProductCode");
            var hsn_code = document.getElementById("HsnCode");


            product_name.style.borderColor = "#E3E3E3"
            product_category.style.borderColor = "#E3E3E3"
            ProductSubCategory.style.borderColor = "#E3E3E3"

            if (product_name.value.trim().length < 1) {
                toastr.warning('Please Enter Product Name!', 'Warning');
                product_name.focus();
                product_name.style.borderColor = "#FF0000"
                return false;
            } else if (product_category.value.trim().length < 1) {
                toastr.warning('Please Select Product Category!', 'Warning');
                product_category.focus();
                product_category.style.borderColor = "#FF0000"
                return false;
            } else if (product_sub_category.value.trim().length < 1) {
                toastr.warning('Please Select Product Sub Category!', 'Warning');
                product_sub_category.focus();
                product_sub_category.style.borderColor = "#FF0000"
                return false;
            } else {
                var flag = document.getElementById("flag").value;
                var row_id = document.getElementById("row_id").value;

                let selectedString = $('#ProductLiveArea').val().join(',');

                var accordionItems = collectAccordionItems();

                var data = {
                    'product_name': product_name.value,
                    'product_category': product_category.value,
                    'product_sub_category': product_sub_category.value,
                    'low_stock_quantity': low_stock_quantity.value,
                    'product_live_area': selectedString,
                    'product_discount': product_discount.value,
                    'product_meta_title': product_meta_title.value,
                    'product_meta_keyword': product_meta_keyword.value,
                    'product_meta_description': product_meta_description.value,
                    'product_code': product_code.value,
                    'hsn_code': hsn_code.value.trim(),
                    'return_policy': document.getElementById('ReturnPolicy').value,
                    'accordion_items': JSON.stringify(accordionItems),
                    'row_id': row_id,
                    'flag': flag
                }

                document.getElementById("ProductAddActionBtn").disable = true;


                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: base_url + 'product-add-action',
                    data: data,
                    dataType: "json",
                    success: function(response) {
                        console.log(response);
                        if (response.status == '1') {
                            toastr.success(response.message, 'Success');
                            setInterval(function() {
                                location.reload();
                            }, 500);
                        } else {
                            toastr.error(response.message, 'Error');
                        }
                    }
                });
                return false;

            }
        }

        function addAccordionItem(title = '', description = '') {
            var container = document.getElementById("AccordionItemsContainer");
            var index = container.children.length;
            var row = document.createElement('div');
            row.className = 'accordion-item-row border rounded p-3 mb-2 bg-white';
            row.innerHTML =
                '<div class="d-flex justify-content-between align-items-center mb-2">' +
                    '<span class="fw-semibold text-muted small">Section ' + (index + 1) + '</span>' +
                    '<button type="button" class="btn btn-sm btn-outline-danger" onclick="removeAccordionItem(this)"><i class="bx bx-trash"></i> Remove</button>' +
                '</div>' +
                '<div class="mb-2">' +
                    '<input type="text" class="form-control accordion-title" placeholder="Section Title (e.g. Material &amp; Care)" value="' + escapeHtml(title) + '">' +
                '</div>' +
                '<div>' +
                    '<textarea class="form-control accordion-description" rows="3" placeholder="Section description...">' + escapeHtml(description) + '</textarea>' +
                '</div>';
            container.appendChild(row);
            renumberAccordionRows();
        }

        function removeAccordionItem(btn) {
            btn.closest('.accordion-item-row').remove();
            renumberAccordionRows();
        }

        function renumberAccordionRows() {
            var rows = document.querySelectorAll('#AccordionItemsContainer .accordion-item-row');
            rows.forEach(function(row, i) {
                var label = row.querySelector('span.fw-semibold');
                if (label) label.textContent = 'Section ' + (i + 1);
            });
        }

        function collectAccordionItems() {
            var rows = document.querySelectorAll('#AccordionItemsContainer .accordion-item-row');
            var items = [];
            rows.forEach(function(row) {
                var title = row.querySelector('.accordion-title').value.trim();
                var desc = row.querySelector('.accordion-description').value.trim();
                if (title !== '') {
                    items.push({ title: title, description: desc });
                }
            });
            return items;
        }

        function escapeHtml(str) {
            var div = document.createElement('div');
            div.appendChild(document.createTextNode(str));
            return div.innerHTML;
        }

        function AddProduct() {
            document.getElementById("AddProduct").style.display = "block";
            document.getElementById("ListOfProduct").style.display = "none";
            // Init with one empty section row if none exist
            if (document.getElementById("AccordionItemsContainer").children.length === 0) {
                addAccordionItem();
            }
        }

        function backtoList() {
            document.getElementById("AddProduct").style.display = "none";
            document.getElementById("ListOfProduct").style.display = "block";
        }
    </script>
@endsection
