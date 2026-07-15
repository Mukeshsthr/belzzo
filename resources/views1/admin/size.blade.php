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
                        <h5 class="card-title mb-0">Size</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                            data-bs-target="#SizeAdd"><i class='bx bx-plus'></i> Add</button>
                    </div>
                </div>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <table id="SizeMasterDataTable" class="table table-sm table-striped table-hover">
                    <thead class="border-top">
                        <tr>
                            <th>Sr. NO.</th>
                            <th>Size</th>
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
    <div class="modal fade" id="SizeAdd" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="SizeAddTitle">Add Size</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12 mb-4">
                            <label for="nameBackdrop" class="form-label mb-2">Size</label>
                            <input type="text" id="ShoesSize" name="ShoesSize" class="form-control"
                                placeholder="Enter Size" />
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
                    <button type="button" class="btn btn-primary" onclick="SubmitSizeData()"
                        id="SizeActionbtn">Add</button>
                </div>
            </form>
        </div>
    </div>


    <script>
        function DeleteSizeData(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Are you sure to delete Size?",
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
                        url: base_url + 'size-action',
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


        function EditSizeData(id) {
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
                url: base_url + 'size-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    loaderHide()
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');

                        $("#SizeAdd").modal('show');
                        document.getElementById("flag").value = "U";
                        document.getElementById("row_id").value = response.data.size_id;

                        document.getElementById("ShoesSize").value = response.data.size;
                        document.getElementById("SeqNo").value = response.data.seq_no;

                        document.getElementById("SizeActionbtn").innerHTML = "Update";

                    } else {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
            return false;
        }


        function SubmitSizeData() {
            var shoes_size = document.getElementById("ShoesSize");
            var seq_no = document.getElementById("SeqNo");

            shoes_size.style.borderColor = "#E3E3E3"
            seq_no.style.borderColor = "#E3E3E3"

            if (shoes_size.value.trim().length < 1) {
                toastr.warning('Please Enter Shoes Size!', 'Warning');
                shoes_size.focus();
                shoes_size.style.borderColor = "#FF0000"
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
                    'shoes_size': shoes_size.value,
                    'seq_no': seq_no.value,
                    'row_id': row_id,
                    'flag': flag
                }

                document.getElementById("SizeActionbtn").disable = true;

                loaderShow()

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: base_url + 'size-action',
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
