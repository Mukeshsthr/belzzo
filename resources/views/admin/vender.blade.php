@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Vender";
    </script>


    <style>
        #AddVender {
            display: none;
        }
    </style>
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Product List Table -->
        <div class="card" id="ListOfVender">
            <div class="card-header p-4">
                <div class="row">
                    <div class="col-lg-6">
                        <h5 class="card-title mb-0">Vender</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        <button type="button" class="btn btn-sm btn-primary" onclick="AddVender()"><i
                                class='bx bx-plus'></i> Add</button>
                    </div>
                </div>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <table id="VenderListDataTable" class="table table-sm table-striped table-hover">
                    <thead class="border-top">
                        <tr>
                            <th>Sr. NO.</th>
                            <th>Vendor Name</th>
                            <th>Mobile Number</th>
                            <th>Address</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>


        <div class="card" id="AddVender">
            <div class="card-header">
                <div class="row">
                    <div class="col-lg-6">
                        <h5 class="card-title mb-0">Add Vender</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        <button type="button" class="btn btn-sm btn-primary" onclick="backtoList()"><i
                                class='fa fa-long-arrow-left'></i>&nbsp; Back</button>
                    </div>
                </div>
            </div>
            <div class="card-body table-responsive">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="VendorName">Vendor Name <span class="bg-red"><b>*</b></span>
                            </label>
                            <input type="text" class="form-control" id="VendorName" name="VendorName"
                                placeholder="Enter Vendor Name">
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="ContactPersonName">Contact Person Name</label>
                            <input type="text" class="form-control" id="ContactPersonName" name="ContactPersonName"
                                placeholder="Enter Contact Person Name">
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="MobileNumber">Mobile Number <span
                                    class="bg-red"><b>*</b></span></label>
                            <input type="text" class="form-control" id="MobileNumber" name="MobileNumber"
                                placeholder="Enter Mobile Number">
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="AlternatePhoneLandline">Alternate Phone / Landline</label>
                            <input type="text" class="form-control" id="AlternatePhoneLandline"
                                name="AlternatePhoneLandline" placeholder="Enter Alternate Phone / Landline">
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="EmailAddress">Email Address <span
                                    class="bg-red"><b>*</b></span></label>
                            <input type="text" class="form-control" id="EmailAddress" name="EmailAddress"
                                placeholder="Enter Email Address">
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="GstNumber">GST Number <span
                                    class="bg-red"><b>*</b></span></label>
                            <input type="text" class="form-control" id="GstNumber" name="GstNumber"
                                placeholder="Enter GST Number">
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="PanNumber">PAN Number <span
                                    class="bg-red"><b>*</b></span></label>
                            <input type="text" class="form-control" id="PanNumber" name="PanNumber"
                                placeholder="Enter PAN Number">
                        </div>
                    </div>


                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="Country">Country <span class="bg-red"><b>*</b></span></label>
                            <input type="text" class="form-control" id="Country" name="Country"
                                placeholder="Enter Country">
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="State">State <span class="bg-red"><b>*</b></span></label>
                            <input type="text" class="form-control" id="State" name="State"
                                placeholder="Enter State">
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="City">City <span class="bg-red"><b>*</b></span></label>
                            <input type="text" class="form-control" id="City" name="City"
                                placeholder="Enter City">
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="Status">Status <span class="bg-red"><b>*</b></span></label>
                            <select name="Status" class="form-control" id="Status">
                                <option value="1">Active</option>
                                <option value="0">Deactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="mb-6">
                            <label class="form-label" for="Address">Address <span class="bg-red"><b>*</b></span></label>
                            <textarea name="Address" class="form-control" id="Address" rows="5"></textarea>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <input type="hidden" id="row_id" name="row_id">
                        <input type="hidden" id="flag" name="flag" value="A">
                        <button type="button" class="btn btn-primary" onclick="SubmitVenderData()"
                            id="VenderActionBtn">Add</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- / Content -->
    </div>


    <script>
        function DeleteVenderData(vender_id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Are you sure to delete Vender?",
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
                        'id': vender_id
                    }

                    loaderShow()


                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        type: "POST",
                        url: base_url + 'vender-action',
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


        function EditVenderData(vender_id) {
            var data = {
                'id': vender_id,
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
                url: base_url + 'vender-action',
                data: data,
                dataType: "json",
                success: function(response) {
                   loaderHide()
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');

                        AddVender();
                        document.getElementById("flag").value = "U";
                        document.getElementById("row_id").value = response.data.vender_id;


                        document.getElementById("VendorName").value = response.data.vender_nm;
                        document.getElementById("ContactPersonName").value = response.data.contact_person_name;
                        document.getElementById("MobileNumber").value = response.data.mobile_number;
                        document.getElementById("AlternatePhoneLandline").value = response.data.alternate_phone;
                        document.getElementById("EmailAddress").value = response.data.email_address;
                        document.getElementById("GstNumber").value = response.data.gst_number;
                        document.getElementById("PanNumber").value = response.data.pan_number;
                        document.getElementById("Country").value = response.data.country;
                        document.getElementById("State").value = response.data.state;
                        document.getElementById("City").value = response.data.city;
                        document.getElementById("Status").value = response.data.status;
                        document.getElementById("Address").value = response.data.address;


                        document.getElementById("VenderActionBtn").innerHTML = "Update";

                    } else {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
            return false;
        }


        function SubmitVenderData() {
            var vendor_nm = document.getElementById("VendorName");
            var contact_person_Name = document.getElementById("ContactPersonName");
            var mobile_number = document.getElementById("MobileNumber");
            var alternate_phone_landline = document.getElementById("AlternatePhoneLandline");
            var email_address = document.getElementById("EmailAddress");
            var gst_number = document.getElementById("GstNumber");
            var pan_number = document.getElementById("PanNumber");
            var country = document.getElementById("Country");
            var state = document.getElementById("State");
            var city = document.getElementById("City");
            var status = document.getElementById("Status");
            var address = document.getElementById("Address");



            vendor_nm.style.borderColor = "#E3E3E3"
            contact_person_Name.style.borderColor = "#E3E3E3"
            mobile_number.style.borderColor = "#E3E3E3"
            alternate_phone_landline.style.borderColor = "#E3E3E3"
            email_address.style.borderColor = "#E3E3E3"
            gst_number.style.borderColor = "#E3E3E3"
            pan_number.style.borderColor = "#E3E3E3"
            country.style.borderColor = "#E3E3E3"
            state.style.borderColor = "#E3E3E3"
            city.style.borderColor = "#E3E3E3"
            status.style.borderColor = "#E3E3E3"
            address.style.borderColor = "#E3E3E3"

            if (vendor_nm.value.trim().length < 1) {
                toastr.warning('Please Enter Vender Name!', 'Warning');
                vendor_nm.focus();
                vendor_nm.style.borderColor = "#FF0000"
                return false;
            } else if (mobile_number.value.trim().length < 1) {
                toastr.warning('Please Enter Contact No.!', 'Warning');
                mobile_number.focus();
                mobile_number.style.borderColor = "#FF0000"
                return false;
            } else if (email_address.value.trim().length < 1) {
                toastr.warning('Please Enter Email Address!', 'Warning');
                email_address.focus();
                email_address.style.borderColor = "#FF0000"
                return false;
            } else if (gst_number.value.trim().length < 1) {
                toastr.warning('Please Enter GST No.!', 'Warning');
                gst_number.focus();
                gst_number.style.borderColor = "#FF0000"
                return false;
            } else if (pan_number.value.trim().length < 1) {
                toastr.warning('Please Enter Pan No.!', 'Warning');
                pan_number.focus();
                pan_number.style.borderColor = "#FF0000"
                return false;
            } else if (country.value.trim().length < 1) {
                toastr.warning('Please Enter Country Name!', 'Warning');
                country.focus();
                country.style.borderColor = "#FF0000"
                return false;
            } else if (state.value.trim().length < 1) {
                toastr.warning('Please Enter State Name!', 'Warning');
                state.focus();
                state.style.borderColor = "#FF0000"
                return false;
            } else if (city.value.trim().length < 1) {
                toastr.warning('Please Enter City Name!', 'Warning');
                city.focus();
                city.style.borderColor = "#FF0000"
                return false;
            } else if (status.value.trim().length < 1) {
                toastr.warning('Please Select Status!', 'Warning');
                status.focus();
                status.style.borderColor = "#FF0000"
                return false;
            } else if (address.value.trim().length < 1) {
                toastr.warning('Please Enter Address!', 'Warning');
                address.focus();
                address.style.borderColor = "#FF0000"
                return false;
            } else {
                var flag = document.getElementById("flag").value;
                var row_id = document.getElementById("row_id").value;

                var data = {
                    'vendor_nm': vendor_nm.value,
                    'contact_person_Name': contact_person_Name.value,
                    'mobile_number': mobile_number.value,
                    'alternate_phone_landline': alternate_phone_landline.value,
                    'email_address': email_address.value,
                    'gst_number': gst_number.value,
                    'pan_number': pan_number.value,
                    'country': country.value,
                    'state': state.value,
                    'city': city.value,
                    'status': status.value,
                    'address': address.value,
                    'row_id': row_id,
                    'flag': flag,
                }

                document.getElementById("VenderActionBtn").disabled = true;

                loaderShow()

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: base_url + 'vender-action',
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



        function AddVender() {
            document.getElementById("AddVender").style.display = "block";
            document.getElementById("ListOfVender").style.display = "none";
        }

        function backtoList() {
            document.getElementById("AddVender").style.display = "none";
            document.getElementById("ListOfVender").style.display = "block";
        }
    </script>
@endsection
