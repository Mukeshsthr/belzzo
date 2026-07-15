@extends('include.layout')
@section('content')
    <style>
        .belzzo-404-page {
            background: linear-gradient(180deg, #fbf8f7 0%, #f7f3f2 100%);
            padding: clamp(32px, 5vw, 84px) 0;
            min-height: calc(100vh - 220px);
        }

        .belzzo-404-shell {
            max-width: 1160px;
            margin: 50px auto;
            padding: clamp(18px, 3vw, 36px);
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid rgba(17, 24, 39, 0.06);
            box-shadow: 0 22px 60px rgba(15, 23, 42, 0.08);
            animation: belzzo404Fade .55s ease both;
        }

        .belzzo-404-grid {
            display: grid;
            grid-template-columns: minmax(280px, 1fr) minmax(340px, 1fr);
            align-items: center;
            gap: clamp(20px, 3.5vw, 56px);
        }

        .belzzo-404-figure {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 280px;
        }

        .belzzo-404-figure::before {
            content: "";
            position: absolute;
            width: clamp(220px, 26vw, 320px);
            height: clamp(220px, 26vw, 320px);
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, rgba(255, 143, 177, 0.2) 0%, rgba(255, 143, 177, 0) 72%);
            z-index: 0;
        }

        .belzzo-404-illustration {
            width: min(100%, 370px);
            position: relative;
            z-index: 1;
            animation: belzzoFloat 3.6s ease-in-out infinite;
            filter: drop-shadow(0 16px 35px rgba(17, 24, 39, 0.12));
        }

        .belzzo-404-code {
            margin: 0;
            font-size: clamp(72px, 9vw, 132px);
            line-height: .92;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: #111827;
        }

        .belzzo-404-title {
            margin: 10px 0 8px;
            font-size: clamp(28px, 3.2vw, 42px);
            line-height: 1.1;
            font-weight: 700;
            color: #111827;
        }

        .belzzo-404-sub {
            margin: 0 0 20px;
            font-size: clamp(15px, 1.6vw, 18px);
            line-height: 1.7;
            color: #6b7280;
            max-width: 560px;
        }

        .belzzo-404-search {
            display: flex;
            gap: 10px;
            width: 100%;
            margin-bottom: 18px;
        }

        .belzzo-404-search input {
            flex: 1;
            min-height: 52px;
            border-radius: 999px;
            border: 1px solid #e7d8df;
            background: #fff;
            padding: 0 18px;
            font-size: 15px;
            color: #111827;
            transition: border-color .24s ease, box-shadow .24s ease;
        }

        .belzzo-404-search input:focus {
            outline: none;
            border-color: #ff7ea8;
            box-shadow: 0 0 0 4px rgba(255, 126, 168, 0.16);
        }

        .belzzo-404-search button {
            min-height: 52px;
            border: 0;
            border-radius: 999px;
            padding: 0 22px;
            background: linear-gradient(135deg, #ff7eb3 0%, #ff5f87 100%);
            color: #fff;
            font-weight: 700;
            transition: transform .22s ease, box-shadow .22s ease;
        }

        .belzzo-404-search button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255, 95, 135, 0.28);
        }

        .belzzo-404-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .belzzo-404-btn {
            min-height: 48px;
            padding: 0 20px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-weight: 700;
            transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease;
        }

        .belzzo-404-btn.primary {
            background: #111827;
            color: #fff;
            box-shadow: 0 10px 20px rgba(17, 24, 39, 0.18);
        }

        .belzzo-404-btn.primary:hover {
            transform: translateY(-2px);
            background: #1f2937;
        }

        .belzzo-404-btn.secondary {
            border: 1px solid #d1d5db;
            color: #111827;
            background: #fff;
        }

        .belzzo-404-btn.secondary:hover {
            transform: translateY(-2px);
            border-color: #9ca3af;
        }

        .belzzo-404-link {
            color: #6b7280;
            font-weight: 600;
            text-decoration: none;
            padding: 10px 4px;
        }

        .belzzo-404-link:hover { color: #ff5f87; }

        @keyframes belzzoFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        @keyframes belzzo404Fade {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 991.98px) {
            .belzzo-404-grid { grid-template-columns: 1fr; text-align: center; }
            .belzzo-404-sub { margin-left: auto; margin-right: auto; }
            .belzzo-404-search { max-width: 560px; margin-left: auto; margin-right: auto; }
            .belzzo-404-actions { justify-content: center; }
        }

        @media (max-width: 575.98px) {
            .belzzo-404-page { padding: 28px 0; }
            .belzzo-404-shell { border-radius: 18px; padding: 16px; }
            .belzzo-404-search { flex-direction: column; }
            .belzzo-404-search button,
            .belzzo-404-btn { width: 100%; }
            .belzzo-404-link { width: 100%; text-align: center; }
        }
    </style>

    <div class="page-content belzzo-404-page py-5" role="main" aria-labelledby="belzzo404Title" style="background:#FDFEFF;">
        <section class="belzzo-404-shell" aria-live="polite">
            <div class="belzzo-404-grid">
                <figure class="belzzo-404-figure" aria-hidden="true">
                    <img class="belzzo-404-illustration" src="{{ config('app.url') }}resources/assets/images/pic-404.png" alt="">
                </figure>

                <div class="belzzo-404-content">
                    <h1 class="belzzo-404-code" aria-label="Error 404">404</h1>
                    <h2 id="belzzo404Title" class="belzzo-404-title">We can't find that page.</h2>
                    <p class="belzzo-404-sub">The page you're looking for doesn’t exist or has been moved.</p>

                    <form class="belzzo-404-search" action="{{ url('shop') }}" method="get" role="search" aria-label="Search products">
                        <input name="search" type="search" placeholder="Search products..." aria-label="Search products">
                        <button type="submit" aria-label="Search">Search</button>
                    </form>

                    <div class="belzzo-404-actions">
                        <a href="{{ config('app.url') }}shop" class="belzzo-404-btn primary">Go to Shop</a>
                        <a href="{{ config('app.url') }}" class="belzzo-404-btn secondary">Back to Home</a>
                        <a href="{{ config('app.url') }}contact-us" class="belzzo-404-link">Contact Us</a>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
