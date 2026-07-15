@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Shop-Videos";
    </script>
    <style>
        #AddShopVideo {
            display: none;
        }
    </style>
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Video List Table -->
        <div class="card" id="ListOfShopVideos">
            <div class="card-header p-4">
                <div class="row">
                    <div class="col-lg-6">
                        <h5 class="card-title mb-0">Shop By Videos (Maximum 3 Videos)</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        @if(isset($videoCount) && $videoCount < 3)
                            <button type="button" class="btn btn-sm btn-primary" onclick="AddShopVideo()"><i class='bx bx-plus'></i> Add Video</button>
                        @else
                            <button type="button" class="btn btn-sm btn-secondary" disabled title="Maximum 3 videos reached"><i class='bx bx-lock'></i> Maximum Reached (3/3)</button>
                        @endif
                    </div>
                </div>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <table id="ShopVideoListDataTable" class="table table-sm table-striped table-hover">
                    <thead class="border-top">
                        <tr>
                            <th>Sr. No.</th>
                            <th>Thumbnail</th>
                            <th>Title</th>
                            <th>Button Text</th>
                            <th>Display Order</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ShopVideosData as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if($row->thumbnail_img)
                                        <img src="{{ config('app.url') }}resources/assets/upload/video_thumbnail/{{ $row->thumbnail_img }}"
                                            alt="Thumbnail" style="max-width: 80px;">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>
                                <td>{{ $row->title }}</td>
                                <td>{{ $row->button_text }}</td>
                                <td>{{ $row->display_order }}</td>
                                <td>
                                    @if($row->status == 1)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm rounded-pill btn-icon btn-warning"
                                        onclick="EditShopVideo({{ $row->id }})">
                                        <span class="tf-icons bx bx-edit-alt bx-18px"></span>
                                    </button>
                                    <button type="button" class="btn btn-sm rounded-pill btn-icon btn-danger"
                                        onclick="DeleteShopVideo({{ $row->id }})">
                                        <span class="tf-icons bx bx-trash bx-18px"></span>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add/Edit Video Form -->
        <div class="card" id="AddShopVideo">
            <div class="card-header">
                <div class="row">
                    <div class="col-lg-6">
                        <h5 class="card-title mb-0">Add New Shop Video</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        <button type="button" class="btn btn-sm btn-primary" onclick="backtoList()"><i class='fa fa-long-arrow-left'></i>&nbsp; Back</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label class="form-label" for="VideoTitle">Video Title</label>
                            <input type="text" class="form-control" id="VideoTitle" name="VideoTitle"
                                placeholder="Enter Video Title" maxlength="255">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label class="form-label" for="VideoURL">Video URL or Upload Video File</label>
                            <input type="text" class="form-control mb-2" id="VideoURL" name="VideoURL"
                                placeholder="YouTube/Vimeo URL (optional if uploading file)">
                            <small class="text-muted d-block mb-2">OR</small>
                            <input type="file" class="form-control" id="VideoFile" name="VideoFile" accept="video/mp4,video/webm,video/ogg">
                            <small class="text-muted">Upload video file (MP4, WebM, OGG) - Max 50MB</small>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label class="form-label" for="ButtonText">Button Text</label>
                            <input type="text" class="form-control" id="ButtonText" name="ButtonText"
                                placeholder="SHOP NOW" value="SHOP NOW" maxlength="100">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label class="form-label" for="ButtonLink">Button Link</label>
                            <input type="text" class="form-control" id="ButtonLink" name="ButtonLink"
                                placeholder="/shop or product URL">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mb-3">
                            <label class="form-label" for="DisplayOrder">Display Order</label>
                            <input type="number" class="form-control" id="DisplayOrder" name="DisplayOrder"
                                value="0" min="0">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mb-3">
                            <label class="form-label" for="VideoStatus">Status</label>
                            <select class="form-select" id="VideoStatus" name="VideoStatus">
                                <option value="1" selected>Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <label class="form-label">Thumbnail Image (360x450)</label>
                        <div class="image-upload-box" onclick="document.getElementById('UploadThumbnail').click();" style="border: 1px solid #e3e3e3; text-align: center; border-radius: 12px; background: #eee; padding: 20px; cursor: pointer;">
                            <img id="ThumbnailPreview"
                                src="{{ config('app.url') }}resources/admin-assets/img/image-upload.png"
                                style="max-width: 100%; max-height: 150px;" alt="Thumbnail">
                        </div>
                        <small id="ImageUploadError" style="font-weight: 600;color:red;"></small>
                        <input type="file" style="visibility: hidden" id="UploadThumbnail" name="UploadThumbnail"
                            onchange="image_show(this, 'ThumbnailPreview')" accept="image/*">
                    </div>

                    <div class="col-lg-12 mt-3">
                        <input type="hidden" id="row_id" name="row_id">
                        <input type="hidden" id="flag" name="flag" value="A">
                        <button type="button" class="btn btn-primary" onclick="SubmitShopVideoData()">Save Video</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#ShopVideoListDataTable').DataTable();
        });

        function SubmitShopVideoData() {
            var VideoTitle = document.getElementById("VideoTitle");
            var VideoURL = document.getElementById("VideoURL");
            var ButtonText = document.getElementById("ButtonText");
            var ButtonLink = document.getElementById("ButtonLink");
            var DisplayOrder = document.getElementById("DisplayOrder");
            var VideoStatus = document.getElementById("VideoStatus");
            var UploadThumbnail = document.getElementById("UploadThumbnail");
            var flag = document.getElementById("flag").value;

            // Reset borders
            VideoTitle.style.borderColor = "#E3E3E3";
            VideoURL.style.borderColor = "#E3E3E3";
            ButtonText.style.borderColor = "#E3E3E3";

            if (VideoTitle.value.trim().length < 1) {
                toastr.warning("Please Enter Video Title!", 'Warning');
                VideoTitle.focus();
                VideoTitle.style.borderColor = "#FF0000";
                return;
            } else if (VideoURL.value.trim().length < 1 && VideoFile.files.length == 0) {
                toastr.warning("Please Enter Video URL or Upload Video File!", 'Warning');
                VideoURL.focus();
                VideoURL.style.borderColor = "#FF0000";
                return;
            } else if (ButtonText.value.trim().length < 1) {
                toastr.warning("Please Enter Button Text!", 'Warning');
                ButtonText.focus();
                ButtonText.style.borderColor = "#FF0000";
                return;
            } else if (UploadThumbnail.files.length == 0 && flag == "A") {
                toastr.warning("Please Select Thumbnail Image!", 'Warning');
                document.getElementById("ImageUploadError").innerHTML = "Please Select Thumbnail Image!";
                return;
            }

            var thumbnailImg = '';
            var img_value = 0;
            
            if (UploadThumbnail.files.length != 0) {
                var image_src = document.getElementById("ThumbnailPreview");
                thumbnailImg = compress(image_src, 100, 'image/webp', 800, 600).src;
                thumbnailImg = thumbnailImg.split(",")[1];
                img_value = 1;
            }

            // Handle video file upload
            var videoFile = '';
            var video_file_value = 0;
            
            if (VideoFile.files.length != 0) {
                var file = VideoFile.files[0];
                var reader = new FileReader();
                
                reader.onload = function(e) {
                    videoFile = e.target.result.split(",")[1];
                    video_file_value = 1;
                    
                    // Send data after video is read
                    sendVideoData(thumbnailImg, img_value, videoFile, video_file_value, flag);
                };
                
                reader.readAsDataURL(file);
            } else {
                // No video file, send data immediately
                sendVideoData(thumbnailImg, img_value, '', 0, flag);
            }
        }

        function sendVideoData(thumbnailImg, img_value, videoFile, video_file_value, flag) {
            var row_id = document.getElementById("row_id").value;
            var VideoTitle = document.getElementById("VideoTitle");
            var VideoURL = document.getElementById("VideoURL");
            var ButtonText = document.getElementById("ButtonText");
            var ButtonLink = document.getElementById("ButtonLink");
            var DisplayOrder = document.getElementById("DisplayOrder");
            var VideoStatus = document.getElementById("VideoStatus");

            var data = {
                'thumbnail': thumbnailImg,
                'title': VideoTitle.value,
                'video_url': VideoURL.value,
                'video_file': videoFile,
                'video_file_value': video_file_value,
                'button_text': ButtonText.value,
                'button_link': ButtonLink.value,
                'display_order': DisplayOrder.value,
                'status': VideoStatus.value,
                'row_id': row_id,
                'img_value': img_value,
                'flag': flag
            };

            loaderShow();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + "shop-videos-action",
                data: data,
                dataType: "json",
                success: function(response) {
                    loaderHide();
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');
                        setTimeout(function() {
                            location.reload();
                        }, 500);
                    } else {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
        }

        function image_show(input, view_id) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById(view_id).src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function DeleteShopVideo(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to delete this video?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                customClass: {
                    confirmButton: 'btn btn-primary me-3',
                    cancelButton: 'btn btn-label-secondary'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    var data = {
                        'id': id,
                        'flag': 'D'
                    };

                    loaderShow();

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        type: "POST",
                        url: base_url + "shop-videos-action",
                        data: data,
                        dataType: "json",
                        success: function(response) {
                            loaderHide();
                            if (response.status == '1') {
                                toastr.success(response.message, 'Success');
                                setTimeout(function() {
                                    location.reload();
                                }, 500);
                            } else {
                                toastr.error(response.message, 'Error');
                            }
                        }
                    });
                }
            });
        }

        function EditShopVideo(id) {
            var data = {
                'id': id,
                'flag': 'GD'
            };

            loaderShow();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + "shop-videos-action",
                data: data,
                dataType: "json",
                success: function(response) {
                    loaderHide();
                    if (response.status == '1') {
                        var data = response.data;

                        document.getElementById("VideoTitle").value = data.title;
                        document.getElementById("VideoURL").value = data.video_url;
                        document.getElementById("ButtonText").value = data.button_text;
                        document.getElementById("ButtonLink").value = data.button_link || '';
                        document.getElementById("DisplayOrder").value = data.display_order;
                        document.getElementById("VideoStatus").value = data.status;
                        
                        if (data.thumbnail_img) {
                            document.getElementById("ThumbnailPreview").src = image_base_url +
                                "video_thumbnail/" + data.thumbnail_img;
                        }

                        document.getElementById("flag").value = "U";
                        document.getElementById("row_id").value = data.id;

                        document.getElementById("AddShopVideo").style.display = "block";
                        document.getElementById("ListOfShopVideos").style.display = "none";
                    } else {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
        }

        function AddShopVideo() {
            document.getElementById("AddShopVideo").style.display = "block";
            document.getElementById("ListOfShopVideos").style.display = "none";
            
            // Reset form
            document.getElementById("VideoTitle").value = '';
            document.getElementById("VideoURL").value = '';
            document.getElementById("ButtonText").value = 'SHOP NOW';
            document.getElementById("ButtonLink").value = '';
            document.getElementById("DisplayOrder").value = '0';
            document.getElementById("VideoStatus").value = '1';
            document.getElementById("ThumbnailPreview").src = base_url + "resources/admin-assets/img/image-upload.png";
            document.getElementById("flag").value = "A";
            document.getElementById("row_id").value = '';
        }

        function backtoList() {
            document.getElementById("AddShopVideo").style.display = "none";
            document.getElementById("ListOfShopVideos").style.display = "block";
        }
    </script>
@endsection
