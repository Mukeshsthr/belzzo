@extends('./include.layout')
@section('content')
    <script>
        Page_id = "Dashboard-Profile";
    </script>

    @include('include.dashboard-theme')

    <input type="hidden" id="userId" name="userId" value="{{ $userId }}">

    <div class="page-content belzzo-dash-shell">
        <div class="container belzzo-dash-container">
            <div class="belzzo-dash-hero">
                <div>
                    <span class="belzzo-dash-kicker">Account Studio</span>
                    <h1 class="belzzo-dash-title">Profile <em>Settings</em></h1>
                    <p class="belzzo-dash-subtitle">Update your personal details and keep your account information polished.
                    </p>
                </div>

                <div class="belzzo-dash-panel belzzo-dash-metric">
                    <div class="belzzo-dash-eyebrow">Current Profile</div>
                    <div class="belzzo-dash-big">{{ $UserData->name }}</div>
                    <p class="belzzo-dash-subtitle mb-0">{{ $UserData->email }}</p>
                </div>
            </div>

            <div class="belzzo-dash-grid">
                <aside>
                    @include('include.dashboard-profile')
                </aside>

                <section>
                    <div class="belzzo-dash-head">
                        <h2 class="belzzo-dash-section-title">Account Profile</h2>
                    </div>

                    <div class="belzzo-dash-form">
                        <div class="profile-edit mb-4 d-flex align-items-center gap-4 flex-wrap">
                            <div class="avatar-upload d-flex align-items-center">
                                <div class="position-relative">
                                    <div class="avatar-preview thumb">
                                        <div id="imagePreview"
                                            style="width:110px;height:110px;border-radius:28px;background-size:cover;background-position:center;background-image:url({{ config('app.url') }}resources/assets/images/user.png);">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="clearfix">
                                <h2 class="title mb-0">{{ $UserData->name }}</h2>
                                <span class="text text-primary">{{ $UserData->email }}</span>
                            </div>
                        </div>

                        <form action="#" class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="label-title">Full Name</label>
                                    <input name="FullName" id="FullName" placeholder="Enter Your Full Name"
                                        class="form-control" value="{{ $UserData->name }}">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="label-title">Email Address</label>
                                    <input type="email" id="EmailAddress" name="EmailAddress"
                                        placeholder="Enter Email Address" class="form-control"
                                        value="{{ $UserData->email }}">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="label-title">Phone</label>
                                    <input type="email" name="PhoneNo" id="PhoneNo" placeholder="Enter Phone No."
                                        class="form-control" value="{{ $UserData->contact_no }}">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="label-title">State</label>
                                    <input type="text" name="StateName" id="StateName" placeholder="Enter State"
                                        class="form-control" value="{{ $UserData->state }}">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="label-title">City</label>
                                    <input type="text" name="CityName" id="CityName" placeholder="Enter City"
                                        class="form-control" value="{{ $UserData->city }}">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="label-title">Pincode</label>
                                    <input type="text" name="Pincode" id="Pincode" placeholder="Enter Pincode"
                                        class="form-control" value="{{ $UserData->pincode }}">
                                </div>
                            </div>
                            <div class="col-12">
                                <hr>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="label-title">New Password</label>
                                    <input type="password" name="NewPassword" id="NewPassword"
                                        placeholder="Enter New Password" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="label-title">Confirm New Password</label>
                                    <input type="password" name="ConfirmNewPassword" id="ConfirmNewPassword"
                                        placeholder="Confirm Your New Password" class="form-control">
                                </div>
                            </div>
                        </form>

                        <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
                            <button class="btn" type="button" onclick="UpdateProfileData()">Update Profile</button>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <script>
        function UpdateProfileData() {
            var full_name = document.getElementById("FullName");
            var email_address = document.getElementById("EmailAddress");
            var phone_no = document.getElementById("PhoneNo");
            var state_name = document.getElementById("StateName");
            var city_name = document.getElementById("CityName");
            var pincode = document.getElementById("Pincode");
            var new_password = document.getElementById("NewPassword");
            var confirm_new_password = document.getElementById("ConfirmNewPassword");

            full_name.style.borderColor = "#E3E3E3";
            email_address.style.borderColor = "#E3E3E3";
            phone_no.style.borderColor = "#E3E3E3";
            state_name.style.borderColor = "#E3E3E3";
            city_name.style.borderColor = "#E3E3E3";
            pincode.style.borderColor = "#E3E3E3";

            if (full_name.value.trim().length < 1) {
                showToast('Please Enter Your Full Name!', 'warning');
                full_name.focus();
                full_name.style.borderColor = "#FF0000";
            } else if (email_address.value.trim().length < 1) {
                showToast('Please Enter Email!', 'warning');
                email_address.focus();
                email_address.style.borderColor = "#FF0000";
            } else if (phone_no.value.trim().length < 1) {
                showToast('Please Enter Contact No.!', 'warning');
                phone_no.focus();
                phone_no.style.borderColor = "#FF0000";
            } else if (state_name.value.trim().length < 1) {
                showToast('Please Enter State Name!', 'warning');
                state_name.focus();
                state_name.style.borderColor = "#FF0000";
            } else if (city_name.value.trim().length < 1) {
                showToast('Please Enter City Name!', 'warning');
                city_name.focus();
                city_name.style.borderColor = "#FF0000";
            } else if (pincode.value.trim().length < 1) {
                showToast('Please Enter Pincode!', 'warning');
                pincode.focus();
                pincode.style.borderColor = "#FF0000";
            } else {
                if (new_password.value != null) {
                    if (new_password.value != confirm_new_password.value) {
                        showToast('Password Not Match!', 'warning');
                    }

                    var userId = document.getElementById("userId").value;

                    var data = {
                        'full_name': full_name.value,
                        'email_address': email_address.value,
                        'phone_no': phone_no.value,
                        'new_password': new_password.value,
                        'state_name': state_name.value,
                        'city_name': city_name.value,
                        'pincode': pincode.value,
                        'user_id': userId,
                        'confirm_new_password': confirm_new_password.value,
                    };
                    LoaderShow();

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        type: "POST",
                        url: base_url + 'profile-action',
                        data: data,
                        dataType: "json",
                        success: function(response) {
                            LoaderHide();
                            if (response.status == '1') {
                                showToast(response.message, 'success');

                                setTimeout(() => {
                                    location.reload();
                                }, 1500);
                            } else {
                                showToast(response.message, 'error');
                            }
                        }
                    });
                }
            }
        }
    </script>
@endsection
