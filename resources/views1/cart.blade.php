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
    <style>
        .coupon-code-box {
            border: 1px solid #e1e1e1;
            padding: 10px;
            background: #ffffffbf;
            border-radius: 10px;
        }

        .offer-dt {
            font-weight: 600;
            margin-bottom: 5px !important;
        }

        #CouponCodeDetailSection {
            display: none
        }
    </style>
    <div class="page-content bg-light">
        <!--Banner Start-->
        <div class="dz-bnr-inr bg-secondary overlay-black-light"
            style="background-image:url({{ config('app.url') }}resources/assets/images/background/bg-shape.jpg?id=1);">
            <div class="container">
                <div class="dz-bnr-inr-entry">
                    <h1>Shop Cart</h1>
                    <nav aria-label="breadcrumb" class="breadcrumb-row">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ config('app.url') }}"> Home</a></li>
                            <li class="breadcrumb-item">Shop Cart</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <!--Banner End-->
        <input type="hidden" name="user_id" id="user_id" value="{{ $WebsiteUserId }}">

        @if ($CartData->isNotEmpty())
            <section class="content-inner shop-account">
                <!-- Product -->
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="table-responsive">
                                <table class="table check-tbl">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th></th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Subtotal</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $i = 1;
                                            $TotalSavePrice = 0;
                                        @endphp
                                        @foreach ($CartData as $row)
                                            @php
                                                $maxQty = $row->total_qty - $row->reserve_qty - $row->sell_qty;
                                                // Assuming sell_price is MRP and offer_price is discounted price
                                                $itemSavePrice = ($row->offer_price - $row->sell_price) * $row->qty;
                                                $TotalSavePrice += $itemSavePrice;
                                            @endphp
                                            <tr>
                                                <td class="product-item-img"><a href="{{ url('product-details/' . $row->slug) }}"><img
                                                        src="{{ config('app.url') }}resources/assets/upload/product_img/{{ $row->image_nm }}"
                                                        alt="/"></a></td>
                                                 <td class="product-item-name"><a href="{{ url('product-details/' . $row->slug) }}">{{ $row->product_nm }}</a> <br><small
                                                        class="mb-1">Size - {{ $row->size }}</small><br><small>Color -
                                                        {{ $row->color_nm }}</small></td>
                                                <td class="product-item-price">₹ {{ $row->sell_price }}</td>
                                                <td class="product-item-quantity">
                                                    <div class="quantity btn-quantity style-1 me-3">
                                                        <input type="text" id="cartItemValue{{ $i }}"
                                                            onchange="CartItemQty({{ $i }},{{ $row->cart_id }})"
                                                            value="{{ $row->qty }}" name="demo_vertical2">
                                                    </div>

                                                    <input type="hidden" id="productMaxQty{{ $i }}"
                                                        name="productMaxQty{{ $i }}"
                                                        value="{{ $maxQty }}" min="1">
                                                </td>
                                                <td class="product-item-totle">₹
                                                    {{ number_format($row->qty * $row->sell_price, 2) }}</td>
                                                <td class="product-item-close"><a href="javascript:void(0);"
                                                        onclick="RemoveCartProduct({{ $row->cart_id }})"><i
                                                            class="ti-close"></i></a></td>
                                            </tr>
                                            @php
                                                $i++;
                                            @endphp
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="row shop-form m-t30">
                                <div class="col-md-12 text-end">
                                    <a href="{{ config('app.url') }}shop" class="btn btn-secondary">Continue Shopping</a>
                                </div>
                            </div>


                            <div class="row" style="display: none">
                                <label for=""><b>Discount & Offer</b></label>
                                @foreach ($CouponCodeData as $row)
                                    <div class="col-lg-12 col-md-12 col-12 mb-2">
                                        <div
                                            style="background-image: url('{{ config('app.url') }}resources/assets/images/offer-bg.png');background-position: center;background-size: cover;border-radius: 10px;">
                                            <div class="coupon-code-box">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <h4 class="mb-0">🏷️ Coupon Code - {{ $row->coupon_code }}</h4>
                                                    </div>
                                                    <div class="col-lg-6" style="text-align: right">
                                                        <a href="javascript:void(0);" class="mb-0"
                                                            onclick="ViewOfferDetails({{ $row->code_id }})"><b>View
                                                                Details</b></a>
                                                    </div>
                                                </div>
                                                <div id="CouponCodeDetailSection{{ $row->code_id }}">
                                                    <hr>
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            @if ($row->valid_from)
                                                                <p class="mb-0 offer-dt">📅 Valid From :
                                                                    {{ \Carbon\Carbon::parse($row->valid_from)->format('F d, Y') }}
                                                                </p>
                                                            @endif
                                                            @if ($row->valid_till)
                                                                <p class="mb-0 offer-dt">📅 Valid Till :
                                                                    {{ \Carbon\Carbon::parse($row->valid_till)->format('F d, Y') }}
                                                                </p>
                                                            @endif
                                                            @if ($row->discount)
                                                                <p class="mb-0 offer-dt">
                                                                    💰 Discount :
                                                                    @if ($row->discount_type == 'Percentage')
                                                                        {{ $row->discount . '% Off' }}
                                                                    @else
                                                                        {{ 'Flat ₹' . $row->discount . ' Off' }}
                                                                    @endif
                                                                </p>
                                                            @endif
                                                            @if ($row->min_purchase_amount)
                                                                <p class="mb-0 offer-dt">🛒 Min Purchase Amount :
                                                                    ₹{{ $row->min_purchase_amount }}</p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <h4 class="title mb15">Cart Total</h4>
                            <div class="cart-detail">
                                <a href="javascript:void(0);" class="btn btn-outline-secondary w-100 m-b20">Feel Good. Look
                                    Great. Belzzo.</a>
                                <div class="icon-bx-wraper style-4 m-b15">
                                    <div class="icon-bx">
                                        <i class="flaticon flaticon-ship"></i>
                                    </div>
                                    <div class="icon-content">
                                        <span class=" font-14">FREE</span>
                                        <h6 class="dz-title">Enjoy The Product</h6>
                                    </div>
                                </div>
                                <div class="icon-bx-wraper style-4 m-b30">
                                    <div class="icon-bx">
                                        <img src="{{ config('app.url') }}resources/assets/images/shop/shop-cart/icon-box/pic2.png"
                                            alt="/">
                                    </div>
                                    <div class="icon-content">
                                        <h6 class="dz-title">Enjoy The Product</h6>
                                        <p>Enjoy premium quality, modern design, and lasting comfort with every Belzzo
                                            product you choose.</p>
                                    </div>
                                </div>
                                <div class="save-text">
                                    <i class="icon feather icon-check-circle"></i>
                                    <span class="m-l10">You will save ₹{{ $TotalSavePrice }} on this
                                        order</span>
                                </div>
                                <style>
                                    .cart-detail table tr.total td {
                                        padding: 0 0 8px;
                                    }

                                    .cart-detail table tr.total td.price {
                                        font-size: 20px !important;
                                    }
                                </style>
                                <table>
                                    <tbody>
                                        <tr class="total">
                                            <td>
                                                <h6 class="mb-0">Sub Total</h6>
                                            </td>
                                            <td class="price">
                                                ₹ {{ number_format($totalAmt, 2) }}
                                            </td>
                                            <input type="hidden" id="Subtotal" name="Subtotal"
                                                value="{{ $totalAmt }}">
                                        </tr>

                                        <tr class="total">
                                            <td>
                                                <h6 class="mb-0">Discount</h6>
                                            </td>
                                            <td class="price" id="DiscountPrice">
                                                ₹ 0.00
                                            </td>
                                        </tr>


                                        <tr class="total">
                                            <td>
                                                <h6 class="mb-0">Total</h6>
                                            </td>
                                            <td class="price" id="TotalPaymentAmount">
                                                ₹ {{ number_format($totalAmt, 2) }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <div id="PlaceOrderButton">
                                    <a href="{{ $user_id ? url('checkout/' . base64_encode(0) . '/' . base64_encode($WebsiteUserId)) : url('login') }}"
                                        class="btn btn-secondary w-100">
                                        PLACE ORDER
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product END -->
            </section>
        @else
            <div class="row">
                <div class="col-lg-6 col-md-12 col-12 offset-lg-3" style="text-align: center">
                    <img src="{{ config('app.url') }}resources/assets/images/empty-cart.png" style="max-width: 50%"
                        alt="">
                    <h2>Cart is Empty</h2>
                    <p>You haven’t added any items yet. Browse our collection and add your favorite products to the cart to
                        begin your shopping experience.</p>
                </div>
            </div>
        @endif

        <!-- contact area -->

        <!-- contact area End-->

    </div>




    <!-- Features Section -->
    @include('components.features-section')

@endsection

