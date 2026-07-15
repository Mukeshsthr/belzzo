@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Accessories";
    </script>
    <style>
        #AccessoryImagePreview {
            display: none;
        }
    </style>
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header p-4">
                <div class="row">
                    <div class="col-lg-6">
                        <h5 class="card-title mb-0">Accessories</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        @if (array_intersect(['Website-Manage-Content'], $Permissions_arr) || $role_nm == 'Super-Admin')
                            <button type="button" class="btn btn-sm btn-outline-secondary me-2" data-bs-toggle="modal"
                                data-bs-target="#subCategoryModal"><i class='bx bx-category'></i> Sub Category</button>
                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                data-bs-target="#accessoryModal" onclick="ResetForm()"><i class='bx bx-plus'></i> Add</button>
                        @endif
                    </div>
                </div>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <table id="AccessoryDataTable" class="table table-sm table-striped table-hover">
                    <thead class="border-top">
                        <tr>
                            <th>Sr. NO.</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Sub Category</th>
                            <th>Price</th>
                            <th>Offer Price</th>
                            <th>Qty</th>
                            <th>Sold</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div class="modal fade" id="accessoryModal" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="accessoryModalTitle">Add Accessory</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <label for="AccessoryName" class="form-label mb-2">Accessory Name <span class="bg-red"><b>*</b></span></label>
                            <input type="text" id="AccessoryName" class="form-control" placeholder="Enter Accessory Name" />
                        </div>
                        <div class="col-lg-6">
                            <label for="AccessoryCategory" class="form-label mb-2">Sub Category <span class="bg-red"><b>*</b></span></label>
                            <select id="AccessoryCategory" class="form-select">
                                <option value="">Select Sub Category</option>
                                @foreach($subCategories as $sc)
                                    <option value="{{ $sc->sub_category_id }}">{{ $sc->sub_category_nm }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-4 mt-3">
                            <label for="AccessoryPrice" class="form-label mb-2">Price (₹) <span class="bg-red"><b>*</b></span></label>
                            <input type="number" id="AccessoryPrice" class="form-control" placeholder="0.00" step="0.01" />
                        </div>
                        <div class="col-lg-4 mt-3">
                            <label for="AccessoryOfferPrice" class="form-label mb-2">Offer Price (₹)</label>
                            <input type="number" id="AccessoryOfferPrice" class="form-control" placeholder="0.00" step="0.01" />
                        </div>
                        <div class="col-lg-4 mt-3">
                            <label for="AccessoryQty" class="form-label mb-2">Total Qty <span class="bg-red"><b>*</b></span></label>
                            <input type="number" id="AccessoryQty" class="form-control" placeholder="0" />
                        </div>

                        <div class="col-lg-6 mt-3">
                            <label for="AccessoryStatus" class="form-label mb-2">Status</label>
                            <select id="AccessoryStatus" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <div class="col-lg-6 mt-3">
                            <label for="AccessoryImageUpload" class="form-label mb-2">Main Image <b>(450 X 450)</b>
                                <span class="bg-red"><b>*</b></span></label>
                            <input type="file" id="AccessoryImageUpload" class="form-control"
                                onchange="accessory_image_show(this)" accept="image/*" />
                        </div>

                        <div class="col-lg-12 mt-3" id="AccessoryImagePreview">
                            <img src="" id="loadAccessoryImage" style="max-width: 200px; border-radius: 8px;" alt="">
                        </div>

                        {{-- Gallery Images --}}
                        <div class="col-lg-12 mt-3" id="accessoryGallerySection" style="display:none;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label mb-0"><b>Gallery Images</b> <small class="text-muted">(Optional extra images)</small></label>
                                <label for="AccessoryGalleryUpload" class="btn btn-sm btn-outline-primary mb-0" style="cursor:pointer;">
                                    <i class='bx bx-image-add'></i> Add Images
                                    <input type="file" id="AccessoryGalleryUpload" accept="image/*" multiple style="display:none;" onchange="uploadGalleryImages(this)">
                                </label>
                            </div>
                            <div id="accessoryGalleryContainer" class="d-flex flex-wrap gap-2">
                                {{-- dynamically filled --}}
                            </div>
                        </div>

                        <div class="col-lg-12 mt-3">
                            <label for="AccessoryDescription" class="form-label mb-2">Description</label>
                            <textarea id="AccessoryDescription" class="form-control" rows="3" placeholder="Enter Description"></textarea>
                        </div>

                        <div class="col-lg-12 mt-3">
                            <label for="AccessoryReturnPolicy" class="form-label mb-2">Return Policy</label>
                            <textarea id="AccessoryReturnPolicy" class="form-control" rows="2" placeholder="Enter Return Policy (e.g. 7-day return or exchange policy)"></textarea>
                        </div>

                        <!-- Accordion Items Section -->
                        <div class="col-lg-12 mt-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label mb-0"><b>Accordion Details</b></label>
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addAccordionRow()">
                                    <i class='bx bx-plus'></i> Add Accordion
                                </button>
                            </div>
                            <div id="accordionItemsContainer">
                                <!-- Dynamic accordion rows will be added here -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                    <input type="hidden" id="accessory_flag" value="A">
                    <input type="hidden" id="accessory_row_id" value="">
                    <button type="button" class="btn btn-primary" onclick="SubmitAccessory()" id="AccessoryActionBtn">Add</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Sub Category Modal -->
    <div class="modal fade" id="subCategoryModal" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Manage Accessory Sub Categories</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-8">
                            <input type="text" id="NewSubCategoryName" class="form-control" placeholder="Enter Sub Category Name" />
                        </div>
                        <div class="col-4">
                            <button type="button" class="btn btn-primary w-100" onclick="AddSubCategory()">
                                <i class='bx bx-plus'></i> Add
                            </button>
                        </div>
                    </div>
                    <hr>
                    <div id="subCategoryList">
                        @foreach($subCategories as $sc)
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom" id="subCatRow-{{ $sc->sub_category_id }}">
                                <span>{{ $sc->sub_category_nm }}</span>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="DeleteSubCategory({{ $sc->sub_category_id }})">
                                    <i class='bx bx-trash'></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // ============ SUB CATEGORY FUNCTIONS ============
        function AddSubCategory() {
            var nameInput = document.getElementById('NewSubCategoryName');
            var name = nameInput.value.trim();
            if (name.length < 1) {
                toastr.warning('Please enter sub category name!', 'Warning');
                nameInput.focus();
                return;
            }
            loaderShow();
            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
            $.ajax({
                type: "POST",
                url: base_url + 'accessory-action',
                data: { flag: 'Add-Sub-Category', sub_category_nm: name },
                dataType: "json",
                success: function(response) {
                    loaderHide();
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');
                        // Add to list
                        var newId = response.data.sub_category_id;
                        var html = '<div class="d-flex justify-content-between align-items-center py-2 border-bottom" id="subCatRow-' + newId + '">'
                            + '<span>' + name + '</span>'
                            + '<button type="button" class="btn btn-sm btn-outline-danger" onclick="DeleteSubCategory(' + newId + ')"><i class="bx bx-trash"></i></button>'
                            + '</div>';
                        document.getElementById('subCategoryList').insertAdjacentHTML('beforeend', html);
                        // Add to dropdown
                        var option = new Option(name, newId);
                        document.getElementById('AccessoryCategory').add(option);
                        nameInput.value = '';
                    } else {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
        }

        function DeleteSubCategory(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Delete this sub category?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete!',
                customClass: { confirmButton: 'btn btn-primary me-3', cancelButton: 'btn btn-label-secondary' }
            }).then((result) => {
                if (result.isConfirmed) {
                    loaderShow();
                    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
                    $.ajax({
                        type: "POST",
                        url: base_url + 'accessory-action',
                        data: { flag: 'Delete-Sub-Category', id: id },
                        dataType: "json",
                        success: function(response) {
                            loaderHide();
                            if (response.status == '1') {
                                toastr.success(response.message, 'Success');
                                var row = document.getElementById('subCatRow-' + id);
                                if (row) row.remove();
                                // Remove from dropdown
                                var select = document.getElementById('AccessoryCategory');
                                for (var i = 0; i < select.options.length; i++) {
                                    if (select.options[i].value == id) {
                                        select.remove(i);
                                        break;
                                    }
                                }
                            } else {
                                toastr.error(response.message, 'Error');
                            }
                        }
                    });
                }
            });
        }

        // ============ ACCORDION FUNCTIONS ============
        var accordionCounter = 0;

        function addAccordionRow(title, description) {
            accordionCounter++;
            var html = '<div class="card card-body p-3 mb-2 accordion-row" id="accordionRow-' + accordionCounter + '">'
                + '<div class="d-flex justify-content-between align-items-center mb-2">'
                + '<b>Accordion #' + accordionCounter + '</b>'
                + '<button type="button" class="btn btn-sm btn-outline-danger" onclick="removeAccordionRow(' + accordionCounter + ')"><i class="bx bx-trash"></i></button>'
                + '</div>'
                + '<input type="text" class="form-control mb-2 acc-title" placeholder="Accordion Title" value="' + (title || '') + '" />'
                + '<textarea class="form-control acc-desc" rows="2" placeholder="Accordion Description">' + (description || '') + '</textarea>'
                + '</div>';
            document.getElementById('accordionItemsContainer').insertAdjacentHTML('beforeend', html);
        }

        function removeAccordionRow(id) {
            var row = document.getElementById('accordionRow-' + id);
            if (row) row.remove();
        }

        function getAccordionItems() {
            var items = [];
            var rows = document.querySelectorAll('#accordionItemsContainer .accordion-row');
            rows.forEach(function(row, index) {
                var title = row.querySelector('.acc-title').value.trim();
                var desc = row.querySelector('.acc-desc').value.trim();
                if (title !== '') {
                    items.push({ title: title, description: desc });
                }
            });
            return JSON.stringify(items);
        }

        // ============ ACCESSORY FORM FUNCTIONS ============
        function ResetForm() {
            document.getElementById("accessory_flag").value = "A";
            document.getElementById("accessory_row_id").value = "";
            document.getElementById("AccessoryName").value = "";
            document.getElementById("AccessoryCategory").value = "";
            document.getElementById("AccessoryPrice").value = "";
            document.getElementById("AccessoryOfferPrice").value = "";
            document.getElementById("AccessoryQty").value = "";
            document.getElementById("AccessoryStatus").value = "1";
            document.getElementById("AccessoryDescription").value = "";
            document.getElementById("AccessoryReturnPolicy").value = "";
            document.getElementById("AccessoryImageUpload").value = "";
            document.getElementById("AccessoryImagePreview").style.display = "none";
            document.getElementById("accessoryModalTitle").innerHTML = "Add Accessory";
            document.getElementById("AccessoryActionBtn").innerHTML = "Add";
            // Clear accordion rows
            document.getElementById("accordionItemsContainer").innerHTML = "";
            accordionCounter = 0;
            // Hide gallery section
            document.getElementById("accessoryGallerySection").style.display = "none";
            document.getElementById("accessoryGalleryContainer").innerHTML = "";
            currentGalleryAccessoryId = null;
        }

        function accessory_image_show(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById("AccessoryImagePreview").style.display = "block";
                    document.getElementById("loadAccessoryImage").src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function DeleteAccessory(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Are you sure to delete this Accessory?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, confirm!',
                customClass: {
                    confirmButton: 'btn btn-primary me-3',
                    cancelButton: 'btn btn-label-secondary'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    loaderShow();
                    $.ajaxSetup({
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                    });
                    $.ajax({
                        type: "POST",
                        url: base_url + 'accessory-action',
                        data: { 'flag': "D", 'id': id },
                        dataType: "json",
                        success: function(response) {
                            loaderHide();
                            if (response.status == '1') {
                                toastr.success(response.message, 'Success');
                                setTimeout(function() { location.reload(); }, 500);
                            } else {
                                toastr.error(response.message, 'Error');
                            }
                        }
                    });
                }
            });
        }

        function EditAccessory(id) {
            loaderShow();
            $.ajaxSetup({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
            });
            $.ajax({
                type: "POST",
                url: base_url + 'accessory-action',
                data: { 'id': id, 'flag': "GD" },
                dataType: "json",
                success: function(response) {
                    loaderHide();
                    if (response.status == '1') {
                        var data = response.data;
                        document.getElementById("accessory_flag").value = "U";
                        document.getElementById("accessory_row_id").value = data.accessory_id;
                        document.getElementById("AccessoryName").value = data.accessory_nm;
                        document.getElementById("AccessoryCategory").value = data.sub_category_id;
                        document.getElementById("AccessoryPrice").value = data.price;
                        document.getElementById("AccessoryOfferPrice").value = data.offer_price;
                        document.getElementById("AccessoryQty").value = data.total_qty;
                        document.getElementById("AccessoryStatus").value = data.status;
                        document.getElementById("AccessoryDescription").value = data.description || '';
                        document.getElementById("AccessoryReturnPolicy").value = data.return_policy || '';

                        if (data.accessory_img) {
                            document.getElementById("AccessoryImagePreview").style.display = "block";
                            document.getElementById("loadAccessoryImage").src = image_base_url + "accessory_img/" + data.accessory_img;
                        }

                        // Load accordion items
                        document.getElementById("accordionItemsContainer").innerHTML = "";
                        accordionCounter = 0;
                        if (response.accordion_items && response.accordion_items.length > 0) {
                            response.accordion_items.forEach(function(item) {
                                addAccordionRow(item.title, item.description);
                            });
                        }

                        document.getElementById("accessoryModalTitle").innerHTML = "Edit Accessory";
                        document.getElementById("AccessoryActionBtn").innerHTML = "Update";
                        // Load gallery images for this accessory
                        loadGalleryImages(data.accessory_id);
                        $("#accessoryModal").modal('show');
                    } else {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
        }

        // ============ GALLERY FUNCTIONS ============
        var currentGalleryAccessoryId = null;

        function loadGalleryImages(accessory_id) {
            currentGalleryAccessoryId = accessory_id;
            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
            $.ajax({
                type: 'POST', url: base_url + 'accessory-action',
                data: { flag: 'List-Imgs', accessory_id: accessory_id },
                dataType: 'json',
                success: function(response) {
                    var container = document.getElementById('accessoryGalleryContainer');
                    container.innerHTML = '';
                    if (response.status == '1' && response.images.length > 0) {
                        response.images.forEach(function(img) {
                            container.insertAdjacentHTML('beforeend', buildGalleryThumb(img.img_id, img.image_nm));
                        });
                    }
                    document.getElementById('accessoryGallerySection').style.display = 'block';
                }
            });
        }

        function buildGalleryThumb(img_id, image_nm) {
            return '<div class="position-relative" id="galleryThumb-' + img_id + '" style="width:90px;height:90px;">'
                + '<img src="' + image_base_url + 'accessory_img/' + image_nm + '" style="width:90px;height:90px;object-fit:cover;border-radius:8px;border:1px solid #ddd;">'
                + '<button type="button" onclick="deleteGalleryImage(' + img_id + ')" '
                + 'style="position:absolute;top:-6px;right:-6px;width:22px;height:22px;border-radius:50%;border:0;background:#ef4444;color:#fff;font-size:14px;line-height:1;cursor:pointer;display:flex;align-items:center;justify-content:center;padding:0;">&times;</button>'
                + '</div>';
        }

        function uploadGalleryImages(input) {
            if (!currentGalleryAccessoryId) { toastr.warning('Please save the accessory first before adding gallery images.', 'Notice'); return; }
            var files = Array.from(input.files);
            if (!files.length) return;
            loaderShow();
            var uploaded = 0;
            files.forEach(function(file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var img = new Image();
                    img.onload = function() {
                        var compressed = compress(img, 100, 'image/webp', 450, 450);
                        var b64 = compressed.src.split(',')[1];
                        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
                        $.ajax({
                            type: 'POST', url: base_url + 'accessory-action',
                            data: { flag: 'Add-Img', accessory_id: currentGalleryAccessoryId, image: b64 },
                            dataType: 'json',
                            success: function(response) {
                                uploaded++;
                                if (response.status == '1') {
                                    document.getElementById('accessoryGalleryContainer')
                                        .insertAdjacentHTML('beforeend', buildGalleryThumb(response.img_id, response.image_nm));
                                }
                                if (uploaded === files.length) {
                                    loaderHide();
                                    toastr.success(uploaded + ' image(s) uploaded!', 'Success');
                                }
                            },
                            error: function() { uploaded++; if (uploaded === files.length) loaderHide(); }
                        });
                    };
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            });
            input.value = '';
        }

        function deleteGalleryImage(img_id) {
            if (!confirm('Delete this gallery image?')) return;
            loaderShow();
            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
            $.ajax({
                type: 'POST', url: base_url + 'accessory-action',
                data: { flag: 'Delete-Img', img_id: img_id },
                dataType: 'json',
                success: function(response) {
                    loaderHide();
                    if (response.status == '1') {
                        var el = document.getElementById('galleryThumb-' + img_id);
                        if (el) el.remove();
                        toastr.success('Image deleted!', 'Success');
                    } else { toastr.error(response.message, 'Error'); }
                }
            });
        }

        function ToggleAccessoryStatus(id, currentStatus) {            var label = currentStatus == 1 ? 'set to Draft' : 'publish';
            Swal.fire({
                title: 'Change Status?',
                text: 'Are you sure you want to ' + label + ' this accessory?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, ' + label + '!',
                customClass: { confirmButton: 'btn btn-primary me-3', cancelButton: 'btn btn-label-secondary' }
            }).then((result) => {
                if (result.isConfirmed) {
                    loaderShow();
                    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
                    $.ajax({
                        type: 'POST',
                        url: base_url + 'accessory-action',
                        data: { flag: 'Toggle-Status', id: id },
                        dataType: 'json',
                        success: function(response) {
                            loaderHide();
                            if (response.status == '1') {
                                toastr.success(response.message, 'Success');
                                $('#AccessoryDataTable').DataTable().ajax.reload(null, false);
                            } else {
                                toastr.error(response.message, 'Error');
                            }
                        }
                    });
                }
            });
        }

        function SubmitAccessory() {
            var name = document.getElementById("AccessoryName");
            var category = document.getElementById("AccessoryCategory");
            var price = document.getElementById("AccessoryPrice");
            var qty = document.getElementById("AccessoryQty");
            var imageUpload = document.getElementById("AccessoryImageUpload");
            var flag = document.getElementById("accessory_flag").value;

            // Reset borders
            name.style.borderColor = "#E3E3E3";
            category.style.borderColor = "#E3E3E3";
            price.style.borderColor = "#E3E3E3";
            qty.style.borderColor = "#E3E3E3";

            if (name.value.trim().length < 1) {
                toastr.warning('Please Enter Accessory Name!', 'Warning');
                name.focus();
                name.style.borderColor = "#FF0000";
                return false;
            } else if (category.value == "") {
                toastr.warning('Please Select Category!', 'Warning');
                category.focus();
                category.style.borderColor = "#FF0000";
                return false;
            } else if (price.value.trim().length < 1 || parseFloat(price.value) <= 0) {
                toastr.warning('Please Enter Valid Price!', 'Warning');
                price.focus();
                price.style.borderColor = "#FF0000";
                return false;
            } else if (qty.value.trim().length < 1) {
                toastr.warning('Please Enter Quantity!', 'Warning');
                qty.focus();
                qty.style.borderColor = "#FF0000";
                return false;
            } else if (flag == "A" && imageUpload.files.length == 0) {
                toastr.error("Please Select Accessory Image!", 'Error');
                return false;
            } else {
                var row_id = document.getElementById("accessory_row_id").value;
                var ImageUpdateValue = 0;

                if (imageUpload.files.length != 0) {
                    ImageUpdateValue = 1;
                }

                var image = "";
                if (ImageUpdateValue == 1) {
                    var image_src = document.getElementById("loadAccessoryImage");
                    image = compress(image_src, 100, 'image/webp', 450, 450).src;
                    image = image.split(",")[1];
                }

                var data = {
                    'accessory_nm': name.value,
                    'sub_category_id': category.value,
                    'price': price.value,
                    'offer_price': document.getElementById("AccessoryOfferPrice").value || 0,
                    'total_qty': qty.value,
                    'description': document.getElementById("AccessoryDescription").value,
                    'return_policy': document.getElementById("AccessoryReturnPolicy").value,
                    'status': document.getElementById("AccessoryStatus").value,
                    'image': image,
                    'row_id': row_id,
                    'image_update_value': ImageUpdateValue,
                    'accordion_items': getAccordionItems(),
                    'flag': flag
                };

                document.getElementById("AccessoryActionBtn").disabled = true;
                loaderShow();

                $.ajaxSetup({
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                });

                $.ajax({
                    type: "POST",
                    url: base_url + 'accessory-action',
                    data: data,
                    dataType: "json",
                    success: function(response) {
                        loaderHide();
                        document.getElementById("AccessoryActionBtn").disabled = false;
                        if (response.status == '1') {
                            toastr.success(response.message, 'Success');
                            if (document.getElementById("accessory_flag").value === "U") {
                                setTimeout(function() { location.reload(); }, 500);
                            } else {
                                // After Add: reload to get new ID, then user can Edit to add gallery
                                setTimeout(function() { location.reload(); }, 500);
                            }
                        } else {
                            toastr.error(response.message, 'Error');
                        }
                    }
                });
                return false;
            }
        }
    </script>
@endsection
