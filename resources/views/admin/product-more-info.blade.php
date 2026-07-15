@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Purchase-Stock";
        var uploadImage = "{{ config('app.url') }}"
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
        </style>

        </style>

        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-lg-6">
                        <h5 class="card-title mb-0">Manage Product Info</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        <a href="{{ config('app.url') }}admin/stock-purchases" class="btn btn-sm btn-primary"
                            onclick="backtoList()"><i class='fa fa-long-arrow-left'></i>&nbsp; Back</a>
                    </div>
                </div>
            </div>
            <input type="hidden" id="product_id" name="product_id" value="{{ $id }}">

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
                        <div class="product-details-section">
                            <div class="row">
                                <div class="col-lg-6">
                                    <label for="">Product Name</label>
                                    <p>{{ $ProductData[0]->product_nm }}</p>
                                </div>
                                <div class="col-lg-6">
                                    <label for="">Category</label>
                                    <p> {{ $ProductData[0]->category_nm }}</p>
                                </div>

                                <hr>
                                <div class="col-lg-6">
                                    <label for="">Sub Category</label>
                                    <p>{{ $ProductData[0]->sub_category_nm }}</p>
                                </div>

                                <div class="col-lg-6">
                                    <label for="">Available Quantity</label>
                                    <p class="mb-0">{{ $ProductData[0]->remaining_qty }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <label class="col-form-label">Product thumbnail Image (Original Size) <span
                                style="color: red;">*</span></label>
                        <div class="product-thumnail-image" id="thumbnail_image_area"
                            onclick="document.getElementById('UploadProductThumbnailImage').click();">
                            <img id="PreviewProductThumbnailImage"
                                src="{{ $ProductData[0]->product_thumbnail_img
                                    ? config('app.url') . 'resources/assets/upload/product_thumbnail_img/' . $ProductData[0]->product_thumbnail_img
                                    : config('app.url') . 'resources/admin-assets/img/image-upload.png' }}"
                                alt="Product Thumbnail" style="max-width: 55%;">
                        </div>

                        <input type="file" style="visibility: hidden" id="UploadProductThumbnailImage"
                            name="UploadProductThumbnailImage"
                            onchange="thumbnail_image_show(0,this, 'PreviewProductThumbnailImage')">
                        <input type="hidden" id="ImageUploadOrNot" name="ImageUploadOrNot"
                            value="{{ $ProductData[0]->product_thumbnail_img === 'image-upload.png' ? 0 : 1 }}">
                    </div>
                </div>

                <style>
                    .product-image-upload-box {
                        border: 1px solid #c6c6c6;
                        border-radius: 9px;
                        background: #eee;
                        overflow: hidden;
                    }

                    .box-color-wise-info {
                        border: 1px solid #e7e7e7;
                        border-radius: 9px;
                        background: #eee;
                        padding: 10px;
                    }
                </style>

                <div class="row mt-5">
                    <div class="col-lg-12">
                        <div class="mb-6">
                            <label for="TagifyBasic" class="form-label">Product Tag <span
                                    class="bg-red"><b>*</b></span></label>
                            <input id="ProductTag" class="form-control" name="ProductTag" placeholder="Enter Product Tag."
                                value="{{ $ProductData[0]->product_tag }}" />
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="mb-6">
                            <label class="form-label" for="basic-default-fullname">Product Description <span
                                    class="bg-red"><b>*</b></span></label>
                            <textarea name="ProductDescription" class="form-control" id="ProductDescription" rows="5">{{ $ProductData[0]->product_description }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="row mt-5">
                    <div class="row">
                        @foreach ($ProductInfo as $row)
                            <div class="col-lg-6 mb-3">
                                <input type="file" style="visibility: hidden"
                                    id="UploadProductColorImage{{ $row->color_id }}"
                                    name="UploadProductColorImage{{ $row->color_id }}"
                                    onchange="image_show(0,this, 'ImagePreview{{ $row->color_id }}','{{ $row->color_id }}')">


                                <h6 class="mb-1">{{ $row->color_nm }} Color Product Image & Info <span
                                        class="bg-red"><b>*</b></span></h6>
                                <div class="box-color-wise-info">
                                    <div class="horizontal-scroll  px-2">
                                        <input type="hidden" id="color_id" name="color_id" value="{{ $row->color_id }}">

                                        <div class="d-flex flex-wrap gap-3 justify-content-start"
                                            id="UploadedImages{{ $row->color_id }}">

                                            <div class="text-center">
                                                <div class="product-image-upload-box"
                                                    onclick="document.getElementById('UploadProductColorImage{{ $row->color_id }}').click();">
                                                    <img id="ImagePreview{{ $row->color_id }}"
                                                        src="{{ config('app.url') }}resources/assets/images/image-upload.png"
                                                        alt="" style="max-width: 100px;">
                                                </div>
                                            </div>
                                            @foreach ($product_img as $img_row)
                                                @if ($img_row->color_id == $row->color_id)
                                                    <div id="ProductImageBox{{ $img_row->img_id }}"
                                                        class="text-center position-relative d-inline-block">
                                                        <div class="product-image-upload-box">
                                                            <img src="{{ config('app.url') }}resources/assets/upload/product_img/{{ $img_row->image_nm }}"
                                                                alt="" style="max-width: 100px;">
                                                        </div>
                                                        <button type="button"
                                                            class="btn btn-sm btn-danger position-absolute top-0 end-0"
                                                            onclick="DeleteProductUploadImage({{ $img_row->img_id }}, '{{ $img_row->image_nm }}')">
                                                            &times;
                                                        </button>
                                                    </div>
                                                @endif
                                            @endforeach


                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>




                <div class="col-lg-12 mt-5">
                    <button type="button" class="btn btn-primary" onclick="UpdateProductMoreInfo()">Save</button>
                </div>
            </div>
        </div>
    </div>
    <!-- / Content -->

    <script>
        var img_rowid = [];
        var thumbnailFile = null;

        function image_show(id, input, imgId, color_id) {
            if (input.files && input.files[0]) {
                var file = input.files[0];
                document.getElementById(imgId).src = URL.createObjectURL(file);
                upload_images(color_id, file);
            }
        }

        function thumbnail_image_show(id, input, imgId) {
            $('#thumbnail_image_area').removeClass('border border-danger');
            if (input.files && input.files[0]) {
                thumbnailFile = input.files[0];
                document.getElementById(imgId).src = URL.createObjectURL(thumbnailFile);
            }
        }

        function upload_images(color_id, file) {
            var product_id = document.getElementById("product_id").value;

            var formData = new FormData();
            formData.append('image', file);
            formData.append('color_id', color_id);
            formData.append('product_id', product_id);
            formData.append('flag', 'Product-More-Info');
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

            loaderShow();

            $.ajax({
                type: "POST",
                url: base_url + "product-add-action",
                data: formData,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function(response) {
                    loaderHide();
                    if (response.status == '1') {
                        var data = response.data;
                        var ImageHtml = `
    <div id="ProductImageBox${data.img_id}" class="text-center position-relative d-inline-block">
        <div class="product-image-upload-box">
            <img src="${image_base_url}product_img/${data.image_nm}" alt="" style="max-width: 100px;">
        </div>
        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0"
            onclick="DeleteProductUploadImage(${data.img_id}, '${data.image_nm}')">
            &times;
        </button>
    </div>
`;
                        document.getElementById("ImagePreview" + color_id).src = uploadImage +
                            "resources/assets/images/image-upload.png";
                        $("#UploadedImages" + color_id).append(ImageHtml);
                        img_rowid.push(data.img_id);
                    } else if (response.status == '0') {
                        Swal.fire({ toast: true, position: 'bottom-end', icon: 'error', title: response.message, showConfirmButton: false, timer: 3000, timerProgressBar: true });
                    }
                },
                error: function(xhr, status, error) {
                    loaderHide();
                    console.error('Image upload error:', error);
                    Swal.fire({ toast: true, position: 'bottom-end', icon: 'error', title: 'Failed to upload image. Please try again.', showConfirmButton: false, timer: 3000, timerProgressBar: true });
                }
            });
        }

        function DeleteProductUploadImage(row_id, img_nm) {
            var formData = new FormData();
            formData.append('row_id', row_id);
            formData.append('img_nm', img_nm);
            formData.append('flag', 'Delete-Product-Image');
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

            loaderShow();

            $.ajax({
                type: "POST",
                url: base_url + "product-add-action",
                data: formData,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function(response) {
                    loaderHide();
                    if (response.status == '1') {
                        let index = img_rowid.indexOf(row_id);
                        if (index !== -1) {
                            img_rowid.splice(index, 1);
                        }
                        document.getElementById("ProductImageBox" + row_id).remove();
                    } else if (response.status == '0') {
                        Swal.fire({ toast: true, position: 'bottom-end', icon: 'error', title: response.message, showConfirmButton: false, timer: 3000, timerProgressBar: true });
                    }
                },
                error: function(xhr, status, error) {
                    loaderHide();
                    console.error('Image delete error:', error);
                    Swal.fire({ toast: true, position: 'bottom-end', icon: 'error', title: 'Failed to delete image. Please try again.', showConfirmButton: false, timer: 3000, timerProgressBar: true });
                }
            });
        }

        function UpdateProductMoreInfo() {
            var product_tag = document.getElementById("ProductTag");
            var product_description = document.getElementById("ProductDescription");

            product_tag.style.borderColor = "#E3E3E3";
            product_description.style.borderColor = "#E3E3E3";

            if (product_tag.value.trim().length < 1) {
                Swal.fire({ toast: true, position: 'bottom-end', icon: 'warning', title: 'Please Enter Product Tags!', showConfirmButton: false, timer: 3000, timerProgressBar: true });
                product_tag.focus();
                product_tag.style.borderColor = "#FF0000";
                return false;
            } else if (product_description.value.trim().length < 1) {
                Swal.fire({ toast: true, position: 'bottom-end', icon: 'warning', title: 'Please Enter Product Description!', showConfirmButton: false, timer: 3000, timerProgressBar: true });
                product_description.focus();
                product_description.style.borderColor = "#FF0000";
                return false;
            } else {
                var input = document.querySelector('#ProductTag');
                var tagify = new Tagify(input);
                var tagValues = tagify.value.map(item => item.value);

                var ProductDescription = document.getElementById("ProductDescription").value;
                var product_id = document.getElementById("product_id").value;

                var UploadProductThumbnailImage = document.getElementById("UploadProductThumbnailImage");
                var img_value = 0;

                if (UploadProductThumbnailImage.files.length != 0) {
                    img_value = 1;
                    document.getElementById("ImageUploadOrNot").value = 1;
                }

                var ImageUploadOrNot = document.getElementById("ImageUploadOrNot").value;

                if (ImageUploadOrNot == 0) {
                    Swal.fire({ toast: true, position: 'bottom-end', icon: 'warning', title: 'Please Select Product Thumbnail Image!', showConfirmButton: false, timer: 3000, timerProgressBar: true });
                    $('#thumbnail_image_area').addClass('border border-danger');
                    return false;
                }

                var formData = new FormData();
                tagValues.forEach(function(tag) {
                    formData.append('tag_values[]', tag);
                });
                formData.append('product_description', ProductDescription);
                img_rowid.forEach(function(id) {
                    formData.append('img_row_ids[]', id);
                });
                formData.append('product_id', product_id);
                formData.append('img_value', img_value);
                if (img_value == 1 && thumbnailFile) {
                    formData.append('image', thumbnailFile);
                }
                formData.append('flag', 'Add-More-Info');
                formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

                loaderShow();

                $.ajax({
                    type: "POST",
                    url: base_url + "product-add-action",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function(response) {
                        loaderHide();
                        if (response.status == '1') {
                            Swal.fire({ toast: true, position: 'bottom-end', icon: 'success', title: response.message, showConfirmButton: false, timer: 3000, timerProgressBar: true });
                            setTimeout(function() {
                                window.location.replace(base_url + "stock-purchases");
                            }, 500);
                        } else if (response.status == '0') {
                            Swal.fire({ toast: true, position: 'bottom-end', icon: 'error', title: response.message, showConfirmButton: false, timer: 3000, timerProgressBar: true });
                            if (response.errors) {
                                console.error('Validation errors:', response.errors);
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        loaderHide();
                        console.error('AJAX Error:', error, xhr.responseText);
                        try {
                            var errorResponse = JSON.parse(xhr.responseText);
                            var msg = errorResponse.message || (errorResponse.errors ? Object.values(errorResponse.errors)[0][0] : 'An error occurred. Please try again.');
                            Swal.fire({ toast: true, position: 'bottom-end', icon: 'error', title: msg, showConfirmButton: false, timer: 3000, timerProgressBar: true });
                        } catch (e) {
                            Swal.fire({ toast: true, position: 'bottom-end', icon: 'error', title: 'An error occurred. Please try again.', showConfirmButton: false, timer: 3000, timerProgressBar: true });
                        }
                    }
                });
            }
        }
    </script>
@endsection
