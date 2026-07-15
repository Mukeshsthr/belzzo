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

    <div class="page-content" style="background: #FDFEFF; min-height: 100vh;">
        <!-- Checkout Title Section -->
        <div class="container" style="padding-top: 2.5rem; padding-bottom: 0.5rem;">
            <h1
                style="font-size: 3rem; font-weight: 900; color: #1a1a1a; letter-spacing: -0.02em; line-height: 1.1; margin-bottom: 0.75rem;">
                <span style="color: var(--belzzo-primary, #e45792); font-style: italic;">Checkout</span>
            </h1>
            <p style="color: #6d7a96; font-size: 1.05rem; font-weight: 500; max-width: 600px; margin-bottom: 0;">
                Almost there! Complete your purchase to start your next little adventure.
            </p>
        </div>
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
                box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08) !important;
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
            .shop-checkout .bootstrap-select>.dropdown-toggle,
            .shop-checkout .bootstrap-select>.dropdown-toggle.btn,
            .shop-checkout .bootstrap-select>.dropdown-toggle.btn-light {
                width: 100% !important;
                min-height: 66px !important;
                height: 66px !important;
                border: 1.5px solid var(--belzzo-border) !important;
                border-radius: 26px !important;
                background: var(--belzzo-surface) !important;
                color: var(--belzzo-text) !important;
                box-shadow: var(--belzzo-shadow) !important;
            }

            .shop-checkout .bootstrap-select>.dropdown-toggle {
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
            .shop-checkout .bootstrap-select>select.mobile-device:focus+.dropdown-toggle,
            .shop-checkout .bootstrap-select .dropdown-toggle:active,
            .shop-checkout .bootstrap-select.show>.dropdown-toggle,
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
                border-radius: 1.5rem;
                padding: 2rem;
                box-shadow: 0 2px 16px rgba(0, 0, 0, 0.04);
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
                border-radius: 1rem;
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
                font-weight: 700;
                color: var(--belzzo-primary, #e45792);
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
                color: var(--belzzo-primary, #e45792);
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
                border-top: 1px solid #f0f0f0;
            }

            .belzzo-promo-form {
                display: flex;
                gap: 0.75rem;
            }

            .belzzo-promo-input {
                flex: 1;
                height: 48px;
                padding: 0 1rem;
                border: 1.5px solid #e4ebf5;
                border-radius: 12px;
                font-size: 0.9rem;
                transition: all 0.2s;
                background: #fafbfd;
            }

            .belzzo-promo-input:focus {
                outline: none;
                border-color: var(--belzzo-primary, #e45792);
                background: #ffffff;
                box-shadow: 0 0 0 3px rgba(228, 87, 146, 0.1);
            }

            .belzzo-promo-input::placeholder {
                color: #aaaaaa;
            }

            .belzzo-promo-button {
                height: 48px;
                padding: 0 1.75rem;
                background: var(--belzzo-primary, #e45792);
                color: #ffffff;
                border: none;
                border-radius: 12px;
                font-size: 0.85rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                cursor: pointer;
                transition: all 0.3s;
            }

            .belzzo-promo-button:hover {
                background: #d44a84;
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

                .belzzo-promo-form {
                    display: grid;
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
                border: 2px solid #e4ebf5;
                border-radius: 1rem;
                margin-bottom: 1rem;
                overflow: hidden;
                transition: all 0.3s ease;
                background: #ffffff;
            }

            .dz-accordion.accordion-sm .accordion-item:hover {
                border-color: var(--belzzo-primary, #e45792);
                box-shadow: 0 4px 16px rgba(228, 87, 146, 0.08);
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
                background-color: var(--belzzo-primary, #e45792);
                border-color: var(--belzzo-primary, #e45792);
            }

            .dz-accordion.accordion-sm .form-check-input.radio:hover {
                border-color: var(--belzzo-primary, #e45792);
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
                background-color: var(--belzzo-primary, #e45792);
                border-color: var(--belzzo-primary, #e45792);
            }

            .belzzo-terms-checkbox input[type="checkbox"]:hover {
                border-color: var(--belzzo-primary, #e45792);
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
                height: 60px;
                background: var(--belzzo-primary, #e45792);
                color: #ffffff;
                border: none;
                border-radius: 1rem;
                font-size: 1rem;
                font-weight: 700;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                cursor: pointer;
                transition: all 0.3s ease;
                display: flex;
                align-items: center;
                justify-content: center;
                text-decoration: none;
                box-shadow: 0 8px 24px -8px rgba(228, 87, 146, 0.45);
            }

            .belzzo-place-order:hover {
                background: #d44a84;
                transform: translateY(-2px);
                box-shadow: 0 12px 28px rgba(228, 87, 146, 0.35);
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

                .belzzo-checkout-card {
                    padding: 20px 10px !important;
                }

                .shop-checkout .form-control {
                    padding: 1px 11px;
                    min-height: 2px;
                    font-size: 14px !important;
                    height: 47px;
                    border-radius: 13px !important;
                }

                .shop-checkout .form-group{
                    margin-bottom: 10px !important;
                }

                .shop-checkout .bootstrap-select>.dropdown-toggle, .shop-checkout .bootstrap-select>.dropdown-toggle.btn, .shop-checkout .bootstrap-select>.dropdown-toggle.btn-light{
                        height: 47px !important;
                            min-height: 40px !important;
                                  border-radius: 13px !important;
                }

                .shop-checkout .bootstrap-select{
                    height: 47px !important;
                            min-height: 40px !important;
                }

                .shop-checkout .bootstrap-select .filter-option-inner-inner{
                        line-height: 3 !important;
                    
                }

                .shop-checkout .m-b25{
                       margin-bottom: 10px !important;
                }

                .belzzo-payment-section{
                    padding: 20px 10px !important;
                        margin-bottom: 1rem;
                }

                .belzzo-order-summary{
                     padding: 20px 10px !important;
                }

                    .content-inner-1 {
        padding-bottom: 10px!important;
    }

    .belzzo-service-section{
            padding: 30px 0!important;
    }
}

    /* ===== Price Details — Premium Collapsible Design ===== */
    .belzzo-price-details-wrap {
        margin-top: 1.2rem;
    }
    .belzzo-price-details-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 15px;
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.25s ease;
        user-select: none;
    }
    .belzzo-price-details-header:hover {
        background: #f1f3f5;
        border-color: #dee2e6;
    }
    .belzzo-price-details-header:focus-visible {
        outline: 2px solid var(--belzzo-primary, #e45792);
        outline-offset: 2px;
    }
    .belzzo-price-details-title {
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--belzzo-heading, #1d2a44);
        letter-spacing: 0.03em;
    }
    .belzzo-price-details-chevron {
        font-size: 0.8rem;
        color: var(--belzzo-label, #94a5c5);
        transition: transform 0.3s ease;
    }
    .belzzo-price-details-header.open .belzzo-price-details-chevron {
        transform: rotate(180deg);
    }
    .belzzo-price-details-body {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.35s ease, opacity 0.3s ease, margin 0.3s ease;
        opacity: 0;
    }
    .belzzo-price-details-body.open {
        max-height: 600px;
        opacity: 1;
    }
    .belzzo-price-details-content {
        margin-top: 0.75rem;
        background: #ffffff;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        overflow: hidden;
    }
    .belzzo-price-details-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 11px 15px;
        font-size: 0.85rem;
        color: var(--belzzo-text, #4d5f80);
    }
    .belzzo-price-details-row:not(:last-child) {
        border-bottom: 1px solid #f1f3f5;
    }
    .belzzo-price-details-row-label {
        font-weight: 500;
        color: #6c7a94;
    }
    .belzzo-price-details-row-value {
        font-weight: 600;
        color: var(--belzzo-heading, #1d2a44);
    }
    .belzzo-price-details-row.discount-row .belzzo-price-details-row-value {
        color: #ff4d8d;
    }
    .belzzo-price-details-row.discount-row {
        border-bottom: 2px solid #f1f3f5;
    }
    .belzzo-price-details-row.shipping-row .belzzo-price-details-row-value.free-shipping {
        color: #52c41a;
        font-weight: 700;
    }
    .belzzo-price-details-grand {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 15px;
        margin-top: 0.5rem;
        background: #ffffff;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        border-top: 2px solid var(--belzzo-primary, #e45792);
    }
    .belzzo-price-details-grand-label {
        font-size: 0.95rem;
        font-weight: 800;
        color: var(--belzzo-heading, #1d2a44);
        letter-spacing: 0.02em;
    }
    .belzzo-price-details-grand-value {
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--belzzo-primary, #e45792);
    }
    @media (max-width: 575.98px) {
        .belzzo-price-details-header {
            padding: 10px 12px;
        }
        .belzzo-price-details-row {
            padding: 9px 12px;
            font-size: 0.8rem;
        }
        .belzzo-price-details-grand {
            padding: 12px;
        }
        .belzzo-price-details-grand-label {
            font-size: 0.88rem;
        }
        .belzzo-price-details-grand-value {
            font-size: 1rem;
        }
    }
        </style>
        <!-- Checkout Content -->
        <div class="content-inner-1" style="padding-top: 2rem;">
            <div class="container">
                <div class="row shop-checkout" style="row-gap: 2rem;">
                    <div class="col-xl-8">

                        <!-- Saved Shipping Addresses Card -->
                        @if (count($ShippingAddressData) > 0)
                            <section class="belzzo-checkout-card"
                                style="background: #fff; border-radius: 1.5rem; padding: 2rem; box-shadow: 0 2px 16px rgb(0 0 0 / 11%); margin-bottom: 2rem;">
                                <h2
                                    style="font-size: 1.35rem; font-weight: 800; color: #1d2a44; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                                    <i class="fa-solid fa-location-dot"
                                        style="color: var(--belzzo-primary, #e45792); font-size: 1.15rem;"></i>
                                    Shipping Address
                                </h2>
                                <div class="row">
                                    @foreach ($ShippingAddressData as $row)
                                        @if ($row->address_type == 'SA')
                                            <div class="col-md-6 m-b30 position-relative">
                                                <div class="account-address-box address-card position-relative"
                                                    style="border: 2px solid #e4ebf5; border-radius: 1rem; padding: 1.25rem; background: #fafbfd; transition: border-color 0.25s;">
                                                    {{-- Radio button at top right --}}
                                                    <div class="position-absolute top-0 end-0" style="padding: 0.75rem;">
                                                        <input type="radio"
                                                            name="selected_address{{ $row->address_type }}"
                                                            value="{{ $row->address_id }}"
                                                            onchange="SelectShippingAddress('{{ $row->address_type }}')"
                                                            style="width: 22px; height: 22px; cursor: pointer; accent-color: #e45792;">
                                                    </div>

                                                    <div>
                                                        <h6
                                                            style="font-weight: 700; color: #1d2a44; margin-bottom: 0.75rem; font-size: 0.95rem;">
                                                            {{ $row->address_type == 'SA' ? 'Shipping' : 'Billing' }}
                                                            Address
                                                        </h6>
                                                        <ul class="mb-0"
                                                            style="list-style: none; padding: 0; font-size: 0.9rem; color: #4d5f80; line-height: 1.7;">
                                                            <li style="font-weight: 600; color: #1d2a44;">
                                                                {{ $row->first_name . ' ' . $row->last_name }}</li>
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
                            </section>
                        @endif

                        <!-- Billing Details Card -->
                        <section class="belzzo-checkout-card"
                            style="background: #fff; border-radius: 1.5rem; padding: 2rem; box-shadow: 0 2px 16px rgb(0 0 0 / 11%); margin-bottom: 2rem;">
                            <h2
                                style="font-size: 1.35rem; font-weight: 800; color: #1d2a44; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                                <i class="fa-solid fa-file-invoice"
                                    style="color: var(--belzzo-primary, #e45792); font-size: 1.15rem;"></i>
                                Billing Details
                            </h2>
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
                                        <input name="LastName" id="LastName" required=""
                                            placeholder="Enter Your Last Name" class="form-control">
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
                                    <div class="form-group m-b25">
                                        <label class="label-title">GST No. (optional)</label>
                                        <input name="GstNumber" id="GstNumber" maxlength="15"
                                            placeholder="Enter GST Number (e.g. 24XXXXX1234X1ZX)" class="form-control"
                                            style="text-transform: uppercase;">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="m-b25">
                                        <label class="label-title">Country / Region *</label>
                                        <select class="default-select form-select w-100" id="CountryName"
                                            name="CountryName" readonly>
                                            <option value="India" selected>India</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group m-b25">
                                        <label class="label-title">Street address *</label>
                                        <input name="HouseNumber" id="HouseNumber" required=""
                                            class="form-control m-b15" placeholder="House number and street name">
                                        <input name="ApartmentName" id="ApartmentName" required=""
                                            class="form-control" placeholder="Apartment, suite, unit, etc.">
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
                                    <div class="custome-select-checkout m-b25">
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
                                            <option value="Dadra and Nagar Haveli and Daman and Diu">Dadra and Nagar Haveli
                                                and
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
                                        <div style="position:relative;">
                                            <input name="ZipCode" id="ZipCode" required=""
                                                placeholder="Enter ZIP Code (6 digits)" class="form-control"
                                                maxlength="6" inputmode="numeric" pattern="[0-9]{6}">
                                            <span id="pincodeLoader"
                                                style="display:none; position:absolute; right:1.4rem; top:50%; transform:translateY(-50%); pointer-events:none;">
                                                <i class="fa fa-spinner fa-spin"
                                                    style="color:#e45792; font-size:1.1rem;"></i>
                                            </span>
                                        </div>
                                        <small id="pincodeError"
                                            style="color:#ff4d8d; display:none; margin-top:8px; font-weight:600;">
                                            <i class="fa fa-exclamation-circle"></i>
                                            <span id="pincodeErrorText">Delivery not available for this pincode</span>
                                        </small>
                                        <div id="pincodeSuccess"
                                            style="display:none; margin-top:10px; padding:0.75rem 1rem; background:#f0fff4; border:1.5px solid #52c41a; border-radius:12px;">
                                            <div
                                                style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:0.5rem;">
                                                <div>
                                                    <i class="fa fa-check-circle" style="color:#52c41a;"></i>
                                                    <span id="pincodeSuccessText"
                                                        style="color:#237804; font-weight:600; font-size:0.9rem;"></span>
                                                </div>
                                                <span id="codAvailBadge"
                                                    style="font-size:0.78rem; font-weight:700; padding:0.2rem 0.75rem; border-radius:2rem;"></span>
                                            </div>
                                            <div id="deliveryEstimate"
                                                style="margin-top:0.4rem; color:#4d5f80; font-size:0.85rem;"></div>
                                        </div>
                                        <input type="hidden" id="isPincodeServiceable" value="0">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group m-b25">
                                        <label class="label-title">Phone *</label>
                                        <input name="PhoneNo" id="PhoneNo" required=""
                                            placeholder="Enter Phone No." class="form-control">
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
                                        <div class="custom-control custom-checkbox mb-2">
                                            <input type="checkbox" class="form-check-input" id="BillingAddress"
                                                name="BillingAddress" onchange="SelectBillingAddressDiffrent()">
                                            <label class="form-check-label" for="BillingAddress">Use a different address
                                                for
                                                billing?</label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="form-check-input" id="SaveAddress" name="SaveAddress">
                                            <label class="form-check-label" for="SaveAddress"
                                                style="cursor:pointer; font-weight:600; color:#1d2a44;">
                                                <i class="fa-regular fa-bookmark" style="color:#e45792; margin-right:5px;"></i>
                                                Save this address as default
                                            </label>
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
                        </section>
                    </div>
                    <div class="col-xl-4 side-bar">
                        <div class="belzzo-order-summary"
                            style="border-radius: 1.5rem; box-shadow: 0 2px 16px rgb(0 0 0 / 11%);">
                            <!-- Header -->
                            <div class="belzzo-order-summary-header"
                                style="display: flex; justify-content: space-between; align-items: center;">
                                <h2>Order Summary</h2>
                                <span
                                    style="background: rgba(228,87,146,0.1); color: #e45792; font-size: 0.75rem; font-weight: 700; padding: 0.3rem 0.75rem; border-radius: 2rem;">{{ count($CartData) }}
                                    {{ count($CartData) == 1 ? 'Item' : 'Items' }}</span>
                            </div>

                            <!-- Order Items -->
                            <div class="belzzo-order-items">
                                @foreach ($CartData as $row)
                                    @if (!empty($row->accessory_id))
                                        {{-- Accessory item --}}
                                        @php
                                            $accEffectivePrice =
                                                $row->acc_offer_price > 0 && $row->acc_offer_price < $row->acc_price
                                                    ? $row->acc_offer_price
                                                    : $row->acc_price;
                                        @endphp
                                        <div class="belzzo-order-item">
                                            <div class="belzzo-order-item-image">
                                                <img src="{{ config('app.url') }}resources/assets/upload/accessory_img/{{ $row->accessory_img }}"
                                                    alt="{{ $row->accessory_nm }}"
                                                    onerror="this.src='https://via.placeholder.com/80x80/f8f8f8/666666?text=No+Image'">
                                            </div>
                                            <div class="belzzo-order-item-details">
                                                <h3 class="belzzo-order-item-name">{{ $row->accessory_nm }}</h3>
                                                <div class="belzzo-order-item-variant"
                                                    style="color:#e45792; font-size:0.78rem; font-weight:700;">Accessory
                                                </div>
                                                <div class="belzzo-order-item-qty">QTY: {{ $row->qty }}</div>
                                            </div>
                                            <div class="belzzo-order-item-price">
                                                &#8377;{{ number_format($row->qty * $accEffectivePrice, 2) }}
                                            </div>
                                        </div>
                                    @else
                                        {{-- Regular product item --}}
                                        <div class="belzzo-order-item">
                                            <div class="belzzo-order-item-image">
                                                <img src="{{ config('app.url') }}resources/assets/upload/product_img/{{ $row->image_nm }}"
                                                    alt="{{ $row->product_nm }}"
                                                    onerror="this.src='https://via.placeholder.com/80x80/f8f8f8/666666?text=No+Image'">
                                            </div>
                                            <div class="belzzo-order-item-details">
                                                <h3 class="belzzo-order-item-name">{{ $row->product_nm }}</h3>
                                                <div class="belzzo-order-item-variant">
                                                    {{ strtoupper($row->color_nm ?? '') }} /
                                                    {{ strtoupper($row->size ?? '') }}
                                                </div>
                                                <div class="belzzo-order-item-qty">QTY: {{ $row->qty }}</div>
                                            </div>
                                            <div class="belzzo-order-item-price">
                                                &#8377;{{ number_format($row->qty * $row->sell_price, 2) }}
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>

                            <!-- Order Totals -->
                            <div class="belzzo-order-summary-totals">
                                <div class="belzzo-order-summary-row">
                                    <span class="belzzo-order-summary-label">
                                        Subtotal
                                        <small style="display:block; font-size:0.7rem; font-weight:500; color:#94a5c5;">Incl. GST</small>
                                    </span>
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

                                @php
                                    $appliedSession = session('applied_coupon');
                                    $isCouponApplied = !empty($appliedSession['coupon_code']);
                                    $isFreeShipApplied =
                                        $isCouponApplied && !empty($appliedSession['is_free_shipping']);
                                @endphp

                                <div class="belzzo-order-summary-row">
                                    <span class="belzzo-order-summary-label">Shipping</span>
                                    <span
                                        class="belzzo-order-summary-value shipping-charges belzzo-order-summary-shipping">
                                        @if ($isFreeShipApplied)
                                            <span style="color:#52c41a; font-weight:700;">&#8377;0.00 <small
                                                    style="font-size:0.72rem;">(FREE)</small></span>
                                        @else
                                            Calculated in next step
                                        @endif
                                    </span>
                                </div>

                                <div class="belzzo-order-summary-row" id="codChargeRow" style="display:none;">
                                    <span class="belzzo-order-summary-label">
                                        COD Charges
                                        <small style="display:block; font-size:0.7rem; font-weight:500; color:#94a5c5;">Cash on delivery fee</small>
                                    </span>
                                    <span class="belzzo-order-summary-value" id="codChargeAmt">&#8377;99.00</span>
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

                                <!-- Price Details -->
                                <div class="belzzo-price-details-wrap">
                                    <div class="belzzo-price-details-header" id="priceDetailsHeader" role="button" tabindex="0"
                                        onclick="togglePriceDetails()" onkeydown="if(event.key==='Enter'||event.key===' ')togglePriceDetails()"
                                        aria-expanded="false" aria-controls="priceDetailsSection">
                                        <span class="belzzo-price-details-title">Order Summary</span>
                                        <i class="fa fa-chevron-down belzzo-price-details-chevron"></i>
                                    </div>
                                    @php
                                        $totalOriginal = 0;
                                        $totalSaving = 0;
                                        $totalItemAmount = 0;
                                    @endphp
                                    @foreach ($CartData as $row)
                                        @php
                                            if (!empty($row->accessory_id)) {
                                                $origPrice = max($row->acc_price, $row->acc_offer_price ?? 0);
                                                $offerPrice = ($row->acc_offer_price > 0 && $row->acc_offer_price < $row->acc_price) ? $row->acc_offer_price : $row->acc_price;
                                                $name = $row->accessory_nm;
                                            } else {
                                                $origPrice = max($row->offer_price ?? $row->sell_price, $row->sell_price);
                                                $offerPrice = $row->sell_price;
                                                $name = $row->product_nm;
                                            }
                                            $lineSaving = ($origPrice - $offerPrice) * $row->qty;
                                            $lineTotal = $offerPrice * $row->qty;
                                            $totalOriginal += $origPrice * $row->qty;
                                            $totalSaving += $lineSaving;
                                            $totalItemAmount += $lineTotal;
                                        @endphp
                                    @endforeach
                                    <div id="priceDetailsSection" class="belzzo-price-details-body">
                                        <div class="belzzo-price-details-content">
                                            <div class="belzzo-price-details-row">
                                                <span class="belzzo-price-details-row-label">MRP</span>
                                                <span class="belzzo-price-details-row-value">&#8377;{{ number_format($totalOriginal, 2) }}</span>
                                            </div>
                                            <div class="belzzo-price-details-row discount-row">
                                                <span class="belzzo-price-details-row-label">Discount On MRP</span>
                                                <span class="belzzo-price-details-row-value">-&#8377;{{ number_format($totalSaving, 2) }}</span>
                                            </div>
                                         
                                            <div class="belzzo-price-details-row">
                                                <span class="belzzo-price-details-row-label">Subtotal</span>
                                                <span class="belzzo-price-details-row-value">&#8377;{{ number_format($totalItemAmount, 2) }}</span>
                                            </div>
                                               
                                            <div class="belzzo-price-details-row" id="pdTaxableRow" style="display:none;">
                                                <span class="belzzo-price-details-row-label">
                                                    Taxable Amount
                                                    <small style="display:block; font-size:0.7rem; font-weight:500; color:#94a5c5;">Before GST</small>
                                                </span>
                                                <span class="belzzo-price-details-row-value" id="pdTaxableAmt">&#8377;0.00</span>
                                            </div>
                                            <div class="belzzo-price-details-row" id="pdCgstRow" style="display:none;">
                                                <span class="belzzo-price-details-row-label">CGST (<span id="pdCgstPct">0</span>%)</span>
                                                <span class="belzzo-price-details-row-value" id="pdCgstAmt">&#8377;0.00</span>
                                            </div>
                                            <div class="belzzo-price-details-row" id="pdSgstRow" style="display:none;">
                                                <span class="belzzo-price-details-row-label">SGST (<span id="pdSgstPct">0</span>%)</span>
                                                <span class="belzzo-price-details-row-value" id="pdSgstAmt">&#8377;0.00</span>
                                            </div>
                                            <div class="belzzo-price-details-row" id="pdIgstRow" style="display:none;">
                                                <span class="belzzo-price-details-row-label">IGST (<span id="pdIgstPct">0</span>%)</span>
                                                <span class="belzzo-price-details-row-value" id="pdIgstAmt">&#8377;0.00</span>
                                            </div>
                                            <div class="belzzo-price-details-row" id="pdGstTotalRow" style="display:none;">
                                                <span class="belzzo-price-details-row-label">
                                                    GST Total
                                                    <small style="display:block; font-size:0.7rem; font-weight:500; color:#94a5c5;">Incl. in subtotal</small>
                                                </span>
                                                <span class="belzzo-price-details-row-value" id="pdGstTotal">&#8377;0.00</span>
                                            </div>
                                            <div class="belzzo-price-details-row" id="pdCouponDiscountRow" style="{{ $discountAmt > 0 ? '' : 'display:none;' }}">
                                                <span class="belzzo-price-details-row-label" style="color:#e45792;">Coupon Discount</span>
                                                <span class="belzzo-price-details-row-value" id="pdCouponDiscountAmt" style="color:#e45792;">-&#8377;{{ $discountAmt > 0 ? number_format($discountAmt, 2) : '0.00' }}</span>
                                            </div>

                                            
                                            <div class="belzzo-price-details-row shipping-row">
                                                <span class="belzzo-price-details-row-label">Shipping</span>
                                                <span class="belzzo-price-details-row-value shipping-charges belzzo-order-summary-shipping" id="pdShippingAmt">
                                                    @if ($isFreeShipApplied)
                                                        <span style="color:#52c41a; font-weight:700;">FREE</span>
                                                    @else
                                                        Calculated in next step
                                                    @endif
                                                </span>
                                            </div>
                                            <div class="belzzo-price-details-row" id="pdCodRow" style="display:none;">
                                                <span class="belzzo-price-details-row-label">COD Charges</span>
                                                <span class="belzzo-price-details-row-value" id="pdCodAmt">&#8377;99.00</span>
                                            </div>
                                        </div>
                                        <div class="belzzo-price-details-grand">
                                            <span class="belzzo-price-details-grand-label">Grand Total</span>
                                            <span class="belzzo-price-details-grand-value total-price-of-order">&#8377;{{ number_format($PayTotalAmt, 2) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Promo Code -->
                            <div class="belzzo-promo-section">
                                <form class="belzzo-promo-form" onsubmit="event.preventDefault(); applyCoupon();">
                                    <input type="text" class="belzzo-promo-input" placeholder="Coupon code"
                                        id="promoCodeInput"
                                        value="{{ $isCouponApplied ? $appliedSession['coupon_code'] : '' }}"
                                        {{ $isCouponApplied ? 'readonly' : '' }}>
                                    @if ($isCouponApplied)
                                        <button type="button" id="promoApplyBtn" class="belzzo-promo-button"
                                            onclick="removeCoupon()" style="background: #6c757d;">Remove</button>
                                    @else
                                        <button type="button" id="promoApplyBtn" class="belzzo-promo-button"
                                            onclick="applyCoupon()">Apply</button>
                                    @endif
                                </form>

                                @if ($isCouponApplied)
                                    <div id="PromoCodeMsg"
                                        style="display:flex; align-items:center; gap:0.4rem; margin-top:0.6rem; padding:0.6rem 0.9rem; background:#f0fff4; border:1.5px solid #52c41a; border-radius:10px;">
                                        <i class="fa fa-check-circle" style="color:#52c41a; font-size:0.95rem;"></i>
                                        <span style="color:#237804; font-size:0.85rem; font-weight:600;">
                                            @if ($isFreeShipApplied)
                                                Free delivery coupon applied successfully.
                                            @else
                                                Coupon applied: {{ $appliedSession['coupon_code'] }}
                                            @endif
                                        </span>
                                    </div>
                                @else
                                    <div id="PromoCodeMsg"
                                        style="display:none; margin-top:0.6rem; padding:0.6rem 0.9rem; border-radius:10px; font-size:0.85rem; font-weight:600;">
                                    </div>
                                @endif
                            </div>

                            <!-- Hidden Inputs -->
                            @php
                                $cartIds = $CartData->pluck('cart_id')->implode(',');
                                $totalQty = $CartData->sum('qty');
                            @endphp
                            <input type="hidden" name="cart_ids" id="cart_ids" value="{{ $cartIds }}">
                            <input type="hidden" name="total_qty" id="total_qty" value="{{ $totalQty }}">
                            <input type="hidden" name="sub_total" id="sub_total" value="{{ $totalAmt }}">
                            <input type="hidden" name="total_pay_amt" id="total_pay_amt" value="{{ $PayTotalAmt }}">
                            <input type="hidden" name="discount_amt" id="discount_amt" value="{{ $discountAmt }}">
                            <input type="hidden" id="coupon_code_id" name="coupon_code_id"
                                value="{{ $coupon_code }}">
                            <input type="hidden" id="delivery_charges" name="delivery_charges">
                            <input type="hidden" id="cod_charges" name="cod_charges" value="0">
							<input type="hidden" id="partial_cod_amount" name="partial_cod_amount" value="{{ $SiteSettings->partial_cod_amount ?? 0 }}">
                        </div>

                        <!-- Payment Methods -->
                        <div class="belzzo-payment-section"
                            style="background: #fff; border-radius: 1.5rem; padding: 2rem; box-shadow: 0 2px 16px rgb(0 0 0 / 11%); margin-top: 1.5rem;">
                            <h4 class="belzzo-section-title"
                                style="margin-top: 0; display: flex; align-items: center; gap: 0.75rem;">
                                <i class="fa-solid fa-credit-card"
                                    style="color: var(--belzzo-primary, #e45792); font-size: 1.1rem;"></i>
                                Payment Method
                            </h4>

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
                                <div id="codAccordionWrapper">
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
                                        <div id="collapse2" class="accordion-collapse collapse"
                                            aria-labelledby="collapse2" data-bs-parent="#accordionFaq1">
                                            <div class="accordion-body">
                                                @if(!empty($SiteSettings->partial_cod_amount) && $SiteSettings->partial_cod_amount > 0)
                                                    <p class="m-b0">
                                                        To confirm your COD order, you need to pay <strong>&#8377;{{ number_format($SiteSettings->partial_cod_amount, 2) }}</strong> online via Razorpay. 
                                                        The remaining amount will be collected at the time of delivery.
                                                    </p>
                                                @else
                                                    <p class="m-b0">Pay in cash when your order is delivered. An additional
                                                        <strong>&#8377;99 COD charge</strong> will be added to your order total.
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div id="codUnavailableMsg"
                                        style="display:none; margin:0.4rem 0 0.5rem; padding:0.65rem 1rem; background:#fff8e1; border:1.5px solid #ffc107; border-radius:10px; font-size:0.85rem; color:#7d5a00; font-weight:600;">
                                        <i class="fa fa-exclamation-triangle"
                                            style="margin-right:0.4rem; color:#e6a817;"></i> Cash on Delivery is not
                                        available for this location.
                                    </div>
                                </div>
                                <!-- <div class="accordion-item">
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
                                        </div> -->
                            </div>

                            <div class="belzzo-delivery-section" style="margin-top: 3rem;">
                                <h4 class="belzzo-section-title"
                                    style="margin-top: 0; display: flex; align-items: center; gap: 0.75rem;">
                                    <i class="fa-solid fa-truck-fast"
                                        style="color: var(--belzzo-primary, #e45792); font-size: 1.1rem;"></i>
                                    Delivery Method
                                </h4>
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
                                                    Standard Delivery &mdash; FREE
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
                                                    Express Delivery &mdash; &#8377;80/product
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

                            <!-- Terms, Privacy & Place Order -->
                            <div style="margin-top: 1.5rem;">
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

                                <!-- Pincode Error Message -->
                                <div id="pincodeErrorMsg"
                                    style="display: none; background: #fff0f0; border: 1.5px solid #ff4d4d; border-radius: 12px; padding: 1rem; margin-bottom: 1rem; text-align: center;">
                                    <i class="fa-solid fa-circle-exclamation"
                                        style="color: #ff4d4d; margin-right: 0.5rem;"></i>
                                    <span style="color: #ff4d4d; font-weight: 600; font-size: 0.9rem;">Delivery not
                                        available for this pincode</span>
                                </div>

                                <!-- Place Order Button -->
                                <a href="javascript:void(0);" id="placeOrderBtn" class="belzzo-place-order"
                                    onclick="PlaceOrder()"
                                    style="background: var(--belzzo-primary, #e45792); border-radius: 1rem; font-size: 1rem; letter-spacing: 0.06em; box-shadow: 0 8px 24px -8px rgba(228,87,146,0.45);">
                                    Place Order
                                </a>
                                <p
                                    style="text-align: center; color: #94a5c5; font-size: 0.8rem; margin-top: 1rem; font-style: italic;">
                                    By clicking "Place Order", you agree to our Terms &amp; Conditions.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('components.features-section')
    <script src="{{ config('app.url') }}resources/assets/js/jquery.min.js"></script>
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

        // ── Coupon / Delivery helpers ────────────────────────────────────────

        // Free shipping is a delivery-method benefit (Standard), NOT a coupon.
        var _isFreeShippingCoupon = false;
        var _gstDebounce = null;
        var _gstRequest = null;

        function formatInr(amount) {
            return '₹' + (parseFloat(amount) || 0).toFixed(2);
        }

        function resetGstUI() {
            var ids = ['pdCgstRow', 'pdSgstRow', 'pdIgstRow', 'pdTaxableRow', 'pdGstTotalRow'];
            ids.forEach(function(id) {
                var el = document.getElementById(id);
                if (el) el.style.display = 'none';
            });
            var amts = ['pdCgstAmt', 'pdSgstAmt', 'pdIgstAmt', 'pdGstTotal', 'pdTaxableAmt'];
            amts.forEach(function(id) {
                var el = document.getElementById(id);
                if (el) el.innerText = '\u20B90.00';
            });
            var pcts = ['pdCgstPct', 'pdSgstPct', 'pdIgstPct'];
            pcts.forEach(function(id) {
                var el = document.getElementById(id);
                if (el) el.innerText = '0';
            });
        }

        function updateGstUI(data) {
            if (!data) {
                resetGstUI();
                return;
            }

            // Show taxable amount row
            var taxableAmt = formatInr(data.taxable_amount);
            var pdTaxRow = document.getElementById('pdTaxableRow');
            if (pdTaxRow) pdTaxRow.style.display = 'flex';
            var pdTaxAmt = document.getElementById('pdTaxableAmt');
            if (pdTaxAmt) pdTaxAmt.innerText = taxableAmt;

            // Show GST total row
            var gstTotal = formatInr(data.gst_amount);
            var pdGstTotalRow = document.getElementById('pdGstTotalRow');
            if (pdGstTotalRow) pdGstTotalRow.style.display = 'flex';
            var pdGst = document.getElementById('pdGstTotal');
            if (pdGst) pdGst.innerText = gstTotal;

            if (data.is_same_state) {
                var pdCgstRow = document.getElementById('pdCgstRow');
                if (pdCgstRow) pdCgstRow.style.display = 'flex';
                var pdSgstRow = document.getElementById('pdSgstRow');
                if (pdSgstRow) pdSgstRow.style.display = 'flex';
                var pdIgstRow = document.getElementById('pdIgstRow');
                if (pdIgstRow) pdIgstRow.style.display = 'none';

                var cgstPct = parseFloat(data.cgst_percentage || 0).toFixed(1);
                var sgstPct = parseFloat(data.sgst_percentage || 0).toFixed(1);
                var cgstAmt = formatInr(data.cgst_amount);
                var sgstAmt = formatInr(data.sgst_amount);

                var el;
                el = document.getElementById('pdCgstPct'); if (el) el.innerText = cgstPct;
                el = document.getElementById('pdSgstPct'); if (el) el.innerText = sgstPct;
                el = document.getElementById('pdCgstAmt'); if (el) el.innerText = cgstAmt;
                el = document.getElementById('pdSgstAmt'); if (el) el.innerText = sgstAmt;
            } else {
                var pdCgstRow = document.getElementById('pdCgstRow');
                if (pdCgstRow) pdCgstRow.style.display = 'none';
                var pdSgstRow = document.getElementById('pdSgstRow');
                if (pdSgstRow) pdSgstRow.style.display = 'none';
                var pdIgstRow = document.getElementById('pdIgstRow');
                if (pdIgstRow) pdIgstRow.style.display = 'flex';

                var igstPct = parseFloat(data.igst_percentage || 0).toFixed(1);
                var igstAmt = formatInr(data.igst_amount);

                var el;
                el = document.getElementById('pdIgstPct'); if (el) el.innerText = igstPct;
                el = document.getElementById('pdIgstAmt'); if (el) el.innerText = igstAmt;
            }
        }

        const COD_CHARGE_AMOUNT = 0;

        function getSelectedPaymentType() {
            var payment = document.querySelector('input[name="flexRadioDefault"]:checked');
            return payment ? payment.value : '';
        }

        function getCodChargeAmount() {
            return 0; // Always return 0 - COD charges disabled
        }

        function getPartialCodAmount() {
            var partialCodInput = document.getElementById('partial_cod_amount');
            return partialCodInput ? parseFloat(partialCodInput.value) || 0 : 0;
        }

        function updateCodChargeUI() {
            var codCharge = getCodChargeAmount();
            var codRow = document.getElementById('codChargeRow');
            var codAmtEl = document.getElementById('codChargeAmt');
            var codInput = document.getElementById('cod_charges');
            var pdCodRow = document.getElementById('pdCodRow');
            var pdCodAmt = document.getElementById('pdCodAmt');

            if (codRow) {
                codRow.style.display = codCharge > 0 ? 'flex' : 'none';
            }
            if (pdCodRow) {
                pdCodRow.style.display = codCharge > 0 ? 'flex' : 'none';
            }
            if (codAmtEl) {
                codAmtEl.innerText = formatInr(codCharge);
            }
            if (pdCodAmt) {
                pdCodAmt.innerText = formatInr(codCharge);
            }
            if (codInput) {
                codInput.value = codCharge.toFixed(2);
            }
        }

        function recalcGrandTotal(gstData) {
            var subtotal = parseFloat(document.getElementById('sub_total').value) || 0;
            var discount = parseFloat(document.getElementById('discount_amt').value) || 0;
            var shipping = parseFloat(document.getElementById('delivery_charges').value) || 0;
            var codCharge = getCodChargeAmount();
            var orderAmount = Math.max(0, subtotal - discount);
            var grand;

            if (gstData && gstData.grand_total != null) {
                grand = parseFloat(gstData.grand_total) + shipping + codCharge;
            } else {
                grand = orderAmount + shipping + codCharge;
            }

            updateCodChargeUI();

            // Update ALL grand total elements (main summary + collapsible section)
            var totalElements = document.querySelectorAll('.total-price-of-order');
            totalElements.forEach(function(el) {
                el.innerText = formatInr(grand);
            });
            document.getElementById('total_pay_amt').value = grand.toFixed(2);
        }

        function calculateCheckoutGst() {
            clearTimeout(_gstDebounce);
            _gstDebounce = setTimeout(function() {
                var state = document.getElementById('StateName').value;
                var subtotal = parseFloat(document.getElementById('sub_total').value) || 0;
                var discount = parseFloat(document.getElementById('discount_amt').value) || 0;
                var shipping = parseFloat(document.getElementById('delivery_charges').value) || 0;
                var orderAmount = Math.max(0, subtotal - discount);

                if (!state) {
                    resetGstUI();
                    recalcGrandTotal();
                    return;
                }

                if (_gstRequest && _gstRequest.readyState !== 4) {
                    _gstRequest.abort();
                }

                _gstRequest = $.ajax({
                    type: 'POST',
                    url: base_url + 'calculate-gst',
                    data: {
                        order_amount: orderAmount,
                        customer_state: state,
                        shipping_charges: 0
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'json',
                    success: function(res) {
                        if (res.status == 1 && res.data) {
                            updateGstUI(res.data);
                            recalcGrandTotal(res.data);
                        } else {
                            resetGstUI();
                            recalcGrandTotal();
                        }
                    },
                    error: function() {
                        resetGstUI();
                        recalcGrandTotal();
                    }
                });
            }, 250);
        }

        function _showPromoMsg(text, type) {
            // type: 'success' | 'error' | 'info'
            var el = document.getElementById('PromoCodeMsg');
            if (!el) return;
            var colors = {
                success: {
                    bg: '#f0fff4',
                    border: '#52c41a',
                    text: '#237804',
                    icon: 'fa-check-circle',
                    color: '#52c41a'
                },
                error: {
                    bg: '#fff0f0',
                    border: '#ff4d4d',
                    text: '#c0392b',
                    icon: 'fa-times-circle',
                    color: '#ff4d4d'
                },
                info: {
                    bg: '#fffbe6',
                    border: '#faad14',
                    text: '#7d5a00',
                    icon: 'fa-info-circle',
                    color: '#faad14'
                },
            };
            var c = colors[type] || colors.info;
            el.style.display = 'flex';
            el.style.alignItems = 'center';
            el.style.gap = '0.4rem';
            el.style.padding = '0.6rem 0.9rem';
            el.style.background = c.bg;
            el.style.border = '1.5px solid ' + c.border;
            el.style.borderRadius = '10px';
            el.style.fontSize = '0.85rem';
            el.style.fontWeight = '600';
            el.innerHTML = '<i class="fa ' + c.icon + '" style="color:' + c.color +
                '; font-size:0.95rem;"></i><span style="color:' + c.text + ';">' + text + '</span>';
        }

        function _applyFreeShippingUI() {
            _isFreeShippingCoupon = true;
            // Zero out delivery charges
            document.getElementById('delivery_charges').value = '0';
            // Update shipping row display
            var shippingEls = document.querySelectorAll('.shipping-charges');
            shippingEls.forEach(function(el) {
                el.innerHTML =
                    '<span style="color:#52c41a; font-weight:700;">&#8377;0.00 <small style="font-size:0.72rem;">(FREE)</small></span>';
            });
            calculateCheckoutGst();
        }

        function togglePriceDetails() {
            var header = document.getElementById('priceDetailsHeader');
            var body = document.getElementById('priceDetailsSection');
            if (!header || !body) return;
            var isOpen = header.classList.contains('open');
            if (isOpen) {
                header.classList.remove('open');
                header.setAttribute('aria-expanded', 'false');
                body.classList.remove('open');
            } else {
                header.classList.add('open');
                header.setAttribute('aria-expanded', 'true');
                body.classList.add('open');
            }
        }

        function _autoApplyFreeDeliveryOnStandard() {
            // Standard Delivery = FREE shipping (no coupon involved)
            var deliveryRadio = document.querySelector('input[name="delivery_method"]:checked');
            if (deliveryRadio && deliveryRadio.value === 'standard') {
                _isFreeShippingCoupon = true;
            } else {
                _isFreeShippingCoupon = false;
            }
        }

        function _removeFreeShippingUI() {
            _isFreeShippingCoupon = false;
        }

        function applyCoupon() {
            var promoInput = document.getElementById('promoCodeInput');
            var promoCode = promoInput.value.trim().toUpperCase();

            // Block coupon application when Express Delivery is selected
            var deliveryRadio = document.querySelector('input[name="delivery_method"]:checked');
            if (deliveryRadio && deliveryRadio.value === 'express') {
                _showPromoMsg('Coupons cannot be applied with Express Delivery. Please select Standard Delivery to use coupons.', 'error');
                promoInput.value = '';
                return;
            }

            if (!promoCode) {
                _showPromoMsg('Please enter a coupon code.', 'error');
                return;
            }

            // Disable button and show loading state
            var btn = document.getElementById('promoApplyBtn');
            if (btn) {
                btn.disabled = true;
                btn.innerText = 'Applying…';
            }

            LoaderShow();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: 'POST',
                url: base_url + 'coupon-code-action',
                data: {
                    coupon_code: promoCode,
                    sub_total: $('#sub_total').val(),
                    user_id: document.getElementById('user_id') ? document.getElementById('user_id').value : ''
                },
                dataType: 'json',
                success: function(response) {
                    LoaderHide();
                    if (btn) {
                        btn.disabled = false;
                    }

                    if (response.status == '1') {
                        try {
                            sessionStorage.setItem('coupon_code', promoCode);
                        } catch (e) {}

                        // Update hidden inputs
                        $('#discount_amt').val(parseFloat(response.discount_amount || 0).toFixed(2));
                        $('#coupon_code_id').val(response.coupon_code_id);
                        $('#promoCodeInput').prop('readonly', true);

                        // ── Discount coupon ───────────────────────────────
                        _showPromoMsg('Coupon applied: ' + promoCode, 'success');

                        // Insert/update discount row in order summary
                        try {
                            var totalsContainer = document.querySelector('.belzzo-order-summary-totals');
                            var discountAmt = parseFloat(response.discount_amount || 0).toFixed(2);
                            if (totalsContainer) {
                                var rows = Array.from(totalsContainer.querySelectorAll(
                                    '.belzzo-order-summary-row'));
                                var existingDiscountRow = rows.find(function(r) {
                                    var lbl = r.querySelector('.belzzo-order-summary-label');
                                    return lbl && lbl.innerText.trim().toLowerCase() === 'discount';
                                });
                                var valueHtml =
                                    '<span class="belzzo-order-summary-value" style="color:#ff4d8d">-&#8377;' +
                                    discountAmt + '</span>';
                                if (existingDiscountRow) {
                                    var valEl = existingDiscountRow.querySelector(
                                        '.belzzo-order-summary-value');
                                    if (valEl) {
                                        valEl.innerText = '-₹' + discountAmt;
                                    } else {
                                        existingDiscountRow.innerHTML =
                                            '<span class="belzzo-order-summary-label">Discount</span>' +
                                            valueHtml;
                                    }
                                    existingDiscountRow.style.display = 'flex';
                                } else {
                                    var shippingRow = rows.find(function(r) {
                                        var lbl = r.querySelector('.belzzo-order-summary-label');
                                        return lbl && lbl.innerText.trim().toLowerCase() ===
                                            'shipping';
                                    });
                                    var div = document.createElement('div');
                                    div.className = 'belzzo-order-summary-row';
                                    div.id = 'discountRow';
                                    div.innerHTML =
                                        '<span class="belzzo-order-summary-label">Discount</span>' +
                                        valueHtml;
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

                        // Update coupon discount in Price Details (collapse) section
                        try {
                            var pdCouponRow = document.getElementById('pdCouponDiscountRow');
                            var pdCouponAmt = document.getElementById('pdCouponDiscountAmt');
                            if (pdCouponRow && pdCouponAmt) {
                                pdCouponAmt.innerText = '-₹' + discountAmt;
                                pdCouponRow.style.display = 'flex';
                            }
                        } catch (e) {
                            console.error('Price Details coupon row update error', e);
                        }

                        // Switch button to Remove
                        if (btn) {
                            btn.innerText = 'Remove';
                            btn.style.background = '#6c757d';
                            btn.onclick = removeCoupon;
                        }

                        calculateCheckoutGst();

                    } else {
                        if (btn) {
                            btn.innerText = 'Apply';
                            btn.style.background = '';
                        }
                        _showPromoMsg(response.message || 'Invalid coupon code.', 'error');
                    }
                },
                error: function() {
                    LoaderHide();
                    if (btn) {
                        btn.disabled = false;
                        btn.innerText = 'Apply';
                    }
                    _showPromoMsg('Failed to apply coupon. Please try again.', 'error');
                }
            });
        }

        function removeCoupon() {
            var btn = document.getElementById('promoApplyBtn');
            if (btn) {
                btn.disabled = true;
                btn.innerText = 'Removing…';
            }
            LoaderShow();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.post(base_url + 'remove-coupon-action', {}, function(resp) {
                LoaderHide();
                if (btn) {
                    btn.disabled = false;
                }

                if (resp && resp.status == 1) {
                    try {
                        sessionStorage.removeItem('coupon_code');
                    } catch (e) {}

                    // Reset coupon inputs
                    $('#promoCodeInput').val('').prop('readonly', false);
                    $('#discount_amt').val('0');
                    $('#coupon_code_id').val(0);

                    // Recalculate totals
                    calculateCheckoutGst();

                    // Remove discount row if present
                    try {
                        var totalsContainer = document.querySelector('.belzzo-order-summary-totals');
                        if (totalsContainer) {
                            Array.from(totalsContainer.querySelectorAll('.belzzo-order-summary-row')).forEach(
                                function(r) {
                                    var lbl = r.querySelector('.belzzo-order-summary-label');
                                    if (lbl && lbl.innerText.trim().toLowerCase() === 'discount') {
                                        r.parentNode && r.parentNode.removeChild(r);
                                    }
                                });
                        }
                    } catch (e) {}

                    // Hide coupon discount in Price Details (collapse) section
                    try {
                        var pdCouponRow = document.getElementById('pdCouponDiscountRow');
                        if (pdCouponRow) {
                            pdCouponRow.style.display = 'none';
                            var pdCouponAmt = document.getElementById('pdCouponDiscountAmt');
                            if (pdCouponAmt) pdCouponAmt.innerText = '-₹0.00';
                        }
                    } catch (e) {}

                    // Reset message
                    var msgEl = document.getElementById('PromoCodeMsg');
                    if (msgEl) {
                        msgEl.style.display = 'none';
                        msgEl.innerHTML = '';
                    }

                    // Reset button
                    if (btn) {
                        btn.innerText = 'Apply';
                        btn.style.background = '';
                        btn.onclick = applyCoupon;
                    }

                } else {
                    if (btn) {
                        btn.innerText = 'Remove';
                    }
                    _showPromoMsg(resp.message || 'Failed to remove coupon.', 'error');
                }
            }, 'json').fail(function() {
                LoaderHide();
                if (btn) {
                    btn.disabled = false;
                    btn.innerText = 'Remove';
                }
                _showPromoMsg('Failed to remove coupon. Please try again.', 'error');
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


                            updateDeliveryCharge();

                            document.getElementById("FirstName").value = data.first_name;
                            document.getElementById("LastName").value = data.last_name;
                            document.getElementById("CompanyName").value = data.company_name;
                            if (document.getElementById("GstNumber")) {
                                document.getElementById("GstNumber").value = data.gst_number || '';
                            }
                            document.getElementById("CountryName").value = data.country;
                            document.getElementById("HouseNumber").value = data.street_address_1;
                            document.getElementById("ApartmentName").value = data.street_address_2;
                            document.getElementById("TownCityName").value = data.city;
                            // document.getElementById("StateName").value = data.state;
                            document.getElementById("ZipCode").value = data.pincode;
                            document.getElementById("PhoneNo").value = data.phone_no;
                            document.getElementById("EmailAddress").value = data.email_address;
                            $('#StateName').selectpicker('val', data.state);


                            checkPincodeServiceability(data.pincode)

                            document.getElementById("ShippingAddressId").value = addressId;

                            // Trigger shipping calculation after address is loaded
                            setTimeout(function() {
                                calculateShippingCharges();
                            }, 300);

                        } else {

                            Swal.fire({ icon: 'error', title: 'Error!', text: response.message, confirmButtonColor: '#ff5c9f' });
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

        $('#StateName').on('changed.bs.select change', calculateCheckoutGst);
        document.getElementById('StateName').addEventListener('change', calculateCheckoutGst);
        calculateCheckoutGst();

        // Debounced jQuery pincode validation
        let _pincodeTimer = null;
        $('#ZipCode').on('keyup', function() {
            const rawVal = $(this).val();
            // Strip non-numeric characters immediately
            const numericVal = rawVal.replace(/\D/g, '');
            if (rawVal !== numericVal) {
                $(this).val(numericVal);
            }
            const pincode = numericVal.trim();

            if (pincode.length < 6) {
                resetPincodeUI();
                return;
            }

            if (pincode.length === 6) {
                clearTimeout(_pincodeTimer);
                _pincodeTimer = setTimeout(function() {
                    checkPincodeServiceability(pincode);
                }, 600);
            }
        });

        paymentRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                updateDeliveryCharge();
                updateCodChargeUI();
                recalcGrandTotal();
            });
        });

        // Listen to delivery method changes — recalculate per-product charge + update estimate
        const deliveryRadios = document.querySelectorAll('input[name="delivery_method"]');
        deliveryRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                // Update free-shipping flag based on delivery method
                _autoApplyFreeDeliveryOnStandard();

                if (zipInput.value.trim().length === 6) {
                    updateDeliveryCharge();
                    // Refresh estimate text if pincode is already verified
                    if ($('#isPincodeServiceable').val() === '1') {
                        const estimateDays = (this.value === 'express') ? '2\u20133 working days' :
                            '4\u20137 working days';
                        $('#deliveryEstimate').html(
                            '<i class="fa fa-clock" style="color:#94a5c5; margin-right:0.3rem;"></i> Estimated delivery: <strong>' +
                            estimateDays + '</strong>');
                    }
                }
            });
        });

        // Do NOT call updateDeliveryCharge() on page load.
        // Shipping is shown only after user enters a valid 6-digit pincode.

        // Helper functions - defined globally so they can be called from anywhere
        function showPincodeError(show, message) {
            const inlineErr = document.getElementById('pincodeError');
            const aboveBtn = document.getElementById('pincodeErrorMsg');
            if (inlineErr) {
                inlineErr.style.display = show ? 'block' : 'none';
                if (show && message) {
                    const span = document.getElementById('pincodeErrorText');
                    if (span) span.textContent = message;
                }
            }
            if (aboveBtn) {
                aboveBtn.style.display = show ? 'block' : 'none';
            }
        }

        function resetPincodeUI() {
            showPincodeError(false);
            disablePlaceOrderButton(false);
            $('#isPincodeServiceable').val('0');
            $('#pincodeSuccess').hide();
            $('#pincodeLoader').hide();
            toggleCOD(false, false);
        }

        function toggleCOD(pinChecked, codAvailable) {
            if (!pinChecked) {
                // Pincode not yet checked — restore COD to normal
                $('#codAccordionWrapper .accordion-item').css('opacity', '1')
                    .find('input[type="radio"]').prop('disabled', false);
                $('#codUnavailableMsg').hide();
                return;
            }
            if (codAvailable) {
                $('#codAccordionWrapper .accordion-item').css('opacity', '1')
                    .find('input[type="radio"]').prop('disabled', false);
                $('#codUnavailableMsg').hide();
            } else {
                // COD not available — disable the option and deselect if active
                $('#flexRadioDefault5').prop('checked', false).prop('disabled', true);
                $('#codAccordionWrapper .accordion-item').css('opacity', '0.45');
                $('#codUnavailableMsg').show();
            }
        }

        function disablePlaceOrderButton(disable) {
            const placeOrderBtn = document.getElementById('placeOrderBtn');
            if (placeOrderBtn) {
                if (disable) {
                    placeOrderBtn.style.background = '#cccccc';
                    placeOrderBtn.style.cursor = 'not-allowed';
                    placeOrderBtn.style.pointerEvents = 'none';
                    placeOrderBtn.style.opacity = '0.6';
                } else {
                    placeOrderBtn.style.background = 'var(--belzzo-primary, #e45792)';
                    placeOrderBtn.style.cursor = 'pointer';
                    placeOrderBtn.style.pointerEvents = 'auto';
                    placeOrderBtn.style.opacity = '1';
                }
            }
        }

        // Check pincode serviceability via jQuery AJAX with loader
        function checkPincodeServiceability(pincode) {
            if (!pincode || pincode.length !== 6) return;

            $('#pincodeLoader').show();
            $('#pincodeError').hide();
            $('#pincodeSuccess').hide();

            $.ajax({
                type: 'POST',
                url: base_url + 'check-pincode-serviceability',
                data: {
                    pincode: pincode
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    $('#pincodeLoader').hide();

                    if (result.serviceable === false) {
                        // ❌ Not serviceable
                        var errMsg = '❌ Delivery is not available at this location.';
                        if (result.embargo === true) {
                            errMsg =
                                '❌ Delivery is not available for this pincode due to a service restriction (Embargo). Please use a different pincode.';
                            Swal.fire({ icon: 'warning', title: '⚠️ Embargo Alert', text: 'Delivery is currently restricted to pincode ' + result.pincode + '. Please enter a different delivery pincode to place your order.', confirmButtonColor: '#ff5c9f' });
                        }
                        showPincodeError(true, errMsg);
                        disablePlaceOrderButton(true);
                        $('#isPincodeServiceable').val('0');
                        $('#pincodeSuccess').hide();
                        toggleCOD(true, false);

                        const shippingEls = document.querySelectorAll('.shipping-charges');
                        shippingEls.forEach(function(el) {
                            el.innerText = 'Not available';
                            el.classList.add('belzzo-order-summary-shipping');
                        });
                    } else {
                        // ✅ Serviceable
                        showPincodeError(false);
                        disablePlaceOrderButton(false);
                        $('#isPincodeServiceable').val('1');

                        const city = result.city || '';
                        const state = result.state || '';
                        const codAvail = result.cod_available === true;

                        // Location text
                        let locText = 'Delivery available';
                        if (city || state) {
                            locText = 'Delivery available to ' + [city, state].filter(Boolean).join(', ');
                        }
                        $('#pincodeSuccessText').text(locText);

                        // COD badge
                        if (codAvail) {
                            $('#codAvailBadge').text('COD Available').css({
                                background: '#d9f7be',
                                color: '#237804'
                            });
                        } else {
                            $('#codAvailBadge').text('COD Unavailable').css({
                                background: '#fff1f0',
                                color: '#cf1322'
                            });
                        }

                        // Delivery estimate
                        const method = $('input[name="delivery_method"]:checked').val();
                        const estimateDays = (method === 'express') ? '2–3 working days' : '4–7 working days';
                        $('#deliveryEstimate').html(
                            '<i class="fa fa-clock" style="color:#94a5c5; margin-right:0.3rem;"></i> Estimated delivery: <strong>' +
                            estimateDays + '</strong>'
                        );

                        $('#pincodeSuccess').show();
                        toggleCOD(true, codAvail);
                        _autoApplyFreeDeliveryOnStandard();
                        updateDeliveryCharge();
                    }
                },
                error: function() {
                    $('#pincodeLoader').hide();
                    // On network/server error allow order to proceed
                    showPincodeError(false);
                    disablePlaceOrderButton(false);
                    $('#isPincodeServiceable').val('1');
                    updateDeliveryCharge();
                }
            });
        }

        function calculateShippingCharges() {
            const pincode = zipInput.value.trim();
            const deliveryRadio = document.querySelector('input[name="delivery_method"]:checked');

            // Basic validation
            if (pincode.length !== 6) {
                return;
            }

            // ── Per-product delivery charge calculation ──────────────────────
            // Standard = FREE (₹0), Express = ₹80/product
            const totalQty = parseInt(document.getElementById('total_qty').value) || 0;
            const isExpress = deliveryRadio && deliveryRadio.value === 'express';
            const shippingCharge = isExpress ? totalQty * 80 : 0;
            const expressCharge = totalQty * 80;
            // ────────────────────────────────────────────────────────────────

            // Update free-shipping flag
            _autoApplyFreeDeliveryOnStandard();

            // Update shipping row display (both summary sections)
            const shippingElements = document.querySelectorAll('.shipping-charges');
            shippingElements.forEach(function(el) {
                if (shippingCharge === 0) {
                    el.innerHTML =
                        '<span style="color:#52c41a; font-weight:700;">&#8377;0.00 <small style="font-size:0.72rem;">(FREE)</small></span>';
                } else {
                    el.innerText = '₹' + shippingCharge.toFixed(2);
                }
                el.classList.remove('belzzo-order-summary-shipping');
            });

            // Update delivery method labels
            const standardLabel = document.querySelector('.standard-delivery_method-charges');
            const expressLabel = document.querySelector('.express-delivery_method-charges');
            if (standardLabel) {
                standardLabel.innerText = 'Standard Delivery — FREE';
            }
            if (expressLabel) {
                expressLabel.innerText = 'Express Delivery — ₹' + expressCharge.toFixed(2);
            }

            // Store in hidden field
            document.getElementById('delivery_charges').value = shippingCharge.toFixed(2);
            calculateCheckoutGst();

            // Mark pincode as serviceable
            showPincodeError(false);
            disablePlaceOrderButton(false);
            document.getElementById('isPincodeServiceable').value = '1';
        }

        // ── Dynamic per-product delivery charge calculation ─────────────────
        // Rates: Standard = ₹50/product, Express = ₹80/product
        // Called on page load, delivery method change, and after pincode check.
        function updateDeliveryCharge() {
            const totalQty = parseInt(document.getElementById('total_qty').value) || 0;
            const deliveryRadio = document.querySelector('input[name="delivery_method"]:checked');
            const isExpress = deliveryRadio && deliveryRadio.value === 'express';
            const shippingCharge = isExpress ? totalQty * 80 : 0;

            // Update free-shipping flag
            _autoApplyFreeDeliveryOnStandard();

            // Update shipping row display (both summary sections)
            const shippingEls = document.querySelectorAll('.shipping-charges');
            shippingEls.forEach(function(el) {
                if (shippingCharge === 0) {
                    el.innerHTML =
                        '<span style="color:#52c41a; font-weight:700;">&#8377;0.00 <small style="font-size:0.72rem;">(FREE)</small></span>';
                } else {
                    el.innerText = '₹' + shippingCharge.toFixed(2);
                }
                el.classList.remove('belzzo-order-summary-shipping');
            });

            // Persist in hidden field
            document.getElementById('delivery_charges').value = shippingCharge.toFixed(2);
            calculateCheckoutGst();
        }
        // ────────────────────────────────────────────────────────────────────

        function PlaceOrder() {
            var TermsAndConditions = document.getElementById("TermsAndConditions");
            var FirstName = document.getElementById("FirstName");
            var LastName = document.getElementById("LastName");
            var CompanyName = document.getElementById("CompanyName");
            var GstNumber = document.getElementById("GstNumber");
            var CountryName = document.getElementById("CountryName");
            var HouseNumber = document.getElementById("HouseNumber");
            var ApartmentName = document.getElementById("ApartmentName");
            var TownCityName = document.getElementById("TownCityName");
            var StateName = document.getElementById("StateName");
            var ZipCode = document.getElementById("ZipCode");
            var PhoneNo = document.getElementById("PhoneNo");
            var EmailAddress = document.getElementById("EmailAddress");
            var OrderNotes = document.getElementById("OrderNotes");
            var isPincodeServiceable = document.getElementById("isPincodeServiceable");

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
                Swal.fire({ icon: 'warning', title: 'Oops!', text: 'Please Enter Your First Name!', confirmButtonColor: '#ff5c9f' });
                FirstName.focus();
                FirstName.style.borderColor = "#FF0000";
                return;
            } else if (LastName.value.trim().length < 1) {
                Swal.fire({ icon: 'warning', title: 'Oops!', text: 'Please Enter Your Last Name!', confirmButtonColor: '#ff5c9f' });
                LastName.focus();
                LastName.style.borderColor = "#FF0000";
                return;
            } else if (CountryName.value.trim().length < 1) {
                Swal.fire({ icon: 'warning', title: 'Oops!', text: 'Please Select Country!', confirmButtonColor: '#ff5c9f' });
                CountryName.focus();
                CountryName.style.borderColor = "#FF0000";
                return;
            } else if (HouseNumber.value.trim().length < 1) {
                Swal.fire({ icon: 'warning', title: 'Oops!', text: 'Please Enter House Number!', confirmButtonColor: '#ff5c9f' });
                HouseNumber.focus();
                HouseNumber.style.borderColor = "#FF0000";
                return;
            } else if (ApartmentName.value.trim().length < 1) {
                Swal.fire({ icon: 'warning', title: 'Oops!', text: 'Please Enter Apartment Name!', confirmButtonColor: '#ff5c9f' });
                ApartmentName.focus();
                ApartmentName.style.borderColor = "#FF0000";
                return;
            } else if (TownCityName.value.trim().length < 1) {
                Swal.fire({ icon: 'warning', title: 'Oops!', text: 'Please Enter Town/City Name!', confirmButtonColor: '#ff5c9f' });
                TownCityName.focus();
                TownCityName.style.borderColor = "#FF0000";
                return;
            } else if (StateName.value.trim().length < 1) {
                Swal.fire({ icon: 'warning', title: 'Oops!', text: 'Please Select State!', confirmButtonColor: '#ff5c9f' });
                StateName.focus();
                StateName.style.borderColor = "#FF0000";
                return;
            } else if (ZipCode.value.trim().length < 1) {
                Swal.fire({ icon: 'warning', title: 'Oops!', text: 'Please Enter Zip Code!', confirmButtonColor: '#ff5c9f' });
                ZipCode.focus();
                ZipCode.style.borderColor = "#FF0000";
                return;
            } else if (!/^\d{6}$/.test(ZipCode.value.trim())) {
                Swal.fire({ icon: 'warning', title: 'Invalid Zip Code', text: 'ZIP Code must be exactly 6 numeric digits!', confirmButtonColor: '#ff5c9f' });
                ZipCode.focus();
                ZipCode.style.borderColor = "#FF0000";
                return;
            } else if (isPincodeServiceable.value !== '1') {
                Swal.fire({ icon: 'warning', title: 'Not Serviceable', text: 'Delivery is not available for this pincode. Please enter a different pincode.', confirmButtonColor: '#ff5c9f' });
                ZipCode.focus();
                ZipCode.style.borderColor = "#FF0000";
                showPincodeError(true);
                return;
            } else if (PhoneNo.value.trim().length < 1) {
                Swal.fire({ icon: 'warning', title: 'Oops!', text: 'Please Enter Phone No.!', confirmButtonColor: '#ff5c9f' });
                PhoneNo.focus();
                PhoneNo.style.borderColor = "#FF0000";
                return;
            } else if (!/^[6-9]\d{9}$/.test(PhoneNo.value.trim())) {
                Swal.fire({ icon: 'warning', title: 'Invalid Phone', text: 'Please Enter a Valid 10-digit Indian Mobile Number!', confirmButtonColor: '#ff5c9f' });
                PhoneNo.focus();
                PhoneNo.style.borderColor = "#FF0000";
                return;
            } else if (EmailAddress.value.trim().length > 0 && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(EmailAddress.value
            .trim())) {
                Swal.fire({ icon: 'warning', title: 'Invalid Email', text: 'Please Enter a Valid Email Address!', confirmButtonColor: '#ff5c9f' });
                EmailAddress.focus();
                return;
            } else if (!TermsAndConditions.checked) {
                Swal.fire({ icon: 'warning', title: 'Terms Required', text: 'Please Check Terms And Conditions!', confirmButtonColor: '#ff5c9f' });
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
                Swal.fire({ icon: 'warning', title: 'Oops!', text: 'Please select payment method', confirmButtonColor: '#ff5c9f' });
                return;
            }

            if (!delivery) {
                Swal.fire({ icon: 'warning', title: 'Oops!', text: 'Please select delivery method', confirmButtonColor: '#ff5c9f' });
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
                "gst_number": GstNumber ? GstNumber.value.trim().toUpperCase() : '',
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
                "cod_charges": document.getElementById('cod_charges').value,
                "save_address": document.getElementById('SaveAddress').checked ? '1' : '0',
                "flag": "Place-Order",
            };

            LoaderShow();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            if (payment_type == "COD") {
                // Check if Partial COD is configured
                var partialCodAmount = getPartialCodAmount();
                
                if (partialCodAmount > 0) {
                    // Partial COD: Customer must pay partial amount via Razorpay first
                    LoaderHide();
                    
                    // Create Razorpay Order for partial COD amount
                    $.post(base_url + "create-razorpay-order", {
                        total_pay_amt: partialCodAmount
                    }, function(res) {
                        if (res.status == 1) {
                            var options = {
                                key: res.key,
                                amount: res.amount,
                                currency: "INR",
                                name: "Belzzo",
                                description: "Partial COD Payment",
                                order_id: res.order_id,
                                handler: function(response) {
                                    LoaderShow();
                                    // Step 2: Verify payment & place COD order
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
                                                sessionStorage.setItem("coupon_code", "");

                                                if (result.token) {
                                                    Swal.fire({ 
                                                        icon: 'success', 
                                                        title: 'Order Placed!', 
                                                        text: 'Partial payment successful. Your COD order is confirmed!', 
                                                        confirmButtonColor: '#ff5c9f', 
                                                        timer: 2000, 
                                                        showConfirmButton: false 
                                                    }).then(function() {
                                                        window.location.href = base_url + "order-success/" + result.token;
                                                    });
                                                } else {
                                                    Swal.fire({ 
                                                        icon: 'info', 
                                                        title: 'Note', 
                                                        text: 'Order placed but redirect failed. Please check your orders in dashboard.', 
                                                        confirmButtonColor: '#ff5c9f' 
                                                    }).then(function() {
                                                        window.location.href = base_url + "dashboard";
                                                    });
                                                }
                                            } else {
                                                Swal.fire({ icon: 'error', title: 'Oops!', text: result.message, confirmButtonColor: '#ff5c9f' });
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
                                },
                                modal: {
                                    ondismiss: function() {
                                        Swal.fire({ 
                                            icon: 'warning', 
                                            title: 'Payment Cancelled', 
                                            text: 'You cancelled the partial COD payment. Please complete the payment to place your order.', 
                                            confirmButtonColor: '#ff5c9f' 
                                        });
                                    }
                                }
                            };

                            var rzp = new Razorpay(options);
                            rzp.open();
                        } else {
                            LoaderHide();
                            Swal.fire({ icon: 'error', title: 'Error!', text: 'Unable to create Razorpay order. Please try again!', confirmButtonColor: '#ff5c9f' });
                        }
                    });
                } else {
                    // Traditional COD: No partial payment required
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
                                sessionStorage.setItem("coupon_code", "");

                                if (response.token) {
                                    console.log("Redirecting to:", base_url + "order-success/" + response.token);
                                    console.log("Response token:", response.token);
                                    setTimeout(() => {
                                        window.location.href = base_url + "order-success/" + response.token;
                                    }, 800);
                                } else {
                                    console.error("Token not found in response:", response);
                                    Swal.fire({ icon: 'info', title: 'Note', text: 'Order placed but redirect failed. Please check your orders in dashboard.', confirmButtonColor: '#ff5c9f' }).then(function() {
                                        window.location.href = base_url + "dashboard";
                                    });
                                }
                            } else {
                                Swal.fire({ icon: 'error', title: 'Oops!', text: response.message, confirmButtonColor: '#ff5c9f' });
                            }
                        }
                    });
                }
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
                                            sessionStorage.setItem("coupon_code", "");

                                            if (result.token) {
                                                console.log("Redirecting to:", base_url +
                                                    "order-success/" + result.token);
                                                console.log("Result token:", result.token);
                                                Swal.fire({ icon: 'success', title: 'Order Placed!', text: result.message, confirmButtonColor: '#ff5c9f', timer: 1500, showConfirmButton: false }).then(function() {
                                                    window.location.href = base_url + "order-success/" + result.token;
                                                });
                                            } else {
                                                console.error("Token not found in response:",
                                                    result);
                                                Swal.fire({ icon: 'info', title: 'Note', text: 'Order placed but redirect failed. Please check your orders in dashboard.', confirmButtonColor: '#ff5c9f' }).then(function() {
                                                    window.location.href = base_url + "dashboard";
                                                });
                                            }
                                        } else {
                                            Swal.fire({ icon: 'error', title: 'Oops!', text: result.message, confirmButtonColor: '#ff5c9f' });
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
                        Swal.fire({ icon: 'error', title: 'Error!', text: 'Unable to create Razorpay order. Please try again!', confirmButtonColor: '#ff5c9f' });
                    }
                });

            }
        }
    </script>
@endsection
