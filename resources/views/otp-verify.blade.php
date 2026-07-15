@extends('include.layout')
@section('content')
    <style>
        .otp-text {
            text-align: center;
            font-size: 15px;
            margin-top: 15px;
            color: #555;
        }

        #timer {
            font-weight: 600;
            color: #dc3545;
            margin: 0 4px;
        }

        #resendBtn {
            display: none;
            margin-left: 6px;
            font-weight: 600;
            color: #0d6efd;
            text-decoration: none;
            cursor: pointer;
        }

        #resendBtn:hover {
            text-decoration: underline;
        }
    </style>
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
                        <h2 class="text-secondary text-center">Otp Verification</h2>
                        <p class="text-center m-b30">Please verify the OTP to complete your registration.</p>
                        <!--<h4 style="text-align: center" id="otpText">{{ $otp }}</h4>-->
                        <form>
                            <div class="m-b25">
                                <label class="label-title">OTP</label>
                                <input name="otp" id="otp" required="" class="form-control"
                                    placeholder="Enter Enter OTP" type="text" onkeypress="return isNumber(event);"
                                    maxlength="4">
                            </div>

                            <h5 class="otp-text">
                                If you did not receive the OTP, you can request a new one in
                                <span id="timer">60s</span>
                                <a href="javascript:void(0);" id="resendBtn" onclick="resendOtp()">Resend OTP</a>
                            </h5>


                            <div class="text-center">
                                <a href="javascript:void(0);" class="btn btn-secondary btnhover text-uppercase me-2"
                                    onclick="VerifyOtp()">Verify Now</a>
                            </div>

                            <input type="hidden" id="user_id" name="user_id" value="{{ $user_id }}">
                        </form>
                    </div>
                </div>
            </div>

        </section>
    </div>

    <script>
        
        function VerifyOtp() {
            var otp = document.getElementById("otp");
            var user_id = document.getElementById("user_id");

            otp.style.borderColor = "#E3E3E3"

            if (otp.value.trim().length < 1) {
                Swal.fire({ icon: 'warning', title: 'Oops!', text: 'Please Enter OTP!', confirmButtonColor: '#ff5c9f' });
                otp.focus();
                otp.style.borderColor = "#FF0000"
            } else {
                var data = {
                    'otp': otp.value,
                    'user_id': user_id.value
                }

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: base_url + 'otp-verify-action',
                    data: data,
                    dataType: "json",
                    success: function(response) {
                        if (response.status == '1') {
                            Swal.fire({ icon: 'success', title: 'Verified!', text: response.message, confirmButtonColor: '#ff5c9f', timer: 1500, showConfirmButton: false }).then(function() {
                                window.location.replace(base_url + "login");
                            });
                        } else {
                            Swal.fire({ icon: 'error', title: 'Error!', text: response.message, confirmButtonColor: '#ff5c9f' });
                        }
                    }
                });
            }

        }
    </script>
@endsection
