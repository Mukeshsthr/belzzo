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
        height: 100px !important;
    }

    .dz-bnr-inr{
        height:320px;
        background-position: 100% 93%;
    }



    .dz-bnr-inr-entry{
        height: 320px!important;
    }

    @media only screen and (max-width: 575px) {
        .dz-bnr-inr-entry{
        height: 220px!important;
    }
    .dz-bnr-inr{
        height:220px;
    }
}
</style>
        <div class="page-content bg-light">
            <!--Banner Start-->
            <div class="dz-bnr-inr bg-secondary overlay-black-light" style="background-image:url({{ config('app.url') }}resources/assets/blog.png?id=2);">
                <div class="container">
                    <div class="dz-bnr-inr-entry">
                        <h1>Blog</h1>
                        <nav aria-label="breadcrumb" class="breadcrumb-row">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ config('app.url') }}"> Home</a></li>
                                <li class="breadcrumb-item">Blog</li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
            <!--Banner End-->

            <section class="content-inner-1 z-index-unset" style="background:#FDFEFF;">
                <div class="container">
                    <div class="row">
                        @forelse($blogs as $post)
                        <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="{{ '0.' . ($loop->index % 3 + 1) }}s">
                            <div class="dz-card style-2 dark">
                                <div class="dz-media">
                                    <img src="{{ $post->img ? route('blog.image.public', $post->img) : 'https://placehold.co/600x400/f3f4f6/1f2937?text=Belzzo' }}" alt="{{ $post->title }}">
                                    <div class="post-date">{{ \Carbon\Carbon::parse($post->created_at)->format('d M Y') }}</div>
                                </div>
                                <div class="dz-info">
                                    <h4 class="dz-title mb-0">
                                        <a href="{{ route('blog.view', $post->id) }}">{{ $post->title }}</a>
                                    </h4>
                                    <ul class="blog-social">
                                        <li>
                                            <a class="share-btn" href="javascript:void(0);">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="50" viewBox="0 0 24 24" fill="none">
                                                    <path d="M7 17L17 7" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    <path d="M7 7H17V17" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                            </a>
                                            <ul class="sub-team-social">
                                                <li><a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a></li>
                                                <li><a href="https://twitter.com/" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a></li>
                                                <li><a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a></li>
                                                <li><a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 text-center py-5">
                            <p class="text-muted fs-5">No blog posts found. Check back soon!</p>
                        </div>
                        @endforelse

                        @if($blogs->hasPages())
                        <div class="col-12 text-center mt-sm-4 mt-2 wow fadeInUp" data-wow-delay="0.8s">
                            <div class="blog-pagination-wrap">
                                {{ $blogs->links('vendor.pagination.blog-pagination') }}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </section>

     

            <style>
                .blog-nav-links li { margin-bottom: 10px; }
                .blog-nav-links a { color: #444; font-size: 15px; font-weight: 600; text-decoration: none; transition: color .2s; }
                .blog-nav-links a:hover { color: #ff4f8b; }
                .blog-recent-title { color: #1a2340; font-size: 14px; font-weight: 700; text-decoration: none; line-height: 1.4; display: block; }
                .blog-recent-title:hover { color: #ff4f8b; }
                .blog-pagination-wrap .pagination { justify-content: center; gap: 6px; }
                .blog-pagination-wrap .page-item .page-link { border-radius: 8px; font-weight: 700; border: 1px solid #dce4f1; color: #1a2340; }
                .blog-pagination-wrap .page-item.active .page-link { background: #ff4f8b; border-color: #ff4f8b; color: #fff; }
            </style>


           @include('components.features-section')
		
        </div>

       
@endsection
