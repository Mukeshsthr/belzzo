<!doctype html>

<html lang="en" class="light-style layout-wide customizer-hide" dir="ltr" data-theme="theme-default"
    data-assets-path="{{ config('app.url') }}resources/admin-assets/" data-template="vertical-menu-template"
    data-style="light">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Belzzo - Admin</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon"
        href="{{ config('app.url') }}resources/assets/images/favicon.png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="{{ config('app.url') }}resources/admin-assets/vendor/fonts/boxicons.css" />
    <link rel="stylesheet" href="{{ config('app.url') }}resources/admin-assets/vendor/fonts/fontawesome.css" />
    <link rel="stylesheet" href="{{ config('app.url') }}resources/admin-assets/vendor/fonts/flag-icons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ config('app.url') }}resources/admin-assets/vendor/css/rtl/core.css"
        class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ config('app.url') }}resources/admin-assets/vendor/css/rtl/theme-default.css"
        class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ config('app.url') }}resources/admin-assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet"
        href="{{ config('app.url') }}resources/admin-assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet"
        href="{{ config('app.url') }}resources/admin-assets/vendor/libs/typeahead-js/typeahead.css" />


    <!-- Vendor -->
    <link rel="stylesheet"
        href="{{ config('app.url') }}resources/admin-assets/vendor/libs/@form-validation/form-validation.css" />

    <!-- Page CSS -->
    <link rel="stylesheet" href="{{ config('app.url') }}resources/admin-assets/vendor/css/pages/page-auth.css" />


    <link rel="stylesheet" href="{{ config('app.url') }}resources/admin-assets/css/toastr.css" />

    <!-- Helpers -->
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/js/helpers.js"></script>

    <script src="{{ config('app.url') }}resources/admin-assets/vendor/js/template-customizer.js"></script>

    <script src="{{ config('app.url') }}resources/admin-assets/js/config.js"></script>


    <link rel="stylesheet" href="{{ config('app.url') }}resources/admin-assets/css/toastr.css" />


    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<style>
    .card-layout {
        background-color: #000000bd;
    }

    .authentication-wrapper.authentication-basic .authentication-inner:before {
        content: none;
    }

    .light-style .authentication-wrapper.authentication-basic .authentication-inner:after {
        content: none;
    }
</style>
<script>
    var base_url = "{{ config('app.url') }}admin/"
</script>

<body
    style="background-image: url('{{ config('app.url') }}resources/admin-assets/img/bg.jpg');background-size: cover;background-attachment: fixed;background-repeat: no-repeat;">

    <div class="card-layout">
        <div class="container-xxl">
            <div class="authentication-wrapper authentication-basic container-p-y">
                <div class="authentication-inner">
                    <!-- Register -->
                    <div class="card px-sm-6 px-0">
                        <div class="card-body">
                            <!-- Logo -->
                            <div class="app-brand justify-content-center">
                                <a href="index.html" class="app-brand-link gap-2">
                                    <img src="{{ config('app.url') }}resources/assets/images/logo/logo.png"
                                        style="max-width: 150px;" alt="Logo">
                                </a>
                            </div>

                            <p class="mb-6">Please sign-in to your account and start the adventure</p>

                            <form class="mb-6" action="#" method="POST">
                                <div class="mb-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="text" class="form-control" id="emailAddress" name="emailAddress"
                                        placeholder="Enter your email" autofocus />
                                </div>
                                <div class="mb-6 form-password-toggle">
                                    <label class="form-label" for="password">Password</label>
                                    <div class="input-group input-group-merge">
                                        <input type="password" id="password" class="form-control" name="password"
                                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                            aria-describedby="password" />
                                        <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                    </div>
                                </div>
                                <div class="mb-5">
                                    <div class="d-flex justify-content-between mt-3">
                                        <div class="form-check mb-0 ms-2">
                                            <input class="form-check-input" type="checkbox" id="remember-me" />
                                            <label class="form-check-label" for="remember-me"> Remember Me </label>
                                        </div>

                                    </div>
                                </div>
                                <div class="mb-6">
                                    <a class="btn btn-primary d-grid w-100" href="javascript:void(0);"
                                        onclick="submitLoginActivity()">Login</a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <input type="hidden" id="token" name="token">
                    <!-- /Register -->
                </div>
            </div>
        </div>
    </div>

    <!-- / Content -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->

    <script src="{{ config('app.url') }}resources/admin-assets/vendor/libs/jquery/jquery.js"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/libs/popper/popper.js"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/js/bootstrap.js"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js">
    </script>
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/libs/hammer/hammer.js"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/libs/i18n/i18n.js"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/libs/typeahead-js/typeahead.js"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/js/menu.js"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/libs/@form-validation/popular.js"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/libs/@form-validation/bootstrap5.js"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/libs/@form-validation/auto-focus.js"></script>

    <!-- Main JS -->
    <script src="{{ config('app.url') }}resources/admin-assets/js/main.js"></script>




    <!-- Page JS -->
    <script src="{{ config('app.url') }}resources/admin-assets/js/pages-auth.js"></script>

    <script src="{{ config('app.url') }}resources/admin-assets/js/toastr.js"></script>
    <script>
        makeid(30)

        function submitLoginActivity() {
            var email = document.getElementById("emailAddress");
            var password = document.getElementById("password");

            email.style.borderColor = "#E3E3E3"
            password.style.borderColor = "#E3E3E3"

            if (email.value.trim().length < 1) {
                toastr.warning('Please Enter Username!', 'Warning');
                email.focus();
                email.style.borderColor = "#FF0000"
                return false;
            } else if (password.value.trim().length < 1) {
                toastr.warning('Please Enter Password!', 'Warning');
                password.focus();
                password.style.borderColor = "#FF0000"
                return false;
            } else {
                var token = document.getElementById("token").value;
                var data = {
                    'email': email.value,
                    'password': password.value,
                    'token': token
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
                        console.log(response);
                        if (response.status == '1') {
                            toastr.success(response.message, 'Success');

                            setTimeout(function() {
                                window.location.replace(base_url + "home");
                            }, 500);
                        } else {
                            document.getElementById("emailAddress").value = "";
                            document.getElementById("password").value = "";

                            toastr.error(response.message, 'Error');
                        }
                    }
                });
            }

            return false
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
</body>

</html>
