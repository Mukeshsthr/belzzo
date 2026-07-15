@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Master";
    </script>


    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Product List Table -->
        <div class="card">
            <div class="card-header p-4">
                <div class="row">
                    <div class="col-lg-6">
                        <h5 class="card-title mb-0">Sub Category</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        @if (array_intersect(['Sub-Category-Add'], $Permissions_arr) || $role_nm == 'Super-Admin')
                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                data-bs-target="#ShoesSubCategory"><i class='bx bx-plus'></i> Add</button>
                        @endif
                    </div>
                </div>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <table id="shoesSubCategoryDataTable" class="table table-sm table-striped table-hover">
                    <thead class="border-top">
                        <tr>
                            <th>Sr. NO.</th>
                            <th>Category Name</th>
                            <th>Sub Category Name</th>
                            <th>Index No.</th>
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
    </div>


    <!-- Modal -->
    <div class="modal fade" id="ShoesSubCategory" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ShoesSubCategoryTitle">Add Sub Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12 mb-4">
                            <label for="nameBackdrop" class="form-label mb-2">Category</label>
                            <select name="CategoryName" class="select2 form-select" id="CategoryName">
                                <option value="" selected>-Select Category-</option>
                                @foreach ($CategoryData as $row)
                                    <option value="{{ $row->category_id }}">{{ $row->category_nm }}</option>
                                @endforeach
                            </select>
                        </div>


                        <div class="col-lg-12 mb-4">
                            <label for="nameBackdrop" class="form-label mb-2">Sub Category Name</label>
                            <input type="text" id="SubCategoryName" name="SubCategoryName" class="form-control"
                                placeholder="Enter Sub Category Name" />
                        </div>

                        <div class="col-lg-12">
                            <label for="nameBackdrop" class="form-label mb-2">Index No.</label>
                            <input type="text" id="SeqNo" name="SeqNo" class="form-control"
                                placeholder="Enter Index No." />
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <input type="hidden" id="flag" name="flag" value="A">
                    <input type="hidden" id="row_id" name="row_id">
                    <button type="button" class="btn btn-primary" id="SubCategoryActionBtn"
                        onclick="SubmitSubCategory()">Add</button>
                </div>
            </form>
        </div>
    </div>


    <script>
        function DeleteSubCategoryData(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Are you sure to delete Sub Category?",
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

                    loaderShow()

                    $.ajax({
                        type: "POST",
                        url: base_url + 'sub-category-action',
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


        function EditSubCategoryData(id) {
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
                url: base_url + 'sub-category-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    loaderHide()
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');

                        $("#ShoesSubCategory").modal('show');
                        document.getElementById("flag").value = "U";
                        document.getElementById("row_id").value = response.data.sub_category_id;

                         $('#CategoryName').val(response.data.category_id).trigger(
                            'change');
                        document.getElementById("SubCategoryName").value = response.data.sub_category_nm;
                        document.getElementById("SeqNo").value = response.data.seq_no;

                        document.getElementById("SubCategoryActionBtn").innerHTML = "Update";

                    } else {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
            return false;
        }


        function SubmitSubCategory() {
            var category_name = document.getElementById("CategoryName");
            var sub_category_name = document.getElementById("SubCategoryName");
            var seq_no = document.getElementById("SeqNo");

            category_name.style.borderColor = "#E3E3E3"
            sub_category_name.style.borderColor = "#E3E3E3"
            seq_no.style.borderColor = "#E3E3E3"

            if (category_name.value.trim().length < 1) {
                toastr.warning('Please Select Category Name!', 'Warning');
                category_name.focus();
                category_name.style.borderColor = "#FF0000"
                return false;
            } else if (sub_category_name.value.trim().length < 1) {
                toastr.warning('Please Enter Sub Category Name!', 'Warning');
                sub_category_name.focus();
                sub_category_name.style.borderColor = "#FF0000"
                return false;
            } else if (seq_no.value.trim().length < 1) {
                toastr.warning('Please Enter Seq. No.!', 'Warning');
                seq_no.focus();
                seq_no.style.borderColor = "#FF0000"
                return false;
            } else {
                var flag = document.getElementById("flag").value;
                var row_id = document.getElementById("row_id").value;


                var data = {
                    'category_name': category_name.value,
                    'sub_category_name': sub_category_name.value,
                    'seq_no': seq_no.value,
                    'row_id': row_id,
                    'flag': flag
                }

                document.getElementById("SubCategoryActionBtn").disable = true;

                loaderShow()

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: base_url + 'sub-category-action',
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
    </script>
@endsection
