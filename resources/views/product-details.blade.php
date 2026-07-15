@section('meta')
    <meta name="description" content="{{ $ProductData->meta_description ?? ($ProductData->product_description ?? '') }}">
    <meta name="keywords" content="{{ $ProductData->meta_keyword ?? '' }}">
    <meta name="author" content="{{ config('app.name') }}">
    <meta name="robots" content="index, follow">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="{{ $ProductData->meta_title ?? ($ProductData->product_nm ?? 'Product') }}">
    <meta property="og:description"
        content="{{ $ProductData->meta_description ?? ($ProductData->product_description ?? '') }}">
    <meta property="og:type" content="product">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image"
        content="{{ config('app.url') }}resources/assets/upload/product_thumbnail_img/{{ $ProductData->product_thumbnail_img ?? '' }}">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $ProductData->meta_title ?? ($ProductData->product_nm ?? 'Product') }}">
    <meta name="twitter:description"
        content="{{ $ProductData->meta_description ?? ($ProductData->product_description ?? '') }}">
    <meta name="twitter:image"
        content="{{ config('app.url') }}resources/assets/upload/product_thumbnail_img/{{ $ProductData->product_thumbnail_img ?? '' }}">
@endsection

@extends('include.layout')
@section('content')
    @php
        $productId = $ProductData->product_id ?? null;
        $defaultThumb = !empty($ProductData->product_thumbnail_img)
            ? config('app.url') . 'resources/assets/upload/product_thumbnail_img/' . $ProductData->product_thumbnail_img
            : 'https://placehold.co/900x1100/f3f4f6/1f2937?text=Belzzo';

        $productRows = collect($ProductInfo ?? [])->values();

        $colorOptions = $productRows
            ->groupBy('color_id')
            ->map(function ($group) use ($defaultThumb) {
                $first = $group->first();
                $images = $group
                    ->pluck('image_nm')
                    ->filter()
                    ->map(fn($img) => config('app.url') . 'resources/assets/upload/product_img/' . $img)
                    ->unique()
                    ->values();

                if ($images->isEmpty()) {
                    $images = collect([$defaultThumb]);
                }

                $sizes = $group
                    ->groupBy('size_id')
                    ->map(function ($sizeGroup) {
                        $sizeFirst = $sizeGroup->first();
                        $stock = max((int) (($sizeFirst->remain_qty ?? 0) - ($sizeFirst->reserve_qty ?? 0)), 0);

                        return [
                            'id' => (string) ($sizeFirst->size_id ?? ''),
                            'name' => $sizeFirst->size ?? 'NA',
                            'stock' => $stock,
                            'product_sell_id' => (string) ($sizeFirst->product_sell_id ?? ''),
                            'sell_price' => (float) ($sizeFirst->sell_price ?? 0),
                            'offer_price' => (float) ($sizeFirst->offer_price ?? 0),
                        ];
                    })
                    ->values();

                return (object) [
                    'id' => (string) ($first->color_id ?? ''),
                    'name' => $first->color_nm ?? 'Color ' . ($first->color_id ?? ''),
                    'code' => $first->color_cd ?? '#1f2937',
                    'images' => $images->values()->all(),
                    'sizes' => $sizes->values()->all(),
                    'sell_price' => (float) ($first->sell_price ?? 0),
                    'offer_price' => (float) ($first->offer_price ?? 0),
                    'stock' => (int) $sizes->sum('stock'),
                ];
            })
            ->values();

        $defaultColor = $colorOptions->first();
        $defaultImages = collect(data_get($defaultColor, 'images', [$defaultThumb]))
            ->filter()
            ->values();
        // Remove duplicates - if all images are the same as defaultThumb, keep only one
        $galleryImages = $defaultImages->isNotEmpty() ? $defaultImages->unique() : collect([$defaultThumb]);
        $mainImage = $galleryImages->first();
        $sizeOptions = collect(data_get($defaultColor, 'sizes', []))->values();
        $defaultSize = $sizeOptions->firstWhere('stock', '>', 0) ?? $sizeOptions->first();
        $salePrice = (float) data_get(
            $defaultSize,
            'sell_price',
            data_get($defaultColor, 'sell_price', $ProductData->offer_price ?? ($ProductData->sell_price ?? 0)),
        );
        $originalPrice = (float) data_get(
            $defaultSize,
            'offer_price',
            data_get($defaultColor, 'offer_price', $ProductData->price ?? $salePrice),
        );
        $discountPercent =
            $originalPrice > $salePrice && $salePrice > 0
                ? round((($originalPrice - $salePrice) / $originalPrice) * 100)
                : 0;
        $variantPayload = $colorOptions->mapWithKeys(function ($color) {
            return [
                (string) $color->id => [
                    'id' => (string) $color->id,
                    'name' => $color->name,
                    'code' => $color->code,
                    'images' => array_values($color->images),
                    'sizes' => array_values($color->sizes),
                    'sell_price' => (float) $color->sell_price,
                    'offer_price' => (float) $color->offer_price,
                ],
            ];
        });
    @endphp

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
            grid-template-columns: minmax(0, 1.10fr) minmax(360px, 0.7fr);
            gap: 60px;
            align-items: start;
        }

        .product-detail-v2 .pd-gallery-column {
            display: flex;
            gap: 22px;
            align-items: flex-start;
        }

        .product-detail-v2 .pd-hero-image,
        .product-detail-v2 .pd-gallery-tile,
        .product-detail-v2 .pd-pair-card .pd-pair-media,
        .product-detail-v2 .pd-related-card .pd-related-media {
            border-radius: 24px;
            overflow: hidden;
            background: linear-gradient(145deg, #fafafa, #edf2f8);
        }

        .product-detail-v2 .pd-hero-image {
            aspect-ratio: 4/4;
            cursor: crosshair;
            position: relative;
        }

        .product-detail-v2 .pd-hero-image #pdMainImage {
            /* object-fit: contain; */
            background: #f8f9fb;
        }

        /* ===== IMAGE ZOOM ===== */

        /* Outer wrapper: allows the panel to visually overflow without being clipped */
        .pd-hero-outer {
            position: relative;
            flex: 1 1 0;
            min-width: 0;
        }

        .pd-zoom-lens {
            display: none;
            position: absolute;
            border: 2px solid rgba(255, 255, 255, 0.85);
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(1px);
            border-radius: 8px;
            box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.14), 0 4px 16px rgba(0, 0, 0, 0.2);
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
            /* stretch to full height of pd-hero-outer */
            width: 720px;
            min-height: 440px;
            background: #fafafa no-repeat center center;
            background-size: 0 0;
            border-radius: 20px;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.16);
            overflow: hidden;
            z-index: 100;
            image-rendering: -webkit-optimize-contrast;
            image-rendering: high-quality;
            will-change: background-position, background-size;
            pointer-events: none;
            border: 1px solid #e8edf5;
        }

        @media (max-width: 1399.98px) {
            .pd-zoom-panel {
                width: 360px;
            }
        }

        @media (max-width: 1199.98px) {
            .pd-zoom-panel {
                width: 300px;
            }
        }

        @media (max-width: 767.98px) {
            .pd-zoom-panel {
                display: none !important;
            }

            .pd-zoom-lens {
                display: none !important;
            }
        }

        .product-detail-v2 .pd-hero-image img,
        .product-detail-v2 .pd-gallery-tile img,
        .product-detail-v2 .pd-pair-card img,
        .product-detail-v2 .pd-related-card img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
        }

        /* Thumbnails column (desktop): vertical list to the left of the hero image */
        .product-detail-v2 .pd-gallery-grid {
            display: flex;
            flex-direction: column;
            gap: 12px;
            width: 76px;
            align-self: start;
        }

        .product-detail-v2 .pd-gallery-tile {
            width: 76px;
            height: 76px;
            border: 2px solid transparent;
            padding: 0;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform .16s, box-shadow .16s, border-color .16s;
            box-sizing: border-box;
        }

        .product-detail-v2 .pd-gallery-tile img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .product-detail-v2 .pd-gallery-tile:hover,
        .product-detail-v2 .pd-gallery-tile:focus {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(24, 34, 59, 0.08);
        }

        .product-detail-v2 .pd-gallery-tile.active {
            border-color: var(--pd-accent);
            box-shadow: 0 12px 34px rgba(228, 87, 146, 0.12);
            transform: translateY(-6px);
        }

        /* On smaller screens revert thumbnails to a grid under the hero */
        @media (max-width: 1199.98px) {
            .product-detail-v2 .pd-gallery-column {
                display: grid;
            }

            .product-detail-v2 .pd-gallery-grid {
                display: grid;
                grid-template-columns: repeat(5, minmax(0, 1fr));
                gap: 12px;
                width: auto;
            }

            .product-detail-v2 .pd-gallery-tile {
                width: auto;
                height: 230px;
                border-radius: 16px;
            }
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
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin: 10px 0 10px;
        }

        .product-detail-v2 .pd-sale-price {
            font-size: 34px;
            font-weight: 900;
        }

        .product-detail-v2 .pd-original-price {
            color: var(--pd-muted);
            font-size: 20px;
            font-weight: 700;
            text-decoration: line-through;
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

        .product-detail-v2 .pd-section-label,
        .product-detail-v2 .pd-size-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
            font-size: 15px;
            font-weight: 900;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .product-detail-v2 .pd-selected-note {
            color: var(--pd-muted);
            font-weight: 700;
        }

        .product-detail-v2 .pd-color-list {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 10px;
        }

        .product-detail-v2 .pd-color-chip {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            min-height: 54px;
            padding: 10px 14px;
            border: 1px solid #d7dfeb;
            border-radius: 16px;
            background: #fff;
            color: var(--pd-ink);
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .product-detail-v2 .pd-color-chip.active {
            border-color: var(--pd-accent);
            box-shadow: 0 0 0 3px rgba(255, 79, 139, 0.12);
            transform: translateY(-2px);
        }

        .product-detail-v2 .pd-color-dot {
            width: 28px;
            height: 28px;
            border-radius: 10px;
            background: var(--swatch, #111827);
            box-shadow: inset 0 0 0 3px #ffffff;
            border: 1px solid rgba(24, 34, 59, 0.08);
        }

        .product-detail-v2 .pd-gallery-grid.is-empty {
            display: none;
        }

        .product-detail-v2 .pd-size-link {
            color: #000;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .product-detail-v2 .pd-size-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .product-detail-v2 .pd-size-chip {
            min-width: 74px;
            padding: 2px 5px 2px;
            border: 1px solid #cad5e5;
            border-radius: 8px;
            background: #fff;
            color: #44516a;
            text-align: center;
        }

        .product-detail-v2 .pd-size-chip strong {
            display: block;
            font-size: 16px;
            font-weight: 700;
        }

        .product-detail-v2 .pd-size-chip small {
            display: block;
            margin-top: 0px;
            color: #91a0b8;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .product-detail-v2 .pd-size-chip.active {
            border-color: var(--pd-ink);
            background: var(--pd-ink);
            color: #fff;
        }

        .product-detail-v2 .pd-size-chip.active small {
            color: rgba(255, 255, 255, 0.7);
        }

        .product-detail-v2 .pd-size-chip[disabled] {
            opacity: 0.38;
            cursor: not-allowed;
        }

        .product-detail-v2 .pd-action-row {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 12px;
            margin-bottom: 34px;
            align-items: center;
        }

        .product-detail-v2 .pd-cart-btn,
        .product-detail-v2 .pd-buynow-btn,
        .product-detail-v2 .pd-wishlist-btn {
            min-height: 62px;
            border-radius: 0;
            font-size: 18px;
            font-weight: 900;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .product-detail-v2 .pd-cart-btn {
            border: 0;
            background: #fe61a0;
            color: #fff;
            border-radius: 15px;
        }

        .product-detail-v2 .pd-buynow-btn {
            border: 0;
            background: #111827;
            color: #fff;
            border-radius: 15px;
        }
        .product-detail-v2 .pd-buynow-btn:hover {
            background: #2d3748;
        }

        .product-detail-v2 .pd-wishlist-btn {
            width: 62px;
            padding: 0;
            border: 1px solid #cad5e5;
            background: #fff;
            color: #6b7280;
            border-radius: 15px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        .product-detail-v2 .pd-wishlist-btn.active {
            border-color: #fe61a0;
            background: #fff0f5;
            color: #fe61a0;
        }
        .product-detail-v2 .pd-wishlist-btn i {
            line-height: 1;
        }

        .product-detail-v2 .pd-block-title {
            margin: 0 0 14px;
            font-size: 20px;
            font-weight: 900;
        }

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
            color: #000;
            font-size: 15px;
            font-weight: 900;
            text-transform: uppercase;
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

        .product-detail-v2 .pd-policy-icon {
            flex: 0 0 24px;
            color: #475569;
            font-size: 24px;
            line-height: 1;
        }

        .product-detail-v2 .pd-accordion {
            margin-top: 30px;
            border-top: 1px solid var(--pd-line);
        }

        .product-detail-v2 .pd-accordion-item {
            border-bottom: 1px solid var(--pd-line);
        }

        .product-detail-v2 .pd-accordion-button {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            padding: 20px 0;
            border: 0;
            background: transparent;
            font-size: 18px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .product-detail-v2 .pd-accordion-button span:last-child {
            font-size: 24px;
            line-height: 1;
        }

        .product-detail-v2 .pd-accordion-item.active .pd-accordion-button span:last-child {
            transform: rotate(45deg);
        }

        .product-detail-v2 .pd-accordion-body {
            display: none;
            padding: 0 0 20px;
            color: #516079;
            font-size: 16px;
            line-height: 1.8;
        }

        .product-detail-v2 .pd-accordion-item.active .pd-accordion-body {
            display: block;
        }

        .product-detail-v2 .pd-pairing,
        .product-detail-v2 .pd-related,
        .product-detail-v2 .pd-service-strip {
            margin-top: 86px;
        }

        .product-detail-v2 .pd-section-title {
            margin: 0 0 28px;
            font-size: clamp(28px, 2.6vw, 46px);
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .product-detail-v2 .pd-pair-grid,
        .product-detail-v2 .pd-related-grid,
        .product-detail-v2 .pd-service-grid {
            display: grid;
            gap: 22px;
        }

        .product-detail-v2 .pd-pair-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .product-detail-v2 .pd-pair-card,
        .product-detail-v2 .pd-related-card {
            text-decoration: none;
            color: inherit;
        }

        .product-detail-v2 .pd-pair-card .pd-pair-media {
            aspect-ratio: 0.92;
            margin-bottom: 16px;
        }

        .product-detail-v2 .pd-pair-name,
        .product-detail-v2 .pd-related-name {
            margin: 0 0 4px;
            font-size: 22px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .product-detail-v2 .pd-pair-copy {
            margin: 0;
            color: var(--pd-muted);
            font-size: 15px;
            line-height: 1.7;
        }

        .product-detail-v2 .pd-related-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .product-detail-v2 .pd-related-card .pd-related-media {
            aspect-ratio: 0.84;
            margin-bottom: 16px;
        }

        .product-detail-v2 .pd-related-price {
            color: var(--pd-muted);
            font-size: 16px;
            font-weight: 800;
        }

        /* ===== CUSTOMER REVIEWS SECTION ===== */
        .product-detail-v2 .pd-reviews {
            margin-top: 86px;
        }

        .product-detail-v2 .pd-reviews-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 32px;
            margin-bottom: 42px;
            flex-wrap: wrap;
        }

        .product-detail-v2 .pd-reviews-snapshot {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .product-detail-v2 .pd-reviews-big-score {
            text-align: center;
        }

        .product-detail-v2 .pd-reviews-big-score .score {
            font-size: 56px;
            font-weight: 900;
            line-height: 1;
            color: var(--pd-ink);
        }

        .product-detail-v2 .pd-reviews-big-score .label {
            display: block;
            margin-top: 4px;
            font-size: 13px;
            font-weight: 700;
            color: var(--pd-muted);
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .product-detail-v2 .pd-reviews-bars {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 220px;
        }

        .product-detail-v2 .pd-bar-row {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 700;
            color: var(--pd-muted);
        }

        .product-detail-v2 .pd-bar-row .bar-label {
            min-width: 14px;
            text-align: right;
        }

        .product-detail-v2 .pd-bar-row .bar-track {
            flex: 1;
            height: 8px;
            border-radius: 99px;
            background: #edf1f7;
            overflow: hidden;
        }

        .product-detail-v2 .pd-bar-row .bar-fill {
            height: 100%;
            border-radius: 99px;
            background: #fbbf24;
        }

        .product-detail-v2 .pd-bar-row .bar-count {
            min-width: 22px;
        }

        .product-detail-v2 .pd-reviews-stars {
            display: inline-flex;
            gap: 3px;
            color: #fbbf24;
            font-size: 18px;
            line-height: 1;
        }

        .product-detail-v2 .pd-reviews-stars .empty {
            color: #d1d9e6;
        }

        .product-detail-v2 .pd-write-review-btn {
            min-height: 50px;
            padding: 12px 32px;
            border: 2px solid var(--pd-ink);
            border-radius: 0;
            background: #fff;
            color: var(--pd-ink);
            font-size: 14px;
            font-weight: 900;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .product-detail-v2 .pd-write-review-btn:hover {
            background: var(--pd-ink);
            color: #fff;
        }

        /* Review Grid — 4 per row */
        .product-detail-v2 .pd-review-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }

        .product-detail-v2 .pd-review-box {
            border: 1px solid #e5ebf4;
            border-radius: 16px;
            background: #fff;
            overflow: hidden;
            cursor: pointer;
            transition: box-shadow 0.25s, transform 0.25s;
        }

        .product-detail-v2 .pd-review-box:hover {
            box-shadow: 0 8px 32px rgba(24, 34, 59, 0.10);
            transform: translateY(-3px);
        }

        .product-detail-v2 .pd-review-box.rv-hidden {
            display: none;
        }

        .product-detail-v2 .pd-review-box .rv-img {
            width: 100%;
            aspect-ratio: 1;
            background: linear-gradient(145deg, #fafafa, #edf2f8);
            overflow: hidden;
        }

        .product-detail-v2 .pd-review-box .rv-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Multiple Images Grid */
        .product-detail-v2 .pd-review-box .rv-img-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 6px;
            margin-bottom: 12px;
            position: relative;
            max-width: 100%;
        }

        .product-detail-v2 .pd-review-box .rv-img-item {
            aspect-ratio: 1;
            border-radius: 8px;
            overflow: hidden;
            background: #f1f5f9;
        }

        .product-detail-v2 .pd-review-box .rv-img-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .product-detail-v2 .pd-review-box .rv-img-more {
            position: absolute;
            bottom: 6px;
            right: 6px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
        }

        .product-detail-v2 .pd-review-box .rv-body {
            padding: 16px;
        }

        .product-detail-v2 .pd-review-box .rv-stars {
            display: inline-flex;
            gap: 2px;
            color: #fbbf24;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .product-detail-v2 .pd-review-box .rv-stars .empty {
            color: #d1d9e6;
        }

        .product-detail-v2 .pd-review-box .rv-title {
            margin: 0 0 6px;
            font-size: 15px;
            font-weight: 800;
            color: var(--pd-ink);
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-detail-v2 .pd-review-box .rv-text {
            margin: 0 0 10px;
            font-size: 13px;
            line-height: 1.6;
            color: #516079;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-detail-v2 .pd-review-box .rv-author-row {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .product-detail-v2 .pd-review-box .rv-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff4f8b22, #ff4f8b44);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 900;
            color: var(--pd-accent);
            flex-shrink: 0;
        }

        .product-detail-v2 .pd-review-box .rv-author-name {
            font-size: 13px;
            font-weight: 700;
            color: var(--pd-ink);
        }

        .product-detail-v2 .pd-review-box .rv-verified {
            font-size: 10px;
            font-weight: 700;
            color: #16a34a;
        }

        /* Load More button */
        .product-detail-v2 .pd-load-more-wrap {
            text-align: center;
            margin-top: 32px;
        }

        .product-detail-v2 .pd-load-more-btn {
            min-height: 52px;
            min-width: 220px;
            padding: 14px 40px;
            border: 2px solid var(--pd-line);
            border-radius: 0;
            background: #fff;
            color: var(--pd-ink);
            font-size: 15px;
            font-weight: 900;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.2s;
        }

        .product-detail-v2 .pd-load-more-btn:hover {
            border-color: var(--pd-ink);
            background: var(--pd-ink);
            color: #fff;
        }

        /* ===== REVIEW DETAIL MODAL ===== */
        .rv-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 99999;
            background: rgba(0, 0, 0, 0.55);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s, visibility 0.3s;
        }

        .rv-modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .rv-modal {
            width: min(680px, calc(100% - 32px));
            max-height: 90vh;
            overflow-y: auto;
            background: #fff;
            border-radius: 20px;
            padding: 0;
            box-shadow: 0 24px 80px rgba(0, 0, 0, 0.18);
            transform: translateY(30px);
            transition: transform 0.3s;
        }

        .rv-modal-overlay.active .rv-modal {
            transform: translateY(0);
        }

        .rv-modal-close {
            position: absolute;
            top: 16px;
            right: 16px;
            z-index: 2;
            width: 40px;
            height: 40px;
            border: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.9);
            font-size: 22px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--pd-ink);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .rv-modal-close:hover {
            background: #fff;
        }

        .rv-modal-gallery {
            position: relative;
            width: 100%;
            aspect-ratio: 1.4;
            background: linear-gradient(145deg, #fafafa, #edf2f8);
            overflow: hidden;
        }

        .rv-modal-gallery img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .rv-modal-thumbs {
            display: flex;
            gap: 8px;
            padding: 12px 28px 0;
            flex-wrap: wrap;
        }

        .rv-modal-thumb {
            width: 56px;
            height: 56px;
            border-radius: 10px;
            overflow: hidden;
            border: 2px solid #e5ebf4;
            cursor: pointer;
            transition: border-color 0.2s;
        }

        .rv-modal-thumb.active {
            border-color: var(--pd-accent);
        }

        .rv-modal-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .rv-modal-content {
            padding: 24px 28px 32px;
        }

        .rv-modal-stars {
            display: inline-flex;
            gap: 3px;
            color: #fbbf24;
            font-size: 20px;
            margin-bottom: 12px;
        }

        .rv-modal-stars .empty {
            color: #d1d9e6;
        }

        .rv-modal-title {
            margin: 0 0 8px;
            font-size: 20px;
            font-weight: 900;
            color: var(--pd-ink);
        }

        .rv-modal-text {
            margin: 0 0 20px;
            font-size: 15px;
            line-height: 1.8;
            color: #516079;
        }

        .rv-modal-author {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-top: 18px;
            border-top: 1px solid #e5ebf4;
        }

        .rv-modal-author .rv-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff4f8b22, #ff4f8b44);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 900;
            color: var(--pd-accent);
        }

        .rv-modal-author-name {
            font-size: 15px;
            font-weight: 800;
            color: var(--pd-ink);
        }

        .rv-modal-author-meta {
            font-size: 12px;
            color: var(--pd-muted);
        }

        /* ===== WRITE REVIEW MODAL ===== */
        .wr-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 99999;
            background: rgba(0, 0, 0, 0.55);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s, visibility 0.3s;
        }

        .wr-modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .wr-modal {
            width: min(560px, calc(100% - 32px));
            max-height: 90vh;
            overflow-y: auto;
            background: #fff;
            border-radius: 20px;
            padding: 36px 32px 32px;
            box-shadow: 0 24px 80px rgba(0, 0, 0, 0.18);
            transform: translateY(30px);
            transition: transform 0.3s;
        }

        .wr-modal-overlay.active .wr-modal {
            transform: translateY(0);
        }

        .wr-modal-close {
            position: absolute;
            top: 16px;
            right: 16px;
            z-index: 2;
            width: 40px;
            height: 40px;
            border: 0;
            border-radius: 50%;
            background: #f1f5f9;
            font-size: 22px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--pd-ink);
        }

        .wr-modal-close:hover {
            background: #e2e8f0;
        }

        .wr-modal h3 {
            margin: 0 0 6px;
            font-size: 24px;
            font-weight: 900;
            text-transform: uppercase;
            color: var(--pd-ink);
        }

        .wr-modal .wr-sub {
            margin: 0 0 28px;
            font-size: 14px;
            color: var(--pd-muted);
        }

        .wr-modal .wr-field {
            margin-bottom: 24px;
        }

        .wr-modal .wr-label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--pd-ink);
        }

        .wr-modal .wr-star-select {
            display: inline-flex;
            gap: 6px;
            font-size: 32px;
            cursor: pointer;
        }

        .wr-modal .wr-star-select i {
            color: #d1d9e6;
            transition: color 0.15s;
            cursor: pointer;
        }

        .wr-modal .wr-star-select i.active {
            color: #fbbf24;
        }

        .wr-modal .wr-star-select i:hover {
            color: #fbbf24;
        }

        .wr-modal input[type="text"],
        .wr-modal textarea {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #cad5e5;
            border-radius: 10px;
            font-size: 15px;
            font-family: inherit;
            color: var(--pd-ink);
            background: #fff;
            transition: border-color 0.2s;
        }

        .wr-modal input[type="text"]:focus,
        .wr-modal textarea:focus {
            outline: none;
            border-color: var(--pd-accent);
        }

        .wr-modal textarea {
            min-height: 120px;
            resize: vertical;
        }

        .wr-upload-zone {
            border: 2px dashed #cad5e5;
            border-radius: 12px;
            padding: 28px 20px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s, background 0.2s;
        }

        .wr-upload-zone:hover {
            border-color: var(--pd-accent);
            background: #fff5f8;
        }

        .wr-upload-zone i {
            font-size: 32px;
            color: var(--pd-muted);
            margin-bottom: 8px;
            display: block;
        }

        .wr-upload-zone span {
            font-size: 14px;
            color: var(--pd-muted);
            font-weight: 600;
        }

        .wr-upload-zone input {
            display: none;
        }

        .wr-upload-preview {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 14px;
        }

        .wr-upload-thumb {
            position: relative;
            width: 72px;
            height: 72px;
            border-radius: 10px;
            overflow: hidden;
            border: 2px solid #e5ebf4;
        }

        .wr-upload-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .wr-upload-thumb .wr-thumb-remove {
            position: absolute;
            top: 2px;
            right: 2px;
            width: 22px;
            height: 22px;
            border: 0;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.6);
            color: #fff;
            font-size: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .wr-submit-btn {
            width: 100%;
            min-height: 56px;
            border: 0;
            border-radius: 0;
            background: var(--pd-orange);
            color: #fff;
            font-size: 16px;
            font-weight: 900;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .wr-submit-btn:hover {
            opacity: 0.88;
        }

        .product-detail-v2 .pd-service-strip {
            padding-top: 38px;
            border-top: 1px solid #e5ebf4;
        }

        .product-detail-v2 .pd-service-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .product-detail-v2 .pd-service-item {
            text-align: center;
        }

        .product-detail-v2 .pd-service-icon {
            margin-bottom: 16px;
            font-size: 34px;
            line-height: 1;
        }

        .product-detail-v2 .pd-service-item h4 {
            margin: 0 0 6px;
            font-size: 16px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .product-detail-v2 .pd-service-item p {
            margin: 0;
            color: var(--pd-muted);
            font-size: 15px;
            line-height: 1.6;
        }

        @media (max-width: 1199.98px) {
            .product-detail-v2 .pd-layout {
                grid-template-columns: 1fr;
                gap: 34px;
            }

            .product-detail-v2 .pd-summary {
                position: static;
            }

            .product-detail-v2 .pd-hero-image {
                min-height: 540px;
            }

            .product-detail-v2 .pd-pair-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .product-detail-v2 .pd-related-grid,
            .product-detail-v2 .pd-service-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .product-detail-v2 .pd-reviews-header {
                flex-direction: column;
                gap: 20px;
            }

            .product-detail-v2 .pd-reviews-bars {
                min-width: 180px;
            }

            .product-detail-v2 .pd-review-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .rv-modal {
                width: min(600px, calc(100% - 24px));
            }

            .wr-modal {
                width: min(500px, calc(100% - 24px));
            }
        }

        /* ── Mobile gallery slider (hidden on desktop) ── */
        .pd-mobile-gallery {
            display: none;
        }

        .pd-mobile-gallery-track {
            display: flex;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            border-radius: 20px;
        }

        .pd-mobile-gallery-track::-webkit-scrollbar {
            display: none;
        }

        .pd-mobile-gallery-slide {
            flex: 0 0 100%;
            scroll-snap-align: start;
            aspect-ratio: 1 / 1;
            background: linear-gradient(145deg, #fafafa, #edf2f8);
        }

        .pd-mobile-gallery-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .pd-mobile-gallery-dots {
            display: flex;
            justify-content: center;
            gap: 6px;
            margin-top: 10px;
        }

        .pd-mg-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #d1d9e6;
            transition: background 0.2s, transform 0.2s;
            cursor: pointer;
        }

        .pd-mg-dot.active {
            background: #ff4f8b;
            transform: scale(1.35);
        }

        /* ── Image Lightbox ── */
        .pd-lightbox-overlay {
            position: fixed;
            inset: 0;
            z-index: 999999;
            background: rgba(0, 0, 0, 0.93);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.28s, visibility 0.28s;
        }

        .pd-lightbox-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .pd-lightbox-inner {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .pd-lb-track {
            display: flex;
            width: 100%;
            align-items: center;
            will-change: transform;
            transition: transform 0.3s ease;
        }

        .pd-lb-slide {
            flex: 0 0 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 20px 90px;
            box-sizing: border-box;
        }

        .pd-lb-slide img {
            max-width: 100%;
            max-height: calc(100vh - 160px);
            object-fit: contain;
            border-radius: 10px;
            user-select: none;
            -webkit-user-drag: none;
            transform-origin: center center;
            transition: transform 0.2s ease;
        }

        .pd-lb-slide.is-zoomed img {
            cursor: grab;
        }

        .pd-lb-slide.is-dragging img {
            cursor: grabbing;
            transition: none !important;
        }

        .pd-lb-close {
            position: absolute;
            top: 14px;
            right: 14px;
            z-index: 2;
            width: 44px;
            height: 44px;
            border: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            font-size: 26px;
            line-height: 1;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(6px);
            transition: background 0.2s;
        }

        .pd-lb-close:hover {
            background: rgba(255, 255, 255, 0.28);
        }

        .pd-lb-counter {
            position: absolute;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            color: rgba(255, 255, 255, 0.7);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.08em;
            pointer-events: none;
        }

        .pd-lb-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 44px;
            height: 44px;
            border: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            font-size: 28px;
            cursor: pointer;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(6px);
            transition: background 0.2s;
        }

        .pd-lb-arrow:hover {
            background: rgba(255, 255, 255, 0.28);
        }

        .pd-lb-arrow.lb-prev {
            left: 12px;
        }

        .pd-lb-arrow.lb-next {
            right: 12px;
        }

        .pd-lb-thumbs {
            position: absolute;
            bottom: 14px;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            gap: 8px;
            padding: 0 16px;
            overflow-x: auto;
            scrollbar-width: none;
        }

        .pd-lb-thumbs::-webkit-scrollbar {
            display: none;
        }

        .pd-lb-thumb {
            flex: 0 0 54px;
            width: 54px;
            height: 54px;
            border-radius: 8px;
            overflow: hidden;
            border: 2px solid rgba(255, 255, 255, 0.2);
            cursor: pointer;
            transition: border-color 0.2s;
        }

        .pd-lb-thumb.active {
            border-color: #ff4f8b;
        }

        .pd-lb-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Lightbox zoom button & percentage badge */
        .pd-lb-zoom {
            position: absolute;
            top: 14px;
            right: 68px;
            z-index: 2;
            width: 44px;
            height: 44px;
            border: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            font-size: 24px;
            font-weight: 300;
            line-height: 1;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(6px);
            transition: background 0.2s;
        }

        .pd-lb-zoom:hover {
            background: rgba(255, 255, 255, 0.28);
        }

        .pd-lb-zoom.active {
            background: rgba(255, 79, 139, 0.55);
        }

        .pd-lb-zoom-badge {
            position: absolute;
            top: 68px;
            right: 14px;
            z-index: 2;
            background: rgba(0, 0, 0, 0.55);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 99px;
            pointer-events: none;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s, visibility 0.25s;
        }

        .pd-lb-zoom-badge.visible {
            opacity: 1;
            visibility: visible;
        }

        @media (max-width: 767.98px) {
            .product-detail-v2 .pd-shell {
                width: min(100% - 22px, 1240px);
                padding: 18px 0 52px;
            }

            /* Show mobile gallery, hide desktop hero+thumbnails */
            .pd-mobile-gallery {
                display: block;
            }

            .product-detail-v2 .pd-hero-image,
            .product-detail-v2 .pd-gallery-grid {
                display: none;
            }

            .product-detail-v2 .pd-gallery-grid,
            .product-detail-v2 .pd-service-grid {
                grid-template-columns: 1fr;
            }

            /* Pair It With — horizontal scroll slider on mobile */
            .product-detail-v2 .pd-pair-grid {
                display: flex;
                flex-wrap: nowrap;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                -webkit-overflow-scrolling: touch;
                gap: 14px;
                scrollbar-width: none;
                padding-bottom: 6px;
            }

            .product-detail-v2 .pd-pair-grid::-webkit-scrollbar {
                display: none;
            }

            .product-detail-v2 .pd-pair-card {
                flex: 0 0 70vw;
                max-width: 260px;
                scroll-snap-align: start;
            }

            .product-detail-v2 .pd-pair-card .pd-pair-media {
                aspect-ratio: 0.92;
                margin-bottom: 10px;
                border-radius: 18px;
                overflow: hidden;
            }

            .product-detail-v2 .pd-pair-name {
                font-size: 15px;
            }

            .product-detail-v2 .pd-pair-copy {
                font-size: 13px;
            }

            /* Others Also Bought — horizontal scroll slider on mobile */
            .product-detail-v2 .pd-related-grid {
                display: flex;
                flex-wrap: nowrap;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                -webkit-overflow-scrolling: touch;
                gap: 14px;
                scrollbar-width: none;
                padding-bottom: 6px;
            }

            .product-detail-v2 .pd-related-grid::-webkit-scrollbar {
                display: none;
            }

            .product-detail-v2 .pd-related-card {
                flex: 0 0 58vw;
                max-width: 220px;
                scroll-snap-align: start;
            }

            .product-detail-v2 .pd-related-card .pd-related-media {
                aspect-ratio: 0.84;
                margin-bottom: 10px;
                border-radius: 16px;
                overflow: hidden;
            }

            .product-detail-v2 .pd-related-name {
                font-size: 14px;
            }

            .product-detail-v2 .pd-related-price {
                font-size: 14px;
            }

            .product-detail-v2 .pd-gallery-tile,
            .product-detail-v2 .pd-gallery-tile.pd-gallery-wide {
                min-height: 240px;
            }

            .product-detail-v2 .pd-action-row {
                grid-template-columns: 1fr 1fr auto;
                gap: 10px;
            }

            .product-detail-v2 .pd-action-row .pd-cart-btn,
            .product-detail-v2 .pd-action-row .pd-buynow-btn,
            .product-detail-v2 .pd-action-row .pd-wishlist-btn {
                min-height: 54px;
                font-size: 13px;
                padding: 12px 10px;
            }
            .product-detail-v2 .pd-action-row .pd-wishlist-btn {
                width: 54px;
                padding: 0;
                font-size: 20px;
            }

            .product-detail-v2 .pd-review-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .product-detail-v2 .pd-reviews-snapshot {
                flex-direction: column;
                align-items: flex-start;
                gap: 18px;
            }

            .product-detail-v2 .pd-reviews-bars {
                min-width: 100%;
            }

            .rv-modal {
                width: calc(100% - 16px);
                border-radius: 14px;
            }

            .rv-modal-content {
                padding: 18px 18px 24px;
            }

            .wr-modal {
                width: calc(100% - 16px);
                padding: 24px 18px 24px;
                border-radius: 14px;
            }

            .product-detail-v2 .pd-title {
                font-size: 29px;
            }

            .product-detail-v2 .pd-sale-price {
                font-size: 22px;
            }

            .product-detail-v2 .pd-original-price {
                font-size: 21px;
            }

            .product-detail-v2 .pd-discount-badge {
                font-size: 13px;
            }

            .product-detail-v2 .pd-section-label {
                font-size: 13px;
            }

            .product-detail-v2 .pd-size-head {
                font-size: 13px;
            }

            .product-detail-v2 .pd-color-chip {
                font-size: 12px;
                min-height: 43px;
                padding: 7px 10px;
            }

            .product-detail-v2 .pd-color-dot {
                width: 18px;
                height: 18px;
            }

            .product-detail-v2 .pd-size-chip strong {
                font-size: 13px;
            }

            .product-detail-v2 .pd-size-chip small {
                margin-top: 0px;
            }

           .product-detail-v2 .pd-section-title{
            font-size: 29px;
           }
        }

        /* ── Tablet (768 – 1199px) ── */
        @media (min-width: 768px) and (max-width: 1199.98px) {
            .product-detail-v2 .pd-shell {
                width: min(100% - 32px, 900px);
                padding: 22px 0 52px;
            }

            .product-detail-v2 .pd-gallery-column > .pd-hero-outer {
                order: 1;
            }
            .product-detail-v2 .pd-gallery-column > .pd-gallery-grid {
                order: 2;
            }

            .product-detail-v2 .pd-title {
                font-size: 36px;
            }

            .product-detail-v2 .pd-sale-price {
                font-size: 24px;
            }

            .product-detail-v2 .pd-original-price {
                font-size: 22px;
            }

            .product-detail-v2 .pd-section-title {
                font-size: 32px;
            }

            .product-detail-v2 .pd-hero-image {
                min-height: 440px;
            }

            .product-detail-v2 .pd-gallery-tile {
                height: 180px;
            }

            .product-detail-v2 .pd-pair-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .product-detail-v2 .pd-related-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .product-detail-v2 .pd-summary {
                padding: 0 4px;
            }

            .product-detail-v2 .pd-kicker {
                font-size: 15px;
            }

            .product-detail-v2 .pd-action-row {
                gap: 10px;
            }

            .product-detail-v2 .pd-color-chip {
                font-size: 13px;
                min-height: 44px;
            }

            .product-detail-v2 .pd-section-desc {
                font-size: 15px;
            }
        }

        /* ═══════════════════════════════════════
           PRODUCT MOBILE STICKY BOTTOM BAR
        ═══════════════════════════════════════ */
        .pd-mobile-sticky {
            display: none;
            position: fixed;
            left: 0; right: 0; bottom: 64px;
            z-index: 1045;
            background: rgba(255,255,255,0.98);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-top: 1px solid rgba(31,41,55,0.09);
            box-shadow: 0 -4px 20px rgba(15,23,42,0.10);
            padding: 6px 12px calc(6px + env(safe-area-inset-bottom));
            align-items: center;
            gap: 10px;
        }
        @media (max-width: 991.98px) {
            .pd-mobile-sticky.pd-ms-visible {
                display: flex;
            }
            .pd-action-row.pd-action-row-hidden {
                display: none;
            }
        }
        .pd-mobile-sticky .pd-ms-cart {
            flex: 1;
            height: 48px;
            border: 0;
            border-radius: 12px;
            background: #fe61a0;
            color: #fff;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background .2s;
        }
        .pd-mobile-sticky .pd-ms-cart:active {
            background: #e54d8a;
        }
        .pd-mobile-sticky .pd-ms-buynow {
            flex: 1;
            height: 48px;
            border: 0;
            border-radius: 12px;
            background: #111827;
            color: #fff;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background .2s;
        }
        .pd-mobile-sticky .pd-ms-buynow:active {
            background: #2d3748;
        }
        .pd-mobile-sticky .pd-ms-wishlist {
            width: 48px;
            height: 48px;
            min-width: 48px;
            border: 1px solid #cad5e5;
            border-radius: 12px;
            background: #fff;
            color: #6b7280;
            font-size: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: color .2s, background .2s, border-color .2s;
        }
        .pd-mobile-sticky .pd-ms-wishlist.active {
            border-color: #fe61a0;
            background: #fff0f5;
            color: #fe61a0;
        }

        /* Size Chart slide-in styles */
        .sizechart-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.35);
            z-index: 99998;
            opacity: 0;
            visibility: hidden;
            transition: opacity .25s, visibility .25s;
        }

        .sizechart-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .sizechart-panel {
            position: fixed;
            top: 0;
            right: 0;
            width: 520px;
            max-width: 92%;
            height: 100%;
            background: #fff;
            z-index: 99999;
            transform: translateX(110%);
            transition: transform .35s cubic-bezier(.2, .9, .2, 1);
            box-shadow: -18px 0 60px rgba(24, 34, 59, 0.12);
            border-left: 1px solid #eef4fb;
            overflow-y: auto;
            padding: 22px;
        }

        .sizechart-panel.open {
            transform: translateX(0);
        }

        .sizechart-close {
            position: absolute;
            top: 12px;
            right: 12px;
            background: #fff;
            border: 0;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 22px;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
        }

        .sizechart-head h3 {
            margin: 0 0 6px;
            font-size: 20px;
            font-weight: 900;
        }

        .sizechart-note {
            color: var(--pd-muted);
            font-weight: 700;
            margin-bottom: 12px;
        }

        .sizechart-table th,
        .sizechart-table td {
            font-size: 14px;
        }

        @media (max-width: 767.98px) {
            .sizechart-panel {
                width: 92%;
            }
        }
    </style>

    <div class="page-content product-detail-v2" style="background:#FDFEFF;">
        <input type="hidden" id="product_id" name="product_id" value="{{ $productId }}">
        <input type="hidden" id="product_sell_id" name="product_sell_id"
            value="{{ data_get($defaultSize, 'product_sell_id', '') }}">
        <input type="hidden" id="size_id" name="size_id" value="{{ data_get($defaultSize, 'id', '') }}">
        <input type="hidden" id="color_id" name="color_id" value="{{ $defaultColor->id ?? '' }}">
        <input type="hidden" id="qty_price" name="qty_price" value="{{ $salePrice }}">
        <input type="hidden" id="total_qty_price" name="total_qty_price" value="{{ $salePrice }}">
        <input type="hidden" id="cart_qty" name="cart_qty" value="1">
        <input type="hidden" id="CartMaxQty" name="CartMaxQty" value="{{ data_get($defaultSize, 'stock', 1) }}">

        <div class="pd-shell">
            <nav class="pd-breadcrumb" aria-label="breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <span>&rsaquo;</span>
                <a href="{{ url('/shop') }}">{{ $ProductData->category_nm ?? 'Shop' }}</a>
                <span>&rsaquo;</span>
                <span>{{ $ProductData->product_nm ?? 'Product' }}</span>
            </nav>

            <div class="pd-layout">
                <div class="pd-gallery-column">
                    {{-- Mobile swipeable gallery (shown only on ≤767px) --}}
                    <div class="pd-mobile-gallery" id="pdMobileGallery">
                        <div class="pd-mobile-gallery-track" id="pdMobileGalleryTrack">
                            @foreach ($galleryImages as $img)
                                <div class="pd-mobile-gallery-slide" style="cursor:zoom-in;">
                                    <img src="{{ $img }}" alt="{{ $ProductData->product_nm ?? 'Product' }}">
                                </div>
                            @endforeach
                        </div>
                        <div class="pd-mobile-gallery-dots" id="pdMobileGalleryDots">
                            @foreach ($galleryImages as $img)
                                <span class="pd-mg-dot{{ $loop->first ? ' active' : '' }}"></span>
                            @endforeach
                        </div>
                    </div>

                    {{-- Lightbox / fullscreen gallery popup --}}
                    <div class="pd-lightbox-overlay" id="pdLightbox" role="dialog" aria-modal="true"
                        aria-label="Image gallery">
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

                    {{-- Vertical thumbnail strip (desktop, left column) --}}
                    <div class="pd-gallery-grid{{ $galleryImages->count() <= 1 ? ' is-empty' : '' }}" id="pdGalleryGrid">
                        @foreach ($galleryImages as $galleryImage)
                            <button type="button"
                                class="pd-gallery-tile pd-gallery-trigger{{ $loop->first ? ' active' : '' }}"
                                data-image="{{ $galleryImage }}" data-idx="{{ $loop->index }}"
                                aria-label="View image {{ $loop->iteration }}">
                                <img src="{{ $galleryImage }}"
                                    alt="{{ $ProductData->product_nm ?? 'Product' }} image {{ $loop->iteration }}">
                            </button>
                        @endforeach
                    </div>

                    {{-- Hero image + zoom panel (right, fills remaining flex space) --}}
                    <div class="pd-hero-outer" id="pdHeroOuter">
                        <div class="pd-hero-image" id="pdHeroImageWrap">
                            <img id="pdMainImage" src="{{ $mainImage }}"
                                alt="{{ $ProductData->product_nm ?? 'Product' }}">
                            <div class="pd-zoom-lens" id="pdZoomLens"></div>
                        </div>
                        <div class="pd-zoom-panel" id="pdZoomPanel"></div>
                    </div>
                </div>

                <aside class="pd-summary">
                    {{-- <div class="pd-kicker">{{ strtoupper(($ProductData->category_nm ?? 'Kids') . ' Performance Sneakers') }}</div> --}}
                    <h1 class="pd-title">{{ $ProductData->product_nm ?? 'The Velocity Pro' }}</h1>

                    <div class="pd-price-row">
                        <span class="pd-sale-price" id="pdSalePrice">&#8377;{{ number_format($salePrice, 2) }}</span>
                        @if ($originalPrice > $salePrice)
                            <span class="pd-original-price"
                                id="pdOriginalPrice">&#8377;{{ number_format($originalPrice, 2) }}</span>
                            <span class="pd-discount-badge">{{ $discountPercent }}% OFF</span>
                        @endif
                    </div>

                    <div class="pd-section-label">
                        <span>Select Color: <span class="pd-selected-note"
                                id="pdSelectedColor">{{ strtoupper($defaultColor->name ?? 'Default') }}</span></span>
                    </div>
                    <div class="pd-color-list">
                        @foreach ($colorOptions as $color)
                            <button type="button" class="pd-color-chip{{ $loop->first ? ' active' : '' }}"
                                style="--swatch: {{ $color->code }}" title="{{ $color->name }}"
                                data-color-id="{{ $color->id }}">
                                <span class="pd-color-dot"></span>
                                <span>{{ $color->name }}</span>
                            </button>
                        @endforeach
                    </div>

                    <div class="pd-size-head">
                        <span>Please Select A Size.</span>
                        <a href="javascript:void(0)" class="pd-size-link" id="openSizeChart">Size Chart</a>
                    </div>
                    <div class="pd-size-list" id="pdSizeList">
                        @foreach ($sizeOptions as $size)
                            <button type="button"
                                class="pd-size-chip{{ $loop->first && data_get($size, 'stock', 0) > 0 ? ' active' : '' }}"
                                data-size-id="{{ data_get($size, 'id') }}"
                                data-product-sell-id="{{ data_get($size, 'product_sell_id', '') }}"
                                data-sale-price="{{ data_get($size, 'sell_price', $salePrice) }}"
                                data-original-price="{{ data_get($size, 'offer_price', $originalPrice) }}"
                                @if (data_get($size, 'stock', 0) <= 0) disabled @endif>
                                <strong>{{ data_get($size, 'name') }}</strong>
                                <small>{{ data_get($size, 'stock', 0) > 0 ? data_get($size, 'stock') . ' Left' : 'Out' }}</small>
                            </button>
                        @endforeach
                    </div>

                    <div class="pd-action-row">
                        <button type="button" class="pd-cart-btn" onclick="AddToCart()">Add To Cart</button>
                        <button type="button" class="pd-buynow-btn" onclick="BuyNow()">Buy Now</button>
                        <button type="button" class="pd-wishlist-btn{{ $isInWishlist ? ' active' : '' }}" onclick="ToggleWishlist({{ $productId }})">
                            <i class="{{ $isInWishlist ? 'fa fa-heart' : 'fa-regular fa-heart' }}"></i>
                        </button>
                    </div>

                    <div>
                        <h3 class="pd-block-title">Delivery Details</h3>
                        <div class="pd-pin-box">
                            <input type="text" id="pincodeInput" placeholder="Enter Pincode" maxlength="6"
                                pattern="[0-9]{6}">
                            <button type="button" id="checkPincodeBtn" onclick="checkPincode()">Check</button>
                        </div>
                        <div id="pincodeResult" style="display: none; margin-top: 10px;"></div>
                        <div class="pd-policy-box">
                            <span>{{ $ProductData->return_policy ?? 'This product is eligible for return or exchange under our 7-day return or exchange policy. No questions asked.' }}</span>
                        </div>
                    </div>

                    <script>
                        function checkPincode() {
                            var pincode = document.getElementById('pincodeInput').value.trim();
                            var resultDiv = document.getElementById('pincodeResult');
                            var checkBtn = document.getElementById('checkPincodeBtn');

                            // Validate pincode
                            if (pincode.length !== 6 || !/^[1-9][0-9]{5}$/.test(pincode)) {
                                resultDiv.style.display = 'block';
                                resultDiv.style.color = '#dc2626';
                                resultDiv.style.padding = '10px';
                                resultDiv.style.background = '#fee2e2';
                                resultDiv.style.borderRadius = '6px';
                                resultDiv.innerHTML = '<i class="fa fa-times-circle"></i> Please enter a valid 6-digit pincode';
                                return;
                            }

                            // Show loading
                            checkBtn.disabled = true;
                            checkBtn.innerHTML = 'Checking...';
                            resultDiv.style.display = 'block';
                            resultDiv.style.color = '#666';
                            resultDiv.style.padding = '10px';
                            resultDiv.style.background = '#f3f4f6';
                            resultDiv.style.borderRadius = '6px';
                            resultDiv.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Checking delivery availability...';

                            // Make AJAX request
                            $.ajax({
                                url: '{{ url('/check-pincode') }}',
                                type: 'POST',
                                data: {
                                    pincode: pincode,
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    checkBtn.disabled = false;
                                    checkBtn.innerHTML = 'Check';

                                    if (response.success && response.serviceable) {
                                        resultDiv.style.color = '#16a34a';
                                        resultDiv.style.background = '#dcfce7';
                                        resultDiv.innerHTML = '<i class="fa fa-check-circle"></i> ' + response.message;
                                    } else {
                                        resultDiv.style.color = '#dc2626';
                                        resultDiv.style.background = '#fee2e2';
                                        resultDiv.innerHTML = '<i class="fa fa-times-circle"></i> ' + response.message;
                                    }
                                },
                                error: function() {
                                    checkBtn.disabled = false;
                                    checkBtn.innerHTML = 'Check';
                                    resultDiv.style.color = '#dc2626';
                                    resultDiv.style.background = '#fee2e2';
                                    resultDiv.innerHTML =
                                        '<i class="fa fa-times-circle"></i> Unable to check pincode. Please try again.';
                                }
                            });
                        }

                        // Allow Enter key to trigger check
                        document.getElementById('pincodeInput').addEventListener('keypress', function(e) {
                            if (e.key === 'Enter') {
                                checkPincode();
                            }
                        });

                        // Only allow numbers
                        document.getElementById('pincodeInput').addEventListener('input', function(e) {
                            this.value = this.value.replace(/[^0-9]/g, '');
                        });
                    </script>

                    <div class="pd-accordion" id="pdDetailAccordion">
                        @php
                            $accordionRows = $ProductAccordionItems ?? collect([]);
                        @endphp
                        @if ($accordionRows->isNotEmpty())
                            @foreach ($accordionRows as $accIndex => $accItem)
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
                        @endif
                    </div>
                </aside>
            </div>

            {{-- <section class="pd-pairing">
                <h2 class="pd-section-title">Pair It With</h2>
                <div class="pd-pair-grid">
                    @foreach ($galleryImages->take(3) as $pairImage)
                        <article class="pd-pair-card">
                            <div class="pd-pair-media">
                                <img src="{{ $pairImage }}" alt="{{ $ProductData->product_nm ?? 'Product' }} styled image {{ $loop->iteration }}">
                            </div>
                            <h3 class="pd-pair-name">{{ $ProductData->product_nm ?? 'Belzzo Sneaker' }}</h3>
                            <p class="pd-pair-copy">{{ $loop->first ? 'Minimal styling that matches the clean product-first layout from your reference design.' : 'Balanced product imagery and whitespace to keep the page premium and easy to scan.' }}</p>
                        </article>
                    @endforeach
                </div>
            </section> --}}

            @php
                $relatedProducts = \Illuminate\Support\Facades\DB::table('tbl_product as p')
                    ->leftJoin('tbl_product_sell as ps', function ($join) {
                        $join->on('p.product_id', '=', 'ps.product_id')->where('ps.status', 1);
                    })
                    ->select(
                        'p.product_id',
                        'p.product_nm',
                        'p.slug',
                        'p.product_thumbnail_img',
                        \Illuminate\Support\Facades\DB::raw('MIN(ps.sell_price) as sell_price'),
                    )
                    ->where('p.status', 1)
                    ->where('p.category_id', $ProductData->category_id ?? 0)
                    ->whereNull('p.deleted_at')
                    ->where('p.product_id', '!=', $productId)
                    ->groupBy('p.product_id', 'p.product_nm', 'p.slug', 'p.product_thumbnail_img')
                    ->orderByDesc('p.product_id')
                    ->limit(4)
                    ->get();

            @endphp

            @if ($relatedProducts->isNotEmpty())
                <section class="pd-related">
                    <h2 class="pd-section-title">Others Also Bought</h2>
                    <div class="pd-related-grid">
                        @foreach ($relatedProducts as $related)
                            <a class="pd-related-card" href="{{ url('product-details/' . $related->slug) }}">
                                <div class="pd-related-media">
                                    <img src="{{ !empty($related->product_thumbnail_img) ? config('app.url') . 'resources/assets/upload/product_thumbnail_img/' . $related->product_thumbnail_img : $defaultThumb }}"
                                        alt="{{ $related->product_nm }}">
                                </div>
                                <h3 class="pd-related-name">{{ $related->product_nm }}</h3>
                                <div class="pd-related-price">
                                    &#8377;{{ number_format((float) ($related->sell_price ?? 0), 2) }}</div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- Customer Reviews Section --}}
            <section class="pd-reviews">
                <div class="pd-reviews-header">
                    <div>
                        <h2 class="pd-section-title">Customer Reviews</h2>
                        <div class="pd-reviews-snapshot">
                            <div class="pd-reviews-big-score">
                                <span class="score">{{ $avgRating > 0 ? number_format($avgRating, 1) : '0.0' }}</span>
                                <span class="label">Out of 5</span>
                            </div>
                            <div>
                                <div class="pd-reviews-stars" style="font-size:22px; margin-bottom:8px;">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= floor($avgRating))
                                            <i class="fa fa-star"></i>
                                        @elseif($i - $avgRating < 1 && $i - $avgRating > 0)
                                            <i class="fa fa-star-half-o"></i>
                                        @else
                                            <i class="fa fa-star-o"></i>
                                        @endif
                                    @endfor
                                </div>
                                <div class="pd-reviews-bars">
                                    @for ($i = 5; $i >= 1; $i--)
                                        @php
                                            $count = $ratingDistribution[$i] ?? 0;
                                            $percentage = $reviewCount > 0 ? ($count / $reviewCount) * 100 : 0;
                                        @endphp
                                        <div class="pd-bar-row">
                                            <span class="bar-label">{{ $i }}</span>
                                            <i class="fa fa-star" style="color:#fbbf24;font-size:11px;"></i>
                                            <div class="bar-track">
                                                <div class="bar-fill" style="width:{{ $percentage }}%"></div>
                                            </div>
                                            <span class="bar-count">{{ $count }}</span>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>
                    @if ($canGiveReview == 1)
                        <button type="button" class="pd-write-review-btn" id="openWriteReview"
                            data-order-id="{{ $ReviewpendingOrderId }}"
                            data-product-id="{{ $ProductData->product_id }}">Write A Review</button>
                    @endif
                </div>

                @if ($reviewCount > 0)
                    <div class="pd-review-grid" id="reviewGrid">
                        @foreach ($ProductReviewData->take(8) as $index => $review)
                            <div class="pd-review-box review-item" data-review-id="{{ $review->review_id }}"
                                onclick="openReviewDetail({{ $review->review_id }})" style="cursor: pointer;">
                                @if ($review->images->count() > 0)
                                    <div class="rv-img-grid">
                                        @php $firstImage = $review->images->first(); @endphp
                                        <div class="rv-img-item">
                                            <img src="{{ config('app.url') }}resources/assets/upload/review_images/{{ $firstImage->image_path }}"
                                                alt="Review photo" onerror="this.style.display='none'">
                                        </div>
                                        @if ($review->images->count() > 1)
                                            <div class="rv-img-more">+{{ $review->images->count() - 1 }}</div>
                                        @endif
                                    </div>
                                @endif
                                <div class="rv-body">
                                    <div class="rv-stars">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="fa fa-star{{ $i <= $review->star ? '' : ' empty' }}"></i>
                                        @endfor
                                    </div>
                                    <p class="rv-text">{{ Str::limit($review->description, 120) }}</p>
                                    <div class="rv-author-row">
                                        <div class="rv-avatar">{{ strtoupper(substr($review->name, 0, 1)) }}</div>
                                        <div>
                                            <div class="rv-author-name">{{ $review->name }}</div>
                                            <div class="rv-verified"><i class="fa fa-check-circle"></i> Verified</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($reviewCount > 8)
                        <div style="text-align: center; margin-top: 2rem;">
                            <button type="button" class="pd-write-review-btn" id="loadMoreReviews"
                                data-product-id="{{ $ProductData->product_id }}" data-offset="8"
                                style="background: #fff; color: var(--pd-ink); border: 2px solid var(--pd-ink);">
                                Load More Reviews
                            </button>
                        </div>
                    @endif
                @else
                    <div style="text-align: center; padding: 3rem 0; color: #999;">
                        <i class="fa fa-star-o" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                        <p style="font-size: 1.1rem;">No reviews yet. Be the first to review this product!</p>
                    </div>
                @endif
            </section>

            {{-- Review Detail Modal --}}
            <div class="rd-overlay" id="reviewDetailOverlay">
                <div class="rd-modal">
                    <button type="button" class="rd-close" id="reviewDetailClose">&times;</button>
                    <div id="reviewDetailContent"></div>
                </div>
            </div>

            <style>
                .rd-overlay {
                    position: fixed;
                    inset: 0;
                    z-index: 10000;
                    background: rgba(0, 0, 0, 0.72);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    padding: 16px;
                    opacity: 0;
                    visibility: hidden;
                    transition: opacity 0.28s, visibility 0.28s;
                }

                .rd-overlay.active {
                    opacity: 1;
                    visibility: visible;
                }

                .rd-modal {
                    background: #fff;
                    border-radius: 18px;
                    width: min(840px, 100%);
                    max-height: 90vh;
                    overflow-y: auto;
                    position: relative;
                    padding: 0;
                    box-shadow: 0 24px 80px rgba(0, 0, 0, 0.22);
                    transform: translateY(24px);
                    transition: transform 0.3s;
                }

                .rd-overlay.active .rd-modal {
                    transform: translateY(0);
                }

                .rd-close {
                    position: absolute;
                    top: 14px;
                    right: 14px;
                    width: 38px;
                    height: 38px;
                    border: none;
                    background: #fff;
                    border-radius: 50%;
                    font-size: 22px;
                    cursor: pointer;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    line-height: 1;
                    color: #18223b;
                    transition: background 0.2s;
                    z-index: 10;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
                }

                .rd-close:hover {
                    background: #f1f5f9;
                }

                /* Modal Content Styles */
                .rd-content {
                    display: flex;
                    flex-direction: column;
                }

                .rd-image-section {
                    position: relative;
                    background: #f8f9fa;
                    padding: 20px;
                    border-radius: 18px 18px 0 0;
                }

                .rd-main-image {
                    width: 100%;
                    max-height: 400px;
                    object-fit: contain;
                    border-radius: 12px;
                    background: #fff;
                }

                .rd-thumbnails {
                    display: flex;
                    gap: 10px;
                    margin-top: 15px;
                    overflow-x: auto;
                    padding: 5px 0;
                }

                .rd-thumbnail {
                    width: 70px;
                    height: 70px;
                    border-radius: 8px;
                    object-fit: cover;
                    cursor: pointer;
                    border: 2px solid transparent;
                    transition: all 0.2s;
                    flex-shrink: 0;
                }

                .rd-thumbnail:hover {
                    border-color: #e45792;
                    transform: scale(1.05);
                }

                .rd-thumbnail.active {
                    border-color: #e45792;
                    box-shadow: 0 2px 8px rgba(228, 87, 146, 0.3);
                }

                .rd-details-section {
                    padding: 25px 30px 30px;
                }

                .rd-stars {
                    display: flex;
                    gap: 4px;
                    color: #fbbf24;
                    font-size: 20px;
                    margin-bottom: 15px;
                }

                .rd-title {
                    font-size: 20px;
                    font-weight: 700;
                    color: #18223b;
                    margin: 0 0 15px;
                    line-height: 1.4;
                }

                .rd-description {
                    font-size: 15px;
                    line-height: 1.7;
                    color: #516079;
                    margin: 0 0 20px;
                    white-space: pre-wrap;
                }

                .rd-author {
                    display: flex;
                    align-items: center;
                    gap: 12px;
                    padding-top: 20px;
                    border-top: 1px solid #e5ebf4;
                }

                .rd-author-avatar {
                    width: 45px;
                    height: 45px;
                    border-radius: 50%;
                    background: linear-gradient(135deg, #e45792, #ff6b9d);
                    color: #fff;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 18px;
                    font-weight: 700;
                    flex-shrink: 0;
                }

                .rd-author-info {
                    flex: 1;
                }

                .rd-author-name {
                    font-size: 15px;
                    font-weight: 700;
                    color: #18223b;
                    margin: 0 0 2px;
                }

                .rd-author-verified {
                    font-size: 13px;
                    color: #16a34a;
                    font-weight: 600;
                }

                .rd-author-verified i {
                    margin-right: 4px;
                }

                .rd-date {
                    font-size: 13px;
                    color: #94a3b8;
                }

                @media (max-width: 768px) {
                    .rd-modal {
                        width: 100%;
                        max-height: 95vh;
                    }

                    .rd-main-image {
                        max-height: 300px;
                    }

                    .rd-details-section {
                        padding: 20px;
                    }
                }
            </style>

            {{-- Write Review Modal --}}
            <div class="wr-modal-overlay" id="wrModalOverlay">
                <div class="wr-modal" style="position:relative;">
                    <button type="button" class="wr-modal-close" id="wrModalClose">&times;</button>
                    <h3>Write A Review</h3>
                    <p class="wr-sub">Share your experience with this product</p>

                    <div class="wr-field">
                        <label class="wr-label">Your Rating</label>
                        <div class="wr-star-select" id="wrStarSelect">
                            <i class="fa fa-star" data-star="1"></i>
                            <i class="fa fa-star" data-star="2"></i>
                            <i class="fa fa-star" data-star="3"></i>
                            <i class="fa fa-star" data-star="4"></i>
                            <i class="fa fa-star" data-star="5"></i>
                        </div>
                    </div>

                    <div class="wr-field">
                        <label class="wr-label">Your Review</label>
                        <textarea id="wrDescription" placeholder="What did you like or dislike about this product?" rows="5"></textarea>
                    </div>

                    <div class="wr-field">
                        <label class="wr-label">Upload Photos (Max 5 images, 2MB each)</label>
                        <div class="wr-upload-zone" id="wrUploadZone">
                            <i class="fa fa-camera"></i>
                            <span>Click to upload or drag & drop images</span>
                            <input type="file" id="wrFileInput" accept="image/*" multiple>
                        </div>
                        <div class="wr-upload-preview" id="wrUploadPreview"></div>
                    </div>

                    <button type="button" class="wr-submit-btn" id="wrSubmitBtn">Submit Review</button>
                </div>
            </div>

            <!-- Size Chart slide-in panel (opens from right) -->
            <div class="sizechart-overlay" id="sizeChartOverlay"></div>
            <aside class="sizechart-panel" id="sizeChartPanel" aria-hidden="true">
                <button type="button" class="sizechart-close" id="sizeChartClose">&times;</button>
                <div class="sizechart-head">
                    <h3>Size Chart</h3>
                    <p style="margin:6px 0 0;color:var(--pd-muted);font-weight:700;font-size:13px;">Choose the best fit for
                        your child</p>
                </div>
                <div class="sizechart-body">
                    <p class="sizechart-note">Below is a general guide. Measurements are approximate.</p>
                    <div style="overflow:auto;border-radius:8px;">
                        <table class="sizechart-table table table-bordered"
                            style="width:100%;border-collapse:collapse;margin-bottom:18px;min-width:100%;">
                            <thead>
                                <tr>
                                    <th
                                        style="text-align:left;padding:10px 12px;border-bottom:2px solid #e6eef8;font-weight:800;background:#fbfdff;">
                                        Age Group</th>
                                    <th
                                        style="text-align:left;padding:10px 12px;border-bottom:2px solid #e6eef8;font-weight:800;background:#fbfdff;">
                                        EURO Size</th>
                                    <th
                                        style="text-align:left;padding:10px 12px;border-bottom:2px solid #e6eef8;font-weight:800;background:#fbfdff;">
                                        Length (cm)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">0-3 MTS</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">17</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">11.6</td>
                                </tr>
                                <tr style="background:#fbfcff;">
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">3-6 MTS</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">18</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">12.2</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">6-9 MTS</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">19</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">12.9</td>
                                </tr>
                                <tr style="background:#fbfcff;">
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">9-12 MTS</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">20</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">13.6</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">1 - 1.5 YRS</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">21</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">14.2</td>
                                </tr>
                                <tr style="background:#fbfcff;">
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">1.5 - 2 YRS</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">22</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">14.9</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">2 - 2.5 Y</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">23</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">15.6</td>
                                </tr>
                                <tr style="background:#fbfcff;">
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">2.5 - 3 Y</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">24</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">16.2</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">3 - 3.5 Y</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">25</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">16.9</td>
                                </tr>
                                <tr style="background:#fbfcff;">
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">3.5 - 4 Y</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">26</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">17.6</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">4 - 4.5 Y</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">27</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">18.2</td>
                                </tr>
                                <tr style="background:#fbfcff;">
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">4.5 - 5 Y</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">28</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">18.9</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">5 - 5.5 Y</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">29</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">19.5</td>
                                </tr>
                                <tr style="background:#fbfcff;">
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">5.5 - 6 Y</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">30</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">20.2</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">6 - 6.5 Y</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">31</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">20.9</td>
                                </tr>
                                <tr style="background:#fbfcff;">
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">6.5 - 7 Y</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">32</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">21.5</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">7 - 8 Y</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">33</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">22.2</td>
                                </tr>
                                <tr style="background:#fbfcff;">
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">8 - 9 Y</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">34</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">22.9</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">9 - 10 Y</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">35</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">23.5</td>
                                </tr>
                                <tr style="background:#fbfcff;">
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">10 - 11 Y</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">36</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">24.2</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">11 - 12 Y</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">37</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">24.9</td>
                                </tr>
                                <tr style="background:#fbfcff;">
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">12 - 13 Y</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">38</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">25.5</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">13 - 14 Y</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">39</td>
                                    <td style="padding:10px 12px;border-bottom:1px solid #f1f6fb;">26.2</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </aside>




        </div>
    </div>

    <script>
        (function() {
            const variantData = @json($variantPayload);
            const mainImage = document.getElementById('pdMainImage');
            const galleryGrid = document.getElementById('pdGalleryGrid');
            const colorButtons = document.querySelectorAll('.pd-color-chip');
            const accordionButtons = document.querySelectorAll('.pd-accordion-button');
            const selectedColor = document.getElementById('pdSelectedColor');
            const salePrice = document.getElementById('pdSalePrice');
            const originalPrice = document.getElementById('pdOriginalPrice');
            const sizeList = document.getElementById('pdSizeList');
            const sizeIdInput = document.getElementById('size_id');
            const colorIdInput = document.getElementById('color_id');
            const productSellInput = document.getElementById('product_sell_id');
            const qtyPriceInput = document.getElementById('qty_price');
            const totalQtyPriceInput = document.getElementById('total_qty_price');
            const maxQtyInput = document.getElementById('CartMaxQty');
            const productName = @json($ProductData->product_nm ?? 'Product');
            let activeColorId = colorIdInput ? colorIdInput.value : Object.keys(variantData)[0];

            function setPrice(sale, original) {
                if (salePrice) {
                    salePrice.innerHTML = '&#8377;' + Number(sale || 0).toFixed(2);
                }

                if (!originalPrice) {
                    return;
                }

                if (Number(original || 0) > Number(sale || 0)) {
                    originalPrice.innerHTML = '&#8377;' + Number(original).toFixed(2);
                    originalPrice.style.display = '';
                } else {
                    originalPrice.style.display = 'none';
                }
            }

            function renderGallery(images) {
                const galleryImages = Array.isArray(images) && images.length ? images : [mainImage.src];

                if (mainImage && galleryImages[0]) {
                    mainImage.src = galleryImages[0];
                }

                if (!galleryGrid) {
                    return;
                }

                // All images as thumbnails; first one is active
                galleryGrid.classList.toggle('is-empty', galleryImages.length <= 1);
                galleryGrid.innerHTML = galleryImages.map((image, index) => {
                    const activeClass = index === 0 ? ' active' : '';
                    return '<button type="button" class="pd-gallery-tile pd-gallery-trigger' + activeClass +
                        '" data-image="' + image + '" data-idx="' + index + '" aria-label="View image ' + (
                            index + 1) + '">' +
                        '<img src="' + image + '" alt="' + productName + ' image ' + (index + 1) + '">' +
                        '</button>';
                }).join('');

                // Click handlers with fade + active state toggle
                const triggers = galleryGrid.querySelectorAll('.pd-gallery-trigger');
                triggers.forEach((trigger) => {
                    trigger.addEventListener('click', function() {
                        const image = this.getAttribute('data-image');
                        if (!image || !mainImage) return;

                        mainImage.style.transition = 'opacity 0.18s';
                        mainImage.style.opacity = '0.4';
                        mainImage.src = image;
                        mainImage.onload = function() {
                            mainImage.style.opacity = '1';
                        };

                        triggers.forEach(t => t.classList.remove('active'));
                        this.classList.add('active');
                    });
                });

                // Sync mobile gallery slides + dots
                const mTrack = document.getElementById('pdMobileGalleryTrack');
                const mDots = document.getElementById('pdMobileGalleryDots');
                if (mTrack) {
                    mTrack.innerHTML = galleryImages.map(function(img) {
                        return '<div class="pd-mobile-gallery-slide"><img src="' + img + '" alt="' +
                            productName + '"></div>';
                    }).join('');
                    mTrack.scrollLeft = 0;
                }
                if (mDots) {
                    mDots.innerHTML = galleryImages.map(function(img, i) {
                        return '<span class="pd-mg-dot' + (i === 0 ? ' active' : '') + '"></span>';
                    }).join('');
                }
            }

            function bindSizeButtons() {
                if (!sizeList) {
                    return;
                }

                sizeList.querySelectorAll('.pd-size-chip').forEach((button) => {
                    button.addEventListener('click', function() {
                        if (this.disabled) {
                            return;
                        }

                        sizeList.querySelectorAll('.pd-size-chip').forEach((item) => item.classList
                            .remove('active'));
                        this.classList.add('active');

                        const sizeId = this.getAttribute('data-size-id') || '';
                        const productSellId = this.getAttribute('data-product-sell-id') || '';
                        const sale = this.getAttribute('data-sale-price') || '0';
                        const original = this.getAttribute('data-original-price') || '0';
                        const stock = this.getAttribute('data-stock') || '1';

                        if (sizeIdInput) sizeIdInput.value = sizeId;
                        if (productSellInput) productSellInput.value = productSellId;
                        if (qtyPriceInput) qtyPriceInput.value = sale;
                        if (totalQtyPriceInput) totalQtyPriceInput.value = sale;
                        if (maxQtyInput) maxQtyInput.value = stock;

                        setPrice(sale, original);
                    });
                });
            }

            function renderSizes(color) {
                if (!sizeList || !color) {
                    return;
                }

                const sizes = Array.isArray(color.sizes) ? color.sizes : [];
                sizeList.innerHTML = sizes.map((size, index) => {
                    const isDisabled = Number(size.stock || 0) <= 0;
                    const isActive = !isDisabled && index === 0;
                    return '<button type="button" class="pd-size-chip' + (isActive ? ' active' : '') + '"' +
                        ' data-size-id="' + (size.id || '') + '"' +
                        ' data-product-sell-id="' + (size.product_sell_id || '') + '"' +
                        ' data-sale-price="' + (size.sell_price || 0) + '"' +
                        ' data-original-price="' + (size.offer_price || 0) + '"' +
                        ' data-stock="' + (size.stock || 0) + '"' +
                        (isDisabled ? ' disabled' : '') + '>' +
                        '<strong>' + (size.name || 'NA') + '</strong>' +
                        '<small>' + (isDisabled ? 'Out' : ((size.stock || 0) + ' Left')) + '</small>' +
                        '</button>';
                }).join('');

                bindSizeButtons();

                const firstActive = sizeList.querySelector('.pd-size-chip.active') || sizeList.querySelector(
                    '.pd-size-chip:not([disabled])') || sizeList.querySelector('.pd-size-chip');
                if (firstActive) {
                    firstActive.click();
                }
            }

            function activateColor(colorId) {
                const color = variantData[colorId];
                if (!color) {
                    return;
                }

                activeColorId = colorId;
                if (colorIdInput) {
                    colorIdInput.value = colorId;
                }

                if (selectedColor) {
                    selectedColor.textContent = String(color.name || 'Color').toUpperCase();
                }

                colorButtons.forEach((button) => {
                    button.classList.toggle('active', button.getAttribute('data-color-id') === colorId);
                });

                renderGallery(color.images || []);
                renderSizes(color);
                setPrice(color.sell_price || 0, color.offer_price || 0);
            }

            colorButtons.forEach((button) => {
                button.addEventListener('click', function() {
                    activateColor(this.getAttribute('data-color-id') || '');
                });
            });

            accordionButtons.forEach((button) => {
                button.addEventListener('click', function() {
                    const item = this.closest('.pd-accordion-item');
                    if (item) {
                        item.classList.toggle('active');
                    }
                });
            });

            if (activeColorId && variantData[activeColorId]) {
                activateColor(activeColorId);
            } else if (Object.keys(variantData).length) {
                activateColor(Object.keys(variantData)[0]);
            }
        })();

        /* ===== IMAGE ZOOM LENS (HD) ===== */
        (function() {
            var wrap = document.getElementById('pdHeroImageWrap');
            var outer = document.getElementById('pdHeroOuter');
            var img = document.getElementById('pdMainImage');
            var lens = document.getElementById('pdZoomLens');
            var panel = document.getElementById('pdZoomPanel');
            if (!wrap || !img || !lens || !panel) return;

            function isMobile() {
                return window.innerWidth < 768;
            }

            // Dedicated HD preload image — ensures the browser fetches full-resolution data
            var hdImg = new Image();
            var hdSrc = '';
            var hdReady = false;

            function preloadHD(src) {
                if (hdSrc === src) return;
                hdSrc = src;
                hdReady = false;
                hdImg = new Image();
                hdImg.onload = function() {
                    hdReady = true;
                };
                hdImg.src = src;
            }

            function updateZoom(e) {
                if (isMobile()) {
                    hideZoom();
                    return;
                }

                var rect = wrap.getBoundingClientRect();
                var pW = rect.width;
                var pH = rect.height;
                var lW = lens.offsetWidth;
                var lH = lens.offsetHeight;

                // Mouse coords relative to the image wrap
                var mx = e.clientX - rect.left;
                var my = e.clientY - rect.top;

                // Clamp lens inside the image boundaries
                var lx = Math.min(Math.max(mx - lW / 2, 0), pW - lW);
                var ly = Math.min(Math.max(my - lH / 2, 0), pH - lH);

                lens.style.left = lx + 'px';
                lens.style.top = ly + 'px';

                var panelW = panel.offsetWidth || 420;
                var panelH = panel.offsetHeight || pH;

                // Fixed zoom factor — identical magnification on every image
                // regardless of the image's native resolution.
                var ZOOM = 3;
                var bgW = pW * ZOOM;
                var bgH = pH * ZOOM;

                // Map lens centre → panel background position
                var bgX = (lx + lW / 2) * ZOOM - panelW / 2;
                var bgY = (ly + lH / 2) * ZOOM - panelH / 2;

                bgX = Math.min(Math.max(bgX, 0), bgW - panelW);
                bgY = Math.min(Math.max(bgY, 0), bgH - panelH);

                panel.style.backgroundImage = 'url(' + hdSrc + ')';
                panel.style.backgroundSize = bgW + 'px ' + bgH + 'px';
                panel.style.backgroundPosition = '-' + bgX + 'px -' + bgY + 'px';
                panel.style.backgroundRepeat = 'no-repeat';
            }

            function showZoom() {
                if (isMobile()) return;
                preloadHD(img.src);
                lens.style.display = 'block';
                panel.style.display = 'block';
            }

            function hideZoom() {
                lens.style.display = 'none';
                panel.style.display = 'none';
            }

            wrap.addEventListener('mouseenter', showZoom);
            wrap.addEventListener('mouseleave', hideZoom);
            wrap.addEventListener('mousemove', function(e) {
                showZoom();
                updateZoom(e);
            });

            // Re-preload when gallery/colour switches the main image
            if (window.MutationObserver) {
                new MutationObserver(function() {
                    preloadHD(img.src);
                    if (panel.style.display !== 'none') {
                        panel.style.backgroundImage = 'url(' + img.src + ')';
                    }
                }).observe(img, {
                    attributes: true,
                    attributeFilter: ['src']
                });
            }
        })();

        /* ===== REVIEWS: Write Modal, Load More, Detail ===== */
        (function() {
            // --- Write Review Modal ---
            var wrOverlay = document.getElementById('wrModalOverlay');
            var wrSelectedRating = 0;
            var wrUploadedFiles = [];

            var openReviewBtn = document.getElementById('openWriteReview');
            if (openReviewBtn) {
                openReviewBtn.addEventListener('click', function() {
                    wrOverlay.classList.add('active');
                    document.body.style.overflow = 'hidden';
                });
            }

            document.getElementById('wrModalClose').addEventListener('click', function() {
                wrOverlay.classList.remove('active');
                document.body.style.overflow = '';
            });
            wrOverlay.addEventListener('click', function(e) {
                if (e.target === wrOverlay) {
                    wrOverlay.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });

            // Star selection
            var wrStars = document.querySelectorAll('#wrStarSelect i');
            wrStars.forEach(function(star) {
                star.addEventListener('mouseenter', function() {
                    var val = parseInt(this.getAttribute('data-star'));
                    wrStars.forEach(function(s, idx) {
                        s.classList.toggle('active', idx < val);
                    });
                });
                star.addEventListener('click', function() {
                    wrSelectedRating = parseInt(this.getAttribute('data-star'));
                    wrStars.forEach(function(s, idx) {
                        s.classList.toggle('active', idx < wrSelectedRating);
                    });
                });
            });
            document.getElementById('wrStarSelect').addEventListener('mouseleave', function() {
                wrStars.forEach(function(s, idx) {
                    s.classList.toggle('active', idx < wrSelectedRating);
                });
            });

            // Image upload
            var wrUploadZone = document.getElementById('wrUploadZone');
            var wrFileInput = document.getElementById('wrFileInput');
            var wrPreview = document.getElementById('wrUploadPreview');

            wrUploadZone.addEventListener('click', function() {
                wrFileInput.click();
            });
            wrUploadZone.addEventListener('dragover', function(e) {
                e.preventDefault();
                wrUploadZone.style.borderColor = '#ff4f8b';
            });
            wrUploadZone.addEventListener('dragleave', function() {
                wrUploadZone.style.borderColor = '';
            });
            wrUploadZone.addEventListener('drop', function(e) {
                e.preventDefault();
                wrUploadZone.style.borderColor = '';
                handleFiles(e.dataTransfer.files);
            });
            wrFileInput.addEventListener('change', function() {
                handleFiles(this.files);
                this.value = '';
            });

            function handleFiles(files) {
                Array.from(files).forEach(function(file) {
                    if (!file.type.startsWith('image/')) {
                        Swal.fire({ icon: 'warning', title: 'Invalid File', text: 'Please upload only image files', confirmButtonColor: '#ff5c9f' });
                        return;
                    }
                    if (file.size > 2 * 1024 * 1024) {
                        Swal.fire({ icon: 'warning', title: 'File Too Large', text: 'Image size should be less than 2MB', confirmButtonColor: '#ff5c9f' });
                        return;
                    }
                    if (wrUploadedFiles.length >= 5) {
                        Swal.fire({ icon: 'warning', title: 'Limit Reached', text: 'Maximum 5 images allowed', confirmButtonColor: '#ff5c9f' });
                        return;
                    }
                    wrUploadedFiles.push(file);
                    renderUploadPreviews();
                });
            }

            function renderUploadPreviews() {
                wrPreview.innerHTML = '';
                wrUploadedFiles.forEach(function(file, idx) {
                    var thumb = document.createElement('div');
                    thumb.className = 'wr-upload-thumb';
                    var img = document.createElement('img');
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        img.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                    thumb.appendChild(img);

                    var removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'wr-thumb-remove';
                    removeBtn.innerHTML = '&times;';
                    removeBtn.setAttribute('data-idx', idx);
                    removeBtn.addEventListener('click', function(e) {
                        e.stopPropagation();
                        wrUploadedFiles.splice(parseInt(this.getAttribute('data-idx')), 1);
                        renderUploadPreviews();
                    });
                    thumb.appendChild(removeBtn);
                    wrPreview.appendChild(thumb);
                });
            }

            // Submit review
            document.getElementById('wrSubmitBtn').addEventListener('click', function() {
                var desc = document.getElementById('wrDescription').value.trim();

                if (wrSelectedRating === 0) {
                    Swal.fire({ icon: 'warning', title: 'Rating Required', text: 'Please select a star rating.', confirmButtonColor: '#ff5c9f' });
                    return;
                }
                if (!desc) {
                    Swal.fire({ icon: 'warning', title: 'Review Required', text: 'Please write your review.', confirmButtonColor: '#ff5c9f' });
                    return;
                }

                var openReviewBtn = document.getElementById('openWriteReview');
                if (!openReviewBtn) {
                    Swal.fire({ icon: 'error', title: 'Error!', text: 'Unable to submit review', confirmButtonColor: '#ff5c9f' });
                    return;
                }

                var productId = openReviewBtn.getAttribute('data-product-id');
                var orderId = openReviewBtn.getAttribute('data-order-id');

                // Convert images to base64
                var imagePromises = wrUploadedFiles.map(function(file) {
                    return new Promise(function(resolve) {
                        var reader = new FileReader();
                        reader.onload = function(e) {
                            // Remove data:image/...;base64, prefix
                            var base64 = e.target.result.split(',')[1];
                            resolve(base64);
                        };
                        reader.readAsDataURL(file);
                    });
                });

                LoaderShow();

                Promise.all(imagePromises).then(function(base64Images) {
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        type: "POST",
                        url: base_url + 'product-rating-action',
                        data: {
                            flag: 'A',
                            product_id: productId,
                            order_id: orderId,
                            name: '{{ session('website_name') }}',
                            email: '{{ session('website_email') }}',
                            star: wrSelectedRating,
                            desc: desc,
                            images: base64Images
                        },
                        dataType: "json",
                        success: function(response) {
                            LoaderHide();
                            if (response.status == 1) {
                                Swal.fire({ icon: 'success', title: 'Thank you!', text: response.message, confirmButtonColor: '#ff5c9f', timer: 1500, showConfirmButton: false });
                                // Close modal and reset form
                                wrOverlay.classList.remove('active');
                                document.body.style.overflow = '';
                                wrSelectedRating = 0;
                                wrStars.forEach(function(s) {
                                    s.classList.remove('active');
                                });
                                document.getElementById('wrDescription').value = '';
                                wrUploadedFiles = [];
                                wrPreview.innerHTML = '';

                                // Reload page to hide review button
                                setTimeout(function() {
                                    location.reload();
                                }, 1500);
                            } else {
                                Swal.fire({ icon: 'error', title: 'Oops!', text: response.message, confirmButtonColor: '#ff5c9f' });
                            }
                        },
                        error: function() {
                            LoaderHide();
                            Swal.fire({ icon: 'error', title: 'Error!', text: 'Failed to submit review. Please try again.', confirmButtonColor: '#ff5c9f' });
                        }
                    });
                });
            });
        })();

        /* Load More Reviews - AJAX based, 4 at a time */
        (function() {
            var loadMoreBtn = document.getElementById('loadMoreReviews');
            if (!loadMoreBtn) return;

            loadMoreBtn.addEventListener('click', function() {
                var productId = this.getAttribute('data-product-id');
                var offset = parseInt(this.getAttribute('data-offset'));

                LoaderShow();

                $.ajax({
                    url: base_url + 'load-more-reviews',
                    type: 'POST',
                    data: {
                        product_id: productId,
                        offset: offset,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        LoaderHide();
                        if (response.status == 1 && response.html) {
                            $('#reviewGrid').append(response.html);

                            if (response.hasMore) {
                                loadMoreBtn.setAttribute('data-offset', offset + 4);
                            } else {
                                loadMoreBtn.style.display = 'none';
                            }
                        }
                    },
                    error: function() {
                        LoaderHide();
                        Swal.fire({ icon: 'error', title: 'Error!', text: 'Failed to load more reviews', confirmButtonColor: '#ff5c9f' });
                    }
                });
            });
        })();

        /* Review Detail Modal */
        function openReviewDetail(reviewId) {
            LoaderShow();
            $.ajax({
                url: base_url + 'review-detail/' + reviewId,
                type: 'GET',
                success: function(response) {
                    LoaderHide();
                    if (response.status == 1) {
                        document.getElementById('reviewDetailContent').innerHTML = response.html;
                        document.getElementById('reviewDetailOverlay').classList.add('active');
                        document.body.style.overflow = 'hidden';
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error!', text: 'Could not load review details. Please try again.', confirmButtonColor: '#ff5c9f' });
                    }
                },
                error: function() {
                    LoaderHide();
                    Swal.fire({ icon: 'error', title: 'Error!', text: 'Failed to load review details. Please try again.', confirmButtonColor: '#ff5c9f' });
                }
            });
        }

        /* Change main image in review modal */
        function changeMainImage(thumbnail) {
            var mainImage = document.getElementById('rdMainImage');
            if (mainImage) {
                mainImage.src = thumbnail.src;

                // Update active thumbnail
                var thumbnails = document.querySelectorAll('.rd-thumbnail');
                thumbnails.forEach(function(thumb) {
                    thumb.classList.remove('active');
                });
                thumbnail.classList.add('active');
            }
        }

        (function() {
            var overlay = document.getElementById('reviewDetailOverlay');
            var closeBtn = document.getElementById('reviewDetailClose');

            function closeRD() {
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }

            if (closeBtn) closeBtn.addEventListener('click', closeRD);
            if (overlay) {
                overlay.addEventListener('click', function(e) {
                    if (e.target === overlay) closeRD();
                });
            }
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && overlay && overlay.classList.contains('active')) closeRD();
            });
        })();

        /* Size Chart open/close (slide-in from right) */
        (function() {
            var openBtn = document.getElementById('openSizeChart');
            var overlay = document.getElementById('sizeChartOverlay');
            var panel = document.getElementById('sizeChartPanel');
            var closeBtn = document.getElementById('sizeChartClose');

            function openSC() {
                if (!overlay || !panel) return;
                overlay.classList.add('active');
                panel.classList.add('open');
                panel.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            }

            function closeSC() {
                if (!overlay || !panel) return;
                overlay.classList.remove('active');
                panel.classList.remove('open');
                panel.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }

            if (openBtn) openBtn.addEventListener('click', function(e) {
                e.preventDefault();
                openSC();
            });
            if (closeBtn) closeBtn.addEventListener('click', function(e) {
                e.preventDefault();
                closeSC();
            });
            if (overlay) overlay.addEventListener('click', function(e) {
                if (e.target === overlay) closeSC();
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') closeSC();
            });
        })();

        /* Mobile gallery — dots indicator + lightbox on tap */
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

            track.addEventListener('scroll', updateDots, {
                passive: true
            });

            // Tap dot → scroll to that slide
            dotsWrap.addEventListener('click', function(e) {
                var dot = e.target.closest('.pd-mg-dot');
                if (!dot) return;
                var dots = Array.from(dotsWrap.querySelectorAll('.pd-mg-dot'));
                var idx = dots.indexOf(dot);
                if (idx >= 0) track.scrollTo({
                    left: idx * track.offsetWidth,
                    behavior: 'smooth'
                });
            });

            // Tap slide → open lightbox at current slide index
            track.addEventListener('click', function(e) {
                var slide = e.target.closest('.pd-mobile-gallery-slide');
                if (!slide) return;
                var slides = Array.from(track.querySelectorAll('.pd-mobile-gallery-slide'));
                var idx = slides.indexOf(slide);
                if (window.pdOpenLightbox) window.pdOpenLightbox(idx);
            });
        })();

        /* Lightbox — fullscreen image gallery */
        (function() {
            var overlay = document.getElementById('pdLightbox');
            var lbTrack = document.getElementById('pdLbTrack');
            var lbThumbs = document.getElementById('pdLbThumbs');
            var lbCounter = document.getElementById('pdLbCounter');
            var lbClose = document.getElementById('pdLbClose');
            var lbPrev = document.getElementById('pdLbPrev');
            var lbNext = document.getElementById('pdLbNext');
            var lbZoomBtn = document.getElementById('pdLbZoom');
            var lbZoomBadge = document.getElementById('pdLbZoomBadge');
            if (!overlay || !lbTrack) return;

            var lbImages = [];
            var lbCurrent = 0;
            var lbScale = 1;
            var lbOffX = 0,
                lbOffY = 0;

            function getImages() {
                // Prefer mobile track images (always most up-to-date after color change)
                var mTrack = document.getElementById('pdMobileGalleryTrack');
                if (mTrack) {
                    var imgs = Array.from(mTrack.querySelectorAll('img')).map(function(i) {
                        return i.src;
                    });
                    if (imgs.length) return imgs;
                }
                // Fallback: desktop hero + gallery tiles
                var result = [];
                var hero = document.getElementById('pdMainImage');
                if (hero) result.push(hero.src);
                document.querySelectorAll('.pd-gallery-trigger img').forEach(function(i) {
                    result.push(i.src);
                });
                return result;
            }

            function buildSlides(images) {
                lbTrack.style.transition = 'none';
                lbTrack.style.transform = 'translateX(0)';
                lbTrack.innerHTML = images.map(function(src) {
                    return '<div class="pd-lb-slide"><img src="' + src + '" draggable="false" alt=""></div>';
                }).join('');

                lbThumbs.innerHTML = images.map(function(src, i) {
                    return '<div class="pd-lb-thumb" data-idx="' + i + '">' +
                        '<img src="' + src + '" draggable="false" alt=""></div>';
                }).join('');
            }

            function applyZoom(scale, ox, oy) {
                var slides = lbTrack.querySelectorAll('.pd-lb-slide');
                var slide = slides[lbCurrent];
                var img = slide ? slide.querySelector('img') : null;
                if (!img) return;
                lbScale = Math.max(1, Math.min(4, scale));
                lbOffX = lbScale === 1 ? 0 : ox;
                lbOffY = lbScale === 1 ? 0 : oy;
                img.style.transform = lbScale === 1 ? '' :
                    'scale(' + lbScale + ') translate(' + (lbOffX / lbScale) + 'px,' + (lbOffY / lbScale) + 'px)';
                slide.classList.toggle('is-zoomed', lbScale > 1);
                if (lbZoomBtn) {
                    lbZoomBtn.classList.toggle('active', lbScale > 1);
                    lbZoomBtn.innerHTML = lbScale > 1 ? '&#8722;' : '&#43;';
                    lbZoomBtn.title = lbScale > 1 ? 'Zoom out' : 'Zoom in';
                }
                if (lbZoomBadge) {
                    lbZoomBadge.textContent = Math.round(lbScale * 100) + '%';
                    lbZoomBadge.classList.toggle('visible', lbScale > 1);
                }
            }

            function resetZoom() {
                applyZoom(1, 0, 0);
            }

            function goTo(idx, animate) {
                resetZoom();
                lbCurrent = (idx + lbImages.length) % lbImages.length;
                lbTrack.style.transition = animate ? 'transform 0.32s ease' : 'none';
                lbTrack.style.transform = 'translateX(-' + (lbCurrent * 100) + '%)';

                lbThumbs.querySelectorAll('.pd-lb-thumb').forEach(function(t, i) {
                    t.classList.toggle('active', i === lbCurrent);
                });
                var activeThumb = lbThumbs.querySelector('.pd-lb-thumb.active');
                if (activeThumb) activeThumb.scrollIntoView({
                    inline: 'center',
                    behavior: 'smooth',
                    block: 'nearest'
                });

                if (lbCounter) lbCounter.textContent = (lbCurrent + 1) + ' / ' + lbImages.length;
                if (lbPrev) lbPrev.style.display = lbImages.length < 2 ? 'none' : '';
                if (lbNext) lbNext.style.display = lbImages.length < 2 ? 'none' : '';
            }

            /* Public API */
            window.pdOpenLightbox = function(startIdx) {
                lbImages = getImages();
                if (!lbImages.length) return;
                buildSlides(lbImages);
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
                goTo(startIdx || 0, false);
            };

            function closeLb() {
                overlay.classList.remove('active');
                document.body.style.overflow = '';
                resetZoom();
            }

            if (lbClose) lbClose.addEventListener('click', closeLb);
            overlay.addEventListener('click', function(e) {
                if (e.target === overlay) closeLb();
            });

            document.addEventListener('keydown', function(e) {
                if (!overlay.classList.contains('active')) return;
                if (e.key === 'Escape') closeLb();
                if (e.key === 'ArrowLeft' && lbScale <= 1) goTo(lbCurrent - 1, true);
                if (e.key === 'ArrowRight' && lbScale <= 1) goTo(lbCurrent + 1, true);
            });

            if (lbPrev) lbPrev.addEventListener('click', function() {
                goTo(lbCurrent - 1, true);
            });
            if (lbNext) lbNext.addEventListener('click', function() {
                goTo(lbCurrent + 1, true);
            });

            lbThumbs.addEventListener('click', function(e) {
                var thumb = e.target.closest('.pd-lb-thumb');
                if (!thumb) return;
                goTo(parseInt(thumb.getAttribute('data-idx'), 10), true);
            });

            /* ── Zoom button click ── */
            if (lbZoomBtn) {
                lbZoomBtn.addEventListener('click', function() {
                    lbScale > 1 ? applyZoom(1, 0, 0) : applyZoom(2, 0, 0);
                });
            }

            /* ── Double-click to zoom in / out ── */
            lbTrack.addEventListener('dblclick', function(e) {
                var img = e.target.closest('.pd-lb-slide img');
                if (!img) return;
                if (lbScale > 1) {
                    applyZoom(1, 0, 0);
                    return;
                }
                var rect = img.getBoundingClientRect();
                var cx = e.clientX - rect.left - rect.width / 2;
                var cy = e.clientY - rect.top - rect.height / 2;
                applyZoom(2.5, -cx * 2.5, -cy * 2.5);
            });

            /* ── Mouse wheel to zoom ── */
            lbTrack.addEventListener('wheel', function(e) {
                if (!overlay.classList.contains('active')) return;
                e.preventDefault();
                applyZoom(lbScale + (e.deltaY < 0 ? 0.35 : -0.35), lbOffX, lbOffY);
            }, {
                passive: false
            });

            /* ── Mouse drag to pan when zoomed ── */
            var drag = {
                on: false,
                sx: 0,
                sy: 0,
                ox: 0,
                oy: 0
            };
            lbTrack.addEventListener('mousedown', function(e) {
                if (lbScale <= 1) return;
                e.preventDefault();
                drag.on = true;
                drag.sx = e.clientX;
                drag.sy = e.clientY;
                drag.ox = lbOffX;
                drag.oy = lbOffY;
                var slide = lbTrack.querySelectorAll('.pd-lb-slide')[lbCurrent];
                if (slide) slide.classList.add('is-dragging');
            });
            document.addEventListener('mousemove', function(e) {
                if (!drag.on) return;
                applyZoom(lbScale, drag.ox + (e.clientX - drag.sx), drag.oy + (e.clientY - drag.sy));
            });
            document.addEventListener('mouseup', function() {
                if (!drag.on) return;
                drag.on = false;
                var slide = lbTrack.querySelectorAll('.pd-lb-slide')[lbCurrent];
                if (slide) slide.classList.remove('is-dragging');
            });

            /* ── Touch swipe (blocked when zoomed) + pinch-to-zoom ── */
            var touchStartX = null;
            var pinch = {
                on: false,
                d0: 0,
                s0: 1
            };

            function touchDist(t) {
                var dx = t.touches[0].clientX - t.touches[1].clientX;
                var dy = t.touches[0].clientY - t.touches[1].clientY;
                return Math.sqrt(dx * dx + dy * dy);
            }

            lbTrack.addEventListener('touchstart', function(e) {
                if (e.touches.length === 2) {
                    pinch.on = true;
                    pinch.d0 = touchDist(e);
                    pinch.s0 = lbScale;
                    e.preventDefault();
                    return;
                }
                if (lbScale > 1) return;
                touchStartX = e.touches[0].clientX;
            }, {
                passive: false
            });

            lbTrack.addEventListener('touchmove', function(e) {
                if (pinch.on && e.touches.length === 2) {
                    applyZoom(pinch.s0 * (touchDist(e) / pinch.d0), lbOffX, lbOffY);
                    e.preventDefault();
                }
            }, {
                passive: false
            });

            lbTrack.addEventListener('touchend', function(e) {
                if (e.touches.length < 2) pinch.on = false;
                if (touchStartX === null) return;
                var diff = touchStartX - e.changedTouches[0].clientX;
                if (Math.abs(diff) > 40) goTo(lbCurrent + (diff > 0 ? 1 : -1), true);
                touchStartX = null;
            }, {
                passive: true
            });

            /* Desktop: hero image click → open lightbox (thumbnails do NOT open lightbox) */
            document.addEventListener('click', function(e) {
                var hero = e.target.closest('#pdMainImage');
                if (!hero) return;

                lbImages = getImages();
                if (!lbImages.length) return;
                buildSlides(lbImages);

                var startIdx = 0;
                var curSrc = hero.src;
                lbImages.forEach(function(src, i) {
                    if (src === curSrc) startIdx = i;
                });

                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
                goTo(startIdx, false);
            });
        })();
    </script>

    <!-- Features Section -->
    @include('components.features-section')

    {{-- Mobile Product Sticky Bar (appears on scroll) --}}
    <div class="pd-mobile-sticky" id="pdMobileSticky">
        <button type="button" class="pd-ms-cart" onclick="AddToCart()">Add To Cart</button>
        <button type="button" class="pd-ms-buynow" onclick="BuyNow()">Buy Now</button>
        <button type="button" class="pd-ms-wishlist{{ $isInWishlist ? ' active' : '' }}" onclick="ToggleWishlist({{ $productId }})" aria-label="Toggle Wishlist">
            <i class="{{ $isInWishlist ? 'fa fa-heart' : 'fa-regular fa-heart' }}"></i>
        </button>
    </div>

    <script>
    (function() {
        var actionRow = document.querySelector('.pd-action-row');
        var stickyBar = document.getElementById('pdMobileSticky');
        if (!actionRow || !stickyBar) return;

        var mbb = document.getElementById('belzzoMobileBottomBar');
        var mbbH = mbb ? mbb.offsetHeight : 56;
        var ticking = false;

        function check() {
            var rect = actionRow.getBoundingClientRect();
            var winH = window.innerHeight;
            if (rect.bottom < winH - mbbH) {
                stickyBar.classList.add('pd-ms-visible');
                actionRow.classList.add('pd-action-row-hidden');
            } else {
                stickyBar.classList.remove('pd-ms-visible');
                actionRow.classList.remove('pd-action-row-hidden');
            }
        }

        window.addEventListener('scroll', function() {
            if (!ticking) {
                window.requestAnimationFrame(function() {
                    check();
                    ticking = false;
                });
                ticking = true;
            }
        }, { passive: true });
        window.addEventListener('resize', check);
        check();
    })();
    </script>

@endsection
