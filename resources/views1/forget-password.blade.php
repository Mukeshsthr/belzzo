@section('meta')
    <meta name="description" content="{{ $PageSeo->meta_description??'' }}">
    <meta name="keywords" content="{{ $PageSeo->meta_keyword??'' }}">

    {{-- Basic SEO Meta Tags --}}
    <meta name="author" content="{{ config('app.name') }}">
    <meta name="robots" content="index, follow">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Canonical URL --}}
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph (Facebook, LinkedIn, WhatsApp, etc.) --}}
    <meta property="og:title" content="{{ $PageSeo->meta_title??'' }}">
    <meta property="og:description" content="{{ $PageSeo->meta_description??'' }}">
    <meta property="og:type" content="product">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ config('app.name') }}">

    {{-- Twitter Card Tags --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $PageSeo->meta_title??'' }}">
    <meta name="twitter:description" content="{{ $PageSeo->meta_description??'' }}">
    <meta name="twitter:site" content="@yourbrand"> {{-- Replace with your Twitter handle --}}
    <meta name="twitter:creator" content="@yourbrand"> {{-- Optional --}}

    {{-- Favicon (Optional but recommended) --}}
@endsection

@extends('include.layout')
@section('content')
<div class="page-content" style="background:#FDFEFF;">
    <section class="px-3">
        <div class="row">
            <div class="col-xxl-12 col-xl-12 col-lg-12 end-side-content justify-content-center">

                {{-- ===================== STEP 1: Mobile Screen ===================== --}}
                <div class="login-area" id="step-email">
                    <h2 class="text-secondary text-center">Forgot Password</h2>
                    <p class="text-center m-b25">Enter your registered mobile number to reset your password.</p>
                    <form id="form-email" onsubmit="return false;">
                        <div class="m-b30">
                            <label class="label-title">Mobile Number</label>
                            <input id="fp-mobile" name="mobile" required class="form-control" placeholder="10-digit Mobile Number" type="tel" maxlength="10" inputmode="numeric">
                        </div>
                        <div id="email-error" class="alert alert-danger d-none mb-3"></div>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ config('app.url') }}login" class="btn btn-outline-secondary btnhover text-uppercase">Back</a>
                            <button type="button" id="btn-send-otp" class="btn btn-secondary btnhover text-uppercase">
                                <span class="btn-text">Submit</span>
                                <span class="btn-spinner spinner-border spinner-border-sm d-none" role="status"></span>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- ===================== STEP 2: OTP Verify Screen ===================== --}}
                <div class="login-area d-none" id="step-otp">
                    <h2 class="text-secondary text-center">Verify OTP</h2>
                    <p class="text-center m-b25">Enter the 6-digit OTP sent to your mobile number.</p>
                    <form id="form-otp" onsubmit="return false;">
                        <div class="m-b20">
                            <label class="label-title d-block text-center mb-3">Enter OTP</label>
                            <div class="d-flex gap-2 justify-content-center" id="otp-inputs">
                                <input type="text" maxlength="1" class="form-control otp-digit text-center fw-bold fs-4" style="width:52px;height:58px;" inputmode="numeric">
                                <input type="text" maxlength="1" class="form-control otp-digit text-center fw-bold fs-4" style="width:52px;height:58px;" inputmode="numeric">
                                <input type="text" maxlength="1" class="form-control otp-digit text-center fw-bold fs-4" style="width:52px;height:58px;" inputmode="numeric">
                                <input type="text" maxlength="1" class="form-control otp-digit text-center fw-bold fs-4" style="width:52px;height:58px;" inputmode="numeric">
                                <input type="text" maxlength="1" class="form-control otp-digit text-center fw-bold fs-4" style="width:52px;height:58px;" inputmode="numeric">
                                <input type="text" maxlength="1" class="form-control otp-digit text-center fw-bold fs-4" style="width:52px;height:58px;" inputmode="numeric">
                            </div>
                        </div>
                        <div id="otp-error" class="alert alert-danger d-none mb-3"></div>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <button type="button" id="btn-resend-otp" class="btn btn-link text-secondary p-0">Resend OTP</button>
                            <button type="button" id="btn-verify-otp" class="btn btn-secondary btnhover text-uppercase">
                                <span class="btn-text">Verify OTP</span>
                                <span class="btn-spinner spinner-border spinner-border-sm d-none" role="status"></span>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- ===================== STEP 3: Reset Password Screen ===================== --}}
                <div class="login-area d-none" id="step-reset">
                    <h2 class="text-secondary text-center">Reset Password</h2>
                    <p class="text-center m-b25">Almost done — enter your new password and you're all set.</p>
                    <form id="form-reset" onsubmit="return false;">
                        <div class="m-b30">
                            <label class="label-title">New Password</label>
                            <div class="secure-input">
                                <input type="password" id="fp-password" name="password" class="form-control dz-password" placeholder="New Password">
                                <div class="show-pass">
                                    <i class="eye-open fa-regular fa-eye"></i>
                                </div>
                            </div>
                        </div>
                        <div class="m-b30">
                            <label class="label-title">Confirm Password</label>
                            <div class="secure-input">
                                <input type="password" id="fp-confirm-password" name="confirm_password" class="form-control dz-password" placeholder="Confirm Password">
                                <div class="show-pass">
                                    <i class="eye-open fa-regular fa-eye"></i>
                                </div>
                            </div>
                        </div>
                        <div id="reset-error" class="alert alert-danger d-none mb-3"></div>
                        <div class="text-center">
                            <button type="button" id="btn-reset-password" class="btn btn-secondary btnhover text-uppercase">
                                <span class="btn-text">Reset Password</span>
                                <span class="btn-spinner spinner-border spinner-border-sm d-none" role="status"></span>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- ===================== STEP 4: Success Screen ===================== --}}
                <div class="login-area d-none text-center" id="step-success">
                    <div class="mb-4">
                        <div style="width:80px;height:80px;background:#d4edda;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#28a745" viewBox="0 0 16 16">
                                <path d="M13.485 1.431a1.473 1.473 0 0 1 2.104 2.062l-7.84 9.801a1.473 1.473 0 0 1-2.12.04L.431 8.138a1.473 1.473 0 0 1 2.084-2.083l4.111 4.112 6.86-8.736z"/>
                            </svg>
                        </div>
                    </div>
                    <h2 class="text-secondary text-center">Password Reset!</h2>
                    <p class="text-center m-b25">Your password has been reset successfully.<br>Redirecting to login in <span id="redirect-countdown">3</span> seconds…</p>
                    <a href="{{ config('app.url') }}login" class="btn btn-secondary btnhover text-uppercase">Go to Login</a>
                </div>

            </div>
        </div>
    </section>
</div>

<script>
(function () {
    'use strict';

    var csrfToken = '{{ csrf_token() }}';

    // ---- Helpers ----
    function showStep(id) {
        ['step-email','step-otp','step-reset','step-success'].forEach(function(s){
            document.getElementById(s).classList.add('d-none');
        });
        document.getElementById(id).classList.remove('d-none');
    }

    function setLoading(btn, loading) {
        btn.querySelector('.btn-text').classList.toggle('d-none', loading);
        btn.querySelector('.btn-spinner').classList.toggle('d-none', !loading);
        btn.disabled = loading;
    }

    function showError(elId, msg) {
        var el = document.getElementById(elId);
        el.textContent = msg;
        el.classList.remove('d-none');
    }

    function hideError(elId) {
        document.getElementById(elId).classList.add('d-none');
    }

    function getOtpValue() {
        return Array.from(document.querySelectorAll('.otp-digit')).map(function(i){ return i.value; }).join('');
    }

    // ---- OTP digit auto-advance / paste ----
    var otpDigits = document.querySelectorAll('.otp-digit');
    otpDigits.forEach(function(input, idx) {
        input.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '').slice(-1);
            if (this.value && idx < otpDigits.length - 1) otpDigits[idx + 1].focus();
        });
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && !this.value && idx > 0) otpDigits[idx - 1].focus();
        });
        input.addEventListener('paste', function(e) {
            e.preventDefault();
            var pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g,'').slice(0,6);
            otpDigits.forEach(function(inp, i){ inp.value = pasted[i] || ''; });
            if (pasted.length > 0) otpDigits[Math.min(pasted.length, otpDigits.length) - 1].focus();
        });
    });

    // ---- STEP 1: Send OTP ----
    document.getElementById('btn-send-otp').addEventListener('click', function() {
        var btn    = this;
        var mobile = document.getElementById('fp-mobile').value.trim();
        hideError('email-error');

        if (!mobile || !/^[6-9][0-9]{9}$/.test(mobile)) {
            showError('email-error', 'Please enter a valid 10-digit mobile number.');
            return;
        }

        setLoading(btn, true);
        fetch('{{ route("forgot.password.send.otp") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ mobile: mobile })
        })
        .then(function(r){ return r.json(); })
        .then(function(res) {
            setLoading(btn, false);
            if (res.status === 1) {
                showStep('step-otp');
                otpDigits[0].focus();
            } else {
                showError('email-error', res.message || 'Something went wrong.');
            }
        })
        .catch(function() {
            setLoading(btn, false);
            showError('email-error', 'Network error. Please try again.');
        });
    });

    // ---- Allow pressing Enter on mobile field ----
    document.getElementById('fp-mobile').addEventListener('keydown', function(e){
        if (e.key === 'Enter') document.getElementById('btn-send-otp').click();
    });

    // ---- Allow only digits in mobile field ----
    document.getElementById('fp-mobile').addEventListener('input', function(){
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
    });

    // ---- STEP 2: Verify OTP ----
    document.getElementById('btn-verify-otp').addEventListener('click', function() {
        var btn = this;
        var otp = getOtpValue();
        hideError('otp-error');

        if (otp.length !== 6) { showError('otp-error', 'Please enter the complete 6-digit OTP.'); return; }

        setLoading(btn, true);
        fetch('{{ route("forgot.password.verify.otp") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ otp: otp })
        })
        .then(function(r){ return r.json(); })
        .then(function(res) {
            setLoading(btn, false);
            if (res.status === 1) {
                showStep('step-reset');
                document.getElementById('fp-password').focus();
            } else {
                showError('otp-error', res.message || 'Invalid OTP.');
                otpDigits.forEach(function(i){ i.value = ''; });
                otpDigits[0].focus();
            }
        })
        .catch(function() {
            setLoading(btn, false);
            showError('otp-error', 'Network error. Please try again.');
        });
    });

    // ---- STEP 2: Resend OTP ----
    document.getElementById('btn-resend-otp').addEventListener('click', function() {
        var mobile = document.getElementById('fp-mobile').value.trim();
        hideError('otp-error');
        if (!mobile) { showStep('step-email'); return; }

        var btn = this;
        btn.disabled = true;
        btn.textContent = 'Sending…';

        fetch('{{ route("forgot.password.send.otp") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ mobile: mobile })
        })
        .then(function(r){ return r.json(); })
        .then(function(res) {
            btn.disabled = false;
            btn.textContent = 'Resend OTP';
            otpDigits.forEach(function(i){ i.value = ''; });
            otpDigits[0].focus();
            if (res.status !== 1) showError('otp-error', res.message || 'Failed to resend OTP.');
        })
        .catch(function() {
            btn.disabled = false;
            btn.textContent = 'Resend OTP';
            showError('otp-error', 'Network error. Please try again.');
        });
    });

    // ---- STEP 3: Reset Password ----
    document.getElementById('btn-reset-password').addEventListener('click', function() {
        var btn      = this;
        var password = document.getElementById('fp-password').value;
        var confirm  = document.getElementById('fp-confirm-password').value;
        hideError('reset-error');

        if (!password || password.length < 6) { showError('reset-error', 'Password must be at least 6 characters.'); return; }
        if (password !== confirm) { showError('reset-error', 'Passwords do not match.'); return; }

        setLoading(btn, true);
        fetch('{{ route("forgot.password.reset") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ password: password, confirm_password: confirm })
        })
        .then(function(r){ return r.json(); })
        .then(function(res) {
            setLoading(btn, false);
            if (res.status === 1) {
                showStep('step-success');
                var count = 3;
                var cd = document.getElementById('redirect-countdown');
                var timer = setInterval(function(){
                    count--;
                    if (cd) cd.textContent = count;
                    if (count <= 0) {
                        clearInterval(timer);
                        window.location.href = '{{ config("app.url") }}login';
                    }
                }, 1000);
            } else {
                showError('reset-error', res.message || 'Something went wrong.');
            }
        })
        .catch(function() {
            setLoading(btn, false);
            showError('reset-error', 'Network error. Please try again.');
        });
    });

})();
</script>
@endsection