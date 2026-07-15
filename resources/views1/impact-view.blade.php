@section('meta')
    <meta name="description" content="{{ $PageSeo->meta_description ?? '' }}">
    <meta name="keywords" content="{{ $PageSeo->meta_keyword ?? '' }}">

    <meta name="author" content="{{ config('app.name') }}">
    <meta name="robots" content="index, follow">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:title" content="{{ $PageSeo->meta_title ?? $impact->title }}">
    <meta property="og:description" content="{{ $PageSeo->meta_description ?? '' }}">
    <meta property="og:type" content="product">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ config('app.name') }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $PageSeo->meta_title ?? $impact->title }}">
    <meta name="twitter:description" content="{{ $PageSeo->meta_description ?? '' }}">
    <meta name="twitter:site" content="@yourbrand">
    <meta name="twitter:creator" content="@yourbrand">
@endsection

@extends('include.layout')
@section('content')

	<div class="page-content bg-light" style="background:#FDFEFF!important;">
		<section class="content-inner-1 bg-img-fix">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-xl-8 col-lg-8">
						<div class="dz-blog blog-single style-1 sidebar">
							<h1 class="dz-title">{{ $impact->title }}</h1>
							<div class="dz-meta">
								<ul>
									<li class="post-date">{{ \Carbon\Carbon::parse($impact->created_at)->format('d M Y') }}</li>
									<li class="dz-user">
										<i class="fa-solid fa-user"></i>
										By <a href="javascript:void(0);">Belzzo Team</a>
									</li>
								</ul>
							</div>
							@if($impact->img)
							<div class="dz-media rounded">
								<img src="{{ route('impact.image.public', $impact->img) }}" alt="{{ $impact->title }}">
							</div>
							@endif
							<div class="dz-info">
								<div class="dz-post-text">
									{!! $impact->description !!}
								</div>
								<div class="dz-share-post meta-bottom">
									<div class="post-tags">
										<strong>Tags:</strong>
										<a href="{{ url('/impact') }}">Impact</a>
										<a href="{{ url('/impact') }}">Community</a>
										<a href="{{ url('/impact') }}">Sustainability</a>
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

						@if($relatedImpacts->count())
						<div class="dz-related-post">
							<h4 class="widget-title">Related Impact Stories</h4>
							<div class="row">
								@foreach($relatedImpacts as $related)
								<div class="col-lg-6 col-md-6 m-b30">
									<div class="dz-card style-5">
										<div class="dz-media">
											<img src="{{ $related->img ? route('impact.image.public', $related->img) : 'https://placehold.co/600x400/f3f4f6/1f2937?text=Belzzo' }}" alt="{{ $related->title }}">
										</div>
										<div class="dz-info">
											<div class="dz-meta">
												<ul>
													<li class="post-date">{{ \Carbon\Carbon::parse($related->created_at)->format('d M Y') }}</li>
												</ul>
											</div>
											<h4 class="dz-title">
												<a href="{{ route('impact.view', $related->id) }}">{{ $related->title }}</a>
											</h4>
											<a href="{{ route('impact.view', $related->id) }}" class="font-14 read-btn">Read More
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
								<h5 class="widget-title">Latest Stories</h5>
								<div class="widget-post-bx">
									@forelse($recentImpacts as $recent)
									<div class="widget-post clearfix">
										<div class="dz-media">
											<a href="{{ route('impact.view', $recent->id) }}">
												<img src="{{ $recent->img ? route('impact.image.public', $recent->img) : 'https://placehold.co/80x80/f3f4f6/1f2937?text=B' }}" alt="{{ $recent->title }}">
											</a>
										</div>
										<div class="dz-info">
											<div class="dz-meta">
												<ul>
													<li class="post-date">{{ \Carbon\Carbon::parse($recent->created_at)->format('d M Y') }}</li>
												</ul>
											</div>
											<h6 class="title"><a href="{{ route('impact.view', $recent->id) }}">{{ Str::limit($recent->title, 60) }}</a></h6>
										</div>
									</div>
									@empty
									<p class="text-muted">No recent stories.</p>
									@endforelse
								</div>
							</div>
							<div class="widget widget_tag_cloud">
								<h5 class="widget-title">Tags</h5>
								<div class="tagcloud">
									<a href="{{ url('/impact') }}">Impact</a>
									<a href="{{ url('/impact') }}">Community</a>
									<a href="{{ url('/impact') }}">Sustainability</a>
									<a href="{{ url('/impact') }}">Kids</a>
									<a href="{{ url('/impact') }}">Environment</a>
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
