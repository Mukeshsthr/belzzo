@php use Illuminate\Support\Str; @endphp

@foreach ($ProductData as $row)
    @if (Str::contains($row->product_live_area, '1'))
        <li class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 category_nm-{{ $row->category_id }}">
            @php
                $mainImage = config('app.url') . 'resources/assets/upload/product_thumbnail_img/' . $row->product_thumbnail_img;
                $hoverImageName = data_get($row, 'product_hover_img') ?: data_get($row, 'hover_img') ?: data_get($row, 'second_img');
                $fallbackImageIndex = ($loop->iteration % 6) + 1;
                $fallbackImageExt = $fallbackImageIndex === 6 ? 'jpg' : 'png';
                $fallbackHoverImage = config('app.url') . 'resources/assets/images/shoes/shoes-' . $fallbackImageIndex . '.' . $fallbackImageExt;
                $hoverImage = $hoverImageName
                    ? config('app.url') . 'resources/assets/upload/product_img/' . $hoverImageName
                    : $fallbackHoverImage;
            @endphp
            <div class="shop-card product-hover-card">
                <div class="dz-media">
                    <img src="{{ $mainImage }}"
                        class="main-img"
                        alt="{{ $row->product_nm }} main view">
                    <img src="{{ $hoverImage }}"
                        class="hover-img"
                        alt="{{ $row->product_nm }} alternate view"
                        onerror="this.onerror=null;this.src='{{ $mainImage }}';">
                    <div class="shop-meta">
                        <a href="{{ config('app.url') }}product-details/{{ $row->slug }}"
                            class="btn btn-secondary btn-md btn-rounded">
                            <i class="fa-solid fa-eye d-md-none d-block"></i>
                            <span class="d-md-block d-none">Show Now</span>
                        </a>
                        <div class="btn btn-primary meta-icon dz-wishicon">
                            <i class="icon feather icon-heart dz-heart"></i>
                            <i class="icon feather icon-heart-on dz-heart-fill"></i>
                        </div>
                        <div class="btn btn-primary meta-icon dz-carticon">
                            <i class="flaticon flaticon-basket"></i>
                            <i class="flaticon flaticon-basket-on dz-heart-fill"></i>
                        </div>
                    </div>
                </div>
                <div class="dz-content">
                    <h5 class="title"><a href="#">{{ $row->product_nm }}</a></h5>
                    <h5 class="price">₹ {{ $row->sell_price }}</h5>
                </div>
                @if ($row->discount)
                    <div class="product-tag">
                        <span class="badge">Get {{ $row->discount }}% Off</span>
                    </div>
                @endif
            </div>
        </li>
    @endif
@endforeach
