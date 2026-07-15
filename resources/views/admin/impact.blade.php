@extends('admin.include.layout')
@section('admin-content')
<script>
    page_active_id = "Impact";
</script>
<style>
    #AddImpact {
        display: none;
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="card" id="ListOfImpact">
        <div class="card-header p-4">
            <div class="row">
                <div class="col-lg-6">
                    <h5 class="card-title mb-0">Impact</h5>
                </div>
                <div class="col-lg-6" style="text-align: right;">
                    <button type="button" class="btn btn-sm btn-primary" onclick="AddImpact()"><i class='bx bx-plus'></i>
                        Add</button>
                </div>
            </div>
        </div>
        <hr class="my-1">
        <div class="card-body table-responsive p-4">
            <table id="ImpactDataTable" class="table table-sm table-striped table-hover">
                <thead class="border-top">
                    <tr>
                        <th>Sr. NO.</th>
                        <th>Impact Title</th>
                        <th>Image</th>
                        <th>Type</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $i=1;
                    @endphp
                    @foreach ($impact as $row)
                    <tr>
                        <td>{{ $i  }}</td>
                        <td>{{ $row->title }}</td>
                        <td><img src="{{ config('app.url') }}resources/assets/upload/impact_img/{{ $row->img }}" alt="Img"
                                style="max-width: 150px;"></td>
                        <td>
                            @if ($row->status == 1)
                            <span class="badge rounded-pill bg-success">Published</span>
                            @else
                            <span class="badge rounded-pill bg-danger">Draft</span>
                            @endif
                        </td>
                        <td><button type="button" class="btn btn-sm rounded-pill btn-icon btn-warning" onclick="EditImpact({{ $row->id }})">
                                <span class="tf-icons bx bx-edit-alt bx-18px"></span>
                            </button>
                            <button type="button" class="btn btn-sm rounded-pill btn-icon btn-danger" onclick="DeleteImpact({{ $row->id }})">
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


    <div class="card" id="AddImpact">
        <div class="card-header">
            <div class="row">
                <div class="col-lg-6">
                    <h5 class="card-title mb-0">Add New Impact</h5>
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
                        <label class="form-label" for="ImpactTitle">Impact Title</label>
                        <input type="text" class="form-control" id="ImpactTitle" name="ImpactTitle"
                            placeholder="Enter Title">
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="mb-6">
                        <label class="form-label" for="ActionType">Type</label>
                        <select class="form-select" id="ActionType" name="ActionType">
                            <option value="1" selected>Published</option>
                            <option value="0">Draft</option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="mb-6">
                        <label class="form-label" for="basic-default-fullname">Impact Description</label>
                        <div id="impact-editor"></div>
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
                    .image-upload-box img#ImpactImagePreview {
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
                    .impact-img-note { font-size: 12px; color: #8a8d93; margin-top: 6px; display: block; }
                </style>
                <div class="col-lg-4">
                    <label class="form-label">Impact Image <small class="text-muted">(Recommended: 900 × 600 px)</small></label>
                    <div class="image-upload-box" id="ImpactImageBox" onclick="document.getElementById('UploadImpactImage').click();">
                        <img id="ImpactImagePreview" src="" alt="" style="display:none;">
                        <div class="upload-hint">
                            <i class='bx bx-image-add'></i>
                            <span>Click to upload image</span>
                            <small>JPG, PNG, WEBP &bull; 900 &times; 600 px recommended</small>
                        </div>
                    </div>
                    <span class="impact-img-note">Image will be displayed as a wide landscape card on the website.</span>

                    <small id="ImageUploadError" style="font-weight: 600;color:red;"></small>

                    <input type="file" style="visibility: hidden" id="UploadImpactImage" name="UploadImpactImage"
                        onchange="image_show(0,this, 'ImpactImagePreview')">
                </div>

                <div class="col-lg-12">
                    <input type="hidden" id="row_id" name="row_id">
                    <input type="hidden" id="flag" name="flag" value="A">
                    <button type="button" class="btn btn-primary" onclick="SubmitImpactData()">Save</button>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/35.3.0/classic/ckeditor.js"></script>
<script>
    let editorInstanceProjectImpact;
    var impactCompressedImageData = null;

    ClassicEditor.create(document.querySelector('#impact-editor'))
        .then(editor => {
            editorInstanceProjectImpact = editor;
            editor.ui.view.editable.element.style.height = '550px!important';
        })
        .catch(error => {
            console.error(error);
        });

    function DeleteImpact(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "Are you sure to delete Impact?",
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
                    url: base_url + "impact-action",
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

    function EditImpact(id) {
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
            url: base_url + "impact-action",
            data: data,
            dataType: "json",
            success: function(response) {
                loaderHide()
                if (response.status == '1') {
                    toastr.success(response.message, 'Success');

                    var data = response.data;

                    document.getElementById("ImpactTitle").value = data.title;
                    document.getElementById("ActionType").value = data.status;
                    editorInstanceProjectImpact.setData(data.description);
                    var existingImg = document.getElementById("ImpactImagePreview");
                    existingImg.src = image_base_url + "impact_img/" + data.img;
                    existingImg.style.display = 'block';
                    var box = document.getElementById('ImpactImageBox');
                    if (box) box.classList.add('has-image');

                    document.getElementById("flag").value = "U";
                    document.getElementById("row_id").value = data.id;

                    document.getElementById("AddImpact").style.display = "block";
                    document.getElementById("ListOfImpact").style.display = "none";
                } else if (response.status == '0') {
                    toastr.error(response.message, 'Error');
                }
            }
        });
    }

    function SubmitImpactData() {
        var ImpactTitle = document.getElementById("ImpactTitle");
        var ActionType = document.getElementById("ActionType");
        var Description = editorInstanceProjectImpact.getData();
        var UploadImpactImage = document.getElementById("UploadImpactImage");

        var flag = document.getElementById("flag").value;

        ImpactTitle.style.borderColor = "#E3E3E3"
        ActionType.style.borderColor = "#E3E3E3"

        if (ImpactTitle.value.trim().length < 1) {
            toastr.warning("Please Enter Impact Title!", 'Warning');
            ImpactTitle.focus();
            ImpactTitle.style.borderColor = "#FF0000"
        } else if (Description.trim().length < 1) {
            toastr.warning("Please Enter Description!", 'Warning');
        } else if (UploadImpactImage.files.length == 0 && flag == "A") {
            toastr.warning("Please Select Impact Image!", 'Warning');
            document.getElementById("ImageUploadError").innerHTML = "Please Select Impact Image!";
        } else if (UploadImpactImage.files.length != 0 && impactCompressedImageData === null) {
            toastr.warning("Image is still processing, please wait a moment!", 'Warning');
        } else {
            var profileImg = impactCompressedImageData;

            var img_value = 0;
            if (document.getElementById("UploadImpactImage").files.length != 0) {
                img_value = 1;
            }

            var row_id = document.getElementById("row_id").value;
            var flag = document.getElementById("flag").value;

            var data = {
                'image': profileImg,
                'title': ImpactTitle.value,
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
                url: base_url + "impact-action",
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
                var tempImg = new Image();
                tempImg.onload = function() {
                    var targetW = 900, targetH = 600;
                    var canvas = document.createElement('canvas');
                    canvas.width  = targetW;
                    canvas.height = targetH;
                    var ctx = canvas.getContext('2d');

                    var srcW  = tempImg.naturalWidth;
                    var srcH  = tempImg.naturalHeight;
                    var scale = Math.max(targetW / srcW, targetH / srcH);
                    var drawW = srcW * scale;
                    var drawH = srcH * scale;
                    var offX  = (targetW - drawW) / 2;
                    var offY  = (targetH - drawH) / 2;

                    ctx.drawImage(tempImg, offX, offY, drawW, drawH);

                    var dataUrl = canvas.toDataURL('image/webp', 0.92);
                    impactCompressedImageData = dataUrl.split(',')[1];

                    var previewImg = document.getElementById(view_id);
                    previewImg.src   = dataUrl;
                    previewImg.style.display = 'block';

                    var box = document.getElementById('ImpactImageBox');
                    if (box) box.classList.add('has-image');
                };
                tempImg.src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function AddImpact() {
        impactCompressedImageData = null;
        document.getElementById("AddImpact").style.display = "block";
        document.getElementById("ListOfImpact").style.display = "none";
    }

    function backtoList() {
        impactCompressedImageData = null;
        document.getElementById("AddImpact").style.display = "none";
        document.getElementById("ListOfImpact").style.display = "block";
    }
</script>
@endsection
