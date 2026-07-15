@section('meta')
    <meta name="description" content="{{ $PageSeo->meta_description }}">
    <meta name="keywords" content="{{ $PageSeo->meta_keyword }}">
    <meta name="author" content="{{ config('app.name') }}">
    <meta name="robots" content="index, follow">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="{{ $PageSeo->meta_title }}">
    <meta property="og:description" content="{{ $PageSeo->meta_description }}">
    <meta property="og:type" content="product">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $PageSeo->meta_title }}">
    <meta name="twitter:description" content="{{ $PageSeo->meta_description }}">
    <meta name="twitter:site" content="@yourbrand">
    <meta name="twitter:creator" content="@yourbrand">
@endsection

@extends('include.layout')
@section('content')
    <div class="page-content" style="background: #FDFEFF;">
        <style>
            /* Hero Section */
            .belzzo-shop-hero {
                padding: 4.5rem 0 3rem;
                text-align: center;
                background: linear-gradient(180deg, #ffffff 0%, #fafafa 100%);
                margin-bottom: 2.5rem;
            }

            .belzzo-shop-hero h1 {
                font-size: clamp(2.8rem, 6vw, 4.5rem);
                font-weight: 900;
                letter-spacing: -0.03em;
                color: #0f172a;
                margin: 0 0 0.8rem;
                text-transform: uppercase;
            }

            .belzzo-shop-hero p.lead {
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

            .shop-top-filters {
                margin-bottom: 28px;
                padding: 20px 24px;
                border: 1px solid #e5e5e5;
                border-radius: 20px;
                background: #ffffff;
                box-shadow: 0 2px 12px rgba(15, 23, 42, 0.05);
            }

            .shop-filter-bar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                flex-wrap: wrap;
            }

            .shop-filter-left,
            .shop-filter-right {
                display: flex;
                align-items: center;
                gap: 12px;
                flex-wrap: wrap;
            }

            .shop-filter-search {
                min-width: 240px;
                max-width: 320px;
            }

            .shop-filter-search .form-control {
                height: 48px;
                border-radius: 999px;
                border: 1px solid #ddd1bf;
                padding: 0 18px;
                background: #fff;
            }

            .shop-filter-dropdown {
                position: relative;
            }

            .shop-filter-trigger {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                min-height: 48px;
                padding: 10px 18px;
                border: 1px solid #ddd1bf;
                border-radius: 999px;
                background: #fff;
                color: #1f2937;
                font-weight: 700;
                transition: all 0.2s ease;
            }

            .shop-filter-trigger.is-open,
            .shop-filter-trigger.is-selected,
            .shop-filter-trigger.active,
            .shop-filter-trigger:hover {
                border-color: #ff5c8a;
                color: #ff5c8a;
                background: #fff8fb;
            }

            .shop-filter-trigger .filter-badge {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-width: 20px;
                height: 20px;
                padding: 0 6px;
                border-radius: 999px;
                background: #ff5c8a;
                color: #fff;
                font-size: 11px;
                font-weight: 800;
                margin-left: 4px;
            }

            .shop-filter-panel {
                position: absolute;
                top: calc(100% + 12px);
                left: 0;
                z-index: 40;
                width: min(320px, calc(100vw - 32px));
                padding: 18px;
                border: 1px solid #eadfce;
                border-radius: 22px;
                background: #fff;
                box-shadow: 0 24px 50px rgba(30, 41, 59, 0.12);
                display: none;
            }

            .shop-filter-panel.open {
                display: block;
            }

            .shop-filter-panel h6 {
                margin-bottom: 12px;
                font-size: 14px;
                font-weight: 800;
                letter-spacing: 0.06em;
                text-transform: uppercase;
            }

            .shop-color-grid,
            .shop-size-grid {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
            }

            .shop-color-pill,
            .shop-size-pill {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                padding: 10px 12px;
                border: 1px solid #e6dfd3;
                border-radius: 14px;
                background: #fff;
                font-weight: 700;
                color: #334155;
                cursor: pointer;
            }

            .shop-size-pill {
                min-width: 68px;
                justify-content: center;
                border-radius: 999px;
            }

            .shop-color-pill input,
            .shop-size-pill input,
            .shop-filter-check input {
                display: none;
            }

            .shop-color-pill .swatch {
                width: 18px;
                height: 18px;
                border-radius: 999px;
                border: 1px solid rgba(15, 23, 42, 0.1);
                background: var(--swatch, #111827);
            }

            .shop-color-pill.active,
            .shop-size-pill.active {
                border-color: #ff5c8a;
                box-shadow: 0 0 0 3px rgba(255, 92, 138, 0.12);
                color: #111827;
            }

            .shop-size-pill.active {
                background: #111827;
                border-color: #111827;
                color: #fff;
                box-shadow: none;
            }

            .shop-filter-option-list {
                display: flex;
                flex-direction: column;
                gap: 10px;
                max-height: 250px;
                overflow-y: auto;
            }

            .shop-filter-check {
                display: flex;
                align-items: center;
                gap: 10px;
                font-weight: 600;
                color: #475569;
                cursor: pointer;
            }

            .shop-filter-check .indicator {
                width: 16px;
                height: 16px;
                border: 1px solid #d2c4b0;
                border-radius: 50%;
                flex: 0 0 16px;
            }

            .shop-filter-check.active .indicator {
                background: #ff5c8a;
                border-color: #ff5c8a;
                box-shadow: inset 0 0 0 3px #fff;
            }

            .shop-price-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .shop-price-grid input {
                height: 44px;
                border: 1px solid #ddd1bf;
                border-radius: 14px;
                padding: 0 14px;
                font-weight: 600;
            }

            .shop-filter-actions {
                display: flex;
                gap: 10px;
                margin-top: 16px;
            }

            .shop-filter-actions .btn {
                flex: 1;
                min-height: 42px;
                border-radius: 14px;
                font-weight: 700;
            }

            .shop-filter-chip-list {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                margin-top: 16px;
            }

            .shop-filter-chip {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 8px 14px;
                border-radius: 999px;
                background: #fff;
                border: 1px solid #e4d9c8;
                color: #475569;
                font-size: 13px;
                font-weight: 700;
            }

            .shop-filter-chip button {
                border: 0;
                background: transparent;
                color: inherit;
                line-height: 1;
            }

            .shop-grid-head {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                margin-bottom: 18px;
                flex-wrap: wrap;
            }

            .shop-grid-head .page-text {
                margin: 0;
            }

            .shop-sort-wrap {
                min-width: 150px;
            }

            .shop-toolbar-legacy {
                display: none;
            }

            /* Premium Product Card */
            /* 5 Products Per Row Layout */
            .shop-catalog-grid>[class*="col-"] {
                flex: 0 0 auto;
            }

            @media (min-width: 1400px) {
                .shop-catalog-grid>[class*="col-"] {
                    width: 20%;
                    max-width: 20%;
                }
            }

            @media (min-width: 1200px) and (max-width: 1399.98px) {
                .shop-catalog-grid>[class*="col-"] {
                    width: 25%;
                    max-width: 25%;
                }
            }

            @media (min-width: 992px) and (max-width: 1199.98px) {
                .shop-catalog-grid>[class*="col-"] {
                    width: 33.333333%;
                    max-width: 33.333333%;
                }
            }

            .shop-catalog-grid .shop-card {
                height: 100%;
                border-radius: 24px;
                background: #ffb2d130;
                padding: 0.5rem;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
                transition: all 0.3s ease;
                display: flex;
                flex-direction: column;
            }

            /* .shop-catalog-grid .shop-card:hover {
                    transform: translateY(-5px);
                    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
                } */

            .shop-catalog-grid .dz-media {
                position: relative;
                overflow: hidden;
                border-radius: 20px;
                background: #ebebec;
                /* padding: 2rem; */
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
                transition: transform 0.3s ease, opacity 0.25s ease;
                display: block;
                position: relative;
                z-index: 1;
            }

            /* Secondary image (hover) - hidden by default and fades in on hover */
            .shop-catalog-grid .dz-media .hover-img {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: contain;
                opacity: 0;
                transition: opacity 0.25s ease, transform 0.3s ease;
                z-index: 2;
                display: block;
            }

            /* On hover, show hover-img and slightly hide/scale down main image */
            .shop-catalog-grid .shop-card:hover .dz-media .hover-img {
                opacity: 1;
                transform: scale(1.02);
            }

            .shop-catalog-grid .shop-card:hover .dz-media .main-img {
                transform: scale(1.05);
                opacity: 0;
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

            /* Benefits Section */
            .belzzo-shop-benefits {
                margin-top: 5rem;
                padding: 3rem 0 4rem;
                background: linear-gradient(180deg, #fafafa 0%, #ffffff 100%);
            }

            .belzzo-benefits-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 2.5rem;
                max-width: 1000px;
                margin: 0 auto;
            }

            .belzzo-benefit-item {
                text-align: center;
                padding: 1.5rem;
            }

            .belzzo-benefit-icon {
                width: 72px;
                height: 72px;
                margin: 0 auto 1.2rem;
                border-radius: 16px;
                background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
            }

            .belzzo-benefit-icon svg {
                color: #64748b;
            }

            .belzzo-benefit-title {
                font-size: 1.1rem;
                font-weight: 800;
                color: #1e293b;
                margin: 0 0 0.5rem;
                letter-spacing: -0.01em;
            }

            .belzzo-benefit-desc {
                font-size: 0.92rem;
                color: #64748b;
                line-height: 1.6;
                margin: 0;
            }

            @media (hover: none),
            (pointer: coarse) {
                .shop-catalog-grid .dz-media .hover-img {
                    display: none;
                }

                .shop-catalog-grid .shop-card:hover .dz-media .main-img {
                    opacity: 1;
                    transform: none;
                }
            }

            @media (max-width: 991.98px) {
                .shop-filter-search {
                    min-width: 100%;
                    max-width: 100%;
                }

                .shop-filter-left,
                .shop-filter-right {
                    width: 100%;
                }
            }

            @media (max-width: 767.98px) {
                .belzzo-shop-hero {
                    padding: 3rem 0 2rem;
                }

                .belzzo-shop-hero h1 {
                    font-size: 2.2rem;
                }

                .belzzo-category-pills {
                    gap: 0.5rem;
                }

                .belzzo-category-pill {
                    padding: 0.5rem 1.2rem;
                    font-size: 0.88rem;
                }

                .shop-top-filters {
                    padding: 16px;
                    border-radius: 18px;
                }

                /* Filter bar: 2-column pill grid on mobile */
                .shop-filter-left {
                    display: grid;
                    grid-template-columns: repeat(2, 1fr);
                    gap: 10px;
                }

                .shop-filter-search {
                    grid-column: 1 / -1;
                    min-width: unset;
                    max-width: unset;
                }

                .shop-filter-dropdown {
                    position: relative;
                    width: 100%;
                }

                .shop-filter-trigger {
                    width: 100%;
                    justify-content: center;
                    font-size: 13px;
                    padding: 9px 10px;
                    gap: 6px;
                }

                .shop-filter-panel {
                    position: absolute;
                    top: calc(100% + 8px);
                    left: 0;
                    width: min(300px, calc(100vw - 32px));
                    z-index: 200;
                }

                /*
                     * Right-column panels (Size = 3rd child, Price = 5th child of
                     * .shop-filter-left after the full-width search row) open to
                     * the right of their button — flip them so they anchor to the
                     * button's right edge instead of left.
                     */
                .shop-filter-left>.shop-filter-dropdown:nth-child(3) .shop-filter-panel,
                .shop-filter-left>.shop-filter-dropdown:nth-child(5) .shop-filter-panel {
                    left: auto;
                    right: 0;
                }

                .shop-filter-right {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 10px;
                    width: 100%;
                }

                /* Prevent grid cells from overflowing their column */
                .shop-filter-right>* {
                    min-width: 0;
                    overflow: hidden;
                }

                .shop-sort-wrap {
                    width: 100%;
                    min-width: 0;
                }

                /* Force the select to fill its container and never overflow */
                .shop-sort-wrap select,
                .shop-sort-wrap .default-select {
                    width: 100% !important;
                    max-width: 100% !important;
                    box-sizing: border-box;
                }

                .belzzo-benefits-grid {
                    grid-template-columns: 1fr;
                    gap: 2rem;
                }
            }
        </style>

        <!-- Hero Section -->
        <section class="belzzo-shop-hero">
            <div class="container">
                <h1>{{ request()->get('group') ? strtoupper(request()->get('group')) : (request()->get('gender') ? strtoupper(request()->get('gender')) : 'SHOP') }}
                </h1>
                <p class="lead">Discover premium footwear designed for little feet. Experience comfort, style, and quality
                    in every step.</p>

                <!-- Category Filter Pills -->
                <div class="belzzo-category-pills">
                    <a href="{{ url('shop') }}"
                        class="belzzo-category-pill {{ !request()->get('group') && !request()->get('gender') ? 'active' : '' }}">All
                        Items</a>
                    <a href="{{ url('shop?group=boys') }}"
                        class="belzzo-category-pill {{ request()->get('group') == 'boys' ? 'active' : '' }}">Boys</a>
                    <a href="{{ url('shop?group=girls') }}"
                        class="belzzo-category-pill {{ request()->get('group') == 'girls' ? 'active' : '' }}">Girls</a>
                    <a href="{{ url('shop?group=unisex') }}"
                        class="belzzo-category-pill {{ request()->get('group') == 'unisex' ? 'active' : '' }}">Unisex</a>
                    <a href="{{ url('accessories') }}" class="belzzo-category-pill">Accessories</a>
                </div>
            </div>
        </section>

        <section class="content-inner-3 pt-0 z-index-unset">
            <div class="container">
                <div class="shop-top-filters">
                    <div class="shop-filter-bar">
                        <div class="shop-filter-left">
                            <div class="shop-filter-search">
                                <input name="dzSearch" type="search" class="form-control" placeholder="Search products">
                            </div>

                            <div class="shop-filter-dropdown">
                                <button type="button" class="shop-filter-trigger" data-filter-target="#shopColorPanel">
                                    <i class="fa fa-tint"></i>
                                    <span>Color</span>
                                    <span class="filter-badge" style="display: none;">0</span>
                                    <i class="fa fa-angle-down"></i>
                                </button>
                                <div class="shop-filter-panel" id="shopColorPanel">
                                    <h6>Select Color</h6>
                                    <div class="shop-color-grid">
                                        @foreach ($ColorShoes as $row)
                                            <label class="shop-color-pill" style="--swatch: {{ $row->color_cd }}">
                                                <input type="radio" name="radioNoLabel" value="{{ $row->color_cd }}">
                                                <span class="swatch"></span>
                                                <span>{{ $row->color_nm }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    <div class="shop-filter-actions">
                                        <button type="button" class="btn btn-outline-secondary shop-filter-clear"
                                            data-clear-target="radioNoLabel">Clear</button>
                                        <button type="button" class="btn btn-secondary shop-filter-apply">Apply</button>
                                    </div>
                                </div>
                            </div>

                            <div class="shop-filter-dropdown">
                                <button type="button" class="shop-filter-trigger" data-filter-target="#shopSizePanel">
                                    <i class="fa fa-expand"></i>
                                    <span>Size</span>
                                    <span class="filter-badge" style="display: none;">0</span>
                                    <i class="fa fa-angle-down"></i>
                                </button>
                                <div class="shop-filter-panel" id="shopSizePanel">
                                    <h6>Select Size</h6>
                                    <div class="shop-size-grid">
                                        @foreach ($SizeShoes as $row)
                                            <label class="shop-size-pill">
                                                <input type="radio" name="ShoesSize" value="{{ $row->size_id }}">
                                                <span>{{ $row->size }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    <div class="shop-filter-actions">
                                        <button type="button" class="btn btn-outline-secondary shop-filter-clear"
                                            data-clear-target="ShoesSize">Clear</button>
                                        <button type="button" class="btn btn-secondary shop-filter-apply">Apply</button>
                                    </div>
                                </div>
                            </div>

                            <div class="shop-filter-dropdown">
                                <button type="button" class="shop-filter-trigger"
                                    data-filter-target="#shopSubCategoryPanel">
                                    <i class="fa fa-th-large"></i>
                                    <span>Sub Category</span>
                                    <span class="filter-badge" style="display: none;">0</span>
                                    <i class="fa fa-angle-down"></i>
                                </button>
                                <div class="shop-filter-panel" id="shopSubCategoryPanel">
                                    <h6>Select Sub Category</h6>
                                    <div class="shop-filter-option-list">
                                        @foreach ($SubCategoryShoes as $row)
                                            <label class="shop-filter-check">
                                                <input type="radio" name="shopSubCategory"
                                                    value="{{ $row->sub_category_id }}">
                                                <span class="indicator"></span>
                                                <span>{{ $row->sub_category_nm }} ({{ $row->product_count }})</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    <div class="shop-filter-actions">
                                        <button type="button" class="btn btn-outline-secondary shop-filter-clear"
                                            data-clear-target="shopSubCategory">Clear</button>
                                        <button type="button" class="btn btn-secondary shop-filter-apply">Apply</button>
                                    </div>
                                </div>
                            </div>

                            <div class="shop-filter-dropdown">
                                <button type="button" class="shop-filter-trigger" data-filter-target="#shopPricePanel">
                                    <i class="fa fa-inr"></i>
                                    <span>Price</span>
                                    <span class="filter-badge" style="display: none;">0</span>
                                    <i class="fa fa-angle-down"></i>
                                </button>
                                <div class="shop-filter-panel" id="shopPricePanel">
                                    <h6>Price Range</h6>
                                    <div class="shop-price-grid">
                                        <input type="number" id="priceMinInput" min="0" placeholder="Min price">
                                        <input type="number" id="priceMaxInput" min="0" placeholder="Max price">
                                    </div>
                                    <input type="hidden" id="priceMin">
                                    <input type="hidden" id="activeGroup" value="{{ $active_group ?? '' }}">
                                    <input type="hidden" id="priceMax">
                                    <div class="shop-filter-actions">
                                        <button type="button"
                                            class="btn btn-outline-secondary shop-filter-price-reset">Clear</button>
                                        <button type="button"
                                            class="btn btn-secondary shop-filter-price-apply">Apply</button>
                                    </div>
                                </div>
                            </div>


                        </div>
                        <div class="shop-filter-right">
                            <button type="button" class="btn btn-outline-dark btn-sm btn-sharp shop-filter-reset-all"
                                style="font-size: 16px;padding: 13px">Reset Filters</button>
                            <div class="form-group shop-sort-wrap mb-0"
                                style="border: 1px solid #444444;border-radius: 12px;">
                                <select class="default-select soft-by" id="soft_by" name="soft_by"
                                    style="border: 1px solid #444444!important;">
                                    <option value="latest">Latest</option>
                                    <option value="low_high">Low to High</option>
                                    <option value="high_low">High to Low</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="shop-filter-chip-list" id="shopFilterChipList"></div>
                </div>

                <div class="shop-grid-head">
                    <p class="page-text">Showing {{ ($page - 1) * $limit + 1 }}–{{ min($page * $limit, $total) }} of
                        {{ $total }} Results</p>
                </div>

                <div class="shop-toolbar-legacy">
                    <div class="filter-wrapper">
                        <div class="filter-left-area">
                            <ul class="filter-tag"></ul>
                            <span class="page-text">Showing
                                {{ ($page - 1) * $limit + 1 }}–{{ min($page * $limit, $total) }} Of {{ $total }}
                                Results</span>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 tab-content" id="pills-tabContent">
                        <div class="tab-pane fade active show" id="tab-list-column" role="tabpanel"
                            aria-labelledby="tab-list-column-btn">

                            @if (!empty($products) && count($products) > 0)
                                <div class="row gx-xl-4 g-3 mb-xl-0 mb-md-0 mb-3 shop-catalog-grid"
                                    id="AppendProductList">
                                    @foreach ($products as $val)
                                        <div class="col-6 col-sm-6 col-md-4 col-lg-4 col-xl-3 m-md-b15 m-sm-b0 m-b30">
                                            <a href="{{ url('product-details/' . $val->slug) }}"
                                                style="text-decoration:none;">
                                                <div class="shop-card style-1 product-hover-card">
                                                    <div class="dz-media">
                                                        <img class="main-img"
                                                            src="{{ asset('resources/assets/upload/product_thumbnail_img/' . $val->product_thumbnail_img) }}"
                                                            alt="{{ $val->product_nm }}"
                                                            onerror="this.src='https://via.placeholder.com/400x400/ebebec/666666?text=No+Image'">
                                                        @if (!empty($val->secondary_image))
                                                            <img class="hover-img"
                                                                src="{{ asset('resources/assets/upload/product_img/' . $val->secondary_image) }}"
                                                                alt="{{ $val->product_nm }} alternate image">
                                                        @endif
                                                    </div>
                                                    <div class="dz-content">
                                                        <h5 class="title"><a
                                                                href="{{ url('product-details/' . $val->slug) }}">{{ $val->product_nm }}</a>
                                                        </h5>
                                                        @if (!empty($val->sub_category_nm))
                                                            <p class="subtitle">{{ $val->sub_category_nm }}</p>
                                                        @endif
                                                        <h5 class="price">&#8377;{{ number_format($val->sell_price, 2) }}
                                                        </h5>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="row">
                                    <div class="col-12 col-lg-12 m-md-b15 m-sm-b0 m-b30">
                                        <h2 style="padding: 50px;text-align: center;">Product Not Available!!</h2>
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>

                <div class="row page mt-0">
                    <div class="col-md-6">
                        <p class="page-text">Showing {{ ($page - 1) * $limit + 1 }}–{{ min($page * $limit, $total) }} of
                            {{ $total }} Results</p>
                    </div>
                    <div class="col-md-6">
                        <nav aria-label="Pagination">
                            @php $totalPages = ceil($total / $limit); @endphp
                            <ul class="pagination style-1 justify-content-end">
                                @for ($i = 1; $i <= $totalPages; $i++)
                                    <li class="page-item {{ $i == $page ? 'active' : '' }}">
                                        <a class="page-link"
                                            href="{{ request()->fullUrlWithQuery(['page' => $i, 'limit' => $limit]) }}">{{ $i }}</a>
                                    </li>
                                @endfor
                            </ul>
                        </nav>
                    </div>
                </div>

                <!-- Benefits Section -->
                {{-- <div class="belzzo-shop-benefits">
                    <div class="container">
                        <div class="belzzo-benefits-grid">
                            <div class="belzzo-benefit-item">
                                <div class="belzzo-benefit-icon">
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                        <line x1="12" y1="22.08" x2="12" y2="12"></line>
                                    </svg>
                                </div>
                                <h3 class="belzzo-benefit-title">Express Delivery</h3>
                                <p class="belzzo-benefit-desc">Complimentary shipping on all orders over ₹2500. Hand-packaged with care.</p>
                            </div>
                            <div class="belzzo-benefit-item">
                                <div class="belzzo-benefit-icon">
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="23 4 23 10 17 10"></polyline>
                                        <polyline points="1 20 1 14 7 14"></polyline>
                                        <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
                                    </svg>
                                </div>
                                <h3 class="belzzo-benefit-title">Seamless Returns</h3>
                                <p class="belzzo-benefit-desc">30 day effortless returns policy. We ensure your complete satisfaction.</p>
                            </div>
                            <div class="belzzo-benefit-item">
                                <div class="belzzo-benefit-icon">
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                                        <path d="M2 17l10 5 10-5M2 12l10 5 10-5"></path>
                                    </svg>
                                </div>
                                <h3 class="belzzo-benefit-title">Artisan Quality</h3>
                                <p class="belzzo-benefit-desc">Every piece is crafted from the finest sustainably sourced materials.</p>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>
        </section>


        <script>
            (function() {
                const dropdownButtons = document.querySelectorAll('.shop-filter-trigger');
                const dropdownPanels = document.querySelectorAll('.shop-filter-panel');
                const chipList = document.getElementById('shopFilterChipList');
                const searchInput = document.querySelector('input[name="dzSearch"]');
                const sortInput = document.getElementById('soft_by');
                const priceMinInput = document.getElementById('priceMinInput');
                const priceMaxInput = document.getElementById('priceMaxInput');
                const hiddenPriceMin = document.getElementById('priceMin');
                const hiddenPriceMax = document.getElementById('priceMax');

                function closePanels() {
                    dropdownPanels.forEach((panel) => panel.classList.remove('open'));
                    dropdownButtons.forEach((button) => button.classList.remove('is-open'));
                }

                function updateTriggerStates() {
                    dropdownButtons.forEach((button) => {
                        const targetSelector = button.getAttribute('data-filter-target');
                        const panel = targetSelector ? document.querySelector(targetSelector) : null;
                        const badge = button.querySelector('.filter-badge');
                        let isSelected = false;
                        let count = 0;

                        if (panel) {
                            const checkedInputs = panel.querySelectorAll(
                                'input[type="radio"]:checked, input[type="checkbox"]:checked');
                            count = checkedInputs.length;
                            isSelected = count > 0;

                            if (!isSelected && panel.id === 'shopPricePanel') {
                                isSelected = !!((hiddenPriceMin && hiddenPriceMin.value) || (hiddenPriceMax &&
                                    hiddenPriceMax.value));
                                count = isSelected ? 1 : 0;
                            }
                        }

                        button.classList.toggle('is-selected', isSelected);

                        if (badge) {
                            badge.textContent = count;
                            badge.style.display = count > 0 ? 'inline-flex' : 'none';
                        }
                    });
                }

                function syncPills() {
                    document.querySelectorAll('.shop-color-pill').forEach((pill) => {
                        const input = pill.querySelector('input');
                        pill.classList.toggle('active', !!(input && input.checked));
                    });

                    document.querySelectorAll('.shop-size-pill').forEach((pill) => {
                        const input = pill.querySelector('input');
                        pill.classList.toggle('active', !!(input && input.checked));
                    });

                    document.querySelectorAll('.shop-filter-check').forEach((item) => {
                        const input = item.querySelector('input');
                        item.classList.toggle('active', !!(input && input.checked));
                    });
                }

                function renderChips() {
                    if (!chipList) return;

                    const chips = [];
                    const checkedColor = document.querySelector('input[name="radioNoLabel"]:checked');
                    const checkedSize = document.querySelector('input[name="ShoesSize"]:checked');
                    const checkedSubCategory = document.querySelector('input[name="shopSubCategory"]:checked');
                    const minValue = hiddenPriceMin && hiddenPriceMin.value ? hiddenPriceMin.value : '';
                    const maxValue = hiddenPriceMax && hiddenPriceMax.value ? hiddenPriceMax.value : '';
                    const searchValue = searchInput && searchInput.value ? searchInput.value.trim() : '';

                    if (searchValue) chips.push({
                        label: 'Search: ' + searchValue,
                        type: 'search'
                    });
                    if (checkedColor) chips.push({
                        label: 'Color: ' + checkedColor.closest('.shop-color-pill').querySelector(
                            'span:not(.swatch)').innerText.trim(),
                        type: 'radioNoLabel'
                    });
                    if (checkedSize) chips.push({
                        label: 'Size: ' + checkedSize.closest('.shop-size-pill').querySelector('span').innerText
                            .trim(),
                        type: 'ShoesSize'
                    });
                    if (checkedSubCategory) {
                        const subCatText = checkedSubCategory.closest('.shop-filter-check').querySelector(
                            'span:not(.indicator)').innerText.trim();
                        chips.push({
                            label: 'Sub Category: ' + subCatText.split('(')[0].trim(),
                            type: 'shopSubCategory'
                        });
                    }
                    if (minValue || maxValue) {
                        const minDisplay = minValue || '0';
                        const maxDisplay = maxValue || '';
                        chips.push({
                            label: 'Price: ₹' + minDisplay + (maxDisplay ? ' - ₹' + maxDisplay : '+'),
                            type: 'price'
                        });
                    }
                    // Active group (from header 'View All' links)
                    const activeGroupInput = document.getElementById('activeGroup');
                    const activeGroup = activeGroupInput && activeGroupInput.value ? activeGroupInput.value.trim() : '';
                    if (activeGroup) {
                        chips.unshift({
                            label: 'Group: ' + activeGroup.charAt(0).toUpperCase() + activeGroup.slice(1),
                            type: 'group'
                        });
                    }

                    chipList.innerHTML = chips.map((chip) =>
                        '<span class="shop-filter-chip">' + chip.label + '<button type="button" data-chip-type="' + chip
                        .type + '"><i class="fa fa-times"></i></button></span>'
                    ).join('');
                }

                dropdownButtons.forEach((button) => {
                    button.addEventListener('click', function(e) {
                        e.stopPropagation();
                        const target = document.querySelector(this.getAttribute('data-filter-target'));
                        const isOpen = target && target.classList.contains('open');
                        closePanels();
                        if (target && !isOpen) {
                            target.classList.add('open');
                            this.classList.add('is-open');
                        }
                    });
                });

                document.addEventListener('click', function(e) {
                    if (!e.target.closest('.shop-filter-dropdown')) closePanels();
                });

                document.querySelectorAll('.shop-filter-apply').forEach((button) => {
                    button.addEventListener('click', function() {
                        syncPills();
                        renderChips();
                        updateTriggerStates();
                        closePanels();
                        if (typeof fetchFilteredProducts === 'function') fetchFilteredProducts(1);
                    });
                });

                document.querySelectorAll('.shop-filter-clear').forEach((button) => {
                    button.addEventListener('click', function() {
                        const target = this.getAttribute('data-clear-target');
                        document.querySelectorAll('input[name="' + target + '"]').forEach((input) => input
                            .checked = false);
                        syncPills();
                        renderChips();
                        updateTriggerStates();
                    });
                });

                const priceApplyButton = document.querySelector('.shop-filter-price-apply');
                if (priceApplyButton) {
                    priceApplyButton.addEventListener('click', function() {
                        const minVal = priceMinInput && priceMinInput.value ? priceMinInput.value.trim() : '';
                        const maxVal = priceMaxInput && priceMaxInput.value ? priceMaxInput.value.trim() : '';

                        console.log("=== PRICE APPLY CLICKED ===");
                        console.log("Min input:", minVal);
                        console.log("Max input:", maxVal);

                        if (hiddenPriceMin) {
                            hiddenPriceMin.value = minVal;
                            console.log("Set #priceMin to:", hiddenPriceMin.value);
                        }
                        if (hiddenPriceMax) {
                            hiddenPriceMax.value = maxVal;
                            console.log("Set #priceMax to:", hiddenPriceMax.value);
                        }

                        renderChips();
                        updateTriggerStates();
                        closePanels();

                        console.log("Calling fetchFilteredProducts(1)...");
                        if (typeof fetchFilteredProducts === 'function') {
                            fetchFilteredProducts(1);
                        } else {
                            console.error("fetchFilteredProducts function not found!");
                        }
                    });
                }

                const priceResetButton = document.querySelector('.shop-filter-price-reset');
                if (priceResetButton) {
                    priceResetButton.addEventListener('click', function() {
                        if (priceMinInput) priceMinInput.value = '';
                        if (priceMaxInput) priceMaxInput.value = '';
                        if (hiddenPriceMin) hiddenPriceMin.value = '';
                        if (hiddenPriceMax) hiddenPriceMax.value = '';
                        renderChips();
                        updateTriggerStates();
                        closePanels();
                        if (typeof fetchFilteredProducts === 'function') fetchFilteredProducts(1);
                    });
                }

                const resetAllButton = document.querySelector('.shop-filter-reset-all');
                if (resetAllButton) {
                    resetAllButton.addEventListener('click', function() {
                        if (searchInput) searchInput.value = '';
                        if (sortInput) sortInput.value = 'latest';
                        if (priceMinInput) priceMinInput.value = '';
                        if (priceMaxInput) priceMaxInput.value = '';
                        if (hiddenPriceMin) hiddenPriceMin.value = '';
                        if (hiddenPriceMax) hiddenPriceMax.value = '';

                        ['radioNoLabel', 'ShoesSize', 'shopSubCategory'].forEach((name) => {
                            document.querySelectorAll('input[name="' + name + '"]').forEach((input) => input
                                .checked = false);
                        });

                        syncPills();
                        renderChips();
                        updateTriggerStates();
                        if (typeof fetchFilteredProducts === 'function') fetchFilteredProducts(1);
                    });
                }

                if (sortInput) {
                    sortInput.addEventListener('change', function() {
                        if (typeof fetchFilteredProducts === 'function') fetchFilteredProducts(1);
                    });
                }

                if (searchInput) {
                    let searchTimer;
                    searchInput.addEventListener('input', function() {
                        clearTimeout(searchTimer);
                        renderChips();
                        searchTimer = setTimeout(function() {
                            if (typeof fetchFilteredProducts === 'function') fetchFilteredProducts(1);
                        }, 350);
                    });
                }

                if (chipList) {
                    chipList.addEventListener('click', function(e) {
                        const button = e.target.closest('button[data-chip-type]');
                        if (!button) return;

                        const type = button.getAttribute('data-chip-type');

                        // Group chip: navigate to shop page without group/gender in URL
                        if (type === 'group') {
                            const cleanUrl = new URL(window.location.href);
                            cleanUrl.searchParams.delete('group');
                            cleanUrl.searchParams.delete('gender');
                            window.location.href = cleanUrl.toString();
                            return;
                        }

                        if (type === 'search' && searchInput) searchInput.value = '';
                        if (type === 'price') {
                            if (priceMinInput) priceMinInput.value = '';
                            if (priceMaxInput) priceMaxInput.value = '';
                            if (hiddenPriceMin) hiddenPriceMin.value = '';
                            if (hiddenPriceMax) hiddenPriceMax.value = '';
                        }
                        if (type === 'radioNoLabel' || type === 'ShoesSize' || type === 'shopSubCategory') {
                            document.querySelectorAll('input[name="' + type + '"]').forEach((input) => input
                                .checked = false);
                        }

                        syncPills();
                        renderChips();
                        updateTriggerStates();
                        if (typeof fetchFilteredProducts === 'function') fetchFilteredProducts(1);
                    });
                }

                syncPills();
                renderChips();
                updateTriggerStates();
            })();



            // 4. Filtering logic
            function fetchFilteredProducts(page = 1) {
                $("#AppendProductList").html("");
                let search = $('input[name="dzSearch"]').val() || "";
                let color = $('input[name="radioNoLabel"]:checked').val() || "";
                let size = $('input[name="ShoesSize"]:checked').val() || "";
                let subCategory = $('input[name="shopSubCategory"]:checked').val() || "";

                let sortBy = $('#soft_by').val();

                let categories = [];

                $('.widget_categories .cat-item a.active').each(function() {
                    categories = [];
                    categories.push($(this).text().trim());
                });

                let tags = [];
                $('.tagcloud .tag-item.active').each(function() {
                    tags.push($(this).text().trim());
                });

                let minVal = $('#priceMin').val().trim();
                let maxVal = $('#priceMax').val().trim();
                // Only send numeric, non-empty price values — empty string becomes null and is ignored server-side
                let min = (minVal !== '' && !isNaN(parseFloat(minVal))) ? parseFloat(minVal) : null;
                let max = (maxVal !== '' && !isNaN(parseFloat(maxVal))) ? parseFloat(maxVal) : null;



                // Read group from URL — also remap legacy ?gender= to group
                const urlParams = new URLSearchParams(window.location.search);
                const urlGender = urlParams.get('gender') || '';
                const urlGroup = urlParams.get('group') || urlGender; // fallback: gender acts as group

                // Determine active group: prefer hidden input (server-set), fall back to URL param
                const activeGroupVal = document.getElementById('activeGroup') ? document.getElementById('activeGroup').value
                    .trim() : '';
                const finalGroup = activeGroupVal || urlGroup;

                let data = {
                    flag: "Fetch-Filter-Product-list",
                    page: page,
                    limit: 16,
                    search: search,
                    color: color,
                    size: size,
                    sub_category: subCategory,
                    categories: categories,
                    price_min: min,
                    price_max: max,
                    tags: tags,
                    sort_by: sortBy
                };

                // Send group filter if active (covers boys / girls / unisex / accessories)
                if (finalGroup) {
                    data.group = finalGroup;
                }


                LoaderShow()

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                console.log('Fetching products with data:', data);

                $.ajax({
                    type: "POST",
                    url: base_url + 'manage-product-action',
                    data: data,
                    dataType: "json",
                    success: function(response) {

                        LoaderHide()
                        console.log('Response received:', response);
                        if (response.status === '1') {
                            const products = response.data;
                            console.log("First 3 products:", products.slice(0, 3));
                            let product_html = "";

                            if (products.length !== 0) {
                                products.forEach((val, index) => {
                                    // skip products with zero available stock if server provides stock info
                                    let isAvailable = true;
                                    if (typeof val.available_stock !== 'undefined') {
                                        isAvailable = Number(val.available_stock) > 0;
                                    } else if (typeof val.total_qty !== 'undefined' || typeof val
                                        .sell_qty !== 'undefined') {
                                        const total = Number(val.total_qty || 0) - Number(val.reserve_qty ||
                                            0) - Number(val.sell_qty || 0);
                                        isAvailable = total > 0;
                                    }
                                    if (!isAvailable) return; // skip rendering this product

                                    const hasDiscount = val.discount && parseFloat(val.discount) > 0;
                                    const subCategory = val.sub_category_nm || '';
                                    const showBadge = val.sell_price < 1000;

                                    const hoverImg = val.secondary_image ?
                                        `<img class="hover-img" src="${base_url}resources/assets/upload/product_img/${val.secondary_image}" alt="${val.product_nm} alternate image">` :
                                        '';

                                    product_html += `
                                <div class="col-6 col-sm-6 col-md-4 col-lg-4 col-xl-3 m-md-b15 m-sm-b0 m-b30">
                                    <a href="${base_url}product-details/${val.slug}" style="text-decoration: none;">
                                        <div class="shop-card">
                                            <div class="dz-media">
                                                <img class="main-img"
                                                     src="${base_url}resources/assets/upload/product_thumbnail_img/${val.product_thumbnail_img}"
                                                     alt="${val.product_nm}"
                                                     onerror="this.src='https://via.placeholder.com/400x400/ebebec/666666?text=No+Image'">
                                                ${hoverImg}
                                            </div>
                                            <div class="dz-content">
                                                <h5 class="title">${val.product_nm}</h5>
                                                ${subCategory ? `<p class="subtitle">${subCategory}</p>` : ''}
                                                <h5 class="price">&#8377;${parseFloat(val.sell_price).toFixed(2)}</h5>
                                            </div>
                                        </div>
                                    </a>
                                </div>`;
                                });

                                $("#AppendProductList").html(product_html);

                                // Pagination
                                let totalPages = Math.ceil(response.total / response.limit);
                                let pagination_html = '';

                                for (let i = 1; i <= totalPages; i++) {
                                    pagination_html += `
                                <li class="page-item ${i === response.page ? 'active' : ''}">
                                    <a class="page-link" href="javascript:void(0);" data-page="${i}">${i}</a>
                                </li>`;
                                }

                                if (response.page < totalPages) {
                                    pagination_html += `
                                <li class="page-item">
                                    <a class="page-link next" href="javascript:void(0);" data-page="${response.page + 1}">Next</a>
                                </li>`;
                                }

                                $(".pagination").html(pagination_html);
                                $(".page-text").text(
                                    `Showing ${(response.page - 1) * response.limit + 1}–${Math.min(response.page * response.limit, response.total)} of ${response.total} Results`
                                );

                                // Handle pagination clicks
                                $(".pagination .page-link").off('click').on('click', function(e) {
                                    e.preventDefault();
                                    const page = parseInt($(this).attr('data-page'));
                                    if (page && !isNaN(page)) {
                                        fetchFilteredProducts(page);
                                        $('html, body').animate({
                                            scrollTop: 0
                                        }, 400);
                                    }
                                });

                            } else {
                                $("#AppendProductList").html(
                                    `<h2 style="padding: 126px;text-align: center;">Product Not Found!</h2>`
                                );
                                $(".pagination").html("");
                                $(".page-text").text("");
                            }

                        } else {
                            $("#AppendProductList").html(
                                `<h2 style="padding: 126px;text-align: center;">Product Not Found!</h2>`
                            );
                            $(".pagination").html("");
                            $(".page-text").text("");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("=== AJAX Error ===");
                        console.error("Status:", status);
                        console.error("Error:", error);
                        console.error("Response:", xhr.responseText);
                        LoaderHide();
                        $("#AppendProductList").html(
                            `<h2 style="padding: 126px;text-align: center;">Error loading products. Please try again.</h2>`
                        );
                    }
                });
            }
        </script>
    </div>

    <!-- Features Section -->
    @include('components.features-section')

@endsection
