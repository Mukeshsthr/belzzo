@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Staff";
    </script>
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Product List Table -->
        <div class="card">
            <div class="card-header p-4">
                <div class="row">
                    <div class="col-lg-6">
                        <h5 class="card-title mb-0">Staff</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        <a href="{{ config('app.url') }}admin/staff-list" class="btn btn-sm btn-primary"><i
                                class='bx bx-left'></i> Back</a>
                    </div>
                </div>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="basic-default-fullname">Staff ID</label>
                            <input type="text" class="form-control" id="Staff_ID" name="Staff_ID"
                                placeholder="Enter Staff ID" value="<?php if ($flag == 'Edit-Staff') {
                                    echo $userData->user_common_id;
                                } else {
                                    echo $staff_id;
                                } ?>" readonly>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="basic-default-fullname">Staff Name</label>
                            <input type="text" class="form-control" id="Staff_Name" name="Staff_Name"
                                placeholder="Enter Staff Name" value="<?php if ($flag == 'Edit-Staff') {
                                    echo $userData->name;
                                } ?>">
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="basic-default-fullname">Contact Number</label>
                            <input type="text" class="form-control" id="Contact_Number" name="Contact_Number"
                                placeholder="Enter Contact Number" value="<?php if ($flag == 'Edit-Staff') {
                                    echo $userData->contact_no;
                                } ?>">
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="basic-default-fullname">Email Address</label>
                            <input type="text" class="form-control" id="Email_Address" name="Email_Address"
                                placeholder="Enter Address" value="<?php if ($flag == 'Edit-Staff') {
                                    echo $userData->email;
                                } ?>">
                        </div>
                    </div>
                    <?php if($flag == "Add-Staff"){ ?>
                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="basic-default-fullname">Password</label>
                            <input type="password" class="form-control" id="Staff_Password" name="Staff_Password"
                                placeholder="Enter Password">
                        </div>
                    </div>
                    <?php } ?>

                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="basic-default-fullname">State</label>
                            <input type="text" class="form-control" id="Staff_State" name="Staff_State"
                                placeholder="Enter State" value="<?php if ($flag == 'Edit-Staff') {
                                    echo $userData->state;
                                } ?>">
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="basic-default-fullname">City</label>
                            <input type="text" class="form-control" id="Staff_City" name="Staff_City"
                                placeholder="Enter City" value="<?php if ($flag == 'Edit-Staff') {
                                    echo $userData->city;
                                } ?>">
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="basic-default-fullname">Pincode</label>
                            <input type="text" class="form-control" id="Staff_Pincode" name="Staff_Pincode"
                                placeholder="Enter Pincode" value="<?php if ($flag == 'Edit-Staff') {
                                    echo $userData->pincode;
                                } ?>">
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="basic-default-fullname">Designation</label>
                            <select name="Staff_Designation" class="select2 form-select" id="Staff_Designation">
                                <option value="" selected>-Select Designation-</option>
                                @foreach ($role_permission as $row)
                                    <option value="{{ $row->id }}" <?php if ($flag == 'Edit-Staff') {
                                        if ($userData->role_id == $row->id) {
                                            echo 'selected';
                                        }
                                    } ?>>{{ $row->role_nm }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="basic-default-fullname">Status</label>
                            <select name="Staff_Status" class="select2 form-select" id="Staff_Status">
                                <option value="1" <?php if ($flag == 'Edit-Staff') {
                                    if ($userData->active_sts == 1) {
                                        echo 'selected';
                                    }
                                } ?>>Active</option>
                                <option value="0" <?php if ($flag == 'Edit-Staff') {
                                    if ($userData->active_sts == 0) {
                                        echo 'selected';
                                    }
                                } ?>>Deactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="mb-6">
                            <label class="form-label" for="basic-default-fullname">Address</label>
                            <textarea name="Staff_Address" class="form-control" id="Staff_Address" cols="5"><?php if ($flag == 'Edit-Staff') {
                                echo $userData->address;
                            } ?></textarea>
                        </div>
                    </div>

                    <div class="col-lg-12 mt-5">
                        <input type="hidden" id="row_id" name="row_id" value="<?php if ($flag == 'Edit-Staff') {
                            echo $user_id;
                        } ?>">

                        <input type="hidden" id="UpdateFlag" name="UpdateFlag" value="<?php if ($flag == 'Edit-Staff') {
                            echo 'U';
                        } else {
                            echo 'A';
                        } ?>">
                        <button type="button" class="btn btn-primary" onclick="AddStaff()">Save</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- / Content -->

    <script>
        function AddStaff() {
            var staff_id = document.getElementById("Staff_ID");
            var staff_nm = document.getElementById("Staff_Name");
            var contact_number = document.getElementById("Contact_Number");
            var email_address = document.getElementById("Email_Address");
            var staff_password = document.getElementById("Staff_Password");

            var staff_state = document.getElementById("Staff_State");
            var staff_city = document.getElementById("Staff_City");
            var staff_pincode = document.getElementById("Staff_Pincode");


            var staff_designation = document.getElementById("Staff_Designation");
            var staff_status = document.getElementById("Staff_Status");
            var staff_address = document.getElementById("Staff_Address");


            var UpdateFlag = document.getElementById("UpdateFlag").value;

            staff_id.style.borderColor = "#E3E3E3"
            staff_nm.style.borderColor = "#E3E3E3"
            contact_number.style.borderColor = "#E3E3E3"
            email_address.style.borderColor = "#E3E3E3"


            if (UpdateFlag == "A") {
                staff_password.style.borderColor = "#E3E3E3"
            }

            staff_state.style.borderColor = "#E3E3E3"
            staff_city.style.borderColor = "#E3E3E3"
            staff_pincode.style.borderColor = "#E3E3E3"
            staff_designation.style.borderColor = "#E3E3E3"
            staff_status.style.borderColor = "#E3E3E3"
            staff_address.style.borderColor = "#E3E3E3"

            if (staff_nm.value.trim().length < 1) {
                toastr.warning('Please Enter Staff Name!', 'Warning');
                staff_nm.focus();
                staff_nm.style.borderColor = "#FF0000"
                return false;
            } else if (contact_number.value.trim().length < 1) {
                toastr.warning('Please Enter Contact No.!', 'Warning');
                contact_number.focus();
                contact_number.style.borderColor = "#FF0000"
                return false;
            } else if (email_address.value.trim().length < 1) {
                toastr.warning('Please Enter Email Address!', 'Warning');
                email_address.focus();
                email_address.style.borderColor = "#FF0000"
                return false;
            } else if (UpdateFlag == "A" && staff_password.value.trim().length < 1) {
                toastr.warning('Please Enter Password!', 'Warning');
                staff_password.focus();
                staff_password.style.borderColor = "#FF0000"
                return false;
            } else if (staff_state.value.trim().length < 1) {
                toastr.warning('Please Enter State Name!', 'Warning');
                staff_state.focus();
                staff_state.style.borderColor = "#FF0000"
                return false;
            } else if (staff_city.value.trim().length < 1) {
                toastr.warning('Please Enter City Name!', 'Warning');
                staff_city.focus();
                staff_city.style.borderColor = "#FF0000"
                return false;
            } else if (staff_pincode.value.trim().length < 1) {
                toastr.warning('Please Enter Pincode!', 'Warning');
                staff_pincode.focus();
                staff_pincode.style.borderColor = "#FF0000"
                return false;
            } else if (staff_designation.value.trim().length < 1) {
                toastr.warning('Please Select Designation!', 'Warning');
                staff_designation.focus();
                staff_designation.style.borderColor = "#FF0000"
                return false;
            } else if (staff_status.value.trim().length < 1) {
                toastr.warning('Please Select Status!', 'Warning');
                staff_status.focus();
                staff_status.style.borderColor = "#FF0000"
                return false;
            } else if (staff_address.value.trim().length < 1) {
                toastr.warning('Please Enter Address!', 'Warning');
                contactstaff_addressnumber.focus();
                staff_address.style.borderColor = "#FF0000"
                return false;
            } else {


                if (UpdateFlag == "U") {
                    staff_password = "";
                }


                var row_id = document.getElementById("row_id").value;

                var data = {
                    'staff_id': staff_id.value,
                    'staff_nm': staff_nm.value,
                    'contact_number': contact_number.value,
                    'email_address': email_address.value,
                    'staff_password': staff_password.value,
                    'staff_state': staff_state.value,
                    'staff_city': staff_city.value,
                    'staff_pincode': staff_pincode.value,
                    'staff_designation': staff_designation.value,
                    'staff_status': staff_status.value,
                    'staff_address': staff_address.value,
                    'row_id': row_id,
                    'flag': UpdateFlag
                }

                loaderShow()


                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: base_url + 'staff-action',
                    data: data,
                    dataType: "json",
                    success: function(response) {
                       loaderShow()
                        if (response.status == '1') {
                            toastr.success(response.message, 'Success');
                            setInterval(function() {
                                window.location.replace(base_url + "staff-list");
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
