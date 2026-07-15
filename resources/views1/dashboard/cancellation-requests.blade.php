@extends('include.layout')
@section('content')
    <script>
        Page_id = "Dashboard-Cancellation-Requests";
    </script>

    @include('include.dashboard-theme')

    <div class="page-content belzzo-dash-shell">
        <div class="container belzzo-dash-container">
            <div class="belzzo-dash-hero">
                <div>
                    <span class="belzzo-dash-kicker">Order Support</span>
                    <h1 class="belzzo-dash-title">Cancel <em>Request</em></h1>
                    <p class="belzzo-dash-subtitle">Choose a cancellation reason using the same dashboard design language.
                    </p>
                </div>

                <div class="belzzo-dash-panel belzzo-dash-metric">
                    <div class="belzzo-dash-eyebrow">Order Number</div>
                    <div class="belzzo-dash-big">#{{ $OrderData->order_no }}</div>
                </div>
            </div>

            <div class="content-inner-0">
                <input type="hidden" id="order_id" name="order_id" value="{{ $OrderData->order_id }}">
                <div class="belzzo-dash-grid">
                    <aside>
                        @include('include.dashboard-profile')
                    </aside>
                    <section>
                        <div class="row">
                            @foreach ($OrderproductData as $row)
                                <div class="col-md-6 m-b30">
                                    <div class="belzzo-dash-product-card">
                                        @if (!empty($row->accessory_id))
                                            <h6 class="mb-3">Accessory</h6>
                                            <div class="order-cancel-box">
                                                <div class="cancel-media">
                                                    <img src="{{ asset('resources/assets/upload/accessory_img/' . $row->accessory_img) }}"
                                                        alt="">
                                                </div>
                                                <div class="order-cancel-content">
                                                    <h5 class="title mb-1">{{ $row->accessory_nm }}</h5>
                                                    <p class="mb-1">Quantity: <strong
                                                            class="text-black">{{ $row->qty }}</strong></p>
                                                    <span
                                                        style="background:#fce4ec;color:#e91e8c;padding:2px 8px;border-radius:50px;font-size:11px;font-weight:600;">Accessory</span>
                                                    <h6 class="mb-0">&#8377; {{ $row->product_price }}</h6>
                                                </div>
                                            </div>
                                        @else
                                            <h6 class="mb-3">Product Code: <span
                                                    class="text-primary">#{{ $row->product_cd }}</span></h6>
                                            <a href="#" class="order-cancel-box">
                                                <div class="cancel-media">
                                                    <img src="{{ asset('resources/assets/upload/product_thumbnail_img/' . $row->product_thumbnail_img) }}"
                                                        alt="">
                                                </div>
                                                <div class="order-cancel-content">
                                                    <h5 class="title mb-1">{{ $row->product_nm }}</h5>
                                                    <p class="mb-1">Quantity: <strong
                                                            class="text-black">{{ $row->qty }}</strong></p>
                                                    <h6 class="mb-1">Color -: {{ $row->color_nm }} | Size -:
                                                        {{ $row->size }}</h6>
                                                    <h6 class="mb-0">&#8377; {{ $row->product_price }}</h6>
                                                </div>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="row">
                            <div class="col-lg-6 m-b30">
                                <div class="belzzo-dash-choice-card">
                                    <h4 class="mb-3">Reason For Cancellation</h4>
                                    <div class="belzzo-dash-radio-list">
                                        <div class="custom-control custom-checkbox">
                                            <input class="form-check-input radio" type="radio" name="CancellationReason"
                                                id="CancellationReason1" value="I have changed my mind">
                                            <label class="form-check-label" for="CancellationReason1">I have changed my
                                                mind</label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input class="form-check-input radio" type="radio" name="CancellationReason"
                                                id="CancellationReason2" value="Expected delivery time is very long">
                                            <label class="form-check-label" for="CancellationReason2">Expected delivery time
                                                is very long</label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input class="form-check-input radio" type="radio" name="CancellationReason"
                                                id="CancellationReason3" value="I want to change address for the order">
                                            <label class="form-check-label" for="CancellationReason3">I want to change
                                                address for the order</label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input class="form-check-input radio" type="radio" name="CancellationReason"
                                                id="CancellationReason4" value="I want to convert my order to Prepaid">
                                            <label class="form-check-label" for="CancellationReason4">I want to convert my
                                                order to Prepaid</label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input class="form-check-input radio" type="radio" name="CancellationReason"
                                                id="CancellationReason5" value="Price for the product has decreased">
                                            <label class="form-check-label" for="CancellationReason5">Price for the product
                                                has decreased</label>
                                        </div>
                                        <div class="custom-control custom-checkbox mb-0">
                                            <input class="form-check-input radio" type="radio" name="CancellationReason"
                                                id="CancellationReason6" value="I have purchased the product elsewhere">
                                            <label class="form-check-label" for="CancellationReason6">I have purchased the
                                                product elsewhere</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="belzzo-dash-detail-card">
                                    <h4>Refund Status</h4>
                                    <p class="mb-4">There will be no refund as the order is purchased using
                                        Cash-On-Delivery.</p>
                                    @if (empty($canCancelOrder))
                                        <div class="alert alert-warning mb-4" role="alert">
                                            {{ $cancelBlockMessage ?? 'Cancellation is not available for this order at its current delivery stage.' }}
                                        </div>
                                        <a href="{{ config('app.url') }}dashboard/orders" class="belzzo-dash-btn">Back to Orders</a>
                                    @else
                                        <a href="javascript:void(0);" class="belzzo-dash-btn"
                                            onclick="SubmitCancleReq()">Submit Request</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>

    <script>
        function SubmitCancleReq() {
            const CancleReason = document.querySelector('input[name="CancellationReason"]:checked');
            const order_id = document.getElementById("order_id").value;

            if (!CancleReason) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops!',
                    text: 'Please select a reason for cancellation.',
                    confirmButtonColor: '#ff5c9f'
                });
                return;
            }

            var data = {
                'cancel_reason': CancleReason.value,
                'order_id': order_id,
            };

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            LoaderShow();

            $.ajax({
                type: "POST",
                url: base_url + 'order-cancel-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    LoaderHide();
                    if (response.status == '1') {
                        showToast(response.message, 'success');

                        setTimeout(() => {
                            window.location.replace(base_url + "dashboard/orders");
                        }, 1500);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: response.message,
                            confirmButtonColor: '#ff5c9f'
                        });

                         showToast(response.message, 'error');
                    }
                }
            });
        }
    </script>
@endsection
