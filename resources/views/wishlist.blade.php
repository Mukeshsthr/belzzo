@section('meta')
    <meta name="description" content="{{ $PageSeo->meta_description ?? '' }}">
    <meta name="keywords" content="{{ $PageSeo->meta_keyword ?? '' }}">
    <meta name="author" content="{{ config('app.name') }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="{{ $PageSeo->meta_title ?? 'My Wishlist' }}">
    <meta property="og:description" content="{{ $PageSeo->meta_description ?? '' }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $PageSeo->meta_title ?? 'My Wishlist' }}">
    <meta name="twitter:description" content="{{ $PageSeo->meta_description ?? '' }}">
@endsection

@extends('include.layout')
@section('content')

{{-- ============================================================
     WISHLIST PAGE STYLES
     ============================================================ --}}
<style>
    :root {
        --wl-primary:    #fe61a0;
        --wl-primary-dark: #fe61a0;
        --wl-primary-light: #fef3c7;
        --wl-bg:         #f5f0ea;
        --wl-card-bg:    #ffffff;
        --wl-text:       #1f2937;
        --wl-muted:      #6b7280;
        --wl-border:     #e5e7eb;
        --wl-radius:     18px;
        --wl-shadow:     0 4px 20px rgba(0,0,0,.07);
        --wl-shadow-hover: 0 12px 36px rgba(0,0,0,.13);
    }

    /* ── Page wrapper ── */
    .wl-page {
        background: var(--wl-bg);
        min-height: 70vh;
        padding: 56px 0 72px;
    }

    /* ── Header ── */
    .wl-header { margin-bottom: 44px; }

    .wl-title {
        font-size: clamp(28px, 4vw, 42px);
        font-weight: 800;
        color: var(--wl-text);
        margin-bottom: 8px;
        line-height: 1.15;
    }

    .wl-title .accent {
        font-style: italic;
        color: var(--wl-primary);
    }

    .wl-subtitle {
        font-size: 15px;
        color: var(--wl-muted);
        max-width: 400px;
        line-height: 1.6;
        margin: 0;
    }

    .wl-count-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--wl-primary-light);
        color: var(--wl-primary-dark);
        font-size: 13px;
        font-weight: 700;
        padding: 5px 14px;
        border-radius: 50px;
        margin-top: 12px;
    }

    /* ── Grid ── */
    .wl-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
    }

    @media (max-width: 1199px) { .wl-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 767px)  { .wl-grid { grid-template-columns: repeat(2, 1fr); gap: 16px; } }
    @media (max-width: 479px)  { .wl-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; } }

    @media (max-width: 767px) {
        .wl-img-wrap {
            aspect-ratio: 4 / 4;
            background: #f4f4f4;
        }

        .wl-product-img {
            object-fit: contain;
            padding: 8px;
        }

        .wl-card-body {
            padding: 10px 12px 14px;
            gap: 4px;
        }

        .wl-product-name {
            font-size: 13px;
        }

        .wl-sell-price {
            font-size: 14px;
        }

        .wl-offer-price {
            font-size: 11px;
        }

        .wl-atc-btn {
            font-size: 12px;
            padding: 9px 10px;
            gap: 5px;
        }

        .wl-instock-ribbon,
        .wl-oos-ribbon {
            font-size: 9px;
            padding: 2px 7px;
            bottom: 7px;
            left: 7px;
        }
    }

    /* ── Card ── */
    .wl-card {
        background: var(--wl-card-bg);
        border-radius: var(--wl-radius);
        box-shadow: var(--wl-shadow);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform .28s ease, box-shadow .28s ease;
        position: relative;
        animation: wlFadeUp .45s ease both;
    }

    .wl-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--wl-shadow-hover);
    }

    /* staggered entrance */
    .wl-card:nth-child(1)  { animation-delay: .05s; }
    .wl-card:nth-child(2)  { animation-delay: .10s; }
    .wl-card:nth-child(3)  { animation-delay: .15s; }
    .wl-card:nth-child(4)  { animation-delay: .20s; }
    .wl-card:nth-child(5)  { animation-delay: .25s; }
    .wl-card:nth-child(6)  { animation-delay: .30s; }
    .wl-card:nth-child(7)  { animation-delay: .35s; }
    .wl-card:nth-child(8)  { animation-delay: .40s; }

    /* ── Image area ── */
    .wl-img-wrap {
        position: relative;
        background: #fafafa;
        border-bottom: 1px solid var(--wl-border);
        overflow: hidden;
        aspect-ratio: 1 / 1;
    }

    .wl-img-wrap a { display: block; height: 100%; }

    .wl-product-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .4s ease;
    }

    .wl-card:hover .wl-product-img { transform: scale(1.05); }

    /* ── Heart / remove button ── */
    .wl-heart-btn {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 36px;
        height: 36px;
        background: #fff;
        border: none;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(0,0,0,.12);
        transition: transform .2s ease, box-shadow .2s ease;
        z-index: 2;
        color: #ef4444;
        font-size: 16px;
        line-height: 1;
    }

    .wl-heart-btn:hover {
        transform: scale(1.15);
        box-shadow: 0 4px 14px rgba(0,0,0,.18);
    }

    .wl-heart-btn.removing {
        animation: wlHeartPop .3s ease forwards;
        pointer-events: none;
    }

    /* ── Out-of-stock ribbon ── */
    .wl-oos-ribbon {
        position: absolute;
        bottom: 10px;
        left: 10px;
        background: rgba(239,68,68,.85);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 50px;
        letter-spacing: .4px;
        text-transform: uppercase;
    }

    /* in-stock badge */
    .wl-instock-ribbon {
        position: absolute;
        bottom: 10px;
        left: 10px;
        background: rgba(16,185,129,.85);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 50px;
        letter-spacing: .4px;
        text-transform: uppercase;
    }

    /* ── Card body ── */
    .wl-card-body {
        padding: 16px 18px 18px;
        display: flex;
        flex-direction: column;
        flex: 1;
        gap: 6px;
    }

    .wl-product-name {
        font-size: 15px;
        font-weight: 700;
        color: var(--wl-text);
        line-height: 1.35;
        text-decoration: none;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .wl-product-name:hover { color: var(--wl-primary); }

    .wl-price-row {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 2px;
    }

    .wl-sell-price {
        font-size: 17px;
        font-weight: 800;
        color: var(--wl-primary);
    }

    .wl-offer-price {
        font-size: 13px;
        color: var(--wl-muted);
        text-decoration: line-through;
    }

    /* ── Add to Cart button ── */
    .wl-atc-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 11px 16px;
        margin-top: auto;
        background: var(--wl-primary);
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        border: none;
        border-radius: 50px;
        cursor: pointer;
        transition: background .22s ease, transform .18s ease, box-shadow .22s ease;
        box-shadow: 0 4px 12px #bb6285;
        text-decoration: none;
        letter-spacing: .2px;
    }

    .wl-atc-btn:hover:not(:disabled) {
        background: var(--wl-primary-dark);
        transform: translateY(-1px);
        box-shadow: 0 6px 18px #bb6285;
        color: #fff;
    }

    .wl-atc-btn:disabled {
        background: #d1d5db;
        box-shadow: none;
        cursor: not-allowed;
        color: #9ca3af;
    }

    .wl-atc-btn .wl-spinner {
        width: 15px;
        height: 15px;
        border: 2px solid rgba(255,255,255,.4);
        border-top-color: #fff;
        border-radius: 50%;
        animation: wlSpin .55s linear infinite;
        display: none;
    }

    .wl-atc-btn.loading .wl-spinner { display: block; }
    .wl-atc-btn.loading .wl-btn-icon,
    .wl-atc-btn.loading .wl-btn-text { opacity: 0; }

    .wl-atc-btn .wl-btn-icon,
    .wl-atc-btn .wl-btn-text { transition: opacity .18s ease; }

    /* ── Empty state ── */
    .wl-empty {
        text-align: center;
        padding: 72px 20px;
        animation: wlFadeUp .5s ease both;
    }

    .wl-empty-illustration {
        width: 200px;
        max-width: 60%;
        margin-bottom: 28px;
        opacity: .85;
    }

    .wl-empty h2 {
        font-size: 26px;
        font-weight: 800;
        color: var(--wl-text);
        margin-bottom: 10px;
    }

    .wl-empty p {
        color: var(--wl-muted);
        font-size: 15px;
        margin-bottom: 28px;
    }

    .wl-shop-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--wl-primary);
        color: #fff;
        padding: 13px 32px;
        border-radius: 50px;
        font-size: 15px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 6px 18px #bb6285;
        transition: background .22s ease, transform .18s ease;
    }

    .wl-shop-btn:hover { background: #ff6aaa; transform: translateY(-2px); color: #fff; }

    /* ── Toast ── */
    .wl-toast-container {
        position: fixed;
        bottom: 28px;
        right: 24px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 10px;
        pointer-events: none;
    }

    .wl-toast {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #1f2937;
        color: #fff;
        padding: 14px 20px;
        border-radius: 14px;
        font-size: 14px;
        font-weight: 600;
        box-shadow: 0 8px 28px rgba(0,0,0,.22);
        animation: wlToastIn .35s ease both;
        pointer-events: all;
        min-width: 220px;
        max-width: 320px;
    }

    .wl-toast.success .wl-toast-icon { color: #10b981; }
    .wl-toast.error   .wl-toast-icon { color: #ef4444; }
    .wl-toast.info    .wl-toast-icon { color: var(--wl-primary); }

    .wl-toast.hiding { animation: wlToastOut .3s ease forwards; }

    .wl-toast-icon { font-size: 18px; flex-shrink: 0; }

    /* ── Animations ── */
    @keyframes wlFadeUp {
        from { opacity: 0; transform: translateY(22px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @keyframes wlHeartPop {
        0%   { transform: scale(1); opacity: 1; }
        50%  { transform: scale(1.4); opacity: .6; }
        100% { transform: scale(0); opacity: 0; }
    }

    @keyframes wlSpin {
        to { transform: rotate(360deg); }
    }

    @keyframes wlToastIn {
        from { opacity: 0; transform: translateX(40px); }
        to   { opacity: 1; transform: translateX(0); }
    }

    /* ── Card remove animation ── */
    .wl-card.removing-card {
        animation: wlCardRemove .4s ease forwards;
        pointer-events: none;
    }

    @keyframes wlCardRemove {
        to { opacity: 0; transform: scale(.88) translateY(-8px); }
    }
</style>

{{-- ============================================================
     WISHLIST PAGE HTML
     ============================================================ --}}
<div class="wl-page" style="background:#FDFEFF!important;">
    <div class="container">

        {{-- ── Header ── --}}
        <div class="wl-header">
            <h1 class="wl-title">My <span class="accent">Wishlist</span></h1>
            <p class="wl-subtitle">Save your favorite products for later. Shop when you're ready.</p>

            @if ($WishlistData->isNotEmpty())
                <span class="wl-count-badge" id="wl-count-badge">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="currentColor" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314z"/>
                    </svg>
                    <span id="wl-count-text">{{ $WishlistData->count() }} {{ $WishlistData->count() === 1 ? 'item' : 'items' }} saved</span>
                </span>
            @endif
        </div>

        {{-- ── Grid / Empty state ── --}}
        @if ($WishlistData->isNotEmpty())
            <div class="wl-grid" id="wl-grid" >
                @foreach ($WishlistData as $row)
                        @php
                            $isAccessory = !empty($row->accessory_id) || (!empty($row->is_accessory) && $row->is_accessory == 1);

                            if ($isAccessory) {
                                $imgSrc = !empty($row->display_thumbnail_img)
                                    ? config('app.url') . 'resources/assets/upload/accessory_img/' . $row->display_thumbnail_img
                                    : config('app.url') . 'resources/assets/images/no-image.png';
                                $inStock = $row->status == 1;
                                $hasSell = true; // accessory entries are addable when in stock
                                $offerPrice = !empty($row->offer_price) ? $row->offer_price : null;
                            } else {
                                $imgSrc = !empty($row->display_thumbnail_img)
                                    ? config('app.url') . 'resources/assets/upload/product_thumbnail_img/' . $row->display_thumbnail_img
                                    : config('app.url') . 'resources/assets/images/no-image.png';
                                $inStock = $row->status == 1;
                                $hasSell = !empty($row->product_sell_id);
                                $offerPrice = !empty($row->offer_price) ? $row->offer_price : null;
                            }
                        @endphp

                    <div class="wl-card"
                        id="wl-card-{{ $row->wishlist_id }}"
                        data-wishlist-id="{{ $row->wishlist_id }}"
                        data-product-id="{{ $row->product_id }}"
                        data-accessory-id="{{ $row->accessory_id ?? '' }}"
                        data-product-sell-id="{{ $row->product_sell_id ?? '' }}"
                        data-sell-price="{{ $row->sell_price ?? 0 }}"
                        data-is-accessory="{{ $row->is_accessory ?? 0 }}">

                        {{-- Image --}}
                        <div class="wl-img-wrap">
                            <a href="{{ $isAccessory ? url('accessories/' . ($row->display_slug ?? '')) : url('product-details/' . ($row->display_slug ?? '')) }}">
                                <img src="{{ $imgSrc }}"
                                     alt="{{ $row->display_nm ?? $row->product_nm }}"
                                     class="wl-product-img"
                                     loading="lazy">
                            </a>

                            {{-- Heart / Remove --}}
                            <button class="wl-heart-btn"
                                    title="Remove from wishlist"
                                    onclick="removeFromWishlist({{ $row->wishlist_id }}, this)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314z"/>
                                </svg>
                            </button>

                            {{-- Stock ribbon --}}
                            @if ($inStock)
                                <span class="wl-instock-ribbon">In Stock</span>
                            @else
                                <span class="wl-oos-ribbon">Out of Stock</span>
                            @endif
                        </div>

                        {{-- Body --}}
                        <div class="wl-card-body">
                            <a href="{{ $isAccessory ? url('accessories/' . ($row->display_slug ?? '')) : url('product-details/' . ($row->display_slug ?? '')) }}" class="wl-product-name">
                                {{ $row->display_nm ?? $row->product_nm }}
                            </a>

                            <div class="wl-price-row">
                                <span class="wl-sell-price">₹{{ number_format($row->sell_price ?? 0, 2) }}</span>
                                @if ($offerPrice && $offerPrice != $row->sell_price)
                                    <span class="wl-offer-price">₹{{ number_format($offerPrice, 2) }}</span>
                                @endif
                            </div>

                            {{-- Add to Cart --}}
                            @if ($inStock && ($hasSell || (!empty($row->is_accessory) && $row->is_accessory == 1)))
                                @if (!empty($row->is_accessory) && $row->is_accessory == 1)
                                    <button class="wl-atc-btn"
                                            title="Add to Cart"
                                            onclick="addAccessoryToCartFromWishlist(this, {{ $row->accessory_id }}, {{ $row->sell_price ?? 0 }})">
                                        <span class="wl-spinner"></span>
                                        <svg class="wl-btn-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM3.102 4l1.313 7h8.17l1.313-7H3.102zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                                        </svg>
                                        <span class="wl-btn-text">Add to Cart</span>
                                    </button>
                                @else
                                    <button class="wl-atc-btn"
                                            title="Add to Cart"
                                            onclick="addToCartFromWishlist(this, {{ $row->product_id }}, {{ $row->product_sell_id }}, {{ $row->sell_price ?? 0 }})">
                                        <span class="wl-spinner"></span>
                                        <svg class="wl-btn-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM3.102 4l1.313 7h8.17l1.313-7H3.102zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                                        </svg>
                                        <span class="wl-btn-text">Add to Cart</span>
                                    </button>
                                @endif
                            @else
                                <button class="wl-atc-btn" disabled>
                                    <svg class="wl-btn-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM3.102 4l1.313 7h8.17l1.313-7H3.102z"/>
                                    </svg>
                                    <span class="wl-btn-text">Unavailable</span>
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

        @else
            {{-- ── Empty state ── --}}
            <div class="wl-empty" id="wl-empty-state">
                <img src="{{ config('app.url') }}resources/assets/images/Empty-wishlist.png"
                     class="wl-empty-illustration"
                     alt="Empty Wishlist"
                     onerror="this.style.display='none'">
                <h2>Your wishlist is empty</h2>
                <p>Browse our collection and save items you love — they'll be waiting here for you.</p>
                <a href="{{ config('app.url') }}" class="wl-shop-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M2.97 1.35A1 1 0 0 1 3.73 1h8.54a1 1 0 0 1 .76.35l2.609 3.044A1.5 1.5 0 0 1 16 5.37v.255a2.375 2.375 0 0 1-4.25 1.458A2.371 2.371 0 0 1 9.875 8 2.37 2.37 0 0 1 8 7.083 2.37 2.37 0 0 1 6.125 8a2.37 2.37 0 0 1-1.875-.917A2.375 2.375 0 0 1 0 5.625V5.37a1.5 1.5 0 0 1 .361-.976l2.61-3.045zm1.78 4.275a1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0 1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0 1.375 1.375 0 1 0 2.75 0V5.37a.5.5 0 0 0-.12-.325L12.27 2H3.73L1.12 5.045A.5.5 0 0 0 1 5.37v.255a1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0zM1.5 8.5A.5.5 0 0 1 2 9v6h1v-5a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v5h6V9a.5.5 0 0 1 1 0v6h.5a.5.5 0 0 1 0 1H.5a.5.5 0 0 1 0-1H1V9a.5.5 0 0 1 .5-.5zM4 15h3v-5H4v5zm5-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1v-3zm3 0h-2v3h2v-3z"/>
                    </svg>
                    Continue Shopping
                </a>
            </div>
        @endif

    </div>{{-- /container --}}
</div>{{-- /wl-page --}}

{{-- ── Toast container ── --}}
<div class="wl-toast-container" id="wl-toast-container" aria-live="polite"></div>

{{-- ============================================================
     WISHLIST PAGE SCRIPTS
     ============================================================ --}}
<script>
(function () {
    'use strict';

    /* ─── Wishlist item count tracker ─── */
    var wishlistCount = {{ $WishlistData->count() }};

 

    /* ────────────────────────────────────────────────────────
       updateCountBadge()
    ──────────────────────────────────────────────────────── */
    function updateCountBadge() {
        if (wishlistCount <= 0) {
            $('#wl-count-badge').hide();
            /* show empty state */
            $('#wl-grid').hide();
            if ($('#wl-empty-state').length === 0) {
                var emptyHtml = '<div class="wl-empty" id="wl-empty-state">' +
                    '<h2>Your wishlist is empty</h2>' +
                    '<p>Browse our collection and save items you love.</p>' +
                    '<a href="{{ config('app.url') }}" class="wl-shop-btn">Continue Shopping</a>' +
                    '</div>';
                $('.wl-page .container').append(emptyHtml);
            }
        } else {
            var label = wishlistCount + ' ' + (wishlistCount === 1 ? 'item' : 'items') + ' saved';
            $('#wl-count-text').text(label);
        }
    }

    /* ────────────────────────────────────────────────────────
       removeFromWishlist(wishlistId, btn)
    ──────────────────────────────────────────────────────── */
    window.removeFromWishlist = function (wishlistId, btn) {
        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        var $btn  = $(btn);
        var $card = $('#wl-card-' + wishlistId);

        $btn.addClass('removing');

        $.ajax({
            url:  '{{ url('add-to-wishlist-action') }}',
            type: 'POST',
            data: { flag: 'Remove-Wishlist', wishlist_id: wishlistId },
            headers: { 'X-CSRF-TOKEN': csrfToken },
            success: function (res) {
                if (res.status === 1) {
                    $card.addClass('removing-card');
                    setTimeout(function () {
                        $card.remove();
                        wishlistCount--;
                        updateCountBadge();
                    }, 420);
                    showToast('Removed from wishlist', 'info');

                    /* ── Decrement header wishlist badge ── */
                    var $wlBadge = $('.wishlist-btn .badge-count');
                    var wlVal = parseInt($wlBadge.text(), 10) || 0;
                    $wlBadge.text(Math.max(0, wlVal - 1));
                } else {
                    $btn.removeClass('removing');
                    showToast(res.message || 'Something went wrong!', 'error');
                }
            },
            error: function () {
                $btn.removeClass('removing');
                showToast('Network error. Please try again.', 'error');
            }
        });
    };

     
    /* ────────────────────────────────────────────────────────
       addToCartFromWishlist(btn, productId, productSellId, price)
    ──────────────────────────────────────────────────────── */
    window.addToCartFromWishlist = function (btn, productId, productSellId, price) {
        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        var $btn = $(btn);
        $btn.addClass('loading').prop('disabled', true);

        /* Grab product info from the card for the temp drawer item */
        var $card    = $btn.closest('.wl-card');
        var imgSrc   = $card.find('.wl-product-img').attr('src') || '';
        var itemName = $card.find('.wl-product-name').text().trim();
        var itemPrice = $card.find('.wl-sell-price').text().trim();

        $.ajax({
            url:  '{{ url('add-to-cart-action') }}',
            type: 'POST',
            data: {
                flag:            'Add-To-Cart',
                product_id:      productId,
                product_sell_id: productSellId,
                qty_price:       price,
                total_qty_price: price,
                cart_qty:        1
            },
            headers: { 'X-CSRF-TOKEN': csrfToken },
            success: function (res) {
                $btn.removeClass('loading').prop('disabled', false);
                if (res.status === 1) {
                    showToast('Added to cart successfully!', 'success');

                    /* ── Increment header cart badge ── */
                    var $cartBadge = $('.cart-btn .badge-count');
                    var cartVal = parseInt($cartBadge.text(), 10) || 0;
                    $cartBadge.text(cartVal + 1);

                    /* ── Open cart drawer immediately ── */
                    try {
                        if (typeof window.openMiniCart === 'function') {
                            window.openMiniCart();
                        }
                    } catch (e) {
                        console.error('openMiniCart error', e);
                    }

                    /* ── Inject temporary cart item so drawer shows feedback at once ── */
                    try {
                        var container = document.querySelector('.belzzo-cart-items');
                        if (container) {
                            var tempId  = 'temp-wl-' + Date.now();
                            var article = document.createElement('article');
                            article.className = 'belzzo-cart-item';
                            article.id = tempId;
                            article.innerHTML =
                                '<a href="#" class="belzzo-item-image-wrap">' +
                                    '<img class="belzzo-item-image" src="' + imgSrc + '" alt="' + itemName + '" loading="lazy">' +
                                '</a>' +
                                '<div class="belzzo-item-details">' +
                                    '<div class="belzzo-item-header">' +
                                        '<h4 class="belzzo-item-name">' + itemName + '</h4>' +
                                        '<button type="button" class="belzzo-item-remove" aria-label="Remove" onclick="this.closest(\'.belzzo-cart-item\')?.remove()"><i class="fa fa-times"></i></button>' +
                                    '</div>' +
                                    '<div class="belzzo-item-footer">' +
                                        '<span class="belzzo-item-price">' + itemPrice + '</span>' +
                                        '<div class="belzzo-qty-control">' +
                                            '<span class="belzzo-qty-number">1</span>' +
                                        '</div>' +
                                    '</div>' +
                                '</div>';
                            container.insertAdjacentElement('afterbegin', article);
                        }
                    } catch (e) {
                        console.error('temp cart item inject error', e);
                    }

                    /* ── Reload with open_bag=1 so server cart is fully reflected ── */
                    try {
                        var u = new URL(window.location.href);
                        u.searchParams.set('open_bag', '1');
                        setTimeout(function () { window.location.href = u.toString(); }, 1400);
                    } catch (e) { /* ignore */ }

                } else {
                    showToast(res.message || 'Something went wrong!', 'error');
                }
            },
            error: function () {
                $btn.removeClass('loading').prop('disabled', false);
                showToast('Network error. Please try again.', 'error');
            }
        });
    };

   

    /* ────────────────────────────────────────────────────────
       addAccessoryToCartFromWishlist(btn, accessoryId, price)
    ──────────────────────────────────────────────────────── */
    window.addAccessoryToCartFromWishlist = function (btn, accessoryId, price) {
        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        var $btn = $(btn);
        $btn.addClass('loading').prop('disabled', true);

        /* Grab item info from the card for the temp drawer item */
        var $card    = $btn.closest('.wl-card');
        var imgSrc   = $card.find('.wl-product-img').attr('src') || '';
        var itemName = $card.find('.wl-product-name').text().trim();
        var itemPrice = $card.find('.wl-sell-price').text().trim();

        $.ajax({
            url:  '{{ url('add-to-cart-action') }}',
            type: 'POST',
            data: {
                flag: 'Add-Accessory-To-Cart',
                accessory_id: accessoryId,
                qty_price: price,
                total_qty_price: price,
                cart_qty: 1
            },
            headers: { 'X-CSRF-TOKEN': csrfToken },
            success: function (res) {
                $btn.removeClass('loading').prop('disabled', false);
                if (res.status === 1) {
                    showToast('Accessory added to cart!', 'success');

                    var $cartBadge = $('.cart-btn .badge-count');
                    var cartVal = parseInt($cartBadge.text(), 10) || 0;
                    $cartBadge.text(cartVal + 1);

                    try {
                        if (typeof window.openMiniCart === 'function') {
                            window.openMiniCart();
                        }
                    } catch (e) { console.error(e); }

                    try {
                        var container = document.querySelector('.belzzo-cart-items');
                        if (container) {
                            var tempId  = 'temp-wl-' + Date.now();
                            var article = document.createElement('article');
                            article.className = 'belzzo-cart-item';
                            article.id = tempId;
                            article.innerHTML =
                                '<a href="#" class="belzzo-item-image-wrap">' +
                                    '<img class="belzzo-item-image" src="' + imgSrc + '" alt="' + itemName + '" loading="lazy">' +
                                '</a>' +
                                '<div class="belzzo-item-details">' +
                                    '<div class="belzzo-item-header">' +
                                        '<h4 class="belzzo-item-name">' + itemName + '</h4>' +
                                        '<button type="button" class="belzzo-item-remove" aria-label="Remove" onclick="this.closest(\'.belzzo-cart-item\')?.remove()"><i class="fa fa-times"></i></button>' +
                                    '</div>' +
                                    '<div class="belzzo-item-footer">' +
                                        '<span class="belzzo-item-price">' + itemPrice + '</span>' +
                                        '<div class="belzzo-qty-control">' +
                                            '<span class="belzzo-qty-number">1</span>' +
                                        '</div>' +
                                    '</div>' +
                                '</div>';
                            container.insertAdjacentElement('afterbegin', article);
                        }
                    } catch (e) { console.error('temp cart item inject error', e); }

                    try {
                        var u = new URL(window.location.href);
                        u.searchParams.set('open_bag', '1');
                        setTimeout(function () { window.location.href = u.toString(); }, 1400);
                    } catch (e) { /* ignore */ }

                } else {
                    showToast(res.message || 'Something went wrong!', 'error');
                }
            },
            error: function () {
                $btn.removeClass('loading').prop('disabled', false);
                showToast('Network error. Please try again.', 'error');
            }
        });
    };

})();
</script>


    <!-- Features Section -->
    @include('components.features-section')

@endsection

