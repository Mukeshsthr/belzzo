@extends('include.layout')

@section('meta')
    <meta name="description" content="{{ $accessory->accessory_nm }} - Accessories">
    <meta name="keywords" content="{{ $accessory->accessory_nm }}, accessories, belzzo">
    <meta name="author" content="{{ config('app.name') }}">
    <meta name="robots" content="index, follow">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="{{ $accessory->accessory_nm }}">
    <meta property="og:description" content="{{ $accessory->description ?? $accessory->accessory_nm }}">
    <meta property="og:type" content="product">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ config('app.url') }}resources/assets/upload/accessory_img/{{ $accessory->accessory_img ?? '' }}">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $accessory->accessory_nm }}">
    <meta name="twitter:description" content="{{ $accessory->description ?? $accessory->accessory_nm }}">
    <meta name="twitter:image" content="{{ config('app.url') }}resources/assets/upload/accessory_img/{{ $accessory->accessory_img ?? '' }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
@endsection

@section('content')

    <style>
        .product-detail-v2 {
            --pd-accent: #ff4f8b;
            --pd-orange: #fb4d21;
            --pd-ink: #18223b;
            --pd-muted: #6d7a96;
            --pd-line: #dce4f1;
            --pd-teal: #0097a7;
            background: radial-gradient(circle at top right, rgba(255, 79, 139, 0.08), transparent 24%), #ffffff;
            color: var(--pd-ink);
        }

        .product-detail-v2 .pd-shell {
            width: min(1240px, calc(100% - 32px));
            margin: 0 auto;
            padding: 28px 0 64px;
        }

        .product-detail-v2 .pd-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 28px;
            color: var(--pd-muted);
            font-size: 15px;
            font-weight: 600;
        }

        .product-detail-v2 .pd-breadcrumb a {
            color: var(--pd-muted);
            text-decoration: none;
        }

        .product-detail-v2 .pd-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.10fr) minmax(360px, 0.85fr);
            gap: 60px;
            align-items: start;
        }

        .product-detail-v2 .pd-gallery-column {
            display: grid;
            gap: 16px;
        }

        .product-detail-v2 .pd-hero-image,
        .product-detail-v2 .pd-related-card .pd-related-media {
            border-radius: 24px;
            overflow: hidden;
            background: linear-gradient(145deg, #fafafa, #edf2f8);
        }

        .product-detail-v2 .pd-hero-image {
            min-height: 560px;
            cursor: crosshair;
            position: relative;
        }

        .pd-hero-outer {
            position: relative;
        }

        .pd-zoom-lens {
            display: none;
            position: absolute;
            border: 2px solid rgba(255,255,255,0.85);
            background: rgba(255,255,255,0.18);
            backdrop-filter: blur(1px);
            border-radius: 8px;
            box-shadow: 0 0 0 1px rgba(0,0,0,0.14), 0 4px 16px rgba(0,0,0,0.2);
            pointer-events: none;
            z-index: 10;
            width: 140px;
            height: 140px;
        }

        .pd-zoom-panel {
            display: none;
            position: absolute;
            left: calc(100% + 18px);
            top: 0;
            bottom: 0;
            width: 520px;
            min-height: 440px;
            background: #fafafa no-repeat center center;
            background-size: 0 0;
            border-radius: 20px;
            box-shadow: 0 8px 40px rgba(0,0,0,0.16);
            overflow: hidden;
            z-index: 100;
            pointer-events: none;
            border: 1px solid #e8edf5;
        }

        @media (max-width: 1399.98px) { .pd-zoom-panel { width: 360px; } }
        @media (max-width: 1199.98px) { .pd-zoom-panel { width: 300px; } }
        @media (max-width: 767.98px)  { .pd-zoom-panel { display: none !important; } .pd-zoom-lens { display: none !important; } }

        .product-detail-v2 .pd-hero-image img,
        .product-detail-v2 .pd-related-card img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: contain;
        }

        .product-detail-v2 .pd-summary {
            position: sticky;
            top: 118px;
        }

        .product-detail-v2 .pd-kicker {
            margin: 6px 0 14px;
            color: var(--pd-accent);
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .product-detail-v2 .pd-title {
            margin: 0;
            font-size: clamp(40px, 4vw, 62px);
            line-height: 0.96;
            font-weight: 900;
            text-transform: uppercase;
        }

        .product-detail-v2 .pd-price-row {
            display: flex;
            align-items: baseline;
            gap: 12px;
            flex-wrap: wrap;
            margin: 18px 0 22px;
        }

        .product-detail-v2 .pd-sale-price {
            font-size: 42px;
            font-weight: 900;
            color: #0b1624;
            line-height: 1;
            display: inline-block;
        }

        .product-detail-v2 .pd-original-price {
            color: #98a3b3;
            font-size: 16px;
            font-weight: 700;
            text-decoration: line-through;
            margin-left: 8px;
            display: inline-block;
            vertical-align: middle;
            opacity: 0.95;
        }

        .product-detail-v2 .pd-discount-badge {
            padding: 8px 14px;
            border-radius: 999px;
            background: #ffe4ef;
            color: var(--pd-accent);
            font-size: 18px;
            font-weight: 800;
            line-height: 1;
        }

        .acc-stock-label { margin: 0 0 20px; font-size: 16px; font-weight: 700; }
        .acc-stock-label.in-stock  { color: #16a34a; }
        .acc-stock-label.low-stock { color: #ea580c; }
        .acc-stock-label.out-stock { color: #dc2626; }

        .acc-qty-wrap { display: flex; align-items: center; gap: 1rem; margin-bottom: 24px; }
        .acc-qty-wrap label { font-weight: 900; font-size: 15px; letter-spacing: 0.06em; text-transform: uppercase; color: var(--pd-ink); }
        .acc-qty-control { display: flex; align-items: center; border: 1px solid var(--pd-line); border-radius: 8px; overflow: hidden; }
        .acc-qty-btn { width: 44px; height: 44px; border: none; background: #f8fafc; font-size: 1.3rem; font-weight: 700; cursor: pointer; color: var(--pd-ink); transition: background 0.2s; }
        .acc-qty-btn:hover { background: #e2e8f0; }
        .acc-qty-input { width: 54px; height: 44px; border: none; text-align: center; font-weight: 700; font-size: 1rem; outline: none; }

        .product-detail-v2 .pd-action-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 220px);
            gap: 16px;
            margin-bottom: 34px;
        }

        .product-detail-v2 .pd-cart-btn,
        .product-detail-v2 .pd-wishlist-btn {
            min-height: 62px;
            border-radius: 0;
            font-size: 18px;
            font-weight: 900;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            cursor: pointer;
        }

        .product-detail-v2 .pd-cart-btn { border: 0; background: var(--pd-orange); color: #fff; }
        .product-detail-v2 .pd-cart-btn:hover { background: var(--pd-accent); }
        .product-detail-v2 .pd-wishlist-btn { border: 1px solid var(--pd-teal); background: #fff; color: var(--pd-teal); }
        .product-detail-v2 .pd-wishlist-btn:hover { background: #e0f7fa; }

        .product-detail-v2 .pd-block-title { margin: 0 0 14px; font-size: 20px; font-weight: 900; }

        .product-detail-v2 .pd-pin-box {
            display: flex;
            align-items: center;
            border: 1px solid #cad5e5;
            border-radius: 8px;
            overflow: hidden;
            background: #fff;
        }

        .product-detail-v2 .pd-pin-box input {
            flex: 1;
            min-height: 56px;
            border: 0;
            padding: 0 16px;
            font-size: 18px;
            background: transparent;
        }

        .product-detail-v2 .pd-pin-box button {
            min-width: 92px;
            border: 0;
            background: #fff;
            color: var(--pd-teal);
            font-size: 15px;
            font-weight: 900;
            text-transform: uppercase;
            cursor: pointer;
        }

        .product-detail-v2 .pd-policy-box {
            display: flex;
            gap: 16px;
            margin-top: 18px;
            padding: 18px 20px;
            border: 1px solid #e2e9f2;
            border-radius: 8px;
            background: #fff;
            color: var(--pd-muted);
            font-size: 16px;
            line-height: 1.5;
        }

        .product-detail-v2 .pd-policy-icon { flex: 0 0 24px; color: #475569; font-size: 24px; line-height: 1; }

        .product-detail-v2 .pd-accordion { margin-top: 30px; border-top: 1px solid var(--pd-line); }
        .product-detail-v2 .pd-accordion-item { border-bottom: 1px solid var(--pd-line); }
        .product-detail-v2 .pd-accordion-button {
            width: 100%; display: flex; justify-content: space-between; align-items: center; gap: 14px;
            padding: 20px 0; border: 0; background: transparent;
            font-size: 18px; font-weight: 900; text-transform: uppercase; cursor: pointer;
        }
        .product-detail-v2 .pd-accordion-button span:last-child { font-size: 24px; line-height: 1; transition: transform 0.3s; }
        .product-detail-v2 .pd-accordion-item.active .pd-accordion-button span:last-child { transform: rotate(45deg); }
        .product-detail-v2 .pd-accordion-body { display: none; padding: 0 0 20px; color: #516079; font-size: 16px; line-height: 1.8; }
        .product-detail-v2 .pd-accordion-item.active .pd-accordion-body { display: block; }

        .product-detail-v2 .pd-related { margin-top: 86px; }

        .product-detail-v2 .pd-section-title {
            margin: 0 0 28px;
            font-size: clamp(28px, 2.6vw, 46px);
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .product-detail-v2 .pd-related-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 22px;
        }

        .product-detail-v2 .pd-related-card { text-decoration: none; color: inherit; }

        .product-detail-v2 .pd-related-card .pd-related-media {
            aspect-ratio: 0.84;
            margin-bottom: 16px;
        }

        .product-detail-v2 .pd-related-name { margin: 0 0 4px; font-size: 22px; font-weight: 900; text-transform: uppercase; }
        .product-detail-v2 .pd-related-price { color: var(--pd-muted); font-size: 16px; font-weight: 800; }

        /* Mobile gallery */
        .pd-mobile-gallery { display: none; }
        .pd-mobile-gallery-track {
            display: flex; overflow-x: auto; scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch; scrollbar-width: none; border-radius: 20px;
        }
        .pd-mobile-gallery-track::-webkit-scrollbar { display: none; }
        .pd-mobile-gallery-slide {
            flex: 0 0 100%; scroll-snap-align: start; aspect-ratio: 1 / 1;
            background: linear-gradient(145deg, #fafafa, #edf2f8);
        }
        .pd-mobile-gallery-slide img { width: 100%; height: 100%; object-fit: contain; display: block; }
        .pd-mobile-gallery-dots { display: flex; justify-content: center; gap: 6px; margin-top: 10px; }
        .pd-mg-dot { width: 7px; height: 7px; border-radius: 50%; background: #d1d9e6; transition: background 0.2s, transform 0.2s; cursor: pointer; }
        .pd-mg-dot.active { background: #ff4f8b; transform: scale(1.35); }

        /* Lightbox */
        .pd-lightbox-overlay {
            position: fixed; inset: 0; z-index: 999999; background: rgba(0,0,0,0.93);
            display: flex; align-items: center; justify-content: center;
            opacity: 0; visibility: hidden; transition: opacity 0.28s, visibility 0.28s;
        }
        .pd-lightbox-overlay.active { opacity: 1; visibility: visible; }
        .pd-lightbox-inner { position: relative; width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; overflow: hidden; }
        .pd-lb-track { display: flex; width: 100%; align-items: center; will-change: transform; transition: transform 0.3s ease; }
        .pd-lb-slide { flex: 0 0 100%; display: flex; align-items: center; justify-content: center; padding: 60px 20px 90px; box-sizing: border-box; }
        .pd-lb-slide img { max-width: 100%; max-height: calc(100vh - 160px); object-fit: contain; border-radius: 10px; user-select: none; -webkit-user-drag: none; transform-origin: center center; transition: transform 0.2s ease; }
        .pd-lb-slide.is-zoomed img { cursor: grab; }
        .pd-lb-slide.is-dragging img { cursor: grabbing; transition: none !important; }
        .pd-lb-close { position: absolute; top: 14px; right: 14px; z-index: 2; width: 44px; height: 44px; border: 0; border-radius: 50%; background: rgba(255,255,255,0.15); color: #fff; font-size: 26px; line-height: 1; cursor: pointer; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(6px); transition: background 0.2s; }
        .pd-lb-close:hover { background: rgba(255,255,255,0.28); }
        .pd-lb-counter { position: absolute; top: 20px; left: 50%; transform: translateX(-50%); color: rgba(255,255,255,0.7); font-size: 13px; font-weight: 700; letter-spacing: 0.08em; pointer-events: none; }
        .pd-lb-arrow { position: absolute; top: 50%; transform: translateY(-50%); width: 44px; height: 44px; border: 0; border-radius: 50%; background: rgba(255,255,255,0.15); color: #fff; font-size: 28px; cursor: pointer; z-index: 2; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(6px); transition: background 0.2s; }
        .pd-lb-arrow:hover { background: rgba(255,255,255,0.28); }
        .pd-lb-arrow.lb-prev { left: 12px; }
        .pd-lb-arrow.lb-next { right: 12px; }
        .pd-lb-thumbs { position: absolute; bottom: 14px; left: 0; right: 0; display: flex; justify-content: center; gap: 8px; padding: 0 16px; overflow-x: auto; scrollbar-width: none; }
        .pd-lb-thumbs::-webkit-scrollbar { display: none; }
        .pd-lb-thumb { flex: 0 0 54px; width: 54px; height: 54px; border-radius: 8px; overflow: hidden; border: 2px solid rgba(255,255,255,0.2); cursor: pointer; transition: border-color 0.2s; }
        .pd-lb-thumb.active { border-color: #ff4f8b; }
        .pd-lb-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .pd-lb-zoom { position: absolute; top: 14px; right: 68px; z-index: 2; width: 44px; height: 44px; border: 0; border-radius: 50%; background: rgba(255,255,255,0.15); color: #fff; font-size: 24px; font-weight: 300; line-height: 1; cursor: pointer; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(6px); transition: background 0.2s; }
        .pd-lb-zoom:hover { background: rgba(255,255,255,0.28); }
        .pd-lb-zoom.active { background: rgba(255,79,139,0.55); }
        .pd-lb-zoom-badge { position: absolute; top: 68px; right: 14px; z-index: 2; background: rgba(0,0,0,0.55); color: #fff; font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: 99px; pointer-events: none; opacity: 0; visibility: hidden; transition: opacity 0.25s, visibility 0.25s; }
        .pd-lb-zoom-badge.visible { opacity: 1; visibility: visible; }

        @media (max-width: 1199.98px) {
            .product-detail-v2 .pd-layout { grid-template-columns: 1fr; gap: 34px; }
            .product-detail-v2 .pd-summary { position: static; }
            .product-detail-v2 .pd-hero-image { min-height: 400px; }
            .product-detail-v2 .pd-related-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 767.98px) {
            .product-detail-v2 .pd-shell { width: min(100% - 22px, 1240px); padding: 18px 0 52px; }
            .pd-mobile-gallery { display: block; }
            .product-detail-v2 .pd-hero-image { display: none; }
            .product-detail-v2 .pd-related-grid { display: flex; flex-wrap: nowrap; overflow-x: auto; scroll-snap-type: x mandatory; -webkit-overflow-scrolling: touch; gap: 14px; scrollbar-width: none; padding-bottom: 6px; }
            .product-detail-v2 .pd-related-grid::-webkit-scrollbar { display: none; }
            .product-detail-v2 .pd-related-card { flex: 0 0 58vw; max-width: 220px; scroll-snap-align: start; }
            .product-detail-v2 .pd-action-row { grid-template-columns: 1fr; }
            .product-detail-v2 .pd-title { font-size: 38px; }
            .product-detail-v2 .pd-sale-price { font-size: 30px; }
        }
    </style>

    <div class="page-content product-detail-v2">
        <div class="pd-shell">

            @php
                // Build full gallery: main image first, then extra gallery images
                $allGalleryImages = collect();
                $allGalleryImages->push(['src' => asset('resources/assets/upload/accessory_img/' . $accessory->accessory_img), 'alt' => $accessory->accessory_nm]);
                foreach (($accessoryGalleryImages ?? collect([])) as $gi) {
                    $allGalleryImages->push(['src' => asset('resources/assets/upload/accessory_img/' . $gi->image_nm), 'alt' => $accessory->accessory_nm]);
                }
            @endphp

            <nav class="pd-breadcrumb" aria-label="breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <span>&rsaquo;</span>
                <a href="{{ url('/accessories') }}">Accessories</a>
                @if($accessory->sub_category_nm)
                    <span>&rsaquo;</span>
                    <span>{{ $accessory->sub_category_nm }}</span>
                @endif
                <span>&rsaquo;</span>
                <span>{{ $accessory->accessory_nm }}</span>
            </nav>

            <div class="pd-layout">
                <div class="pd-gallery-column">
                    {{-- Mobile gallery --}}
                    <div class="pd-mobile-gallery" id="pdMobileGallery">
                        <div class="pd-mobile-gallery-track" id="pdMobileGalleryTrack">
                            @foreach($allGalleryImages as $gi)
                            <div class="pd-mobile-gallery-slide" style="cursor:zoom-in;" onclick="if(window.pdOpenLightbox) window.pdOpenLightbox({{ $loop->index }})">
                                <img src="{{ $gi['src'] }}" alt="{{ $gi['alt'] }}"
                                     onerror="this.src='https://via.placeholder.com/600x600/edf2f8/1f2937?text=No+Image'">
                            </div>
                            @endforeach
                        </div>
                        <div class="pd-mobile-gallery-dots" id="pdMobileGalleryDots">
                            @foreach($allGalleryImages as $gi)
                            <span class="pd-mg-dot {{ $loop->first ? 'active' : '' }}"></span>
                            @endforeach
                        </div>
                    </div>

                    {{-- Lightbox --}}
                    <div class="pd-lightbox-overlay" id="pdLightbox" role="dialog" aria-modal="true" aria-label="Image gallery">
                        <div class="pd-lightbox-inner">
                            <button class="pd-lb-close" id="pdLbClose" aria-label="Close">&times;</button>
                            <button class="pd-lb-zoom" id="pdLbZoom" aria-label="Zoom in" title="Zoom in">&#43;</button>
                            <span class="pd-lb-zoom-badge" id="pdLbZoomBadge"></span>
                            <span class="pd-lb-counter" id="pdLbCounter"></span>
                            <button class="pd-lb-arrow lb-prev" id="pdLbPrev" aria-label="Previous">&#8249;</button>
                            <div class="pd-lb-track" id="pdLbTrack"></div>
                            <button class="pd-lb-arrow lb-next" id="pdLbNext" aria-label="Next">&#8250;</button>
                            <div class="pd-lb-thumbs" id="pdLbThumbs"></div>
                        </div>
                    </div>

                    {{-- Desktop: thumbnail strip + hero --}}
                    <div class="pd-hero-outer" id="pdHeroOuter" style="display:flex;gap:12px;align-items:flex-start;">
                        {{-- Thumbnail strip (hidden when only 1 image) --}}
                        @if($allGalleryImages->count() > 1)
                        <div id="pdThumbStrip" style="display:flex;flex-direction:column;gap:8px;flex-shrink:0;">
                            @foreach($allGalleryImages as $gi)
                            <div class="pd-thumb-item {{ $loop->first ? 'active' : '' }}"
                                 data-src="{{ $gi['src'] }}"
                                 data-idx="{{ $loop->index }}"
                                 onclick="switchMainImage(this)"
                                 style="width:72px;height:72px;border-radius:10px;overflow:hidden;cursor:pointer;border:2px solid {{ $loop->first ? '#ff4f8b' : '#dce4f1' }};flex-shrink:0;">
                                <img src="{{ $gi['src'] }}" alt="{{ $gi['alt'] }}"
                                     style="width:100%;height:100%;object-fit:cover;display:block;"
                                     onerror="this.src='https://via.placeholder.com/72x72/edf2f8/1f2937?text=?'">
                            </div>
                            @endforeach
                        </div>
                        @endif
                        <div style="flex:1;min-width:0;">
                            <div class="pd-hero-image" id="pdHeroImageWrap" style="cursor:zoom-in;" onclick="if(window.pdOpenLightbox)window.pdOpenLightbox(window._pdActiveIdx||0)">
                                <img id="pdMainImage"
                                     src="{{ $allGalleryImages->first()['src'] }}"
                                     alt="{{ $accessory->accessory_nm }}"
                                     onerror="this.src='https://via.placeholder.com/600x600/edf2f8/1f2937?text=No+Image'">
                                <div class="pd-zoom-lens" id="pdZoomLens"></div>
                            </div>
                        </div>
                        <div class="pd-zoom-panel" id="pdZoomPanel"></div>
                    </div>

                    @php
                        // Pass gallery JSON to JS
                        $galleryJson = $allGalleryImages->map(fn($g) => $g['src'])->values()->toJson();
                    @endphp
                    <script>
                        window._pdGalleryImages = {!! $galleryJson !!};
                        window._pdActiveIdx = 0;
                        function switchMainImage(el) {
                            document.querySelectorAll('.pd-thumb-item').forEach(function(t) {
                                t.style.borderColor = '#dce4f1';
                                t.classList.remove('active');
                            });
                            el.style.borderColor = '#ff4f8b';
                            el.classList.add('active');
                            var src = el.getAttribute('data-src');
                            document.getElementById('pdMainImage').src = src;
                            window._pdActiveIdx = parseInt(el.getAttribute('data-idx'));
                        }
                    </script>
                </div>

                <aside class="pd-summary">
                    @if($accessory->sub_category_nm)
                        <div class="pd-kicker">{{ $accessory->sub_category_nm }}</div>
                    @endif
                    <h1 class="pd-title">{{ $accessory->accessory_nm }}</h1>

                    <div class="pd-price-row">
                        @if($accessory->offer_price > 0 && $accessory->offer_price < $accessory->price)
                            <span class="pd-sale-price">&#8377;{{ number_format($accessory->offer_price, 2) }}</span>
                            <span class="pd-original-price">&#8377;{{ number_format($accessory->price, 2) }}</span>
                            @php $disc = round((($accessory->price - $accessory->offer_price) / $accessory->price) * 100); @endphp
                            <span class="pd-discount-badge">{{ $disc }}% OFF</span>
                        @else
                            <span class="pd-sale-price">&#8377;{{ number_format($accessory->price, 2) }}</span>
                        @endif
                    </div>

                    @if($availableQty > 10)
                        <div class="acc-stock-label in-stock">&#10003; In Stock</div>
                    @elseif($availableQty > 0)
                        <div class="acc-stock-label low-stock">Only {{ $availableQty }} left!</div>
                    @else
                        <div class="acc-stock-label out-stock">Out of Stock</div>
                    @endif

                    @if($accessory->description)
                        <p style="color: var(--pd-muted); line-height: 1.7; font-size: 16px; margin-bottom: 24px;">{{ $accessory->description }}</p>
                    @endif

                    @if($availableQty > 0)
                        <div class="acc-qty-wrap">
                            <label>Quantity:</label>
                            <div class="acc-qty-control">
                                <button type="button" class="acc-qty-btn" onclick="changeAccQty(-1)">&#8722;</button>
                                <input type="number" id="accQtyInput" class="acc-qty-input" value="1" min="1" max="{{ $availableQty }}" readonly>
                                <button type="button" class="acc-qty-btn" onclick="changeAccQty(1)">+</button>
                            </div>
                        </div>

                        <div class="pd-action-row">
                            <button type="button" class="pd-cart-btn" onclick="addAccessoryToCartDetail()">Add To Cart</button>
                            <button type="button" class="pd-wishlist-btn" onclick="addAccessoryToWishlistDetail()">&#9825; Add To Wishlist</button>
                        </div>
                    @endif

                    <div>
                        <h3 class="pd-block-title">Delivery Details</h3>
                        <div class="pd-pin-box">
                            <input type="text" id="accPincodeInput" placeholder="Enter Pincode" maxlength="6" pattern="[0-9]{6}">
                            <button type="button" id="accPincodeBtn" onclick="checkAccPincode()">Check</button>
                        </div>
                        <div id="accPincodeResult" style="display:none; margin-top:10px;"></div>
                        <div class="pd-policy-box">
                            <span class="pd-policy-icon">&#8634;</span>
                            <span>{{ $accessory->return_policy ?? 'This product is eligible for return or exchange under our 7-day return or exchange policy. No questions asked.' }}</span>
                        </div>
                    </div>

                    @php $accordionRows = $accessoryAccordionItems ?? collect([]); @endphp
                    @if($accordionRows->isNotEmpty())
                        <div class="pd-accordion" id="pdDetailAccordion">
                            @foreach($accordionRows as $accIndex => $accItem)
                                <div class="pd-accordion-item {{ $accIndex === 0 ? 'active' : '' }}">
                                    <button type="button" class="pd-accordion-button">
                                        <span>{{ $accItem->title }}</span>
                                        <span>+</span>
                                    </button>
                                    <div class="pd-accordion-body">
                                        {!! nl2br(e($accItem->description ?? '')) !!}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </aside>
            </div>

            @if(count($relatedAccessories) > 0)
                <section class="pd-related">
                    <h2 class="pd-section-title">You May Also Like</h2>
                    <div class="pd-related-grid">
                        @foreach($relatedAccessories as $related)
                            <a class="pd-related-card" href="{{ url('accessories/' . $related->slug) }}">
                                <div class="pd-related-media">
                                    <img src="{{ asset('resources/assets/upload/accessory_img/' . $related->accessory_img) }}"
                                         alt="{{ $related->accessory_nm }}" loading="lazy"
                                         onerror="this.src='https://via.placeholder.com/400x400/edf2f8/1f2937?text=No+Image'">
                                </div>
                                <h3 class="pd-related-name">{{ $related->accessory_nm }}</h3>
                                <div class="pd-related-price">
                                    @if($related->offer_price > 0 && $related->offer_price < $related->price)
                                        &#8377;{{ number_format($related->offer_price, 2) }}
                                    @else
                                        &#8377;{{ number_format($related->price, 2) }}
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

        </div>
    </div>

    <script>
        var accMaxQty = {{ $availableQty }};

        function changeAccQty(d) {
            var input = document.getElementById('accQtyInput');
            var val = parseInt(input.value) + d;
            if (val < 1) val = 1;
            if (val > accMaxQty) val = accMaxQty;
            input.value = val;
        }

        function addAccessoryToCartDetail() {
            var qty = document.getElementById('accQtyInput') ? document.getElementById('accQtyInput').value : 1;
            LoaderShow();
            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
            $.ajax({
                type: "POST",
                url: base_url + 'add-to-cart-action',
                data: { flag: 'Add-Accessory-To-Cart', accessory_id: {{ $accessory->accessory_id }}, cart_qty: qty },
                dataType: "json",
                success: function(response) {
                    LoaderHide();
                    if (response.status == 1) {
                        try { if (typeof window.openMiniCart === 'function') window.openMiniCart(); } catch(e) {}
                        try {
                            var u = new URL(window.location.href);
                            u.searchParams.set('open_bag', '1');
                            setTimeout(function() { window.location.href = u.toString(); }, 1200);
                        } catch(e) { location.reload(); }
                    } else { alert(response.message); }
                },
                error: function() { LoaderHide(); alert('Something went wrong. Please try again.'); }
            });
        }

        function addAccessoryToWishlistDetail() {
            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
            $.ajax({
                type: "POST",
                url: base_url + 'add-to-wishlist-action',
                data: { flag: 'Add-Accessory-To-Wishlist', accessory_id: {{ $accessory->accessory_id }} },
                dataType: "json",
                success: function(response) { alert(response.message); },
                error: function() { alert('Something went wrong. Please try again.'); }
            });
        }

        function checkAccPincode() {
            var pin = document.getElementById('accPincodeInput').value.trim();
            var resultDiv = document.getElementById('accPincodeResult');
            var checkBtn = document.getElementById('accPincodeBtn');
            if (pin.length !== 6 || !/^[1-9][0-9]{5}$/.test(pin)) {
                resultDiv.style.display = 'block';
                resultDiv.style.color = '#dc2626';
                resultDiv.style.padding = '10px';
                resultDiv.style.background = '#fee2e2';
                resultDiv.style.borderRadius = '6px';
                resultDiv.innerHTML = '<i class="fa fa-times-circle"></i> Please enter a valid 6-digit pincode';
                return;
            }
            checkBtn.disabled = true; checkBtn.innerHTML = 'Checking...';
            resultDiv.style.display = 'block'; resultDiv.style.color = '#666';
            resultDiv.style.padding = '10px'; resultDiv.style.background = '#f3f4f6';
            resultDiv.style.borderRadius = '6px';
            resultDiv.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Checking delivery availability...';
            $.ajax({
                url: base_url + 'check-pincode', type: 'POST',
                data: { pincode: pin, _token: $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    checkBtn.disabled = false; checkBtn.innerHTML = 'Check';
                    if (response.success && response.serviceable) {
                        resultDiv.style.color = '#16a34a'; resultDiv.style.background = '#dcfce7';
                        resultDiv.innerHTML = '<i class="fa fa-check-circle"></i> ' + response.message;
                    } else {
                        resultDiv.style.color = '#dc2626'; resultDiv.style.background = '#fee2e2';
                        resultDiv.innerHTML = '<i class="fa fa-times-circle"></i> ' + (response.message || 'Delivery not available for this pincode');
                    }
                },
                error: function() {
                    checkBtn.disabled = false; checkBtn.innerHTML = 'Check';
                    resultDiv.style.color = '#dc2626'; resultDiv.style.background = '#fee2e2';
                    resultDiv.innerHTML = '<i class="fa fa-times-circle"></i> Unable to check pincode. Please try again.';
                }
            });
        }

        document.getElementById('accPincodeInput').addEventListener('keypress', function(e) { if (e.key === 'Enter') checkAccPincode(); });
        document.getElementById('accPincodeInput').addEventListener('input', function() { this.value = this.value.replace(/[^0-9]/g, ''); });

        // Accordion
        document.querySelectorAll('.pd-accordion-button').forEach(function(button) {
            button.addEventListener('click', function() {
                var item = this.closest('.pd-accordion-item');
                if (item) item.classList.toggle('active');
            });
        });

        /* ===== IMAGE ZOOM LENS ===== */
        (function () {
            var wrap  = document.getElementById('pdHeroImageWrap');
            var outer = document.getElementById('pdHeroOuter');
            var img   = document.getElementById('pdMainImage');
            var lens  = document.getElementById('pdZoomLens');
            var panel = document.getElementById('pdZoomPanel');
            if (!wrap || !img || !lens || !panel) return;

            function isMobile() { return window.innerWidth < 768; }
            var ZOOM = 3;

            function updateZoom(e) {
                if (isMobile()) { hideZoom(); return; }
                var rect = wrap.getBoundingClientRect();
                var pW = rect.width, pH = rect.height;
                var lW = lens.offsetWidth, lH = lens.offsetHeight;
                var mx = e.clientX - rect.left, my = e.clientY - rect.top;
                var lx = Math.min(Math.max(mx - lW / 2, 0), pW - lW);
                var ly = Math.min(Math.max(my - lH / 2, 0), pH - lH);
                lens.style.left = lx + 'px'; lens.style.top = ly + 'px';
                var panelW = panel.offsetWidth || 420, panelH = panel.offsetHeight || pH;
                var bgW = pW * ZOOM, bgH = pH * ZOOM;
                var bgX = (lx + lW / 2) * ZOOM - panelW / 2;
                var bgY = (ly + lH / 2) * ZOOM - panelH / 2;
                bgX = Math.min(Math.max(bgX, 0), bgW - panelW);
                bgY = Math.min(Math.max(bgY, 0), bgH - panelH);
                panel.style.backgroundImage    = 'url(' + img.src + ')';
                panel.style.backgroundSize     = bgW + 'px ' + bgH + 'px';
                panel.style.backgroundPosition = '-' + bgX + 'px -' + bgY + 'px';
                panel.style.backgroundRepeat   = 'no-repeat';
            }

            function showZoom() { if (isMobile()) return; lens.style.display = 'block'; panel.style.display = 'block'; }
            function hideZoom() { lens.style.display = 'none'; panel.style.display = 'none'; }

            wrap.addEventListener('mouseenter', showZoom);
            wrap.addEventListener('mouseleave', hideZoom);
            wrap.addEventListener('mousemove', function(e) { showZoom(); updateZoom(e); });

            if (window.MutationObserver) {
                new MutationObserver(function() {
                    if (panel.style.display !== 'none') panel.style.backgroundImage = 'url(' + img.src + ')';
                }).observe(img, { attributes: true, attributeFilter: ['src'] });
            }
        })();

        /* ===== MOBILE GALLERY DOTS ===== */
        (function() {
            var track = document.getElementById('pdMobileGalleryTrack');
            var dotsWrap = document.getElementById('pdMobileGalleryDots');
            if (!track || !dotsWrap) return;

            function updateDots() {
                var idx = Math.round(track.scrollLeft / track.offsetWidth);
                dotsWrap.querySelectorAll('.pd-mg-dot').forEach(function(d, i) {
                    d.classList.toggle('active', i === idx);
                });
            }

            track.addEventListener('scroll', updateDots, { passive: true });
            dotsWrap.addEventListener('click', function(e) {
                var dot = e.target.closest('.pd-mg-dot');
                if (!dot) return;
                var dots = Array.from(dotsWrap.querySelectorAll('.pd-mg-dot'));
                var idx = dots.indexOf(dot);
                if (idx >= 0) track.scrollTo({ left: idx * track.offsetWidth, behavior: 'smooth' });
            });
            track.addEventListener('click', function(e) {
                var slide = e.target.closest('.pd-mobile-gallery-slide');
                if (!slide) return;
                if (window.pdOpenLightbox) window.pdOpenLightbox(0);
            });
        })();

        /* ===== LIGHTBOX ===== */
        (function() {
            var overlay   = document.getElementById('pdLightbox');
            var lbTrack   = document.getElementById('pdLbTrack');
            var lbThumbs  = document.getElementById('pdLbThumbs');
            var lbCounter = document.getElementById('pdLbCounter');
            var lbClose   = document.getElementById('pdLbClose');
            var lbPrev    = document.getElementById('pdLbPrev');
            var lbNext    = document.getElementById('pdLbNext');
            var lbZoomBtn = document.getElementById('pdLbZoom');
            var lbZoomBadge = document.getElementById('pdLbZoomBadge');
            if (!overlay || !lbTrack) return;

            var lbImages = [], lbCurrent = 0, lbScale = 1, lbOffX = 0, lbOffY = 0;

            function getImages() {
                return (window._pdGalleryImages && window._pdGalleryImages.length)
                    ? window._pdGalleryImages
                    : (function(){ var h = document.getElementById('pdMainImage'); return h ? [h.src] : []; })();
            }

            function buildSlides(images) {
                lbTrack.style.transition = 'none';
                lbTrack.style.transform  = 'translateX(0)';
                lbTrack.innerHTML = images.map(function(src) {
                    return '<div class="pd-lb-slide"><img src="' + src + '" draggable="false" alt=""></div>';
                }).join('');
                lbThumbs.innerHTML = images.map(function(src, i) {
                    return '<div class="pd-lb-thumb" data-idx="' + i + '"><img src="' + src + '" draggable="false" alt=""></div>';
                }).join('');
            }

            function applyZoom(scale, ox, oy) {
                var slide = lbTrack.querySelectorAll('.pd-lb-slide')[lbCurrent];
                var img = slide ? slide.querySelector('img') : null;
                if (!img) return;
                lbScale = Math.max(1, Math.min(4, scale));
                lbOffX = lbScale === 1 ? 0 : ox; lbOffY = lbScale === 1 ? 0 : oy;
                img.style.transform = lbScale === 1 ? '' : 'scale(' + lbScale + ') translate(' + (lbOffX / lbScale) + 'px,' + (lbOffY / lbScale) + 'px)';
                slide.classList.toggle('is-zoomed', lbScale > 1);
                if (lbZoomBtn) { lbZoomBtn.classList.toggle('active', lbScale > 1); lbZoomBtn.innerHTML = lbScale > 1 ? '&#8722;' : '&#43;'; }
                if (lbZoomBadge) { lbZoomBadge.textContent = Math.round(lbScale * 100) + '%'; lbZoomBadge.classList.toggle('visible', lbScale > 1); }
            }

            function resetZoom() { applyZoom(1, 0, 0); }

            function goTo(idx, animate) {
                resetZoom();
                lbCurrent = (idx + lbImages.length) % lbImages.length;
                lbTrack.style.transition = animate ? 'transform 0.32s ease' : 'none';
                lbTrack.style.transform  = 'translateX(-' + (lbCurrent * 100) + '%)';
                lbThumbs.querySelectorAll('.pd-lb-thumb').forEach(function(t, i) { t.classList.toggle('active', i === lbCurrent); });
                if (lbCounter) lbCounter.textContent = (lbCurrent + 1) + ' / ' + lbImages.length;
                if (lbPrev) lbPrev.style.display = lbImages.length < 2 ? 'none' : '';
                if (lbNext) lbNext.style.display = lbImages.length < 2 ? 'none' : '';
            }

            window.pdOpenLightbox = function(startIdx) {
                lbImages = getImages();
                if (!lbImages.length) return;
                buildSlides(lbImages);
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
                goTo(startIdx || 0, false);
            };

            function closeLb() { overlay.classList.remove('active'); document.body.style.overflow = ''; resetZoom(); }

            if (lbClose) lbClose.addEventListener('click', closeLb);
            overlay.addEventListener('click', function(e) { if (e.target === overlay) closeLb(); });
            document.addEventListener('keydown', function(e) {
                if (!overlay.classList.contains('active')) return;
                if (e.key === 'Escape') closeLb();
                if (e.key === 'ArrowLeft'  && lbScale <= 1) goTo(lbCurrent - 1, true);
                if (e.key === 'ArrowRight' && lbScale <= 1) goTo(lbCurrent + 1, true);
            });
            if (lbPrev) lbPrev.addEventListener('click', function() { goTo(lbCurrent - 1, true); });
            if (lbNext) lbNext.addEventListener('click', function() { goTo(lbCurrent + 1, true); });
            lbThumbs.addEventListener('click', function(e) {
                var thumb = e.target.closest('.pd-lb-thumb');
                if (!thumb) return;
                goTo(parseInt(thumb.getAttribute('data-idx'), 10), true);
            });
            if (lbZoomBtn) { lbZoomBtn.addEventListener('click', function() { lbScale > 1 ? applyZoom(1,0,0) : applyZoom(2,0,0); }); }

            /* Hero click opens lightbox */
            document.addEventListener('click', function(e) {
                var hero = e.target.closest('#pdMainImage');
                if (!hero) return;
                lbImages = getImages();
                if (!lbImages.length) return;
                buildSlides(lbImages);
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
                goTo(window._pdActiveIdx || 0, false);
            });

            /* Touch swipe */
            var touchStartX = null;
            lbTrack.addEventListener('touchstart', function(e) { if (lbScale > 1) return; touchStartX = e.touches[0].clientX; }, { passive: true });
            lbTrack.addEventListener('touchend', function(e) {
                if (touchStartX === null) return;
                var diff = touchStartX - e.changedTouches[0].clientX;
                if (Math.abs(diff) > 40) goTo(lbCurrent + (diff > 0 ? 1 : -1), true);
                touchStartX = null;
            }, { passive: true });
        })();
    </script>

    <!-- Features Section -->
    @include('components.features-section')

@endsection
