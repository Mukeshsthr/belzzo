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

    {{-- Favicon (Optional but recommended) --}}
@endsection

@extends('include.layout')
@section('content')
    <div class="page-content bg-light">

        <!--banner-->
        <div class="contact-bnr bg-light" style="background-color: #FDFEFF!important;">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="contact-info style-1 text-start text-white">
                            <h2 class="title wow fadeInUp" data-wow-delay="0.1s">DISCOVER US</h2>
                            <p class="text wow fadeInUp" data-wow-delay="0.2s"><span class="text-decoration-underline"><a
                                        href="#">Belzzo is here to help you;</a></span> <br> Our experts are available
                                to answer any questions you might have. We’ve got the answers.</p>
                            <div class="contact-bottom wow fadeInUp" data-wow-delay="0.3s">
                                <div class="contact-left">
                                    <h3>Call Us</h3>
                                    <ul>
                                        <li>{{ $SiteSettings->contact_1 ?? '9909777951' }}</li>
                                        @if($SiteSettings && $SiteSettings->contact_2)
                                        <li>{{ $SiteSettings->contact_2 }}</li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="contact-area1 style-1 m-r20 m-md-r0 wow fadeInUp" data-wow-delay="0.5s">
                            <form id="contactInquiryForm" method="POST" novalidate>
                                @csrf
                                <label class="form-label">Your Name</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="ci_name" name="name" placeholder="Enter your name">
                                </div>
                                <small class="text-danger field-error d-block mb-2" id="error-name"></small>

                                <label class="form-label">Email Address</label>
                                <div class="input-group">
                                    <input type="email" class="form-control" id="ci_email" name="email" placeholder="Enter your email">
                                </div>
                                <small class="text-danger field-error d-block mb-2" id="error-email"></small>

                                <label class="form-label">Phone Number</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="ci_phone" name="phone" placeholder="Enter your phone number">
                                </div>
                                <small class="text-danger field-error d-block mb-2" id="error-phone"></small>

                                <label class="form-label">Message</label>
                                <div class="input-group m-b10">
                                    <textarea name="message" id="ci_message" rows="4" class="form-control" placeholder="Write your message here..."></textarea>
                                </div>
                                <small class="text-danger field-error d-block mb-3" id="error-message"></small>

                                <div>
                                    <button type="submit" id="contactSubmitBtn" class="btn w-100 btn-white btnhover">SUBMIT</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="content-inner-2 pt-0">
            <div class="map-iframe map">
                <!--<iframe-->
                <!--    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d227748.3825624477!2d75.65046970649679!3d26.88544791796718!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396c4adf4c57e281%3A0xce1c63a0cf22e09!2sJaipur%2C+Rajasthan!5e0!3m2!1sen!2sin!4v1500819483219"-->
                <!--    style="border:0; width:100%; min-height:100%; margin-bottom: -8px;" allowfullscreen></iframe>-->
                
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d58723.16057546541!2d72.49067547697798!3d23.08986361346136!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e83fd67ba8325%3A0x1f216cbadc1f6b09!2sRudram%20Skyvue!5e0!3m2!1sen!2sin!4v1761998055665!5m2!1sen!2sin" width="100%" height="450" style="border:0; display:block;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>

		

    </div>

    <!-- Features Section -->
    @include('components.features-section')

@endsection

@push('scripts')
<script>
$(document).ready(function () {

    $('#contactInquiryForm').on('submit', function (e) {
        e.preventDefault();

        // Clear previous errors
        $('.field-error').text('');

        var formData = {
            name    : $('#ci_name').val().trim(),
            email   : $('#ci_email').val().trim(),
            phone   : $('#ci_phone').val().trim(),
            message : $('#ci_message').val().trim(),
        };

        var $btn = $('#contactSubmitBtn');
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status"></span> Sending...');

        $.ajax({
            url  : '{{ route("contact.submit") }}',
            type : 'POST',
            data : formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (res) {
                if (res.status === 1) {
                    Swal.fire({
                        icon             : 'success',
                        title            : 'Message Sent!',
                        text             : res.message,
                        confirmButtonColor: '#ff5c9f',
                        confirmButtonText : 'Done'
                    });
                    $('#contactInquiryForm')[0].reset();
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    $.each(errors, function (field, messages) {
                        $('#error-' + field).text(messages[0]);
                    });
                } else {
                    Swal.fire({
                        icon             : 'error',
                        title            : 'Oops!',
                        text             : 'Something went wrong. Please try again.',
                        confirmButtonColor: '#ff5c9f',
                    });
                }
            },
            complete: function () {
                $btn.prop('disabled', false).html('SUBMIT');
            }
        });
    });

});
</script>
@endpush

