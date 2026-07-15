@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Testimonials";
    </script>
    <style>
        #AddTestimonials {
            display: none;
        }
    </style>
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Product List Table -->
        <div class="card" id="ListOfTestimonials">
            <div class="card-header p-4">
                <div class="row">
                    <div class="col-lg-6">
                        <h5 class="card-title mb-0">Testimonials</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        <button type="button" class="btn btn-sm btn-primary" onclick="AddTestimonials()"><i class='bx bx-plus'></i> Add</button>
                    </div>
                </div>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <table id="TestimonialListDataTable" class="table table-sm table-striped table-hover">
                    <thead class="border-top">
                        <tr>
                            <th>Sr. No.</th>
                            <th>Name</th>
                            <th>Designation</th>
                            <th>Rating</th>
                            <th>Image</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($TestimonialData as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $row->name }}</td>
                                <td>{{ $row->designation }}</td>
                                <td>
                                    @php
                                        $rating = $row->rating ?? 5;
                                        $stars = str_repeat('⭐', $rating);
                                    @endphp
                                    {{ $stars }} ({{ $rating }})
                                </td>
                                <td><img src="{{ config('app.url') }}resources/assets/upload/testimonial_img/{{ $row->user_img }}"
                                        alt="Img" style="max-width: 80px;">
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm rounded-pill btn-icon btn-warning"
                                        onclick="EditTestimonials({{ $row->id }})">
                                        <span class="tf-icons bx bx-edit-alt bx-18px"></span>
                                    </button>
                                    <button type="button" class="btn btn-sm rounded-pill btn-icon btn-danger"
                                        onclick="DeleteTestimonials({{ $row->id }})">
                                        <span class="tf-icons bx bx-trash bx-18px"></span>
                                    </button>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>


        <div class="card" id="AddTestimonials">
            <div class="card-header">
                <div class="row">
                    <div class="col-lg-6">
                        <h5 class="card-title mb-0">Add New Testimonials</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        <button type="button" class="btn btn-sm btn-primary" onclick="backtoList()"><i class='fa fa-long-arrow-left'></i>&nbsp; Back</button>
                    </div>
                </div>
            </div>
            <div class="card-body table-responsive">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="mb-6">
                            <label class="form-label" for="UserName">Name</label>
                            <input type="text" class="form-control" id="UserName" name="UserName"
                                placeholder="Enter Name">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mb-6">
                            <label class="form-label" for="Designation">Designation</label>
                            <input type="text" class="form-control" id="Designation" name="Designation"
                                placeholder="Enter Designation">
                        </div>
                    </div>
                     <div class="col-lg-4">
                        <div class="mb-6">
                            <label class="form-label" for="Rating">Star Rating</label>
                            <select class="form-select" id="Rating" name="Rating">
                                <option value="5" selected>⭐⭐⭐⭐⭐ (5 Stars)</option>
                                <option value="4">⭐⭐⭐⭐ (4 Stars)</option>
                                <option value="3">⭐⭐⭐ (3 Stars)</option>
                                <option value="2">⭐⭐ (2 Stars)</option>
                                <option value="1">⭐ (1 Star)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="mb-6">
                            <label class="form-label" for="Description">Description</label>
                            <textarea class="form-control" id="Description" name="Description" rows="10"></textarea>
                        </div>
                    </div>
                   
                    <style>
                        .image-upload-box {
                            border: 1px solid #e3e3e3;
                            text-align: center;
                            border-radius: 12px;
                            background: #eee;
                        }
                    </style>
                    <div class="col-lg-4">
                        <label class="form-label" for="basic-default-fullname">User Image</label>
                        <div class="image-upload-box" onclick="document.getElementById('UploadUserImage').click();">
                            <img id="UserProfileImagePreview"
                                src="{{ config('app.url') }}resources/admin-assets/img/image-upload.png"
                                style="max-width: 60%;" alt="">
                        </div>
                        <small id="ImageUploadError" style="font-weight: 600;color:red;"></small>

                        <input type="file" style="visibility: hidden" id="UploadUserImage" name="UploadUserImage"
                            onchange="image_show(0,this, 'UserProfileImagePreview')">
                    </div>

                    <div class="col-lg-12">
                        <input type="hidden" id="row_id" name="row_id">
                        <input type="hidden" id="flag" name="flag" value="A">
                        <button type="button" class="btn btn-primary" onclick="SubmitTestimonialData()">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- / Content -->
    </div>


    <script>
        function SubmitTestimonialData() {
            var UserName = document.getElementById("UserName");
            var Designation = document.getElementById("Designation");
            var Description = document.getElementById("Description");
            var Rating = document.getElementById("Rating");
            var UploadUserImage = document.getElementById("UploadUserImage");

            var flag = document.getElementById("flag").value;

            UserName.style.borderColor = "#E3E3E3"
            Designation.style.borderColor = "#E3E3E3"
            Description.style.borderColor = "#E3E3E3"
            Rating.style.borderColor = "#E3E3E3"

            if (UserName.value.trim().length < 1) {
                toastr.warning("Please Enter Testimonial User Name!", 'Warning');
                UserName.focus();
                UserName.style.borderColor = "#FF0000"
            } else if (Designation.value.trim().length < 1) {
                toastr.warning("Please Enter User Designation!", 'Warning');
                Designation.focus();
                Designation.style.borderColor = "#FF0000"
            } else if (Description.value.trim().length < 1) {
                toastr.warning("Please Enter Description!", 'Warning');
                Description.focus();
                Description.style.borderColor = "#FF0000"
            } else if (Rating.value.trim().length < 1) {
                toastr.warning("Please Select Star Rating!", 'Warning');
                Rating.focus();
                Rating.style.borderColor = "#FF0000"
            } else if (UploadUserImage.files.length == 0 && flag == "A") {
                toastr.warning("Please Select User Profile Image!", 'Warning');
                document.getElementById("ImageUploadError").innerHTML = "Please Select User Profile Image!";
            } else {
                var image_src = document.getElementById("UserProfileImagePreview");
                var profileImg = compress(image_src, 100, 'image/webp', 300, 300).src;
                profileImg = profileImg.split(",")[1];

                var img_value = 0;
                if (UploadUserImage.files.length != 0) {
                    img_value = 1;
                }

                var row_id = document.getElementById("row_id").value;
                var flag = document.getElementById("flag").value;

                var data = {
                    'image': profileImg,
                    'user_name': UserName.value,
                    'designation': Designation.value,
                    'description': Description.value,
                    'rating': Rating.value,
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
                    url: base_url + "testimonial-action",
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
                    var setimg = document.getElementById(view_id).src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);

            }
        }

        function DeleteTestimonials(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Are you sure to delete Color?",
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
                        url: base_url + "testimonial-action",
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

        function EditTestimonials(id) {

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
                url: base_url + "testimonial-action",
                data: data,
                dataType: "json",
                success: function(response) {
                    loaderHide()
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');

                        var data = response.data;

                        document.getElementById("UserName").value = data.name;
                        document.getElementById("Designation").value = data.designation;
                        document.getElementById("Description").value = data.description;
                        document.getElementById("Rating").value = data.rating || 5;
                        document.getElementById("UserProfileImagePreview").src = image_base_url +
                            "testimonial_img/" + data.user_img;

                        document.getElementById("flag").value = "U";
                        document.getElementById("row_id").value = data.id;

                        document.getElementById("AddTestimonials").style.display = "block";
                        document.getElementById("ListOfTestimonials").style.display = "none";
                    } else if (response.status == '0') {
                        toastr.error(response.message, 'Error');
                    }
                }
            });



        }


        function AddTestimonials() {
            document.getElementById("AddTestimonials").style.display = "block";
            document.getElementById("ListOfTestimonials").style.display = "none";
        }

        function backtoList() {
            document.getElementById("AddTestimonials").style.display = "none";
            document.getElementById("ListOfTestimonials").style.display = "block";
        }
    </script>
@endsection
