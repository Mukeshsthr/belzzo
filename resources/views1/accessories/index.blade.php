@extends('./include/layout')

@section('content')
    <div class="page-content" style="background: #fafafa;">
        <style>
            /* Hero Section */
            .belzzo-accessories-hero {
                padding: 4.5rem 0 3rem;
                text-align: center;
                background: linear-gradient(180deg, #ffffff 0%, #fafafa 100%);
                margin-bottom: 2.5rem;
            }

            .belzzo-accessories-hero h1 {
                font-size: clamp(2.8rem, 6vw, 4.5rem);
                font-weight: 900;
                letter-spacing: -0.03em;
                color: #0f172a;
                margin: 0 0 0.8rem;
                text-transform: uppercase;
            }

            .belzzo-accessories-hero p.lead {
                font-size: clamp(1rem, 2vw, 1.15rem);
                color: #64748b;
                max-width: 680px;
                margin: 0 auto 2.5rem;
                line-height: 1.6;
            }

            /* Category Filter Pills */
            .belzzo-category-pills {
                display: flex;
                justify-content: center;
                gap: 0.75rem;
                flex-wrap: wrap;
                margin-bottom: 1rem;
            }

            .belzzo-category-pill {
                padding: 0.65rem 1.5rem;
                border-radius: 999px;
                border: 2px solid #e2e8f0;
                background: #ffffff;
                color: #334155;
                font-weight: 700;
                font-size: 0.95rem;
                cursor: pointer;
                transition: all 0.25s ease;
                text-decoration: none;
                display: inline-block;
            }

            .belzzo-category-pill:hover {
                border-color: #ff5c8a;
                background: #fff8fb;
                color: #ff5c8a;
                transform: translateY(-2px);
            }

            .belzzo-category-pill.active {
                background: #1f2937;
                border-color: #1f2937;
                color: #ffffff;
                box-shadow: 0 4px 12px rgba(31, 41, 55, 0.25);
            }

            /* Premium Product Card - Same as Shop */
            .shop-catalog-grid > [class*="col-"] {
                flex: 0 0 auto;
            }

            @media (min-width: 1400px) {
                .shop-catalog-grid > [class*="col-"] {
                    width: 20%;
                    max-width: 20%;
                }
            }

            @media (min-width: 1200px) and (max-width: 1399.98px) {
                .shop-catalog-grid > [class*="col-"] {
                    width: 25%;
                    max-width: 25%;
                }
            }

            @media (min-width: 992px) and (max-width: 1199.98px) {
                .shop-catalog-grid > [class*="col-"] {
                    width: 33.333333%;
                    max-width: 33.333333%;
                }
            }

            .shop-catalog-grid .shop-card {
                height: 100%;
                border-radius: 24px;
                background: #f6f6f7;
                padding: 0.5rem;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
                transition: all 0.3s ease;
                display: flex;
                flex-direction: column;
            }

            .shop-catalog-grid .dz-media {
                position: relative;
                overflow: hidden;
                border-radius: 20px;
                background: #ebebec;
                margin-bottom: 1.25rem;
                aspect-ratio: 1;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .shop-catalog-grid .dz-media .main-img {
                width: 100%;
                height: 100%;
                object-fit: contain;
                transition: transform 0.3s ease;
                display: block;
            }

            .shop-catalog-grid .shop-card:hover .dz-media .main-img {
                transform: scale(1.05);
            }

            .shop-catalog-grid .product-tag {
                position: absolute;
                top: 1rem;
                right: 1rem;
                z-index: 10;
            }

            .shop-catalog-grid .product-tag .badge {
                background: #ff4d8d;
                color: #ffffff;
                padding: 0.35rem 0.8rem;
                border-radius: 12px;
                font-size: 0.7rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.05em;
            }

            .shop-catalog-grid .dz-content {
                text-align: center;
                display: flex;
                flex-direction: column;
                gap: 0.35rem;
            }

            .shop-catalog-grid .dz-content .title,
            .shop-catalog-grid .dz-content .title a {
                font-size: 0.95rem;
                font-weight: 600;
                text-transform: uppercase;
                color: #111111;
                margin: 0;
                letter-spacing: 0.08em;
                line-height: 1.3;
                width: 100%;
                text-align: left;
            }

            .shop-catalog-grid .dz-content .subtitle {
                font-size: 0.78rem;
                font-weight: 600;
                text-transform: uppercase;
                color: #ff4d8d;
                letter-spacing: 0.1em;
                margin: 0;
                text-align: left;
            }

            .shop-catalog-grid .dz-content .price {
                margin: 0.5rem 0 0;
                font-size: 1.1rem;
                font-weight: 700;
                color: #111111;
                text-align: left;
            }

            /* Cart & Wishlist Buttons */
            .acc-action-btns {
                display: flex;
                gap: 0.5rem;
                margin-top: 0.5rem;
            }
            .btn-add-to-cart-acc {
                display: inline-flex;
                align-items: center;
                gap: 0.4rem;
                padding: 0.45rem 1rem;
                border-radius: 999px;
                border: 2px solid #1f2937;
                background: #1f2937;
                color: #fff;
                font-weight: 700;
                font-size: 0.78rem;
                cursor: pointer;
                transition: all 0.25s ease;
                text-transform: uppercase;
                letter-spacing: 0.03em;
            }
            .btn-add-to-cart-acc:hover {
                background: #ff5c8a;
                border-color: #ff5c8a;
            }
            .btn-wishlist-acc {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 36px;
                height: 36px;
                border-radius: 50%;
                border: 2px solid #e2e8f0;
                background: #fff;
                color: #64748b;
                cursor: pointer;
                transition: all 0.25s ease;
            }
            .btn-wishlist-acc:hover {
                border-color: #ff5c8a;
                color: #ff5c8a;
            }
            @media (max-width: 767.98px) {
                .btn-add-to-cart-acc {
                    font-size: 0.7rem;
                    padding: 0.35rem 0.7rem;
                }
                .btn-wishlist-acc {
                    width: 32px;
                    height: 32px;
                }
            }
        </style>

        <!-- Hero Section -->
		 @if(!empty($accessories) && count($accessories) > 0)
        <section class="belzzo-accessories-hero">
            <div class="container">
                <h1>ACCESSORIES</h1>
                <p class="lead">The finishing touches for little steps. Elevate every look with our curated collection of luxury details.</p>
                
                <!-- Sub Category Filter Pills from DB -->
                <div class="belzzo-category-pills">
                    <button class="belzzo-category-pill active" data-category="all">All Items</button>
                    @foreach($subCategories as $sc)
                        <button class="belzzo-category-pill" data-category="{{ $sc->sub_category_id }}">{{ $sc->sub_category_nm }}</button>
                    @endforeach
                </div>
            </div>
        </section>
		@endif

        <section class="container pb-5">
            <!-- Product Grid - Same as Shop -->
           
                @if(!empty($accessories) && count($accessories) > 0)
			 <div class="row gx-xl-4 g-3 mb-xl-0 mb-md-0 mb-3 shop-catalog-grid" id="accessoriesGrid">
                    @foreach($accessories as $index => $item)
                        <div class="col-6 col-sm-6 col-md-4 col-lg-4 col-xl-3 m-md-b15 m-sm-b0 m-b30" data-category="{{ $item->sub_category_id }}">
                            <div class="shop-card style-1">
                                <a href="{{ url('accessories/' . $item->slug) }}" style="text-decoration:none;">
                                    <div class="dz-media">
                                        <img class="main-img"
                                            src="{{ asset('resources/assets/upload/accessory_img/' . $item->accessory_img) }}" 
                                            alt="{{ $item->accessory_nm }}" 
                                            loading="lazy"
                                            onerror="this.src='https://via.placeholder.com/400x400/ebebec/666666?text=No+Image'">
                                        @if($index < 2)
                                            <div class="product-tag">
                                                <span class="badge">NEW</span>
                                            </div>
                                        @endif
                                    </div>
                                </a>
                                <div class="dz-content">
                                    <h5 class="title">
                                        <a href="{{ url('accessories/' . $item->slug) }}">{{ $item->accessory_nm }}</a>
                                    </h5>
                                    @if(!empty($item->sub_category_nm))
                                        <p class="subtitle">{{ $item->sub_category_nm }}</p>
                                    @endif
                                    <h5 class="price">
                                        @if($item->offer_price > 0 && $item->offer_price < $item->price)
                                            &#8377;{{ number_format($item->offer_price, 2) }}
                                            <span style="text-decoration:line-through; color:#94a3b8; font-size:0.85rem; margin-left:5px;">&#8377;{{ number_format($item->price, 2) }}</span>
                                        @else
                                            &#8377;{{ number_format($item->price, 2) }}
                                        @endif
                                    </h5>
                                    <div class="acc-action-btns">
                                        <button class="btn-add-to-cart-acc" onclick="addAccessoryToCart({{ $item->accessory_id }})" title="Add to Cart">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                                            Add to Cart
                                        </button>
                                        <button class="btn-wishlist-acc" onclick="addAccessoryToWishlist({{ $item->accessory_id }})" title="Wishlist">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
				  </div>
                @else
				
				<style>
				.coming-soon-wrapper{
    background:#fff;
    border-radius:30px;
    padding:80px 30px;
    text-align:center;
    box-shadow:0 10px 40px rgba(0,0,0,0.06);
    border:1px solid #f1f5f9;
    max-width:100%;
    margin:0 auto;
					margin-top: 131px;
}

.coming-soon-icon{
    width:100px;
    height:100px;
    margin:0 auto 25px;
    border-radius:50%;
    background:linear-gradient(135deg,#ff5c8a,#ff9f43);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:42px;
    color:#fff;
    box-shadow:0 15px 35px rgba(255,92,138,.25);
}

.coming-soon-title{
    font-size:42px;
    font-weight:800;
    color:#111827;
    margin-bottom:15px;
    letter-spacing:-1px;
}

.coming-soon-text{
    max-width:650px;
    margin:0 auto 30px;
    color:#64748b;
    font-size:18px;
    line-height:1.8;
}

.coming-soon-badge{
    display:inline-block;
    padding:12px 28px;
    border-radius:50px;
    background:#111827;
    color:#fff;
    font-weight:700;
    letter-spacing:1px;
    text-transform:uppercase;
    font-size:13px;
}

@media(max-width:768px){
    .coming-soon-wrapper{
        padding:60px 20px;
    }

    .coming-soon-title{
        font-size:28px;
    }

    .coming-soon-text{
        font-size:15px;
    }

    .coming-soon-icon{
        width:80px;
        height:80px;
        font-size:34px;
    }
}
				</style>
                    <div class="col-12">
    <div class="coming-soon-wrapper">
        <div class="coming-soon-icon">
            ✨
        </div>

        <h2 class="coming-soon-title">Accessories Coming Soon</h2>

        <p class="coming-soon-text">
            We're curating a beautiful collection of premium accessories for your little ones.
            Stay tuned for exciting new arrivals.
        </p>

        <div class="coming-soon-badge">
            Launching Soon
        </div>
    </div>
</div>
                @endif
           
        </section>

        <section class="belzzo-service-strip">
            <div class="container-fluid">
                <div class="belzzo-service-grid">
                    <div class="belzzo-service-item">
                        <span class="belzzo-service-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7">
                                <path d="M8 18H6a2 2 0 0 1-2-2V8h11l3 4v4a2 2 0 0 1-2 2h-2" />
                                <path d="M4 8V6a2 2 0 0 1 2-2h7v4H4Z" />
                                <circle cx="8" cy="18" r="2" />
                                <circle cx="16" cy="18" r="2" />
                            </svg>
                        </span>
                        <h3 class="belzzo-service-title">Free Delivery</h3>
                        <p class="belzzo-service-text">Across India with cash on delivery</p>
                    </div>
                    <div class="belzzo-service-item">
                        <span class="belzzo-service-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7">
                                <path d="M8 7H4V3" />
                                <path d="M4 7a8 8 0 0 1 13.66-3.66L20 6" />
                                <path d="M16 17h4v4" />
                                <path d="M20 17a8 8 0 0 1-13.66 3.66L4 18" />
                            </svg>
                        </span>
                        <h3 class="belzzo-service-title">Returns &amp; Exchange</h3>
                        <p class="belzzo-service-text">Up to 7 days from delivery</p>
                    </div>
               
                    <div class="belzzo-service-item">
                        <span class="belzzo-service-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7">
                                <path d="M8 10h8" />
                                <path d="M8 14h5" />
                                <path d="M7 4h10a2 2 0 0 1 2 2v12l-3-2-3 2-3-2-3 2V6a2 2 0 0 1 2-2Z" />
                            </svg>
                        </span>
                        <h3 class="belzzo-service-title">Customer Service</h3>
                        <p class="belzzo-service-text">Monday-Friday 10AM-6PM</p>
                    </div>
                </div>
            </div>
        </section>

        <script>
            // Sub Category filtering
            (function () {
                const pills = document.querySelectorAll('.belzzo-category-pill');
                const cards = document.querySelectorAll('.shop-catalog-grid > [class*="col-"]');

                pills.forEach(function (pill) {
                    pill.addEventListener('click', function () {
                        pills.forEach(function (p) { p.classList.remove('active'); });
                        this.classList.add('active');

                        var selected = this.getAttribute('data-category');

                        cards.forEach(function (card) {
                            if (selected === 'all' || card.getAttribute('data-category') == selected) {
                                card.style.display = '';
                            } else {
                                card.style.display = 'none';
                            }
                        });
                    });
                });
            })();

            // Add to Cart
            function addAccessoryToCart(accessoryId) {
                LoaderShow();
                $.ajaxSetup({
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                });
                $.ajax({
                    type: "POST",
                    url: base_url + 'add-to-cart-action',
                    data: {
                        flag: 'Add-Accessory-To-Cart',
                        accessory_id: accessoryId,
                        cart_qty: 1
                    },
                    dataType: "json",
                    success: function(response) {
                        LoaderHide();
                        if (response.status == 1) {
                            try {
                                if (typeof window.openMiniCart === 'function') window.openMiniCart();
                            } catch(e) {}
                            try {
                                var u = new URL(window.location.href);
                                u.searchParams.set('open_bag', '1');
                                setTimeout(function() { window.location.href = u.toString(); }, 1200);
                            } catch(e) {
                                location.reload();
                            }
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function(xhr) {
                        LoaderHide();
                        alert('Something went wrong. Please try again.');
                    }
                });
            }

            // Add to Wishlist
            function addAccessoryToWishlist(accessoryId) {
                $.ajaxSetup({
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                });
                $.ajax({
                    type: "POST",
                    url: base_url + 'add-to-wishlist-action',
                    data: {
                        flag: 'Add-Accessory-To-Wishlist',
                        accessory_id: accessoryId
                    },
                    dataType: "json",
                    success: function(response) {
                        alert(response.message);
                    },
                    error: function(xhr) {
                        alert('Something went wrong. Please try again.');
                    }
                });
            }
        </script>

    </div>
@endsection
