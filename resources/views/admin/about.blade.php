@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "About";
    </script>

    <style>
        .img-uploader-box {
            border: 2px dashed #bdbdbd;
            background: #f9f9f9;
            border-radius: 14px;
            overflow: hidden;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: border-color .2s;
        }
        .img-uploader-box:hover { border-color: #696cff; }
        .img-uploader-box img { width: 100%; height: 100%; object-fit: cover; }
        .img-uploader-box .upload-label {
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0,0,0,0.65);
            color: #fff;
            padding: 6px 16px;
            font-size: 13px;
            border-radius: 6px;
            white-space: nowrap;
            opacity: 0;
            transition: opacity 0.2s;
            pointer-events: none;
        }
        .img-uploader-box:hover .upload-label { opacity: 1; }
        .size-hint {
            font-size: 12px;
            color: #8592a3;
            margin-top: 5px;
        }

    </style>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header p-4">
                <h5 class="card-title mb-0">About Us Content</h5>
            </div>
            <hr class="my-1">
            <div class="card-body p-4">
                <div class="row g-4">

                    {{-- Title --}}
                    <div class="col-lg-12">
                        <label class="form-label fw-semibold">Title</label>
                        <input type="text" class="form-control" id="AboutTitle"
                            value="{{ $AboutUs->title ?? '' }}" placeholder="Enter about us title">
                    </div>

                    {{-- Description --}}
                    <div class="col-lg-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea class="form-control" id="AboutDescription" rows="5"
                            placeholder="Enter about us description">{{ $AboutUs->description ?? '' }}</textarea>
                    </div>

                    {{-- About Us Image --}}
                    <div class="col-lg-6">
                        <label class="form-label fw-semibold">
                            About Us Image
                            <span class="badge bg-label-secondary ms-1">Recommended: 800 × 600 px (4:3)</span>
                        </label>
                        <div class="img-uploader-box" style="height:600px;"
                            onclick="document.getElementById('AboutImgFile').click();">
                            <img id="AboutImgPreview"
                                src="{{ !empty($AboutUs->about_img) ? config('app.url').'resources/assets/upload/about_img/'.$AboutUs->about_img : config('app.url').'resources/admin-assets/img/image-upload-1.png' }}"
                                alt="About Image">
                            <span class="upload-label"><i class="bx bx-upload me-1"></i> Upload Image</span>
                        </div>
                        <p class="size-hint"><i class="bx bx-info-circle"></i> JPG/PNG · Max 2 MB · Auto-resized to 800×600 px on save</p>
                        <input type="file" id="AboutImgFile" style="display:none;" accept="image/*"
                            onchange="previewImage(this,'AboutImgPreview','about')">
                    </div>

                    {{-- CEO / Founder Info --}}
                    <div class="col-lg-6">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">User / Founder Name</label>
                                <input type="text" class="form-control" id="AboutUserName"
                                    value="{{ $AboutUs->user_name ?? '' }}" placeholder="e.g. Belzzo">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Designation</label>
                                <input type="text" class="form-control" id="AboutDesignation"
                                    value="{{ $AboutUs->designation ?? '' }}" placeholder="e.g. CEO and Founder">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    User / Founder Photo
                                    <span class="badge bg-label-secondary ms-1">Recommended: 200 × 200 px (1:1)</span>
                                </label>
                                <div class="img-uploader-box" style="height:110px;"
                                    onclick="document.getElementById('UserImgFile').click();">
                                    <img id="UserImgPreview"
                                        src="{{ !empty($AboutUs->user_img) ? config('app.url').'resources/assets/upload/about_img/'.$AboutUs->user_img : config('app.url').'resources/admin-assets/img/image-upload-1.png' }}"
                                        alt="User Image" style="object-fit:contain;">
                                    <span class="upload-label"><i class="bx bx-upload me-1"></i> Upload Photo</span>
                                </div>
                                <p class="size-hint"><i class="bx bx-info-circle"></i> JPG/PNG · Max 1 MB · Auto-resized to 400×400 px (square) on save</p>
                                <input type="file" id="UserImgFile" style="display:none;" accept="image/*"
                                    onchange="previewImage(this,'UserImgPreview','user')">
                            </div>
                        </div>
                    </div>

                    {{-- Save Button --}}
                    <div class="col-12">
                        <button type="button" class="btn btn-primary" onclick="SaveAboutUs()">
                            <i class="bx bx-save me-1"></i> Save Changes
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        var aboutImgFile = null;
        var userImgFile  = null;

        function previewImage(input, previewId, fileVar) {
            if (!input.files || !input.files[0]) return;
            if (fileVar === 'about') aboutImgFile = input.files[0];
            if (fileVar === 'user')  userImgFile  = input.files[0];
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById(previewId).src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }

        function SaveAboutUs() {
            var fd = new FormData();
            fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
            fd.append('title',       document.getElementById('AboutTitle').value);
            fd.append('description', document.getElementById('AboutDescription').value);
            fd.append('user_name',   document.getElementById('AboutUserName').value);
            fd.append('designation', document.getElementById('AboutDesignation').value);

            if (aboutImgFile) fd.append('about_img', aboutImgFile);
            if (userImgFile)  fd.append('user_img',  userImgFile);

            loaderShow();
            $.ajax({
                type:        'POST',
                url:         '{{ url("admin/about-action") }}',
                data:        fd,
                processData: false,
                contentType: false,
                success: function(res) {
                    loaderHide();
                    if (res.status == 1) {
                        Swal.fire({ icon: 'success', title: 'Saved!', text: res.message, timer: 2000, showConfirmButton: false });
                        document.getElementById('about_img_changed').value = '0';
                        document.getElementById('user_img_changed').value  = '0';
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error', text: res.message });
                    }
                },
                error: function() {
                    loaderHide();
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong!' });
                }
            });
        }
    </script>

@endsection
