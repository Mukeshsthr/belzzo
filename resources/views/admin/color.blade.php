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
                        <h5 class="card-title mb-0">Color</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        @if (array_intersect(['Color-Add'], $Permissions_arr) || $role_nm == 'Super-Admin')
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                            data-bs-target="#ShoesColorModal"><i class='bx bx-plus'></i> Add</button>
                            @endif
                    </div>
                </div>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <table id="ColorMasterDataTable" class="table table-sm table-striped table-hover">
                    <thead class="border-top">
                        <tr>
                            <th>Sr. NO.</th>
                            <th>Color Name</th>
                            <th>Color Code</th>
                            <th>Color</th>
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



    <!-- Modal -->
    <div class="modal fade" id="ShoesColorModal" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ShoesColorModalTitle">Add Color</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12 mb-4">
                            <label for="nameBackdrop" class="form-label mb-2">Color Name</label>
                            <input type="text" id="colorName" name="colorName" class="form-control"
                                placeholder="Enter Color Name" />
                        </div>

                        <div class="col-lg-12 mb-4">
                            <label for="nameBackdrop" class="form-label mb-2">Color</label>
                            <input type="color" id="colorPicker" name="colorPicker" class="form-control"
                                style="height: 45px;" />
                        </div>

                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Selected HEX Code</label>
                                <input type="text" id="hexCodeOutput" name="hexCodeOutput" class="form-control" readonly>
                            </div>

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
                    <button type="button" class="btn btn-primary" onclick="SubmitColorData()"
                        id="ColorActionBtn">Add</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function DeleteColorData(id) {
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
                        'flag': "D",
                        'id': id
                    }

                    loaderShow()


                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        type: "POST",
                        url: base_url + 'color-action',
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


        function EditColorData(id) {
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
                url: base_url + 'color-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    loaderHide()
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');

                        $("#ShoesColorModal").modal('show');
                        document.getElementById("flag").value = "U";
                        document.getElementById("row_id").value = response.data.color_id;

                        document.getElementById("colorName").value = response.data.color_nm;
                        document.getElementById("colorPicker").value = response.data.color_cd;
                        document.getElementById("hexCodeOutput").value = response.data.color_cd;
                        document.getElementById("SeqNo").value = response.data.seq_no;

                        document.getElementById("ColorActionBtn").innerHTML = "Update";

                    } else {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
            return false;
        }


        function SubmitColorData() {
            var color_name = document.getElementById("colorName");
            var hex_code = document.getElementById("hexCodeOutput");
            var seq_no = document.getElementById("SeqNo");

            color_name.style.borderColor = "#E3E3E3"
            seq_no.style.borderColor = "#E3E3E3"

            if (color_name.value.trim().length < 1) {
                toastr.warning('Please Enter Color Name!', 'Warning');
                color_name.focus();
                color_name.style.borderColor = "#FF0000"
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
                    'color_name': color_name.value,
                    'hex_code': hex_code.value,
                    'seq_no': seq_no.value,
                    'row_id': row_id,
                    'flag': flag
                }

                document.getElementById("ColorActionBtn").disable = true;


                loaderShow()

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: base_url + 'color-action',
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



        const colorInput = document.getElementById("colorPicker");
        const output = document.getElementById("hexCodeOutput");

        colorInput.addEventListener("input", function() {
            output.value = this.value; // this.value contains the HEX code
        });

        // Initialize with default value
        output.value = colorInput.value;
    </script>
@endsection
