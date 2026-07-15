<!DOCTYPE html>
<html lang="en">

<head>
   <!-- Favicon -->
    <!-- Title -->
    <title>Belzzo</title>

    <link rel="icon" type="image/png" sizes="32x32" href="{{ config('app.url') }}resources/assets/favicon.png">
    <link rel="shortcut icon" type="image/png" href="{{ config('app.url') }}resources/assets/favicon.png">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ config('app.url') }}resources/assets/favicon.png">

   
    <meta name="author" content="Belzzo">

    <!-- FAVICONS ICON -->
   
    <!-- MOBILE SPECIFIC -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- STYLESHEETS -->

    <link rel="stylesheet" type="text/css"
        href="{{ config('app.url') }}resources/assets/vendor/bootstrap-select/dist/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" type="text/css"
        href="{{ config('app.url') }}resources/assets/vendor/nouislider/nouislider.min.css">
    <link rel="stylesheet" type="text/css" href="{{ config('app.url') }}resources/assets/vendor/animate/animate.css">
    <link rel="stylesheet" type="text/css"
        href="{{ config('app.url') }}resources/assets/vendor/lightgallery/dist/css/lightgallery.css">
    <link rel="stylesheet" type="text/css"
        href="{{ config('app.url') }}resources/assets/vendor/lightgallery/dist/css/lg-thumbnail.css">
    <link rel="stylesheet" type="text/css"
        href="{{ config('app.url') }}resources/assets/vendor/lightgallery/dist/css/lg-zoom.css">
    <link rel="stylesheet" type="text/css" href="{{ config('app.url') }}resources/assets/css/style.css?id=37">


    <link rel="stylesheet" href="{{ config('app.url') }}resources/admin-assets/css/toastr.css" />
    <!-- GOOGLE FONTS-->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;family=Roboto:wght@100;300;400;500;700;900&amp;display=swap"
        rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

 @yield('meta')
    

 <!-- Meta Pixel Code -->

<script>

!function(f,b,e,v,n,t,s)

{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
e
n.callMethod.apply(n,arguments):n.queue.push(arguments)};

if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';

n.queue=[];t=b.createElement(e);t.async=!0;

t.src=v;s=b.getElementsByTagName(e)[0];

s.parentNode.insertBefore(t,s)}(window, document,'script',

'https://connect.facebook.net/en_US/fbevents.js');

fbq('init', '1893309551343214');

fbq('track', 'PageView');

</script>
</head>
<script>
    var base_url = "{{ config('app.url') }}"
    var Page_id = "Home";
</script>
<style>
    @media (max-width: 991.98px) {
        .belzzo-hero-animated h1{
            font-size: 65px!important;
        }
.belzzo-hero-animated h2{
            font-size: 90px!important;
        }

        .aeroflex-frame img{
                height: 100%!important;
        }

        .signature-additions-mobile{
            grid-template-columns: repeat(3, minmax(0, 1fr))!important;
        }

        .belzzo-footer::before{
                font-size: clamp(4rem, 4vw, 10rem);
                    bottom: 7rem;
        }

    }
</style>

<body>
    @php
        use Illuminate\Support\Facades\Session;
        use App\Models\tbl_user;
        use App\Models\tbl_cart;
        use App\Models\tbl_setting;
        use App\Models\tbl_category;
        use Illuminate\Support\Facades\DB;

        $user_id = Session::get('website_user_id');
        $website_current_login = Session::get('website_current_login');

        $IsLogin = 0;

        if ($user_id && $website_current_login) {
            $CheckUser = tbl_user::where('user_id', $user_id)->first();

            if ($CheckUser && $CheckUser->current_login === $website_current_login) {
                $IsLogin = 1;
            }
        }

        // Header accessories (latest 8 available accessories for nav dropdown)
        $HeaderAccessories = DB::table('tbl_accessory')
            ->where('status', 1)
            ->whereRaw('(total_qty - sell_qty - reserve_qty) > 0')
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        $WebsiteTempUserId = Session::get('website_unknown_user');
        $WebsiteUserId = Session::get('website_user_id');
        $SettingData = tbl_setting::where('id', 1)->first();
        $HeaderCategories = tbl_category::orderBy('seq_no', 'ASC')->get();

        $MegaMenuGroups = [
            'boys' => $HeaderCategories
                ->filter(fn($category) => str_contains(strtolower($category->category_nm), 'boy'))
                ->take(4)
                ->values(),
            'girls' => $HeaderCategories
                ->filter(fn($category) => str_contains(strtolower($category->category_nm), 'girl'))
                ->take(4)
                ->values(),
            'unisex' => $HeaderCategories
                ->filter(fn($category) => str_contains(strtolower($category->category_nm), 'unisex'))
                ->take(4)
                ->values(),
            'accessories' => $HeaderCategories
                ->filter(function ($category) {
                    $name = strtolower($category->category_nm);
                    return str_contains($name, 'access') || str_contains($name, 'sock') || str_contains($name, 'care');
                })
                ->take(4)
                ->values(),
        ];

        if ($MegaMenuGroups['boys']->isEmpty()) {
            $MegaMenuGroups['boys'] = $HeaderCategories->take(4)->values();
        }

        if ($MegaMenuGroups['girls']->isEmpty()) {
            $MegaMenuGroups['girls'] = $HeaderCategories->skip(1)->take(4)->values();
        }

        if ($MegaMenuGroups['unisex']->isEmpty()) {
            $MegaMenuGroups['unisex'] = $HeaderCategories->skip(2)->take(4)->values();
        }

        if ($MegaMenuGroups['accessories']->isEmpty()) {
            $MegaMenuGroups['accessories'] = $HeaderCategories->take(4)->values();
        }

        $MegaMenuProducts = [];

        foreach ($MegaMenuGroups as $key => $categories) {
            $categoryIds = $categories->pluck('category_id')->filter()->values()->all();

            $MegaMenuProducts[$key] = collect();

            if (!empty($categoryIds)) {
                $MegaMenuProducts[$key] = collect(DB::table('tbl_product as p')
                    ->where('p.status', 1)
                    ->whereNull('p.deleted_at')
                    ->whereIn('p.category_id', $categoryIds)
                    // only include products that have at least one product_sell row with available stock
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('tbl_product_sell as ps2')
                            ->whereRaw('ps2.product_id = p.product_id')
                            ->where('ps2.status', 1)
                            ->where(function($q){
                                $q->whereRaw('(COALESCE(ps2.total_qty,0) - COALESCE(ps2.reserve_qty,0) - COALESCE(ps2.sell_qty,0)) > 0')
                                  ->orWhereRaw('ps2.remain_qty > ps2.reserve_qty');
                            });
                    })
                    ->join('tbl_product_sell as ps', function ($join) {
                        $join->on('p.product_id', '=', 'ps.product_id')
                            ->where('ps.status', '=', 1);
                    })
                    ->select(
                        'p.product_id',
                        'p.product_nm',
                        'p.product_thumbnail_img',
                        'p.slug',
                        'p.category_id',
                        DB::raw('MIN(ps.sell_price) as sell_price')
                    )
                    ->whereColumn('ps.remain_qty', '>', 'ps.reserve_qty')
                    ->groupBy('p.product_id', 'p.product_nm', 'p.product_thumbnail_img', 'p.slug', 'p.category_id')
                    ->orderBy('p.product_id', 'desc')
                    ->limit(8)
                    ->get());
            }
        }

        $CartCount = tbl_cart::where(function ($query) use ($WebsiteTempUserId, $WebsiteUserId) {
            $query->where('usertemp_id', $WebsiteTempUserId)->orWhere('user_id', $WebsiteUserId);
        })->count();

        // Wishlist count for header badge (consider temp user and logged-in user)
        $WishlistCount = DB::table('tbl_wishlist')
            ->where(function ($q) use ($WebsiteTempUserId, $WebsiteUserId) {
                $q->where('usertemp_id', $WebsiteTempUserId)->orWhere('user_id', $WebsiteUserId);
            })
            ->count();

        $MiniCartData = DB::table('tbl_cart')
            ->leftJoin('tbl_product', 'tbl_cart.product_id', '=', 'tbl_product.product_id')
            ->leftJoin('tbl_product_sell', 'tbl_cart.product_sell_id', '=', 'tbl_product_sell.product_sell_id')
            ->leftJoin('tbl_product_img', function ($join) {
                $join->on('tbl_product_img.product_id', '=', 'tbl_product.product_id')
                    ->on('tbl_product_img.color_id', '=', 'tbl_product_sell.color_id')
                    ->where('tbl_product_img.status', '=', 1);
            })
            ->leftJoin('tbl_color', 'tbl_product_sell.color_id', '=', 'tbl_color.color_id')
            ->leftJoin('tbl_size', 'tbl_product_sell.size_id', '=', 'tbl_size.size_id')
            ->leftJoin('tbl_accessory', 'tbl_cart.accessory_id', '=', 'tbl_accessory.accessory_id')
            ->select(
                'tbl_cart.cart_id',
                'tbl_cart.qty',
                'tbl_cart.accessory_id',
                'tbl_product.product_nm',
                'tbl_product.slug',
                'tbl_product_sell.offer_price',
                'tbl_product_sell.sell_price',
                'tbl_product_sell.total_qty',
                'tbl_product_sell.reserve_qty',
                'tbl_product_sell.sell_qty',
                'tbl_product_img.image_nm',
                'tbl_color.color_nm',
                'tbl_size.size',
                'tbl_accessory.accessory_nm',
                'tbl_accessory.accessory_img',
                'tbl_accessory.price as acc_price',
                'tbl_accessory.offer_price as acc_offer_price',
                'tbl_accessory.slug as acc_slug'
            )
            ->where(function ($query) use ($WebsiteUserId, $WebsiteTempUserId) {
                $query->where('tbl_cart.user_id', $WebsiteUserId)
                    ->orWhere('tbl_cart.usertemp_id', $WebsiteTempUserId);
            })
            ->groupBy(
                'tbl_cart.cart_id',
                'tbl_cart.qty',
                'tbl_cart.accessory_id',
                'tbl_product.product_nm',
                'tbl_product.slug',
                'tbl_product_sell.offer_price',
                'tbl_product_sell.sell_price',
                'tbl_product_sell.total_qty',
                'tbl_product_sell.reserve_qty',
                'tbl_product_sell.sell_qty',
                'tbl_product_img.image_nm',
                'tbl_color.color_nm',
                'tbl_size.size',
                'tbl_accessory.accessory_nm',
                'tbl_accessory.accessory_img',
                'tbl_accessory.price',
                'tbl_accessory.offer_price',
                'tbl_accessory.slug'
            )
            ->whereNull('tbl_product_img.deleted_at')
            ->get()
            ->unique('cart_id')
            ->values();

        $MiniCartSubtotal = 0;
        $MiniCartSavePrice = 0;

        foreach ($MiniCartData as $miniRow) {
            if (!empty($miniRow->accessory_id)) {
                $accEffectivePrice = ($miniRow->acc_offer_price > 0 && $miniRow->acc_offer_price < $miniRow->acc_price)
                    ? $miniRow->acc_offer_price
                    : $miniRow->acc_price;
                $MiniCartSubtotal += $miniRow->qty * $accEffectivePrice;
            } else {
                $MiniCartSubtotal += $miniRow->qty * $miniRow->sell_price;
                $MiniCartSavePrice += (($miniRow->offer_price ?? $miniRow->sell_price) - $miniRow->sell_price) * $miniRow->qty;
            }
        }

    @endphp
<style>
            @media only screen and (max-width: 767px) {
                .belzzo-service-text{
                    
                    display: none;
                }
                .belzzo-service-grid{
                    grid-template-columns: repeat(3, 1fr)!important;
                       gap: 0!important;
                }
                .belzzo-service-title{
                        font-size: 12px;
                }

                .belzzo-service-title{
                        font-size: 12px!important;
                }
                 .belzzo-service-section {
        padding: 30px 0!important;
    }
            }
        </style>
      <style>
            .belzzo-hero {
                position: relative;
                overflow: hidden;
                min-height: clamp(320px, 42vw, 520px);
                padding: clamp(2.5rem, 7vw, 8.5rem) 0 clamp(2rem, 6vw, 8.5rem);
                background: #FFF8FB;
                display: flex;
                align-items: center;
            }

            .belzzo-hero-shell {
                position: relative;
                z-index: 2;
                width: 100%;
            }

            .belzzo-hero-copy {
                max-width: 1100px;
                margin: 0 auto;
                text-align: center;
            }

            .belzzo-hero-kicker {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                margin-bottom: 1rem;
                color: #ff5d97;
                font-size: 0.85rem;
                font-weight: 700;
                letter-spacing: 0.32em;
                text-transform: uppercase;
            }

            .belzzo-hero-kicker::before,
            .belzzo-hero-kicker::after {
                content: "";
                width: 28px;
                height: 1px;
                background: currentColor;
                opacity: 0.45;
            }

            .belzzo-hero-title {
                margin: 0;
                color: #111827;
                font-size: clamp(3.5rem, 10vw, 7.8rem);
                font-weight: 500;
                line-height: 0.94;
                letter-spacing: -0.06em;
                text-transform: uppercase;
            }

            .belzzo-hero-title em {
                display: block;
                margin-top: 0.18em;
                color: #07bccc;
                font-style: italic;
                font-weight: 500;
                letter-spacing: -0.07em;
            }

            .belzzo-hero-subtitle {
                max-width: 660px;
                margin: 1.5rem auto 0;
                color: #4b5563;
                font-size: clamp(1rem, 2vw, 1.15rem);
                line-height: 1.7;
            }

            .belzzo-hero-actions {
                display: flex;
                justify-content: center;
                gap: 14px;
                flex-wrap: wrap;
                margin-top: 5rem;
            }

            .belzzo-hero-actions .btn {
                min-width: 170px;
                border-radius: 999px;
                padding: 0.95rem 1.6rem;
            }

            @media (max-width: 767.98px) {
                .belzzo-hero {
                    padding-top: 1.75rem;
                    padding-bottom: 2rem;
                }

                .belzzo-hero-kicker {
                    letter-spacing: 0.22em;
                    font-size: 0.75rem;
                }

                .belzzo-hero-title {
                    font-size: clamp(2.6rem, 16vw, 3.4rem);
                    line-height: 0.98;
                }

                .belzzo-hero-title em {
                    margin-top: 0.12em;
                }

                .belzzo-hero-subtitle {
                    margin-top: 1rem;
                    font-size: 0.98rem;
                    line-height: 1.6;
                    padding: 0 10px;
                }

                .belzzo-hero-actions {
                    margin-top: 1.5rem;
                    gap: 10px;
                }

                .belzzo-hero-actions .btn {
                    width: 100%;
                    min-width: 0;
                }
            }

            .belzzo-banner-showcase {
                position: relative;
                width: 100%;
                background: #050a14;
            }

            .belzzo-banner-showcase .carousel-item {
                position: relative;
                aspect-ratio: 16 / 5;
                /* min-height: 800px; */
            }

            .belzzo-banner-showcase .carousel-item img {
                width: 100%;
                /* height: 100%; */
                /* object-fit: cover; */
                display: block;
            }

            .belzzo-banner-showcase .carousel-indicators {
                justify-content: flex-start;
                margin: 0;
                left: 6%;
                right: auto;
                bottom: 1.4rem;
                z-index: 3;
            }

            .belzzo-banner-showcase .carousel-indicators [data-bs-target] {
                width: 10px;
                height: 10px;
                border-radius: 50%;
                border: 1px solid rgba(255, 255, 255, 0.85);
                background: rgba(255, 255, 255, 0.35);
                opacity: 1;
                margin: 0 7px 0 0;
            }

            .belzzo-banner-showcase .carousel-indicators .active {
                background: #ff4f93;
                border-color: #ff4f93;
            }

            .belzzo-banner-showcase .carousel-control-prev,
            .belzzo-banner-showcase .carousel-control-next {
                width: 58px;
                z-index: 3;
            }

            .belzzo-banner-showcase .carousel-control-prev-icon,
            .belzzo-banner-showcase .carousel-control-next-icon {
                width: 42px;
                height: 42px;
                border-radius: 50%;
                background-color: rgba(4, 9, 20, 0.45);
                background-size: 52% 52%;
            }

            @media (max-width: 991.98px) {
                .belzzo-banner-showcase .carousel-item {
                    /* min-height: 100%; */
                    aspect-ratio: 16 / 7;
                }

                .belzzo-banner-showcase .carousel-indicators {
                    left: 50%;
                    transform: translateX(-50%);
                    justify-content: center;
                }

                
            }

            @media (max-width: 575.98px) {
                .belzzo-banner-showcase .carousel-item {
                    /* min-height: 100%; */
                    aspect-ratio: auto;
                }

                .belzzo-banner-showcase .carousel-control-prev,
                .belzzo-banner-showcase .carousel-control-next {
                    width: 44px;
                }

                .belzzo-banner-showcase .carousel-control-prev-icon,
                .belzzo-banner-showcase .carousel-control-next-icon {
                    width: 34px;
                    height: 34px;
                }
            }

            .belzzo-service-strip {
                padding: 1.5rem 0;
                background: #fff;
                border-top: 1px solid rgba(17, 24, 39, 0.08);
                border-bottom: 1px solid rgba(17, 24, 39, 0.08);
            }

            .belzzo-service-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 18px;
                align-items: start;
            }

            .belzzo-service-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
                padding: 0.35rem 1rem;
            }

            .belzzo-service-icon {
                width: 22px;
                height: 22px;
                margin-bottom: 0.8rem;
                color: #111827;
            }

            .belzzo-service-icon svg {
                width: 100%;
                height: 100%;
                stroke: currentColor;
            }

            .belzzo-service-title {
                margin: 0;
                color: #111827;
                font-size: 0.92rem;
                font-weight: 700;
                line-height: 1.3;
            }

            .belzzo-service-text {
                margin: 0.35rem 0 0;
                color: #6b7280;
                font-size: 0.76rem;
                line-height: 1.45;
            }

            .belzzo-product-strip {
                padding: clamp(3rem, 4vw, 6rem) 0;
                background: #FDFEFF;
            }

            .belzzo-product-marquee {
                position: relative;
                /* overflow: hidden; */
                width: 100%;
                margin-bottom:100px!important;
            }

            .belzzo-product-track {
                display: flex;
                gap: clamp(1rem, 2vw, 2rem);
                width: max-content;
                padding: 0.25rem 0.1rem;
                animation: belzzoProductsLtr 36s linear infinite;
            }

            .belzzo-product-tile {
                flex: 0 0 220px;
                min-width: 220px;
                text-align: center;
            }

            .belzzo-product-image {
                width: 100%;
                aspect-ratio: 1 / 1;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 0.85rem;
                background: #fff;
                border-radius: 16px;
                padding: 35px;
                overflow: hidden;
            }

            .belzzo-product-image img {
                max-width: 100%;
                max-height: 100%;
                object-fit: contain;
                display: block;
            }

            .belzzo-product-name {
                margin: 0;
                font-size: 16px;
                color: #111827;
                line-height: 1.45;
            }

            .belzzo-product-name strong {
                font-weight: 700;
            }

            .belzzo-product-price {
                margin: 0.35rem 0 0;
                font-size: 1rem;
                color: #111827;
                font-weight: 500;
            }

            .belzzo-product-price del {
                color: #9ca3af;
                font-size: 0.88rem;
                margin-left: 0.35rem;
                font-weight: 400;
            }

                /* Hover-swap for product marquee tiles */
                .product-image-swap {     background: #c4c4c430;position: relative; display:flex; align-items:center; justify-content:center; width:100%; }
                .product-image-swap img { display:block; max-width:100%; max-height:100%; object-fit:contain; transition: opacity .36s ease, transform .36s ease; }
                .product-image-swap .main-img { opacity: 1; }
                .product-image-swap .hover-img { position: absolute; inset: 0; display:flex; align-items:center; justify-content:center; opacity: 0; pointer-events: none; padding: 35px; }
                .product-image-swap .hover-img img { max-width:100%; max-height:100%; object-fit:contain; }
                .product-image-swap:hover .main-img { opacity: 0; transform: scale(1.05); }
                .product-image-swap:hover .hover-img { opacity: 1; transform: scale(1.05); }

                @media (hover: none), (pointer: coarse) {
                    .product-image-swap .hover-img { display: none !important; }
                    .product-image-swap img { transform: none !important; }
                }

            .belzzo-product-marquee:hover .belzzo-product-track {
                animation-play-state: paused;
            }

            @keyframes belzzoProductsLtr {
                from {
                    transform: translateX(-50%);
                }

                to {
                    transform: translateX(0);
                }
            }

            @media (max-width: 991.98px) {
                .belzzo-product-track {
                    animation-duration: 28s;
                }

                .belzzo-product-tile {
                    flex-basis: 200px;
                }

                .belzzo-product-image img {
                    max-height: 128px;
                }
            }

            @media (max-width: 575.98px) {
                .belzzo-product-strip {
                    padding: 1.6rem 0;
                }

                .belzzo-product-track {
                    gap: 0.75rem;
                    animation-duration: 22s;
                }

                .belzzo-product-tile {
                    flex-basis: 160px;
                    min-width: 160px;
                }

                .belzzo-product-image img {
                    max-height: 105px;
                }

                .belzzo-product-name {
                    font-size: 0.86rem;
                }

                .belzzo-product-price {
                    font-size: 0.9rem;
                }
            }

            /* Screenshot-style feature section */
            .aeroflex-showcase {
                padding: clamp(2rem, 5vw, 4rem) 0;
                background: #FDFEFF;
                overflow: hidden;
            }

            .aeroflex-grid {
                /*max-width: 1180px;*/
                margin: 0 auto;
                display: grid;
                grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.1fr);
                gap: clamp(1.25rem, 4vw, 3rem);
                align-items: center;
            }

            .aeroflex-copy {
                max-width: 520px;
            }

            .aeroflex-title {
                margin: 0;
                color: #0f1a37;
                font-size: 104px;
                line-height: 0.9;
                letter-spacing: -0.04em;
                text-transform: uppercase;
                font-weight: 700;
            }

            .aeroflex-title em {
                /*display: block;*/
                margin-top: 0.16em;
                color: #ef4d98;
                font-style: italic;
                font-weight: 600;
            }

            .aeroflex-text {
                margin: 1.6rem 0 0;
                color: #5c6984;
                font-size: 1.02rem;
                line-height: 1.7;
                max-width: 470px;
            }

            .aeroflex-features {
                margin-top: 1.9rem;
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 1.2rem 1.4rem;
                max-width: 460px;
            }

            .aeroflex-feature-title {
                margin: 0;
                font-size: 0.73rem;
                line-height: 1.35;
                letter-spacing: 0.2em;
                text-transform: uppercase;
                color: #0f1a37;
                font-weight: 700;
            }

            .aeroflex-feature-text {
                margin: 0.45rem 0 0;
                font-size: 0.88rem;
                color: #8a94ad;
                line-height: 1.5;
            }

            .aeroflex-btn {
                display: inline-block;
                margin-top: 2rem;
                min-width: 220px;
                text-align: center;
                padding: 0.9rem 1.4rem;
                border-radius: 999px;
                background: #0f1a37;
                color: #fff;
                font-size: 0.8rem;
                font-weight: 700;
                letter-spacing: 0.22em;
                text-transform: uppercase;
                text-decoration: none;
            }

            .aeroflex-media {
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .aeroflex-frame {
                width: min(100%, 640px);
                border-radius: 6px;
                overflow: hidden;
                transform: rotate(-10deg);
                box-shadow: 0 26px 70px rgba(17, 24, 39, 0.16);
                background: #0c1020;
                transition: transform 0.35s ease, box-shadow 0.35s ease;
            }

            .aeroflex-frame:hover {
                transform: rotate(0deg);
                box-shadow: 0 20px 56px rgba(17, 24, 39, 0.14);
            }

            .aeroflex-frame img {
                width: 100%;
                height: clamp(320px, 40vw, 540px);
                object-fit: cover;
                display: block;
            }

            @media (max-width: 991.98px) {
                .aeroflex-grid {
                    grid-template-columns: 1fr;
                    text-align: center;
                }

                .aeroflex-copy {
                    max-width: 100%;
                }

                .aeroflex-text,
                .aeroflex-features {
                    max-width: 100%;
                    margin-left: auto;
                    margin-right: auto;
                }

                .aeroflex-frame {
                    transform: rotate(0deg);
                }
            }

            @media (max-width: 575.98px) {
                .aeroflex-features {
                    grid-template-columns: repeat(2, 1fr);
                    gap: 1rem;
                }

                .aeroflex-btn {
                    width: 100%;
                    min-width: 0;
                }
            }

            .shop-videos-section {
                padding: clamp(2.5rem, 6vw, 5rem) 0;
                background: #fdfeff!important;
            }

            .shop-videos-head {
                text-align: center;
                max-width: 620px;
                margin: 0 auto clamp(1.5rem, 4vw, 2.5rem);
            }

            .shop-videos-title {
                margin: 0;
                color: #0f1a37;
                text-transform: uppercase;
                letter-spacing: -0.02em;
                font-size: clamp(2rem, 5vw, 3.5rem);
                line-height: 0.95;
                font-weight: 700;
            }

            .shop-videos-subtitle {
                margin: 1rem auto 0;
                color: #7a869f;
                max-width: 520px;
                font-size: 0.95rem;
                line-height: 1.6;
            }

            .shop-videos-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: clamp(1rem, 2.5vw, 2rem);
                max-width: 980px;
                margin: 0 auto;
            }

            .shop-video-card {
                text-align: center;
            }

            .shop-video-thumb {
                position: relative;
                display: block;
                width: 100%;
                aspect-ratio: 3 / 4;
                border-radius: 30px;
                overflow: hidden;
                background: #e8c6b5;
            }

            .shop-video-thumb img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
                transition: transform 0.35s ease;
            }

            .shop-video-thumb::after {
                content: "";
                position: absolute;
                inset: 0;
                background: linear-gradient(180deg, rgba(16, 24, 40, 0.08), rgba(16, 24, 40, 0.2));
            }

            .shop-video-play {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 76px;
                height: 76px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.28);
                backdrop-filter: blur(2px);
                z-index: 2;
            }

            .shop-video-play::before {
                content: "";
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-38%, -50%);
                width: 0;
                height: 0;
                border-top: 10px solid transparent;
                border-bottom: 10px solid transparent;
                border-left: 16px solid #fff;
            }

            .shop-video-card:hover .shop-video-thumb img {
                transform: scale(1.05);
            }

            .shop-video-name {
                margin: 0.95rem 0 0;
                color: #0f1a37;
                font-size: 1.8rem;
                line-height: 1.15;
                font-weight: 600;
                text-transform: uppercase;
            }

            .shop-video-btn {
                display: inline-block;
                margin-top: 0.8rem;
                padding: 0.6rem 1.3rem;
                border-radius: 999px;
                background: #0f1a37;
                color: #fff;
                font-size: 0.72rem;
                font-weight: 700;
                letter-spacing: 0.22em;
                text-transform: uppercase;
                text-decoration: none;
            }

            @media (max-width: 991.98px) {
                .shop-videos-grid {
                    grid-template-columns: repeat(3, minmax(0, 1fr));
                }
            }

            @media (max-width: 575.98px) {
                .shop-videos-section {
                    padding: 2.2rem 0;
                }

                .shop-videos-grid {
                    display: flex;
                    flex-wrap: nowrap;
                    overflow-x: auto;
                    scroll-snap-type: x mandatory;
                    -webkit-overflow-scrolling: touch;
                    gap: 1rem;
                    max-width: 100%;
                    padding-bottom: 0.5rem;
                    /* hide scrollbar */
                    scrollbar-width: none;
                }

                .shop-videos-grid::-webkit-scrollbar {
                    display: none;
                }

                .shop-video-card {
                    flex: 0 0 72vw;
                    max-width: 260px;
                    scroll-snap-align: start;
                }

                .shop-video-thumb {
                    border-radius: 20px;
                }

                .shop-video-name {
                    font-size: 1.2rem;
                }

                .shop-video-btn {
                    font-size: 0.68rem;
                    padding: 0.5rem 1rem;
                }
            }

            .newest-drops-section {
                padding: clamp(2.5rem, 6vw, 7rem) 0;
                background: #FDFEFF;
            }

            .newest-drops-head {
                display: flex;
                align-items: flex-end;
                justify-content: space-between;
                gap: 1rem;
                margin-bottom: clamp(1.2rem, 3vw, 2rem);
            }

            .newest-drops-title-wrap {
                position: relative;
                padding-bottom: 0.8rem;
            }

            .newest-drops-title {
                margin: 0;
                color: #0f1a37;
                text-transform: uppercase;
                letter-spacing: -0.02em;
                font-size: clamp(2rem, 6vw, 3.4rem);
                line-height: 0.95;
                font-weight: 700;
            }

            .newest-drops-title-wrap::after {
                content: "";
                position: absolute;
                left: 0;
                bottom: 0;
                width: 62px;
                height: 4px;
                border-radius: 999px;
                background: #ff4f93;
            }

            .newest-drops-viewall {
                color: #8f9ab3;
                text-decoration: none;
                text-transform: uppercase;
                letter-spacing: 0.22em;
                font-size: 0.7rem;
                font-weight: 700;
            }

            .newest-drops-grid {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: clamp(0.9rem, 2.2vw, 1.8rem);
            }

            .newest-drops-grid.grid-3col {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .newest-drop-card {
                text-align: left;
            }

            .newest-drop-thumb {
                position: relative;
                background: #ececef;
                border-radius: 30px;
                overflow: hidden;
                aspect-ratio: 5 / 6;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .newest-drop-thumb img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
                transition: transform 0.3s ease;
            }

            .newest-drop-card:hover .newest-drop-thumb img {
                transform: scale(1.04);
            }

            .newest-drop-badge {
                position: absolute;
                top: 14px;
                left: 14px;
                padding: 0.25rem 0.65rem;
                border-radius: 999px;
                color: #fff;
                font-size: 0.6rem;
                text-transform: uppercase;
                letter-spacing: 0.08em;
                font-weight: 700;
                z-index: 2;
            }

            .newest-drop-badge.badge-pink {
                background: #ff4f93;
            }

            .newest-drop-badge.badge-dark {
                background: #0f1a37;
            }

            .newest-drop-name {
                margin: 1rem 0 0;
                color: #0f1a37;
                text-transform: uppercase;
                font-size: 1.05rem;
                line-height: 1.25;
                font-weight: 600;
            }

            .newest-drop-price {
                margin: 0.45rem 0 0;
                color: #8d99b2;
                font-size: 0.95rem;
                font-weight: 700;
            }

            @media (max-width: 991.98px) {
                .newest-drops-grid,
                .newest-drops-grid.grid-3col {
                    grid-template-columns: repeat(4, minmax(0, 1fr));
                }
            }

            @media (max-width: 575.98px) {
                .wl-product-img {
    width: 100%!important;
    height: 100%!important;
    object-fit: cover!important;
    transition: transform .4s ease!important;
}


                .belzzo-product-marquee {
    margin-top: 40px !important;
    margin-bottom: 40px !important;
}
                .aeroflex-title{
                    font-size: clamp(2.6rem, 16vw, 3.4rem);
                    line-height: 0.98;
                }
                .newest-drops-section {
                    padding: 2.2rem 0;
                }

                .newest-drops-head {
                    align-items: center;
                }

                .newest-drops-title {
                    font-size: 18px;
                }

                .newest-drops-viewall {
                    font-size: 0.62rem;
                    letter-spacing: 0.14em;
                }

                .newest-drops-grid,
                .newest-drops-grid.grid-3col {
                    grid-template-columns: repeat(2, 1fr);
                    gap: 10px;
                }

                .newest-drop-thumb {
                    border-radius: 18px;
                    aspect-ratio: 4 / 5;
                }

                .newest-drop-name {
                    font-size: 0.78rem;
                    margin-top: 0.55rem;
                }

                .newest-drop-price {
                    font-size: 0.78rem;
                    margin-top: 0.25rem;
                }

                .newest-drop-badge {
                    font-size: 0.55rem;
                    padding: 0.2rem 0.5rem;
                    top: 10px;
                    left: 10px;
                }
            }

            .clients-reviews-section {
                padding: 100px 0px;
                background: #FDFEFF;
            }

            .clients-reviews-head {
                display: flex;
                align-items: flex-end;
                justify-content: space-between;
                max-width: 100%;
                margin: 0 0 1.2rem;
            }

            .clients-reviews-head-text {
                text-align: left;
            }

            .clients-reviews-title {
                margin: 0;
                color: #0f1a37;
                font-size: clamp(1.8rem, 5vw, 3rem);
                line-height: 1.05;
                font-weight: 700;
            }

            .clients-reviews-title span {
                display: inline-block;
                margin-left: 0.2rem;
                padding: 0.15rem 0.5rem;
                border-radius: 9px;
                background: linear-gradient(90deg, #ff4f93, #ff8a3d);
                color: #fff;
                font-size: 0.75em;
                line-height: 1.1;
            }

            .clients-reviews-subtitle {
                margin: 0.5rem 0 0;
                max-width: 620px;
                color: #5f6d87;
                font-size: 0.88rem;
                line-height: 1.5;
            }

            /* Nav buttons in header row */
            .clients-reviews-nav {
                display: flex;
                align-items: center;
                gap: 10px;
                flex-shrink: 0;
            }

            .cr-swiper-prev,
            .cr-swiper-next {
                width: 46px;
                height: 46px;
                border-radius: 50%;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                transition: transform 180ms ease, box-shadow 180ms ease, background 180ms ease;
                -webkit-tap-highlight-color: transparent;
            }

            .cr-swiper-prev {
                background: #ffffff;
                border: 1.5px solid #d1d5db;
                color: #ff4f93;
            }

            .cr-swiper-next {
                background: #ff4f93;
                border: none;
                color: #ffffff;
            }

            .cr-swiper-prev:hover {
                background: #f3f4f6;
                transform: scale(1.06);
            }

            .cr-swiper-next:hover {
                background: #ff4f93;
                transform: scale(1.06);
            }

            .cr-swiper-prev::after,
            .cr-swiper-next::after {
                font-size: 16px;
                font-weight: 700;
            }

            .cr-swiper-prev::after {
                content: '\2190';
            }

            .cr-swiper-next::after {
                content: '\2192';
            }

            /* Swiper overrides */
            .clients-reviews-swiper {
                overflow: hidden;
                width: 100%;
            }

            .clients-reviews-swiper .swiper-slide {
                height: auto;
            }

            .clients-reviews-swiper .swiper-wrapper {
                height: auto !important;
            }

            .client-review-card {
                background: #fff;
                border: 1px solid #e8edf3;
                border-radius: 18px;
                padding: 1rem 1rem 1.05rem;
                box-shadow: 0 6px 22px rgba(15, 26, 55, 0.06);
                /* height: 100%; */
                display: flex;
                flex-direction: column;
            }

            .client-review-top {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 0.7rem;
            }

            .client-review-user {
                display: flex;
                align-items: center;
                gap: 0.65rem;
                min-width: 0;
            }

            .client-review-avatar {
                width: 42px;
                height: 42px;
                border-radius: 50%;
                object-fit: cover;
                flex: 0 0 auto;
            }

            .client-review-name {
                margin: 0;
                color: #0f1a37;
                font-size: 1.05rem;
                line-height: 1.2;
                font-weight: 700;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .client-review-role {
                margin: 0.1rem 0 0;
                color: #98a4ba;
                font-size: 0.78rem;
                line-height: 1.2;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .client-review-rating {
                color: #0f1a37;
                font-size: 1rem;
                font-weight: 700;
                white-space: nowrap;
            }

            .client-review-rating i {
                color: #19b36b;
                font-style: normal;
                margin-left: 0.2rem;
            }

            .client-review-text {
                margin: 0.6rem 0 0;
                color: #37445f;
                font-size: 0.9rem;
                line-height: 1.5;
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
                flex: 1;
            }

            @media (max-width: 575.98px) {
                .clients-reviews-section {
                    padding: 80px 0;
                }

                .clients-reviews-head {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 1rem;
                }

                .client-review-card {
                    padding: 0.9rem;
                    border-radius: 14px;
                }

                .cr-swiper-prev,
                .cr-swiper-next {
                    width: 40px;
                    height: 40px;
                }
            }

            .belzzo-philosophy {
                position: relative;
                overflow: hidden;
                padding: clamp(3rem, 7vw, 6rem) 0;
                background: linear-gradient(180deg, #fffdfb 0%, #fff9fb 100%);
            }

            .belzzo-philosophy::before {
                content: "";
                position: absolute;
                top: 28px;
                left: min(18vw, 240px);
                width: clamp(130px, 16vw, 210px);
                height: clamp(130px, 16vw, 210px);
                border-radius: 50%;
                background: radial-gradient(circle, rgba(188, 242, 229, 0.36), rgba(188, 242, 229, 0));
                pointer-events: none;
            }

            .belzzo-philosophy-grid {
                display: grid;
                grid-template-columns: minmax(0, 0.92fr) minmax(0, 1fr);
                gap: clamp(2rem, 5vw, 5.5rem);
                align-items: center;
                max-width: 1280px;
                margin: 0 auto;
            }

            .belzzo-philosophy-media {
                position: relative;
                z-index: 1;
                min-height: clamp(420px, 52vw, 700px);
                padding: 1.25rem;
                border-radius: 40px;
                background: linear-gradient(145deg, rgba(255, 255, 255, 0.96), rgba(255, 247, 251, 0.92));
                box-shadow: 0 28px 80px rgba(15, 23, 42, 0.08);
            }

            .belzzo-philosophy-media img {
                width: 100%;
                height: 100%;
                min-height: clamp(390px, 50vw, 660px);
                object-fit: cover;
                border-radius: 30px;
                display: block;
            }

            .belzzo-philosophy-copy {
                position: relative;
                z-index: 1;
                max-width: 620px;
            }

            .belzzo-philosophy-kicker {
                display: inline-flex;
                align-items: center;
                padding: 0.55rem 1rem;
                border-radius: 999px;
                background: #fff0f6;
                color: #ff5d97;
                font-size: 0.76rem;
                font-weight: 700;
                letter-spacing: 0.32em;
                text-transform: uppercase;
            }

            .belzzo-philosophy-title {
                margin: 1.4rem 0 0;
                color: #111827;
                font-size: clamp(3rem, 8vw, 6.4rem);
                font-weight: 500;
                line-height: 0.92;
                letter-spacing: -0.06em;
                text-transform: uppercase;
            }

            .belzzo-philosophy-text {
                max-width: 540px;
                margin: 1.8rem 0 0;
                color: #4b5563;
                font-size: clamp(1rem, 1.7vw, 1.15rem);
                line-height: 1.7;
            }

            .belzzo-philosophy-link {
                display: inline-flex;
                align-items: center;
                gap: 14px;
                margin-top: 2.3rem;
                color: #111827;
                font-size: 0.88rem;
                font-weight: 700;
                letter-spacing: 0.28em;
                text-transform: uppercase;
                text-decoration: none;
            }

            .belzzo-philosophy-link::after {
                content: "";
                width: 96px;
                height: 1px;
                background: currentColor;
            }

            @media (max-width: 991.98px) {
                .belzzo-service-grid {
                    grid-template-columns: repeat(3, minmax(0, 1fr));
                    gap: 22px 16px;
                }

                .belzzo-philosophy-grid {
                    grid-template-columns: 1fr;
                }

                .belzzo-philosophy-copy {
                    max-width: 100%;
                }
            }

            @media (max-width: 575.98px) {
                .belzzo-service-strip {
                    padding: 1.25rem 0;
                }

                .belzzo-service-grid {
                    grid-template-columns: repeat(2, 1fr);
                    gap: 20px 12px;
                }

                .belzzo-service-item {
                    padding: 0;
                }

                .belzzo-philosophy {
                    padding: 2.4rem 0;
                }

                .belzzo-philosophy-media {
                    min-height: 0;
                    padding: 0.85rem;
                    border-radius: 28px;
                }

                .belzzo-philosophy-media img {
                    min-height: 320px;
                    border-radius: 22px;
                }

                .belzzo-philosophy-kicker {
                    letter-spacing: 0.2em;
                    font-size: 0.72rem;
                }

                .belzzo-philosophy-title {
                    font-size: clamp(2.6rem, 14vw, 4rem);
                }

                .belzzo-philosophy-text {
                    margin-top: 1.2rem;
                    font-size: 0.98rem;
                    line-height: 1.65;
                }

                .belzzo-philosophy-link {
                    margin-top: 1.6rem;
                    gap: 10px;
                    letter-spacing: 0.2em;
                }

                .belzzo-philosophy-link::after {
                    width: 56px;
                }
            }
        </style>

    <style>
        .loader {
            color: #ffffff;
            font-size: 45px;
            text-indent: -9999em;
            overflow: hidden;
            width: 1em;
            height: 1em;
            border-radius: 50%;
            position: relative;
            transform: translateZ(0);
            animation: mltShdSpin 1.7s infinite ease, round 1.7s infinite ease;
            top: 45%;
        }

        @keyframes mltShdSpin {
            0% {
                box-shadow: 0 -0.83em 0 -0.4em,
                    0 -0.83em 0 -0.42em, 0 -0.83em 0 -0.44em,
                    0 -0.83em 0 -0.46em, 0 -0.83em 0 -0.477em;
            }

            5%,
            95% {
                box-shadow: 0 -0.83em 0 -0.4em,
                    0 -0.83em 0 -0.42em, 0 -0.83em 0 -0.44em,
                    0 -0.83em 0 -0.46em, 0 -0.83em 0 -0.477em;
            }

            10%,
            59% {
                box-shadow: 0 -0.83em 0 -0.4em,
                    -0.087em -0.825em 0 -0.42em, -0.173em -0.812em 0 -0.44em,
                    -0.256em -0.789em 0 -0.46em, -0.297em -0.775em 0 -0.477em;
            }

            20% {
                box-shadow: 0 -0.83em 0 -0.4em, -0.338em -0.758em 0 -0.42em,
                    -0.555em -0.617em 0 -0.44em, -0.671em -0.488em 0 -0.46em,
                    -0.749em -0.34em 0 -0.477em;
            }

            38% {
                box-shadow: 0 -0.83em 0 -0.4em, -0.377em -0.74em 0 -0.42em,
                    -0.645em -0.522em 0 -0.44em, -0.775em -0.297em 0 -0.46em,
                    -0.82em -0.09em 0 -0.477em;
            }

            100% {
                box-shadow: 0 -0.83em 0 -0.4em, 0 -0.83em 0 -0.42em,
                    0 -0.83em 0 -0.44em, 0 -0.83em 0 -0.46em, 0 -0.83em 0 -0.477em;
            }
        }

        @keyframes round {
            0% {
                transform: rotate(0deg)
            }

            100% {
                transform: rotate(360deg)
            }
        }

        .preloader {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #000000c9;
            z-index: 9999999999;
        }

        #Loader {
            display: none;
        }

        :root {
            --belzzo-header-height: 72px;
            --belzzo-header-offset: 60px!important;
            --belzzo-header-radius: 0;
            --belzzo-header-text: #1e2a3a;
            --belzzo-header-accent: #ff6b8a;
            --belzzo-header-glass: rgba(255, 255, 255, 0.72);
            --belzzo-header-border: rgba(0, 0, 0, 0.06);
            --belzzo-header-shadow: 0 1px 24px rgba(0, 0, 0, 0.06);
            --belzzo-mobile-nav-height: 0px;
        }

        html,
        body {
            max-width: 100%;
            overflow-x: hidden;
        }

        body {
            padding-top: var(--belzzo-header-offset);
            padding-bottom: var(--belzzo-mobile-nav-height);
        }

        /* Modern glass header layer for the storefront navbar. */
        .belzzo-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1030;
            background: transparent;
        }

        .belzzo-header .belzzo-header-bar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 0;
            background: transparent;
            transition: transform 0.45s ease, padding 0.35s ease, background 0.35s ease;
        }

        .belzzo-header .main-bar {
            position: relative;
            margin: 0!important;
            min-height: var(--belzzo-header-height);
            display: flex;
            align-items: center;
            background: var(--belzzo-header-glass);
            backdrop-filter: blur(18px) saturate(180%);
            -webkit-backdrop-filter: blur(18px) saturate(180%);
            border: none;
            border-bottom: 1px solid var(--belzzo-header-border);
            border-radius: 0;
            box-shadow: var(--belzzo-header-shadow);
            padding: 0 24px;
            transition: background 0.35s ease, box-shadow 0.35s ease, backdrop-filter 0.35s ease;
        }

        .belzzo-header.is-scrolled .belzzo-header-bar,
        .belzzo-header .belzzo-header-bar.is-fixed {
            padding: 0;
        }

        .belzzo-header.is-scrolled .main-bar,
        .belzzo-header .belzzo-header-bar.is-fixed .main-bar {
            min-height: var(--belzzo-header-height);
            background: rgba(255, 255, 255, 0.88);
            border-color: rgba(0, 0, 0, 0.08);
            border-radius: 0;
            box-shadow: 0 2px 24px rgba(0, 0, 0, 0.08);
            backdrop-filter: blur(24px) saturate(200%);
            -webkit-backdrop-filter: blur(24px) saturate(200%);
        }

        .page-wraper {
            width: 100%;
            overflow-x: clip;
        }

        .page-wraper > .page-content {
            padding-top: 0;
        }

        .belzzo-dash-shell{
           padding-top: 50px!important; 
        }

        #masonry,
        #AppendProductList {
            margin-left: 0;
            margin-right: 0;
        }

        #masonry > li,
        #AppendProductList > div {
            padding-left: 12px;
            padding-right: 12px;
        }

        .shop-card {
            height: 100%;
        }

        /* Product card image swap on hover */
        .product-hover-card {
            border-radius: 14px;
            transition: box-shadow 0.35s ease, transform 0.35s ease;
        }

        .product-hover-card .dz-media {
            position: relative;
            overflow: hidden;
            border-radius: 14px;
        }

        .product-hover-card .dz-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: opacity 0.4s ease, transform 0.4s ease;
        }

        .product-hover-card .dz-media .main-img {
            position: relative;
            opacity: 1;
            z-index: 1;
        }

        .product-hover-card .dz-media .hover-img {
            position: absolute;
            inset: 0;
            opacity: 0;
            z-index: 2;
            pointer-events: none;
        }

        .product-hover-card:hover {
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.14);
            transform: translateY(-3px);
        }

        .product-hover-card:hover .dz-media .main-img {
            opacity: 0;
            transform: scale(1.05);
        }

        .product-hover-card:hover .dz-media .hover-img {
            opacity: 1;
            transform: scale(1.05);
        }

        @media (hover: none), (pointer: coarse) {
            .product-hover-card .dz-media .hover-img {
                display: none;
            }

            .product-hover-card:hover {
                transform: none;
                box-shadow: none;
            }

            .product-hover-card:hover .dz-media .main-img {
                opacity: 1;
                transform: none;
            }
        }

        .belzzo-footer {
            position: relative;
            overflow: hidden;
            /* margin-top: 3rem; */
            background: linear-gradient(180deg, #fffefd 0%, #fffafc 100%);
            /* border-top: 1px solid rgba(17, 24, 39, 0.06); */
        }

        .belzzo-footer::before {
            content: "LUXURY FOR LITTLE FEETS";
            position: absolute;
            left: 50%;
            bottom: 5rem;
            transform: translateX(-50%);
            font-size: clamp(8rem, 4vw, 10rem);
            font-weight: 700;
            letter-spacing: -0.04em;
            color: rgba(17, 24, 39, 0.04);
            white-space: nowrap;
            pointer-events: none;
            user-select: none;
            text-transform: uppercase;
        }

        .belzzo-footer .footer-top {
            position: relative;
            z-index: 1;
            padding: clamp(3rem, 7vw, 5rem) 0 8rem;
            background: transparent;
        }

        .belzzo-footer .footer-bottom {
            position: relative;
            z-index: 1;
            background: transparent;
            border-top: 1px solid rgba(17, 24, 39, 0.08);
        }

        .belzzo-footer-brand {
            max-width: 320px;
        }

        .belzzo-footer-brand .footer-logo img {
            max-height: 44px;
            width: auto;
        }

        .belzzo-footer-copy {
            margin: 1rem 0 1.4rem;
            color: #4b5563;
            font-size: 0.98rem;
            line-height: 1.8;
        }

        .belzzo-footer .subscribe_widget .title {
            margin-bottom: 0.9rem;
            color: #111827;
            font-size: 0.92rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .belzzo-footer .subscribe_widget .input-group {
            overflow: hidden;
            border: 1px solid rgba(17, 24, 39, 0.1);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.9);
        }

        .belzzo-footer .subscribe_widget .form-control {
            min-height: 50px;
            border: 0;
            background: transparent;
            box-shadow: none;
            padding-left: 1.15rem;
        }

        .belzzo-footer .subscribe_widget .btn {
            min-width: 50px;
            border: 0;
            background: transparent;
            color: #ff4f93;
        }

        .belzzo-footer-heading {
            margin-bottom: 1.1rem;
            color: #9ca3af;
            font-size: 0.86rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .belzzo-footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .belzzo-footer-links li + li {
            margin-top: 0px;
        }

        .belzzo-footer-links a,
        .belzzo-footer-links li,
        .belzzo-footer-contact li {
            color: #111827;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .belzzo-footer-links a:hover {
            color: #ff4f93;
        }

        .belzzo-footer-contact {
            list-style: none;
            padding: 0;
            margin: 0 0 1.5rem;
        }

        .belzzo-footer-contact li + li {
            margin-top: 0.75rem;
        }

        .belzzo-footer-contact span {
            display: block;
            margin-bottom: 0.18rem;
            color: #9ca3af;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .belzzo-footer-bottom-row {
            padding: 1.35rem 0;
        }

        .belzzo-footer-bottom-row .copyright-text,
        .belzzo-footer-bottom-row .copyright-text a,
        .belzzo-footer-bottom-row span {
            color: #6b7280;
            font-size: 0.88rem;
        }

        /* Newsletter text */
        .belzzo-footer-newsletter-text {
            margin: 1.6rem 0 1.2rem;
            color: #ff4f93;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            line-height: 1.6;
            text-transform: uppercase;
        }

        /* Email + JOIN row */
        .belzzo-footer-input-row {
            display: flex;
            max-width: 400px;
            border: 1px solid rgba(17, 24, 39, 0.1);
            border-radius: 999px;
            overflow: hidden;
            background: #fff;
        }

        .belzzo-footer-email {
            flex: 1;
            min-height: 50px;
            border: 0;
            padding: 0 1.15rem;
            font-size: 0.92rem;
            color: #111827;
            outline: none;
            background: transparent;
        }

        .belzzo-footer-social-icons {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0 0 0;
            background: transparent;
        }

        .belzzo-footer-social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.25s ease;
        }

        

        .belzzo-footer-social-icons img {
            width: 25px;
            height: 25px;
            display: block;
        }

        .belzzo-footer-email::placeholder {
            color: #9ca3af;
        }

        .belzzo-footer-join-btn {
            min-width: 90px;
            border: 0;
            border-radius: 999px;
            margin: 4px;
            background: linear-gradient(135deg, #ff6b8a, #ff4f93);
            color: #fff;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .belzzo-footer-join-btn:hover {
            background: linear-gradient(135deg, #ff4f93, #ff3377);
        }

        @media (max-width: 575.98px) {
            .belzzo-footer-input-row {
                max-width: 100%;
            }
            
            .belzzo-footer-social-icons {
                justify-content: flex-start;
            }

            .belzzo-footer::before{
                content :""!important;
            }
        }

        /* Footer Bottom inline layout (copyright + payments + shipping) */
        .belzzo-footer-bottom-inline {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.1rem 0;
            width: 100%;
        }

        .belzzo-footer-left,
        .belzzo-footer-center,
        .belzzo-footer-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 0 0 auto;
        }

        .belzzo-footer-center,
        .belzzo-footer-right {
            white-space: nowrap;
        }

        .belzzo-trust-label {
            font-size: 0.84rem;
            font-weight: 700;
            color: #111827;
            margin-right: 8px;
        }

        .belzzo-trust-icons {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .belzzo-trust-icon {
            height: 24px;
            width: auto;
            object-fit: contain;
            filter: grayscale(20%);
            opacity: 0.92;
            transition: filter 0.18s ease, opacity 0.18s ease;
        }

        .belzzo-trust-icon:hover { filter: grayscale(0%); opacity: 1; }

        @media (max-width: 991.98px) {
            .belzzo-footer-bottom-inline { gap: 0.6rem; }
        }

        @media (max-width: 575.98px) {
            .belzzo-footer-bottom-inline {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.9rem;
            }
        }

        .belzzo-logo-wrap {
            position: relative;
        }

        .belzzo-logo-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            isolation: isolate;
            perspective: 1200px;
        }

        .belzzo-logo-stage {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transform: translateY(-6px) scale(0.92);
            opacity: 0;
            animation: belzzoLogoEnter 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.1s forwards;
            transform-style: preserve-3d;
        }

        .belzzo-logo-flip-card {
            position: relative;
            width: 184px;
            height: 58px;
            transform-style: preserve-3d;
            transition: transform 0.6s ease, filter 0.35s ease;
            transform-origin: center;
            will-change: transform;
        }

        .belzzo-logo-face {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }

        .belzzo-logo-face.back {
            transform: rotateY(180deg);
        }

        .belzzo-logo-link::before {
            content: "";
            position: absolute;
            inset: 12% -10%;
            z-index: -1;
            border-radius: 999px;
            background: radial-gradient(circle, rgba(255, 152, 180, 0.3) 0%, rgba(255, 255, 255, 0) 72%);
            opacity: 0;
            transform: scale(0.82);
            transition: opacity 0.35s ease, transform 0.35s ease;
        }

        .belzzo-logo {
            width: auto;
            max-width: 100%;
            max-height: 58px;
            object-fit: contain;
        }

        .belzzo-logo-link:hover::before,
        .belzzo-logo-link:focus-visible::before {
            opacity: 1;
            transform: scale(1);
        }

        .belzzo-logo-link:hover .belzzo-logo-stage,
        .belzzo-logo-link:focus-visible .belzzo-logo-stage {
            transform: translateY(0) scale(1.03);
        }

        .belzzo-logo-link:hover .belzzo-logo-flip-card:not(.logo-flip),
        .belzzo-logo-link:focus-visible .belzzo-logo-flip-card {
            filter: drop-shadow(0 10px 20px rgba(255, 107, 138, 0.22));
        }

        .belzzo-logo-flip-card.logo-flip {
            /* Disabled flip animation per request */
            animation: none !important;
            filter: none !important;
            transform: none !important;
        }

        @keyframes belzzoLogoScrollFlip {
            0% {
                transform: rotateX(0deg);
            }

            50% {
                transform: rotateX(180deg);
            }

            100% {
                transform: rotateX(0deg);
            }
        }

        .belzzo-nav {
            gap: 6px;
        }

        .belzzo-nav > li {
            position: relative;
        }

        .belzzo-header,
        .belzzo-header .belzzo-header-bar,
        .belzzo-header .main-bar,
        .header-nav,
        .header-nav.w3menu,
        .header-nav .navbar-nav,
        .navbar-collapse {
            overflow: visible !important;
        }

        .belzzo-mega-item.is-open > .belzzo-nav-link {
            color: var(--belzzo-header-accent) !important;
        }

        .belzzo-nav-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            color: #1e2a3a !important;
            font-weight: 600;
            font-size: 0.82rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            transition: color 0.3s ease;
        }

        .belzzo-nav-link::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 14px;
            width: 100%;
            height: 2px;
            border-radius: 999px;
            background: #ff6b8a;
            transform: scaleX(0);
            transform-origin: left center;
            transition: transform 0.3s ease;
        }

        .belzzo-nav-link:hover,
        .belzzo-nav-link:focus-visible,
        .belzzo-nav-link.active,
        .header-nav .navbar-nav > li.active .belzzo-nav-link {
            color: #ff6b8a !important;
        }

        .belzzo-nav-link:hover::after,
        .belzzo-nav-link:focus-visible::after,
        .belzzo-nav-link.active::after,
        .header-nav .navbar-nav > li.active .belzzo-nav-link::after {
            transform: scaleX(1);
        }

        .belzzo-mega-menu {
            position: fixed; /* fixed to viewport so it truly centers */
            top: calc(var(--belzzo-header-offset) + 8px);
            left: 50%;
            z-index: 1200;
            width: 92%;
            max-width: 1440px;
            padding: 28px 32px;
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid rgba(17, 24, 39, 0.06);
            border-radius: 28px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.14);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            opacity: 0;
            visibility: hidden;
            transform: translateX(-50%) translateY(12px);
            transition: opacity 0.28s ease, transform 0.32s ease, visibility 0.28s ease;
            pointer-events: none;
        }

        .belzzo-mega-item:hover .belzzo-mega-menu,
        .belzzo-mega-item:focus-within .belzzo-mega-menu,
        .belzzo-mega-item.is-open .belzzo-mega-menu {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(0);
            pointer-events: auto;
        }

        .belzzo-mega-grid {
            display: grid;
            /* grid-template-columns: 240px minmax(0, 1fr); */
            gap: 28px;
            align-items: start;
        }

        .belzzo-mega-intro {
            padding: 8px 4px 8px 2px;
        }

        .belzzo-mega-kicker {
            display: inline-block;
            margin-bottom: 0.75rem;
            color: #ff4f93;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        .belzzo-mega-title {
            margin-bottom: 0.65rem;
            color: #111827;
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1.05;
        }

        .belzzo-mega-text {
            margin-bottom: 1rem;
            color: #6b7280;
            font-size: 0.94rem;
            line-height: 1.7;
        }

        .belzzo-mega-link {
            color: #111827;
            font-size: 0.9rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .belzzo-mega-viewall {
            display: inline-block;
            margin-top: 8px;
            margin-left: 8px;
            padding: 8px 14px;
            border: 1px solid #e6dfd3;
            border-radius: 8px;
            background: #ffffff;
            color: #111827;
            font-weight: 700;
            text-decoration: none;
            font-size: 0.85rem;
        }
        .belzzo-mega-viewall:hover { background:#f9f7f6; }

        .belzzo-mega-categories {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 1.2rem;
        }

        .belzzo-mega-category-link {
            display: inline-flex;
            align-items: center;
            width: fit-content;
            padding: 10px 14px;
            border-radius: 999px;
            background: #fff7fb;
            color: #111827;
            font-size: 0.88rem;
            font-weight: 600;
            box-shadow: inset 0 0 0 1px rgba(255, 79, 147, 0.12);
            transition: background-color 0.25s ease, color 0.25s ease, transform 0.25s ease;
        }

        .belzzo-mega-category-link:hover {
            background: #ffedf5;
            color: #ff4f93;
            transform: translateX(4px);
        }

        .belzzo-mega-cards {
            display: grid;
            grid-template-columns: repeat(8, minmax(0, 1fr));
            gap: 50px;
        }

        .belzzo-mega-card {
            position: relative;
            display: block;
            overflow: hidden;
            min-height: 188px;
            border-radius: 22px;
            background: linear-gradient(180deg, #fff 0%, #fff6fa 100%);
            box-shadow: inset 0 0 0 1px rgba(17, 24, 39, 0.06);
            transition: transform 0.28s ease, box-shadow 0.28s ease;
        }

        .belzzo-mega-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.12);
        }

        .belzzo-mega-card-link {
            display: block;
            color: inherit;
            text-decoration: none;
        }

        .belzzo-mega-card-media {
            height: 115px;
            overflow: hidden;
        }

        .belzzo-mega-card-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.35s ease;
        }

        .belzzo-mega-card:hover .belzzo-mega-card-media img {
            transform: scale(1.05);
        }

        .belzzo-mega-card-body {
            padding: 14px 16px 16px;
        }

        .belzzo-mega-card-title {
            margin-bottom: 0.3rem;
            color: #111827;
            font-size: 1rem;
            font-weight: 700;
        }

        .belzzo-mega-card-price {
            display: inline-block;
            margin-top: 0.3rem;
            color: #ff4f93;
            font-size: 0.9rem;
            font-weight: 700;
        }

        .belzzo-mega-card-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 0.85rem;
        }

        .belzzo-mega-action-btn,
        .belzzo-mega-cart-btn {
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(17, 24, 39, 0.08);
            border-radius: 12px;
            background: #fff;
            color: #111827;
            text-decoration: none;
            transition: transform 0.25s ease, color 0.25s ease, border-color 0.25s ease,
                box-shadow 0.25s ease, background-color 0.25s ease;
        }

        .belzzo-mega-action-btn {
            width: 36px;
            min-width: 36px;
        }

        .belzzo-mega-cart-btn {
            gap: 6px;
            padding: 0 14px;
            background: #111827;
            color: #fff;
        }

        .belzzo-mega-action-btn:hover,
        .belzzo-mega-cart-btn:hover {
            transform: translateY(-2px);
            border-color: rgba(255, 79, 147, 0.3);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.12);
        }

        .belzzo-mega-action-btn:hover {
            color: #ff4f93;
        }

        .belzzo-mega-cart-btn:hover {
            background: #ff4f93;
            color: #fff;
        }

        .belzzo-mega-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: 0.55rem;
        }
        .belzzo-mega-card-caption {
            color: #6b7280;
            font-size: 0.84rem;
            line-height: 1.5;
        }

        /* ── Mobile off-canvas overlay ── */
        .belzzo-mobile-overlay {
            position: fixed;
            inset: 0;
            z-index: 1040;
            background: rgba(17, 24, 39, 0.5);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease-out, visibility 0.3s ease-out;
            will-change: opacity;
            -webkit-tap-highlight-color: transparent;
        }
        .belzzo-mobile-overlay.open {
            opacity: 1;
            visibility: visible;
        }

        .belzzo-header .extra-nav .extra-cell > *,
        .belzzo-header .extra-nav .extra-cell ul li.login-link a,
        .belzzo-header .extra-nav .extra-cell .header-right i,
        .belzzo-header .navbar-toggler {
            transition: color 0.3s ease;
        }

        .belzzo-header .navbar-toggler span {
            transition: background-color 0.3s ease;
        }

        .belzzo-header .navbar-toggler span {
            background-color: #1e2a3a;
        }

        .belzzo-header.is-scrolled .navbar-toggler span,
        .belzzo-header .belzzo-header-bar.is-fixed .navbar-toggler span {
            background-color: #1e2a3a;
        }

        @keyframes belzzoStickyReveal {
            from {
                transform: translateY(-16px);
                opacity: 0.72;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes belzzoLogoEnter {
            from {
                opacity: 0;
                transform: translateY(-6px) scale(0.92);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @media (max-width: 1199.98px) {
            .belzzo-header .main-bar {
                margin: 0 14px;
            }
        }

        @media (min-width: 768px) {
            .belzzo-nav > li {
                position: static;
            }

            .header-nav.w3menu {
                position: static;
            }

            .belzzo-header .main-bar {
                position: relative;
            }

            .belzzo-mega-menu {
                position: fixed; /* fixed to viewport on medium+ screens */
                top: calc(var(--belzzo-header-offset) + 20px);
                left: 50%;
                right: auto;
                width: min(92vw, 1440px);
                max-width: 1440px;
                min-width: 1100px;
                transform: translateX(-50%) translateY(12px);
            }

            /* Hide duplicate logo inside collapsed nav on desktop (only show inside mobile collapsed menu) */
            .header-nav .logo-header { display: none !important; }
            @media (max-width: 991.98px) {
                .header-nav .logo-header { display: block !important; }
            }

            /* Ensure flip-back face doesn't duplicate the logo visually */
            .belzzo-logo-face.back { display: none !important; }

            .belzzo-mega-item:hover .belzzo-mega-menu,
            .belzzo-mega-item:focus-within .belzzo-mega-menu,
            .belzzo-mega-item.is-open .belzzo-mega-menu {
                transform: translateX(-50%) translateY(0);
            }
        }

        @media (max-width: 991.98px) {
            :root {
                --belzzo-header-height: 84px;
            }

            /* .belzzo-header .belzzo-header-bar { */
                /* padding: 10px 0; */
            /* } */

            /* .carousel-inner{
                margin-top:10px;
            } */

            .belzzo-header .main-bar {
                margin: 0 10px;
                min-height: 76px;
            }

            /* ── Make main-bar container flex so logo + toggler sit side-by-side ── */
            /* ━━ Mobile header: logo LEFT · hamburger RIGHT ━━ */
            .belzzo-header .main-bar .container-fluid {
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                flex-wrap: wrap !important;
                padding-left: 12px !important;
                padding-right: 12px !important;
            }

            /* Logo stays LEFT on mobile */
            .belzzo-header .belzzo-logo-wrap {
                order: 1 !important;
                flex: 0 0 auto !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
            }

            /* Off-canvas nav slides in from left */
            .belzzo-header .header-nav.w3menu {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                width: 320px !important;
                max-width: 85vw !important;
                height: 100vh !important;
                z-index: 1050;
                background: #fff;
                transform: translateX(-100%);
                transition: transform 0.3s ease-out;
                will-change: transform;
                overflow-y: auto;
                overflow-x: hidden;
                overscroll-behavior: contain;
                box-shadow: 4px 0 24px rgba(0,0,0,0.12);
                flex-basis: auto !important;
                padding: 0 !important;
                margin: 0 !important;
                -webkit-overflow-scrolling: touch;
            }
            .header-nav.w3menu.open {
                transform: translateX(0);
            }

            /* Logo inside off-canvas sidebar */
            .header-nav.w3menu .logo-header {
                padding: 24px 24px 16px;
                border-bottom: 1px solid rgba(17, 24, 39, 0.06);
                margin-bottom: 8px;
            }
            .header-nav.w3menu .logo-header img {
                max-height: 40px;
                width: auto;
            }

            /* Nav items spacing inside sidebar */
            .header-nav.w3menu .belzzo-nav {
                padding: 0 24px 32px;
                gap: 0;
            }
            .header-nav.w3menu .belzzo-nav > li {
                border-bottom: 1px solid rgba(17, 24, 39, 0.06);
            }
            .header-nav.w3menu .belzzo-nav-link {
                padding: 14px 0;
                justify-content: space-between;
                width: 100%;
            }
            .header-nav.w3menu .belzzo-mega-menu {
                display: none !important;
            }
            .header-nav.w3menu .belzzo-mega-grid {
                padding: 8px 0 16px;
            }
            .header-nav.w3menu .belzzo-mega-card {
                min-height: 0;
            }
            .header-nav.w3menu .belzzo-mega-card-media {
                height: 120px;
            }

            /* Social icons in sidebar */
            .header-nav.w3menu .dz-social-icon {
                padding: 16px 24px 32px;
            }
            .header-nav.w3menu .dz-social-icon ul {
                display: flex;
                gap: 12px;
                list-style: none;
                padding: 0;
                margin: 0;
            }
            .header-nav.w3menu .dz-social-icon ul li a {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 40px;
                height: 40px;
                border-radius: 50%;
                background: rgba(17, 24, 39, 0.05);
                color: #1e2a3a;
                font-size: 16px;
                text-decoration: none;
                transition: background 0.2s ease;
            }

            /* Extra-nav icons hidden on mobile (moved to bottom bar) */
            .belzzo-header .extra-nav {
                order: 4 !important;
                display: none !important;
            }

            /* ── Hamburger (3-line) button — RIGHT on mobile ── */
            .belzzo-header .navbar-toggler {
                display: flex !important;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                gap: 0;
                width: 44px;
                height: 44px;
                padding: 0;
                margin-top: 0 !important;
                margin-bottom: 0 !important;
                margin-right: 0 !important;
                margin-left: auto !important;
                float: none !important;
                border: none !important;
                background: rgba(0,0,0,0.06) !important;
                box-shadow: none !important;
                outline: none;
                cursor: pointer;
                order: 2 !important;
                flex-shrink: 0 !important;
                border-radius: 12px;
                position: relative;
            }

            .belzzo-header .navbar-toggler.navicon span {
                display: block;
                position: absolute;
                left: 50%;
                transform: translateX(-50%);
                width: 22px;
                height: 2px;
                border-radius: 2px;
                background-color: #1e2a3a !important;
                opacity: 1;
                transition: transform 0.3s ease, opacity 0.3s ease, top 0.3s ease;
            }

            .belzzo-header .navbar-toggler.navicon span:nth-child(1) {
                top: 13px;
                width: 22px;
            }
            .belzzo-header .navbar-toggler.navicon span:nth-child(2) {
                top: 21px;
                width: 22px;
            }
            .belzzo-header .navbar-toggler.navicon span:nth-child(3) {
                top: 29px;
                width: 22px;
            }

            /* Animate into × when open */
            .belzzo-header .navbar-toggler.navicon:not(.collapsed) span:nth-child(1) {
                top: 21px;
                transform: translateX(-50%) rotate(45deg);
            }
            .belzzo-header .navbar-toggler.navicon:not(.collapsed) span:nth-child(2) {
                opacity: 0;
            }
            .belzzo-header .navbar-toggler.navicon:not(.collapsed) span:nth-child(3) {
                top: 21px;
                transform: translateX(-50%) rotate(-45deg);
            }

            .belzzo-mega-menu {
                width: 90%;
                max-width: 90%;
            }

            .belzzo-mega-grid {
                grid-template-columns: 1fr;
            }

            .belzzo-mega-cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .belzzo-header.is-scrolled .main-bar,
            .belzzo-header .belzzo-header-bar.is-fixed .main-bar {
                min-height: 72px;
                border-radius: 18px;
                margin: 0;
            }

            body {
                padding-bottom: calc(var(--belzzo-mobile-nav-height) + 16px);
            }

            /* ── Hide old extra-nav on mobile (replaced by belzzo-mobile-bottom-bar) ── */
            .site-header .extra-nav {
                display: none !important;
            }

            /* ── Body padding for fixed bottom bar ── */
            body {
                padding-bottom: calc(72px + env(safe-area-inset-bottom)) !important;
            }

            #masonry > li,
            #AppendProductList > div {
                padding-left: 10px;
                padding-right: 10px;
            }
        }

        @media (min-width: 992px) {
            .belzzo-header .main-bar .container-fluid {
                display: flex;
                align-items: center;
            }
            .belzzo-header .belzzo-logo-wrap {
                flex: 0 0 auto;
            }
            .belzzo-header .header-nav.w3menu {
                flex: 1;
                display: flex;
                justify-content: center;
            }
            .belzzo-header .extra-nav {
                flex: 0 0 auto;
            }
        }

        @media (max-width: 767.98px) {
            body {
                padding-top: calc(var(--belzzo-header-offset) + 8px);
            }

            .belzzo-nav {
                gap: 0;
                width: 100%;
            }

            .belzzo-nav > li {
                width: 100%;
                border-bottom: 1px solid rgba(17, 24, 39, 0.06);
            }

            .belzzo-nav-link {
                width: 100%;
                justify-content: space-between;
                padding: 14px 0;
            }

            .belzzo-mega-item > .belzzo-nav-link::before {
                content: "";
                width: 10px;
                height: 10px;
                /* border-right: 2px solid currentColor; */
                border-bottom: 2px solid currentColor;
                transform: rotate(45deg);
                opacity: 0.55;
                transition: transform 0.25s ease;
            }

            .belzzo-mega-item.is-open > .belzzo-nav-link::before {
                transform: rotate(225deg);
            }

            .belzzo-mega-menu {
                display: none !important;
            }

            .belzzo-mega-item:hover .belzzo-mega-menu,
            .belzzo-mega-item:focus-within .belzzo-mega-menu {
                display: none !important;
                opacity: 0;
                visibility: hidden;
                transform: none;
                pointer-events: none;
            }

            .belzzo-mega-item.is-open .belzzo-mega-menu {
                display: block !important;
                opacity: 1;
                visibility: visible;
                transform: none;
                pointer-events: auto;
            }

            .belzzo-mega-grid {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .belzzo-mega-intro {
                padding: 0;
            }

            .belzzo-mega-categories {
                display: grid;
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .belzzo-mega-category-link {
                width: 100%;
                justify-content: center;
            }

            .belzzo-mega-cards {
                grid-template-columns: 1fr;
                gap: 14px;
                width: 100%;
            }

            .belzzo-mega-card {
                min-height: 0;
                width: 100%;
            }

            .belzzo-mega-card-media {
                height: 160px;
            }

            .belzzo-mega-card-body {
                padding: 12px 14px 14px;
            }

            .belzzo-mega-card-title {
                font-size: 0.98rem;
            }

            .belzzo-mega-card-price {
                font-size: 0.88rem;
            }

            .belzzo-mega-card-footer {
                margin-top: 0.45rem;
            }

            .belzzo-mega-action-btn {
                width: 32px;
                height: 32px;
            }

            /* extra-nav hidden on mobile — bottom bar handled by .belzzo-mobile-bottom-bar */

            #masonry > li,
            #AppendProductList > div {
                padding-left: 0;
                padding-right: 0;
            }

            .belzzo-footer::before {
                bottom: 4.5rem;
                font-size: clamp(1.6rem, 6.5vw, 3rem);
                white-space: nowrap;
                text-align: center;
                width: auto;
                line-height: 1;
                letter-spacing: -0.02em;
            }

            .belzzo-footer .footer-top {
                padding-bottom: 7rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .belzzo-header .belzzo-header-bar,
            .belzzo-header .main-bar,
            .belzzo-logo,
            .belzzo-logo-link::before,
            .belzzo-nav-link,
            .belzzo-nav-link::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
    <div class="preloader" id="Loader">
        <span class="loader"></span>
    </div>

    <div class="page-wraper">

        <!-- Header Star -->
       <header class="site-header mo-left header header-transparent belzzo-header" id="belzzoHeader">
            <!-- Main Header -->
            <div class="sticky-header main-bar-wraper navbar-expand-lg belzzo-header-bar">
                <div class="main-bar clearfix">
                    <div class="container-fluid clearfix d-lg-flex d-block">
                        <!-- Website Logo -->
                        <div class="logo-header logo-dark me-md-5 belzzo-logo-wrap">
                            <a href="{{ config('app.url') }}" class="belzzo-logo-link">
                                <span class="belzzo-logo-stage">
                                    <span class="belzzo-logo-flip-card">
                                        <span class="belzzo-logo-face front">
                                            <img class="belzzo-logo"
                                                src="{{ config('app.url') }}resources/assets/upload/logo_img/{{ $SettingData->header_logo }}"
                                                alt="Belzzo logo">
                                        </span>
                                    </span>
                                </span>
                            </a>
                        </div>

                        <!-- Nav Toggle Button -->

                        <button class="navbar-toggler collapsed navicon justify-content-end" type="button"
                            id="mobileNavToggle"
                            aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                            <span></span>
                            <span></span>
                            <span></span>
                        </button>

                        <!-- Main Nav -->
                        <div class="header-nav w3menu"
                            id="navbarNavDropdown">
                            <div class="logo-header logo-dark">
                                <a href="{{ config('app.url') }}"><img
                                        src="{{ config('app.url') }}resources/assets/images/logo/logo.png"
                                        alt="Logo"></a>
                            </div>
                            <ul class="nav navbar-nav belzzo-nav">
                                
                                <li class="belzzo-mega-item">
                                    <a href="{{ config('app.url') }}shop?group=boys" class="belzzo-nav-link belzzo-mega-trigger {{ request()->get('group') == 'boys' ? 'active' : '' }}"><span>Boys</span></a>
                                    <div class="belzzo-mega-menu">
                                        <div class="belzzo-mega-grid">
                                            <div class="belzzo-mega-cards">
                                                @foreach ($MegaMenuProducts['boys'] as $product)
                                                    <a href="{{ config('app.url') }}product-details/{{ $product->slug }}" class="belzzo-mega-card">
                                                        <div class="belzzo-mega-card-media">
                                                            <img src="{{ config('app.url') }}resources/assets/upload/product_thumbnail_img/{{ $product->product_thumbnail_img }}"
                                                                alt="{{ $product->product_nm }}">
                                                        </div>
                                                        <div class="belzzo-mega-card-body">
                                                            <h6 class="belzzo-mega-card-title">{{ $product->product_nm }}</h6>
                                                        </div>
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </li>


                                <li class="belzzo-mega-item">
                                    <a href="{{ config('app.url') }}shop?group=girls" class="belzzo-nav-link belzzo-mega-trigger {{ request()->get('group') == 'girls' ? 'active' : '' }}"><span>Girls</span></a>
                                    <div class="belzzo-mega-menu">
                                        <div class="belzzo-mega-grid">
                                            {{-- <div class="belzzo-mega-intro">
                                                <span class="belzzo-mega-kicker">Belzzo Edit</span>
                                                <h4 class="belzzo-mega-title">Girls Collection</h4>
                                                <p class="belzzo-mega-text">Bright, playful silhouettes built for comfort, sparkle, and everyday fun.</p>
                                                <a href="{{ config('app.url') }}shop?group=girls" class="belzzo-mega-link">Shop Girls</a>
                                                <div class="belzzo-mega-categories">
                                                    @foreach ($MegaMenuGroups['girls'] as $category)
                                                        <a href="{{ config('app.url') }}shop" class="belzzo-mega-category-link">{{ $category->category_nm }}</a>
                                                    @endforeach
                                                </div>
                                            </div> --}}
                                            <div class="belzzo-mega-cards">
                                                @foreach ($MegaMenuProducts['girls'] as $product)
                                                    <a href="{{ config('app.url') }}product-details/{{ $product->slug }}" class="belzzo-mega-card">
                                                        <div class="belzzo-mega-card-media">
                                                            <img src="{{ config('app.url') }}resources/assets/upload/product_thumbnail_img/{{ $product->product_thumbnail_img }}"
                                                                alt="{{ $product->product_nm }}">
                                                        </div>
                                                        <div class="belzzo-mega-card-body">
                                                            <h6 class="belzzo-mega-card-title">{{ $product->product_nm }}</h6>
                                                            {{-- <span class="belzzo-mega-card-price">₹ {{ number_format($product->sell_price, 2) }}</span> --}}
                                                        </div>
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li class="belzzo-mega-item">
                                    <a href="{{ config('app.url') }}shop?group=unisex" class="belzzo-nav-link belzzo-mega-trigger {{ request()->get('group') == 'unisex' ? 'active' : '' }}"><span>Unisex</span></a>
                                    <div class="belzzo-mega-menu">
                                        <div class="belzzo-mega-grid">
                                            {{-- <div class="belzzo-mega-intro">
                                                <span class="belzzo-mega-kicker">Belzzo Edit</span>
                                                <h4 class="belzzo-mega-title">Unisex Collection</h4>
                                                <p class="belzzo-mega-text">Versatile everyday designs with soft support and easy styling.</p>
                                                <a href="{{ config('app.url') }}shop?group=unisex" class="belzzo-mega-link">Shop Unisex</a>
                                                <div class="belzzo-mega-categories">
                                                    @foreach ($MegaMenuGroups['unisex'] as $category)
                                                        <a href="{{ config('app.url') }}shop" class="belzzo-mega-category-link">{{ $category->category_nm }}</a>
                                                    @endforeach
                                                </div>
                                            </div> --}}
                                            <div class="belzzo-mega-cards">
                                                @foreach ($MegaMenuProducts['unisex'] as $product)
                                                    <a href="{{ config('app.url') }}product-details/{{ $product->slug }}" class="belzzo-mega-card">
                                                        <div class="belzzo-mega-card-media">
                                                            <img src="{{ config('app.url') }}resources/assets/upload/product_thumbnail_img/{{ $product->product_thumbnail_img }}"
                                                                alt="{{ $product->product_nm }}">
                                                        </div>
                                                        <div class="belzzo-mega-card-body">
                                                            <h6 class="belzzo-mega-card-title">{{ $product->product_nm }}</h6>
                                                            {{-- <span class="belzzo-mega-card-price">₹ {{ number_format($product->sell_price, 2) }}</span> --}}
                                                        </div>
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li class="belzzo-mega-item">
                                    <a href="{{ config('app.url') }}accessories" class="belzzo-nav-link belzzo-mega-trigger {{ request()->is('accessories') ? 'active' : '' }}"><span>Accessories</span></a>
                                    @if(!empty($HeaderAccessories) && $HeaderAccessories->isNotEmpty())
                                        <div class="belzzo-mega-menu">
                                            <div class="belzzo-mega-grid">
                                                <div class="belzzo-mega-cards">
                                                    @foreach ($HeaderAccessories as $acc)
                                                        <a href="{{ config('app.url') }}accessories/{{ $acc->slug }}" class="belzzo-mega-card">
                                                            <div class="belzzo-mega-card-media">
                                                                <img src="{{ config('app.url') }}resources/assets/upload/accessory_img/{{ $acc->accessory_img }}"
                                                                    alt="{{ $acc->accessory_nm }}">
                                                            </div>
                                                            <div class="belzzo-mega-card-body">
                                                                <h6 class="belzzo-mega-card-title">{{ $acc->accessory_nm }}</h6>
                                                            </div>
                                                        </a>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </li>
                                <li>
                                    <a href="{{ config('app.url') }}blog" class="belzzo-nav-link"><span>Blog</span></a>
                                </li>
                                <li class="d-lg-none">
                                    @if ($IsLogin == 1)
                                        <a href="{{ config('app.url') }}dashboard/home" class="belzzo-nav-link"><span>My Order</span></a>
                                    @else
                                        <a href="{{ config('app.url') }}login" class="belzzo-nav-link"><span>Login</span></a>
                                    @endif
                                </li>
                            </ul>
                            <div class="dz-social-icon">
                                <ul>
                                    <li>
                                        <a class="fab fa-facebook-f" target="_blank" rel="noopener"
                                           href="{{ $SettingData->facebook_link ?: 'javascript:void(0);' }}"
                                           aria-label="Facebook"></a>
                                    </li>
                                    <li>
                                        <a class="fab fa-twitter" target="_blank" rel="noopener"
                                           href="{{ $SettingData->twitter_link ?: 'javascript:void(0);' }}"
                                           aria-label="Twitter"></a>
                                    </li>
                                    <li>
                                        <a class="fab fa-linkedin-in" target="_blank" rel="noopener"
                                           href="{{ $SettingData->linkedin_link ?: 'javascript:void(0);' }}"
                                           aria-label="LinkedIn"></a>
                                    </li>
                                    <li>
                                        <a class="fab fa-instagram" target="_blank" rel="noopener"
                                           href="{{ $SettingData->instagram_link ?: 'javascript:void(0);' }}"
                                           aria-label="Instagram"></a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Mobile nav backdrop overlay -->
                        <div id="mobileNavOverlay" class="belzzo-mobile-overlay" aria-hidden="true"></div>

                        <!-- EXTRA NAV -->
                        <div class="extra-nav active">
                            <div class="extra-cell">
                                <ul class="header-right">
                                    @if ($IsLogin == 1)
                                        <style>
                                            .nav-item.dropdown:hover .dropdown-menu {
                                                display: block;
                                                margin-top: 15px !important;
                                                left: -57px;
                                            }

                                            .nav-link {
                                                text-decoration: none !important;
                                                /* Removes underline */
                                            }

                                            .dropdown-toggle::after {
                                                display: none !important;
                                                /* Removes down caret icon */
                                            }
                                        </style>

                                        <li class="nav-item dropdown login-link d-flex align-items-center gap-2">
                                            <img src="{{ config('app.url') }}resources/assets/images/user.png"
                                                style="max-width: 40px;" alt="">

                                            <div class="dropdown">
                                                        <a style="border: none;" class="nav-link p-0 dropdown-toggle"
                                                            href="#" id="userDropdown" role="button"
                                                            data-bs-toggle="dropdown" aria-expanded="false"
                                                            style="line-height: 1; text-decoration: none;">
                                                            {{ $CheckUser->name }}
                                                        </a>

                                                        <!-- Inline header search placed at profile position (hidden by default) -->
                                                        <div class="header-search-input-wrap" id="headerSearchWrap" aria-hidden="true">
                                                            <input id="headerSearchInput" class="header-search-input" type="search" placeholder="Search products, styles..." autocomplete="off">
                                                            <button class="icon-btn search-close-btn" id="headerSearchClose" aria-label="Close search">
                                                                <span class="icon-wrap"><i class="fa fa-times"></i></span>
                                                            </button>

                                                            <div class="search-suggestions" id="headerSearchSuggestions" role="listbox" aria-label="Search suggestions"></div>
                                                        </div>

                                                        <ul class="dropdown-menu mt-1" aria-labelledby="userDropdown"
                                                            style="min-width: 180px;">
                                                    <li class="px-3 py-2 border-bottom">
                                                        <a style="border: none;"
                                                            class="dropdown-item d-flex align-items-center gap-2 p-0 text-dark"
                                                            href="{{ config('app.url') }}dashboard/home">
                                                            <i class="bx bx-grid-alt"></i>
                                                            <span style="font-size: 16px;"><i class="fa fa-shopping-bag"
                                                                    style="font-size: 14px;"></i>&nbsp;
                                                                My Order</span>
                                                        </a>
                                                    </li>
                                                    <li class="px-3 py-2">
                                                        <a style="border: none;"
                                                            class="dropdown-item d-flex align-items-center gap-2 p-0 text-dark"
                                                            href="{{ config('app.url') }}logout">
                                                            <i class="bx bx-log-out"></i>
                                                            <span style="font-size: 16px;"><i class="fa fa-sign-out"
                                                                    style="font-size: 14px;"></i>&nbsp; Logout</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                    @else
                                        <li class="nav-item login-link d-flex align-items-center" style="position:relative;">
                                            <a class="nav-link" href="{{ config('app.url') }}login">
                                                Login / Register
                                            </a>

                                            <!-- Inline search input for guests (hidden by default) -->
                                            <div class="header-search-input-wrap" id="headerSearchWrap" aria-hidden="true">
                                                <input id="headerSearchInput" class="header-search-input" type="search" placeholder="Search products, styles..." autocomplete="off">
                                                <button class="icon-btn search-close-btn" id="headerSearchClose" aria-label="Close search">
                                                    <span class="icon-wrap"><i class="fa fa-times"></i></span>
                                                </button>
                                                <div class="search-suggestions" id="headerSearchSuggestions" role="listbox" aria-label="Search suggestions"></div>
                                            </div>
                                        </li>
                                    @endif


                                      <!-- Header search button -->
                                    <li class="nav-item d-flex align-items-center">
                                        <button class="nav-link icon-btn search-btn" id="headerSearchBtn" aria-label="Open search">
                                            <span class="icon-wrap"><i class="fa fa-search" aria-hidden="true"></i></span>
                                        </button>
                                    </li>


                                    <li class="nav-item d-flex align-items-center">
                                        <a href="{{ config('app.url') }}wishlist" class="nav-link icon-btn wishlist-btn" aria-label="Wishlist">
                                            <span class="icon-wrap"><i class="fa fa-heart" aria-hidden="true"></i></span>
                                            <span class="badge-count badge-pink">{{ $WishlistCount ?? 0 }}</span>
                                        </a>
                                    </li>

                                  
                                    <li class="nav-item d-flex align-items-center">
                                        <a href="{{ config('app.url') }}cart" class="nav-link icon-btn cart-btn" aria-label="Cart">
                                            <span class="icon-wrap"><i class="fa fa-shopping-bag" aria-hidden="true"></i></span>
                                            <span class="badge-count badge-red">{{ $CartCount ?? 0 }}</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Main Header End -->

        </header>
        <!-- Header End -->

        {{-- ═══════════════════════════════════════
             MOBILE BOTTOM BAR — fixed at bottom, hidden on desktop
        ═══════════════════════════════════════ --}}
        <div class="belzzo-mbb d-lg-none" id="belzzoMobileBottomBar">
            <ul class="belzzo-mbb-list">
                {{-- Profile / Login --}}
                <li class="belzzo-mbb-item">
                    @if ($IsLogin == 1)
                        <div class="dropdown">
                            <a class="belzzo-mbb-link dropdown-toggle" href="#" id="mbbDrop"
                               data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa fa-user-circle belzzo-mbb-icon"></i>
                                <span class="belzzo-mbb-label">{{ Str::limit($CheckUser->name, 8) }}</span>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="mbbDrop"
                                style="bottom:100%;top:auto;min-width:180px;margin-bottom:8px;">
                                <li><a class="dropdown-item" href="{{ config('app.url') }}dashboard/home">
                                    <i class="fa fa-box me-2"></i>My Orders</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="{{ config('app.url') }}logout">
                                    <i class="fa fa-sign-out me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ config('app.url') }}login" class="belzzo-mbb-link">
                            <i class="fa fa-user-circle belzzo-mbb-icon"></i>
                            <span class="belzzo-mbb-label">Login</span>
                        </a>
                    @endif
                </li>
                {{-- Search --}}
                <li class="belzzo-mbb-item">
                    <button class="belzzo-mbb-link" id="mbbSearchBtn" aria-label="Search">
                        <i class="fa fa-search belzzo-mbb-icon"></i>
                        <span class="belzzo-mbb-label">Search</span>
                    </button>
                </li>
                {{-- Wishlist --}}
                <li class="belzzo-mbb-item">
                    <a href="{{ config('app.url') }}wishlist" class="belzzo-mbb-link wishlist-btn">
                        <span class="belzzo-mbb-icon-wrap">
                            <i class="fa fa-heart belzzo-mbb-icon"></i>
                            @if(($WishlistCount ?? 0) > 0)
                                <span class="belzzo-mbb-badge">{{ $WishlistCount }}</span>
                            @endif
                        </span>
                        <span class="belzzo-mbb-label">Wishlist</span>
                    </a>
                </li>
                {{-- Cart --}}
                <li class="belzzo-mbb-item">
                    <button class="belzzo-mbb-link cart-btn">
                        <span class="belzzo-mbb-icon-wrap">
                            <i class="fa fa-shopping-bag belzzo-mbb-icon"></i>
                            @if(($CartCount ?? 0) > 0)
                                <span class="belzzo-mbb-badge">{{ $CartCount }}</span>
                            @endif
                        </span>
                        <span class="belzzo-mbb-label">Cart</span>
                    </button>
                </li>
            </ul>
            {{-- Slide-up search bar --}}
            <div class="belzzo-mbb-searchbar" id="mbbSearchBar">
                <input id="mbbSearchInput" class="belzzo-mbb-search-input" type="search"
                       placeholder="Search products…" autocomplete="off">
                <button class="belzzo-mbb-search-close" id="mbbSearchClose" aria-label="Close">
                    <i class="fa fa-times"></i>
                </button>
                <div class="search-suggestions" id="mbbSuggestions" role="listbox"></div>
            </div>
        </div>

        <style>
            /* ═══════════════════════════════════════
               MOBILE BOTTOM BAR
            ═══════════════════════════════════════ */
            .belzzo-mbb {
                position: fixed;
                left: 0; right: 0; bottom: 0;
                z-index: 1040;
                background: rgba(255,255,255,0.98);
                backdrop-filter: blur(14px);
                -webkit-backdrop-filter: blur(14px);
                border-top: 1px solid rgba(31,41,55,0.09);
                box-shadow: 0 -4px 20px rgba(15,23,42,0.10);
                padding: 4px 8px calc(4px + env(safe-area-inset-bottom));
            }
            .belzzo-mbb-list {
                list-style: none;
                margin: 0; padding: 0;
                display: flex;
                justify-content: space-around;
                align-items: center;
            }
            .belzzo-mbb-item { flex: 1; text-align: center; }
            .belzzo-mbb-link {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 3px;
                background: none;
                border: none;
                padding: 7px 4px;
                color: #1e2a3a;
                text-decoration: none;
                cursor: pointer;
                border-radius: 12px;
                width: 100%;
                transition: color .18s, background .18s;
            }
            .belzzo-mbb-link:hover, .belzzo-mbb-link:active {
                color: #ff4f93;
                background: rgba(255,79,147,0.07);
            }
            .dropdown-toggle.belzzo-mbb-link::after { display: none !important; }
            .belzzo-mbb-icon { font-size: 21px; line-height: 1; }
            .belzzo-mbb-label {
                font-size: 10px;
                font-weight: 600;
                letter-spacing: 0.02em;
                line-height: 1;
                white-space: nowrap;
            }
            .belzzo-mbb-icon-wrap {
                position: relative;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            .belzzo-mbb-badge {
                position: absolute;
                top: -7px; right: -10px;
                min-width: 16px; height: 16px;
                padding: 0 3px;
                border-radius: 999px;
                background: linear-gradient(135deg,#ff7eb3,#ff758c);
                color: #fff;
                font-size: 10px;
                font-weight: 700;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 2px 8px rgba(255,117,140,.35);
            }
            /* Slide-up search bar */
            .belzzo-mbb-searchbar {
                display: none;
                align-items: center;
                gap: 8px;
                padding: 8px 4px 4px;
                position: relative;
            }
            /* Suggestions inside mobile bar open UPWARD */
            .belzzo-mbb-searchbar .search-suggestions {
                position: absolute;
                bottom: calc(100% + 6px);
                top: auto;
                left: 0;
                right: 0;
                width: auto;
                max-width: none;
                max-height: 50vh;
                z-index: 2000;
            }
            .belzzo-mbb-searchbar.show { display: flex; }
            .belzzo-mbb-search-input {
                flex: 1;
                height: 42px;
                padding: 0 14px;
                border: 1px solid rgba(31,41,55,.14);
                border-radius: 999px;
                font-size: 14px;
                outline: none;
                background: #f8f8f8;
            }
            .belzzo-mbb-search-input:focus {
                border-color: #ff4f93;
                background: #fff;
            }
            .belzzo-mbb-search-close {
                width: 38px; height: 38px;
                border-radius: 50%;
                border: none;
                background: #f0f0f0;
                font-size: 16px;
                color: #555;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }
        </style>

        <script>
        (function(){
            var btn   = document.getElementById('mbbSearchBtn');
            var bar   = document.getElementById('mbbSearchBar');
            var input = document.getElementById('mbbSearchInput');
            var close = document.getElementById('mbbSearchClose');
            var sugg  = document.getElementById('mbbSuggestions');
            var baseUrl = '{{ config("app.url") }}';
            var timer = null;

            if(btn && bar){
                btn.addEventListener('click', function(){
                    bar.classList.toggle('show');
                    if(bar.classList.contains('show') && input) setTimeout(function(){ input.focus(); }, 80);
                });
            }
            if(close && bar){ close.addEventListener('click', function(){ bar.classList.remove('show'); }); }

            function escHtml(t){ return t ? String(t).replace(/[&<>"']/g,function(s){return({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[s];}) : ''; }
            function clearSug(){ if(sugg){ sugg.innerHTML=''; sugg.classList.remove('show'); } }
            function renderSug(items){
                if(!sugg) return;
                sugg.innerHTML='';
                if(!items||!items.length){ sugg.classList.remove('show'); return; }
                items.forEach(function(it){
                    var a=document.createElement('a');
                    a.href=baseUrl+'product-details/'+(it.slug||'');
                    a.className='search-suggestion-item';
                    a.innerHTML='<img class="search-suggestion-thumb" src="'+baseUrl+'resources/assets/upload/product_thumbnail_img/'+escHtml(it.product_thumbnail_img)+'" onerror="this.src=\"'+baseUrl+'resources/assets/images/no-image.png\"">'
                        +'<div class="search-suggestion-meta"><div class="search-suggestion-title">'+escHtml(it.product_nm)+'</div></div>'
                        +'<div class="search-suggestion-price">'+(it.sell_price?'&#8377;'+parseFloat(it.sell_price).toFixed(2):'')+'</div>';
                    sugg.appendChild(a);
                });
                sugg.classList.add('show');
            }
            if(input){
                input.addEventListener('input', function(){
                    var v=this.value.trim();
                    clearTimeout(timer);
                    if(v.length<2){ clearSug(); return; }
                    timer=setTimeout(function(){
                        fetch(baseUrl+'search-suggestions?q='+encodeURIComponent(v))
                            .then(function(r){return r.json();})
                            .then(function(json){renderSug(json.data||[]);})
                            .catch(clearSug);
                    },220);
                });
            }
        })();
        </script>

        <style>
            /* ========================================
               🎨 PREMIUM CART DRAWER - MODERN UI
               ======================================== */
            
            /* Header icon buttons (Wishlist + Cart) */
            .header-right { display:flex; align-items:center; gap:14px; }

            .icon-btn {
                position: relative;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 42px;
                height: 42px;
                border-radius: 50%;
                background: rgba(0, 0, 0, 0.04);
                color: #1e2a3a;
                box-shadow: none;
                transition: transform .22s cubic-bezier(.2,.9,.2,1), box-shadow .22s ease, background .22s ease;
                border: 0;
                padding: 0;
                cursor: pointer;
            }

            .icon-btn:focus { outline: none; box-shadow: 0 0 0 2px rgba(0,0,0,0.08); }
            .icon-btn .icon-wrap { font-size: 18px; line-height:1; display:inline-block; transition: transform .18s ease, color .18s ease; color: #1e2a3a; }
            .icon-btn:hover { transform: translateY(-2px); background: rgba(0,0,0,0.08); }
            .icon-btn:active { transform: translateY(-1px) scale(.98); }

            .wishlist-btn:hover { background: rgba(255,107,138,0.1); }
            .wishlist-btn .fa { color: #1e2a3a; transition: color .18s ease, transform .18s ease; }
            .wishlist-btn:hover .fa { color: #ff6b8a; transform: scale(1.06); }

            .cart-btn:hover { background: rgba(255,117,140,0.1); }
            .cart-btn .fa { color: #1e2a3a; transition: color .18s ease, transform .18s ease; }
            .cart-btn:hover .fa { color: #ff758c; transform: scale(1.06); }

            .search-btn .fa { color: #1e2a3a; }
            .search-btn:hover .fa { color: #ff6b8a; }

            /* Login link */
            .login-link .nav-link { color: #1e2a3a !important; font-size: 0.88rem; font-weight: 600; letter-spacing: 0.04em; }

            .badge-count {
                position: absolute;
                top: -6px;
                right: -6px;
                width: 16px;
                height: 16px;
                padding: 0;
                border-radius: 50%;
                background: linear-gradient(135deg, #ff7eb3 0%, #ff758c 100%);
                color: #fff;
                font-size: 10px;
                font-weight: 700;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 4px 12px rgba(255, 117, 140, 0.4);
            }

            /* ========================================
               BACKDROP & DRAWER
               ======================================== */
            .mini-cart-backdrop { 
                position: fixed; 
                inset: 0; 
                background: rgba(17, 24, 39, 0.6); 
                backdrop-filter: blur(4px);
                opacity: 0; 
                visibility: hidden; 
                transition: opacity .32s ease, visibility .32s ease; 
                z-index: 1048; 
            }
            .mini-cart-backdrop.open { opacity: 1; visibility: visible; }

            /* ================================
               Header Search UI (inline at profile position)
               ================================ */
            .header-search-root { position: relative; }

            .search-btn { background: linear-gradient(180deg,#fff,#fff); }

            /* ensure login-link is a positioning context */
            .login-link { position: relative; }

            .header-search-input-wrap {
                position: absolute; /* positioned relative to .login-link */
                right: -8px; /* nudge so it aligns nicely with avatar/name */
                top: 50%;
                transform: translateY(-50%) translateX(6px);
                display: flex;
                gap: 8px;
                align-items: center;
                padding: 6px 10px;
                background: rgba(255,255,255,0.98);
                border-radius: 999px;
                box-shadow: 0 10px 28px rgba(2,6,23,0.10);
                border: 1px solid rgba(17,24,39,0.06);
                opacity: 0;
                visibility: hidden;
                transition: opacity .18s ease, transform .18s ease, visibility .18s ease;
                z-index: 1400;
                min-width: 220px;
                max-width: 44vw;
                backdrop-filter: blur(6px);
            }

            .header-search-input-wrap.show {
                opacity: 1;
                visibility: visible;
                transform: translateY(-50%) translateX(0);
            }

            /* Suggestions dropdown */
            .search-suggestions {
                position: absolute;
                top: calc(100% + 8px);
                right: 0;
                left: auto;
                width: 380px;
                max-width: 90vw;
                margin: 0;
                background: #fff;
                border-radius: 12px;
                box-shadow: 0 12px 30px rgba(2,6,23,0.12);
                border: 1px solid rgba(17,24,39,0.08);
                padding: 8px;
                max-height: 360px;
                overflow: auto;
                display: none;
                z-index: 1500;
            }

            .search-suggestions.show { display: block; }

            .search-suggestion-item {
                display: flex;
                gap: 10px;
                padding: 8px;
                align-items: center;
                border-radius: 8px;
                cursor: pointer;
                transition: background .12s ease;
            }
            .search-suggestion-item:hover { background: rgba(255,247,251,0.8); }

            .search-suggestion-item:focus,
            .search-suggestion-item.active { background: rgba(255,236,245,0.9); outline: none; }

            .search-suggestion-thumb { width: 48px; height: 48px; border-radius: 8px; object-fit: cover; }
            .search-suggestion-meta { flex: 1; }
            .search-suggestion-title { font-size: 14px; font-weight: 700; color: #111827; }
            .search-suggestion-sub { font-size: 12px; color: #6b7280; }
            .search-suggestion-price { font-weight: 800; color: #ff4f93; }

            .header-search-input {
                flex: 1 1 200px;
                min-width: 120px;
                padding: 8px 12px;
                border-radius: 999px;
                border: 0;
                background: transparent;
                font-size: 14px;
                color: #111827;
                outline: none;
            }

            .search-close-btn { width: 36px; height: 36px; }

            /* When search is open, hide avatar, the profile link text and the dropdown menu
               but keep the .dropdown wrapper so the inline search input (inside it) remains.
               We hide the link (.dropdown-toggle) and .dropdown-menu specifically. */
            .extra-nav.search-open .login-link > img {
                display: none !important;
            }

            .extra-nav.search-open .login-link > .dropdown > .nav-link,
            .extra-nav.search-open .login-link > .dropdown > .dropdown-menu {
                display: none !important;
            }

            /* Ensure the inline search input remains visible when toggled */
            .extra-nav.search-open .login-link .header-search-input-wrap {
                display: flex !important;
                opacity: 1 !important;
                visibility: visible !important;
                transform: translateY(-50%) translateX(0) !important;
            }

            /* Small screens: input should expand to avoid cramping */
            @media (max-width: 767.98px) {
                .header-search-input-wrap { position: absolute; right: 0; left: 0; margin: 0 auto; width: 92vw; max-width: none; }
            }

            /* Fix: hide profile dropdown by default on mobile, show only when .show is added */
            @media (max-width: 767.98px) {
                .extra-nav .login-link .dropdown-menu {
                    display: none !important;
                    opacity: 1;
                    visibility: hidden;
                }

                .extra-nav .login-link .dropdown.show > .dropdown-menu,
                .extra-nav .login-link .dropdown-menu.show {
                    display: block !important;
                    visibility: visible !important;
                }
            }
        </style>

        <script>
            (function(){
                const extraNav = document.querySelector('.extra-nav');
                const searchBtn = document.getElementById('headerSearchBtn');
                const searchWrap = document.getElementById('headerSearchWrap');
                const searchInput = document.getElementById('headerSearchInput');
                const searchClose = document.getElementById('headerSearchClose');

                if (!searchBtn || !searchWrap) return;

                function openSearch(){
                    extraNav && extraNav.classList.add('search-open');
                    searchWrap.classList.add('show');
                    setTimeout(()=> searchInput.focus(), 120);
                }

                function closeSearch(){
                    extraNav && extraNav.classList.remove('search-open');
                    searchWrap.classList.remove('show');
                    searchInput.blur();
                }

                searchBtn.addEventListener('click', function(e){
                    if (searchWrap.classList.contains('show')) { closeSearch(); }
                    else { openSearch(); }
                });

                searchClose && searchClose.addEventListener('click', closeSearch);

                // Close on Esc
                document.addEventListener('keydown', function(e){ if (e.key === 'Escape') closeSearch(); });

                // --- Search suggestions logic ---
                const suggestionsWrap = document.getElementById('headerSearchSuggestions');
                let debounceTimer = null;
                let activeIndex = -1;

                const baseUrl = '{{ config("app.url") }}';

                function clearSuggestions(){
                    if (suggestionsWrap) {
                        suggestionsWrap.innerHTML = '';
                        suggestionsWrap.classList.remove('show');
                    }
                    activeIndex = -1;
                }

                function renderSuggestions(items){
                    if (!suggestionsWrap) return;
                    suggestionsWrap.innerHTML = '';
                    if (!items || items.length === 0) { suggestionsWrap.classList.remove('show'); return; }
                    items.forEach((it, idx) => {
                        const item = document.createElement('a');
                        item.href = baseUrl + 'product-details/' + (it.slug || '');
                        item.className = 'search-suggestion-item';
                        item.setAttribute('role','option');
                        item.innerHTML = `
                            <img class="search-suggestion-thumb" src="${baseUrl}resources/assets/upload/product_thumbnail_img/${it.product_thumbnail_img || ''}" onerror="this.src='${baseUrl}resources/assets/images/no-image.png'">
                            <div class="search-suggestion-meta">
                                <div class="search-suggestion-title">${escapeHtml(it.product_nm)}</div>
                                <div class="search-suggestion-sub">${it.slug || ''}</div>
                            </div>
                            <div class="search-suggestion-price">${it.sell_price ? '₹' + Number(it.sell_price).toFixed(2) : ''}</div>
                        `;
                        item.addEventListener('click', () => { closeSearch(); });
                        suggestionsWrap.appendChild(item);
                    });
                    suggestionsWrap.classList.add('show');
                }

                function escapeHtml(text){
                    if (!text) return '';
                    return String(text).replace(/[&<>"']/g, function (s) {
                        return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[s];
                    });
                }

                function fetchSuggestions(query){
                    if (!query || query.length < 2) { clearSuggestions(); return; }
                    fetch(baseUrl + 'search-suggestions?q=' + encodeURIComponent(query))
                        .then(r => r.json())
                        .then(json => {
                            const data = json.data || [];
                            renderSuggestions(data);
                        }).catch(err => { console.error(err); clearSuggestions(); });
                }

                if (searchInput) {
                    searchInput.addEventListener('input', function(e){
                        const v = this.value.trim();
                        clearTimeout(debounceTimer);
                        debounceTimer = setTimeout(()=> fetchSuggestions(v), 220);
                    });

                    // Keyboard navigation
                    searchInput.addEventListener('keydown', function(e){
                        const items = suggestionsWrap ? Array.from(suggestionsWrap.querySelectorAll('.search-suggestion-item')) : [];
                        if (!items.length) return;
                        if (e.key === 'ArrowDown'){
                            e.preventDefault(); activeIndex = Math.min(activeIndex+1, items.length-1); items.forEach((el,i)=> el.classList.toggle('active', i===activeIndex)); items[activeIndex].focus();
                        } else if (e.key === 'ArrowUp'){
                            e.preventDefault(); activeIndex = Math.max(activeIndex-1, 0); items.forEach((el,i)=> el.classList.toggle('active', i===activeIndex)); items[activeIndex].focus();
                        } else if (e.key === 'Enter'){
                            if (activeIndex >=0 && items[activeIndex]){ e.preventDefault(); items[activeIndex].click(); }
                        }
                    });
                }

                // Close suggestions when clicking outside
                document.addEventListener('click', function(ev){
                    const path = ev.composedPath ? ev.composedPath() : (ev.path || []);
                    if (!path.includes(searchWrap) && !path.includes(searchBtn)){
                        clearSuggestions();
                    }
                });
                // --- End search suggestions logic ---
                
            })();
        </script>

        <style>
            /* Smooth color + scale: subtle and elegant */
            .belzzo-logo {
                transition: transform 4s cubic-bezier(.22,.86,.32,1), filter 4s cubic-bezier(.22,.86,.32,1), box-shadow 4s cubic-bezier(.22,.86,.32,1), opacity 4s ease;
                transform-origin: left center;
                will-change: transform, filter, box-shadow, opacity;
                backface-visibility: hidden;
                -webkit-font-smoothing: antialiased;
            }

            .belzzo-logo.logo-scrolled {
                transform: translateY(-3px) scale(.93);
                filter: saturate(1.06) brightness(1.03) drop-shadow(0 12px 30px rgba(255,94,150,0.12));
                /* box-shadow: 0 10px 28px rgba(255,94,150,0.06); */
                opacity: 1;
            }

            /* Subtle header shadow when scrolled */
            .belzzo-header.logo-scrolled {
                box-shadow: 0 10px 30px rgba(15,23,42,0.06);
                transition: box-shadow 4s cubic-bezier(.22,.86,.32,1), background-color 4s ease;
            }

            @media (max-width: 767.98px) {
                .belzzo-logo.logo-scrolled { transform: translateY(0) scale(.975); filter: saturate(1.03) brightness(1.01) drop-shadow(0 6px 14px rgba(255,94,150,0.08)); }
            }
        </style>

        <script>
            (function(){
                const logo = document.querySelector('.belzzo-logo');
                const header = document.querySelector('.belzzo-header');
                if (!logo || !header) return;

                let ticking = false;
                const THRESHOLD = 60; // px
                const HYSTERESIS = 16; // px to avoid flicker
                let active = false;

                function updateLogo() {
                    const y = window.scrollY || window.pageYOffset;
                    // Hysteresis: only toggle when crossing thresholds to avoid rapid on/off
                    if (!active && y > THRESHOLD) {
                        logo.classList.add('logo-scrolled');
                        header.classList.add('logo-scrolled');
                        active = true;
                    } else if (active && y < (THRESHOLD - HYSTERESIS)) {
                        logo.classList.remove('logo-scrolled');
                        header.classList.remove('logo-scrolled');
                        active = false;
                    }
                    ticking = false;
                }

                window.addEventListener('scroll', function() {
                    if (!ticking) {
                        window.requestAnimationFrame(updateLogo);
                        ticking = true;
                    }
                }, { passive: true });

                // Run once on load to set initial state
                updateLogo();
            })();
        </script>

        <style>
            #miniCartDrawer {
                position: fixed; 
                right: 0; 
                top: 0; 
                height: 100vh; 
                width: 420px; 
                max-width: 94vw;
                background: #fdfbfc;
                transform: translateX(100%); 
                transition: transform .42s cubic-bezier(.16,.84,.44,1); 
                z-index:1050;
                box-shadow: -20px 0 60px rgba(17, 24, 39, 0.2);
                display: flex; 
                flex-direction: column;
                overflow: hidden;
            }

            #miniCartDrawer.open { transform: translateX(0); }

            /* ========================================
               HEADER SECTION
               ======================================== */
            .belzzo-cart-header {
                padding: 24px 24px 20px;
                border-bottom: 1px solid rgba(17, 24, 39, 0.08);
                display: flex;
                align-items: center;
                justify-content: space-between;
                background: #fff;
                flex-shrink: 0;
            }

            .belzzo-cart-brand {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .belzzo-cart-icon-circle {
                width: 48px;
                height: 48px;
                border-radius: 50%;
                background: linear-gradient(135deg, #ffe8f3 0%, #ffd6e8 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 20px;
                color: #ff5b8e;
            }

            .belzzo-cart-title-wrap h3 {
                margin: 0;
                font-size: 18px;
                font-weight: 800;
                color: #1a1a1a;
                letter-spacing: 0.5px;
                line-height: 1.2;
            }

            .belzzo-cart-title-wrap p {
                margin: 2px 0 0;
                font-size: 11px;
                color: #ff7eb3;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 1px;
            }

            .belzzo-cart-close {
                width: 36px;
                height: 36px;
                border-radius: 50%;
                background: #f5f5f5;
                border: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #666;
                font-size: 20px;
                cursor: pointer;
                transition: all .22s ease;
            }

            .belzzo-cart-close:hover {
                background: #e8e8e8;
                color: #1a1a1a;
                transform: rotate(90deg);
            }

            /* ========================================
               BODY & SCROLLABLE AREA
               ======================================== */
            .belzzo-cart-body {
                padding: 20px 24px;
                flex: 1 1 auto;
                overflow-y: auto;
            }

            .belzzo-cart-body::-webkit-scrollbar { width: 6px; }
            .belzzo-cart-body::-webkit-scrollbar-track { background: transparent; }
            .belzzo-cart-body::-webkit-scrollbar-thumb { background: #e0e0e0; border-radius: 10px; }
            .belzzo-cart-body::-webkit-scrollbar-thumb:hover { background: #c8c8c8; }

            /* ========================================
               CART ITEMS
               ======================================== */
            .belzzo-cart-items {
                display: flex;
                flex-direction: column;
                gap: 16px;
            }

            .belzzo-cart-item {
                display: flex;
                gap: 14px;
                padding: 14px;
                background: #fff;
                border-radius: 18px;
                box-shadow: 0 2px 12px rgba(17, 24, 39, 0.06);
                transition: all .22s ease;
            }

            .belzzo-cart-item:hover {
                box-shadow: 0 4px 20px rgba(17, 24, 39, 0.1);
                transform: translateY(-2px);
            }

            .belzzo-item-image-wrap {
                flex-shrink: 0;
                width: 90px;
                height: 90px;
                border-radius: 14px;
                background: #f8f8f8;
                overflow: hidden;
                position: relative;
            }

            .belzzo-item-image {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .belzzo-item-details {
                flex: 1;
                min-width: 0;
                display: flex;
                flex-direction: column;
                gap: 6px;
            }

            .belzzo-item-header {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 8px;
            }

            .belzzo-item-name {
                margin: 0;
                font-size: 15px;
                font-weight: 700;
                color: #1a1a1a;
                line-height: 1.3;
            }

            .belzzo-item-remove {
                width: 24px;
                height: 24px;
                border-radius: 50%;
                background: #f5f5f5;
                border: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #999;
                font-size: 14px;
                cursor: pointer;
                transition: all .18s ease;
                flex-shrink: 0;
            }

            .belzzo-item-remove:hover {
                background: #1a1a1a;
                color: #fff;
            }

            .belzzo-item-variant {
                margin: 0;
                font-size: 12px;
                color: #888;
                line-height: 1.4;
            }

            .belzzo-item-meta-row {
                display: flex;
                align-items: center;
                gap: 8px;
                margin-top: 2px;
            }

            .belzzo-size-badge {
                display: inline-flex;
                align-items: center;
                padding: 3px 10px;
                border-radius: 12px;
                background: #f0f0f0;
                font-size: 11px;
                font-weight: 600;
                color: #555;
                text-transform: uppercase;
            }

            .belzzo-item-footer {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-top: 4px;
            }

            .belzzo-item-price {
                font-size: 16px;
                font-weight: 800;
                color: #1a1a1a;
            }

            .belzzo-qty-control {
                display: flex;
                align-items: center;
                gap: 10px;
                background: #f8f8f8;
                border-radius: 20px;
                padding: 4px 8px;
            }

            .belzzo-qty-btn {
                width: 24px;
                height: 24px;
                border-radius: 50%;
                background: #fff;
                border: 1px solid #e8e8e8;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #555;
                font-size: 14px;
                cursor: pointer;
                transition: all .18s ease;
            }

            .belzzo-qty-btn:hover {
                background: #1a1a1a;
                color: #fff;
                border-color: #1a1a1a;
            }

            .belzzo-qty-number {
                font-size: 13px;
                font-weight: 700;
                color: #1a1a1a;
                min-width: 20px;
                text-align: center;
            }

            /* ========================================
               MEMBERSHIP / OFFER SECTION
               ======================================== */
            .belzzo-membership-card {
                margin-top: 20px;
                padding: 16px;
                background: linear-gradient(135deg, #fff0f7 0%, #ffe8f3 100%);
                border-radius: 16px;
                border: 1px solid rgba(255, 126, 179, 0.15);
            }

            .belzzo-membership-title {
                margin: 0 0 4px;
                font-size: 11px;
                font-weight: 700;
                color: #ff5b8e;
                text-transform: uppercase;
                letter-spacing: 1.2px;
            }

            .belzzo-membership-text {
                margin: 0;
                font-size: 14px;
                font-weight: 600;
                color: #1a1a1a;
                line-height: 1.5;
            }

            .belzzo-membership-text strong {
                color: #ff5b8e;
            }

            /* ========================================
               COUPON SECTION
               ======================================== */
            .belzzo-coupon-wrap {
                margin-top: 18px;
                padding: 16px;
                background: #fff;
                border-radius: 16px;
                border: 1px solid #eee;
            }

            .belzzo-coupon-input-group {
                display: flex;
                gap: 8px;
            }

            .belzzo-coupon-input {
                flex: 1;
                height: 44px;
                padding: 0 16px;
                border: 1px solid #e0e0e0;
                border-radius: 12px;
                font-size: 14px;
                color: #1a1a1a;
                transition: all .22s ease;
            }

            .belzzo-coupon-input:focus {
                outline: none;
                border-color: #ff7eb3;
                box-shadow: 0 0 0 3px rgba(255, 126, 179, 0.1);
            }

            .belzzo-coupon-btn {
                height: 44px;
                padding: 0 20px;
                border-radius: 12px;
                background: #1a1a1a;
                color: #fff;
                border: 0;
                font-size: 13px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                cursor: pointer;
                transition: all .22s ease;
            }

            .belzzo-coupon-btn:hover {
                background: #2a2a2a;
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(26, 26, 26, 0.2);
            }

            .belzzo-coupon-error {
                margin-top: 8px;
                font-size: 12px;
                font-weight: 600;
                display: block;
            }

            /* ========================================
               PRICE SUMMARY
               ======================================== */
            .belzzo-summary {
                margin-top: 20px;
                padding: 18px;
                background: #fff;
                border-radius: 16px;
                border: 1px solid #eee;
            }

            .belzzo-summary-row {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 12px;
                font-size: 14px;
                color: #666;
            }

            .belzzo-summary-row:last-child {
                margin-bottom: 0;
            }

            .belzzo-summary-row span:last-child {
                font-weight: 700;
                color: #1a1a1a;
            }

            .belzzo-summary-shipping {
                font-size: 12px;
                color: #999;
                font-weight: 500;
            }

            .belzzo-summary-divider {
                height: 1px;
                background: #eee;
                margin: 14px 0;
            }

            .belzzo-summary-total {
                padding-top: 14px;
                border-top: 2px solid #eee;
                font-size: 18px;
                font-weight: 800;
            }

            .belzzo-save-badge {
                margin: 12px 0 0;
                padding: 10px 14px;
                background: #e8f9f7;
                border-radius: 10px;
                font-size: 12px;
                font-weight: 600;
                color: #0f766e;
                text-align: center;
            }

            /* ========================================
               FOOTER & CTA
               ======================================== */
            .belzzo-cart-footer {
                padding: 20px 24px;
                border-top: 1px solid rgba(17, 24, 39, 0.08);
                background: #fff;
                flex-shrink: 0;
            }

            .belzzo-checkout-btn {
                width: 100%;
                height: 54px;
                border-radius: 16px;
                background: linear-gradient(135deg, #ff7eb3 0%, #ff758c 100%);
                color: #fff;
                border: 0;
                font-size: 14px;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: 1.5px;
                cursor: pointer;
                transition: all .28s ease;
                box-shadow: 0 8px 24px rgba(255, 117, 140, 0.3);
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                text-decoration: none;
            }

            .belzzo-checkout-btn:hover {
                transform: translateY(-3px);
                box-shadow: 0 12px 32px rgba(255, 117, 140, 0.4);
                background: linear-gradient(135deg, #ff6aa3 0%, #ff657c 100%);
            }

            .belzzo-checkout-btn:active {
                transform: translateY(-1px);
            }

            .belzzo-checkout-arrow {
                font-size: 16px;
                transition: transform .22s ease;
            }

            .belzzo-checkout-btn:hover .belzzo-checkout-arrow {
                transform: translateX(4px);
            }

            .belzzo-empty-state {
                padding: 40px 20px;
                text-align: center;
            }

            .belzzo-empty-icon {
                width: 80px;
                height: 80px;
                margin: 0 auto 16px;
                border-radius: 50%;
                background: #f8f8f8;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 32px;
                color: #ccc;
            }

            .belzzo-empty-text {
                margin: 0 0 20px;
                font-size: 15px;
                color: #999;
                line-height: 1.6;
            }

            .belzzo-shop-btn {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 12px 28px;
                border-radius: 12px;
                background: #1a1a1a;
                color: #fff;
                text-decoration: none;
                font-size: 13px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 1px;
                transition: all .22s ease;
            }

            .belzzo-shop-btn:hover {
                background: #2a2a2a;
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(26, 26, 26, 0.2);
            }

            /* ========================================
               RESPONSIVE
               ======================================== */
            @media (max-width: 991.98px) {
                .header-right { gap: 10px; }
                .icon-btn { width: 40px; height: 40px; }
                .icon-btn .icon-wrap { font-size: 16px; }
                .badge-count { top: -5px; right: -5px; width: 14px; height: 14px; font-size: 9px; }
                #miniCartDrawer { width: 100%; max-width: 100vw; }
                .belzzo-cart-header { padding: 20px 20px 18px; }
                .belzzo-cart-body { padding: 18px 20px; }
                .belzzo-cart-footer { padding: 20px 20px 50px 20px; }
            }

            @media (max-width: 575.98px) {
                .belzzo-cart-icon-circle { width: 42px; height: 42px; font-size: 18px; }
                .belzzo-cart-title-wrap h3 { font-size: 16px; }
                .belzzo-item-image-wrap { width: 75px; height: 75px; }
                .belzzo-cart-item { padding: 12px; gap: 12px; }
                .belzzo-checkout-btn { height: 50px; font-size: 13px; }
            }
        </style>

        <!-- 🛍️ Premium Cart Drawer -->
        <div class="mini-cart-backdrop" id="miniCartBackdrop" aria-hidden="true"></div>
        <aside id="miniCartDrawer" aria-hidden="true" role="dialog" aria-labelledby="cartDrawerTitle">
            
            <!-- Header -->
            <div class="belzzo-cart-header">
                <div class="belzzo-cart-brand">
                    <div class="belzzo-cart-icon-circle">
                        <i class="fa fa-shopping-bag"></i>
                    </div>
                    <div class="belzzo-cart-title-wrap">
                        <h3 id="cartDrawerTitle">BAG</h3>
                        <p>{{ $MiniCartData->count() }} {{ $MiniCartData->count() === 1 ? 'ITEM' : 'ITEMS' }}</p>
                    </div>
                </div>
                <button type="button" class="belzzo-cart-close" aria-label="Close cart">
                    <i class="fa fa-times"></i>
                </button>
            </div>

            <!-- Body -->
            <div class="belzzo-cart-body">
                @if($MiniCartData->isNotEmpty())
                    <!-- Cart Items -->
                    <div class="belzzo-cart-items">
                        @foreach($MiniCartData as $miniRow)
                            @php
                                $isAccessory = !empty($miniRow->accessory_id);
                                if ($isAccessory) {
                                    $miniItemName  = $miniRow->accessory_nm;
                                    $miniItemUrl   = url('accessories/' . $miniRow->acc_slug);
                                    $miniItemImg   = config('app.url') . 'resources/assets/upload/accessory_img/' . $miniRow->accessory_img;
                                    $miniItemPrice = ($miniRow->acc_offer_price > 0 && $miniRow->acc_offer_price < $miniRow->acc_price)
                                        ? $miniRow->acc_offer_price
                                        : $miniRow->acc_price;
                                } else {
                                    $miniItemName  = $miniRow->product_nm;
                                    $miniItemUrl   = url('product-details/' . $miniRow->slug);
                                    $miniItemImg   = config('app.url') . 'resources/assets/upload/product_img/' . $miniRow->image_nm;
                                    $miniItemPrice = $miniRow->sell_price;
                                }
                            @endphp
                            <article class="belzzo-cart-item">
                                <a href="{{ $miniItemUrl }}" class="belzzo-item-image-wrap">
                                    <img class="belzzo-item-image" 
                                         src="{{ $miniItemImg }}" 
                                         alt="{{ $miniItemName }}"
                                         loading="lazy">
                                </a>
                                <div class="belzzo-item-details">
                                    <div class="belzzo-item-header">
                                        <h4 class="belzzo-item-name">{{ $miniItemName }}</h4>
                                        <button type="button" 
                                                class="belzzo-item-remove" 
                                                onclick="MiniCartRemoveProduct({{ $miniRow->cart_id }})" 
                                                aria-label="Remove {{ $miniItemName }}">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    </div>
                                    @if(!$isAccessory)
                                        <p class="belzzo-item-variant">{{ $miniRow->color_nm }}</p>
                                        <div class="belzzo-item-meta-row">
                                            <span class="belzzo-size-badge">SIZE {{ $miniRow->size }}</span>
                                        </div>
                                    @endif
                                    <div class="belzzo-item-footer">
                                        <span class="belzzo-item-price" id="miniItemPrice-{{ $miniRow->cart_id }}">₹{{ number_format($miniItemPrice * $miniRow->qty) }}</span>
                                        <div class="belzzo-qty-control">
                                            <button type="button" class="belzzo-qty-btn" onclick="updateMiniCartQty({{ $miniRow->cart_id }}, -1)" aria-label="Decrease quantity">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                            <span class="belzzo-qty-number" id="miniQty-{{ $miniRow->cart_id }}">{{ $miniRow->qty }}</span>
                                            <button type="button" class="belzzo-qty-btn" onclick="updateMiniCartQty({{ $miniRow->cart_id }}, 1)" aria-label="Increase quantity">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <!-- Membership Benefit -->
                    @php
                        $freeShippingThreshold = 2000; // ₹2000 for free shipping
                        $remainingAmount = $freeShippingThreshold - $MiniCartSubtotal;
                    @endphp
                    @if($remainingAmount > 0)
                        <div class="belzzo-membership-card">
                            {{-- <p class="belzzo-membership-title">Membership Benefit</p> --}}
                            <p class="belzzo-membership-text">
                                You're <strong>₹{{ number_format($remainingAmount) }}</strong> away from Free Shipping.
                            </p>
                        </div>
                    @else
                        <div class="belzzo-membership-card">
                            {{-- <p class="belzzo-membership-title">Membership Benefit</p> --}}
                            <p class="belzzo-membership-text">
                                🎉 <strong>Congratulations!</strong> You've unlocked Free Shipping.
                            </p>
                        </div>
                    @endif

                    <!-- Coupon Section -->
                    {{-- <div class="belzzo-coupon-wrap">
                        <div class="belzzo-coupon-input-group">
                            <input type="text" 
                                   id="MiniCartCouponCode" 
                                   name="MiniCartCouponCode" 
                                   class="belzzo-coupon-input" 
                                   placeholder="Coupon Code"
                                   autocomplete="off">
                            <button type="button" 
                                    id="MiniCartCouponApplyActionBtn" 
                                    class="belzzo-coupon-btn" 
                                    onclick="{{ $user_id ? 'ApplyMiniCartCoupon()' : 'loginAlertRedirect()' }}">
                                Apply
                            </button>
                        </div>
                        <small id="MiniCartCouponCodeError" class="belzzo-coupon-error"></small>
                    </div>--}}

                    <!-- Price Summary -->
                    <div class="belzzo-summary">
                        <input type="hidden" id="MiniCartSubtotal" value="{{ $MiniCartSubtotal }}">
                        
                        <div class="belzzo-summary-row">
                            <span>Subtotal</span>
                            <span id="MiniCartSubtotalDisplay">₹{{ number_format($MiniCartSubtotal, 2) }}</span>
                        </div>
                        
                        <div class="belzzo-summary-row">
                            <span>Shipping</span>
                            <span class="belzzo-summary-shipping">Calculated at checkout</span>
                        </div>
                        
                        <div class="belzzo-summary-row">
                            <span>Discount</span>
                            <span id="MiniCartDiscountPrice">₹0.00</span>
                        </div>
                        
                        <div class="belzzo-summary-divider"></div>
                        
                        <div class="belzzo-summary-row belzzo-summary-total">
                            <span>TOTAL</span>
                            <span id="MiniCartTotalPaymentAmount">₹{{ number_format($MiniCartSubtotal, 2) }}</span>
                        </div>

                        @if($MiniCartSavePrice > 0)
                            <div class="belzzo-save-badge">
                                💰 You will save ₹{{ number_format($MiniCartSavePrice, 2) }} on this order
                            </div>
                        @endif
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="belzzo-empty-state">
                        <div class="belzzo-empty-icon">
                            <i class="fa fa-shopping-bag"></i>
                        </div>
                        <p class="belzzo-empty-text">Your bag is empty.<br>Start adding your favorite items!</p>
                        <a href="{{ config('app.url') }}shop" class="belzzo-shop-btn">
                            Start Shopping
                            <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Footer -->
            @if($MiniCartData->isNotEmpty())
                <div class="belzzo-cart-footer">
                    <div id="MiniCartCheckoutButton">
                      <a href="{{ $user_id 
    ? url('checkout/' . rtrim(base64_encode(0), '=') . '/' . rtrim(base64_encode($WebsiteUserId), '='))
    : route('login') }}"
   class="belzzo-checkout-btn">
    Checkout Now
    <span class="belzzo-checkout-arrow">→</span>
</a>
                    </div>
                </div>
            @endif
        </aside>

        <script>
            // ========================================
            // 🎨 PREMIUM CART DRAWER INTERACTIONS
            // ========================================
            (function() {
                'use strict';

                // Open cart drawer
                function openMiniCart() {
                    const drawer = document.getElementById('miniCartDrawer');
                    const backdrop = document.getElementById('miniCartBackdrop');
                    
                    drawer.classList.add('open');
                    backdrop.classList.add('open');
                    drawer.setAttribute('aria-hidden', 'false');
                    backdrop.setAttribute('aria-hidden', 'false');
                    document.body.style.overflow = 'hidden';
                }

                // Close cart drawer
                function closeMiniCart() {
                    const drawer = document.getElementById('miniCartDrawer');
                    const backdrop = document.getElementById('miniCartBackdrop');
                    
                    drawer.classList.remove('open');
                    backdrop.classList.remove('open');
                    drawer.setAttribute('aria-hidden', 'true');
                    backdrop.setAttribute('aria-hidden', 'true');
                    document.body.style.overflow = '';
                }

                // Event delegation for cart interactions
                document.addEventListener('click', function(e) {
                    // Open cart button
                    if (e.target.closest('.cart-btn')) {
                        e.preventDefault();
                        openMiniCart();
                        return;
                    }

                    // Close cart button
                    if (e.target.closest('.belzzo-cart-close')) {
                        e.preventDefault();
                        closeMiniCart();
                        return;
                    }

                    // Backdrop click
                    if (e.target.matches('#miniCartBackdrop')) {
                        closeMiniCart();
                        return;
                    }
                });

                // Close on escape key
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && document.getElementById('miniCartDrawer').classList.contains('open')) {
                        closeMiniCart();
                    }
                });

                // Expose functions globally
                window.openMiniCart = openMiniCart;
                window.closeMiniCart = closeMiniCart;

                // If page loaded with ?open_bag=1 open the drawer and remove the param
                try {
                    const params = new URLSearchParams(window.location.search);
                    if (params.get('open_bag') === '1') {
                        openMiniCart();
                        // remove the param without reloading
                        params.delete('open_bag');
                        const base = window.location.origin + window.location.pathname;
                        const newSearch = params.toString();
                        const newUrl = base + (newSearch ? ('?' + newSearch) : '');
                        history.replaceState({}, document.title, newUrl);
                    }
                } catch (e) {
                    // ignore URL errors
                }
            })();

            // ========================================
            // Quantity Control for Mini Cart
            // ========================================
            function updateMiniCartQty(cartId, change) {
                try {
                    var qtyEl = document.getElementById('miniQty-' + cartId);
                    if (!qtyEl) return;

                    var currentQty = parseInt(qtyEl.innerText.trim()) || 0;
                    var newQty = currentQty + change;
                    // If user clicked '-' while qty is 1, remove the item from bag
                    if (change < 0 && currentQty <= 1) {
                        // reuse existing remove flow (shows confirmation)
                        MiniCartRemoveProduct(cartId);
                        return;
                    }

                    if (newQty < 1) return; // don't allow less than 1

                    LoaderShow();

                    $.ajaxSetup({
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                    });

                    $.post(base_url + 'add-to-cart-action', { flag: 'Add-More-Qty', cart_id: cartId, qty: newQty }, function(resp) {
                        LoaderHide();
                        if (!resp) { Swal.fire({ icon: 'error', title: 'Error!', text: 'No response from server', confirmButtonColor: '#ff5c9f' }); return; }

                        if (resp.status == 1) {
                            // Update quantity in UI
                            qtyEl.innerText = newQty;

                            // Update this item's total price if returned
                            if (resp.cart_item_total !== undefined) {
                                var priceEl = document.getElementById('miniItemPrice-' + cartId);
                                if (priceEl) priceEl.innerText = '₹' + parseFloat(resp.cart_item_total).toFixed(2);
                            }

                            // Update mini-cart subtotal
                            if (resp.mini_subtotal !== undefined) {
                                // hidden input
                                var subtotalField = document.getElementById('MiniCartSubtotal');
                                if (subtotalField) subtotalField.value = resp.mini_subtotal;
                                var displaySubtotal = document.querySelector('#miniCartDrawer .belzzo-order-summary .belzzo-order-summary-row span') || null;
                                // Update visible subtotal area
                                var subtotalDisplaySpan = document.querySelector('#miniCartDrawer .belzzo-order-summary .belzzo-order-summary-row span');
                                // We have dedicated places: the subtotal shown later; update the specific element
                                var subtotalEls = document.querySelectorAll('#miniCartDrawer .belzzo-order-summary .belzzo-order-summary-row span');
                                // simpler: update the specific element near top showing subtotal
                                var miniSubtotalSpan = document.getElementById('MiniCartSubtotalDisplay');
                                if (miniSubtotalSpan) miniSubtotalSpan.innerText = '₹' + parseFloat(resp.mini_subtotal).toFixed(2);

                                // Update displayed MiniCartSubtotal in drawer footer
                                var displayTotal = document.getElementById('MiniCartTotalPaymentAmount');
                                if (displayTotal && resp.payable_amount !== undefined) {
                                    displayTotal.innerHTML = '₹' + parseFloat(resp.payable_amount).toFixed(2);
                                } else if (displayTotal && resp.mini_subtotal !== undefined) {
                                    displayTotal.innerHTML = '₹' + parseFloat(resp.mini_subtotal).toFixed(2);
                                }

                                // Update discount display if present
                                if (resp.discount_amount !== undefined) {
                                    var discEl = document.getElementById('MiniCartDiscountPrice');
                                    if (discEl) discEl.innerHTML = '₹' + parseFloat(resp.discount_amount).toFixed(2);
                                }
                            }

                        } else {
                            Swal.fire({ icon: 'error', title: 'Oops!', text: resp.message || 'Failed to update quantity', confirmButtonColor: '#ff5c9f' });
                        }
                    }, 'json').fail(function() {
                        LoaderHide();
                        Swal.fire({ icon: 'error', title: 'Error!', text: 'Failed to update quantity. Please try again.', confirmButtonColor: '#ff5c9f' });
                    });
                } catch (e) {
                    console.error(e);
                }
            }

            // ========================================
            // Remove Product from Mini Cart (in-place)
            // Updates DOM and totals without closing the drawer
            // ========================================
            function MiniCartRemoveProduct(cartId) {
                // if (!confirm('Remove this item from your bag?')) return;

                // Try to read the item's current displayed price so we can update subtotal locally
                var priceEl = document.getElementById('miniItemPrice-' + cartId);
                var removedAmount = 0;
                if (priceEl) {
                    var txt = (priceEl.innerText || priceEl.textContent || '').toString();
                    removedAmount = parseFloat(txt.replace(/[^0-9.-]+/g, '')) || 0;
                }

                LoaderShow();

                $.ajaxSetup({
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                });

                $.ajax({
                    type: "POST",
                    url: base_url + 'add-to-cart-action',
                    data: { flag: 'Remove-Cart-Product', cart_id: cartId },
                    dataType: "json",
                    success: function(response) {
                        LoaderHide();
                        if (!response) { Swal.fire({ icon: 'error', title: 'Error!', text: 'No response from server', confirmButtonColor: '#ff5c9f' }); return; }

                        if (response.status == 1 || response.status === '1') {
                            try {
                                // Remove the cart item element from the drawer
                                var itemEl = null;
                                if (priceEl) itemEl = priceEl.closest('.belzzo-cart-item') || priceEl.closest('article.belzzo-cart-item');
                                if (!itemEl) {
                                    // fallback: find remove button for this cartId
                                    var btn = document.querySelector('#miniCartDrawer .belzzo-item-remove[onclick*="MiniCartRemoveProduct(' + cartId + ')"]');
                                    if (btn) itemEl = btn.closest('.belzzo-cart-item');
                                }
                                if (itemEl && itemEl.parentNode) itemEl.parentNode.removeChild(itemEl);
                            } catch (e) { console.error(e); }

                            // Update subtotal (hidden field) and visible subtotal / total
                            var subtotalField = document.getElementById('MiniCartSubtotal');
                            var currentSubtotal = 0;
                            if (subtotalField && subtotalField.value !== undefined) {
                                currentSubtotal = parseFloat(subtotalField.value) || 0;
                            } else {
                                var visibleSubtotal = document.getElementById('MiniCartSubtotalDisplay');
                                if (visibleSubtotal) currentSubtotal = parseFloat((visibleSubtotal.innerText || '').replace(/[^0-9.-]+/g, '')) || 0;
                            }

                            var newSubtotal = Math.max(0, (currentSubtotal - removedAmount));
                            if (subtotalField) subtotalField.value = newSubtotal;
                            var miniSubtotalSpan = document.getElementById('MiniCartSubtotalDisplay');
                            if (miniSubtotalSpan) miniSubtotalSpan.innerText = '₹' + newSubtotal.toFixed(2);
                            var totalEl = document.getElementById('MiniCartTotalPaymentAmount');
                            if (totalEl) totalEl.innerText = '₹' + newSubtotal.toFixed(2);

                            // Reset discount display (server will re-apply on next real calculation)
                            var discEl = document.getElementById('MiniCartDiscountPrice');
                            if (discEl) discEl.innerHTML = '₹0.00';

                            // Update header and mobile badges (reduce by 1)
                            var headerBadge = document.querySelector('.nav-link.icon-btn.cart-btn .badge-count');
                            if (headerBadge) {
                                var n = parseInt(headerBadge.innerText) || 0;
                                n = Math.max(0, n - 1);
                                if (n > 0) headerBadge.innerText = n; else headerBadge.parentNode && headerBadge.parentNode.removeChild(headerBadge);
                            }

                            var mbbBadges = document.querySelectorAll('.belzzo-mbb-badge');
                            mbbBadges.forEach(function(b) {
                                var n = parseInt(b.innerText) || 0;
                                n = Math.max(0, n - 1);
                                if (n > 0) b.innerText = n; else b.parentNode && b.parentNode.removeChild(b);
                            });

                            // Update drawer header count text
                            var headerCountP = document.querySelector('#miniCartDrawer .belzzo-cart-header p');
                            if (headerCountP) {
                                var t = headerCountP.innerText.trim().split(' ');
                                var count = parseInt(t[0]) || 0;
                                count = Math.max(0, count - 1);
                                headerCountP.innerText = count + ' ' + (count === 1 ? 'ITEM' : 'ITEMS');
                            }

                            // If no items remain, render the empty state and remove checkout footer
                            var remainingItems = document.querySelectorAll('#miniCartDrawer .belzzo-cart-item').length;
                            if (remainingItems === 0) {
                                var cartBody = document.querySelector('#miniCartDrawer .belzzo-cart-body');
                                if (cartBody) {
                                    cartBody.innerHTML = `
                                        <div class="belzzo-empty-state">
                                            <div class="belzzo-empty-icon"><i class="fa fa-shopping-bag"></i></div>
                                            <p class="belzzo-empty-text">Your bag is empty.<br>Start adding your favorite items!</p>
                                            <a href="${base_url}shop" class="belzzo-shop-btn">
                                                Start Shopping
                                                <i class="fa fa-arrow-right"></i>
                                            </a>
                                        </div>`;
                                }
                                var cartFooter = document.querySelector('#miniCartDrawer .belzzo-cart-footer');
                                if (cartFooter && cartFooter.parentNode) cartFooter.parentNode.removeChild(cartFooter);
                            }

                            return; // done
                        } else {
                            Swal.fire({ icon: 'error', title: 'Oops!', text: response.message || 'Failed to remove item', confirmButtonColor: '#ff5c9f' });
                        }
                    },
                    error: function() {
                        LoaderHide();
                        Swal.fire({ icon: 'error', title: 'Error!', text: 'An error occurred. Please try again.', confirmButtonColor: '#ff5c9f' });
                    }
                });
            }
        </script>
        <script>
            function ApplyMiniCartCoupon() {
                var couponCode = document.getElementById("MiniCartCouponCode");
                var subtotalField = document.getElementById("MiniCartSubtotal");
                var errorField = document.getElementById("MiniCartCouponCodeError");

                if (!couponCode || !subtotalField || !errorField) {
                    return;
                }

                couponCode.style.borderColor = "#E3E3E3";
                errorField.innerHTML = "";

                if (couponCode.value.trim().length < 1) {
                    couponCode.style.borderColor = "#FF0000";
                    errorField.style.color = "red";
                    errorField.innerHTML = "Please enter coupon code.";
                    return;
                }

                var data = {
                    'coupon_code': couponCode.value,
                    'user_id': document.getElementById("user_id") ? document.getElementById("user_id").value : "",
                    'sub_total': subtotalField.value,
                };

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: base_url + 'coupon-code-action',
                    data: data,
                    dataType: "json",
                    success: function(response) {
                        if (response.status == '1') {
                                    // store client-side so reload keeps value
                                    try { sessionStorage.setItem('coupon_code', couponCode.value); } catch (e) {}

                                    errorField.style.color = "green";
                                    errorField.innerHTML = response.message;

                                    document.getElementById("MiniCartDiscountPrice").innerHTML = "&#8377;" + parseFloat(response.discount_amount).toFixed(2);
                                    document.getElementById("MiniCartTotalPaymentAmount").innerHTML = "&#8377;" + parseFloat(response.payable_amount).toFixed(2);

                                    document.getElementById("MiniCartCheckoutButton").innerHTML = `
                                        <a href="${base_url}checkout/${btoa(response.coupon_code_id.toString())}/${btoa(response.user_id.toString())}" class="btn btn-primary w-100">
                                            View Cart & Checkout
                                        </a>`;

                                    document.getElementById("MiniCartCouponApplyActionBtn").outerHTML = `
                                        <button type="button" class="btn btn-light" id="MiniCartCouponApplyActionBtn" onclick="RemoveMiniCartCoupon()">Remove</button>`;
                                } else {
                                    errorField.style.color = "red";
                                    errorField.innerHTML = response.message;
                                }
                    }
                });
            }

            function RemoveMiniCartCoupon() {
                var subtotalField = document.getElementById("MiniCartSubtotal");
                if (!subtotalField) {
                    return;
                }
                // clear client UI
                document.getElementById("MiniCartCouponCode").value = "";
                document.getElementById("MiniCartCouponCodeError").innerHTML = "";
                document.getElementById("MiniCartDiscountPrice").innerHTML = "&#8377;0.00";
                document.getElementById("MiniCartTotalPaymentAmount").innerHTML = "&#8377;" + parseFloat(subtotalField.value).toFixed(2);
                document.getElementById("MiniCartCouponApplyActionBtn").outerHTML = `
                    <button type="button" class="btn btn-light" id="MiniCartCouponApplyActionBtn" onclick="ApplyMiniCartCoupon()">Apply</button>`;
                document.getElementById("MiniCartCheckoutButton").innerHTML = `<a href="{{ $user_id ? url('checkout/' . base64_encode(0) . '/' . base64_encode($WebsiteUserId)) : url('login') }}" class="btn btn-primary w-100">View Cart & Checkout</a>`;

                // clear client storage
                try { sessionStorage.removeItem('coupon_code'); } catch (e) {}

                // tell server to remove coupon from session so it persists until order placed
                $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
                $.post(base_url + 'remove-coupon-action', {}, function(resp) {
                    // optional: handle response
                }, 'json');
            }

            // MiniCartRemoveProduct is implemented earlier in the file (in-place update).
            // Duplicate definition removed to keep single consistent behavior.
        </script>

        @yield('content')

        <!-- Footer -->
        <footer class="site-footer style-1 belzzo-footer">
            <!-- Footer Top -->
            <div class="footer-top">
                <div class="container">
                    <div class="row g-4">
                        <!-- Brand + Newsletter -->
                        <div class="col-lg-5 col-md-12">
                            <div class="widget widget_about me-2 belzzo-footer-brand">
                                <div class="footer-logo logo-white">
                                    <a href="{{ config('app.url') }}"><img
                                            src="{{ config('app.url') }}resources/assets/upload/logo_img/{{ $SettingData->footer_logo }}"
                                            alt="Belzzo"></a>
                                </div>
                                <p class="belzzo-footer-newsletter-text">
                                    JOIN THE CLUB. GET THE LATEST DROPS AND PLAYGROUND NEWS DELIVERED TO YOUR INBOX.
                                </p>
                                <form class="dzSubscribe style-1 belzzo-footer-subscribe" action="#" method="post">
                                    <div class="dzSubscribeMsg"></div>
                                    <!--<div class="belzzo-footer-input-row">-->
                                    <!--    <input name="dzEmail" required type="email" class="belzzo-footer-email" placeholder="Email Address">-->
                                    <!--    <button name="submit" value="Submit" type="submit" class="belzzo-footer-join-btn">JOIN</button>-->
                                    <!--</div>-->
                                    <!-- Social icons moved below input -->
                                    <div class="belzzo-footer-social-icons" aria-label="Social links">
                                        <a href="javascript:void(0);">
                                            <b>Follow On Us :</b>
                                        </a>
                                        @if(!empty($SettingData->facebook_link))
                                            <a href="{{ $SettingData->facebook_link }}" target="_blank" rel="noopener" aria-label="Facebook">
                                                <img src="{{ config('app.url') }}resources/assets/facebook.png" alt="Facebook">
                                            </a>
                                        @endif

                                        @if(!empty($SettingData->linkedin_link))
                                            <a href="{{ $SettingData->linkedin_link }}" target="_blank" rel="noopener" aria-label="LinkedIn">
                                                <img src="{{ config('app.url') }}resources/assets/linkedin.png" alt="LinkedIn">
                                            </a>
                                        @endif

                                        @if(!empty($SettingData->instagram_link))
                                            <a href="{{ $SettingData->instagram_link }}" target="_blank" rel="noopener" aria-label="Instagram">
                                                <img src="{{ config('app.url') }}resources/assets/instagram.png" alt="Instagram">
                                            </a>
                                        @endif

                                        @if(!empty($SettingData->youtube_link))
                                            <a href="{{ $SettingData->youtube_link }}" target="_blank" rel="noopener" aria-label="YouTube">
                                                <i class="fab fa-youtube" style="font-size:20px;color:#ff0000"></i>
                                            </a>
                                        @endif
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Shop links -->
                        <div class="col-lg-2 col-md-4 col-6 offset-lg-1">
                            <div class="widget widget_services">
                                <h5 class="belzzo-footer-heading">Shop</h5>
                                <ul class="belzzo-footer-links">
                                    <li><a href="{{ config('app.url') }}shop?group=boys">Sneakers</a></li>
                                    <li><a href="{{ config('app.url') }}shop?group=girls">Sandals</a></li>
                                    <li><a href="{{ config('app.url') }}shop">New Arrivals</a></li>
                                    <li><a href="{{ config('app.url') }}about-us">Story</a></li>
                                </ul>
                            </div>
                        </div>

                        <!-- Company links -->
                        <div class="col-lg-2 col-md-4 col-6">
                            <div class="widget widget_services">
                                <h5 class="belzzo-footer-heading">Company</h5>
                                <ul class="belzzo-footer-links">
                                    <li><a href="{{ config('app.url') }}about-us">Our Story</a></li>
                                    <li><a href="{{ config('app.url') }}about-us">Materials</a></li>
                                    <li><a href="{{ config('app.url') }}impact">Impact</a></li>
                                    <li><a href="{{ config('app.url') }}contact-us">Contact</a></li>
                                </ul>
                            </div>
                        </div>

                        <!-- Support links -->
                        <div class="col-lg-2 col-md-4 col-6">
                            <div class="widget widget_services">
                                <h5 class="belzzo-footer-heading">Support</h5>
                                <ul class="belzzo-footer-links">
                                    <li><a href="{{ config('app.url') }}dashboard/orders">Track Order</a></li>
                                    {{-- <li><a href="{{ route('cancellation') }}">Returns & Exchanges</a></li>
                                    <li><a href="{{ route('shipping') }}">Shipping Policy</a></li> --}}
                                    <li><a href="{{ route('term') }}">Terms and Conditions</a></li>
                                    <!--<li><a href="{{ config('app.url') }}contact-us">FAQs</a></li>-->
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer Top End -->

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div class="container">
                    <div class="row fb-inner belzzo-footer-bottom-row align-items-center">
                        <div class="col-12">
                            <div class="belzzo-footer-bottom-inline">
                                <div class="belzzo-footer-left">
                                    <p class="copyright-text">&copy; <script>document.write(new Date().getFullYear());</script> BELZZO FROM THE HOUSE OF AURIXS GLOBAL LLP</p>
                                </div>

                                <div class="belzzo-footer-center">
                                    <!--<span class="belzzo-trust-label">100% Secure Payment:</span>-->
                                    <!--<div class="belzzo-trust-icons">-->
                                    <!--    <img src="https://cdn-icons-png.flaticon.com/512/196/196578.png" alt="Visa" class="belzzo-trust-icon">-->
                                    <!--    <img src="https://cdn-icons-png.flaticon.com/512/196/196561.png" alt="MasterCard" class="belzzo-trust-icon">-->
                                    <!--    <img src="https://cdn-icons-png.flaticon.com/512/196/196565.png" alt="Amex" class="belzzo-trust-icon">-->
                                    <!--    <img src="https://cdn-icons-png.flaticon.com/512/825/825454.png" alt="UPI" class="belzzo-trust-icon">-->
                                    <!--    <img src="https://cdn-icons-png.flaticon.com/512/5968/5968299.png" alt="Paytm" class="belzzo-trust-icon">-->
                                    <!--    <img src="https://cdn-icons-png.flaticon.com/512/6124/6124998.png" alt="COD" class="belzzo-trust-icon">-->
                                    <!--</div>-->
                                </div>

                                <div class="belzzo-footer-right">
                                    <span class="belzzo-trust-label">Shipping Partners:</span>
                                    <div class="belzzo-trust-icons">
                                        <img src="{{ config('app.url') }}resources/assets/images/one-delivery.png" alt="Delhivery" class="belzzo-trust-icon">
										<img src="{{ config('app.url') }}resources/assets/images/blue_dart.png" alt="Blue Dart" class="belzzo-trust-icon">
                                      
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer Bottom End -->

        </footer>
        <!-- Footer End -->

        <button class="scroltop" type="button"><i class="fas fa-arrow-up"></i></button>

        <!-- Quick Modal Start -->
        <div class="modal quick-view-modal fade" id="exampleModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="icon feather icon-x"></i>
                    </button>
                    <div class="modal-body">
                        <div class="row g-xl-4 g-3">
                            <div class="col-xl-6 col-md-6">
                                <div class="dz-product-detail mb-0">
                                    <div class="swiper-btn-center-lr">
                                        <div class="swiper quick-modal-swiper2">
                                            <div class="swiper-wrapper" id="lightgallery">
                                                <div class="swiper-slide">
                                                    <div class="dz-media DZoomImage">
                                                        <a class="mfp-link lg-item"
                                                            href="images/kid-footwear/footwear-1.jpeg"
                                                            data-src="images/kid-footwear/footwear-1.jpeg">
                                                            <i class="feather icon-maximize dz-maximize top-right"></i>
                                                        </a>
                                                        <img src="images/kid-footwear/footwear-1.jpeg" alt="image">
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="dz-media DZoomImage">
                                                        <a class="mfp-link lg-item"
                                                            href="images/kid-footwear/footwear-1.jpeg"
                                                            data-src="images/kid-footwear/footwear-1.jpeg">
                                                            <i class="feather icon-maximize dz-maximize top-right"></i>
                                                        </a>
                                                        <img src="images/kid-footwear/footwear-1.jpeg" alt="image">
                                                    </div>
                                                </div>
                                                <div class="swiper-slide">
                                                    <div class="dz-media DZoomImage">
                                                        <a class="mfp-link lg-item"
                                                            href="images/kid-footwear/footwear-1.jpeg"
                                                            data-src="images/kid-footwear/footwear-1.jpeg">
                                                            <i class="feather icon-maximize dz-maximize top-right"></i>
                                                        </a>
                                                        <img src="images/kid-footwear/footwear-1.jpeg" alt="image">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="swiper quick-modal-swiper thumb-swiper-lg thumb-sm swiper-vertical">
                                            <div class="swiper-wrapper">
                                                <div class="swiper-slide">
                                                    <img src="images/kid-footwear/footwear-1.jpeg" alt="image">
                                                </div>
                                                <div class="swiper-slide">
                                                    <img src="images/kid-footwear/footwear-1.jpeg" alt="image">
                                                </div>
                                                <div class="swiper-slide">
                                                    <img src="images/kid-footwear/footwear-1.jpeg" alt="image">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-md-6">
                                <div class="dz-product-detail style-2 ps-xl-3 ps-0 pt-2 mb-0">
                                    <div class="dz-content">
                                        <div class="dz-content-footer">
                                            <div class="dz-content-start">
                                                <span class="badge bg-secondary mb-2">SALE 20% Off</span>
                                                <h4 class="title mb-1"><a href="#">Tiny Treads Sneakers</a></h4>
                                                <div class="review-num">
                                                    <ul class="dz-rating me-2">
                                                        <li class="star-fill">
                                                            <i class="flaticon-star-1"></i>
                                                        </li>
                                                        <li class="star-fill">
                                                            <i class="flaticon-star-1"></i>
                                                        </li>
                                                        <li class="star-fill">
                                                            <i class="flaticon-star-1"></i>
                                                        </li>
                                                        <li>
                                                            <i class="flaticon-star-1"></i>
                                                        </li>
                                                        <li>
                                                            <i class="flaticon-star-1"></i>
                                                        </li>
                                                    </ul>
                                                    <span class="text-secondary me-2">4.7 Rating</span>
                                                    <a href="javascript:void(0);">(5 customer reviews)</a>
                                                </div>
                                            </div>
                                        </div>
                                        <p class="para-text">
                                            Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                                            Lorem Ipsum has.
                                        </p>
                                        <div class="meta-content m-b20 d-flex align-items-end">
                                            <div class="me-3">
                                                <span class="form-label">Price</span>
                                                <span class="price">₹ 1299.00 <del>₹ 1999.00</del></span>
                                            </div>
                                            <div class="btn-quantity light me-0">
                                                <label class="form-label">Quantity</label>
                                                <input type="text" value="1" name="demo_vertical2">
                                            </div>
                                        </div>
                                        <div class=" cart-btn">
                                            <a href="#" class="btn btn-secondary text-uppercase">Add To Cart</a>
                                            <a href="#" class="btn btn-md btn-outline-secondary btn-icon">
                                                <svg width="19" height="17" viewBox="0 0 19 17"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M9.24805 16.9986C8.99179 16.9986 8.74474 16.9058 8.5522 16.7371C7.82504 16.1013 7.12398 15.5038 6.50545 14.9767L6.50229 14.974C4.68886 13.4286 3.12289 12.094 2.03333 10.7794C0.815353 9.30968 0.248047 7.9162 0.248047 6.39391C0.248047 4.91487 0.755203 3.55037 1.67599 2.55157C2.60777 1.54097 3.88631 0.984375 5.27649 0.984375C6.31552 0.984375 7.26707 1.31287 8.10464 1.96065C8.52734 2.28763 8.91049 2.68781 9.24805 3.15459C9.58574 2.68781 9.96875 2.28763 10.3916 1.96065C11.2292 1.31287 12.1807 0.984375 13.2197 0.984375C14.6098 0.984375 15.8885 1.54097 16.8202 2.55157C17.741 3.55037 18.248 4.91487 18.248 6.39391C18.248 7.9162 17.6809 9.30968 16.4629 10.7792C15.3733 12.094 13.8075 13.4285 11.9944 14.9737C11.3747 15.5016 10.6726 16.1001 9.94376 16.7374C9.75136 16.9058 9.50417 16.9986 9.24805 16.9986ZM5.27649 2.03879C4.18431 2.03879 3.18098 2.47467 2.45108 3.26624C1.71033 4.06975 1.30232 5.18047 1.30232 6.39391C1.30232 7.67422 1.77817 8.81927 2.84508 10.1066C3.87628 11.3509 5.41011 12.658 7.18605 14.1715L7.18935 14.1743C7.81021 14.7034 8.51402 15.3033 9.24654 15.9438C9.98344 15.302 10.6884 14.7012 11.3105 14.1713C13.0863 12.6578 14.6199 11.3509 15.6512 10.1066C16.7179 8.81927 17.1938 7.67422 17.1938 6.39391C17.1938 5.18047 16.7858 4.06975 16.045 3.26624C15.3152 2.47467 14.3118 2.03879 13.2197 2.03879C12.4197 2.03879 11.6851 2.29312 11.0365 2.79465C10.4585 3.24179 10.0558 3.80704 9.81975 4.20255C9.69835 4.40593 9.48466 4.52733 9.24805 4.52733C9.01143 4.52733 8.79774 4.40593 8.67635 4.20255C8.44041 3.80704 8.03777 3.24179 7.45961 2.79465C6.811 2.29312 6.07643 2.03879 5.27649 2.03879Z"
                                                        fill="black"></path>
                                                </svg> Add To Wishlist
                                            </a>
                                        </div>
                                        <div class="dz-info mb-0">
                                            <!-- <ul>
                                        <li><strong>SKU:</strong></li>
                                        <li>PRT584E63A</li>
                                    </ul> -->
                                            <ul>
                                                <li><strong>Category:</strong></li>
                                                <li><a href="#">Dresses,</a></li>
                                                <li><a href="#">Jeans,</a></li>
                                                <li><a href="#">Swimwear,</a></li>
                                                <li><a href="#">Summer,</a></li>
                                                <li><a href="#">Clothing</a></li>
                                            </ul>
                                            <ul>
                                                <li><strong>Tags:</strong></li>
                                                <li><a href="#">Casual</a></li>
                                                <li><a href="#">Athletic,</a></li>
                                                <li><a href="#">Workwear,</a></li>
                                                <li><a href="#">Accessories</a></li>
                                            </ul>
                                            <div class="dz-social-icon">
                                                <ul>
                                                    <li>
                                                        <a target="_blank" class="text-dark"
                                                            href="https://www.facebook.com/dexignzone">
                                                            <i class="fab fa-facebook-f"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a target="_blank" class="text-dark"
                                                            href="https://twitter.com/dexignzones">
                                                            <i class="fab fa-twitter"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a target="_blank" class="text-dark"
                                                            href="https://www.youtube.com/@dexignzone1723">
                                                            <i class="fa-brands fa-youtube"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a target="_blank" class="text-dark"
                                                            href="https://www.linkedin.com/showcase/3686700/admin/">
                                                            <i class="fa-brands fa-linkedin-in"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a target="_blank" class="text-dark"
                                                            href="https://www.instagram.com/dexignzone/">
                                                            <i class="fab fa-instagram"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <style>
            .modal-header a {
                padding: 8px 16px;
                border: 1px solid #007bff;
                border-radius: 4px;
                color: #007bff;
                text-decoration: none;
                font-weight: 500;
                transition: all 0.3s ease;
            }

            .modal-header a:hover {
                background-color: #007bff;
                color: white;
            }

            .modal-header a.active {
                background-color: #007bff !important;
                color: white !important;
            }

            .modal-header {
                display: flex;
                gap: 10px;
                align-items: center;
                border-bottom: none;
            }

            #measureSection {
                display: none;
            }

            #chartinCm {
                display: none;
            }

            /* Center header nav menu on larger screens */
            @media (min-width: 992px) {
                .header-nav .navbar-nav {
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    margin: 0 auto;
                    width: auto;
                }

                .header-nav .navbar-nav > li {
                    display: inline-flex;
                    align-items: center;
                }
            }

            /* Keep default stacked behavior for small screens */
            @media (max-width: 991.98px) {
                .header-nav .navbar-nav {
                    display: block;
                }
            }
        </style>


        <!-- Quick Modal Start -->
        <div class="modal quick-view-modal fade" id="CheckShoesSizeChart" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="icon feather icon-x"></i>
                    </button>
                    <div class="modal-header d-flex justify-content-start gap-3 border-0">
                        <a href="javascript:void(0);" class="btn btn-outline-primary active"
                            onclick="SizeGuide()">Size Guide</a>
                        <a href="javascript:void(0);" class="btn btn-outline-primary" onclick="MeasureSize()">How to
                            Measure</a>
                    </div>
                    <div class="modal-body p-5">
                        <div id="chartSection">
                            <div class="site-filters clearfix style-1 align-items-center wow fadeInUp ms-lg-auto"
                                data-wow-delay="0.4s" style="visibility: visible;">
                                <ul class="filters" data-bs-toggle="buttons">
                                    <li class="btn active">
                                        <input type="radio">
                                        <a href="javascript:void(0);" onclick="ViewLengthIn()">In</a>
                                    </li>
                                    <li data-filter=".Dresses" class="btn">
                                        <input type="radio">
                                        <a href="javascript:void(0);" onclick="ViewLengthCm()">Cm</a>
                                    </li>
                                </ul>
                            </div>
                            <div id="chartinIn">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Size</th>
                                            <th>Brand Size(EU)</th>
                                            <th>UK</th>
                                            <th>US</th>
                                            <th>EU</th>
                                            <th>Foot Length</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>1Y</label>
                                            </td>
                                            <td class="">20</td>
                                            <td class="">4</td>
                                            <td class="">5</td>
                                            <td class="">20</td>
                                            <td class="">4.84</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>6-9M</label>
                                            </td>
                                            <td class="">20</td>
                                            <td class="">4</td>
                                            <td class="">5</td>
                                            <td class="">20</td>
                                            <td class="">4.84</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>1Y</label>
                                            </td>
                                            <td class="">21</td>
                                            <td class="">4.5</td>
                                            <td class="">5.5</td>
                                            <td class="">21</td>
                                            <td class="">5.12</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>9-12M</label>
                                            </td>
                                            <td class="">21</td>
                                            <td class="">4.5</td>
                                            <td class="">5.5</td>
                                            <td class="">21</td>
                                            <td class="">5.12</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>1-
                                                    1.5Y</label></td>
                                            <td class="">22</td>
                                            <td class="">5.5</td>
                                            <td class="">6.5</td>
                                            <td class="">22</td>
                                            <td class="">5.39</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>12-18M</label>
                                            </td>
                                            <td class="">22</td>
                                            <td class="">5.5</td>
                                            <td class="">6.5</td>
                                            <td class="">22</td>
                                            <td class="">5.39</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>1.5-
                                                    2Y</label></td>
                                            <td class="">23</td>
                                            <td class="">6</td>
                                            <td class="">7</td>
                                            <td class="">23</td>
                                            <td class="">5.67</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>18-24M</label>
                                            </td>
                                            <td class="">23</td>
                                            <td class="">6</td>
                                            <td class="">7</td>
                                            <td class="">23</td>
                                            <td class="">5.67</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>2-
                                                    2.5Y</label></td>
                                            <td class="">24</td>
                                            <td class="">7</td>
                                            <td class="">8</td>
                                            <td class="">24</td>
                                            <td class="">5.91</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>2-2.5Y</label>
                                            </td>
                                            <td class="">24</td>
                                            <td class="">7</td>
                                            <td class="">8</td>
                                            <td class="">24</td>
                                            <td class="">5.91</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>2.5-3Y</label>
                                            </td>
                                            <td class="">25</td>
                                            <td class="">7.5</td>
                                            <td class="">8.5</td>
                                            <td class="">25</td>
                                            <td class="">6.14</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>2.5Y</label>
                                            </td>
                                            <td class="">25</td>
                                            <td class="">7.5</td>
                                            <td class="">8.5</td>
                                            <td class="">25</td>
                                            <td class="">6.14</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>3Y</label>
                                            </td>
                                            <td class="">26</td>
                                            <td class="">8.5</td>
                                            <td class="">9.5</td>
                                            <td class="">26</td>
                                            <td class="">6.42</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>3-
                                                    3.5Y</label></td>
                                            <td class="">27</td>
                                            <td class="">9.5</td>
                                            <td class="">10.5</td>
                                            <td class="">27</td>
                                            <td class="">6.69</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio selected-row "><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio "></span>3-3.5Y</label>
                                            </td>
                                            <td class="selected-row">27</td>
                                            <td class="selected-row">9.5</td>
                                            <td class="selected-row">10.5</td>
                                            <td class="selected-row">27</td>
                                            <td class="selected-row">6.69</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>3.5 -
                                                    4Y</label></td>
                                            <td class="">28</td>
                                            <td class="">10</td>
                                            <td class="">11</td>
                                            <td class="">28</td>
                                            <td class="">6.97</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  "><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio "></span>3.5-4Y</label>
                                            </td>
                                            <td class="">28</td>
                                            <td class="">10</td>
                                            <td class="">11</td>
                                            <td class="">28</td>
                                            <td class="">6.97</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio "></span>4-5Y</label>
                                            </td>
                                            <td class="">29</td>
                                            <td class="">11</td>
                                            <td class="">12</td>
                                            <td class="">29</td>
                                            <td class="">7.24</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>5-
                                                    5Y</label></td>
                                            <td class="">29</td>
                                            <td class="">11</td>
                                            <td class="">12</td>
                                            <td class="">29</td>
                                            <td class="">7.24</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>5-
                                                    5.5Y</label></td>
                                            <td class="">30</td>
                                            <td class="">11.5</td>
                                            <td class="">12.5</td>
                                            <td class="">30</td>
                                            <td class="">7.48</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  "><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio "></span>5-5.5Y</label>
                                            </td>
                                            <td class="">30</td>
                                            <td class="">11.5</td>
                                            <td class="">12.5</td>
                                            <td class="">30</td>
                                            <td class="">7.48</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>5.5 -
                                                    6Y</label></td>
                                            <td class="">31</td>
                                            <td class="">12.5</td>
                                            <td class="">13.5</td>
                                            <td class="">31</td>
                                            <td class="">7.76</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  "><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio "></span>5.5-6Y</label>
                                            </td>
                                            <td class="">31</td>
                                            <td class="">12.5</td>
                                            <td class="">13.5</td>
                                            <td class="">31</td>
                                            <td class="">7.76</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>6-7Y</label>
                                            </td>
                                            <td class="">32</td>
                                            <td class="">13</td>
                                            <td class="">1</td>
                                            <td class="">32</td>
                                            <td class="">8.03</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>6.5-
                                                    7Y</label></td>
                                            <td class="">32</td>
                                            <td class="">13</td>
                                            <td class="">1</td>
                                            <td class="">32</td>
                                            <td class="">8.03</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>7-8Y</label>
                                            </td>
                                            <td class="">33</td>
                                            <td class="">1</td>
                                            <td class="">2</td>
                                            <td class="">33</td>
                                            <td class="">8.27</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>7Y</label>
                                            </td>
                                            <td class="">33</td>
                                            <td class="">1</td>
                                            <td class="">2</td>
                                            <td class="">33</td>
                                            <td class="">8.27</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>7.5Y</label>
                                            </td>
                                            <td class="">34</td>
                                            <td class="">2</td>
                                            <td class="">3</td>
                                            <td class="">34</td>
                                            <td class="">8.54</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>8-8.5Y</label>
                                            </td>
                                            <td class="">34</td>
                                            <td class="">2</td>
                                            <td class="">3</td>
                                            <td class="">34</td>
                                            <td class="">8.54</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>8.5-9Y</label>
                                            </td>
                                            <td class="">35</td>
                                            <td class="">2.5</td>
                                            <td class="">3.5</td>
                                            <td class="">35</td>
                                            <td class="">8.78</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>8Y</label>
                                            </td>
                                            <td class="">35</td>
                                            <td class="">2.5</td>
                                            <td class="">3.5</td>
                                            <td class="">35</td>
                                            <td class="">8.78</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>9Y</label>
                                            </td>
                                            <td class="">36</td>
                                            <td class="">3.5</td>
                                            <td class="">4.5</td>
                                            <td class="">36</td>
                                            <td class="">9.06</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>9-10Y</label>
                                            </td>
                                            <td class="">37</td>
                                            <td class="">4</td>
                                            <td class="">5</td>
                                            <td class="">37</td>
                                            <td class="">9.29</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>11Y</label>
                                            </td>
                                            <td class="">38</td>
                                            <td class="">5</td>
                                            <td class="">6</td>
                                            <td class="">38</td>
                                            <td class="">9.57</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div id="chartinCm">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Size</th>
                                            <th>Brand Size(EU)</th>
                                            <th>UK</th>
                                            <th>US</th>
                                            <th>EU</th>
                                            <th>Foot Length</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>1Y</label>
                                            </td>
                                            <td class="">20</td>
                                            <td class="">4</td>
                                            <td class="">5</td>
                                            <td class="">20</td>
                                            <td class="">12.3</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>6-9M</label>
                                            </td>
                                            <td class="">20</td>
                                            <td class="">4</td>
                                            <td class="">5</td>
                                            <td class="">20</td>
                                            <td class="">12.3</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio disabled">
                                                <label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>1Y</label>
                                            </td>
                                            <td class="">21</td>
                                            <td class="">4.5</td>
                                            <td class="">5.5</td>
                                            <td class="">21</td>
                                            <td class="">13</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio disabled">
                                                <label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>9-12M</label>
                                            </td>
                                            <td class="">21</td>
                                            <td class="">4.5</td>
                                            <td class="">5.5</td>
                                            <td class="">21</td>
                                            <td class="">13</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio disabled">
                                                <label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>1-1.5Y</label>
                                            </td>
                                            <td class="">22</td>
                                            <td class="">5.5</td>
                                            <td class="">6.5</td>
                                            <td class="">22</td>
                                            <td class="">13.7</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio disabled">
                                                <label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>12-18M</label>
                                            </td>
                                            <td class="">22</td>
                                            <td class="">5.5</td>
                                            <td class="">6.5</td>
                                            <td class="">22</td>
                                            <td class="">13.7</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio disabled">
                                                <label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>1.5-2Y</label>
                                            </td>
                                            <td class="">23</td>
                                            <td class="">6</td>
                                            <td class="">7</td>
                                            <td class="">23</td>
                                            <td class="">14.4</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>18-24M</label>
                                            </td>
                                            <td class="">23</td>
                                            <td class="">6</td>
                                            <td class="">7</td>
                                            <td class="">23</td>
                                            <td class="">14.4</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>2-
                                                    2.5Y</label></td>
                                            <td class="">24</td>
                                            <td class="">7</td>
                                            <td class="">8</td>
                                            <td class="">24</td>
                                            <td class="">15</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>2-2.5Y</label>
                                            </td>
                                            <td class="">24</td>
                                            <td class="">7</td>
                                            <td class="">8</td>
                                            <td class="">24</td>
                                            <td class="">15</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>2.5-3Y</label>
                                            </td>
                                            <td class="">25</td>
                                            <td class="">7.5</td>
                                            <td class="">8.5</td>
                                            <td class="">25</td>
                                            <td class="">15.6</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>2.5Y</label>
                                            </td>
                                            <td class="">25</td>
                                            <td class="">7.5</td>
                                            <td class="">8.5</td>
                                            <td class="">25</td>
                                            <td class="">15.6</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>3Y</label>
                                            </td>
                                            <td class="">26</td>
                                            <td class="">8.5</td>
                                            <td class="">9.5</td>
                                            <td class="">26</td>
                                            <td class="">16.3</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>3-
                                                    3.5Y</label></td>
                                            <td class="">27</td>
                                            <td class="">9.5</td>
                                            <td class="">10.5</td>
                                            <td class="">27</td>
                                            <td class="">17</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  "><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio "></span>3-3.5Y</label>
                                            </td>
                                            <td class="">27</td>
                                            <td class="">9.5</td>
                                            <td class="">10.5</td>
                                            <td class="">27</td>
                                            <td class="">17</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>3.5 -
                                                    4Y</label></td>
                                            <td class="">28</td>
                                            <td class="">10</td>
                                            <td class="">11</td>
                                            <td class="">28</td>
                                            <td class="">17.7</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  "><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio "></span>3.5-4Y</label>
                                            </td>
                                            <td class="">28</td>
                                            <td class="">10</td>
                                            <td class="">11</td>
                                            <td class="">28</td>
                                            <td class="">17.7</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio "><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio "></span>4-5Y</label>
                                            </td>
                                            <td class="">29</td>
                                            <td class="">11</td>
                                            <td class="">12</td>
                                            <td class="">29</td>
                                            <td class="">18.4</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>5-
                                                    5Y</label></td>
                                            <td class="">29</td>
                                            <td class="">11</td>
                                            <td class="">12</td>
                                            <td class="">29</td>
                                            <td class="">18.4</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>5-
                                                    5.5Y</label></td>
                                            <td class="">30</td>
                                            <td class="">11.5</td>
                                            <td class="">12.5</td>
                                            <td class="">30</td>
                                            <td class="">19</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  "><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio "></span>5-5.5Y</label>
                                            </td>
                                            <td class="">30</td>
                                            <td class="">11.5</td>
                                            <td class="">12.5</td>
                                            <td class="">30</td>
                                            <td class="">19</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>5.5 -
                                                    6Y</label></td>
                                            <td class="">31</td>
                                            <td class="">12.5</td>
                                            <td class="">13.5</td>
                                            <td class="">31</td>
                                            <td class="">19.7</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  "><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio "></span>5.5-6Y</label>
                                            </td>
                                            <td class="">31</td>
                                            <td class="">12.5</td>
                                            <td class="">13.5</td>
                                            <td class="">31</td>
                                            <td class="">19.7</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>6-7Y</label>
                                            </td>
                                            <td class="">32</td>
                                            <td class="">13</td>
                                            <td class="">1</td>
                                            <td class="">32</td>
                                            <td class="">20.4</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>6.5-
                                                    7Y</label></td>
                                            <td class="">32</td>
                                            <td class="">13</td>
                                            <td class="">1</td>
                                            <td class="">32</td>
                                            <td class="">20.4</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>7-8Y</label>
                                            </td>
                                            <td class="">33</td>
                                            <td class="">1</td>
                                            <td class="">2</td>
                                            <td class="">33</td>
                                            <td class="">21</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>7Y</label>
                                            </td>
                                            <td class="">33</td>
                                            <td class="">1</td>
                                            <td class="">2</td>
                                            <td class="">33</td>
                                            <td class="">21</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>7.5Y</label>
                                            </td>
                                            <td class="">34</td>
                                            <td class="">2</td>
                                            <td class="">3</td>
                                            <td class="">34</td>
                                            <td class="">21.7</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>8-8.5Y</label>
                                            </td>
                                            <td class="">34</td>
                                            <td class="">2</td>
                                            <td class="">3</td>
                                            <td class="">34</td>
                                            <td class="">21.7</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>8.5-9Y</label>
                                            </td>
                                            <td class="">35</td>
                                            <td class="">2.5</td>
                                            <td class="">3.5</td>
                                            <td class="">35</td>
                                            <td class="">22.3</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>8Y</label>
                                            </td>
                                            <td class="">35</td>
                                            <td class="">2.5</td>
                                            <td class="">3.5</td>
                                            <td class="">35</td>
                                            <td class="">22.3</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>9Y</label>
                                            </td>
                                            <td class="">36</td>
                                            <td class="">3.5</td>
                                            <td class="">4.5</td>
                                            <td class="">36</td>
                                            <td class="">23</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>9-10Y</label>
                                            </td>
                                            <td class="">37</td>
                                            <td class="">4</td>
                                            <td class="">5</td>
                                            <td class="">37</td>
                                            <td class="">23.6</td>
                                        </tr>
                                        <tr>
                                            <td class="td-radio  disabled"><label class="custom-radio"><span
                                                        class="ic-Radio-Buton-Of default-radio disabled"></span>11Y</label>
                                            </td>
                                            <td class="">38</td>
                                            <td class="">5</td>
                                            <td class="">6</td>
                                            <td class="">38</td>
                                            <td class="">24.3</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div id="measureSection">
                            <img src="https://assets.ajio.com//sizeguide/Footwear.jpg" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
    <!-- JAVASCRIPT FILES ========================================= -->
    <script src="{{ config('app.url') }}resources/assets/js/jquery.min.js"></script>
    <!-- JQUERY MIN JS -->
    <script src="{{ config('app.url') }}resources/assets/vendor/wow/wow.min.js"></script>
    <!-- WOW JS -->
    <script src="{{ config('app.url') }}resources/assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <!-- BOOTSTRAP MIN JS -->
    <script src="{{ config('app.url') }}resources/assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
    <!-- BOOTSTRAP SELECT MIN JS -->
    <script src="{{ config('app.url') }}resources/assets/vendor/bootstrap-touchspin/bootstrap-touchspin.js"></script>
    <!-- BOOTSTRAP TOUCHSPIN JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <!-- SWIPER JS -->
    <script src="{{ config('app.url') }}resources/assets/vendor/magnific-popup/magnific-popup.js"></script>
    <!-- MAGNIFIC POPUP JS -->
    <script src="{{ config('app.url') }}resources/assets/vendor/imagesloaded/imagesloaded.js"></script>
    <!-- IMAGESLOADED-->
    <script src="{{ config('app.url') }}resources/assets/vendor/masonry/masonry-4.2.2.js"></script>
    <!-- MASONRY -->
    <script src="{{ config('app.url') }}resources/assets/vendor/masonry/isotope.pkgd.min.js"></script>
    <!-- ISOTOPE -->
    <script src="{{ config('app.url') }}resources/assets/vendor/countdown/jquery.countdown.js"></script>
    <!-- COUNTDOWN FUCTIONS  -->
    <script src="{{ config('app.url') }}resources/assets/vendor/wnumb/wNumb.js"></script>
    <!-- WNUMB -->
    <script src="{{ config('app.url') }}resources/assets/vendor/nouislider/nouislider.min.js"></script>
    <!-- NOUSLIDER MIN JS-->
    <script src="{{ config('app.url') }}resources/assets/vendor/slick/slick.min.js"></script>
    <!-- CAROUSEL MIN JS -->
    <script src="{{ config('app.url') }}resources/assets/vendor/lightgallery/dist/lightgallery.min.js"></script>
    <script src="{{ config('app.url') }}resources/assets/vendor/lightgallery/dist/plugins/thumbnail/lg-thumbnail.min.js">
    </script>
    <script src="{{ config('app.url') }}resources/assets/vendor/lightgallery/dist/plugins/zoom/lg-zoom.min.js"></script>
    <script src="{{ config('app.url') }}resources/assets/js/dz.carousel.js"></script>
    <!-- DZ CAROUSEL JS -->
    <script src="{{ config('app.url') }}resources/assets/js/dz.ajax.js"></script>
    <!-- AJAX -->
    <script src="{{ config('app.url') }}resources/assets/js/custom.min.js?id=1"></script>

    <script src="{{ config('app.url') }}resources/admin-assets/js/toastr.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>

    <!-- Razorpay -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <!-- CUSTOM JS -->


 


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const header = document.getElementById('belzzoHeader');
            const stickyBar = header ? header.querySelector('.belzzo-header-bar') : null;
            const logo = header ? header.querySelector('.belzzo-logo-flip-card') : null;
            const extraNav = header ? header.querySelector('.extra-nav') : null;

            if (!header || !stickyBar || !logo) {
                return;
            }

            let ticking = false;
            let hasPlayedScrollFlip = false;

            const syncHeaderOffset = function() {
                const mainBar = stickyBar.querySelector('.main-bar');
                const headerHeight = mainBar ? Math.ceil(mainBar.getBoundingClientRect().height) : 0;
                const barStyles = window.getComputedStyle(stickyBar);
                const barPaddingTop = parseFloat(barStyles.paddingTop) || 0;
                const barPaddingBottom = parseFloat(barStyles.paddingBottom) || 0;
                const headerOffset = headerHeight + barPaddingTop + barPaddingBottom + 16;
                const mobileNavHeight = window.innerWidth <= 767.98 && extraNav ? Math.ceil(extraNav.getBoundingClientRect().height) : 0;

                document.documentElement.style.setProperty('--belzzo-header-offset', `${headerOffset}px`);
                document.documentElement.style.setProperty('--belzzo-mobile-nav-height', `${mobileNavHeight}px`);
            };

            const syncHeaderState = function() {
                const scrollTop = window.scrollY;
                const isScrolled = scrollTop > 24;

                header.classList.toggle('is-scrolled', isScrolled);

                if (scrollTop > 80 && !hasPlayedScrollFlip) {
                    logo.classList.remove('logo-flip');
                    void logo.offsetWidth;
                    logo.classList.add('logo-flip');
                    hasPlayedScrollFlip = true;
                } else if (scrollTop < 40) {
                    hasPlayedScrollFlip = false;
                    logo.classList.remove('logo-flip');
                }

                syncHeaderOffset();
                ticking = false;
            };

            logo.addEventListener('animationend', function(event) {
                if (event.animationName === 'belzzoLogoScrollFlip') {
                    logo.classList.remove('logo-flip');
                }
            });

            const megaItems = Array.from(header.querySelectorAll('.belzzo-mega-item'));
            const megaTriggers = Array.from(header.querySelectorAll('.belzzo-mega-trigger'));

            const closeMegaItems = function() {
                megaItems.forEach(function(item) {
                    item.classList.remove('is-open');
                });
            };

            const enhanceMegaCards = function() {
                const actionBaseUrl = "{{ config('app.url') }}";
                const megaCards = header.querySelectorAll('.belzzo-mega-menu .belzzo-mega-card');

                megaCards.forEach(function(card) {
                    if (card.dataset.actionsReady === 'true') {
                        return;
                    }

                    const cardHref = card.getAttribute('href');
                    const media = card.querySelector('.belzzo-mega-card-media');
                    const body = card.querySelector('.belzzo-mega-card-body');
                    const title = body ? body.querySelector('.belzzo-mega-card-title') : null;
                    const price = body ? body.querySelector('.belzzo-mega-card-price') : null;

                    if (!cardHref || !media || !body || !title || !price) {
                        return;
                    }

                    const mediaLink = document.createElement('a');
                    mediaLink.href = cardHref;
                    mediaLink.className = 'belzzo-mega-card-link';
                    mediaLink.appendChild(media);

                    const titleLink = document.createElement('a');
                    titleLink.href = cardHref;
                    titleLink.className = 'belzzo-mega-card-link';
                    titleLink.appendChild(title);

                    price.textContent = price.textContent.replace('â‚¹', '₹');
                    body.prepend(titleLink);

                    const actionRow = document.createElement('div');
                    actionRow.className = 'belzzo-mega-card-actions';
                    // actionRow.innerHTML = `
                    //     <a href="${actionBaseUrl}wishlist" class="belzzo-mega-action-btn" aria-label="Add to wishlist">
                    //         <i class="iconly-Light-Heart2"></i>
                    //     </a>
                    //     <a href="${actionBaseUrl}cart" class="belzzo-mega-cart-btn" aria-label="Add to cart">
                    //         <i class="iconly-Broken-Buy"></i>
                    //         <span>Cart</span>
                    //     </a>
                    // `;

                    body.appendChild(actionRow);
                    card.innerHTML = '';
                    card.removeAttribute('href');
                    card.appendChild(mediaLink);
                    card.appendChild(body);
                    card.dataset.actionsReady = 'true';
                });
            };

            megaTriggers.forEach(function(trigger) {
                trigger.addEventListener('click', function(event) {
                    if (window.innerWidth > 767.98) {
                        return;
                    }
                    // On mobile, navigate to the link directly — no dropdown
                });
            });

            window.addEventListener('resize', function() {
                if (window.innerWidth > 767.98) {
                    closeMegaItems();
                }
            }, {
                passive: true
            });

            /* ── Mobile off-canvas menu toggle ── */
            (function() {
                var toggleBtn = document.getElementById('mobileNavToggle');
                var navPanel = document.getElementById('navbarNavDropdown');
                var overlay = document.getElementById('mobileNavOverlay');

                if (!toggleBtn || !navPanel || !overlay) { return; }

                var isMobile = function() { return window.innerWidth <= 991.98; };

                var openNav = function() {
                    if (!isMobile()) { return; }
                    navPanel.classList.add('open');
                    overlay.classList.add('open');
                    toggleBtn.classList.remove('collapsed');
                    toggleBtn.setAttribute('aria-expanded', 'true');
                    document.body.style.overflow = 'hidden';
                    document.body.style.touchAction = 'none';
                };

                var closeNav = function() {
                    navPanel.classList.remove('open');
                    overlay.classList.remove('open');
                    toggleBtn.classList.add('collapsed');
                    toggleBtn.setAttribute('aria-expanded', 'false');
                    document.body.style.overflow = '';
                    document.body.style.touchAction = '';
                };

                toggleBtn.addEventListener('click', function() {
                    if (navPanel.classList.contains('open')) {
                        closeNav();
                    } else {
                        openNav();
                    }
                });

                overlay.addEventListener('click', closeNav);

                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && navPanel.classList.contains('open')) {
                        closeNav();
                    }
                });

                /* Close on nav link click (inside sidebar) */
                navPanel.addEventListener('click', function(e) {
                    var link = e.target.closest('.belzzo-nav-link');
                    if (link && !link.classList.contains('belzzo-mega-trigger')) {
                        closeNav();
                    }
                });

                /* Swipe-right to close */
                var touchStartX = 0;
                var touchStartY = 0;
                navPanel.addEventListener('touchstart', function(e) {
                    touchStartX = e.changedTouches[0].screenX;
                    touchStartY = e.changedTouches[0].screenY;
                }, { passive: true });

                navPanel.addEventListener('touchend', function(e) {
                    var dx = e.changedTouches[0].screenX - touchStartX;
                    var dy = e.changedTouches[0].screenY - touchStartY;
                    if (dx > 80 && Math.abs(dy) < 60) {
                        closeNav();
                    }
                }, { passive: true });

                /* Close on resize crossing breakpoint */
                window.addEventListener('resize', function() {
                    if (!isMobile() && navPanel.classList.contains('open')) {
                        closeNav();
                    }
                }, { passive: true });
            })();

            enhanceMegaCards();
            syncHeaderState();

            window.addEventListener('scroll', function() {
                if (!ticking) {
                    window.requestAnimationFrame(syncHeaderState);
                    ticking = true;
                }
            }, {
                passive: true
            });

            window.addEventListener('resize', syncHeaderState, {
                passive: true
            });
        });
    </script>

    <script>
        let seconds = 60;
        let otpInterval;

        function startOtpTimer() {
            seconds = 60;
            $("#resendBtn").hide();
            $("#timer").show().text(seconds + "s");

            otpInterval = setInterval(function() {
                seconds--;
                $("#timer").text(seconds + "s");

                if (seconds <= 0) {
                    clearInterval(otpInterval);
                    $("#timer").hide();
                    $("#resendBtn").fadeIn();
                }
            }, 1000);
        }

       function resendOtp() {
        var user_id = $("#user_id").val();
        $.ajax({
            url: "{{ route('resend.otp') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                user_id: user_id
            },
            beforeSend: function () {
                $("#resendBtn").css("pointer-events", "none");
            },
            success: function (response) {
                if (response.status === 1) {
                    // Show OTP on screen
                    $("#otpText").text(response.otp);

                    // Restart timer
                    startOtpTimer();
                } else {
                    showToast(response.message, 'error');
                }
            },
            complete: function () {
                $("#resendBtn").css("pointer-events", "auto");
            },
            error: function () {
                showToast('Something went wrong. Please try again.', 'error');
            }
        });
    }
        // Start timer on page load
        $(document).ready(function() {
            startOtpTimer();
        });
    </script>
    <script>
        function AddToCart() {
            var product_id = document.getElementById("product_id").value;
            var product_sell_id = document.getElementById("product_sell_id").value;
            var size_id = document.getElementById("size_id").value;
            var color_id = document.getElementById("color_id").value;
            var qty_price = document.getElementById("qty_price").value;
            var total_qty_price = document.getElementById("total_qty_price").value;
            var cart_qty = document.getElementById("cart_qty").value;



            var data = {
                'product_id': product_id,
                'product_sell_id': product_sell_id,
                'size_id': size_id,
                'color_id': color_id,
                'qty_price': qty_price,
                'total_qty_price': total_qty_price,
                'cart_qty': cart_qty,
                'flag': "Add-To-Cart"
            }

            // Validation: ensure product_sell_id is present. If sizes exist on page require selection,
            // otherwise fallback to product_id for simple products.
            if (!product_sell_id || String(product_sell_id).trim() === '') {
                // if size selection controls exist, force user to pick a size
                if (document.querySelectorAll && document.querySelectorAll('.pd-size-chip').length > 0) {
                    Swal.fire({ icon: 'warning', title: 'Select a Size', text: 'Please select a size before adding to cart.', confirmButtonColor: '#ff5c9f' });
                    return;
                }

                // no size controls detected — fall back to using product_id as product_sell_id
                product_sell_id = product_id;
                data.product_sell_id = product_sell_id;
            }

            LoaderShow()


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + 'add-to-cart-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    LoaderHide()
                    if (response.status == '1') {
                        // alert(response.message);

                        // Open drawer immediately so user sees feedback
                        try {
                            if (typeof window.openMiniCart === 'function') {
                                window.openMiniCart();
                            }
                        } catch (e) {
                            console.error('openMiniCart error', e);
                        }

                        // Inject a temporary cart item into the drawer using values from the product page
                        try {
                            const container = document.querySelector('.belzzo-cart-items');
                            if (container) {
                                const tempId = 'temp-' + Date.now();
                                const productNameEl = document.querySelector('.pd-title');
                                const mainImg = document.getElementById('pdMainImage');
                                const colorTextEl = document.getElementById('pdSelectedColor');
                                const sizeActive = document.querySelector('.pd-size-chip.active strong');
                                const qtyEl = document.getElementById('cart_qty');
                                const priceEl = document.getElementById('pdSalePrice');

                                const name = productNameEl ? productNameEl.textContent.trim() : document.title;
                                const img = mainImg ? mainImg.src : '';
                                const color = colorTextEl ? colorTextEl.textContent.trim() : '';
                                const size = sizeActive ? sizeActive.textContent.trim() : '';
                                const qty = qtyEl ? qtyEl.value : '1';
                                const price = priceEl ? priceEl.textContent.trim() : '';

                                const article = document.createElement('article');
                                article.className = 'belzzo-cart-item';
                                article.id = tempId;
                                article.innerHTML = `
                                    <a href="#" class="belzzo-item-image-wrap">
                                        <img class="belzzo-item-image" src="${img}" alt="${name}" loading="lazy">
                                    </a>
                                    <div class="belzzo-item-details">
                                        <div class="belzzo-item-header">
                                            <h4 class="belzzo-item-name">${name}</h4>
                                            <button type="button" class="belzzo-item-remove" aria-label="Remove ${name}" onclick="this.closest('.belzzo-cart-item')?.remove()"><i class="fa fa-times"></i></button>
                                        </div>
                                        <p class="belzzo-item-variant">${color || ''}</p>
                                        <div class="belzzo-item-meta-row">
                                            <span class="belzzo-size-badge">${size ? 'SIZE ' + size : ''}</span>
                                        </div>
                                        <div class="belzzo-item-footer">
                                            <span class="belzzo-item-price">${price || ''}</span>
                                            <div class="belzzo-qty-control">
                                                <button type="button" class="belzzo-qty-btn"><i class="fa fa-minus"></i></button>
                                                <span class="belzzo-qty-number">${qty}</span>
                                                <button type="button" class="belzzo-qty-btn"><i class="fa fa-plus"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                `;

                                // prepend so newest item appears first
                                container.insertAdjacentElement('afterbegin', article);
                            }
                        } catch (e) {
                            console.error('failed to inject temp mini-cart item', e);
                        }

                        // Finally reload to ensure server-side cart is reflected (keeps open_bag param)
                        try {
                            const u = new URL(window.location.href);
                            u.searchParams.set('open_bag', '1');
                            setTimeout(function() { window.location.href = u.toString(); }, 100);
                            return;
                        } catch (e) {
                            // fallback: no-op
                        }
                    } else {
                        showToast(response.message, 'error');
                    }
                }
            });

        }

        function BuyNow() {
            var product_id = document.getElementById("product_id").value;
            var product_sell_id = document.getElementById("product_sell_id").value;
            var size_id = document.getElementById("size_id").value;
            var color_id = document.getElementById("color_id").value;
            var qty_price = document.getElementById("qty_price").value;
            var total_qty_price = document.getElementById("total_qty_price").value;
            var cart_qty = document.getElementById("cart_qty").value;

            var data = {
                'product_id': product_id,
                'product_sell_id': product_sell_id,
                'size_id': size_id,
                'color_id': color_id,
                'qty_price': qty_price,
                'total_qty_price': total_qty_price,
                'cart_qty': cart_qty,
                'flag': "Add-To-Cart"
            }

            if (!product_sell_id || String(product_sell_id).trim() === '') {
                if (document.querySelectorAll && document.querySelectorAll('.pd-size-chip').length > 0) {
                    Swal.fire({ icon: 'warning', title: 'Select a Size', text: 'Please select a size before buying.', confirmButtonColor: '#ff5c9f' });
                    return;
                }
                product_sell_id = product_id;
                data.product_sell_id = product_sell_id;
            }

            LoaderShow()
            $.ajaxSetup({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
            });
            $.ajax({
                type: "POST",
                url: base_url + 'add-to-cart-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    LoaderHide()
                    if (response.status == '1') {
                        window.location.href = base_url + 'checkout/MA/MA';
                    } else {
                        showToast(response.message, 'error');
                    }
                }
            });
        }
    </script>
    <script>
        $(document).ready(function() {
            // Find the checked radio button in the group
            let checkedRadio = $('input[name="ColorLabelProductInfo"]:checked');

            if (checkedRadio.length > 0) {
                let sizeId = checkedRadio.data('color');
                let productId = checkedRadio.data('product');

                // Call your function
                SelectProductColor(sizeId, productId);
            }

            // Optional: Bind onchange for all radios
            $('input[name="ColorLabelProductInfo"]').on('change', function() {
                let sizeId = $(this).data('color');
                let productId = $(this).data('product');

                SelectProductColor(sizeId, productId);
            });
        });




        function ViewLengthIn() {
            document.getElementById("chartinIn").style.display = "block";
            document.getElementById("chartinCm").style.display = "none";
        }

        function ViewLengthCm() {
            document.getElementById("chartinCm").style.display = "block";
            document.getElementById("chartinIn").style.display = "none";
        }

        function SizeGuide() {
            document.getElementById("chartSection").style.display = "block";
            document.getElementById("measureSection").style.display = "none";

            document.getElementById("btnSizeGuide").classList.add("active");
            document.getElementById("btnMeasureSize").classList.remove("active");
        }

        function MeasureSize() {
            document.getElementById("chartSection").style.display = "none";
            document.getElementById("measureSection").style.display = "block";

            document.getElementById("btnSizeGuide").classList.remove("active");
            document.getElementById("btnMeasureSize").classList.add("active");
        }


        // THE VALIDATION SCRIPT USE FOR ONLY ENTER NUMERIC VALUE IN AMOUNT.
        function isNumber(evt) {
            var iKeyCode = (evt.which) ? evt.which : evt.keyCode
            if (iKeyCode != 46 && iKeyCode > 31 && (iKeyCode < 48 || iKeyCode > 57)) {
                return false;
            } else {
                return true;
            }
        }

        // THE VALIDATION SCRIPT USE FOR ONLY ENTER LETTERS.
        function SpecialCharNotAllow(evt) {
            var iKeyCode = (evt.which) ? evt.which : evt.keyCode
            if (iKeyCode == 32) {
                return false;
            } else if ((iKeyCode > 64 && iKeyCode < 91) || (iKeyCode > 96 && iKeyCode < 123) || iKeyCode == 8 || iKeyCode ==
                32 || (iKeyCode >= 48 && iKeyCode <= 57)) {
                return true;
            } else {
                return false;
            }
        }
    </script>
    <script>
        function ToggleWishlist(product_id) {
            var data = {
                'product_id': product_id,
                'flag': "Toggle-Wishlist"
            }
            $.ajaxSetup({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
            });
            $.ajax({
                type: "POST",
                url: base_url + 'add-to-wishlist-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    if (response.status === 1 || response.status === 2) {
                        var isAdded = response.status === 1;
                        var selector = '[onclick*="ToggleWishlist(' + product_id + ')"]';
                        document.querySelectorAll(selector).forEach(function(btn) {
                            btn.classList.toggle('active', isAdded);
                            var icon = btn.querySelector('i');
                            if (icon) {
                                icon.className = isAdded ? 'fa fa-heart' : 'fa-regular fa-heart';
                            }
                        });
                        var badge = document.querySelector('.wishlist-btn .badge-count');
                        if (badge) {
                            var count = parseInt(badge.textContent) || 0;
                            badge.textContent = isAdded ? count + 1 : Math.max(0, count - 1);
                        }
                        if (response.message) {
                            showToast(response.message, isAdded ? 'success' : 'info');
                        }
                        var event = new CustomEvent('wishlist-toggle', { detail: { added: isAdded, productId: product_id } });
                        document.dispatchEvent(event);
                    } else {
                        showToast(response.message || 'Something went wrong', 'error');
                    }
                },
                error: function() {
                    showToast('Network error. Please try again.', 'error');
                }
            });
        }

        function AddToWishlist(product_id) {
            var data = {
                'product_id': product_id,
                'flag': "Add-To-Wishlist"
            }

            LoaderShow()

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + 'add-to-wishlist-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    LoaderHide()
                    if (response.status == '1') {
                        location.reload();
                    }else{
                        window.location.href = base_url + 'wishlist';
                    }
                }
            });
        }


        function RemoveWishList(wishlist_id) {
            var data = {
                'wishlist_id': wishlist_id,
                'flag': "Remove-Wishlist"
            }

            LoaderShow()


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + 'add-to-wishlist-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    LoaderHide()
                    if (response.status == '1') {
                        showToast(response.message, 'success');
                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    } else {
                        showToast(response.message, 'error');
                    }
                }
            });
        }

        function CartItemQty(id, cart_id) {
            let maxQty = parseInt(document.getElementById("productMaxQty" + id).value);
            let qty = document.getElementById("cartItemValue" + id);
            let currentQty = parseInt(qty.value);
            let minQty = 1; // You can change this to 0 if needed

            // Ensure currentQty is a number
            if (isNaN(currentQty)) {
                currentQty = minQty;
            }

            if (currentQty > maxQty) {
                qty.value = maxQty;
            } else if (currentQty < minQty) {
                qty.value = minQty;
            } else {
                qty.value = currentQty; // keep it if within range
            }


            var data = {
                'qty': qty.value,
                'cart_id': cart_id,
                'flag': "Add-More-Qty"
            }

            LoaderShow()


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + 'add-to-cart-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    LoaderHide()
                    if (response.status == '1') {
                        // alert(response.message);

                        location.reload();
                    } else {
                        showToast(response.message, 'error');
                    }
                }
            });

        }


        function RemoveCartProduct(cart_id) {

            var data = {
                'cart_id': cart_id,
                'flag': "Remove-Cart-Product"
            }

            LoaderShow()


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + 'add-to-cart-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    LoaderHide()
                    if (response.status == '1') {
                        showToast('Removed from cart successfully!', 'success');
                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    } else {
                        showToast(response.message, 'error');
                    }
                }
            });
        }


        $(document).ready(function() {
            let minQty = 0;
            let maxQty = 5;

            $('#cartValue').TouchSpin({
                min: minQty,
                max: maxQty,
                step: 1,
                buttondown_class: 'btn btn-light',
                buttonup_class: 'btn btn-light',
                boostat: 5,
                maxboostedstep: 1,
                postfix: ''
            });
            let SizeRedioBox = $('input[name="SizeRedio"]:checked');

            if (SizeRedioBox.length > 0) {
                let sizeId = SizeRedioBox.val();

                console.log(sizeId);

                $("#size_id").val(sizeId);

            }

        });

        $('#cartValue').on('change', function() {
            let val = parseInt($(this).val());
            let max = $("#CartMaxQty").val();
            let min = 0;
            // alert('dd');
            if (val > max) {
                Swal.fire({ icon: 'warning', title: 'Max Quantity', text: 'You reached to max available qty', confirmButtonColor: '#ff5c9f' });
                $(this).val(max);
            }
            if (val < min) $(this).val(min);


            let quantity = $(this).val();
            let color_id = $("#color_id").val();
            let product_id = $("#product_id").val();
            let size_id = $("#size_id").val();

            var qty_price = document.getElementById("qty_price").value;
            var TotalAmount = quantity * qty_price;

            document.getElementById("HtmlPriceTotal").innerHTML = "₹ " + TotalAmount.toFixed(2);
            document.getElementById("total_qty_price").value = TotalAmount.toFixed(2);
            document.getElementById("cart_qty").value = quantity;

        });


        $(document).ready(function() {
            


          



            $(document).on('click', '.pagination .page-link', function() {
                let page = $(this).data('page');
                if (page && page !== currentPage) {
                    FetchAllProduct(page);
                }
            });


            // 5. Bind input filters to trigger filtering
            // Corrected bindings:
            $('input[name="dzSearch"]').on('keyup', function() {
                fetchFilteredProducts(1); // Pass default page or current page
            });

            $('input[name="radioNoLabel"]').on('change', function() {
                fetchFilteredProducts(1);
            });

            $('input[name="ShoesSize"]').on('change', function() {
                fetchFilteredProducts(1);
            });
            $('input[name="shopSubCategory"]').on('change', function() {
                fetchFilteredProducts(1);
            });
            $('.soft-by').on('change', function() {
                fetchFilteredProducts(1);
            });


            $('.widget_categories .cat-item a').on('click', function(e) {
                e.preventDefault();
                $(this).toggleClass('active');
                fetchFilteredProducts(1);
            });

            // 6. Reset filters
            $('.btn.btn-sharp').on('click', function() {
                location.reload();
            });


        });

        $(document).ready(function() {
            // When a size button is clicked
            $('.size-button').on('click', function() {
                $('.size-button').removeClass('active');
                // Add 'active' class to clicked label
                $(this).addClass('active');
            });


            // Attach event using delegation for dynamically loaded elements
            $(document).on('click', '.size-button-p-info', function() {
                // Remove 'active' from all
                $('.size-button-p-info').removeClass('active');

                // Add 'active' to clicked label
                $(this).addClass('active');

                // Get the associated radio input ID from the label's "for" attribute
                let inputId = $(this).attr('for');

                // Get the value of the input
                let sizeValue = $('#' + inputId).val();

                // Set value to hidden field or use it elsewhere
                $('#size_id').val(sizeValue);


                var color_id = $("#color_id").val();
                var product_id = $("#product_id").val();


                var data = {
                    'size_id': sizeValue,
                    'color_id': color_id,
                    'product_id': product_id,
                    'flag': 'Find-Shoes-Size'
                }

                LoaderShow()

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: base_url + 'manage-product-action',
                    data: data,
                    dataType: "json",
                    success: function(response) {
                        LoaderHide()
                        if (response.status == '1') {
                            document.getElementById("product_sell_id").value = response.data
                                .product_sell_id;


                            document.getElementById("HtmlPriceTotal").innerHTML = "₹ " +
                                response.data.sell_price;
                        } else {
                            showToast(response.message, 'error');
                        }
                    }
                });
            });
        });


        if (Page_id == "Dashboard-Return-Request-Detail") {
            getUploadedImage();
        }


      
    </script>
    <script>
        

        function SubmitBillingData(typ) {
            const fields = {
                first_name: document.getElementById("FirstName"),
                last_name: document.getElementById("LastName"),
                phone_no: document.getElementById("PhoneNo"),
                email_address: document.getElementById("EmailAddress"),
                company_name: document.getElementById("CompanyName"),
                country_name: document.getElementById("CountryName"),
                state_name: document.getElementById("StateName"),
                city_name: document.getElementById("CityName"),
                street_address_1: document.getElementById("StreetAddress1"),
                street_address_2: document.getElementById("StreetAddress2"),
                pincode: document.getElementById("Pincode"),
            };

            // Reset previous errors and borders
            for (const key in fields) {
                const el = fields[key];
                el.style.borderColor = "#E3E3E3";
                const existingError = el.parentNode.querySelector(".error-text");
                if (existingError) existingError.remove();
            }

            // Regex patterns
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const phonePattern = /^[6-9]\d{9}$/; // Indian mobile number
            const pinPattern = /^[1-9][0-9]{5}$/; // Indian 6-digit pincode

            let valid = true;

            // Helper: Show inline error
            function showError(field, message) {
                const error = document.createElement("small");
                error.classList.add("error-text");
                error.style.color = "red";
                error.style.fontSize = "13px";
                error.innerText = message;
                field.style.borderColor = "#FF0000";
                field.parentNode.appendChild(error);
                valid = false;
            }

            // Validation rules
            if (fields.first_name.value.trim() === "") showError(fields.first_name, "Please enter your first name.");
            if (fields.last_name.value.trim() === "") showError(fields.last_name, "Please enter your last name.");
            if (fields.phone_no.value.trim() === "") {
                showError(fields.phone_no, "Please enter your phone number.");
            } else if (!phonePattern.test(fields.phone_no.value.trim())) {
                showError(fields.phone_no, "Please enter a valid 10-digit mobile number.");
            }
            if (fields.email_address.value.trim() === "") {
                showError(fields.email_address, "Please enter your email address.");
            } else if (!emailPattern.test(fields.email_address.value.trim())) {
                showError(fields.email_address, "Please enter a valid email address.");
            }
            if (fields.country_name.value.trim() === "") showError(fields.country_name, "Please select your country.");
            if (fields.state_name.value.trim() === "") showError(fields.state_name, "Please select your state.");
            if (fields.city_name.value.trim() === "") showError(fields.city_name, "Please select your city.");
            if (fields.street_address_1.value.trim() === "") showError(fields.street_address_1,
                "Please enter street address line 1.");
            if (fields.street_address_2.value.trim() === "") showError(fields.street_address_2,
                "Please enter street address line 2.");
            if (fields.pincode.value.trim() === "") {
                showError(fields.pincode, "Please enter pincode.");
            } else if (!pinPattern.test(fields.pincode.value.trim())) {
                showError(fields.pincode, "Please enter a valid 6-digit pincode.");
            }

            if (!valid) return false;

            // Proceed if valid
            var user_id = document.getElementById("user_id").value;
            var row_id = document.getElementById("row_id").value;
            var flag = document.getElementById("flag").value;

            var data = {
                'first_name': fields.first_name.value.trim(),
                'last_name': fields.last_name.value.trim(),
                'phone_no': fields.phone_no.value.trim(),
                'email_address': fields.email_address.value.trim(),
                'company_name': fields.company_name.value.trim(),
                'country_name': fields.country_name.value.trim(),
                'state_name': fields.state_name.value.trim(),
                'city_name': fields.city_name.value.trim(),
                'street_address_1': fields.street_address_1.value.trim(),
                'street_address_2': fields.street_address_2.value.trim(),
                'pincode': fields.pincode.value.trim(),
                'user_id': user_id,
                'address_type': typ,
                'row_id': row_id,
                'flag': flag
            };

            LoaderShow();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + 'billing-shipping-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    LoaderHide();
                    if (response.status == '1') {

                        showToast(response.message, 'success');
                        setTimeout(function() {
                            window.location.href = base_url + 'dashboard/address';
                        }, 1000);
                    } else {
                        // show API error under email field
                        showToast(response.message, 'error');
                    }
                }
            });
        }
    </script>
    <script>
        function compress(src, cmp_value, img_type, img_width, img_height) {
            img_type = 'image/webp';
            var r = document.createElement("canvas");
            //orignal image size
            //  (r.width = t.naturalWidth), (r.height = t.naturalHeight);
            (r.width = img_width), (r.height = img_height);
            //var o = (r.getContext("2d").drawImage(t, 0, 0), r.toDataURL(a, e / 100)),s = new Image();
            var o = (r.getContext("2d").drawImage(src, 0, 0, img_width, img_height), r.toDataURL(img_type, cmp_value /
                    100)),
                s = new Image();
            return (s.src = o), s;
        }

        function compress_org(src, cmp_value, img_type) {
            img_type = 'image/webp';
            var r = document.createElement("canvas");
            //orignal image size
            (r.width = src.naturalWidth), (r.height = src.naturalHeight);
            var o = (r.getContext("2d").drawImage(src, 0, 0), r.toDataURL(img_type, cmp_value / 100)),
                s = new Image();
            return (s.src = o), s;
        }
    </script>


<script>
      function LoaderShow() {
            document.getElementById("Loader").style.display = "block";
        }

        function LoaderHide() {
            document.getElementById("Loader").style.display = "none";
        }
</script>
    <script>
        function toggleAccordion(id) {
            const element = document.getElementById(id);
            element.classList.toggle('active');
        }

        function ViewOfferDetails(id) {
            $("#CouponCodeDetailSection" + id).toggle();
        }

        function ApplyCouponCode() {
            var coupon_code = document.getElementById("CouponCode");

            coupon_code.style.borderColor = "#E3E3E3"

            if (coupon_code.value.trim().length < 1) {
                Swal.fire({ icon: 'warning', title: 'Oops!', text: 'Please Enter Coupon Code!', confirmButtonColor: '#ff5c9f' });
                coupon_code.focus();
                coupon_code.style.borderColor = "#FF0000"
            } else {
                var sub_total = document.getElementById("Subtotal").value;
                var user_id = document.getElementById("user_id").value;

                var data = {
                    'coupon_code': coupon_code.value,
                    'user_id': user_id,
                    'sub_total': sub_total,
                }

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: base_url + 'coupon-code-action',
                    data: data,
                    dataType: "json",
                    success: function(response) {
                        if (response.status == '1') {
                            sessionStorage.setItem("coupon_code", coupon_code.value);


                            document.getElementById("CouponCodeError").innerHTML = response.message;
                            document.getElementById("CouponCodeError").style.color = "green";

                            document.getElementById("DiscountPrice").innerHTML = "₹ " + parseFloat(response
                                .discount_amount).toFixed(2);
                            document.getElementById("TotalPaymentAmount").innerHTML = "₹ " + parseFloat(response
                                .payable_amount).toFixed(2);

                            document.getElementById("PlaceOrderButton").innerHTML = `
    <a href="${base_url}checkout/${btoa(response.coupon_code_id.toString())}/${btoa(response.user_id.toString())}"
       class="btn btn-secondary w-100">
        PLACE ORDER
    </a>`;

                            document.getElementById("CouponApplyActionBtn").innerHTML = `<a href="javascript:void(0);"
                                                    onclick="RemoveCouponCode()"
                                                    class="btn coupon">
                                                    Remove
                                                </a>`;

                        } else {
                            document.getElementById("CouponCodeError").innerHTML = response.message;
                            document.getElementById("CouponCodeError").style.color = "red";
                        }
                    }
                });
            }
        }

        function RemoveCouponCode() {
            var Subtotal = document.getElementById("Subtotal").value;
            sessionStorage.removeItem("coupon_code"); // Clear it fully
            document.getElementById("CouponCode").value = "";
            document.getElementById("CouponCodeError").innerHTML = "";
            document.getElementById("DiscountPrice").innerHTML = "₹ 0.00";
            document.getElementById("TotalPaymentAmount").innerHTML = parseFloat(Subtotal).toFixed(2);
            document.getElementById("CouponApplyActionBtn").innerHTML = `
        <a href="javascript:void(0);" onclick="ApplyCouponCode()" class="btn coupon">
            Apply Coupon
        </a>`;
            document.getElementById("PlaceOrderButton").innerHTML = `<a href="{{ $user_id ? url('checkout/' . base64_encode(0) . '/' . base64_encode($WebsiteUserId)) : url('login') }}"
                                        class="btn btn-secondary w-100">
                                        PLACE ORDER
                                    </a>`; // Or reset it to default
        }

        function loginAlertRedirect() {
            Swal.fire({ icon: 'info', title: 'Login Required', text: 'Please login to apply coupon.', confirmButtonColor: '#ff5c9f' }).then(function() { window.location.href = "{{ url('login') }}"; });
        }

        // Auto-apply coupon from sessionStorage on load
        let Session_coupon_code = sessionStorage.getItem("coupon_code");

        if (Session_coupon_code && Session_coupon_code.trim().length > 0) {
            document.getElementById("CouponCode").value = Session_coupon_code;
            ApplyCouponCode();
        }

                // Also ensure mini-cart (bag) restores coupon UI from server session when available
                $.post(base_url + 'get-applied-coupon', {}, function(res) {
                    if (res && res.status == 1 && res.data) {
                        var data = res.data;
                        try { sessionStorage.setItem('coupon_code', data.coupon_code); } catch (e) {}

                        // If mini-cart elements exist, update them
                        if (document.getElementById('MiniCartCouponCode')) {
                            document.getElementById('MiniCartCouponCode').value = data.coupon_code;
                        }
                        if (document.getElementById('MiniCartDiscountPrice')) {
                            document.getElementById('MiniCartDiscountPrice').innerHTML = '&#8377;' + parseFloat(data.discount_amount).toFixed(2);
                        }
                        if (document.getElementById('MiniCartTotalPaymentAmount')) {
                            document.getElementById('MiniCartTotalPaymentAmount').innerHTML = '&#8377;' + parseFloat(data.payable_amount).toFixed(2);
                        }
                        if (document.getElementById('MiniCartCheckoutButton')) {
                            var uid = data.user_id || '{{ $WebsiteUserId ?? "" }}';
                            document.getElementById('MiniCartCheckoutButton').innerHTML = `<a href="${base_url}checkout/${btoa(data.coupon_code_id.toString())}/${btoa(uid.toString())}" class="btn btn-primary w-100">View Cart & Checkout</a>`;
                        }
                        if (document.getElementById('MiniCartCouponApplyActionBtn')) {
                            document.getElementById('MiniCartCouponApplyActionBtn').outerHTML = `<button type="button" class="btn btn-light" id="MiniCartCouponApplyActionBtn" onclick="RemoveMiniCartCoupon()">Remove</button>`;
                        }
                    }
                }, 'json');
    </script>

    <script>
        $('#loadMoreBtn').on('click', function() {
            let button = $(this);
            let offset = parseInt(button.attr('data-offset'));

            $.ajax({
                url: base_url + "load-more-products",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    offset: offset
                },
                success: function(response) {
                    if (response.status === 1 && response.html) {
                        $('#masonry').append(response.html);


                        // Update offset for next load
                        const newOffset = parseInt(button.attr('data-offset')) + 8;
                        button.attr('data-offset', newOffset);

                        // Hide button if no more products
                        if (!response.hasMore) {
                            button.hide();
                        }
                    } else {
                    showToast('No more products to load.', 'error');
                    }
                },
                error: function() {
                    showToast('Something went wrong.', 'error');
                }
            });
        });


           /* ────────────────────────────────────────────────────────
       showToast(message, type)   type: 'success' | 'error' | 'info'
    ──────────────────────────────────────────────────────── */
    function showToast(message, type) {
        type = type || 'success';
        var iconMap = { success: 'success', error: 'error', info: 'info', warning: 'warning' };
        Swal.fire({
            toast: true,
            position: 'bottom-end',
            icon: iconMap[type] || 'info',
            title: message,
            showConfirmButton: false,
            timer: 3200,
            timerProgressBar: true,
        });
    }


    </script>


<noscript>
    <img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=990860700406056&ev=PageView&noscript=1" />
</noscript>

@include('include.chatbot')
@stack('scripts')
</body>

</html>
