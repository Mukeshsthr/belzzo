@extends('admin.include.layout')
@section('admin-content')
<script>
    page_active_id = "Blog";
</script>
<style>
    #AddBlog {
        display: none;
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Product List Table -->
    <div class="card" id="ListOfBlog">
        <div class="card-header p-4">
            <div class="row">
                <div class="col-lg-6">
                    <h5 class="card-title mb-0">Blog</h5>
                </div>
                <div class="col-lg-6" style="text-align: right;">
                    <button type="button" class="btn btn-sm btn-primary" onclick="AddBlog()"><i class='bx bx-plus'></i>
                        Add</button>
                </div>
            </div>
        </div>
        <hr class="my-1">
        <div class="card-body table-responsive p-4">
            <table id="BlogDataTable" class="table table-sm table-striped table-hover">
                <thead class="border-top">
                    <tr>
                        <th>Sr. NO.</th>
                        <th>Blog Title</th>
                        <th>Image</th>
                        <th>Type</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $i=1;
                    @endphp
                    @foreach ($blog as $row)
                    <tr>
                        <td>{{ $i  }}</td>
                        <td>{{ $row->title }}</td>
                        <td><img src="{{ config('app.url') }}resources/assets/upload/blog_img/{{ $row->img }}" alt="Img"
                                style="max-width: 150px;"></td>
                        <td>
                            @if ($row->status == 1)
                            <span class="badge rounded-pill bg-success">Published</span>
                            @else
                            <span class="badge rounded-pill bg-danger">Draft</span>
                            @endif
                        </td>
                        <td><button type="button" class="btn btn-sm rounded-pill btn-icon btn-warning" onclick="EditBlog({{ $row->id }})">
                                <span class="tf-icons bx bx-edit-alt bx-18px"></span>
                            </button>
                            <button type="button" class="btn btn-sm rounded-pill btn-icon btn-danger" onclick="DeleteBlog({{ $row->id }})">
                                <span class="tf-icons bx bx-trash bx-18px"></span>
                            </button>
                        </td>
                    </tr>
                    @php
                    $i++;
                    @endphp
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>


    <div class="card" id="AddBlog">
        <div class="card-header">
            <div class="row">
                <div class="col-lg-6">
                    <h5 class="card-title mb-0">Add New Blog</h5>
                </div>
                <div class="col-lg-6" style="text-align: right;">
                    <button type="button" class="btn btn-sm btn-primary" onclick="backtoList()"><i
                            class='fa fa-long-arrow-left'></i>&nbsp; Back</button>
                </div>
            </div>
        </div>
        <div class="card-body table-responsive">
            <div class="row">
                <div class="col-lg-8">
                    <div class="mb-6">
                        <label class="form-label" for="BlogTitle">Blog Title</label>
                        <input type="text" class="form-control" id="BlogTitle" name="BlogTitle"
                            placeholder="Enter Title">
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="mb-6">
                        <label class="form-label" for="ActionType">Type</label>
                        <select class="form-select" id="ActionType" name="ActionType">
                            <option value="1" selected>Published</option>
                            <option value="2">Draft</option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="mb-6">
                        <label class="form-label" for="basic-default-fullname">Blog Description</label>
                        <div id="blog-editor"></div>
                    </div>
                </div>
                <style>
                    .image-upload-box {
                        border: 2px dashed #d0d0d0;
                        border-radius: 12px;
                        background: #f5f5f5;
                        cursor: pointer;
                        overflow: hidden;
                        position: relative;
                        aspect-ratio: 16 / 9;
                        transition: border-color .2s, background .2s;
                    }
                    .image-upload-box:hover {
                        border-color: #696cff;
                        background: #eef0ff;
                    }
                    .image-upload-box img#BlogImagePreview {
                        width: 100%;
                        height: 100%;
                        object-fit: cover;
                        display: block;
                        border-radius: 10px;
                    }
                    .image-upload-box .upload-hint {
                        position: absolute;
                        inset: 0;
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        justify-content: center;
                        gap: 8px;
                        color: #888;
                        pointer-events: none;
                    }
                    .image-upload-box.has-image .upload-hint { display: none; }
                    .image-upload-box .upload-hint i { font-size: 36px; color: #bbb; }
                    .image-upload-box .upload-hint span { font-size: 13px; font-weight: 600; }
                    .image-upload-box .upload-hint small { font-size: 11px; color: #aaa; }
                    .blog-img-note { font-size: 12px; color: #8a8d93; margin-top: 6px; display: block; }
                </style>
                <div class="col-lg-4">
                    <label class="form-label">Blog Image <small class="text-muted">(Recommended: 900 × 600 px)</small></label>
                    <div class="image-upload-box" id="BlogImageBox" onclick="document.getElementById('UploadBlogImage').click();">
                        <img id="BlogImagePreview" src="" alt="" style="display:none;">
                        <div class="upload-hint">
                            <i class='bx bx-image-add'></i>
                            <span>Click to upload image</span>
                            <small>JPG, PNG, WEBP &bull; 900 &times; 600 px recommended</small>
                        </div>
                    </div>
                    <span class="blog-img-note">Image will be displayed as a wide landscape card on the website.</span>

                    <small id="ImageUploadError" style="font-weight: 600;color:red;"></small>

                    <input type="file" style="visibility: hidden" id="UploadBlogImage" name="UploadBlogImage"
                        onchange="image_show(0,this, 'BlogImagePreview')">
                </div>

                <div class="col-lg-12">
                    <input type="hidden" id="row_id" name="row_id">
                    <input type="hidden" id="flag" name="flag" value="A">
                    <button type="button" class="btn btn-primary" onclick="SubmitBlogData()">Save</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- / Content -->
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/35.3.0/classic/ckeditor.js"></script>
<script>
    let editorInstanceProjectBlog;
    var blogCompressedImageData = null; // Stores base64 of the 900×600 compressed image

    ClassicEditor.create(document.querySelector('#blog-editor'))
        .then(editor => {
            editorInstanceProjectBlog = editor; // Store the editor instance
            editor.ui.view.editable.element.style.height = '550px!important';
        })
        .catch(error => {
            console.error(error);
        });


        function DeleteBlog(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Are you sure to delete Blog?",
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
                        'id': id,
                        'flag': 'D'
                    }

                    loaderShow()

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        type: "POST",
                        url: base_url + "blog-action",
                        data: data,
                        dataType: "json",
                        success: function(response) {
                            loaderHide()
                            if (response.status == '1') {
                                toastr.success(response.message, 'Success');

                                setInterval(function() {
                                    location.reload();
                                }, 500);
                            } else if (response.status == '0') {
                                toastr.error(response.message, 'Error');
                            }
                        }
                    });
                    return false;
                }
            });

        }

    function EditBlog(id) {

        var data = {
            'id': id,
            'flag': 'GD'
        }

        loaderShow()

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: "POST",
            url: base_url + "blog-action",
            data: data,
            dataType: "json",
            success: function(response) {
                loaderHide()
                if (response.status == '1') {
                    toastr.success(response.message, 'Success');

                    var data = response.data;

                    document.getElementById("BlogTitle").value = data.title;
           
                    document.getElementById("ActionType").value = data.status;
                    editorInstanceProjectBlog.setData(data.description);
                    var existingImg = document.getElementById("BlogImagePreview");
                    existingImg.src = image_base_url + "blog_img/" + data.img;
                    existingImg.style.display = 'block';
                    var box = document.getElementById('BlogImageBox');
                    if (box) box.classList.add('has-image');

                    document.getElementById("flag").value = "U";
                    document.getElementById("row_id").value = data.id;

                    document.getElementById("AddBlog").style.display = "block";
                    document.getElementById("ListOfBlog").style.display = "none";
                } else if (response.status == '0') {
                    toastr.error(response.message, 'Error');
                }
            }
        });



    }



    function SubmitBlogData() {
        var BlogTitle = document.getElementById("BlogTitle");
        var ActionType = document.getElementById("ActionType");
        var Description = editorInstanceProjectBlog.getData();
        var UploadBlogImage = document.getElementById("UploadBlogImage");

        var flag = document.getElementById("flag").value;

        BlogTitle.style.borderColor = "#E3E3E3"
        ActionType.style.borderColor = "#E3E3E3"

        if (BlogTitle.value.trim().length < 1) {
            toastr.warning("Please Enter Blog Title!", 'Warning');
            BlogTitle.focus();
            BlogTitle.style.borderColor = "#FF0000"
        } else if (Description.trim().length < 1) {
            toastr.warning("Please Enter Description!", 'Warning');
            Description.focus();
            Description.style.borderColor = "#FF0000"
        } else if (UploadBlogImage.files.length == 0 && flag == "A") {
            toastr.warning("Please Select Blog Image!", 'Warning');
            document.getElementById("ImageUploadError").innerHTML = "Please Select Blog Image!";
        } else if (UploadBlogImage.files.length != 0 && blogCompressedImageData === null) {
            toastr.warning("Image is still processing, please wait a moment!", 'Warning');
        } else {
            // Use the pre-compressed image stored at upload time
            var profileImg = blogCompressedImageData;

            var img_value = 0;
            if (document.getElementById("UploadBlogImage").files.length != 0) {
                img_value = 1;
            }

            var row_id = document.getElementById("row_id").value;
            var flag = document.getElementById("flag").value;

            var data = {
                'image': profileImg,
                'title': BlogTitle.value,
                'action_status': ActionType.value,
                'description': Description,
                'row_id': row_id,
                'img_value': img_value,
                'flag': flag
            }

            loaderShow();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + "blog-action",
                data: data,
                dataType: "json",
                success: function(response) {
                    loaderHide()
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');

                        setInterval(function() {
                            location.reload();
                        }, 500);
                    } else if (response.status == '0') {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
        }
    }


    function image_show(id, input, view_id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                // Load into a temp image first so we get naturalWidth/naturalHeight
                var tempImg = new Image();
                tempImg.onload = function() {
                    var targetW = 900, targetH = 600;
                    var canvas = document.createElement('canvas');
                    canvas.width  = targetW;
                    canvas.height = targetH;
                    var ctx = canvas.getContext('2d');

                    // Cover-crop: scale to fill the target size, centre-crop the overflow
                    var srcW  = tempImg.naturalWidth;
                    var srcH  = tempImg.naturalHeight;
                    var scale = Math.max(targetW / srcW, targetH / srcH);
                    var drawW = srcW * scale;
                    var drawH = srcH * scale;
                    var offX  = (targetW - drawW) / 2;
                    var offY  = (targetH - drawH) / 2;

                    ctx.drawImage(tempImg, offX, offY, drawW, drawH);

                    var dataUrl = canvas.toDataURL('image/webp', 0.92);
                    blogCompressedImageData = dataUrl.split(',')[1]; // store base64 part

                    // Show the cropped result as preview
                    var previewImg = document.getElementById(view_id);
                    previewImg.src   = dataUrl;
                    previewImg.style.display = 'block';

                    var box = document.getElementById('BlogImageBox');
                    if (box) box.classList.add('has-image');
                };
                tempImg.src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }


    function AddBlog() {
        blogCompressedImageData = null; // reset on each new blog
        document.getElementById("AddBlog").style.display = "block";
        document.getElementById("ListOfBlog").style.display = "none";
    }

    function backtoList() {
        blogCompressedImageData = null; // reset when leaving
        document.getElementById("AddBlog").style.display = "none";
        document.getElementById("ListOfBlog").style.display = "block";
    }
</script>
@endsection