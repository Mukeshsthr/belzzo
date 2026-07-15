@section('meta')
    <meta name="description" content="{{ $PageSeo->meta_description }}">
    <meta name="keywords" content="{{ $PageSeo->meta_keyword }}">

    {{-- Basic SEO Meta Tags --}}
    <meta name="author" content="{{ config('app.name') }}">
    <meta name="robots" content="index, follow">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Canonical URL --}}
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph (Facebook, LinkedIn, WhatsApp, etc.) --}}
    <meta property="og:title" content="{{ $PageSeo->meta_title }}">
    <meta property="og:description" content="{{ $PageSeo->meta_description }}">
    <meta property="og:type" content="product">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ config('app.name') }}">

    {{-- Twitter Card Tags --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $PageSeo->meta_title }}">
    <meta name="twitter:description" content="{{ $PageSeo->meta_description }}">
    <meta name="twitter:site" content="@yourbrand"> {{-- Replace with your Twitter handle --}}
    <meta name="twitter:creator" content="@yourbrand"> {{-- Optional --}}

@endsection

@extends('./include/layout')
@section('content')
    <div class="page-content" style="background:#FDFEFF;">
        <section class="px-3">
            <div class="row align-center-center">
                <!-- <div class="col-xxl-6 col-xl-6 col-lg-6 start-side-content">
                                          <div class="registration-media">
                                           <img src="images/kid-footwear/footwear-4.jpeg" alt="/">
                                          </div>
                                         </div> -->
                <div class="col-xxl-12 col-xl-12 col-lg-12 end-side-content">
                    <div class="login-area">
                        <h2 class="text-secondary text-center">Registration Now</h2>
                        <p class="text-center m-b30">Welcome please registration to your account</p>
                        <form id="registrationForm">
    <div class="m-b25">
        <label class="label-title">Full Name</label>
        <input name="FullName" id="FullName" class="form-control" placeholder="Enter Full Name" type="text">
        <small id="errorFullName" class="error-text text-danger"></small>
    </div>

    <div class="m-b25">
        <label class="label-title">Email Address</label>
        <input name="EmailAddress" id="EmailAddress" class="form-control" placeholder="Enter Email Address" type="email">
        <small id="errorEmail" class="error-text text-danger"></small>
    </div>

    <div class="m-b25">
        <label class="label-title">Contact No.</label>
        <input name="ContactNo" id="ContactNo" class="form-control" placeholder="Enter Contact No." type="text"
            onkeypress="return isNumber(event);" maxlength="10">
        <small id="errorContact" class="error-text text-danger"></small>
    </div>

    <div class="m-b25">
        <label class="label-title">State</label>
        <input name="State" id="State" class="form-control" placeholder="Enter State" type="text">
        <small id="errorState" class="error-text text-danger"></small>
    </div>

    <div class="m-b25">
        <label class="label-title">City</label>
        <input name="City" id="City" class="form-control" placeholder="Enter City" type="text">
        <small id="errorCity" class="error-text text-danger"></small>
    </div>

    <div class="m-b25">
        <label class="label-title">Area</label>
        <input name="Area" id="Area" class="form-control" placeholder="Enter Area" type="text">
        <small id="errorArea" class="error-text text-danger"></small>
    </div>

    <div class="m-b25">
        <label class="label-title">Pin Code</label>
        <input name="PinCode" id="PinCode" class="form-control" placeholder="Enter Pin Code" type="text"
            onkeypress="return isNumber(event);" maxlength="6">
        <small id="errorPincode" class="error-text text-danger"></small>
    </div>

    <div class="m-b40">
        <label class="label-title">Password</label>
        <div class="secure-input">
            <input type="password" name="Password" id="Password" class="form-control dz-password" placeholder="Password">
            <div class="show-pass">
                <i class="eye-open fa-regular fa-eye"></i>
            </div>
        </div>
        <small id="errorPassword" class="error-text text-danger"></small>
    </div>

    <div class="text-center">
        <a href="javascript:void(0);" class="btn btn-secondary btnhover text-uppercase me-2" onclick="Registration()">Register</a>
        <a href="{{ config('app.url') }}login" class="btn btn-outline-secondary btnhover text-uppercase">Sign In</a>
    </div>
</form>

                    </div>
                </div>
            </div>

        </section>
    </div>


    <script>
        // function Registration() {
        //     var FullName = document.getElementById("FullName");
        //     var EmailAddress = document.getElementById("EmailAddress");
        //     var ContactNo = document.getElementById("ContactNo");
        //     var State = document.getElementById("State");
        //     var City = document.getElementById("City");
        //     var Area = document.getElementById("Area");
        //     var Pincode = document.getElementById("PinCode");
        //     var Password = document.getElementById("Password");

        //     FullName.style.borderColor = "#E3E3E3"
        //     EmailAddress.style.borderColor = "#E3E3E3"
        //     ContactNo.style.borderColor = "#E3E3E3"
        //     State.style.borderColor = "#E3E3E3"
        //     City.style.borderColor = "#E3E3E3"
        //     Area.style.borderColor = "#E3E3E3"
        //     Pincode.style.borderColor = "#E3E3E3"
        //     Password.style.borderColor = "#E3E3E3"

        //     if (FullName.value.trim().length < 1) {
        //         alert("Please Enter Your Full Name!")
        //         FullName.focus();
        //         FullName.style.borderColor = "#FF0000"
        //     } else if (EmailAddress.value.trim().length < 1) {
        //         alert("Please Enter Your Email Address!")
        //         EmailAddress.focus();
        //         EmailAddress.style.borderColor = "#FF0000"
        //     } else if (ContactNo.value.trim().length < 1) {
        //         alert("Please Enter Contact No.!")
        //         ContactNo.focus();
        //         ContactNo.style.borderColor = "#FF0000"
        //     } else if (State.value.trim().length < 1) {
        //         alert("Please Enter State!")
        //         State.focus();
        //         State.style.borderColor = "#FF0000"
        //     } else if (City.value.trim().length < 1) {
        //         alert("Please Enter City!")
        //         City.focus();
        //         City.style.borderColor = "#FF0000"
        //     } else if (Area.value.trim().length < 1) {
        //         alert("Please Enter Area!")
        //         Area.focus();
        //         Area.style.borderColor = "#FF0000"
        //     } else if (Pincode.value.trim().length < 1) {
        //         alert("Please Enter PinCode!")
        //         Pincode.focus();
        //         Pincode.style.borderColor = "#FF0000"
        //     } else if (Password.value.trim().length < 1) {
        //         alert("Please Enter Password!")
        //         Password.focus();
        //         Password.style.borderColor = "#FF0000"
        //     } else {
        //         var data = {
        //             'fullname': FullName.value,
        //             'emailaddress': EmailAddress.value,
        //             'contactNo': ContactNo.value,
        //             'state': State.value,
        //             'city': City.value,
        //             'area': Area.value,
        //             'pincode': Pincode.value,
        //             'password': Password.value,
        //         }


        //         $.ajaxSetup({
        //             headers: {
        //                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //             }
        //         });


        //         $.ajax({
        //             type: "POST",
        //             url: base_url + 'register-action',
        //             data: data,
        //             dataType: "json",
        //             success: function(response) {
        //                 if (response.status == '1') {
        //                     var data = response.data;
        //                     alert(response.message);

        //                     const encodedUserId = btoa(data.user_id.toString());
        //                     const encodedLogin = btoa(data.current_login);

        //                     setTimeout(function() {
        //                         window.location.replace(base_url + "otp-verify/" + encodedUserId + "/" +
        //                             encodedLogin);
        //                     }, 500);
        //                 } else {
        //                     alert(response.message)
        //                 }
        //             }
        //         });
        //     }

        // }


        function Registration() {
    var FullName = document.getElementById("FullName");
    var EmailAddress = document.getElementById("EmailAddress");
    var ContactNo = document.getElementById("ContactNo");
    var State = document.getElementById("State");
    var City = document.getElementById("City");
    var Area = document.getElementById("Area");
    var Pincode = document.getElementById("PinCode");
    var Password = document.getElementById("Password");

    // Reset all error messages and borders
    document.querySelectorAll('.error-text').forEach(e => e.innerText = '');
    [FullName, EmailAddress, ContactNo, State, City, Area, Pincode, Password].forEach(el => el.style.borderColor = '#E3E3E3');

    // Regex patterns
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const phonePattern = /^[6-9]\d{9}$/;
    const pinPattern = /^[1-9][0-9]{5}$/;

    let valid = true;

    if (FullName.value.trim() === '') {
        document.getElementById("errorFullName").innerText = "Please enter your full name.";
        FullName.style.borderColor = "#FF0000";
        valid = false;
    }
    if (EmailAddress.value.trim() === '') {
        document.getElementById("errorEmail").innerText = "Please enter your email address.";
        EmailAddress.style.borderColor = "#FF0000";
        valid = false;
    } else if (!emailPattern.test(EmailAddress.value.trim())) {
        document.getElementById("errorEmail").innerText = "Please enter a valid email address.";
        EmailAddress.style.borderColor = "#FF0000";
        valid = false;
    }
    if (ContactNo.value.trim() === '') {
        document.getElementById("errorContact").innerText = "Please enter contact number.";
        ContactNo.style.borderColor = "#FF0000";
        valid = false;
    } else if (!phonePattern.test(ContactNo.value.trim())) {
        document.getElementById("errorContact").innerText = "Please enter a valid 10-digit mobile number.";
        ContactNo.style.borderColor = "#FF0000";
        valid = false;
    }
    if (State.value.trim() === '') {
        document.getElementById("errorState").innerText = "Please enter your state.";
        State.style.borderColor = "#FF0000";
        valid = false;
    }
    if (City.value.trim() === '') {
        document.getElementById("errorCity").innerText = "Please enter your city.";
        City.style.borderColor = "#FF0000";
        valid = false;
    }
    if (Area.value.trim() === '') {
        document.getElementById("errorArea").innerText = "Please enter your area.";
        Area.style.borderColor = "#FF0000";
        valid = false;
    }
    if (Pincode.value.trim() === '') {
        document.getElementById("errorPincode").innerText = "Please enter pincode.";
        Pincode.style.borderColor = "#FF0000";
        valid = false;
    } else if (!pinPattern.test(Pincode.value.trim())) {
        document.getElementById("errorPincode").innerText = "Please enter a valid 6-digit pincode.";
        Pincode.style.borderColor = "#FF0000";
        valid = false;
    }
    if (Password.value.trim().length < 6) {
        document.getElementById("errorPassword").innerText = "Password must be at least 6 characters long.";
        Password.style.borderColor = "#FF0000";
        valid = false;
    }

    if (!valid) return false; // stop submission if invalid

    // Prepare AJAX data
    var data = {
        'fullname': FullName.value.trim(),
        'emailaddress': EmailAddress.value.trim(),
        'contactNo': ContactNo.value.trim(),
        'state': State.value.trim(),
        'city': City.value.trim(),
        'area': Area.value.trim(),
        'pincode': Pincode.value.trim(),
        'password': Password.value.trim(),
    };

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({
        type: "POST",
        url: base_url + 'register-action',
        data: data,
        dataType: "json",
        success: function(response) {
            if (response.status == '1') {
                var data = response.data;
                Swal.fire({ icon: 'success', title: 'Registered!', text: response.message, confirmButtonColor: '#ff5c9f', timer: 1500, showConfirmButton: false }).then(function() {
                    const encodedUserId = btoa(data.user_id.toString());
                    const encodedLogin = btoa(data.current_login);
                    window.location.replace(base_url + "otp-verify/" + encodedUserId + "/" + encodedLogin);
                });
            } else {
                document.getElementById("errorEmail").innerText = response.message;
                EmailAddress.style.borderColor = "#FF0000";
            }
        }
    });
}

// Allow only numbers in inputs
function isNumber(evt) {
    var charCode = evt.which ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) return false;
    return true;
}

    </script>
@endsection
