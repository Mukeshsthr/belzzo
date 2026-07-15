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

@extends('./include/layout')
@section('content')
    <div class="page-content" style="background:#fdfeff!important;">
      

        
        

        @if (isset($BannerData) && $BannerData->count() > 0)
            <section class="belzzo-banner-showcase">
                <div id="belzzoBannerCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel"
                    data-bs-interval="4000" data-bs-pause="false" data-bs-wrap="true">
                    {{-- <div class="carousel-indicators">
                        @foreach ($BannerData as $Banner)
                            <button type="button" data-bs-target="#belzzoBannerCarousel"
                                data-bs-slide-to="{{ $loop->index }}" class="{{ $loop->first ? 'active' : '' }}"
                                @if ($loop->first) aria-current="true" @endif
                                aria-label="Slide {{ $loop->iteration }}"></button>
                        @endforeach
                    </div> --}}

                    <div class="carousel-inner">
                        @foreach ($BannerData as $Banner)
                            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                <img src="{{ config('app.url') }}resources/assets/upload/banner_img/{{ $Banner->img_nm }}"
                                    alt="Belzzo banner {{ $loop->iteration }}">
                            </div>
                        @endforeach
                    </div>

                    {{--    @if ($BannerData->count() > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#belzzoBannerCarousel"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#belzzoBannerCarousel"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    @endif --}}
                </div>
            </section>
        @endif

        <style>
        .belzzo-hero-sparkles {
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
        }

        .belzzo-hero-animated {
            position: relative;
            z-index: 10;
            width: 100%;
            pointer-events: none;
            animation: belzzoHeroFloat 4s ease-in-out infinite;
        }

        .belzzo-hero-animated h1 {
            margin: 0;
            font-size: 90px;
            font-weight: 900;
            color: #121828;
            line-height: 1;
            letter-spacing: -3px;
        }

        .belzzo-hero-animated h2 {
            margin: 0;
            font-size: 110px;
            font-weight: 900;
            color: #FF5094;
            font-style: italic;
            line-height: 1;
            letter-spacing: -4px;
            white-space: nowrap;
        }

        @keyframes belzzoHeroFloat {
            0% { transform: translateY(0); }
            50% { transform: translateY(-5%); }
            100% { transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .belzzo-hero{
                min-height: clamp(180px, 42vw, 520px);
            }
            .belzzo-hero-animated h1 {
                font-size: 33px!important;
                letter-spacing: -1px;
            }

            .belzzo-hero-animated h2 {
                font-size: 40px!important;
                letter-spacing: -2px;
                white-space: normal;
            }
        }
        </style>

        <section class="belzzo-hero">
            <canvas class="belzzo-hero-sparkles" id="belzzoHeroSparkles" aria-hidden="true"></canvas>
            <div class="container-fluid belzzo-hero-shell">
                <div class="belzzo-hero-copy belzzo-hero-animated">
                    <h1>{{ $heroBanner->animated_title ?? 'BIG STEPS FOR' }}</h1>
                    <h2>{{ $heroBanner->animated_subtitle ?? 'LITTLE DREAMERS' }}</h2>
                </div>
            </div>
        </section>

        <script>
        (function () {
            const section = document.querySelector('.belzzo-hero');
            const canvas = document.getElementById('belzzoHeroSparkles');
            if (!section || !canvas) return;

            const ctx = canvas.getContext('2d');
            const particles = [];
            const rainbow = [
                '#ff0000', '#ff7f00', '#ffff00', '#00ff00',
                '#00ffff', '#0000ff', '#8b00ff', '#ff5094'
            ];

            function resize() {
                canvas.width = section.offsetWidth;
                canvas.height = section.offsetHeight;
            }

            resize();
            window.addEventListener('resize', resize);

            section.addEventListener('mousemove', function (e) {
                const rect = section.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                for (let i = 0; i < 6; i++) {
                    particles.push({
                        x: x,
                        y: y,
                        size: Math.random() * 8 + 2,
                        color: rainbow[Math.floor(Math.random() * rainbow.length)],
                        vx: (Math.random() - 0.5) * 3,
                        vy: (Math.random() - 0.5) * 3,
                        life: 100
                    });
                }
            });

            function animate() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);

                for (let i = particles.length - 1; i >= 0; i--) {
                    const p = particles[i];
                    p.x += p.vx;
                    p.y += p.vy;
                    p.life--;

                    ctx.globalAlpha = p.life / 100;
                    ctx.fillStyle = p.color;
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
                    ctx.fill();

                    if (p.life <= 0) {
                        particles.splice(i, 1);
                    }
                }

                ctx.globalAlpha = 1;
                requestAnimationFrame(animate);
            }

            animate();
        })();
        </script>
        
        
         <section class="belzzo-service-strip">
            <div class="container-fluid">
                <div class="belzzo-service-grid">
                    @forelse($features as $feature)
                    <div class="belzzo-service-item">
                        @if($feature->image)
                       <img src="{{ asset('resources/assets/upload/features/' . $feature->image) }}" 
                                 alt="{{ $feature->title }}" 
                                 style="width: 32px; height: 32px; object-fit: cover;margin-bottom:15px;">
                        @endif
                        <h3 class="belzzo-service-title">{{ $feature->title }}</h3>
                        <p class="belzzo-service-text">
                            {{ $feature->description_line_1 }}
                        </p>
                    </div>
                    @empty
                    <!-- Default fallback content -->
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
                                <rect x="3" y="6" width="18" height="12" rx="2" />
                                <path d="M3 10h18" />
                                <path d="M7 14h4" />
                            </svg>
                        </span>
                        <h3 class="belzzo-service-title">100% Secured Payment</h3>
                        <p class="belzzo-service-text">Multiple payment options offered</p>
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
                    @endforelse
                </div>
            </div>
        </section>
        
        
        <section class="newest-drops-section">
            <div class="container-fluid">
                <div class="newest-drops-head">
                    <div class="newest-drops-title-wrap">
                        <h2 class="newest-drops-title">Newest Drops</h2>
                    </div>
                    <a href="{{ config('app.url') }}shop" class="newest-drops-viewall">View All</a>
                </div>

                <div class="newest-drops-grid">
                    @forelse($newestDropsProducts as $product)
                        <article class="newest-drop-card">
                            <a href="{{ config('app.url') }}product-details/{{ $product->slug }}" class="newest-drop-thumb">
                                @if($product->discount > 0)
                                    <span class="newest-drop-badge badge-pink">{{ $product->discount }}% OFF</span>
                                @endif
                                <img src="{{ config('app.url') }}resources/assets/upload/product_thumbnail_img/{{ $product->product_thumbnail_img }}"
                                    alt="{{ $product->product_nm }}" loading="lazy"
                                    onerror="this.src='https://via.placeholder.com/400x400/ebebec/666666?text=No+Image'">
                            </a>
                            <h3 class="newest-drop-name">{{ $product->product_nm }}</h3>
                            <p class="newest-drop-price">
                                @if($product->offer_price > 0 && $product->offer_price < $product->sell_price)
                                    <span style="text-decoration: line-through; color: #999;">₹{{ number_format($product->sell_price, 2) }}</span>
                                    ₹{{ number_format($product->offer_price, 2) }}
                                @else
                                    ₹{{ number_format($product->sell_price, 2) }}
                                @endif
                            </p>
                        </article>
                    @empty
                        <p class="text-muted">No products available in Newest Drops section.</p>
                    @endforelse
                </div>
            </div>
        </section>

     
  

        <section class="aeroflex-showcase">
            <div class="container-fluid">
                <div class="aeroflex-grid">
                    <div class="aeroflex-copy">
                        <h2 class="aeroflex-title">
                            {{ $heroBanner->title ?? 'Aero' }}
                            <em>{{ $heroBanner->title_highlight ?? 'Flex' }}</em>
                        </h2>
                        <p class="aeroflex-text">
                            {{ $heroBanner->description ?? 'Designed for energetic little feet with flexible comfort and lightweight support for school, sports, and everyday movement.' }}
                        </p>

                        <div class="aeroflex-features">
                            <div>
                                <h3 class="aeroflex-feature-title">{{ $heroBanner->point1_title ?? 'Feather Light' }}</h3>
                                <p class="aeroflex-feature-text">{{ $heroBanner->point1_desc ?? 'Feels easy and light for all-day wear.' }}</p>
                            </div>
                            <div>
                                <h3 class="aeroflex-feature-title">{{ $heroBanner->point2_title ?? 'Shock Absorb' }}</h3>
                                <p class="aeroflex-feature-text">{{ $heroBanner->point2_desc ?? 'Soft cushioning to support every landing.' }}</p>
                            </div>
                            <div>
                                <h3 class="aeroflex-feature-title">{{ $heroBanner->point3_title ?? 'Breathable Knit' }}</h3>
                                <p class="aeroflex-feature-text">{{ $heroBanner->point3_desc ?? 'Airy upper keeps feet fresh and cool.' }}</p>
                            </div>
                            <div>
                                <h3 class="aeroflex-feature-title">{{ $heroBanner->point4_title ?? 'Grip Sole' }}</h3>
                                <p class="aeroflex-feature-text">{{ $heroBanner->point4_desc ?? 'Stable traction for active kids.' }}</p>
                            </div>
                        </div>

                        <a href="{{ !empty($heroBanner->button_link) ? $heroBanner->button_link : config('app.url').'shop' }}"
                            class="aeroflex-btn">{{ $heroBanner->button_text ?? 'Shop Aero Flex' }}</a>
                    </div>
                    <div class="aeroflex-media">
                        <div class="aeroflex-frame">
                            @if(!empty($heroBanner->image))
                                <img src="{{ config('app.url') }}resources/assets/upload/hero_img/{{ $heroBanner->image }}"
                                    alt="{{ $heroBanner->title ?? 'Aero Flex' }} shoe">
                            @else
                                <img src="{{ config('app.url') }}resources/assets/images/shoes/shoes-6.png"
                                    alt="Aero Flex shoe">
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        
      

    <section class="newest-drops-section">
            <div class="container-fluid">
                <div class="newest-drops-head">
                    <div class="newest-drops-title-wrap">
                        <h2 class="newest-drops-title">Signature Additions</h2>
                    </div>
                    <a href="{{ config('app.url') }}shop" class="newest-drops-viewall">View All</a>
                </div>

                <div class="newest-drops-grid grid-3col signature-additions-mobile">
                    @forelse($signatureAdditionsProducts as $product)
                        <article class="newest-drop-card">
                            <a href="{{ config('app.url') }}product-details/{{ $product->slug }}" class="newest-drop-thumb">
                                @if($product->discount > 0)
                                    <span class="newest-drop-badge badge-dark">{{ $product->discount }}% OFF</span>
                                @endif
                                <img src="{{ config('app.url') }}resources/assets/upload/product_thumbnail_img/{{ $product->product_thumbnail_img }}"
                                    alt="{{ $product->product_nm }}" loading="lazy"
                                    onerror="this.src='https://via.placeholder.com/400x400/ebebec/666666?text=No+Image'">
                            </a>
                            <h3 class="newest-drop-name">{{ $product->product_nm }}</h3>
                            <p class="newest-drop-price">
                                @if($product->offer_price > 0 && $product->offer_price < $product->sell_price)
                                    <span style="text-decoration: line-through; color: #999;">₹{{ number_format($product->sell_price, 2) }}</span>
                                    ₹{{ number_format($product->offer_price, 2) }}
                                @else
                                    ₹{{ number_format($product->sell_price, 2) }}
                                @endif
                            </p>
                        </article>
                    @empty
                        <p class="text-muted">No products available in Signature Additions section.</p>
                    @endforelse
                </div>
            </div>
        </section>

     

        
        <!--   <section class="belzzo-philosophy">-->
        <!--    <div class="container-fluid">-->
        <!--        <div class="belzzo-philosophy-grid">-->
        <!--            <div class="belzzo-philosophy-media">-->
        <!--                <img src="{{ config('app.url') }}resources/assets/upload/category_img/{{ $CategoryData->get(1)->category_img ?? $CategoryData->first()->category_img }}"-->
        <!--                    alt="Belzzo kids collection">-->
        <!--            </div>-->
        <!--            <div class="belzzo-philosophy-copy">-->
        <!--                <span class="belzzo-philosophy-kicker">Our Philosophy</span>-->
        <!--                <h2 class="belzzo-philosophy-title">Made For Little Adventures.</h2>-->
        <!--                <p class="belzzo-philosophy-text">-->
        <!--                    We believe childhood is one giant playground. Belzzo creates kids footwear that blends soft-->
        <!--                    comfort, durable support, and playful style, so every hop, skip, and jump feels easy and-->
        <!--                    confident all day long.-->
        <!--                </p>-->
        <!--                <a href="{{ config('app.url') }}about-us" class="belzzo-philosophy-link">Read Our Story</a>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</section>-->
        
        
        

        <style>
            .belzzo-product-strip{
                padding: 80px 0 0 0;
            }
        </style>

    
        <!-- Products Section Start -->
        <section class="belzzo-product-strip">
            <div class="container-fluid">

                <div class="shop-videos-head">
                    <h2 class="shop-videos-title">The Play Collection</h2>
                    <p class="shop-videos-subtitle">
                        Everyday essentials for everyday play.
                    </p>
                </div>


                <div class="belzzo-product-marquee">
                    <div class="belzzo-product-track">
                        @foreach (collect($ProductData)->take(12) as $row)
                            @php
                                // main thumbnail
                                $mainImg = config('app.url') . 'resources/assets/upload/product_thumbnail_img/' . $row->product_thumbnail_img;
                                // try common alternate image fields
                                $altName = data_get($row, 'product_hover_img') ?: data_get($row, 'hover_img') ?: data_get($row, 'second_img');
                                // if not present, try fetching the second image from tbl_product_img (status = 1)
                                if (empty($altName)) {
                                    try {
                                        $dbAlt = DB::table('tbl_product_img')
                                            ->where('product_id', $row->product_id)
                                            ->where('status', 1)
                                            ->orderBy('img_id', 'asc')
                                            ->skip(1) // pick the second image (offset 1)
                                            ->value('image_nm');
                                        if ($dbAlt) $altName = $dbAlt;
                                    } catch (\Exception $e) {
                                        $altName = null;
                                    }
                                }

                                // fallback to main thumbnail if a hover/alternate image isn't available
                                $hoverImg = $mainImg;

                                if ($altName) {
                                    $hoverImg = config('app.url') . 'resources/assets/upload/product_img/' . $altName;
                                }
                            @endphp
                            <article class="belzzo-product-tile">
                                <a href="{{ config('app.url') }}product-details/{{ $row->slug }}" class="d-block">
                                    <div class="belzzo-product-image product-image-swap" style="border-radius:12px; overflow:hidden;">
                                        <img src="{{ $mainImg }}" alt="{{ $row->product_nm }}" class="main-img" />
                                        <span class="hover-img"><img src="{{ $hoverImg }}" alt="{{ $row->product_nm }} - alt" onerror="this.onerror=null;this.style.display='none'" /></span>
                                    </div>
                                </a>
                                <h3 class="belzzo-product-name">
                                    {{ $row->category_nm ?? 'Kids Shoes' }} / <strong>{{ $row->product_nm }}</strong>
                                </h3>
                                <p class="belzzo-product-price">
                                    ₹{{ number_format($row->sell_price) }}
                                    @if (!empty($row->offer_price))
                                        <del>₹{{ number_format($row->offer_price) }}</del>
                                    @endif
                                </p>
                            </article>
                        @endforeach

                        @foreach (collect($ProductData)->take(12) as $row)
                            @php
                                $mainImg = config('app.url') . 'resources/assets/upload/product_thumbnail_img/' . $row->product_thumbnail_img;
                                $altName = data_get($row, 'product_hover_img') ?: data_get($row, 'hover_img') ?: data_get($row, 'second_img');
                                if (empty($altName)) {
                                    try {
                                        $dbAlt = DB::table('tbl_product_img')
                                            ->where('product_id', $row->product_id)
                                            ->where('status', 1)
                                            ->orderBy('img_id', 'asc')
                                            ->skip(1)
                                            ->value('image_nm');
                                        if ($dbAlt) $altName = $dbAlt;
                                    } catch (\Exception $e) {
                                        $altName = null;
                                    }
                                }

                                if ($altName) {
                                    $hoverImg = config('app.url') . 'resources/assets/upload/product_img/' . $altName;
                                } else {
                                    $hoverImg = $mainImg;
                                }
                            @endphp
                            <article class="belzzo-product-tile" aria-hidden="true">
                                <a href="{{ config('app.url') }}product-details/{{ $row->slug }}" class="d-block" tabindex="-1">
                                    <div class="belzzo-product-image product-image-swap" style="border-radius:12px; overflow:hidden;">
                                        <img src="{{ $mainImg }}" alt="{{ $row->product_nm }}" class="main-img" />
                                        <span class="hover-img"><img src="{{ $hoverImg }}" alt="{{ $row->product_nm }} - alt" onerror="this.onerror=null;this.style.display='none'" /></span>
                                    </div>
                                </a>
                                <h3 class="belzzo-product-name">
                                    {{ $row->category_nm ?? 'Kids Shoes' }} / <strong>{{ $row->product_nm }}</strong>
                                </h3>
                                <p class="belzzo-product-price">
                                    ₹{{ number_format($row->sell_price) }}
                                    @if (!empty($row->offer_price))
                                        <del>₹{{ number_format($row->offer_price) }}</del>
                                    @endif
                                </p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
        <!-- Products Section End -->
{{-- ORIGINAL SHOP BY VIDEOS SECTION - COMMENTED OUT
@if(!empty($shopVideos) && count($shopVideos) > 0)
        <section class="shop-videos-section">
            <div class="container">
                <div class="shop-videos-head">
                    <h2 class="shop-videos-title">SHOP BY VIDEOS</h2>
                    <p class="shop-videos-subtitle">
                        See our latest collections in action. High-performance design meets ultimate playground testing.
                    </p>
                </div>
            </div>
            
            <div class="shop-videos-grid-wrapper">
                <div class="shop-videos-grid">
                    @foreach($shopVideos as $video)
                        <article class="shop-video-card" id="video-card-{{ $video->id }}">
                            <!-- Video Player (created on demand) -->
                            <div class="shop-video-player-wrapper" id="player-{{ $video->id }}" style="display: none;">
                                <div class="shop-video-player">
                                    <div id="video-element-{{ $video->id }}" data-video-url="{{ $video->video_url }}" style="width:100%;height:100%"></div>
                                    <button class="video-close-btn" onclick="closeVideo({{ $video->id }})">
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                                            <line x1="15" y1="5" x2="5" y2="15"></line>
                                            <line x1="5" y1="5" x2="15" y2="15"></line>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Thumbnail (shown by default) -->
                            <div class="shop-video-thumb" id="thumb-{{ $video->id }}" onclick="playVideoInline({{ $video->id }})">
                                @if($video->thumbnail_img)
                                    <img src="{{ config('app.url') }}resources/assets/upload/video_thumbnail/{{ $video->thumbnail_img }}" 
                                         alt="{{ $video->title }}" loading="lazy">
                                @else
                                    <img src="https://via.placeholder.com/360x450?text=Video+Thumbnail" 
                                         alt="{{ $video->title }}" loading="lazy">
                                @endif
                                <div class="shop-video-play-overlay">
                                    <svg class="play-icon" width="80" height="80" viewBox="0 0 80 80" fill="none">
                                        <circle cx="40" cy="40" r="40" fill="rgba(255,255,255,0.9)"/>
                                        <path d="M32 25L32 55L55 40L32 25Z" fill="#1a1a1a"/>
                                    </svg>
                                </div>
                            </div>

                            <div class="shop-video-info">
                                <h3 class="shop-video-name">{{ strtoupper($video->title) }}</h3>
                                @if($video->button_link)
                                    <a href="{{ $video->button_link }}" class="shop-video-btn">{{ strtoupper($video->button_text) }}</a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <script>
        (function () {
            var BASE_URL = '{{ config('app.url') }}';

            window.playVideoInline = function (videoId, videoUrl) {
                // Hide thumbnail
                var thumb = document.getElementById('thumb-' + videoId);
                if (thumb) thumb.style.display = 'none';

                // Show video player
                var player = document.getElementById('player-' + videoId);
                if (player) player.style.display = 'block';

                // Scroll to video if needed
                var card = document.getElementById('video-card-' + videoId);
                if (card) card.scrollIntoView({ behavior: 'smooth', block: 'center' });

                var container = document.getElementById('video-element-' + videoId);
                if (!container) return;

                // If already created, try to play local video if applicable
                if (container.getAttribute('data-loaded') === '1') {
                    var existingVideo = container.querySelector('video');
                    if (existingVideo && typeof existingVideo.play === 'function') {
                        existingVideo.play().catch(function () {});
                    }
                    return;
                }

                var url = videoUrl || container.getAttribute('data-video-url') || '';
                if (!url) return;

                // Local video file (prefix: local:filename.mp4)
                if (url.indexOf('local:') === 0) {
                    var file = url.replace('local:', '');
                    var video = document.createElement('video');
                    video.setAttribute('controls', '');
                    video.setAttribute('playsinline', '');
                    video.style.width = '100%';
                    video.style.height = '100%';

                    var source = document.createElement('source');
                    source.src = BASE_URL + 'resources/assets/upload/videos/' + file;
                    source.type = 'video/mp4';
                    video.appendChild(source);

                    container.appendChild(video);
                    container.setAttribute('data-loaded', '1');
                    video.play().catch(function () {});
                    return;
                }

                // YouTube
                if (url.indexOf('youtube.com') !== -1 || url.indexOf('youtu.be') !== -1) {
                    var ytId = '';
                    if (url.indexOf('v=') !== -1) {
                        ytId = url.split('v=')[1].split('&')[0];
                    } else {
                        var parts = url.split('/');
                        ytId = parts[parts.length - 1];
                    }
                    var iframe = document.createElement('iframe');
                    iframe.width = '100%';
                    iframe.height = '100%';
                    iframe.frameBorder = '0';
                    iframe.allow = 'autoplay; encrypted-media';
                    iframe.allowFullscreen = true;
                    iframe.src = 'https://www.youtube.com/embed/' + encodeURIComponent(ytId) + '?autoplay=1&rel=0';
                    container.appendChild(iframe);
                    container.setAttribute('data-loaded', '1');
                    return;
                }

                // Vimeo
                if (url.indexOf('vimeo.com') !== -1) {
                    var vparts = url.split('/');
                    var vId = vparts[vparts.length - 1];
                    var viframe = document.createElement('iframe');
                    viframe.width = '100%';
                    viframe.height = '100%';
                    viframe.frameBorder = '0';
                    viframe.allow = 'autoplay; fullscreen';
                    viframe.allowFullscreen = true;
                    viframe.src = 'https://player.vimeo.com/video/' + encodeURIComponent(vId) + '?autoplay=1';
                    container.appendChild(viframe);
                    container.setAttribute('data-loaded', '1');
                    return;
                }

                // Generic iframe fallback
                var gframe = document.createElement('iframe');
                gframe.width = '100%';
                gframe.height = '100%';
                gframe.frameBorder = '0';
                gframe.allow = 'autoplay; encrypted-media';
                gframe.allowFullscreen = true;
                gframe.src = url + (url.indexOf('?') !== -1 ? '&' : '?') + 'autoplay=1';
                container.appendChild(gframe);
                container.setAttribute('data-loaded', '1');
            };

            window.closeVideo = function (videoId) {
                var container = document.getElementById('video-element-' + videoId);
                if (container) {
                    // Pause local video if exists
                    var video = container.querySelector('video');
                    if (video) {
                        try { video.pause(); } catch (e) {}
                        try { video.currentTime = 0; } catch (e) {}
                    }
                    // Remove all children (iframe/video) to stop playback
                    container.innerHTML = '';
                    container.removeAttribute('data-loaded');
                }

                var player = document.getElementById('player-' + videoId);
                if (player) player.style.display = 'none';

                var thumb = document.getElementById('thumb-' + videoId);
                if (thumb) thumb.style.display = 'block';
            };
        })();
        </script>

        <style>
        .shop-videos-section {
            padding: 0 0 80px 0;
            background: #f8f8f8;
        }

        .shop-videos-head {
            text-align: center;
            margin-bottom: 60px;
        }

        .shop-videos-title {
            font-size: 42px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 15px;
            letter-spacing: 2px;
        }

        .shop-videos-subtitle {
            font-size: 16px;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .shop-videos-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .shop-videos-grid-wrapper {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .shop-video-card {
            position: relative;
            /* background: #fff; */
            border-radius: 24px;
            overflow: visible;
            transition: transform 0.3s ease;
        }

        .shop-video-thumb {
            position: relative;
            cursor: pointer;
            overflow: hidden;
            border-radius: 24px;
            aspect-ratio: 4/5;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            transition: all 0.3s ease;
        }

        .shop-video-thumb:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }

        .shop-video-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .shop-video-play-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
            transition: transform 0.3s ease;
        }

        .shop-video-thumb:hover .shop-video-play-overlay {
            transform: translate(-50%, -50%) scale(1.1);
        }

        .play-icon {
            filter: drop-shadow(0 4px 12px rgba(0,0,0,0.3));
        }

        .shop-video-player-wrapper {
            position: relative;
            border-radius: 24px;
            overflow: hidden;
            aspect-ratio: 4/5;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .shop-video-player {
            position: relative;
            width: 100%;
            height: 100%;
            background: #000;
            border-radius: 24px;
        }

        .shop-video-player video,
        .shop-video-player iframe {
            width: 100%;
            height: 100%;
            display: block;
            border-radius: 24px;
        }

        .video-close-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255,255,255,0.95);
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .video-close-btn:hover {
            background: #fff;
            transform: rotate(90deg);
            box-shadow: 0 6px 16px rgba(0,0,0,0.3);
        }

        .video-close-btn svg {
            color: #1a1a1a;
        }

        .shop-video-info {
            text-align: center;
            padding: 25px 20px;
        }

        .shop-video-name {
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0 0 20px 0;
            color: #1a1a1a;
            letter-spacing: 1px;
        }

        .shop-video-btn {
            display: inline-block;
            padding: 14px 40px;
            background: #1a1a1a;
            color: #fff;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 1.5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .shop-video-btn:hover {
            background: #333;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.25);
        }

        @media (max-width: 992px) {
            .shop-videos-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 30px;
            }
        }

        @media (max-width: 768px) {
            .shop-videos-section {
                padding: 60px 0;
            }

            .shop-videos-title {
                font-size: 32px;
            }

            .shop-videos-subtitle {
                font-size: 14px;
            }
            
            .shop-videos-grid-wrapper {
                padding: 0;
                max-width: 100%;
                overflow: hidden;
            }

            .shop-videos-grid {
                display: flex;
                flex-wrap: nowrap;
                overflow-x: auto;
                overflow-y: hidden;
                scroll-snap-type: x mandatory;
                -webkit-overflow-scrolling: touch;
                gap: 20px;
                padding: 0 20px 20px 20px;
                max-width: none;
                margin: 0;
                /* Hide scrollbar for Chrome, Safari and Opera */
                scrollbar-width: none; /* Firefox */
                -ms-overflow-style: none; /* IE and Edge */
            }

            .shop-videos-grid::-webkit-scrollbar {
                display: none; /* Chrome, Safari, Opera */
            }

            .shop-video-card {
                flex: 0 0 75vw;
                max-width: 320px;
                scroll-snap-align: start;
            }

            .shop-video-name {
                font-size: 16px;
            }

            .shop-video-btn {
                padding: 12px 35px;
                font-size: 12px;
            }

            .play-icon {
                width: 60px;
                height: 60px;
            }
        }

        @media (max-width: 480px) {
            .shop-videos-title {
                font-size: 28px;
            }

            .shop-video-thumb {
                border-radius: 20px;
            }

            .shop-video-player-wrapper {
                border-radius: 20px;
            }
        }
        </style>
        @endif
--}}

<!-- SHOP BY VIDEOS - Auto-play Muted Looping Videos -->
        <section class="shop-videos-section">
            <div class="container">
                <div class="shop-videos-head">
                    <h2 class="shop-videos-title">SHOP BY VIDEOS</h2>
                    <p class="shop-videos-subtitle">
                        See our latest collections in action. High-performance design meets ultimate playground testing.
                    </p>
                </div>
            </div>

            <div class="shop-videos-grid-wrapper">
                <div class="shop-videos-grid">
                    <article class="shop-video-card">
                        <div class="shop-video-auto-wrapper">
                            <video autoplay muted loop playsinline>
                                <source src="{{ config('app.url') }}resources/assets/video-1.mp4" type="video/mp4">
                            </video>
                        </div>
                        <div class="shop-video-info">
                            <h3 class="shop-video-name">ROSELLA</h3>
                        </div>
                    </article>

                    <article class="shop-video-card">
                        <div class="shop-video-auto-wrapper">
                            <video autoplay muted loop playsinline>
                                <source src="{{ config('app.url') }}resources/assets/video-2.mp4" type="video/mp4">
                            </video>
                        </div>
                        <div class="shop-video-info">
                            <h3 class="shop-video-name">MISS-MATCH</h3>
                        </div>
                    </article>

                    <article class="shop-video-card">
                        <div class="shop-video-auto-wrapper">
                            <video autoplay muted loop playsinline>
                                <source src="{{ config('app.url') }}resources/assets/video-3.mp4" type="video/mp4">
                            </video>
                        </div>
                        <div class="shop-video-info">
                            <h3 class="shop-video-name">BELLA</h3>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <style>
        .shop-videos-section {
            padding: 0 0 80px 0;
            background: #f8f8f8;
        }

        .shop-videos-head {
            text-align: center;
            margin-bottom: 60px;
        }

        .shop-videos-title {
            font-size: 42px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 15px;
            letter-spacing: 2px;
        }

        .shop-videos-subtitle {
            font-size: 16px;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .shop-videos-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .shop-videos-grid-wrapper {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .shop-video-card {
            position: relative;
            border-radius: 24px;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .shop-video-auto-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 24px;
            aspect-ratio: 4/5;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            transition: all 0.3s ease;
            background: #000;
        }

        .shop-video-auto-wrapper:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }

        .shop-video-auto-wrapper video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            border-radius: 24px;
        }

        .shop-video-info {
            text-align: center;
            padding: 25px 20px;
        }

        .shop-video-name {
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0;
            color: #1a1a1a;
            letter-spacing: 1px;
        }

        @media (max-width: 992px) {
            .shop-videos-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 30px;
            }
        }

        @media (max-width: 768px) {
            .shop-videos-section {
                padding: 60px 0;
            }

            .shop-videos-title {
                font-size: 32px;
            }

            .shop-videos-subtitle {
                font-size: 14px;
            }

            .shop-videos-grid-wrapper {
                padding: 0 0 0 25px;
                max-width: 100%;
                overflow: hidden;
            }

            .shop-videos-grid {
                display: flex;
                flex-wrap: nowrap;
                overflow-x: auto;
                overflow-y: hidden;
                scroll-snap-type: x mandatory;
                -webkit-overflow-scrolling: touch;
                gap: 20px;
                padding: 0 20px 20px 20px;
                max-width: none;
                margin: 0;
                scrollbar-width: none;
                -ms-overflow-style: none;
            }

            .shop-videos-grid::-webkit-scrollbar {
                display: none;
            }

            .shop-video-card {
                flex: 0 0 75vw;
                max-width: 320px;
                scroll-snap-align: start;
            }

            .shop-video-name {
                font-size: 16px;
            }
        }

        @media (max-width: 480px) {
            .shop-videos-title {
                font-size: 28px;
            }

            .shop-video-auto-wrapper {
                border-radius: 20px;
            }
        }
        </style>


        <!-- Testimonials Slider Start -->
        @if (!empty($testimonialData) && count($testimonialData) > 0)
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

            <section class="clients-reviews-section">
                <div class="container">
                    <div class="clients-reviews-head">
                        <div class="clients-reviews-head-text">
                            <h2 class="clients-reviews-title">Testimonials</h2>
                            <p class="clients-reviews-subtitle">Our mission is to deliver trusted products with comfort,
                                quality, and service that consistently exceed expectations.</p>
                        </div>
                        <div class="clients-reviews-nav">
                            <div class="cr-swiper-prev"></div>
                            <div class="cr-swiper-next"></div>
                        </div>
                    </div>

                    <div class="swiper clients-reviews-swiper">
                        <div class="swiper-wrapper">
                            @foreach ($testimonialData as $row)
                                @php
                                    $rating = isset($row->rating) && $row->rating > 0
                                        ? number_format((float) $row->rating, 1)
                                        : '5.0';
                                @endphp
                                <div class="swiper-slide">
                                    <article class="client-review-card">
                                        <div class="client-review-top">
                                            <div class="client-review-user">
                                                <img class="client-review-avatar"
                                                    src="{{ config('app.url') }}resources/assets/upload/testimonial_img/{{ $row->user_img }}"
                                                    alt="{{ $row->name }}">
                                                <div>
                                                    <h3 class="client-review-name">{{ $row->name }}</h3>
                                                    <p class="client-review-role">{{ $row->designation }}</p>
                                                </div>
                                            </div>
                                            <div class="client-review-rating">{{ $rating }}<i>★</i></div>
                                        </div>
                                        <p class="client-review-text">"{{ $row->description }}"</p>
                                    </article>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
            <script>
                (function () {
                    var totalSlides = {{ count($testimonialData) }};
                    new Swiper('.clients-reviews-swiper', {
                        slidesPerView: 1,
                        spaceBetween: 16,
                        loop: totalSlides > 3,
                        autoplay: {
                            delay: 4000,
                            disableOnInteraction: false,
                            pauseOnMouseEnter: true
                        },
                        navigation: {
                            nextEl: '.cr-swiper-next',
                            prevEl: '.cr-swiper-prev'
                        },
                        breakpoints: {
                            576: { slidesPerView: 2, spaceBetween: 16 },
                            992: { slidesPerView: 3, spaceBetween: 20 }
                        }
                    });
                })();
            </script>
        @endif
        <!-- Testimonials Slider End -->



 
       

    </div>
@endsection
