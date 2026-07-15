@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Master";
    </script>
    <style>
        #CategoryImagePreview {
            display: none;
        }
    </style>
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Product List Table -->
        <div class="card">
            <div class="card-header p-4">
                <div class="row">
                    <div class="col-lg-6">
                        <h5 class="card-title mb-0">Category</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        @if (array_intersect(['Category-Add'], $Permissions_arr) || $role_nm == 'Super-Admin')
                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                data-bs-target="#shoesCategory"><i class='bx bx-plus'></i> Add</button>
                        @endif
                    </div>
                </div>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <table id="shoesCategoryDataTable" class="table table-sm table-striped table-hover">
                    <thead class="border-top">
                        <tr>
                            <th>Sr. NO.</th>
                            <th>Category Name</th>
                            <th>Category Image</th>
                            <th>Index No</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- / Content -->

    <div class="modal fade" id="shoesCategory" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="shoesCategoryTitle">Add Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <label for="CategoryName" class="form-label mb-2">Category Name <span
                                    class="bg-red"><b>*</b></span></label>
                            <input type="text" id="CategoryName" name="CategoryName" class="form-control"
                                placeholder="Enter Category Name" />
                        </div>

                        <div class="col-lg-12 mt-4">
                            <label for="nameBackdrop" class="form-label mb-2">Index No. <span
                                    class="bg-red"><b>*</b></span></label>
                            <input type="text" id="SeqNo" name="SeqNo" class="form-control"
                                placeholder="Enter Index No." />
                        </div>

                        <div class="col-lg-12 mt-4">
                            <label for="nameBackdrop" class="form-label mb-2">Upload Image <b>( Image Size -: 450 X 400)</b>
                                <span class="bg-red"><b>*</b></span></label>
                            <input type="file" id="CategoryImageUpload" name="CategoryImageUpload" class="form-control"
                                onchange="image_show(0,this)" />
                        </div>

                        <div class="col-lg-12 mt-4" id="CategoryImagePreview">
                            <img src="" id="loadCategoryImage" style="max-width: 100%;" alt="">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <input type="hidden" id="flag" name="flag" value="A">
                    <input type="hidden" id="row_id" name="row_id">
                    <button type="button" class="btn btn-primary" onclick="SubmitCategory()"
                        id="CategoryActionBtn">Add</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal -->


    <script>
        function DeleteCategoryData(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Are you sure to delete Category?",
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

                    loaderShow();

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        type: "POST",
                        url: base_url + 'category-action',
                        data: data,
                        dataType: "json",
                        success: function(response) {
                            loaderHide()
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


        function EditCategoryData(id) {
            var data = {
                'id': id,
                'flag': "GD"
            }
            loaderShow()


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + 'category-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    loaderHide()
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');

                        $("#shoesCategory").modal('show');
                        document.getElementById("flag").value = "U";
                        document.getElementById("row_id").value = response.data.category_id;

                        document.getElementById("CategoryName").value = response.data.category_nm;
                        document.getElementById("SeqNo").value = response.data.seq_no;

                        document.getElementById("CategoryImagePreview").style.display = "block";
                        document.getElementById("loadCategoryImage").src = image_base_url + "category_img/" +
                            response.data.category_img;


                        document.getElementById("CategoryActionBtn").innerHTML = "Update";

                    } else {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
            return false;
        }



        function SubmitCategory() {
            var category_name = document.getElementById("CategoryName");
            var seq_no = document.getElementById("SeqNo");
            var CategoryImageUpload = document.getElementById("CategoryImageUpload");

            var flag = document.getElementById("flag").value;

            category_name.style.borderColor = "#E3E3E3"
            seq_no.style.borderColor = "#E3E3E3"
            CategoryImageUpload.style.borderColor = "#E3E3E3"

            if (category_name.value.trim().length < 1) {
                toastr.warning('Please Enter Category Name!', 'Warning');
                category_name.focus();
                category_name.style.borderColor = "#FF0000"
                return false;
            } else if (seq_no.value.trim().length < 1) {
                toastr.warning('Please Enter Seq. No.!', 'Warning');
                seq_no.focus();
                seq_no.style.borderColor = "#FF0000"
                return false;
            } else if (flag == "A" && CategoryImageUpload.files.length == 0) {
                toastr.error("Please Select Category Image!", 'Error');
                return false;
            } else {
                var flag = document.getElementById("flag").value;
                var row_id = document.getElementById("row_id").value;

                var ImageUpdateValue = 0;
                var CategoryImageUpload = document.getElementById("CategoryImageUpload");

                if (CategoryImageUpload.files.length != 0) {
                    ImageUpdateValue = 1;
                }


                var image_src = document.getElementById("loadCategoryImage");
                var image = compress(image_src, 100, 'image/webp', 450, 400).src;
                image = image.split(",")[1];


                var data = {
                    'category_name': category_name.value,
                    'seq_no': seq_no.value,
                    'image': image,
                    'row_id': row_id,
                    'image_update_value': ImageUpdateValue,
                    'flag': flag
                }

                document.getElementById("CategoryActionBtn").disable = true;

                loaderShow()

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: base_url + 'category-action',
                    data: data,
                    dataType: "json",
                    success: function(response) {
                        loaderHide()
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


        function image_show(id, input) {

            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById("CategoryImagePreview").style.display = "block";
                    document.getElementById("loadCategoryImage").src = e.target.result;

                };
                reader.readAsDataURL(input.files[0]);

            }
        }
    </script>
@endsection
