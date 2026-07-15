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
                        <h5 class="card-title mb-0">Market Place</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        @if (array_intersect(['Market-Place-Add'], $Permissions_arr) || $role_nm == 'Super-Admin')
                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#MarketPlaceModal"><i class='bx bx-plus'></i> Add</button>
                        @endif
                    </div>
                </div>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <table id="MarketPlaceModalDataTable" class="table table-sm table-striped table-hover">
                    <thead class="border-top">
                        <tr>
                            <th>Sr. NO.</th>
                            <th>Place Name</th>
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
    <div class="modal fade" id="MarketPlaceModal" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="MarketPlaceModalTitle">Add Market Place</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <label for="nameBackdrop" class="form-label mb-2">Place Name</label>
                            <input type="text" id="PlaceName" name="PlaceName" class="form-control"
                                placeholder="Enter Place Name" />
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <input type="hidden" id="flag" name="flag" value="A">
                    <input type="hidden" id="row_id" name="row_id">
                    <button type="button" class="btn btn-primary" onclick="SubmitMarketPlaceData()" id="MarketPlaceActionBtn">Add</button>
                </div>
            </form>
        </div>
    </div>


    <script>
        function DeleteMarketPlaceData(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Are you sure to delete Market Place?",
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
                        url: base_url + 'market-place-action',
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


        function EditMarketPlaceData(id) {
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
                url: base_url + 'market-place-action',
                data: data,
                dataType: "json",
                success: function(response) {
                   loaderHide()
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');

                        $("#MarketPlaceModal").modal('show');
                        document.getElementById("flag").value = "U";
                        document.getElementById("row_id").value = response.data.market_place_id;

                        document.getElementById("PlaceName").value = response.data.place_nm;

                        document.getElementById("MarketPlaceActionBtn").innerHTML = "Update";

                    } else {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
            return false;
        }


        function SubmitMarketPlaceData() {
            var place_name = document.getElementById("PlaceName");

            place_name.style.borderColor = "#E3E3E3"

            if (place_name.value.trim().length < 1) {
                toastr.warning('Please Enter Market Place Name!', 'Warning');
                place_name.focus();
                place_name.style.borderColor = "#FF0000"
                return false;
            } else {
                var flag = document.getElementById("flag").value;
                var row_id = document.getElementById("row_id").value;

                var data = {
                    'place_name': place_name.value,
                    'row_id': row_id,
                    'flag': flag
                }

                document.getElementById("MarketPlaceActionBtn").disable = true;


                loaderShow()

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: base_url + 'market-place-action',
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
