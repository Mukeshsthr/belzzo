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
    .dz-bnr-inr .container{
        height: 0px!important;
    }
</style>
    <div class="page-content bg-light">

        <div class="dz-bnr-inr bg-secondary overlay-black-light"
            style="background-image:url({{ config('app.url') }}resources/assets/about-us.png?id=2);">
            <div class="container">
                <div class="dz-bnr-inr-entry">
                    <h1>About us</h1>
                    <nav aria-label="breadcrumb" class="breadcrumb-row">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ config('app.url') }}"> Home</a></li>
                            <li class="breadcrumb-item">About us</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>

        <!--Our Mission Section-->
        <section class="content-inner" style="background-color: #FDFEFF;">
            <div class="container">
                <div class="row about-style2 align-items-xl-center align-items-start">
                                        <div class="col-lg-6 col-lg-5 col-sm-5 m-b30 sticky-top">
                        <div class="about-thumb">
                            @if(!empty($AboutUs->about_img))
                                <img src="{{ config('app.url') }}resources/assets/upload/about_img/{{ $AboutUs->about_img }}" alt="About Us">
                            @else
                                <img src="{{ config('app.url') }}resources/assets/images/kid-footwear/footwear-10.jpeg" alt="">
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-7 col-sm-7">
                        <div class="about-content">
                            <div class="section-head style-2 d-block">
                                <h3 class="title w-100">{{ $AboutUs->title ?? "At Belzzo, we don't just make shoes — we create companions for childhood adventures." }}</h3>
                                <p>{{ $AboutUs->description ?? "Founded with love and purpose, Belzzo is a children's footwear brand dedicated to delivering comfort, style, and reliability for growing feet." }}</p>
                            </div>
                            <div class="about-bx-detail">
                                <div class="about-bx-pic radius">
                                    @if(!empty($AboutUs->user_img))
                                        <img src="{{ config('app.url') }}resources/assets/upload/about_img/{{ $AboutUs->user_img }}" alt="{{ $AboutUs->user_name ?? '' }}">
                                    @else
                                        <img src="{{ config('app.url') }}resources/assets/images/testimonial/testimonial4.jpg" alt="">
                                    @endif
                                </div>
                                <div>
                                    <h6 class="name">{{ $AboutUs->user_name ?? 'Belzzo' }}</h6>
                                    <span class="position">{{ $AboutUs->designation ?? 'Ceo and founder' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

     
        

        <!-- Get In Touch -->
        <section class="get-in-touch">
            <div class="m-r100 m-md-r0 m-sm-r0">
                <h3 class="dz-title mb-lg-0 mb-3">Questions ?
                    <span>Our experts will help find the gear that’s right for you </span>
                </h3>
            </div>
            <a href="{{ config('app.url') }}contact-us" class="btn btn-light">Get In Touch</a>
        </section>
        <!-- Get In Touch End -->

    </div>

    <!-- Features Section -->
    @include('components.features-section')

@endsection

