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
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
@endsection

@extends('include.layout')
@section('content')

<style>
    .dz-bnr-inr{
        height: 100px;
    }
</style>
    <div class="page-content" style="background:#FDFEFF!important;">
        <!--Banner Start-->
        <div class="dz-bnr-inr bg-secondary overlay-black-light"
            style="background-image:url({{ config('app.url') }}resources/assets/images/background/bg-shape.jpg?id=1);">
            <div class="container">
                <div class="dz-bnr-inr-entry">
                    <h1>Shop Checkout</h1>
                    <nav aria-label="breadcrumb" class="breadcrumb-row">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ config('app.url') }}"> Home</a></li>
                            <li class="breadcrumb-item">Shop Checkout</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <!--Banner End-->
        <style>
            #BillingAddressSection {
                display: none;
            }

            /* ===== Checkout Inputs — Premium Style ===== */
            .shop-checkout .label-title {
                display: block;
                margin-bottom: 10px;
                font-size: 0.75rem;
                font-weight: 700;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                color: #1a1a1a;
            }

            .shop-checkout .form-control,
            .shop-checkout .form-select {
                width: 100%;
                height: 56px;
                padding: 0 1.25rem;
                border: 1.5px solid #e0e4ec;
                border-radius: 12px;
                background: #ffffff;
                font-size: 0.95rem;
                font-weight: 500;
                color: #1a1a1a;
                transition: border-color 0.25s, box-shadow 0.25s;
                box-shadow: none;
                outline: none;
            }

            .shop-checkout .form-control::placeholder {
                color: #b0b8c9;
                font-weight: 400;
            }

            .shop-checkout .form-control:focus,
            .shop-checkout .form-select:focus {
                border-color: #ff4d8d;
                box-shadow: 0 0 0 3px rgba(255, 77, 141, 0.10);
                outline: none;
            }

            .shop-checkout textarea.form-control {
                height: auto;
                min-height: 120px;
                padding: 1rem 1.25rem;
                resize: vertical;
            }

            .shop-checkout .form-select {
                appearance: none;
                -webkit-appearance: none;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%236d7a96' stroke-width='1.5' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
                background-repeat: no-repeat;
                background-position: right 1.25rem center;
                background-size: 12px;
                padding-right: 3rem;
            }

            /* Override any bootstrap/dzn default-select wrapper styles */
            .shop-checkout .default-select,
            .shop-checkout .nice-select {
                height: 56px !important;
                line-height: 56px !important;
                border: 1.5px solid #e0e4ec !important;
                border-radius: 12px !important;
                background: #ffffff !important;
                font-size: 0.95rem !important;
                font-weight: 500 !important;
                color: #1a1a1a !important;
                padding: 0 1.25rem !important;
                box-shadow: none !important;
            }
            .shop-checkout .nice-select:focus,
            .shop-checkout .nice-select.open {
                border-color: #ff4d8d !important;
                box-shadow: 0 0 0 3px rgba(255, 77, 141, 0.10) !important;
            }
            .shop-checkout .nice-select::after {
                border-color: #6d7a96 !important;
                right: 1.25rem !important;
            }
            .shop-checkout .nice-select .list {
                border-radius: 12px !important;
                border: 1.5px solid #e0e4ec !important;
                box-shadow: 0 8px 24px rgba(0,0,0,0.08) !important;
                margin-top: 4px !important;
            }
            .shop-checkout .nice-select .option {
                font-size: 0.9rem !important;
                font-weight: 500 !important;
                padding: 10px 1.25rem !important;
                min-height: auto !important;
                line-height: 1.6 !important;
            }
            .shop-checkout .nice-select .option:hover,
            .shop-checkout .nice-select .option.selected {
                background: #fff0f5 !important;
                color: #ff4d8d !important;
            }

            /* Checkbox & Radio clean-up */
            .shop-checkout .form-check-input[type="checkbox"] {
                width: 20px;
                height: 20px;
                border: 2px solid #d0d0d0;
                border-radius: 5px;
                cursor: pointer;
                transition: all 0.2s;
            }
            .shop-checkout .form-check-input[type="checkbox"]:checked {
                background-color: #1a1a1a;
                border-color: #1a1a1a;
            }
            .shop-checkout .form-check-input[type="checkbox"]:focus {
                box-shadow: 0 0 0 3px rgba(255, 77, 141, 0.10);
            }
            .shop-checkout .form-check-label {
                font-size: 0.9rem;
                font-weight: 500;
                color: #555;
                cursor: pointer;
                margin-left: 4px;
            }

            /* Section title "Billing details" */
            .shop-checkout .title {
                font-size: 1.1rem;
                font-weight: 700;
                letter-spacing: 0.06em;
                text-transform: uppercase;
                color: #1a1a1a;
            }

            /* Spacing between street address inputs */
            .shop-checkout .form-control.m-b15 {
                margin-bottom: 12px !important;
            }

            /* Checkout Input Overrides - Screenshot Style */
            .shop-checkout {
                --belzzo-primary: #e45792;
                --belzzo-primary-soft: rgba(228, 87, 146, 0.12);
                --belzzo-label: #94a5c5;
                --belzzo-text: #4d5f80;
                --belzzo-heading: #1d2a44;
                --belzzo-border: #e4ebf5;
                --belzzo-surface: #ffffff;
                --belzzo-shadow: 0 18px 45px -30px rgba(16, 24, 40, 0.28);
            }

            .shop-checkout .shop-form {
                background: linear-gradient(180deg, rgba(255, 255, 255, 0.96) 0%, #ffffff 100%);
                border-radius: 32px;
                padding: 2rem;
                box-shadow: 0 24px 60px -44px rgba(228, 87, 146, 0.35);
            }

            .shop-checkout .label-title {
                margin-bottom: 0.85rem;
                font-size: 0.76rem;
                font-weight: 800;
                letter-spacing: 0.18em;
                color: var(--belzzo-label);
                line-height: 1.2;
            }

            .shop-checkout .form-group,
            .shop-checkout .m-b25 {
                margin-bottom: 1.6rem !important;
            }

            .shop-checkout .form-control,
            .shop-checkout .form-select,
            .shop-checkout .default-select,
            .shop-checkout .nice-select {
                min-height: 66px;
                padding: 0 1.55rem;
                border: 1.5px solid var(--belzzo-border) !important;
                border-radius: 26px !important;
                background: var(--belzzo-surface) !important;
                font-size: 1rem !important;
                font-weight: 500 !important;
                color: var(--belzzo-text) !important;
                box-shadow: var(--belzzo-shadow) !important;
                transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.2s ease;
            }

            .shop-checkout .form-control::placeholder,
            .shop-checkout .nice-select .current {
                color: #92a2bd;
                font-weight: 500;
            }

            .shop-checkout .form-control:hover,
            .shop-checkout .form-select:hover,
            .shop-checkout .default-select:hover,
            .shop-checkout .nice-select:hover {
                border-color: #d7e1f0 !important;
            }

            .shop-checkout .form-control:focus,
            .shop-checkout .form-select:focus,
            .shop-checkout .form-control:focus-visible,
            .shop-checkout .form-select:focus-visible,
            .shop-checkout .nice-select:focus,
            .shop-checkout .nice-select.open {
                border-color: var(--belzzo-primary) !important;
                box-shadow: 0 0 0 4px var(--belzzo-primary-soft), 0 18px 36px -24px rgba(228, 87, 146, 0.6) !important;
                outline: none;
            }

            .shop-checkout select,
            .shop-checkout input,
            .shop-checkout textarea {
                outline: none !important;
            }

            .shop-checkout textarea.form-control {
                min-height: 150px;
                padding: 1.25rem 1.55rem;
                border-radius: 30px !important;
            }

            .shop-checkout .form-select {
                display: block;
                width: 100%;
                height: 66px;
                appearance: none;
                -webkit-appearance: none;
                -moz-appearance: none;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%2394a5c5' stroke-width='1.5' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
                background-repeat: no-repeat;
                background-position: right 1.5rem center;
                background-size: 12px;
                padding-right: 3.5rem !important;
                box-sizing: border-box;
            }

            .shop-checkout .default-select,
            .shop-checkout .nice-select {
                display: flex !important;
                align-items: center;
                height: 66px !important;
                width: 100% !important;
                line-height: 66px !important;
                padding: 0 0rem 0 0rem !important;
                float: none !important;
            }

            .shop-checkout .bootstrap-select,
            .shop-checkout .bootstrap-select > .dropdown-toggle,
            .shop-checkout .bootstrap-select > .dropdown-toggle.btn,
            .shop-checkout .bootstrap-select > .dropdown-toggle.btn-light {
                width: 100% !important;
                min-height: 66px !important;
                height: 66px !important;
                border: 1.5px solid var(--belzzo-border) !important;
                border-radius: 26px !important;
                background: var(--belzzo-surface) !important;
                color: var(--belzzo-text) !important;
                box-shadow: var(--belzzo-shadow) !important;
            }

            .shop-checkout .bootstrap-select > .dropdown-toggle {
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                padding: 0 1.55rem !important;
                outline: none !important;
            }

            .shop-checkout .bootstrap-select .filter-option,
            .shop-checkout .bootstrap-select .filter-option-inner,
            .shop-checkout .bootstrap-select .filter-option-inner-inner {
                color: var(--belzzo-text) !important;
                font-size: 1rem !important;
                font-weight: 500 !important;
                line-height: 4.0 !important;
            }

            .shop-checkout .bootstrap-select .dropdown-toggle:focus,
            .shop-checkout .bootstrap-select > select.mobile-device:focus + .dropdown-toggle,
            .shop-checkout .bootstrap-select .dropdown-toggle:active,
            .shop-checkout .bootstrap-select.show > .dropdown-toggle,
            .shop-checkout .bootstrap-select .dropdown-toggle.show {
                border-color: var(--belzzo-primary) !important;
                box-shadow: 0 0 0 4px var(--belzzo-primary-soft), 0 18px 36px -24px rgba(228, 87, 146, 0.6) !important;
                outline: none !important;
            }

            .shop-checkout .bootstrap-select .dropdown-toggle::after {
                border-top-color: #94a5c5 !important;
                border-width: 6px 5px 0 5px !important;
                margin-top: 0 !important;
                margin-right: 2px !important;
            }

            .shop-checkout .nice-select .current {
                display: block;
                width: 100%;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
                line-height: 1.3;
            }

            .shop-checkout .nice-select.open,
            .shop-checkout .nice-select:active {
                transform: none;
            }

            .shop-checkout .nice-select::after {
                border-color: #94a5c5 !important;
                right: 1.6rem !important;
                width: 8px !important;
                height: 8px !important;
                margin-top: -6px !important;
            }

            .shop-checkout .nice-select .list {
                width: 100% !important;
                border-radius: 22px !important;
                border: 1.5px solid var(--belzzo-border) !important;
                box-shadow: 0 24px 50px -34px rgba(16, 24, 40, 0.35) !important;
                margin-top: 0.45rem !important;
                padding: 0.6rem 0 !important;
                overflow: hidden;
            }

            .shop-checkout .nice-select .option {
                font-size: 0.95rem !important;
                font-weight: 600 !important;
                color: var(--belzzo-text) !important;
                padding: 0.8rem 1.4rem !important;
                line-height: 1.4 !important;
            }

            .shop-checkout .nice-select .option:hover,
            .shop-checkout .nice-select .option.selected {
                background: #fdeff4 !important;
                color: var(--belzzo-primary) !important;
            }

            .shop-checkout .form-check-input[type="checkbox"] {
                width: 24px;
                height: 24px;
                margin-top: 0;
                border: 2px solid #dbe5f1;
                border-radius: 50%;
                box-shadow: none;
            }

            .shop-checkout .form-check-input[type="checkbox"]:checked {
                background-color: var(--belzzo-primary);
                border-color: var(--belzzo-primary);
            }

            .shop-checkout .form-check-input[type="checkbox"]:focus {
                box-shadow: 0 0 0 4px var(--belzzo-primary-soft);
            }

            .shop-checkout .form-check-label {
                font-size: 0.95rem;
                font-weight: 600;
                color: #667897;
                margin-left: 0.45rem;
            }

            .shop-checkout .title {
                margin-bottom: 1.75rem;
                font-size: 1.55rem;
                font-weight: 800;
                letter-spacing: 0.04em;
                color: var(--belzzo-heading);
            }

            .shop-checkout .form-control.m-b15 {
                margin-bottom: 1rem !important;
            }

            .shop-checkout .woocommerce-info,
            .shop-checkout .alert,
            .shop-checkout .account-address-box {
                border-radius: 28px !important;
                border: 1.5px solid var(--belzzo-border) !important;
                background: #fff !important;
                box-shadow: var(--belzzo-shadow);
            }

            .shop-checkout .account-address-box {
                padding: 1.5rem !important;
            }

            @media (max-width: 991px) {
                .shop-checkout .shop-form {
                    padding: 1.4rem;
                    border-radius: 26px;
                }

                .shop-checkout .form-control,
                .shop-checkout .form-select,
                .shop-checkout .default-select,
                .shop-checkout .nice-select {
                    min-height: 60px;
                    border-radius: 22px !important;
                }

                .shop-checkout .title {
                    font-size: 1.3rem;
                }
            }

            /* Premium Order Summary Design */
            .belzzo-order-summary {
                background: #ffffff;
                border-radius: 16px;
                padding: 2rem;
                box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
                position: sticky;
                top: 100px;
            }

            .belzzo-order-summary-header {
                margin-bottom: 2rem;
                padding-bottom: 1rem;
                border-bottom: 1px solid #f0f0f0;
            }

            .belzzo-order-summary-header h2 {
                font-size: 1.1rem;
                font-weight: 700;
                letter-spacing: 0.05em;
                text-transform: uppercase;
                color: #1a1a1a;
                margin: 0;
            }

            .belzzo-order-item {
                display: flex;
                gap: 1rem;
                padding: 1.25rem 0;
                border-bottom: 1px solid #f5f5f5;
            }

            .belzzo-order-item:last-of-type {
                border-bottom: none;
            }

            .belzzo-order-item-image {
                flex-shrink: 0;
                width: 80px;
                height: 80px;
                border-radius: 12px;
                background: #f8f8f8;
                overflow: hidden;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .belzzo-order-item-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .belzzo-order-item-details {
                flex: 1;
                display: flex;
                flex-direction: column;
                gap: 0.35rem;
            }

            .belzzo-order-item-name {
                font-size: 1rem;
                font-weight: 600;
                color: #1a1a1a;
                margin: 0;
                line-height: 1.4;
            }

            .belzzo-order-item-variant {
                font-size: 0.75rem;
                font-weight: 600;
                text-transform: uppercase;
                color: #999999;
                letter-spacing: 0.05em;
            }

            .belzzo-order-item-qty {
                font-size: 0.85rem;
                color: #666666;
                margin-top: 0.25rem;
            }

            .belzzo-order-item-price {
                font-size: 1rem;
                font-weight: 600;
                color: #1a1a1a;
                white-space: nowrap;
                align-self: flex-start;
            }

            .belzzo-order-summary-totals {
                margin-top: 1.5rem;
                padding-top: 1.5rem;
                border-top: 1px solid #f0f0f0;
            }

            .belzzo-order-summary-row {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 1rem;
                font-size: 0.95rem;
            }

            .belzzo-order-summary-row:last-child {
                margin-bottom: 0;
            }

            .belzzo-order-summary-label {
                color: #666666;
                font-weight: 500;
                text-transform: uppercase;
                font-size: 0.85rem;
                letter-spacing: 0.03em;
            }

            .belzzo-order-summary-value {
                color: #1a1a1a;
                font-weight: 600;
            }

            .belzzo-order-summary-shipping {
                color: #ff4d8d;
                font-style: italic;
                font-size: 0.9rem;
                font-weight: 500;
            }

            .belzzo-order-summary-total {
                margin-top: 1.5rem;
                padding-top: 1.5rem;
                border-top: 2px solid #f0f0f0;
            }

            .belzzo-order-summary-total .belzzo-order-summary-label {
                font-size: 0.9rem;
                font-weight: 600;
                color: #1a1a1a;
            }

            .belzzo-order-summary-total .belzzo-order-summary-value {
                font-size: 1.75rem;
                font-weight: 700;
                color: #1a1a1a;
            }

            .belzzo-order-summary-currency {
                font-size: 0.75rem;
                color: #999999;
                font-weight: 500;
                text-transform: uppercase;
                letter-spacing: 0.1em;
                margin-top: 0.25rem;
            }

            .belzzo-promo-section {
                margin-top: 1.5rem;
                padding-top: 1.5rem;
                border-top: 1px solid #070606;
            }

            .belzzo-promo-form {
                display: flex;
                gap: 0.75rem;
            }

            .belzzo-promo-input {
                flex: 1;
                height: 48px;
                padding: 0 1rem;
                border: 1px solid #e0e0e0;
                border-radius: 8px;
                font-size: 0.9rem;
                transition: all 0.2s;
                background: #f9f9f9;
            }

            .belzzo-promo-input:focus {
                outline: none;
                border-color: #1a1a1a;
                background: #ffffff;
            }

            .belzzo-promo-input::placeholder {
                color: #aaaaaa;
            }

            .belzzo-promo-button {
                height: 48px;
                padding: 0 1.75rem;
                background: #1a1a1a;
                color: #ffffff;
                border: none;
                border-radius: 8px;
                font-size: 0.85rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                cursor: pointer;
                transition: all 0.3s;
            }

            .belzzo-promo-button:hover {
                background: #333333;
                transform: translateY(-1px);
            }

            .belzzo-promo-button:active {
                transform: translateY(0);
            }

            /* Responsive */
            @media (max-width: 1199.98px) {
                .belzzo-order-summary {
                    position: static;
                    margin-top: 2rem;
                }
            }

            @media (max-width: 575.98px) {
                .belzzo-order-summary {
                    padding: 1.5rem;
                }

                .belzzo-order-item-image {
                    width: 60px;
                    height: 60px;
                }

                .belzzo-order-item-name {
                    font-size: 0.9rem;
                }

                .belzzo-order-summary-total .belzzo-order-summary-value {
                    font-size: 1.5rem;
                }

                .belzzo-promo-form {
                    flex-direction: column;
                }

                .belzzo-promo-button {
                    width: 100%;
                }
            }

            /* Payment & Delivery Sections - Premium Design */
            .belzzo-section-title {
                font-size: 1.1rem;
                font-weight: 700;
                letter-spacing: 0.05em;
                text-transform: uppercase;
                color: #1a1a1a;
                margin-bottom: 1.5rem;
                margin-top: 2rem;
            }

            .belzzo-payment-section,
            .belzzo-delivery-section {
                margin-bottom: 2rem;
            }

            .dz-accordion.accordion-sm .accordion-item {
                border: 2px solid #e8e8e8;
                border-radius: 12px;
                margin-bottom: 1rem;
                overflow: hidden;
                transition: all 0.3s ease;
                background: #ffffff;
            }

            .dz-accordion.accordion-sm .accordion-item:hover {
                border-color: #1a1a1a;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
            }

            .dz-accordion.accordion-sm .accordion-header .accordion-button {
                padding: 1.25rem 1.5rem;
                background: #ffffff;
                border: none;
                box-shadow: none;
                display: flex;
                align-items: center;
                gap: 1rem;
            }

            .dz-accordion.accordion-sm .accordion-button:not(.collapsed) {
                background: #fafafa;
                box-shadow: none;
            }

            .dz-accordion.accordion-sm .accordion-button::after {
                display: none;
            }

            .dz-accordion.accordion-sm .form-check-input.radio {
                width: 20px;
                height: 20px;
                margin: 0;
                border: 2px solid #d0d0d0;
                cursor: pointer;
                transition: all 0.2s;
            }

            .dz-accordion.accordion-sm .form-check-input.radio:checked {
                background-color: #1a1a1a;
                border-color: #1a1a1a;
            }

            .dz-accordion.accordion-sm .form-check-input.radio:hover {
                border-color: #1a1a1a;
            }

            .dz-accordion.accordion-sm .form-check-label {
                font-size: 1rem;
                font-weight: 600;
                color: #1a1a1a;
                cursor: pointer;
                margin: 0;
                letter-spacing: 0.02em;
            }

            .dz-accordion.accordion-sm .accordion-body {
                padding: 0 1.5rem 1.25rem 1.5rem;
                background: #fafafa;
                font-size: 0.9rem;
                color: #666666;
                line-height: 1.6;
            }

            .dz-accordion.accordion-sm .accordion-body p {
                margin: 0;
            }

            /* Delivery Method Label */
            .belzzo-delivery-label {
                font-size: 0.95rem;
                font-weight: 600;
                color: #1a1a1a;
                margin-bottom: 1rem;
                letter-spacing: 0.02em;
            }

            .belzzo-delivery-label span {
                color: #ff4d8d;
            }

            /* Privacy Policy Text */
            .belzzo-privacy-text {
                font-size: 0.85rem;
                color: #666666;
                line-height: 1.7;
                margin: 2rem 0 1.5rem;
            }

            .belzzo-privacy-text a {
                color: #1a1a1a;
                text-decoration: underline;
                font-weight: 600;
                transition: color 0.2s;
            }

            .belzzo-privacy-text a:hover {
                color: #ff4d8d;
            }

            /* Terms Checkbox */
            .belzzo-terms-wrapper {
                margin-bottom: 1.5rem;
            }

            .belzzo-terms-checkbox {
                display: flex;
                align-items: flex-start;
                gap: 0.75rem;
            }

            .belzzo-terms-checkbox input[type="checkbox"] {
                width: 20px;
                height: 20px;
                margin-top: 0.15rem;
                cursor: pointer;
                border: 2px solid #d0d0d0;
                border-radius: 4px;
                transition: all 0.2s;
            }

            .belzzo-terms-checkbox input[type="checkbox"]:checked {
                background-color: #1a1a1a;
                border-color: #1a1a1a;
            }

            .belzzo-terms-checkbox input[type="checkbox"]:hover {
                border-color: #1a1a1a;
            }

            .belzzo-terms-checkbox label {
                font-size: 0.9rem;
                color: #666666;
                line-height: 1.6;
                cursor: pointer;
                user-select: none;
            }

            /* Place Order Button */
            .belzzo-place-order {
                width: 100%;
                height: 56px;
                background: #1a1a1a;
                color: #ffffff;
                border: none;
                border-radius: 8px;
                font-size: 0.95rem;
                font-weight: 700;
                letter-spacing: 0.1em;
                text-transform: uppercase;
                cursor: pointer;
                transition: all 0.3s ease;
                display: flex;
                align-items: center;
                justify-content: center;
                text-decoration: none;
            }

            .belzzo-place-order:hover {
                background: #2a2a2a;
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
                color: #ffffff;
            }

            .belzzo-place-order:active {
                transform: translateY(0);
            }

            /* Responsive Adjustments */
            @media (max-width: 767.98px) {
                .belzzo-section-title {
                    font-size: 1rem;
                    margin-top: 1.5rem;
                }

                .dz-accordion.accordion-sm .accordion-header .accordion-button {
                    padding: 1rem;
                }

                .dz-accordion.accordion-sm .accordion-body {
                    padding: 0 1rem 1rem 1rem;
                }

                .belzzo-place-order {
                    height: 52px;
                    font-size: 0.9rem;
                }
            }
        </style>
        <!-- inner page banner End-->
        <div class="content-inner-1">
            <div class="container">
                <div class="row shop-checkout">
                    <div class="col-xl-8">
                        <div class="row">
                            @foreach ($ShippingAddressData as $row)
                                @if ($row->address_type == 'SA')
                                    <div class="col-md-6 m-b30 position-relative">
                                        <div class="account-address-box address-card position-relative border p-3 rounded">
                                            {{-- Radio button at top right --}}
                                            <div class="position-absolute top-0 end-0 p-2">
                                                <input type="radio" name="selected_address{{ $row->address_type }}"
                                                    value="{{ $row->address_id }}"
                                                    onchange="SelectShippingAddress('{{ $row->address_type }}')"
                                                    style="width: 30px; height: 30px; cursor: pointer;">
                                            </div>

                                            <div class="">
                                                <h6 class="mb-3">
                                                    {{ $row->address_type == 'SA' ? 'Shipping' : 'Billing' }} Address
                                                </h6>
                                                <ul class="mb-0">
                                                    <li>{{ $row->first_name . ' ' . $row->last_name }}</li>
                                                    <li>{{ $row->street_address_1 . ' ' . $row->street_address_2 . ' ' . $row->city . ' ' . $row->state . ' ' . $row->country }}
                                                    </li>
                                                    <li>Mo. {{ $row->phone_no }}</li>
                                                    <li>{{ $row->email_address }}</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        <h4 class="title m-b15">Billing details</h4>
                        <form class="row">
                            <div class="col-md-6">
                                <div class="form-group m-b25">
                                    <label class="label-title">First Name</label>
                                    <input name="FirstName" id="FirstName" required=""
                                        placeholder="Enter Your First Name" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group m-b25">
                                    <label class="label-title">Last Name</label>
                                    <input name="LastName" id="LastName" required="" placeholder="Enter Your Last Name"
                                        class="form-control">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group m-b25">
                                    <label class="label-title">Company name (optional)</label>
                                    <input name="CompanyName" id="CompanyName" required=""
                                        placeholder="Enter Company Name" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="m-b25">
                                    <label class="label-title">Country / Region *</label>
                                    <select class="default-select form-select w-100" id="CountryName" name="CountryName"
                                        readonly>
                                        <option value="India" selected>India</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group m-b25">
                                    <label class="label-title">Street address *</label>
                                    <input name="HouseNumber" id="HouseNumber" required="" class="form-control m-b15"
                                        placeholder="House number and street name">
                                    <input name="ApartmentName" id="ApartmentName" required="" class="form-control"
                                        placeholder="Apartment, suite, unit, etc. (optional)">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="m-b25">
                                    <label class="label-title">Town / City *</label>
                                    <input name="TownCityName" id="TownCityName" required="" class="form-control"
                                        placeholder="Enter Town / City">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="m-b25">
                                    <label class="label-title">State *</label>
                                    <select id="StateName" name="StateName" class="default-select form-select w-100">
                                        <option value="" selected>-- Select State --</option>
                                        <option value="Andhra Pradesh">Andhra Pradesh</option>
                                        <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                        <option value="Assam">Assam</option>
                                        <option value="Bihar">Bihar</option>
                                        <option value="Chhattisgarh">Chhattisgarh</option>
                                        <option value="Goa">Goa</option>
                                        <option value="Gujarat">Gujarat</option>
                                        <option value="Haryana">Haryana</option>
                                        <option value="Himachal Pradesh">Himachal Pradesh</option>
                                        <option value="Jharkhand">Jharkhand</option>
                                        <option value="Karnataka">Karnataka</option>
                                        <option value="Kerala">Kerala</option>
                                        <option value="Madhya Pradesh">Madhya Pradesh</option>
                                        <option value="Maharashtra">Maharashtra</option>
                                        <option value="Manipur">Manipur</option>
                                        <option value="Meghalaya">Meghalaya</option>
                                        <option value="Mizoram">Mizoram</option>
                                        <option value="Nagaland">Nagaland</option>
                                        <option value="Odisha">Odisha</option>
                                        <option value="Punjab">Punjab</option>
                                        <option value="Rajasthan">Rajasthan</option>
                                        <option value="Sikkim">Sikkim</option>
                                        <option value="Tamil Nadu">Tamil Nadu</option>
                                        <option value="Telangana">Telangana</option>
                                        <option value="Tripura">Tripura</option>
                                        <option value="Uttar Pradesh">Uttar Pradesh</option>
                                        <option value="Uttarakhand">Uttarakhand</option>
                                        <option value="West Bengal">West Bengal</option>
                                        <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands
                                        </option>
                                        <option value="Chandigarh">Chandigarh</option>
                                        <option value="Dadra and Nagar Haveli and Daman and Diu">Dadra and Nagar Haveli and
                                            Daman and Diu</option>
                                        <option value="Delhi">Delhi</option>
                                        <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                                        <option value="Ladakh">Ladakh</option>
                                        <option value="Lakshadweep">Lakshadweep</option>
                                        <option value="Puducherry">Puducherry</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group m-b25">
                                    <label class="label-title">ZIP Code *</label>
                                    <input name="ZipCode" id="ZipCode" required="" placeholder="Enter Zip Code"
                                        class="form-control">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group m-b25">
                                    <label class="label-title">Phone *</label>
                                    <input name="PhoneNo" id="PhoneNo" required="" placeholder="Enter Phone No."
                                        class="form-control">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group m-b25">
                                    <label class="label-title">Email address *</label>
                                    <input name="EmailAddress" id="EmailAddress" required=""
                                        placeholder="Enter Email Address" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-12 m-b25">
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="form-check-input" id="BillingAddress"
                                            name="BillingAddress" onchange="SelectBillingAddressDiffrent()">
                                        <label class="form-check-label" for="BillingAddress">Use a different address for
                                            billing?</label>
                                    </div>
                                </div>
                            </div>



                            <div class="col-md-12 m-b25" id="BillingAddressSection">
                                <div class="row">
                                    @if (!empty($BillingAddressData) && count($BillingAddressData) > 0)
                                        @foreach ($BillingAddressData as $row)
                                            @if ($row->address_type == 'BA')
                                                <div class="col-md-6 m-b30 position-relative">
                                                    <div
                                                        class="account-address-box address-card position-relative border p-3 rounded">
                                                        {{-- Radio button at top right --}}
                                                        <div class="position-absolute top-0 end-0 p-2">
                                                            <input type="radio"
                                                                name="billing_address{{ $row->address_type }}"
                                                                value="{{ $row->address_id }}"
                                                                onchange="SelectBillingAddress('{{ $row->address_type }}')"
                                                                style="width: 30px; height: 30px; cursor: pointer;">
                                                        </div>

                                                        <div class="">
                                                            <h6 class="mb-3">
                                                                {{ $row->address_type == 'SA' ? 'Shipping' : 'Billing' }}
                                                                Address
                                                            </h6>
                                                            <ul class="mb-0">
                                                                <li>{{ $row->first_name . ' ' . $row->last_name }}</li>
                                                                <li>{{ $row->street_address_1 . ' ' . $row->street_address_2 . ' ' . $row->city . ' ' . $row->state . ' ' . $row->country }}
                                                                </li>
                                                                <li>Mo. {{ $row->phone_no }}</li>
                                                                <li>{{ $row->email_address }}</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    @else
                                        <div class="col-md-12 mb-1">
                                            <a href="{{ config('app.url') }}dashboard/add-billing-address"><i
                                                    class="fa fa-plus"></i> Add Billing
                                                Address</a>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-12 m-b25">
                                <div class="form-group">
                                    <label class="label-title">Order notes (optional)</label>
                                    <textarea id="OrderNotes" name="OrderNotes" placeholder="Notes about your order, e.g. special notes for delivery."
                                        class="form-control" cols="90" rows="5" required="required"></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-xl-4 side-bar">
                        <div class="belzzo-order-summary">
                            <!-- Header -->
                            <div class="belzzo-order-summary-header">
                                <h2>Order Summary</h2>
                            </div>

                            <!-- Order Items -->
                            <div class="belzzo-order-items">
                                @foreach ($CartData as $row)
                                    <div class="belzzo-order-item">
                                        <div class="belzzo-order-item-image">
                                            <img src="{{ config('app.url') }}resources/assets/upload/product_img/{{ $row->image_nm }}"
                                                alt="{{ $row->product_nm }}"
                                                onerror="this.src='https://via.placeholder.com/80x80/f8f8f8/666666?text=No+Image'">
                                        </div>
                                        <div class="belzzo-order-item-details">
                                            <h3 class="belzzo-order-item-name">{{ $row->product_nm }}</h3>
                                            <div class="belzzo-order-item-variant">
                                                {{ strtoupper($row->color_nm) }} / {{ strtoupper($row->size) }}
                                            </div>
                                            <div class="belzzo-order-item-qty">QTY: {{ $row->qty }}</div>
                                        </div>
                                        <div class="belzzo-order-item-price">
                                            &#8377;{{ number_format($row->qty * $row->sell_price, 2) }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Order Totals -->
                            <div class="belzzo-order-summary-totals">
                                <div class="belzzo-order-summary-row">
                                    <span class="belzzo-order-summary-label">Subtotal</span>
                                    <span
                                        class="belzzo-order-summary-value">&#8377;{{ number_format($totalAmt, 2) }}</span>
                                </div>

                                @if ($discountAmt > 0)
                                    <div class="belzzo-order-summary-row">
                                        <span class="belzzo-order-summary-label">Discount</span>
                                        <span class="belzzo-order-summary-value"
                                            style="color: #ff4d8d;">-&#8377;{{ number_format($discountAmt, 2) }}</span>
                                    </div>
                                @endif

                                <div class="belzzo-order-summary-row">
                                    <span class="belzzo-order-summary-label">Shipping</span>
                                    <span
                                        class="belzzo-order-summary-value shipping-charges belzzo-order-summary-shipping">
                                        Calculated in next step
                                    </span>
                                </div>

                                <div class="belzzo-order-summary-row">
                                    <span class="belzzo-order-summary-label">Taxes</span>
                                    <span class="belzzo-order-summary-value">&#8377;0.00</span>
                                </div>

                                <!-- Total -->
                                <div class="belzzo-order-summary-total">
                                    <div class="belzzo-order-summary-row">
                                        <span class="belzzo-order-summary-label">Total</span>
                                        <div style="text-align: right;">
                                            <div class="belzzo-order-summary-value total-price-of-order">
                                                &#8377;{{ number_format($PayTotalAmt, 2) }}
                                            </div>
                                            <div class="belzzo-order-summary-currency">INR</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Promo Code -->
                            <div class="belzzo-promo-section">
                                <form class="belzzo-promo-form" onsubmit="event.preventDefault();">
                                    <input type="text" class="belzzo-promo-input" placeholder="Coupon code"
                                        id="promoCodeInput"
                                        value="{{ isset($applied_coupon_code) ? $applied_coupon_code : '' }}">
                                    @if (!empty($applied_coupon_code))
                                        <button type="button" id="promoApplyBtn" class="belzzo-promo-button" onclick="removeCoupon()">Remove</button>
                                    @else
                                        <button type="button" id="promoApplyBtn" class="belzzo-promo-button" onclick="applyCoupon()">Apply</button>
                                    @endif
                                </form>
                                @if (!empty($applied_coupon_code))
                                    <small id="PromoCodeMsg" style="color:green; display:block; margin-top:0.5rem;">Coupon applied: {{ $applied_coupon_code }}</small>
                                @else
                                    <small id="PromoCodeMsg" style="display:none; margin-top:0.5rem;"></small>
                                @endif
                            </div>

                            <!-- Hidden Inputs -->
                            @php
                                $cartIds = $CartData->pluck('cart_id')->implode(',');
                            @endphp
                            <input type="hidden" name="cart_ids" id="cart_ids" value="{{ $cartIds }}">
                            <input type="hidden" name="sub_total" id="sub_total" value="{{ $totalAmt }}">
                            <input type="hidden" name="total_pay_amt" id="total_pay_amt" value="{{ $PayTotalAmt }}">
                            <input type="hidden" name="discount_amt" id="discount_amt" value="{{ $discountAmt }}">
                            <input type="hidden" id="coupon_code_id" name="coupon_code_id"
                                value="{{ $coupon_code }}">
                            <input type="hidden" id="delivery_charges" name="delivery_charges">
                        </div>

                        <!-- Payment Methods -->
                        <div class="belzzo-payment-section">
                            <h4 class="belzzo-section-title">Payment Method</h4>

                            <div class="accordion dz-accordion accordion-sm" id="accordionFaq1">
                                <div class="accordion-item">
                                    <div class="accordion-header" id="heading1">
                                        <div class="accordion-button collapsed custom-control custom-checkbox border-0"
                                            data-bs-toggle="collapse" data-bs-target="#collapse1" role="navigation"
                                            aria-expanded="true" aria-controls="collapse1">
                                            <input class="form-check-input radio" type="radio" value="Pre-paid"
                                                name="flexRadioDefault" id="flexRadioDefault3">
                                            <label class="form-check-label" for="flexRadioDefault3">
                                                RazorPay
                                            </label>
                                        </div>
                                    </div>
                                    <div id="collapse1" class="accordion-collapse collapse show"
                                        aria-labelledby="heading1" data-bs-parent="#accordionFaq1">
                                        <div class="accordion-body">
                                            <p class="m-b0">Make your payment directly into our bank account. Please use
                                                your Order ID as the payment reference. Your order will not be shipped until
                                                the funds have cleared in our account.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <div class="accordion-header" id="heading2">
                                        <div class="accordion-button collapsed custom-control custom-checkbox border-0"
                                            data-bs-toggle="collapse" data-bs-target="#collapse2" role="navigation"
                                            aria-expanded="true" aria-controls="collapse2">
                                            <input class="form-check-input radio" value="COD" type="radio"
                                                name="flexRadioDefault" id="flexRadioDefault5">
                                            <label class="form-check-label" for="flexRadioDefault5">
                                                Cash on delivery
                                            </label>
                                        </div>
                                    </div>
                                    <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="collapse2"
                                        data-bs-parent="#accordionFaq1">
                                        <div class="accordion-body">
                                            <p class="m-b0">Make your payment directly into our bank account. Please use
                                                your Order ID as the payment reference. Your order will not be shipped until
                                                the funds have cleared in our account.</p>
                                        </div>
                                    </div>
                                </div>
                                 <div class="accordion-item">
                                        <div class="accordion-header" id="heading3">
                                            <div class="accordion-button collapsed custom-control custom-checkbox border-0"
                                                data-bs-toggle="collapse" data-bs-target="#collapse3" role="navigation"
                                                aria-expanded="true" aria-controls="collapse3">
                                                <input class="form-check-input radio" type="radio" value="Pre-paid" name="flexRadioDefault"
                                                    id="flexRadioDefault4">
                                                <label class="form-check-label" for="flexRadioDefault4">
                                                    Paypal
                                                </label>
                                                <img src="{{ config('app.url') }}resources/assets/images/shop/payment.jpg"
                                                    alt="/">
                                                <a href="javascript:void(0);">What is PayPal?</a>
                                            </div>
                                        </div>
                                        <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3"
                                            data-bs-parent="#accordionFaq1">
                                            <div class="accordion-body">
                                                <p class="m-b0">Make your payment directly into our bank account. Please use
                                                    your Order ID as the payment reference. Your order will not be shipped until
                                                    the funds have cleared in our account.</p>
                                            </div>
                                        </div>
                                    </div>
                            </div>

                            <div class="belzzo-delivery-section">
                                <h4 class="belzzo-section-title">Delivery Method</h4>
                                <p class="belzzo-delivery-label">
                                    Select delivery method <span>*</span>
                                </p>

                                <div class="accordion dz-accordion accordion-sm" id="accordionDelivery">

                                    <!-- STANDARD DELIVERY -->
                                    <div class="accordion-item">
                                        <div class="accordion-header" id="headingStandard">
                                            <div class="accordion-button collapsed custom-control custom-checkbox border-0"
                                                data-bs-toggle="collapse" data-bs-target="#collapseStandard"
                                                role="navigation" aria-expanded="true" aria-controls="collapseStandard">

                                                <input class="form-check-input radio" type="radio"
                                                    name="delivery_method" id="deliveryStandard" value="standard"
                                                    checked>

                                                <label class="form-check-label standard-delivery_method-charges"
                                                    for="deliveryStandard">
                                                    Standard Delivery
                                                </label>
                                            </div>
                                        </div>

                                        <div id="collapseStandard" class="accordion-collapse collapse show"
                                            aria-labelledby="headingStandard" data-bs-parent="#accordionDelivery">
                                            <div class="accordion-body">
                                                <p class="m-b0">
                                                    Delivery within 4–7 working days. Suitable for regular shipments.
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- EXPRESS DELIVERY -->
                                    <div class="accordion-item">
                                        <div class="accordion-header" id="headingExpress">
                                            <div class="accordion-button collapsed custom-control custom-checkbox border-0"
                                                data-bs-toggle="collapse" data-bs-target="#collapseExpress"
                                                role="navigation" aria-expanded="false" aria-controls="collapseExpress">

                                                <input class="form-check-input radio" type="radio"
                                                    name="delivery_method" id="deliveryExpress" value="express">

                                                <label class="form-check-label express-delivery_method-charges"
                                                    for="deliveryExpress">
                                                    Express Delivery
                                                </label>
                                            </div>
                                        </div>

                                        <div id="collapseExpress" class="accordion-collapse collapse"
                                            aria-labelledby="headingExpress" data-bs-parent="#accordionDelivery">
                                            <div class="accordion-body">
                                                <p class="m-b0">
                                                    Faster delivery within 2–3 working days (additional charges apply).
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- Privacy Policy -->
                            <p class="belzzo-privacy-text">
                                Your personal data will be used to process your order, support your
                                experience throughout this website, and for other purposes described in our
                                <a href="javascript:void(0);">privacy policy</a>.
                            </p>

                            <!-- Terms and Conditions -->
                            <div class="belzzo-terms-wrapper">
                                <div class="belzzo-terms-checkbox">
                                    <input type="checkbox" id="TermsAndConditions" name="TermsAndConditions">
                                    <label for="TermsAndConditions" id="TermsAndConditionsLabel">
                                        I have read and agree to the website terms and conditions
                                    </label>
                                </div>
                            </div>

                            <!-- Hidden Inputs -->
                            <input type="hidden" id="ShippingAddressId" name="ShippingAddressId">
                            <input type="hidden" id="BillingAddressId" name="BillingAddressId">

                            <!-- Place Order Button -->
                            <a href="javascript:void(0);" class="belzzo-place-order" onclick="PlaceOrder()">
                                Place Order
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

       @include('components.features-section')
		

    <script>
        function SelectBillingAddress(address_typ) {
            let selectedAddress = document.querySelector('input[name="billing_address' + address_typ + '"]:checked');
            if (selectedAddress) {
                let addressId = selectedAddress.value;
                document.getElementById("BillingAddressId").value = addressId;
            } else {
                console.log("No address selected.");
            }
        }

        function applyCoupon() {
            const promoInput = document.getElementById('promoCodeInput');
            const promoCode = promoInput.value.trim();

            if (!promoCode) {
                alert('Please enter a promo code');
                return;
            }

            LoaderShow();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + 'coupon-code-action',
                data: {
                    coupon_code: promoCode,
                    sub_total: $('#sub_total').val(),
                    user_id: document.getElementById('user_id') ? document.getElementById('user_id').value : ''
                },
                dataType: "json",
                success: function(response) {
                    LoaderHide();
                    if (response.status == '1') {
                        try { sessionStorage.setItem('coupon_code', promoCode); } catch (e) {}

                        // Update hidden inputs
                        $('#discount_amt').val(parseFloat(response.discount_amount).toFixed(2));
                        $('#total_pay_amt').val(parseFloat(response.payable_amount).toFixed(2));
                        $('#coupon_code_id').val(response.coupon_code_id);

                        // Update UI totals
                        $('.total-price-of-order').text('₹' + parseFloat(response.payable_amount).toFixed(2));
                        document.getElementById('PromoCodeMsg').style.display = 'block';
                        document.getElementById('PromoCodeMsg').style.color = 'green';
                        document.getElementById('PromoCodeMsg').innerText = 'Coupon applied: ' + promoCode;

                        // Insert or update discount row in order summary (handle server-rendered or injected rows)
                        try {
                            var totalsContainer = document.querySelector('.belzzo-order-summary-totals');
                            var discountAmt = parseFloat(response.discount_amount || 0).toFixed(2);
                            if (totalsContainer) {
                                var rows = Array.from(totalsContainer.querySelectorAll('.belzzo-order-summary-row'));

                                // Try to find existing discount row by label text
                                var existingDiscountRow = rows.find(function(r) {
                                    var label = r.querySelector('.belzzo-order-summary-label');
                                    return label && label.innerText.trim().toLowerCase() === 'discount';
                                });

                                // Build value span
                                var valueHtml = '<span class="belzzo-order-summary-value" id="discountValue" style="color:#ff4d8d">-&#8377;' + parseFloat(discountAmt).toFixed(2) + '</span>';

                                if (existingDiscountRow) {
                                    // update the value element if present, otherwise set innerHTML
                                    var valEl = existingDiscountRow.querySelector('.belzzo-order-summary-value');
                                    if (valEl) {
                                        valEl.innerText = '-₹' + parseFloat(discountAmt).toFixed(2);
                                    } else {
                                        existingDiscountRow.innerHTML = '<span class="belzzo-order-summary-label">Discount</span>' + valueHtml;
                                    }
                                    existingDiscountRow.style.display = 'flex';
                                } else {
                                    // find shipping row to insert before it, fallback to totalsContainer
                                    var shippingRow = rows.find(function(r) {
                                        var label = r.querySelector('.belzzo-order-summary-label');
                                        return label && label.innerText.trim().toLowerCase() === 'shipping';
                                    });

                                    var div = document.createElement('div');
                                    div.className = 'belzzo-order-summary-row';
                                    div.id = 'discountRow';
                                    div.innerHTML = '<span class="belzzo-order-summary-label">Discount</span>' + valueHtml;

                                    if (shippingRow && shippingRow.parentNode) {
                                        shippingRow.parentNode.insertBefore(div, shippingRow);
                                    } else {
                                        totalsContainer.insertBefore(div, totalsContainer.firstChild);
                                    }
                                }
                            }
                        } catch (e) {
                            console.error('Discount row update error', e);
                        }

                        // Change Apply button to Remove
                        var btn = document.getElementById('promoApplyBtn');
                        if (btn) {
                            btn.innerText = 'Remove';
                            btn.onclick = removeCoupon;
                        }

                        alert(response.message);
                    } else {
                        alert(response.message);
                    }
                },
                error: function() {
                    LoaderHide();
                    alert('Failed to apply coupon. Please try again.');
                }
            });
        }

        function removeCoupon() {
            LoaderShow();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.post(base_url + 'remove-coupon-action', {}, function(resp) {
                LoaderHide();
                    if (resp && resp.status == 1) {
                    try { sessionStorage.removeItem('coupon_code'); } catch (e) {}
                    // Reset inputs and UI
                    $('#promoCodeInput').val('');
                    $('#discount_amt').val('0');
                    $('#total_pay_amt').val($('#sub_total').val());
                    $('#coupon_code_id').val(0);
                    $('.total-price-of-order').text('₹' + parseFloat($('#sub_total').val()).toFixed(2));
                    $('#PromoCodeMsg').hide();

                    // Remove discount row(s) if exists (handle server-rendered and injected rows)
                    try {
                        var totalsContainer = document.querySelector('.belzzo-order-summary-totals');
                        if (totalsContainer) {
                            var rows = Array.from(totalsContainer.querySelectorAll('.belzzo-order-summary-row'));
                            rows.forEach(function(r) {
                                var label = r.querySelector('.belzzo-order-summary-label');
                                if (label && label.innerText.trim().toLowerCase() === 'discount') {
                                    if (r.parentNode) r.parentNode.removeChild(r);
                                }
                            });
                        } else {
                            var discountRowEl = document.getElementById('discountRow');
                            if (discountRowEl && discountRowEl.parentNode) {
                                discountRowEl.parentNode.removeChild(discountRowEl);
                            }
                        }
                    } catch (e) {}

                    var btn = document.getElementById('promoApplyBtn');
                    if (btn) {
                        btn.innerText = 'Apply';
                        btn.onclick = applyCoupon;
                    }

                    alert(resp.message);
                } else {
                    alert(resp.message || 'Failed to remove coupon');
                }
            }, 'json').fail(function() {
                LoaderHide();
                alert('Failed to remove coupon. Please try again.');
            });
        }


        function SelectBillingAddressDiffrent() {
            var BillingAddress = document.getElementById("BillingAddress");

            if (BillingAddress.checked == true) {
                document.getElementById("BillingAddressSection").style.display = "block";
            } else {
                document.getElementById("BillingAddressSection").style.display = "none";
            }
        }


        function SelectShippingAddress(address_typ) {
            let selectedAddress = document.querySelector('input[name="selected_address' + address_typ + '"]:checked');
            if (selectedAddress) {
                let addressId = selectedAddress.value;
                console.log("Selected Address ID:", addressId);

                var data = {
                    'address_id': addressId,
                    'flag': 'Fetch-Shipping-Address'
                }

                LoaderShow()

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: base_url + 'order-action',
                    data: data,
                    dataType: "json",
                    success: function(response) {
                        LoaderHide()
                        if (response.status == 1) {
                            var data = response.data;


                            document.getElementById("FirstName").value = data.first_name;
                            document.getElementById("LastName").value = data.last_name;
                            document.getElementById("CompanyName").value = data.company_name;
                            document.getElementById("CountryName").value = data.country;
                            document.getElementById("HouseNumber").value = data.street_address_1;
                            document.getElementById("ApartmentName").value = data.street_address_2;
                            document.getElementById("TownCityName").value = data.city;
                            // document.getElementById("StateName").value = data.state;
                            document.getElementById("ZipCode").value = data.pincode;
                            document.getElementById("PhoneNo").value = data.phone_no;
                            document.getElementById("EmailAddress").value = data.email_address;
                            $('#StateName').selectpicker('val', data.state);


                            document.getElementById("ShippingAddressId").value = addressId;
                            document.getElementById('ZipCode').dispatchEvent(new Event('keyup'));;
                            getShippingCharge();

                        } else {

                            alert(response.message);
                        }
                    }
                });
            } else {
                console.log("No address selected.");
            }
        }



        // document.addEventListener('DOMContentLoaded', function () {

        const zipInput = document.getElementById('ZipCode');
        const paymentRadios = document.querySelectorAll('input[name="flexRadioDefault"]');

        // Events
        // zipInput.addEventListener('keyup', 

        // const options = {method: 'GET', headers: {Authorization: 'Token cedd76b0ea654133c5aad191111453e01afcef29'}};

        // fetch('https://staging-express.delhivery.com/c/api/pin-codes/json/?filter_codes=194103', options)
        // .then(res => res.json())
        // .then(res => console.log(res))
        // .catch(err => console.error(err));

        // getShippingCharge);

        zipInput.addEventListener('keyup', function() {

            const pincode = zipInput.value.trim();

            // 6 digit pincode check
            if (pincode.length !== 6) {
                return;
            }

            const options = {
                method: 'GET',
                // headers: {
                //     'Authorization': 'Token cedd76b0ea654133c5aad191111453e01afcef29'
                // }
            };

            fetch(
                    `${base_url}api/check-availablity?pincode=${pincode}`,
                    options
                )
                .then(res => res.json())
                .then(res => {
                    console.log(res);

                    // Agar serviceable ho to shipping charge nikalo
                    if (res.data.delivery_codes && res.data.delivery_codes.length > 0) {
                        getShippingCharge(); // 👈 tumhara existing function
                    } else {
                        alert('given Pincode is Not available for delivery')
                    }
                })
                .catch(err => console.error('Pincode API error:', err));
        });
        // zipInput.addEventListener('change', getShippingCharge);

        paymentRadios.forEach(radio => {
            radio.addEventListener('change', getShippingCharge);
        });

        function getShippingCharge() {

            const pincode = zipInput.value.trim();
            const paymentRadio = document.querySelector('input[name="flexRadioDefault"]:checked');

            // Basic validation
            if (pincode.length !== 6 || !paymentRadio) {
                return;
            }
            LoaderShow();


            const payment_type = paymentRadio.value; // COD / Pre-paid

            const payload = {
                pincode: pincode,
                payment_type: payment_type
            };

            fetch(`${base_url}api/get-shipping-charge-pincode`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document
                            .querySelector('meta[name="csrf-token"]')
                            .getAttribute('content')
                    },
                    body: JSON.stringify(payload)
                })
                .then(response => response.json())
                .then(result => {

                    if (!result.success) {
                        alert('Unable to calculate shipping charge');
                        LoaderHide();
                        return;
                    }

                    console.log("Standard=>", document.querySelector(".standard-delivery_method-charges"));
                    console.log("Express=>", document.querySelector(".express-delivery_method-charges"));
                    document.querySelector(".standard-delivery_method-charges").innerText = "Standard Delivery(₹" +
                        result.data.standard.total_amount + ")";
                    document.querySelector(".express-delivery_method-charges").innerText = "Express Delivery(₹" + result
                        .data.express.total_amount + ")";

                    LoaderHide();

                    //    shipping-charges total_pay_amt total-price-of-order

                    const orderTotal = parseFloat(document.getElementById('total_pay_amt').value) || 0;
                    const shippingAmt = parseFloat(result.data.standard.total_amount) || 0;

                    const finalTotal = orderTotal + shippingAmt;

                    document.querySelector('.total-price-of-order').innerText =
                        "₹" + finalTotal.toFixed(2);
                    document.querySelector('.shipping-charges').innerText = "₹" + result.data.standard.total_amount;
                    //    document.querySelector('.total-price-of-order').innerText="₹"+parseFloat(document.getElementById('total_pay_amt').value)+parseFloat(result.data.standard.total_amount);
                    // Example UI update (as per your combined API)
                    document.getElementById('delivery_charges').value = result.data.standard.total_amount;
                    document.getElementById('standardShipping').innerText =
                        '₹' + result.data.standard.total_amount;

                    document.getElementById('expressShipping').innerText =
                        '₹' + result.data.express.total_amount;

                })
                .catch(error => {
                    console.error('Shipping error:', error);
                });
        }

        // });

        //         $('#ZipCode').on('keyup change', getShippingCharge);
        //         $('input[name="payment_method"]').on('change', getShippingCharge);

        //       function getShippingCharge() {


        //         var pincode=$('#ZipCode').val();
        //         var payment_type = $('input[name="flexRadioDefault"]:checked').val();
        // //radio button to get payment method value

        //         // Example dynamic values (normally data object se aayenge)
        //         const payload = {
        //             pincode: data.pincode,          // customer pincode        // total cart weight (grams)
        //             payment_type: data.paymentType, // COD / Pre-paid
        //         };

        //         fetch('/api/get-shipping-charge-pincode', {
        //             method: 'POST',
        //             headers: {
        //                 'Content-Type': 'application/json',
        //                 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        //             },
        //             body: JSON.stringify(payload)
        //         })
        //         .then(response => response.json())
        //         .then(result => {

        //             if (!result.success) {
        //                 alert('Unable to calculate shipping charge');
        //                 return;
        //             }

        //             // Update checkout UI
        //             document.getElementById('shippingCharge').innerText = '₹' + result.charge;
        //             document.getElementById('totalAmount').innerText = '₹' + result.total;

        //         })
        //         .catch(error => {
        //             console.error('Shipping error:', error);
        //         });
        //     }


        /**  function PlaceOrder() {

              var TermsAndConditions = document.getElementById("TermsAndConditions");


              var FirstName = document.getElementById("FirstName");
              var LastName = document.getElementById("LastName");
              var CompanyName = document.getElementById("CompanyName");
              var CountryName = document.getElementById("CountryName");
              var HouseNumber = document.getElementById("HouseNumber");
              var ApartmentName = document.getElementById("ApartmentName");
              var TownCityName = document.getElementById("TownCityName");
              var StateName = document.getElementById("StateName");
              var ZipCode = document.getElementById("ZipCode");
              var PhoneNo = document.getElementById("PhoneNo");
              var EmailAddress = document.getElementById("EmailAddress");
              var OrderNotes = document.getElementById("OrderNotes");

              TermsAndConditions.style.borderColor = "#E3E3E3"
              FirstName.style.borderColor = "#E3E3E3"
              LastName.style.borderColor = "#E3E3E3"
              CountryName.style.borderColor = "#E3E3E3"
              HouseNumber.style.borderColor = "#E3E3E3"
              ApartmentName.style.borderColor = "#E3E3E3"
              TownCityName.style.borderColor = "#E3E3E3"
              StateName.style.borderColor = "#E3E3E3"
              ZipCode.style.borderColor = "#E3E3E3"
              PhoneNo.style.borderColor = "#E3E3E3"

              if (FirstName.value.trim().length < 1) {
                  alert("Please Your First Name!")
                  FirstName.focus();
                  FirstName.style.borderColor = "#FF0000"
              } else if (LastName.value.trim().length < 1) {
                  alert("Please Your Last Name!")
                  LastName.focus();
                  FirstName.style.borderColor = "#FF0000"
              } else if (CountryName.value.trim().length < 1) {
                  alert("Please Select Country!")
                  CountryName.focus();
                  CountryName.style.borderColor = "#FF0000"
              } else if (HouseNumber.value.trim().length < 1) {
                  alert("Please Enter House Number!")
                  HouseNumber.focus();
                  HouseNumber.style.borderColor = "#FF0000"
              } else if (ApartmentName.value.trim().length < 1) {
                  alert("Please Enter Apartment Name!")
                  ApartmentName.focus();
                  ApartmentName.style.borderColor = "#FF0000"
              } else if (TownCityName.value.trim().length < 1) {
                  alert("Please Enter Town & City Name!")
                  TownCityName.focus();
                  TownCityName.style.borderColor = "#FF0000"
              } else if (StateName.value.trim().length < 1) {
                  alert("Please Select State!")
                  StateName.focus();
                  StateName.style.borderColor = "#FF0000"
              } else if (ZipCode.value.trim().length < 1) {
                  alert("Please Enter Zip Code!")
                  ZipCode.focus();
                  ZipCode.style.borderColor = "#FF0000"
              } else if (PhoneNo.value.trim().length < 1) {
                  alert("Please Enter Phone No.!")
                  PhoneNo.focus();
                  PhoneNo.style.borderColor = "#FF0000"
              } else if (!TermsAndConditions.checked) {
                  alert("Please Check Terms And Conditions!")
                  TermsAndConditions.focus();
                  TermsAndConditions.style.borderColor = "#FF0000"

                  document.getElementById("TermsAndConditionsLabel").style.color = "red";
              } else {
                  var cart_ids = document.getElementById("cart_ids").value;
                  var sub_total = document.getElementById("sub_total").value;
                  var total_pay_amt = document.getElementById("total_pay_amt").value;
                  var discount_amt = document.getElementById("discount_amt").value;
                  var coupon_code_id = document.getElementById("coupon_code_id").value;

                  var ShippingAddressId = document.getElementById("ShippingAddressId").value;
                  var BillingAddressId = document.getElementById("BillingAddressId").value;



                  var data = {
                      "first_name": FirstName.value,
                      "last_name": LastName.value,
                      "company_name": CompanyName.value,
                      "country_name": CountryName.value,
                      "house_number": HouseNumber.value,
                      "apartment_name": ApartmentName.value,
                      "town_city_name": TownCityName.value,
                      "state_name": StateName.value,
                      "zip_code": ZipCode.value,
                      "phone_no": PhoneNo.value,
                      "email_address": EmailAddress.value,
                      "order_notes": OrderNotes.value,
                      'cart_ids': cart_ids,
                      'sub_total': sub_total,
                      'total_pay_amt': total_pay_amt,
                      'discount_amt': discount_amt,
                      'coupon_code_id': coupon_code_id,
                      'shipping_address_id': ShippingAddressId,
                      'billing_address_id': BillingAddressId,
                      'flag': 'Place-Order'
                  }

                  LoaderShow()

                  $.ajaxSetup({
                      headers: {
                          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                      }
                  });

                  $.ajax({
                      type: "POST",
                      url: base_url + 'order-action',
                      data: data,
                      dataType: "json",
                      success: function(response) {
                          LoaderHide()
                          if (response.status == '1') {
                              alert(response.message);

                              sessionStorage.setItem("coupon_code", "");

                              setTimeout(function() {
                                  window.location.replace(base_url + "order-success/" + response.token);
                              }, 500);
                          } else {

                              alert(response.message);
                          }
                      }
                  });
              }
          } */

        function PlaceOrder() {
            var TermsAndConditions = document.getElementById("TermsAndConditions");
            var FirstName = document.getElementById("FirstName");
            var LastName = document.getElementById("LastName");
            var CompanyName = document.getElementById("CompanyName");
            var CountryName = document.getElementById("CountryName");
            var HouseNumber = document.getElementById("HouseNumber");
            var ApartmentName = document.getElementById("ApartmentName");
            var TownCityName = document.getElementById("TownCityName");
            var StateName = document.getElementById("StateName");
            var ZipCode = document.getElementById("ZipCode");
            var PhoneNo = document.getElementById("PhoneNo");
            var EmailAddress = document.getElementById("EmailAddress");
            var OrderNotes = document.getElementById("OrderNotes");

            TermsAndConditions.style.borderColor = "#E3E3E3"
            FirstName.style.borderColor = "#E3E3E3"
            LastName.style.borderColor = "#E3E3E3"
            CountryName.style.borderColor = "#E3E3E3"
            HouseNumber.style.borderColor = "#E3E3E3"
            ApartmentName.style.borderColor = "#E3E3E3"
            TownCityName.style.borderColor = "#E3E3E3"
            StateName.style.borderColor = "#E3E3E3"
            ZipCode.style.borderColor = "#E3E3E3"
            PhoneNo.style.borderColor = "#E3E3E3"

            if (FirstName.value.trim().length < 1) {
                alert("Please Enter Your First Name!");
                FirstName.focus();
                FirstName.style.borderColor = "#FF0000";
                return;
            } else if (LastName.value.trim().length < 1) {
                alert("Please Enter Your Last Name!");
                LastName.focus();
                LastName.style.borderColor = "#FF0000";
                return;
            } else if (CountryName.value.trim().length < 1) {
                alert("Please Select Country!");
                CountryName.focus();
                CountryName.style.borderColor = "#FF0000";
                return;
            } else if (HouseNumber.value.trim().length < 1) {
                alert("Please Enter House Number!");
                HouseNumber.focus();
                HouseNumber.style.borderColor = "#FF0000";
                return;
            } else if (ApartmentName.value.trim().length < 1) {
                alert("Please Enter Apartment Name!");
                ApartmentName.focus();
                ApartmentName.style.borderColor = "#FF0000";
                return;
            } else if (TownCityName.value.trim().length < 1) {
                alert("Please Enter Town/City Name!");
                TownCityName.focus();
                TownCityName.style.borderColor = "#FF0000";
                return;
            } else if (StateName.value.trim().length < 1) {
                alert("Please Select State!");
                StateName.focus();
                StateName.style.borderColor = "#FF0000";
                return;
            } else if (ZipCode.value.trim().length < 1) {
                alert("Please Enter Zip Code!");
                ZipCode.focus();
                ZipCode.style.borderColor = "#FF0000";
                return;
            } else if (PhoneNo.value.trim().length < 1) {
                alert("Please Enter Phone No.!");
                PhoneNo.focus();
                PhoneNo.style.borderColor = "#FF0000";
                return;
            } else if (!TermsAndConditions.checked) {
                alert("Please Check Terms And Conditions!");
                TermsAndConditions.focus();
                TermsAndConditions.style.borderColor = "#FF0000";
                document.getElementById("TermsAndConditionsLabel").style.color = "red";
                return;
            }

            const payment = document.querySelector('input[name="flexRadioDefault"]:checked');
            const delivery = document.querySelector('input[name="delivery_method"]:checked');
            const delivery_chargesele = document.getElementById('delivery_charges');
            // delivery_charges
            if (!payment) {
                alert('Please select payment method');
                return;
            }

            if (!delivery) {
                alert('Please select delivery method');
                return;
            }

            var payment_type = payment.value;
            var delivery_method = delivery.value;
            var delivery_charges = delivery_chargesele.value;
            // ✅ Collect form data
            var data = {
                "first_name": FirstName.value,
                "last_name": LastName.value,
                "company_name": CompanyName.value,
                "country_name": CountryName.value,
                "house_number": HouseNumber.value,
                "apartment_name": ApartmentName.value,
                "town_city_name": TownCityName.value,
                "state_name": StateName.value,
                "zip_code": ZipCode.value,
                "phone_no": PhoneNo.value,
                "email_address": EmailAddress.value,
                "order_notes": OrderNotes.value,
                "cart_ids": $("#cart_ids").val(),
                "sub_total": $("#sub_total").val(),
                "total_pay_amt": $("#total_pay_amt").val(),
                "discount_amt": $("#discount_amt").val(),
                "coupon_code_id": $("#coupon_code_id").val(),
                "shipping_address_id": $("#ShippingAddressId").val(),
                "billing_address_id": $("#BillingAddressId").val(),
                "payment_type": payment_type,
                "delivery_method": delivery_method,
                "delivery_charges": delivery_charges,
                "flag": "Place-Order",
            };

            LoaderShow();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            if (payment_type == "COD") {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: base_url + 'order-action',
                    data: {
                        flag: "Place-Order",
                        orderData: data
                    },
                    dataType: "json",
                    success: function(response) {
                        LoaderHide()
                        if (response.status == '1') {
                            alert(response.message);

                            sessionStorage.setItem("coupon_code", "");

                            setTimeout(function() {
                                window.location.replace(base_url + "order-success/" + response.token);
                            }, 500);
                        } else {
                            alert(response.message);
                        }
                    }
                });
            } else {


                // Step 1: Create Razorpay Order
                $.post(base_url + "create-razorpay-order", {
                    total_pay_amt: data.total_pay_amt
                }, function(res) {
                    if (res.status == 1) {
                        LoaderHide();

                        var options = {
                            key: res.key,
                            amount: res.amount,
                            currency: "INR",
                            name: "Belzzo",
                            description: "Order Payment",
                            order_id: res.order_id,
                            handler: function(response) {
                                LoaderShow();
                                // Step 2: Verify payment & place order in Laravel
                                $.ajax({
                                    type: "POST",
                                    url: base_url + "order-action",
                                    data: {
                                        flag: "Place-Order",
                                        razorpay_payment_id: response.razorpay_payment_id,
                                        razorpay_order_id: response.razorpay_order_id,
                                        razorpay_signature: response.razorpay_signature,
                                        orderData: data
                                    },
                                    dataType: "json",
                                    success: function(result) {
                                        LoaderHide();
                                        if (result.status == 1) {
                                            alert(result.message);
                                            sessionStorage.setItem("coupon_code", "");
                                            setTimeout(function() {
                                                window.location.replace(base_url +
                                                    "order-success/" + result.token);
                                            }, 500);
                                        } else {
                                            alert(result.message);
                                        }
                                    }
                                });
                            },
                            prefill: {
                                name: FirstName.value + " " + LastName.value,
                                email: EmailAddress.value,
                                contact: PhoneNo.value
                            },
                            theme: {
                                color: "#f385b1"
                            }
                        };

                        var rzp = new Razorpay(options);
                        rzp.open();
                    } else {
                        LoaderHide();
                        alert("Unable to create Razorpay order. Please try again!");
                    }
                });

            }
        }
    </script>
@endsection
