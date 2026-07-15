@extends('include.layout')
@section('content')
    <script>
        Page_id = "Dashboard-Return-Request-Detail";
    </script>

    @include('include.dashboard-theme')

    <style>
        #ReplaceReasonActionScreen {
            display: none;
        }

        .delete-image-btn {
            top: -12px !important;
            border-radius: 42px !important;
            font-size: 23px !important;
            padding: 3px 11px !important;
        }

        .refund-review-card {
            border: 1px solid #ececec;
            border-radius: 10px;
            padding: 14px;
            background: #fafafa;
        }

        .refund-header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
    </style>

    <input type="hidden" id="order_id" name="order_id" value="{{ $OrderData->order_id }}">

    <div class="page-content belzzo-dash-shell">
        <div class="container belzzo-dash-container">
            <div class="belzzo-dash-hero">
                <div>
                    <span class="belzzo-dash-kicker">Aftercare</span>
                    <h1 class="belzzo-dash-title">Return <em>Details</em></h1>
                    <p class="belzzo-dash-subtitle">Upload proof, choose a request type, and submit in the same premium
                        dashboard flow.</p>
                </div>

                <div class="belzzo-dash-panel belzzo-dash-metric">
                    <div class="belzzo-dash-eyebrow">Order Number</div>
                    <div class="belzzo-dash-big">#{{ $OrderData->order_no }}</div>
                </div>
            </div>

            <div class="belzzo-dash-grid">
                <aside>
                    @include('include.dashboard-profile')
                </aside>
                <section>
                    <div class="row">
                        @foreach ($OrderproductData as $row)
                            <div class="col-sm-6 mb-3">
                                <div class="belzzo-dash-product-card">
                                    <h6 class="mb-3">Product Code -: {{ $row->product_cd }}</h6>
                                    <a href="{{ config('app.url') }}product-details/{{ $row->slug }}"
                                        class="order-cancel-box">
                                        <div class="cancel-media">
                                            <img src="{{ asset('resources/assets/upload/product_thumbnail_img/' . $row->product_thumbnail_img) }}"
                                                alt="Product Image">
                                        </div>
                                        <div class="order-cancel-content">
                                            <h5 class="title mb-1">{{ $row->product_nm }}</h5>
                                            <p class="mb-1">Quantity: <strong
                                                    class="text-black">{{ $row->qty }}</strong></p>
                                            <h6 class="mb-1">Color -: {{ $row->color_nm }} | Size -: {{ $row->size }}
                                            </h6>
                                            <h6 class="mb-0">&#8377; {{ $row->product_price }}</h6>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @php
                        $isCodOrder = in_array(
                            strtolower(trim((string) $OrderData->payment_mode)),
                            ['cod', 'cash on delivery', 'cash on delevery'],
                            true,
                        );
                        $isReplacementSubmitted = (int) ($OrderData->order_status ?? 0) === 3;
                    @endphp

                    @if ($isReplacementSubmitted)
                        {{-- ═══════════════ REPLACEMENT STEPS TRACKER ═══════════════ --}}
                        @php
                            $s1Done = !empty($OrderData->replace_date);
                            $s2Done = !empty($OrderData->pickup_awb_no);
                            $s3Done = !empty($OrderData->replacement_new_order_id);
                            $s4Done = $replacementNewOrder && (int) ($replacementNewOrder->order_activity ?? 0) >= 7;
                            $s5Done = $replacementNewOrder && (int) ($replacementNewOrder->complete_status ?? 0) == 1;
                            // current active step (first incomplete)
                            if ($s5Done) {
                                $rplActive = 0;
                            }
                            // all done
                            elseif ($s4Done) {
                                $rplActive = 5;
                            } elseif ($s3Done) {
                                $rplActive = 4;
                            } elseif ($s2Done) {
                                $rplActive = 3;
                            } elseif ($s1Done) {
                                $rplActive = 2;
                            } else {
                                $rplActive = 1;
                            }
                        @endphp

                        <div class="belzzo-dash-choice-card mb-4">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
                                <h4 class="mb-0">Replacement Status</h4>
                                <span class="badge px-3 py-2"
                                    style="font-size:13px; background:{{ $s5Done ? '#198754' : '#fff3cd' }}; color:{{ $s5Done ? '#fff' : '#664d03' }}; border:1px solid {{ $s5Done ? '#198754' : '#ffc107' }};">
                                    <i class="bx {{ $s5Done ? 'bx-check-circle' : 'bx-refresh bx-spin' }} me-1"></i>
                                    {{ $s5Done ? 'Replacement Completed' : 'In Progress' }}
                                </span>
                            </div>

                            <div class="rpl-steps">

                                {{-- Step 1: Replacement Requested --}}
                                <div
                                    class="rpl-step {{ $s1Done ? 'done' : ($rplActive == 1 ? 'rpl-active' : 'pending') }}">
                                    <div class="rpl-step-left">
                                        <div class="rpl-step-icon">
                                            @if ($s1Done)
                                            <i class="bx bx-check"></i>@else<span>1</span>
                                            @endif
                                        </div>
                                        <div class="rpl-step-line"></div>
                                    </div>
                                    <div class="rpl-step-body">
                                        <div class="rpl-step-title">Replacement Requested</div>
                                        <div class="rpl-step-meta">
                                            {{ $OrderData->replace_date ? \Carbon\Carbon::parse($OrderData->replace_date)->format('d M Y') : '—' }}
                                            @if ($OrderData->payment_difference > 0 && !empty($OrderData->replacement_payment_id))
                                                &nbsp;·&nbsp;<span class="badge bg-success" style="font-size:11px;">Payment
                                                    Paid ₹{{ number_format($OrderData->payment_difference, 2) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                {{-- Step 2: Pickup Arranged --}}
                                <div
                                    class="rpl-step {{ $s2Done ? 'done' : ($rplActive == 2 ? 'rpl-active' : 'pending') }}">
                                    <div class="rpl-step-left">
                                        <div class="rpl-step-icon">
                                            @if ($s2Done)
                                            <i class="bx bx-check"></i>@else<span>2</span>
                                            @endif
                                        </div>
                                        <div class="rpl-step-line"></div>
                                    </div>
                                    <div class="rpl-step-body">
                                        <div class="rpl-step-title">Pickup Arranged</div>
                                        <div class="rpl-step-meta">
                                            @if ($s2Done)
                                                AWB: <strong>{{ $OrderData->pickup_awb_no }}</strong>
                                            @else
                                                Waiting for pickup to be scheduled
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                {{-- Step 3: Replacement Approved --}}
                                <div
                                    class="rpl-step {{ $s3Done ? 'done' : ($rplActive == 3 ? 'rpl-active' : 'pending') }}">
                                    <div class="rpl-step-left">
                                        <div class="rpl-step-icon">
                                            @if ($s3Done)
                                            <i class="bx bx-check"></i>@else<span>3</span>
                                            @endif
                                        </div>
                                        <div class="rpl-step-line"></div>
                                    </div>
                                    <div class="rpl-step-body">
                                        <div class="rpl-step-title">Replacement Approved</div>
                                        <div class="rpl-step-meta">
                                            @if ($s3Done && $replacementNewOrder)
                                                New Order: <strong>#{{ $replacementNewOrder->order_no }}</strong>
                                            @else
                                                Under admin review
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                {{-- Step 4: New Order Dispatched --}}
                                <div
                                    class="rpl-step {{ $s4Done ? 'done' : ($rplActive == 4 ? 'rpl-active' : 'pending') }}">
                                    <div class="rpl-step-left">
                                        <div class="rpl-step-icon">
                                            @if ($s4Done)
                                            <i class="bx bx-check"></i>@else<span>4</span>
                                            @endif
                                        </div>
                                        <div class="rpl-step-line"></div>
                                    </div>
                                    <div class="rpl-step-body">
                                        <div class="rpl-step-title">New Order Dispatched</div>
                                        <div class="rpl-step-meta">
                                            @if ($s4Done)
                                                Replacement product shipped to you
                                            @else
                                                Waiting for dispatch
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                {{-- Step 5: Delivered --}}
                                <div class="rpl-step {{ $s5Done ? 'done' : ($rplActive == 5 ? 'rpl-active' : 'pending') }}"
                                    style="padding-bottom:0;">
                                    <div class="rpl-step-left">
                                        <div class="rpl-step-icon">
                                            @if ($s5Done)
                                            <i class="bx bx-check"></i>@else<span>5</span>
                                            @endif
                                        </div>
                                        {{-- no line after last step --}}
                                    </div>
                                    <div class="rpl-step-body">
                                        <div class="rpl-step-title">Delivered</div>
                                        <div class="rpl-step-meta">
                                            @if ($s5Done)
                                                Your replacement product has been delivered!
                                            @else
                                                Pending delivery
                                            @endif
                                        </div>
                                    </div>
                                </div>

                            </div>{{-- /rpl-steps --}}
                        </div>
                        {{-- ═══════════════ END STEPS TRACKER ═══════════════ --}}
                    @else
                        {{-- ═══════════════ SUBMIT FORM (not yet submitted) ═══════════════ --}}

                        <div class="belzzo-dash-choice-card mb-4">
                            <h4 class="mb-3">What do you want to return?</h4>
                            <div class="belzzo-dash-radio-list">
                                <div class="custom-control custom-checkbox">
                                    <input class="form-check-input radio" type="radio" value="4" name="ReturnType"
                                        id="flexRadioDefault1" onchange="ReturnType(4)" checked>
                                    <label class="form-check-label" for="flexRadioDefault1">Return & Refund</label>
                                </div>
                                <div class="custom-control custom-checkbox mb-0">
                                    <input class="form-check-input radio" type="radio" value="3" name="ReturnType"
                                        id="flexRadioDefault2" onchange="ReturnType(3)">
                                    <label class="form-check-label" for="flexRadioDefault2">Replacement</label>
                                </div>
                            </div>
                        </div>

                        @if ($isCodOrder)
                            <div id="AddRefundCard" class="belzzo-dash-choice-card mb-4">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                    <h4 class="mb-0">Add Refund Bank Details</h4>
                                    <div class="refund-header-actions">
                                        <button type="button" class="btn btn-sm btn-outline-primary d-none"
                                            id="EditRefundBtn" onclick="openEditRefundDetails()">
                                            Edit Details
                                        </button>
                                        <button type="button" class="belzzo-dash-btn" id="AddRefundBtn"
                                            data-bs-toggle="modal" data-bs-target="#refundDetailsModal">
                                            Add Bank Details
                                        </button>
                                    </div>
                                </div>

                                <div id="RefundDetailsReview" class="refund-review-card">
                                    @if (!empty($refundDetail))
                                        <p class="mb-1"><strong>Refund Type:</strong>
                                            {{ strtoupper($refundDetail->refund_type) }}</p>
                                        @if ($refundDetail->refund_type === 'bank')
                                            <p class="mb-1"><strong>Account Holder:</strong>
                                                {{ $refundDetail->account_holder_name }}</p>
                                            <p class="mb-1"><strong>Bank:</strong> {{ $refundDetail->bank_name }}</p>
                                            <p class="mb-1"><strong>Account Number:</strong>
                                                {{ $refundDetail->account_number }}</p>
                                            <p class="mb-0"><strong>IFSC:</strong> {{ $refundDetail->ifsc_code }}</p>
                                        @else
                                            <p class="mb-0"><strong>UPI ID:</strong> {{ $refundDetail->upi_id }}</p>
                                        @endif
                                    @else
                                        <p class="mb-0 text-muted">No refund details added yet.</p>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="belzzo-dash-detail-card mb-4">
                            <div class="row mb-3" id="ReturnUploadedImagesRow">
                                <label class="label-title">Upload Product Image <span style="color: red;">*</span></label>
                                <div class="col-lg-2 col-md-4 col-6">
                                    <a
                                        href="{{ config('app.url') }}dashboard/capture-image/{{ base64_encode($OrderData->order_id) }}">
                                        <div class="belzzo-dash-upload-box">
                                            <img src="{{ config('app.url') }}resources/admin-assets/img/camera.png"
                                                alt="">
                                        </div>
                                    </a>
                                </div>

                                <div class="col-lg-2 col-md-4 col-6">
                                    <a href="javascript:void(0);"
                                        onclick="document.getElementById('UploadReturnProductImage').click();">
                                        <div class="belzzo-dash-upload-box">
                                            <img id="PreviewProductReturnImage"
                                                src="{{ config('app.url') }}resources/assets/images/upload-image.png"
                                                alt="">
                                        </div>
                                    </a>

                                    <input type="file" style="visibility: hidden" id="UploadReturnProductImage"
                                        name="UploadReturnProductImage"
                                        onchange="thumbnail_image_show(0,this, 'PreviewProductReturnImage')">
                                </div>
                            </div>

                            <div id="RefundActionScreen">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <div class="form-group">
                                            <label class="label-title">Return Reason <span
                                                    style="color: red;">*</span></label>
                                            <textarea id="ReturnReason" name="ReturnReason" placeholder="Enter Return Reason" class="form-control"
                                                cols="90" rows="5" required="required"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="ReplaceReasonActionScreen">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="label-title">Replacement Reason <span
                                                    style="color: red;">*</span></label>
                                            <textarea id="ReplacmentReason" name="ReplacmentReason" placeholder="Enter Replacement Reason" class="form-control"
                                                cols="90" rows="5" required="required"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-6 m-t10">
                                    <a href="javascript:void(0);" class="belzzo-dash-btn"
                                        onclick="SubmitRefundReplacmentReq()">Submit Request</a>
                                </div>
                            </div>
                        </div>
                    @endif
                    {{-- ═══════════════ END CONDITIONAL ═══════════════ --}}

                </section>
            </div>
        </div>
    </div>

    <style>
        .Refund-Details_modal {
            margin-top: 0 !important;
        }

        /* ── Replacement Steps Tracker ─────────────────── */
        .rpl-steps {
            display: flex;
            flex-direction: column;
        }

        .rpl-step {
            display: flex;
            gap: 14px;
            padding-bottom: 28px;
            position: relative;
        }

        .rpl-step-left {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex-shrink: 0;
        }

        .rpl-step-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            font-weight: 700;
            flex-shrink: 0;
            z-index: 1;
        }

        .rpl-step-line {
            flex: 1;
            width: 2px;
            margin-top: 6px;
            min-height: 20px;
        }

        /* Done state */
        .rpl-step.done .rpl-step-icon {
            background: #18233d;
            color: #fff;
        }

        .rpl-step.done .rpl-step-line {
            background: #18233d;
        }

        /* Active/current state */
        .rpl-step.rpl-active .rpl-step-icon {
            background: #e91e8c;
            color: #fff;
            box-shadow: 0 0 0 5px rgba(233, 30, 140, .15);
        }

        .rpl-step.rpl-active .rpl-step-line {
            background: #dee2e6;
        }

        .rpl-step.rpl-active .rpl-step-title {
            color: #e91e8c;
        }

        /* Pending state */
        .rpl-step.pending .rpl-step-icon {
            background: #f4f6fb;
            color: #adb5bd;
            border: 2px solid #dee2e6;
            font-size: 13px;
        }

        .rpl-step.pending .rpl-step-line {
            background: #dee2e6;
        }

        .rpl-step.pending .rpl-step-title {
            color: #adb5bd;
        }

        .rpl-step-body {
            padding-top: 6px;
        }

        .rpl-step-title {
            font-size: 14px;
            font-weight: 700;
            color: #17213a;
            margin-bottom: 3px;
        }

        .rpl-step-meta {
            font-size: 12px;
            color: #6c757d;
        }
    </style>

    @if ($isCodOrder)
        <div class="modal fade" id="refundDetailsModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered Refund-Details_modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Refund Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <ul class="nav nav-tabs mb-3" id="refundModeTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="bank-tab" data-bs-toggle="tab"
                                    data-bs-target="#bank-pane" type="button" role="tab">Bank Info</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="upi-tab" data-bs-toggle="tab" data-bs-target="#upi-pane"
                                    type="button" role="tab">UPI</button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="bank-pane" role="tabpanel">
                                <input type="hidden" id="RefundType" value="bank">
                                <div class="mb-2">
                                    <label class="form-label">Account Holder Name</label>
                                    <input type="text" id="AccountHolderName" class="form-control">
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Bank Name</label>
                                    <input type="text" id="BankName" class="form-control">
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Account Number</label>
                                    <input type="text" id="AccountNumber" class="form-control">
                                </div>
                                <div class="mb-0">
                                    <label class="form-label">IFSC Code</label>
                                    <input type="text" id="IfscCode" class="form-control">
                                </div>
                            </div>
                            <div class="tab-pane fade" id="upi-pane" role="tabpanel">
                                <div class="mb-0">
                                    <label class="form-label">UPI ID</label>
                                    <input type="text" id="UpiId" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" onclick="saveRefundDetails()">Save
                            Details</button>
                    </div>
                </div>
            </div>
        </div>
    @endif




@endsection

@push('scripts')
    <script>
        var isCodOrder = @json($isCodOrder);
        var hasRefundDetail = @json(!empty($refundDetail));
        var refundDetailData = @json($refundDetail);
        var img_rowid = [];

        function renderRefundDetailsCard(rd) {
            if (!rd) {
                document.getElementById("RefundDetailsReview").innerHTML =
                    `<p class="mb-0 text-muted">No refund details added yet.</p>`;
                if (document.getElementById("EditRefundBtn")) {
                    document.getElementById("EditRefundBtn").classList.add('d-none');
                }
                if (document.getElementById("AddRefundBtn")) {
                    document.getElementById("AddRefundBtn").classList.remove('d-none');
                }
                return;
            }

            let html = `<p class="mb-1"><strong>Refund Type:</strong> ${String(rd.refund_type || '').toUpperCase()}</p>`;
            if (rd.refund_type === 'bank') {
                html += `<p class="mb-1"><strong>Account Holder:</strong> ${rd.account_holder_name ?? '-'}</p>
                    <p class="mb-1"><strong>Bank:</strong> ${rd.bank_name ?? '-'}</p>
                    <p class="mb-1"><strong>Account Number:</strong> ${rd.account_number ?? '-'}</p>
                    <p class="mb-0"><strong>IFSC:</strong> ${rd.ifsc_code ?? '-'}</p>`;
            } else {
                html += `<p class="mb-0"><strong>UPI ID:</strong> ${rd.upi_id ?? '-'}</p>`;
            }
            document.getElementById("RefundDetailsReview").innerHTML = html;
            if (document.getElementById("EditRefundBtn")) {
                document.getElementById("EditRefundBtn").classList.remove('d-none');
            }
            if (document.getElementById("AddRefundBtn")) {
                document.getElementById("AddRefundBtn").classList.add('d-none');
            }
        }

        function thumbnail_image_show(id, input, img_id) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById(img_id).src = e.target.result;
                    setTimeout(function() {
                        UploadReturnImage(img_id);
                    }, 2500);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function UploadReturnImage(id) {
            var image_src = document.getElementById(id);
            var image = compress_org(image_src, 100, 'image/webp').src;
            image = image.split(",")[1];
            var order_id = document.getElementById("order_id").value;

            var data = {
                'image': image,
                'order_id': order_id,
                'flag': 'Return-Replace-Images-Upload'
            };

            // LoaderShow();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + "return-replace-action",
                data: data,
                dataType: "json",
                success: function(response) {
                    LoaderHide();
                    if (response.status == '1') {
                        var data = response.data;
                        var ImageHtml = `
            <div id="UploadedPreviewImage${data.id}" class="col-lg-2 col-md-4 col-6 position-relative d-inline-block">
                <div class="belzzo-dash-upload-box">
                    <img src="{{ config('app.url') }}resources/assets/upload/return_img/${data.image}" alt="">
                </div>
                <button type="button" class="btn btn-sm btn-danger position-absolute delete-image-btn end-0"
                    onclick="DeleteReturnUploadImage(${data.id}, '${data.image}')">&times;</button>
            </div>`;

                        document.getElementById(id).src = base_url + "resources/assets/images/upload-image.png";
                        $("#ReturnUploadedImagesRow").append(ImageHtml);
                        img_rowid.push(data.id);
                    } else if (response.status == '0') {

                        showToast(response.message, 'error');
                    }
                }
            });
        }

        function DeleteReturnUploadImage(id, image) {
            var order_id = document.getElementById("order_id").value;

            var data = {
                'id': id,
                'image': image,
                'order_id': order_id,
                'flag': 'Delete-Return-Replace-Images'
            };

            LoaderShow();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + "return-replace-action",
                data: data,
                dataType: "json",
                success: function(response) {
                    LoaderHide();
                    if (response.status == '1') {
                        let index = img_rowid.indexOf(id);
                        if (index !== -1) {
                            img_rowid.splice(index, 1);
                        }
                        document.getElementById("UploadedPreviewImage" + id).remove();
                    } else if (response.status == '0') {
                        showToast(response.message, 'error');
                    }
                }
            });
        }

        function getUploadedImage() {
            var order_id = document.getElementById("order_id").value;

            var data = {
                'order_id': order_id,
                'flag': 'Get-Uploaded-Images'
            };

            LoaderShow();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + "return-replace-action",
                data: data,
                dataType: "json",
                success: function(response) {
                    LoaderHide();
                    if (response.status == '1') {
                        var data = response.data;
                        var ImageHtml = "";
                        data.forEach(val => {
                            ImageHtml += `
            <div id="UploadedPreviewImage${val.id}" class="col-lg-2 col-md-4 col-6 position-relative d-inline-block">
                <div class="belzzo-dash-upload-box">
                    <img src="{{ config('app.url') }}resources/assets/upload/return_img/${val.image}" alt="">
                </div>
                <button type="button" class="btn btn-sm btn-danger position-absolute delete-image-btn end-0"
                    onclick="DeleteReturnUploadImage(${val.id}, '${val.image}')">&times;</button>
            </div>`;
                            img_rowid.push(val.id);
                        });
                        $("#ReturnUploadedImagesRow").append(ImageHtml);
                    } else if (response.status == '0') {
                        showToast(response.message, 'error');
                    }
                }
            });
        }

        function ReturnType(type) {
            if (type == 4) {
                document.getElementById("RefundActionScreen").style.display = "block";
                document.getElementById("ReplaceReasonActionScreen").style.display = "none";
            } else if (type == 3) {
                document.getElementById("RefundActionScreen").style.display = "none";
                document.getElementById("ReplaceReasonActionScreen").style.display = "block";
            }
            // Show Add Refund Bank Details card only for Return & Refund
            toggleAddRefundCard(type);
        }

        // Toggle Add Refund card visibility (only visible for Return & Refund)
        function toggleAddRefundCard(type) {
            var el = document.getElementById('AddRefundCard');
            if (!el) return;
            if (parseInt(type) === 4) el.style.display = 'block';
            else el.style.display = 'none';
        }

        @if ($isCodOrder)
            function openEditRefundDetails() {
                if (!refundDetailData) {
                    Swal.fire({
                        toast: true,
                        position: 'bottom-end',
                        icon: 'info',
                        title: 'Please add refund details first.',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                    $('#refundDetailsModal').modal('show');
                    return;
                }

                const type = String(refundDetailData.refund_type || '').toLowerCase();
                document.getElementById("RefundType").value = type === 'upi' ? 'upi' : 'bank';
                document.getElementById("AccountHolderName").value = refundDetailData.account_holder_name || '';
                document.getElementById("BankName").value = refundDetailData.bank_name || '';
                document.getElementById("AccountNumber").value = refundDetailData.account_number || '';
                document.getElementById("IfscCode").value = refundDetailData.ifsc_code || '';
                document.getElementById("UpiId").value = refundDetailData.upi_id || '';

                if (type === 'upi') {
                    $('#upi-tab').tab('show');
                } else {
                    $('#bank-tab').tab('show');
                }
                $('#refundDetailsModal').modal('show');
            }

            document.getElementById('bank-tab').addEventListener('shown.bs.tab', function() {
                document.getElementById('RefundType').value = 'bank';
            });
            document.getElementById('upi-tab').addEventListener('shown.bs.tab', function() {
                document.getElementById('RefundType').value = 'upi';
            });

            function saveRefundDetails() {
                var order_id = document.getElementById("order_id").value;
                var refund_type = document.getElementById("RefundType").value;

                // Only allow saving refund details when Return & Refund is selected
                var selectedReturn = document.querySelector('input[name="ReturnType"]:checked');
                if (selectedReturn && parseInt(selectedReturn.value) !== 4) {
                    Swal.fire({
                        toast: true,
                        position: 'bottom-end',
                        icon: 'error',
                        title: 'Refund details can only be saved for Return & Refund requests.',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                    return;
                }

                var data = {
                    flag: 'Save-Refund-Details',
                    order_id: order_id,
                    refund_type: refund_type,
                    return_type: selectedReturn ? selectedReturn.value : null,
                    account_holder_name: document.getElementById("AccountHolderName").value,
                    bank_name: document.getElementById("BankName").value,
                    account_number: document.getElementById("AccountNumber").value,
                    ifsc_code: document.getElementById("IfscCode").value,
                    upi_id: document.getElementById("UpiId").value
                };

                LoaderShow();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: base_url + 'return-replace-action',
                    data: data,
                    dataType: "json",
                    success: function(response) {
                        LoaderHide();
                        if (response.status == '1') {
                            Swal.fire({
                                toast: true,
                                position: 'bottom-end',
                                icon: 'success',
                                title: response.message,
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true
                            });
                            hasRefundDetail = true;
                            const rd = response.data;
                            refundDetailData = rd;
                            renderRefundDetailsCard(rd);
                            $('#refundDetailsModal').modal('hide');
                        } else {
                            Swal.fire({
                                toast: true,
                                position: 'bottom-end',
                                icon: 'error',
                                title: response.message,
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true
                            });
                        }
                    },
                    error: function() {
                        LoaderHide();
                        Swal.fire({
                            toast: true,
                            position: 'bottom-end',
                            icon: 'error',
                            title: 'Something went wrong!',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });
                    }
                });
            }
        @endif

        @if ($isCodOrder)
            renderRefundDetailsCard(refundDetailData);
        @endif

        // Set initial visibility of Add Refund card based on default selected radio (Return & Refund = 4)
        toggleAddRefundCard(4);

        function SubmitRefundReplacmentReq() {
            var ReturnType = document.querySelector('input[name="ReturnType"]:checked');
            var order_id = document.getElementById("order_id").value;
            var replacement_reason = "";
            var return_reason = "";

            if (ReturnType.value == 4) {
                if (isCodOrder && !hasRefundDetail) {
                    Swal.fire({
                        toast: true,
                        position: 'bottom-end',
                        icon: 'error',
                        title: 'Please add refund bank/UPI details first.',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                    $('#refundDetailsModal').modal('show');
                    return false;
                }
                var ReturnReason = document.getElementById("ReturnReason").value;
                if (ReturnReason.trim().length < 1) {
                    Swal.fire({
                        toast: true,
                        position: 'bottom-end',
                        icon: 'error',
                        title: 'Please enter return reason.',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                    document.getElementById("ReturnReason").focus();
                    return false;
                }
                return_reason = ReturnReason;
            } else {
                var ReplacmentReason = document.getElementById("ReplacmentReason");
                ReplacmentReason.style.borderColor = "#E3E3E3";
                if (ReplacmentReason.value.trim().length < 1) {
                    Swal.fire({
                        toast: true,
                        position: 'bottom-end',
                        icon: 'error',
                        title: 'Please enter replacement reason!',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                    ReplacmentReason.focus();
                    ReplacmentReason.style.borderColor = "#FF0000";
                    return false;
                }
                replacement_reason = ReplacmentReason.value;
            }

            if (img_rowid.length == 0) {
                Swal.fire({
                    toast: true,
                    position: 'bottom-end',
                    icon: 'error',
                    title: 'Please upload at least one product image.',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
                return false;
            }

            var formData = {
                'return_type': ReturnType.value,
                'order_id': order_id,
                'replacement_reason': replacement_reason,
                'return_reason': return_reason,
                'img_row_id': img_rowid,
                'flag': 'Return-Replace-Submit',
            };

            doSubmit(formData);
        }

        function doSubmit(data) {
            LoaderShow();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + 'return-replace-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    LoaderHide();
                    if (response.status == '1') {
                        showToast(response.message, 'success');
                        setTimeout(function() {
                            window.location.replace(base_url + "dashboard/orders");
                        }, 500);
                    } else {
                        showToast(response.message, 'error');
                    }
                },
                error: function() {
                    LoaderHide();
                  
                    showToast('Unable to submit request. Please try again.', 'error');
                }
            });
        }

        getUploadedImage();
    </script>
@endpush
