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

	<div class="page-content bg-light" style="background:#FDFEFF!important;">
		<!-- Blog Large -->
		<section class="content-inner-1 bg-img-fix">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-xl-8 col-lg-8">
						<!-- blog start -->
						<div class="dz-blog blog-single style-1 sidebar">
							<h1 class="dz-title">{{ $blog->title }}</h1>
							<div class="dz-meta">
								<ul>
									<li class="post-date">{{ \Carbon\Carbon::parse($blog->created_at)->format('d M Y') }}</li>
									<li class="dz-user">
										<i class="fa-solid fa-user"></i>
										By <a href="javascript:void(0);">Belzzo Team</a>
									</li>
								</ul>
							</div>
							@if($blog->img)
							<div class="dz-media rounded">
								<img src="{{ route('blog.image.public', $blog->img) }}" alt="{{ $blog->title }}">
							</div>
							@endif
							<div class="dz-info">
								<div class="dz-post-text">
									{!! $blog->description !!}
								</div>
								<div class="dz-share-post meta-bottom">
									<div class="post-tags">
										<strong>Tags:</strong>
										<a href="{{ url('/blog') }}">Fashion</a>
										<a href="{{ url('/blog') }}">Footwear</a>
										<a href="{{ url('/blog') }}">Kids</a>
										<a href="{{ url('/blog') }}">Style</a>
									</div>
									<div class="dz-social-icon primary-light">
										<ul>
											<li>
												<a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer">
													<i class="fab fa-facebook-f"></i>
												</a>
											</li>
											<li>
												<a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer">
													<i class="fab fa-instagram"></i>
												</a>
											</li>
											<li>
												<a href="https://twitter.com/" target="_blank" rel="noopener noreferrer">
													<i class="fab fa-twitter"></i>
												</a>
											</li>
											<li>
												<a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer">
													<i class="fa-brands fa-linkedin-in"></i>
												</a>
											</li>
										</ul>
									</div>
								</div>
							</div>
						</div>

						@if($relatedBlogs->count())
						<div class="dz-related-post">
							<h4 class="widget-title">Related Blogs</h4>
							<div class="row">
								@foreach($relatedBlogs as $related)
								<div class="col-lg-6 col-md-6 m-b30">
									<div class="dz-card style-5">
										<div class="dz-media">
											<img src="{{ $related->img ? route('blog.image.public', $related->img) : 'https://placehold.co/600x400/f3f4f6/1f2937?text=Belzzo' }}" alt="{{ $related->title }}">
										</div>
										<div class="dz-info">
											<div class="dz-meta">
												<ul>
													<li class="post-date">{{ \Carbon\Carbon::parse($related->created_at)->format('d M Y') }}</li>
												</ul>
											</div>
											<h4 class="dz-title">
												<a href="{{ route('blog.view', $related->id) }}">{{ $related->title }}</a>
											</h4>
											<a href="{{ route('blog.view', $related->id) }}" class="font-14 read-btn">Read More
												<i class="icon feather icon-chevron-right"></i>
											</a>
										</div>
									</div>
								</div>
								@endforeach
							</div>
						</div>
						@endif

					</div>
					<div class="col-xl-4 col-lg-4 col-md-8 order-lg-1 order-2 m-b30">
						<aside class="side-bar sticky-top">

							<div class="widget recent-posts-entry">
								<h5 class="widget-title">Latest Post</h5>
								<div class="widget-post-bx">
									@forelse($recentBlogs as $recent)
									<div class="widget-post clearfix">
										<div class="dz-media">
											<a href="{{ route('blog.view', $recent->id) }}">
												<img src="{{ $recent->img ? route('blog.image.public', $recent->img) : 'https://placehold.co/80x80/f3f4f6/1f2937?text=B' }}" alt="{{ $recent->title }}">
											</a>
										</div>
										<div class="dz-info">
											<div class="dz-meta">
												<ul>
													<li class="post-date">{{ \Carbon\Carbon::parse($recent->created_at)->format('d M Y') }}</li>
												</ul>
											</div>
											<h6 class="title"><a href="{{ route('blog.view', $recent->id) }}">{{ Str::limit($recent->title, 60) }}</a></h6>
										</div>
									</div>
									@empty
									<p class="text-muted">No recent posts.</p>
									@endforelse
								</div>
							</div>
							<div class="widget widget_tag_cloud">
								<h5 class="widget-title">Tags</h5>
								<div class="tagcloud">
									<a href="{{ url('/blog') }}">Fashion</a>
									<a href="{{ url('/blog') }}">Footwear</a>
									<a href="{{ url('/blog') }}">Kids</a>
									<a href="{{ url('/blog') }}">Style</a>
									<a href="{{ url('/blog') }}">Trends</a>
									<a href="{{ url('/blog') }}">Comfort</a>
									<a href="{{ url('/blog') }}">Seasonal</a>
									<a href="{{ url('/blog') }}">Design</a>
								</div>
							</div>
						</aside>
					</div>
				</div>
			</div>
		</section>

		@include('components.features-section')

	</div>

@endsection
