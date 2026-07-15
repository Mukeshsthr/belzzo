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
            <div class="row">
                <div class="col-xxl-12 col-xl-12 col-lg-12 end-side-content justify-content-center">
                    <div class="login-area">
                        <h2 class="text-secondary text-center">Login</h2>
                        <p class="text-center m-b25">Welcome please login to your account</p>

                        <h5 style="text-align:center;" id="LoginSuccessMsg"></h5>

                        <form>
                            <div class="m-b30">
                                <label class="label-title">Email Address Or Contact No.</label>
                                <input name="emailContact" id="emailContact" required="" class="form-control"
                                    placeholder="Email or Contact No." type="text">
                            </div>
                            <div class="m-b15">
                                <label class="label-title">Password</label>
                                <div class="secure-input ">
                                    <input type="password" name="password" id="password" class="form-control dz-password"
                                        placeholder="Password">
                                    <div class="show-pass">
                                        <i class="eye-open fa-regular fa-eye"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="form-row d-flex justify-content-between m-b30">
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="form-check-input" id="basic_checkbox_1">
                                        <label class="form-check-label" for="basic_checkbox_1">Remember Me</label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <a class="text-primary" href="{{ config('app.url') }}forget-password">Forgot
                                        Password</a>
                                </div>
                            </div>
                            <div class="text-center">
                                <a href="javascript:void(0);"
                                    class="btn btn-secondary btnhover text-uppercase me-2 sign-btn"
                                    onclick="LoginActivity()">Sign In</a>
                                <a href="{{ config('app.url') }}registration"
                                    class="btn btn-outline-secondary btnhover text-uppercase">Register</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>


    <script>
        function LoginActivity() {
            var emailContact = document.getElementById("emailContact");
            var password = document.getElementById("password");

            emailContact.style.borderColor = "#E3E3E3"
            password.style.borderColor = "#E3E3E3"

            if (emailContact.value.trim().length < 1) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops!',
                    text: 'Please Enter Email Or Contact No.!',
                    confirmButtonColor: '#ff5c9f'
                });
                emailContact.focus();
                emailContact.style.borderColor = "#FF0000"
            } else if (password.value.trim().length < 1) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops!',
                    text: 'Please Enter Password!',
                    confirmButtonColor: '#ff5c9f'
                });
                password.focus();
                password.style.borderColor = "#FF0000"
            } else {
                var data = {
                    'email_contact': emailContact.value,
                    'password': password.value,
                }

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: base_url + 'login-action',
                    data: data,
                    dataType: "json",
                    success: function(response) {
                        if (response.status == '1') {
                            document.getElementById("LoginSuccessMsg").innerHTML = response.message;
                            document.getElementById("LoginSuccessMsg").style.color = "green";

                            setInterval(function() {
                                window.location.replace(base_url + "home");
                            }, 1000);

                      
                        } else {
                            document.getElementById("emailContact").value = "";
                            document.getElementById("password").value = "";

                            document.getElementById("LoginSuccessMsg").innerHTML = response.message;
                            document.getElementById("LoginSuccessMsg").style.color = "red";

                        }
                    }
                });
            }
        }



        ////////////////////Make Token
        function makeid(length) {
            var result = '';
            var characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            var charactersLength = characters.length;
            for (var i = 0; i < length; i++) {
                result += characters.charAt(Math.floor(Math.random() * charactersLength));
            }

            document.getElementById("token").value = result;
        }
    </script>
@endsection
