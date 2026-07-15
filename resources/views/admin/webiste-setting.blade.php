@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Website-Setting";
    </script>
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Product List Table -->
        <div class="card">
            <div class="card-header p-4">
                <h5 class="card-title mb-0">Website Setting</h5>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-6">
                            <label class="form-label" for="WebsiteTitle">Website Title</label>
                            <input type="text" class="form-control" id="WebsiteTitle" name="WebsiteTitle"
                                placeholder="Enter Website Title" value="{{ $settingData->website_title }}">
                        </div>
                    </div>


                    <div class="col-lg-6">
                        <div class="mb-6">
                            <label class="form-label" for="Contact_1">Contact 1</label>
                            <input type="text" class="form-control" id="Contact_1" name="Contact_1" placeholder="Enter Contact 1" value="{{ $settingData->contact_1 }}">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-6">
                            <label class="form-label" for="Contact_2">Contact 2</label>
                            <input type="text" class="form-control" id="Contact_2" name="Contact_2" placeholder="Enter Contact 2" value="{{ $settingData->contact_2 }}">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-6">
                            <label class="form-label" for="Email_1">Email 1</label>
                            <input type="text" class="form-control" id="Email_1" name="Email_1"
                                placeholder="Enter Email 1" value="{{ $settingData->email_1 }}">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-6">
                            <label class="form-label" for="Email_2">Email 2</label>
                            <input type="text" class="form-control" id="Email_2" name="Email_2"
                                placeholder="Enter Email 2" value="{{ $settingData->email_2 }}">
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="mb-6">
                            <label class="form-label" for="Address">Address</label>
                            <textarea class="form-control" id="Address" name="Address" rows="5">{{ $settingData->address }}</textarea>
                        </div>
                    </div>

                    <div class="col-lg-12 mb-2">
                        <hr>
                        <h6 class="fw-bold mb-3" style="color:#6c757d;letter-spacing:1px;">INVOICE / COMPANY DETAILS</h6>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-6">
                            <label class="form-label" for="Invoice_Company_Name">Company Name (Invoice)</label>
                            <input type="text" class="form-control" id="Invoice_Company_Name" name="Invoice_Company_Name"
                                placeholder="e.g. Belzzo Footwear" value="{{ $settingData->invoice_company_name }}">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-6">
                            <label class="form-label" for="Invoice_Phone">Company Phone (Invoice)</label>
                            <input type="text" class="form-control" id="Invoice_Phone" name="Invoice_Phone"
                                placeholder="e.g. +91 9876543210" value="{{ $settingData->invoice_phone }}">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-6">
                            <label class="form-label" for="Invoice_Email">Company Email (Invoice)</label>
                            <input type="text" class="form-control" id="Invoice_Email" name="Invoice_Email"
                                placeholder="e.g. info@belzzo.com" value="{{ $settingData->invoice_email }}">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-6">
                            <label class="form-label" for="Invoice_Domain">Website / Domain (Invoice)</label>
                            <input type="text" class="form-control" id="Invoice_Domain" name="Invoice_Domain"
                                placeholder="e.g. www.belzzo.com" value="{{ $settingData->invoice_domain }}">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-6">
                            <label class="form-label" for="Invoice_Customer_Care">Customer Care No. (Invoice)</label>
                            <input type="text" class="form-control" id="Invoice_Customer_Care" name="Invoice_Customer_Care"
                                placeholder="e.g. 1800-XXX-XXXX" value="{{ $settingData->invoice_customer_care }}">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-6">
                            <label class="form-label" for="Return_Policy_Days">Return Policy Days</label>
                            <input type="number" min="1" max="365" class="form-control" id="Return_Policy_Days"
                                name="Return_Policy_Days" placeholder="e.g. 7"
                                value="{{ $settingData->return_policy_days ?? 7 }}">
                            <small class="text-muted">Return button will show only for this many days after delivery date.</small>
                        </div>
                    </div>
					
					<div class="col-lg-6">
                        <div class="mb-6">
                            <label class="form-label" for="Partial_COD_Amount">Partial COD Amount</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="Partial_COD_Amount"
                                name="Partial_COD_Amount" placeholder="e.g. 500.00"
                                value="{{ $settingData->partial_cod_amount ?? '' }}">
                            <small class="text-muted">Partial payment amount for Cash on Delivery orders.</small>
                        </div>
                    </div>

                    <div class="col-lg-12 mb-2">
                        <hr>
                        <h6 class="fw-bold mb-3" style="color:#6c757d;letter-spacing:1px;">SOCIAL MEDIA LINKS</h6>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-6">
                            <label class="form-label" for="Facebook_Link"><i class="fab fa-facebook-f me-1" style="color:#1877f2;"></i> Facebook URL</label>
                            <input type="url" class="form-control" id="Facebook_Link" name="Facebook_Link"
                                placeholder="https://facebook.com/yourpage" value="{{ $settingData->facebook_link }}">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-6">
                            <label class="form-label" for="Instagram_Link"><i class="fab fa-instagram me-1" style="color:#e1306c;"></i> Instagram URL</label>
                            <input type="url" class="form-control" id="Instagram_Link" name="Instagram_Link"
                                placeholder="https://instagram.com/yourhandle" value="{{ $settingData->instagram_link }}">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-6">
                            <label class="form-label" for="Youtube_Link"><i class="fab fa-youtube me-1" style="color:#ff0000;"></i> YouTube URL</label>
                            <input type="url" class="form-control" id="Youtube_Link" name="Youtube_Link"
                                placeholder="https://youtube.com/yourchannel" value="{{ $settingData->youtube_link }}">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-6">
                            <label class="form-label" for="Linkedin_Link"><i class="fab fa-linkedin-in me-1" style="color:#0a66c2;"></i> LinkedIn URL</label>
                            <input type="url" class="form-control" id="Linkedin_Link" name="Linkedin_Link"
                                placeholder="https://linkedin.com/company/yourcompany" value="{{ $settingData->linkedin_link }}">
                        </div>
                    </div>

                    <div class="col-lg-12 mb-2"><hr></div>

                    <style>
                        .image-box {
                            display: block;
                            border-radius: 8px;
                            padding: 11px;
                            border: 3px solid #d9d9d9;
                        }
                    </style>

                    @if ($settingData->header_logo)
                        <style>
                            #HeaderLogoPreviewArea {
                                display: block;
                            }
                        </style>
                    @else
                        <style>
                            #HeaderLogoPreviewArea {
                                display: none;
                            }
                        </style>
                    @endif

                    <div class="col-lg-6 mb-3">
                        <div class="mb-6">
                            <label class="form-label" for="Header_Logo">Header Logo</label>
                            <input type="file" class="form-control" id="Header_Logo" name="Header_Logo"
                                onchange="image_show(0,this, 'LogoHeaderPreview','HeaderLogoPreviewArea')">
                        </div>

                        <div class="image-box" id="HeaderLogoPreviewArea">
                            <img id="LogoHeaderPreview"
                                src="{{ config('app.url') }}resources/assets/upload/logo_img/{{ $settingData->header_logo }}"
                                alt="Logo" style="max-width: 100%;">
                        </div>
                    </div>

                    @if ($settingData->footer_logo)
                        <style>
                            #LogoFooterPreviewArea {
                                display: block;
                            }
                        </style>
                    @else
                        <style>
                            #LogoFooterPreviewArea {
                                display: none;
                            }
                        </style>
                    @endif
                    <div class="col-lg-6 mb-3">
                        <div class="mb-6">
                            <label class="form-label" for="Footer_Logo">Footer Logo</label>
                            <input type="file" class="form-control" id="Footer_Logo" name="Footer_Logo"
                                onchange="image_show(0,this, 'LogoFooterPreview','LogoFooterPreviewArea')">
                        </div>

                        <div class="image-box" id="LogoFooterPreviewArea">
                            <img id="LogoFooterPreview"
                                src="{{ config('app.url') }}resources/assets/upload/logo_img/{{ $settingData->footer_logo }}"
                                alt="" style="max-width: 100%;">
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <button type="button" class="btn btn-primary" onclick="UpdateSettingData()">Update</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- / Content -->



    <script>
        function image_show(id, input, img_id, img_area_id) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById(img_id).src = e.target.result;
                    document.getElementById(img_area_id).style.display = "block";
                };
                reader.readAsDataURL(input.files[0]);
            }
        }


        function UpdateSettingData() {
            var website_title = document.getElementById("WebsiteTitle").value;
            var contact_1 = document.getElementById("Contact_1").value;
            var contact_2 = document.getElementById("Contact_2").value;
            var email_1 = document.getElementById("Email_1").value;
            var email_2 = document.getElementById("Email_2").value;
            var address = document.getElementById("Address").value;
            var facebook_link = document.getElementById("Facebook_Link").value;
            var instagram_link = document.getElementById("Instagram_Link").value;
            var youtube_link = document.getElementById("Youtube_Link").value;
            var linkedin_link = document.getElementById("Linkedin_Link").value;
            var invoice_company_name = document.getElementById("Invoice_Company_Name").value;
            var invoice_phone = document.getElementById("Invoice_Phone").value;
            var invoice_email = document.getElementById("Invoice_Email").value;
            var invoice_domain = document.getElementById("Invoice_Domain").value;
            var invoice_customer_care = document.getElementById("Invoice_Customer_Care").value;
            var return_policy_days = document.getElementById("Return_Policy_Days").value;
			var partial_cod_amount = document.getElementById("Partial_COD_Amount").value;
            var header_logo = document.getElementById("Header_Logo");
            var footer_logo = document.getElementById("Footer_Logo");

            var header_img_value = 0;
            if (header_logo.files.length != 0) {
                header_img_value = 1;
            }

            var footer_img_value = 0;
            if (footer_logo.files.length != 0) {
                footer_img_value = 1;
            }

            var image_src1 = document.getElementById("LogoHeaderPreview");
            var header_logo_img = compress(image_src1, 100, 'image/webp', 300, 100).src;
            header_logo_img = header_logo_img.split(",")[1];


            var image_src2 = document.getElementById("LogoFooterPreview");
            var footer_logo_img = compress(image_src2, 100, 'image/webp', 300, 100).src;
            footer_logo_img = footer_logo_img.split(",")[1];


            var data = {
                'website_title': website_title,
                'contact_1': contact_1,
                'contact_2': contact_2,
                'email_1': email_1,
                'email_2': email_2,
                'address': address,
                'facebook_link': facebook_link,
                'instagram_link': instagram_link,
                'youtube_link': youtube_link,
                'linkedin_link': linkedin_link,
                'invoice_company_name': invoice_company_name,
                'invoice_phone': invoice_phone,
                'invoice_email': invoice_email,
                'invoice_domain': invoice_domain,
                'invoice_customer_care': invoice_customer_care,
                'return_policy_days': return_policy_days,
				'partial_cod_amount': partial_cod_amount,
                'header_logo': header_logo_img,
                'footer_logo': footer_logo_img,
                'header_img_value': header_img_value,
                'footer_img_value': footer_img_value,
                'flag': "U"
            }

            loaderShow();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + "setting-action",
                data: data,
                dataType: "json",
                success: function(response) {
                    loaderHide();
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');

                        setInterval(function() {
                            location.reload();
                        }, 500);
                    } else if (response.status == '0') {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
        }
    </script>
@endsection
