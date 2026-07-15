<!doctype html>

<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="{{ config('app.url') }}resources/admin-assets/"
    data-template="vertical-menu-template" data-style="light">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Belzzo - ADMIN</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ config('app.url') }}resources/assets/images/favicon.png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="{{ config('app.url') }}resources/admin-assets/vendor/fonts/boxicons.css" />
    <link rel="stylesheet" href="{{ config('app.url') }}resources/admin-assets/vendor/fonts/fontawesome.css" />
    <link rel="stylesheet" href="{{ config('app.url') }}resources/admin-assets/vendor/fonts/flag-icons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ config('app.url') }}resources/admin-assets/vendor/css/rtl/core.css"
        class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ config('app.url') }}resources/admin-assets/vendor/css/rtl/theme-default.css?id=11"
        class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ config('app.url') }}resources/admin-assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet"
        href="{{ config('app.url') }}resources/admin-assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet"
        href="{{ config('app.url') }}resources/admin-assets/vendor/libs/typeahead-js/typeahead.css" />


    <link rel="stylesheet"
        href="{{ config('app.url') }}resources/admin-assets/vendor/libs/apex-charts/apex-charts.css" />
    <link rel="stylesheet"
        href="{{ config('app.url') }}resources/admin-assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css" />
    <link rel="stylesheet"
        href="{{ config('app.url') }}resources/admin-assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css" />
    <link rel="stylesheet"
        href="{{ config('app.url') }}resources/admin-assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css" />
    <link rel="stylesheet"
        href="{{ config('app.url') }}resources/admin-assets/vendor/libs/@form-validation/form-validation.css" />

    <link rel="stylesheet" href="{{ config('app.url') }}resources/admin-assets/vendor/libs/animate-css/animate.css" />
    <link rel="stylesheet" href="{{ config('app.url') }}resources/admin-assets/vendor/libs/sweetalert2/sweetalert2.css" />

    <link href="{{ config('app.url') }}resources/admin-assets/css/jquery.fancybox.min.css" rel="stylesheet"
        type="text/css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ config('app.url') }}resources/admin-assets/vendor/libs/select2/select2.css" />
    <link rel="stylesheet" href="{{ config('app.url') }}resources/admin-assets/vendor/libs/tagify/tagify.css" />
    <link rel="stylesheet" href="{{ config('app.url') }}resources/admin-assets/vendor/libs/bootstrap-select/bootstrap-select.css" />

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <!-- Helpers -->
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/js/helpers.js"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/js/template-customizer.js"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/js/config.js"></script>

    <link rel="stylesheet" href="{{ config('app.url') }}resources/admin-assets/css/toastr.css" />


    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    @stack('styles')
</head>
<style>
    .disabled-btn {
        pointer-events: none;
        /* Prevent click */
        opacity: 0.6;
        /* Visually show as disabled */
        cursor: not-allowed;
        /* Change cursor */
    }


    .table th {
        text-transform: capitalize !important;
    }

    .template-customizer-open-btn {
        display: none !important;
    }

    .ck-editor__editable_inline {
        height: 300px;
    }

    .bg-red {
        color: red;
    }

    .purchase-return-vender-info {
        border: 1px solid #ececec;
        background: #eee;
        border-radius: 12px;
        padding: 12px;
    }

    .loader {
        position: relative;
        width: 130px;
        height: 100px;
        background-repeat: no-repeat;
        background-image: linear-gradient(#0277bd, #0277bd),
            linear-gradient(#29b6f6, #4fc3f7), linear-gradient(#29b6f6, #4fc3f7);
        background-size: 80px 70px, 30px 50px, 30px 30px;
        background-position: 0 0, 80px 20px, 100px 40px;
        position: absolute;
        left: 48%;
        top: 45%;
    }

    .loader:after {
        content: "";
        position: absolute;
        bottom: 10px;
        left: 12px;
        width: 10px;
        height: 10px;
        background: #fff;
        border-radius: 50%;
        box-sizing: content-box;
        border: 10px solid #000;
        box-shadow: 78px 0 0 -10px #fff, 78px 0 #000;
        animation: wheelSk 0.75s ease-in infinite alternate;
    }

    .loader:before {
        content: "";
        position: absolute;
        right: 100%;
        top: 0px;
        height: 70px;
        width: 70px;
        background-image: linear-gradient(#fff 45px, transparent 0),
            linear-gradient(#fff 45px, transparent 0),
            linear-gradient(#fff 45px, transparent 0);
        background-repeat: no-repeat;
        background-size: 30px 4px;
        background-position: 0px 11px, 8px 35px, 0px 60px;
        animation: lineDropping 0.75s linear infinite;
    }

    @keyframes wheelSk {

        0%,
        50%,
        100% {
            transform: translatey(0)
        }

        30%,
        90% {
            transform: translatey(-3px)
        }
    }

    @keyframes lineDropping {
        0% {
            background-position: 100px 11px, 115px 35px, 105px 60px;
            opacity: 1;
        }

        50% {
            background-position: 0px 11px, 20px 35px, 5px 60px
        }

        60% {
            background-position: -30px 11px, 0px 35px, -10px 60px
        }

        75%,
        100% {
            background-position: -30px 11px, -30px 35px, -30px 60px;
            opacity: 0;
        }
    }

    .preloader {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #000000c9;
        z-index: 9999;
    }

    #Loader {
        display: none;
    }
</style>
<script>
    var base_url = "{{ config('app.url') }}admin/"
    var image_base_url = "{{ config('app.url') }}resources/assets/upload/"
    var page_active_id = "dashboard";

    function encodeAdminUrlSegment(value) {
        return btoa(String(value)).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
    }
</script>

<body>
    <div class="preloader" id="Loader">
        <span class="loader"></span>
    </div>


    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo">
                    <a href="{{ config('app.url') }}admin/home" class="app-brand-link">
                        <img src="{{ config('app.url') }}resources/assets/images/logo/logo.png" alt="Logo"
                            style="max-width: 100%;">
                    </a>

                    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
                        <i class="bx bx-chevron-left bx-sm d-flex align-items-center justify-content-center"></i>
                    </a>
                </div>

                <div class="menu-inner-shadow"></div>

                <ul class="menu-inner py-1">
                    <!-- Dashboards -->

                    <li class="menu-item" title="Dashboard" id="Dashboard">
                        <a href="{{ config('app.url') }}admin/home" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-home-smile"></i>
                            <div class="text-truncate" data-i18n="Dashboard">Dashboard</div>
                        </a>
                    </li>

                    @if (array_intersect(
                            [
                                'Category-Add',
                                'Category-Edit',
                                'Category-Delete',
                                'Sub-Category-Add',
                                'Sub-Category-Edit',
                                'Sub-Category-Delete',
                                'Size-Add',
                                'Size-Edit',
                                'Size-Delete',
                                'Color-Add',
                                'Color-Edit',
                                'Color-Delete',
                                'Coupon-Code-Add',
                                'Coupon-Code-Edit',
                                'Coupon-Code-Delete',
                                'Market-Place-Add',
                                'Market-Place-Edit',
                                'Market-Place-Delete',
                            ],
                            $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Master" id="Master">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <i class="menu-icon tf-icons bx bx-layout"></i>
                            <div class="text-truncate" data-i18n="Master">Master</div>
                        </a>

                        <ul class="menu-sub">
                            @if (array_intersect(['Category-Add', 'Category-Edit', 'Category-Delete'], $Permissions_arr) ||
                                    $role_nm == 'Super-Admin')
                            <li class="menu-item">
                                <a href="{{ config('app.url') }}admin/category" class="menu-link">
                                    <div class="text-truncate" data-i18n="Category">Category</div>
                                </a>
                            </li>
                            @endif

                            @if (array_intersect(['Sub-Category-Add', 'Sub-Category-Edit', 'Sub-Category-Delete'], $Permissions_arr) ||
                                    $role_nm == 'Super-Admin')
                            <li class="menu-item">
                                <a href="{{ config('app.url') }}admin/sub-category" class="menu-link">
                                    <div class="text-truncate" data-i18n="Sub Category">Sub Category</div>
                                </a>
                            </li>
                            @endif

                            @if (array_intersect(['Size-Add', 'Size-Edit', 'Size-Delete'], $Permissions_arr) || $role_nm == 'Super-Admin')
                            <li class="menu-item">
                                <a href="{{ config('app.url') }}admin/size" class="menu-link">
                                    <div class="text-truncate" data-i18n="Size">Size</div>
                                </a>
                            </li>
                            @endif

                            @if (array_intersect(['Color-Add', 'Color-Edit', 'Color-Delete'], $Permissions_arr) || $role_nm == 'Super-Admin')
                            <li class="menu-item">
                                <a href="{{ config('app.url') }}admin/color" class="menu-link">
                                    <div class="text-truncate" data-i18n="Color">Color</div>
                                </a>
                            </li>
                            @endif


                            @if (array_intersect(['Market-Place-Add', 'Market-Place-Edit', 'Market-Place-Delete'], $Permissions_arr) ||
                                    $role_nm == 'Super-Admin')
                            <li class="menu-item">
                                <a href="{{ config('app.url') }}admin/market-place" class="menu-link">
                                    <div class="text-truncate" data-i18n="Market Place">Market Place</div>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    @if (array_intersect(['Vender-Add', 'Vender-Edit', 'Vender-Delete'], $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item"
                        title="Vender" id="Vender">
                        <a href="{{ config('app.url') }}admin/vender" class="menu-link ">
                            <i class="menu-icon tf-icons bx bx-store"></i>
                            <div class="text-truncate" data-i18n="Vender">Vender</div>
                        </a>
                    </li>
                    @endif

                    @if (array_intersect(['Purchase-Stock-Add', 'Purchase-Stock-Edit', 'Purchase-Stock-Delete'], $Permissions_arr) ||
                            $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Purchase Stock" id="Purchase-Stock">
                        <a href="{{ config('app.url') }}admin/stock-purchases" class="menu-link ">
                            <i class="menu-icon tf-icons bx bx-cart"></i>
                            <div class="text-truncate" data-i18n="Purchase Stock">Purchase Stock</div>
                        </a>
                    </li>
                    @endif

                    @if (array_intersect(['Manage-Stock-Published', 'Manage-Stock-Draft', 'Manage-Stock-Market-Place'], $Permissions_arr) ||
                            $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Manage Stock" id="Manage-Stock">
                        <a href="{{ config('app.url') }}admin/stock" class="menu-link ">
                            <i class="menu-icon tf-icons bx bx-archive"></i>
                            <div class="text-truncate" data-i18n="Manage Stock">Manage Stock</div>
                        </a>
                    </li>
                    @endif

                     @if (array_intersect(['Website-Manage-Content'], $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Accessories" id="Accessories">
                        <a href="{{ config('app.url') }}admin/accessories" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-gift"></i>
                            <div class="text-truncate" data-i18n="Accessories">Accessories</div>
                        </a>
                    </li>
                    @endif

                    @if (array_intersect(['Manage-Order-View-Order', 'Manage-Order-Delete'], $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Manage Order" id="Manage-Order">
                        <a href="{{ config('app.url') }}admin/manage-order" class="menu-link ">
                            <i class="menu-icon tf-icons bx bx-cart-alt"></i>
                            <div class="text-truncate" data-i18n="Manage Order">Manage Order</div>
                        </a>
                    </li>
                    @endif

                    @if (array_intersect(['Manage-Order-View-Order', 'Manage-Order-Delete'], $Permissions_arr) || $role_nm == 'Super-Admin')
                   <!-- <li class="menu-item" title="Return to Seller" id="Return-To-Seller">
                        <a href="{{ config('app.url') }}admin/return-to-seller" class="menu-link ">
                            <i class="menu-icon tf-icons bx bx-revision"></i>
                            <div class="text-truncate" data-i18n="Return to Seller">Return to Seller</div>
                        </a>
                    </li>-->
                    @endif

                    @if (array_intersect(
                            [
                                'Purchase-Return-Add',
                                'Purchase-Return-View-Return',
                                'Purchase-Return-Update',
                                'Sales-Return-Return-View',
                                'Sales-Return-Replacement-View',
                            ],
                            $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Return" id="Return">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <i class="menu-icon tf-icons bx bx-undo"></i>
                            <div class="text-truncate" data-i18n="Return">Return</div>
                        </a>

                        <ul class="menu-sub">
                            @if (array_intersect(
                                    ['Purchase-Return-Add', 'Purchase-Return-View-Return', 'Purchase-Return-Update'],
                                    $Permissions_arr) || $role_nm == 'Super-Admin')
                            <li class="menu-item">
                                <a href="{{ config('app.url') }}admin/purchase-return" class="menu-link">
                                    <div class="text-truncate" data-i18n="Purchase Return">Purchase Return</div>
                                </a>
                            </li>
                            @endif
                            @if (array_intersect(['Sales-Return-Return-View', 'Sales-Return-Replacement-View'], $Permissions_arr) ||
                                    $role_nm == 'Super-Admin')
                            <li class="menu-item">
                                <a href="{{ config('app.url') }}admin/sales-return" class="menu-link">
                                    <div class="text-truncate" data-i18n="Sales Return">Sales Return</div>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </li> @endif

                    @if (array_intersect(['Customer-View-Profile', 'Customer-Delete'], $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item"
                        title="Customers" id="Manage-Customer">
                        <a href="{{ config('app.url') }}admin/manage-customer" class="menu-link ">
                            <i class="menu-icon tf-icons bx bx-user"></i>
                            <div class="text-truncate" data-i18n="Customers">Customers</div>
                        </a>
                    </li>
                    @endif

                    @if (array_intersect(['Customer-View-Profile', 'Customer-Delete'], $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item"
                        title="Cart Products" id="Cart-Product">
                        <a href="{{ config('app.url') }}admin/cart-products" class="menu-link ">
                            <i class="menu-icon tf-icons bx bx-cart"></i>
                            <div class="text-truncate" data-i18n="Cart Products">Cart Products</div>
                        </a>
                    </li>
                    @endif

                    @if (array_intersect(['Cancellation-Request-View-Order'], $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Cancellation Requests" id="Cancellation-Request">
                        <a href="{{ config('app.url') }}admin/cancellation-requests" class="menu-link ">
                            <i class="menu-icon tf-icons bx bx-x-circle"></i>
                            <div class="text-truncate" data-i18n="Cancellation Requests">Cancellation Requests</div>
                        </a>
                    </li>
                    @endif

                    @if (array_intersect(['Payment-History-View-Order'], $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Payment History" id="Payment-History">
                        <a href="{{ config('app.url') }}admin/payment-history" class="menu-link ">
                            <i class="menu-icon tf-icons bx bx-receipt"></i>
                            <div class="text-truncate" data-i18n="Payment History">Payment History</div>
                        </a>
                    </li>
                    @endif

                    @if (array_intersect(['Market-Place-Order-Update'], $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Sell On Market Place" id="Sell-On-Market-Place-List">
                        <a href="{{ config('app.url') }}admin/market-place-sell-product-list" class="menu-link ">
                            <i class="menu-icon tf-icons bx bx-transfer-alt"></i>
                            <div class="text-truncate" data-i18n="Sell On Market Place">Sell On Market Place</div>
                        </a>
                    </li>
                    @endif
                    @if (array_intersect(['Notification-Send'], $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Notification" id="Notification">
                        <a href="{{ config('app.url') }}admin/notification" class="menu-link ">
                            <i class="menu-icon tf-icons bx bx-bell"></i>
                            <div class="text-truncate" data-i18n="Notification">Notification</div>
                        </a>
                    </li>
                    @endif


                    @if (array_intersect(['Coupon-Code-Add', 'Coupon-Code-Edit', 'Coupon-Code-Delete'], $Permissions_arr) ||
                            $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Coupon Code" id="Coupon-Code">
                        <a href="{{ config('app.url') }}admin/coupon-code" class="menu-link ">
                            <i class="menu-icon tf-icons bx bx-purchase-tag-alt"></i>
                            <div class="text-truncate" data-i18n="Coupon Code">Coupon Code</div>
                        </a>
                    </li>
                    @endif

                    @if (array_intersect(
                            ['Staff-Add', 'Staff-Edit', 'Staff-Delete', 'Role-Add', 'Role-Edit', 'Role-Delete'],
                            $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-header small text-uppercase">
                        <span class="menu-header-text" data-i18n="Staff & Permissions">Staff & Permissions</span>
                    </li>
                    @endif
                    @if (array_intersect(['Staff-Add', 'Staff-Edit', 'Staff-Delete'], $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Staff" id="Staff">
                        <a href="{{ config('app.url') }}admin/staff-list" class="menu-link ">
                            <i class="menu-icon tf-icons bx bx-group"></i>
                            <div class="text-truncate" data-i18n="Staff">Staff</div>
                        </a>
                    </li>
                    @endif

                    @if (array_intersect(['Role-Add', 'Role-Edit', 'Role-Delete'], $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Roles" id="Role">
                        <a href="{{ config('app.url') }}admin/role" class="menu-link ">
                            <i class="menu-icon tf-icons bx bx-shield"></i>
                            <div class="text-truncate" data-i18n="Roles">Roles</div>
                        </a>
                    </li> @endif


                    @if (array_intersect(
                            [
                                'Website-Manage-Banner',
                                'Website-Manage-About',
                                'Website-Manage-Blog',
                                'Website-Manage-Testimonials',
                                'Website-Manage-Website-Setting',
                                'Website-Manage-Page-SEO',
                            ],
                            $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-header
        small text-uppercase">
                        <span class="menu-header-text" data-i18n="Manage Website Users">Manage Website Users</span>
                    </li>
                    @endif
                    @if (array_intersect(['Website-Manage-Banner'], $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Banner" id="Banner">
                        <a href="{{ config('app.url') }}admin/banner" class="menu-link ">
                            <i class="menu-icon tf-icons bx bx-image"></i>
                            <div class="text-truncate" data-i18n="Banner">Banner</div>
                        </a>
                    </li>
                    @endif
                    @if (array_intersect(['Website-Manage-Content'], $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Hero Banner" id="Hero-Banner">
                        <a href="{{ config('app.url') }}admin/hero-banner" class="menu-link ">
                            <i class="menu-icon tf-icons bx bx-image-alt"></i>
                            <div class="text-truncate" data-i18n="Hero Banner">Hero Banner</div>
                        </a>
                    </li>
                    @endif
                    @if (array_intersect(['Website-Manage-About'], $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item" title="About" id="About">
                        <a href="{{ config('app.url') }}admin/about" class="menu-link ">
                            <i class="menu-icon tf-icons bx bx-info-circle"></i>
                            <div class="text-truncate" data-i18n="About">About</div>
                        </a>
                    </li>
                    @endif

                    @if (array_intersect(['Website-Manage-Blog'], $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Blog" id="Blog">
                        <a href="{{ config('app.url') }}admin/blog" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-notepad"></i>
                            <div class="text-truncate" data-i18n="Blog">Blog</div>
                        </a>
                    </li>
                    @endif
                      @if (array_intersect(['Website-Manage-Impact'], $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Impact" id="Impact">
                        <a href="{{ config('app.url') }}admin/impact" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-heart"></i>
                            <div class="text-truncate" data-i18n="Impact">Impact</div>
                        </a>
                    </li>
                    @endif
                    @if (array_intersect(['Website-Manage-Testimonials'], $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Testimonials" id="Testimonials">
                        <a href="{{ config('app.url') }}admin/testimonial" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-comment-detail"></i>
                            <div class="text-truncate" data-i18n="Testimonials">Testimonials</div>
                        </a>
                    </li>
                    @endif
                    @if (array_intersect(['Website-Manage-Content'], $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Shop Videos" id="Shop-Videos">
                        <a href="{{ config('app.url') }}admin/shop-videos" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-video"></i>
                            <div class="text-truncate" data-i18n="Shop Videos">Shop Videos</div>
                        </a>
                    </li>
                    @endif
                    @if (array_intersect(['Website-Manage-Content'], $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Product Reviews" id="Product-Reviews">
                        <a href="{{ config('app.url') }}admin/product-reviews" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-star"></i>
                            <div class="text-truncate" data-i18n="Product Reviews">Product Reviews</div>
                        </a>
                    </li>
                    @endif
                    @if (array_intersect(['Website-Manage-Content'], $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Content Management" id="Content-Management">
                        <a href="{{ config('app.url') }}admin/content-management" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-edit"></i>
                            <div class="text-truncate" data-i18n="Content Management">Content Management</div>
                        </a>
                    </li>
                    @endif
                   
                    @if (array_intersect(['Website-Manage-Website-Setting'], $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Website Setting" id="Website-Setting">
                        <a href="{{ config('app.url') }}admin/website-setting" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-cog"></i>
                            <div class="text-truncate" data-i18n="Website Setting">Website Setting</div>
        </a>
                    </li>
                    @endif
                    @if (array_intersect(['Website-Manage-Page-SEO'], $Permissions_arr) || $role_nm == 'Super-Admin')
                    <li class="menu-item" title="Page SEO" id="Page-Seo">
                        <a href="{{ config('app.url') }}admin/seo-page" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-search-alt-2"></i>
                            <div class="text-truncate" data-i18n="Page SEO">Page SEO</div>
                        </a>
                    </li> @endif


                    @if ($role_nm == 'Super-Admin')
                    <li class="menu-header
        small text-uppercase">
                        <span class="menu-header-text" data-i18n="Report">Report</span>
                    </li>


                    <li class="menu-item" title="Report">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <i class="menu-icon tf-icons bx bx-bar-chart-alt-2"></i>
                            <div class="text-truncate" data-i18n="Report">Report</div>
                        </a>
                        <ul class="menu-sub">
                            <li class="menu-item">
                                <a href="#" class="menu-link">
                                    <div class="text-truncate" data-i18n="Sales Report">Sales Report</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="#" class="menu-link">
                                    <div class="text-truncate" data-i18n="Return">Return Report</div>
                                </a>
                            </li>

                            <li class="menu-item">
                                <a href="#" class="menu-link">
                                    <div class="text-truncate" data-i18n="Cancellation Reports">Cancellation Reports
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </li> @endif

                </ul>
            </aside>
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
    <!-- Navbar -->
    <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
        id="layout-navbar">
        <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
            <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
                <i class="bx bx-menu bx-md"></i>
            </a>
        </div>

        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
            <!-- Search -->
            <div class="navbar-nav align-items-center">
                <div class="nav-item navbar-search-wrapper mb-0">
                    <a href="#" style="font-size: 20px;font-weight: 600;color: #f969a3;"><i
                            class="bx bx-home-smile"></i> Dashboard</a>
                </div>
            </div>
            <!-- /Search -->


            <!-- Search Small Screens -->
            <div class="d-flex justify-content-center flex-grow-1 position-relative">
                <div class="position-relative w-50">
                    <i class="bx bx-search position-absolute top-50 translate-middle-y start-0 ms-3"
                        style="color: #999;"></i>

                    <input type="text" id="nameBackdrop" class="form-control pe-5" placeholder="Search..."
                        oninput="handleSearch()" autocomplete="off" style="padding-left: 40px;" />

                    <!-- Clear Icon (Inside Input) -->
                    <i id="clearIcon"
                        class="bx bx-x position-absolute top-50 translate-middle-y end-0 me-3 cursor-pointer"
                        onclick="clearSearch()" style="color: #999; display: none;"></i>

                    <!-- Dropdown Search Result -->
                    <ul id="searchDropdown" class="dropdown-menu mt-1 shadow w-100"
                        style="display: none; position: absolute; top: 100%; z-index: 999;">
                        <!-- JS will populate this -->
                    </ul>
                </div>
            </div>


            <ul class="navbar-nav flex-row align-items-center ms-auto">
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                    <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);"
                        data-bs-toggle="dropdown">
                        <div class="avatar avatar-online">
                            <img src="{{ config('app.url') }}resources/admin-assets/img/user.png" alt
                                class="w-px-40 h-auto rounded-circle" />
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="#">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar avatar-online">
                                            <img src="{{ config('app.url') }}resources/admin-assets/img/user.png" alt
                                                class="w-px-40 h-auto rounded-circle" />
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">{{ $AdminName }}</h6>
                                        <small class="text-muted">{{ $username }}</small>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <div class="dropdown-divider my-1"></div>
                        </li>
                        <!-- <li>
                                        <a class="dropdown-item" href="#">
                                            <i class="bx bx-user bx-md me-3"></i><span>My Profile</span>
                                        </a>
                                    </li> -->
                        <li>
                            <a class="dropdown-item" href="{{ config('app.url') }}admin/website-setting">
                                <i class="bx bx-cog bx-md me-3"></i><span>Settings</span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ config('app.url') }}admin/logout">
                                <i class="bx bx-power-off bx-md me-3"></i><span>Log Out</span>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <!-- / Navbar -->

    <!-- Content wrapper -->
    <div class="content-wrapper">
        <!-- Content -->

        @yield('admin-content')


        <!-- / Content -->

        <!-- Footer -->
        <footer class="content-footer footer bg-footer-theme">
            <div class="container-xxl">
                <div
                    class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
                    <div class="text-body">
                        ©
                        <script>
                            document.write(new Date().getFullYear());
                        </script> Belzzo All Rights Reserved. Designed and developed by <a
                            href="#" target="_blank" class="footer-link">IV Infotech.</a>
                    </div>
                </div>
            </div>
        </footer>


        <!-- Modal -->
        <div class="modal modal-lg fade" id="StockLowAlertModal" data-bs-backdrop="static" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <form class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-4">
                                <img src="{{ config('app.url') }}resources/assets/images/kid-footwear/footwear-1.jpeg"
                                    style="max-width: 100%;" alt="">
                            </div>
                            <div class="col-lg-8">
                                <h4 class="mb-0" style="font-size: 22px;color: #ce0000;font-weight: 600;">Low
                                    Stock
                                    Alert</h4>
                                <hr class="my-2">
                                <h3 style="font-size: 22px;line-height: 31px;color: #757575;font-weight: 600;">
                                    MiniSteps Product stock is below the minimum threshold.</h3>
                                <h5>🚨 Heads up! This item’s stock is getting low. Time to restock!</h5>
                                <a href="stock-purchases.php" class="btn btn-sm btn-primary">Purchase
                                    Stock</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>


        <!-- Add New Address Modal -->
        <div class="modal fade" id="MarketPlaceStatusModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-simple modal-add-new-address">
                <div class="modal-content">
                    <div class="modal-body">
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                        <div class="text-center mb-6">
                            <h4 class="address-title mb-2">Update Order Status</h4>
                            <p class="address-subtitle">Please update the status for this order to ensure accurate
                                tracking.</p>
                        </div>
                        <form id="MarketPlaceStatusModalForm" class="row g-6" onsubmit="return false">
                            <div class="col-12">
                                <label class="form-label" for="modalAddressCountry">Activity Type</label>
                                <select id="OrderActivityType" name="OrderActivityType" class="select2 form-select">
                                    <option value="0">Pending</option>
                                    <option value="1">Complete</option>
                                    {{-- <option value="2">Cancel</option> --}}
                                </select>
                            </div>
                            <div class="col-12 text-center">
                                <button type="button" onclick="UpdateOrderStatus()"
                                    class="btn btn-primary me-3">Submit</button>
                                <input type="hidden" id="sell_row_id" name="sell_row_id">
                                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal"
                                    aria-label="Close">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>




        <!-- Add New Address Modal -->
        <div class="modal fade" id="PurchaseReturnStatusModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-simple modal-add-new-address">
                <div class="modal-content">
                    <div class="modal-body">
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                        <div class="text-center mb-6">
                            <h4 class="address-title mb-2">Update Return activity</h4>
                        </div>
                        <form id="PurchaseReturnStatusModalForm" class="row g-6" onsubmit="return false">
                            <div class="col-12">
                                <label class="form-label" for="modalAddressCountry">Activity Type</label>
                                <select id="OrderReturnStatus" name="OrderReturnStatus" class="form-select">
                                    <option value="0">Return Pending</option>
                                    <option value="1">Return Completed</option>
                                </select>
                            </div>


                            <div class="col-12 text-center">
                                <input type="hidden" name="return_id" id="return_id">
                                <button type="button" onclick="UpdateReturnStatus()"
                                    class="btn btn-primary me-3">Submit</button>
                                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal"
                                    aria-label="Close">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!--/ Add New Address Modal -->



        <!-- Product Details Modal -->
        <div class="modal modal-lg fade" id="ViewPurchaseReturnDetails" data-bs-backdrop="static" tabindex="-1">
            <div class="modal-dialog">
                <form class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="PurchaseReturnViewTitle"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="PurchaseReturnOrderDetails">

                    </div>
                </form>
            </div>
        </div>



        <div class="modal modal-lg fade" id="MarketPlaceViewDetailModal" data-bs-backdrop="static" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content" id="CustomerInfo">

                </div>
            </div>
        </div>


        <!-- Product Details Modal -->
        <div class="modal fade" id="ViewInvoiceModal" data-bs-backdrop="static" tabindex="-1">
            <div class="modal-dialog">
                <form class="modal-content">
                    <div class="modal-body">
                        <table width="100%" cellpadding="0" cellspacing="0"
                            style="background-color: #f0f4f8; padding: 20px;">
                            <tr>
                                <td align="center">
                                    <table cellpadding="0" cellspacing="0"
                                        style="background-color: #fff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); font-family: 'Arial', sans-serif; color: #333;">
                                        <tr>
                                            <td style="text-align: center;">
                                                <img src="{{ config('app.url') }}resources/admin-assets/img/header.png"
                                                    style="width: 100%; border-radius: 12px 12px 0 0;"
                                                    alt="Belzzo Kids Footwear">
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="padding: 24px;">
                                                <!-- Customer & Contact Info -->
                                                <table width="100%" style="margin-bottom: 20px;">
                                                    <tr>
                                                        <td width="60%" style="font-size: 14px;">
                                                            <strong>Customer:</strong><br>
                                                            <span id="inv_customer_name"></span><br>
                                                            <span id="inv_customer_email"></span><br>
                                                            <span id="inv_customer_phone"></span>
                                                        </td>
                                                        <td width="40%"
                                                            style="font-size: 14px; text-align: right;">
                                                            <strong>Belzzo Footwear</strong><br>
                                                            info@belzzo.com<br>
                                                            +91 7867564567<br>
                                                            www.belzzo.com
                                                        </td>
                                                    </tr>
                                                </table>

                                                <!-- Message -->
                                                <p style="font-size: 15px; margin-bottom: 10px;">Thank you for shopping
                                                    with
                                                    <strong>Belzzo</strong> – where every tiny step matters!
                                                </p>
                                                <p style="font-size: 15px; margin-bottom: 20px;">Here are the details
                                                    of your
                                                    purchase:</p>

                                                <!-- Product Table Headers -->
                                                <table width="100%" cellpadding="8" cellspacing="0"
                                                    style="background: #f7faff; border-radius: 8px; margin-bottom: 10px;">
                                                    <tr style="font-weight: bold; color: #555;">
                                                        <td style="width: 50%;">Product Description</td>
                                                        <td style="width: 15%; text-align: center;">Qty</td>
                                                        <td style="width: 15%; text-align: center;">Size</td>
                                                        <td style="width: 20%; text-align: right;">Amount</td>
                                                        <td style="width: 15%; text-align: right;">Total Amount</td>
                                                    </tr>
                                                </table>

                                                <!-- Product Rows -->
                                                <table width="100%" cellpadding="8" cellspacing="0"
                                                    id="invoiceProducts">

                                                </table>

                                                <!-- Total -->
                                                <table width="100%" cellpadding="8" cellspacing="0"
                                                    style="margin-top: 15px;">
                                                    <tr>
                                                        <td
                                                            style="width: 80%; text-align: right; font-size: 16px; font-weight: bold;">
                                                            Total Amount:</td>
                                                        <td style="width: 20%; text-align: right; font-size: 16px; font-weight: bold;"
                                                            id="invoiceTotalAmount">
                                                            ₹ 2998.00</td>
                                                    </tr>
                                                </table>

                                                <!-- Footer Message -->
                                                <p
                                                    style="margin-top: 20px; font-size: 14px; line-height: 1.6; text-align: center;">
                                                    Need help? Reach out to us anytime. We're always here to support you
                                                    and
                                                    your little one's journey!<br>
                                                    <strong>Belzzo – For Little Steps & Big Dreams.</strong>
                                                </p>
                                            </td>
                                        </tr>

                                        <!-- Footer -->
                                        <tr>
                                            <td style="text-align: center;">
                                                <img src="{{ config('app.url') }}resources/admin-assets/img/footer.png"
                                                    style="width: 100%; border-radius: 0 0 12px 12px;"
                                                    alt="Belzzo Footer">
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                            Close
                        </button>
                    </div>
                </form>
            </div>
        </div>




        <!-- / Footer -->

        <div class="content-backdrop fade"></div>
    </div>
    <!-- Content wrapper -->
    </div>
    <!-- / Layout page -->
    </div>

    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>

    <!-- Drag Target Area To SlideIn Menu On Small Screens -->
    <div class="drag-target"></div>
    </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    {{-- <script src="{{ config('app.url') }}resources/admin-assets/vendor/libs/jquery/jquery.js"></script> --}}
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/libs/popper/popper.js"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/js/bootstrap.js"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js">
    </script>
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/libs/hammer/hammer.js"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/libs/i18n/i18n.js"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/libs/typeahead-js/typeahead.js"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/js/menu.js"></script>



    <!-----  Sweet Alert -->
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/libs/sweetalert2/sweetalert2.js"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/js/extended-ui-sweetalert2.js"></script>


    <!-- Vendors JS -->
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/libs/select2/select2.js"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/libs/tagify/tagify.js"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/libs/bootstrap-select/bootstrap-select.js"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/libs/bloodhound/bloodhound.js"></script>


    <script src="{{ config('app.url') }}resources/admin-assets/vendor/libs/apex-charts/apexcharts.js"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js">
    </script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>


    <!-- ckeditor -->
    <script src="https://cdn.ckeditor.com/ckeditor5/35.3.0/classic/ckeditor.js"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/js/toastr.js"></script>

    <!-- Main JS -->
    <script src="{{ config('app.url') }}resources/admin-assets/js/main.js"></script>

    <script src="{{ config('app.url') }}resources/admin-assets/js/jquery.fancybox.min.js"></script>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <!-- Page JS -->
    <script src="{{ config('app.url') }}resources/admin-assets/js/forms-selects.js?id=1"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/js/forms-tagify.js"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/js/forms-typeahead.js?id=4"></script>


    <script src="{{ config('app.url') }}resources/admin-assets/custom-js/table-load.js?id=1"></script>
    <script src="{{ config('app.url') }}resources/admin-assets/custom-js/custom.js?id=1"></script>
	<script src="{{ config('app.url') }}resources/admin-assets/custom-js/manage-order.js?id=1"></script>

    <script>
        const userPermissions = @json($Permissions_arr);
        const userRole = @json($role_nm);
    </script>
    <script>
        $(document).ready(function() {
            const ProductTag = document.querySelector('#ProductTag');
            const TagifyBasic = new Tagify(ProductTag);
        });
    </script>


@stack('script')

    <script>
        $(document).ready(function() {

            $('#OrderPaymentHistoryDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('order.payment.history') }}",
                    type: "GET"
                },
                columns: [{
                        data: 'order_no',
                        name: 'order_no'
                    },
                    {
                        data: 'customer_name',
                        name: 'customer_name'
                    },
                    {
                        data: 'order_date',
                        name: 'order_date'
                    },
                    {
                        data: 'final_amount',
                        name: 'final_amount'
                    },
                    {
                        data: 'payment_status',
                        name: 'payment_status'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],
                order: [
                    [3, 'desc']
                ]
            });

        });
    </script>
    <script>
        function UpdateReturnStatus() {
            var return_status = document.getElementById("OrderReturnStatus").value;
            var return_id = document.getElementById("return_id").value;


            var data = {
                'return_status': return_status,
                'return_id': return_id,
                'flag': 'Update-Return-Status',
            }

            console.log(data)

            loaderShow()

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + 'purchase-return-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    loaderHide()
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');
                        setInterval(function() {
                            location.reload();
                        }, 500);
                    } else {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
            return false;
        }
    </script>




    <script>
        $(document).ready(function() {
            // Category Data Table Code
            $('#shoesCategoryDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'category-action',
                    type: "POST",
                    data: function(d) {
                        d._token = '{{ csrf_token() }}'; // Required for POST in Laravel
                        d.flag = "List";
                    }
                },
                columns: [{
                        data: null, // This column's data won't come directly from the server
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'category_nm'
                    },
                    {
                        data: 'category_img',
                        render: function(data, type, row) {
                            if (data) {
                                return `<img src="${image_base_url}category_img/${data}" alt="Category Image" width="100" height="80" />`;
                            } else {
                                return `<span class="text-muted">No Image</span>`;
                            }
                        },
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'seq_no'
                    },

                    {
                        data: null,
                        render: function(data, type, row) {
                            let buttons = '';

                            const canEdit = userPermissions.includes('Category-Edit') ||
                                userRole === 'Super-Admin';
                            const canDelete = userPermissions.includes('Category-Delete') ||
                                userRole === 'Super-Admin';

                            if (canEdit) {
                                buttons += `
                <button type="button" class="btn btn-sm rounded-pill btn-icon btn-warning"
                    onclick="EditCategoryData(${row.category_id})">
                    <span class="tf-icons bx bx-edit-alt bx-18px"></span>
                </button>
            `;
                            }

                            if (canDelete) {
                                if (buttons !== '') {
                                    buttons += ' ';
                                }
                                buttons += `
                <button type="button" class="btn btn-sm rounded-pill btn-icon btn-danger"
                    onclick="DeleteCategoryData(${row.category_id})">
                    <span class="tf-icons bx bx-trash bx-18px"></span>
                </button>
            `;
                            }

                            return buttons;
                        },
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            // Accessory Data Table Code
            $('#AccessoryDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'accessory-action',
                    type: "POST",
                    data: function(d) {
                        d._token = '{{ csrf_token() }}';
                        d.flag = "List";
                    }
                },
                columns: [{
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'accessory_img',
                        render: function(data) {
                            if (data) {
                                return `<img src="${image_base_url}accessory_img/${data}" alt="Accessory" width="60" height="60" style="border-radius:8px;object-fit:cover;" />`;
                            }
                            return `<span class="text-muted">No Image</span>`;
                        },
                        orderable: false,
                        searchable: false
                    },
                    { data: 'accessory_nm' },
                    {
                        data: 'sub_category_nm',
                        render: function(data) {
                            return data || '-';
                        }
                    },
                    {
                        data: 'price',
                        render: function(data) { return '₹' + parseFloat(data).toFixed(2); }
                    },
                    {
                        data: 'offer_price',
                        render: function(data) {
                            return data > 0 ? '₹' + parseFloat(data).toFixed(2) : '-';
                        }
                    },
                    { data: 'total_qty' },
                    { data: 'sell_qty' },
                    {
                        data: 'status',
                        render: function(data, type, row) {
                            if (data == 1) {
                                return `<button type="button" class="btn btn-sm btn-success" style="min-width:90px;border-radius:20px;font-size:11px;font-weight:700;letter-spacing:.04em;" onclick="ToggleAccessoryStatus(${row.accessory_id}, 1)"><i class="bx bx-check-circle me-1"></i>Published</button>`;
                            } else {
                                return `<button type="button" class="btn btn-sm btn-secondary" style="min-width:90px;border-radius:20px;font-size:11px;font-weight:700;letter-spacing:.04em;" onclick="ToggleAccessoryStatus(${row.accessory_id}, 0)"><i class="bx bx-edit me-1"></i>Draft</button>`;
                            }
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            let buttons = '';
                            const canEdit = userPermissions.includes('Website-Manage-Content') || userRole === 'Super-Admin';
                            const canDelete = userPermissions.includes('Website-Manage-Content') || userRole === 'Super-Admin';

                            if (canEdit) {
                                buttons += `<button type="button" class="btn btn-sm rounded-pill btn-icon btn-warning" onclick="EditAccessory(${row.accessory_id})"><span class="tf-icons bx bx-edit-alt bx-18px"></span></button> `;
                            }
                            if (canDelete) {
                                buttons += `<button type="button" class="btn btn-sm rounded-pill btn-icon btn-danger" onclick="DeleteAccessory(${row.accessory_id})"><span class="tf-icons bx bx-trash bx-18px"></span></button>`;
                            }
                            return buttons;
                        },
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            // Sub Category Data Table Code
            $('#shoesSubCategoryDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'sub-category-action',
                    type: "POST",
                    data: function(d) {
                        d._token = '{{ csrf_token() }}'; // Required for POST in Laravel
                        d.flag = "List";
                    }
                },
                columns: [{
                        data: null, // This column's data won't come directly from the server
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'category_nm'
                    },
                    {
                        data: 'sub_category_nm'
                    },
                    {
                        data: 'seq_no'
                    },

                    {
                        data: null,
                        render: function(data, type, row) {
                            const canEdit = userPermissions.includes('Sub-Category-Edit') ||
                                userRole === 'Super-Admin';
                            const canDelete = userPermissions.includes('Sub-Category-Delete') ||
                                userRole === 'Super-Admin';

                            let buttons = '';

                            if (canEdit) {
                                buttons += `
                <button type="button" class="btn btn-sm rounded-pill btn-icon btn-warning"
                    onclick="EditSubCategoryData(${row.sub_category_id})">
                    <span class="tf-icons bx bx-edit-alt bx-18px"></span>
                </button>
            `;
                            }

                            if (canDelete) {
                                if (buttons !== '') {
                                    buttons += ' ';
                                }
                                buttons += `
                <button type="button" class="btn btn-sm rounded-pill btn-icon btn-danger"
                    onclick="DeleteSubCategoryData(${row.sub_category_id})">
                    <span class="tf-icons bx bx-trash bx-18px"></span>
                </button>
            `;
                            }

                            return buttons;
                        },
                        orderable: false,
                        searchable: false
                    }

                ]
            });

            // Staff List Data Table Code
            $('#StaffListDatatable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'staff-action',
                    type: "POST",
                    data: function(d) {
                        d._token = '{{ csrf_token() }}'; // Required for POST in Laravel
                        d.flag = "List";
                    }
                },
                columns: [
                    // 1. Count Column (from $loop->iteration)
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'user_common_id'
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'email'
                    },
                    {
                        data: 'contact_no'
                    },
                    {
                        data: 'permission_role_name'
                    },
                    {
                        data: 'active_sts',
                        render: function(data, type, row) {
                            if (data == 1) {
                                return '<span class="badge bg-success">Active</span>';
                            } else {
                                return '<span class="badge bg-danger">Deactive</span>';
                            }
                        },
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            const canEdit = userPermissions.includes('Staff-Edit') || userRole ===
                                'Super-Admin';
                            const canDelete = userPermissions.includes('Staff-Delete') ||
                                userRole === 'Super-Admin';

                            let buttons = '';

                            if (canEdit) {
                                const editUrl = `${base_url}edit-staff/${row.user_id}`;
                                buttons += `
                <a href="${editUrl}" class="btn btn-sm rounded-pill btn-icon btn-warning">
                    <span class="tf-icons bx bx-edit-alt bx-18px"></span>
                </a>
            `;
                            }

                            if (canDelete) {
                                if (buttons !== '') {
                                    buttons += ' ';
                                }
                                buttons += `
                <a href="javascript:void(0);" onclick="DeleteStaff(${row.user_id})"
                    class="btn btn-sm rounded-pill btn-icon btn-danger">
                    <span class="tf-icons bx bx-trash bx-18px"></span>
                </a>
            `;
                            }

                            return buttons;
                        },
                        orderable: false,
                        searchable: false
                    }

                ]
            });

            // Size Data Table Code
            $('#SizeMasterDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'size-action',
                    type: "POST",
                    data: function(d) {
                        d._token = '{{ csrf_token() }}'; // Required for POST in Laravel
                        d.flag = "List";
                    }
                },
                columns: [{
                        data: null, // This column's data won't come directly from the server
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'size'
                    },
                    {
                        data: 'seq_no'
                    },

                    {
                        data: null,
                        render: function(data, type, row) {
                            const canEdit = userPermissions.includes('Size-Edit') || userRole ===
                                'Super-Admin';
                            const canDelete = userPermissions.includes('Size-Delete') ||
                                userRole === 'Super-Admin';

                            let buttons = '';

                            if (canEdit) {
                                buttons += `
                <button type="button" class="btn btn-sm rounded-pill btn-icon btn-warning"
                    onclick="EditSizeData(${row.size_id})">
                    <span class="tf-icons bx bx-edit-alt bx-18px"></span>
                </button>
            `;
                            }

                            if (canDelete) {
                                if (buttons !== '') {
                                    buttons += ' ';
                                }
                                buttons += `
                <button type="button" class="btn btn-sm rounded-pill btn-icon btn-danger"
                    onclick="DeleteSizeData(${row.size_id})">
                    <span class="tf-icons bx bx-trash bx-18px"></span>
                </button>
            `;
                            }

                            return buttons;
                        },
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            // F Data Table Code
            $('#ColorMasterDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'color-action',
                    type: "POST",
                    data: function(d) {
                        d._token = '{{ csrf_token() }}'; // Required for POST in Laravel
                        d.flag = "List";
                    }
                },
                columns: [{
                        data: null, // This column's data won't come directly from the server
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'color_nm'
                    },
                    {
                        data: 'color_cd'
                    },
                    {
                        data: 'color_cd', // This is the data field from your backend
                        render: function(data, type, row) {
                            // Check if data (color_cd) is valid, otherwise provide a default or handle error
                            const colorValue = data ? data :
                                '#FFFFFF'; // Default to white if color_cd is null/empty
                            return `<input type="color" value="${colorValue}" class="form-control" readonly style="width: 120px; height: 35px; cursor: default;">`;
                        },
                        orderable: false, // Usually, color swatches aren't sorted
                        searchable: false // Usually, color swatches aren't searched
                    },
                    {
                        data: 'seq_no'
                    },

                    {
                        data: null,
                        render: function(data, type, row) {
                            const canEdit = userPermissions.includes('Color-Edit') || userRole ===
                                'Super-Admin';
                            const canDelete = userPermissions.includes('Color-Delete') ||
                                userRole === 'Super-Admin';

                            let buttons = '';

                            if (canEdit) {
                                buttons += `
                <button type="button" class="btn btn-sm rounded-pill btn-icon btn-warning"
                    onclick="EditColorData(${row.color_id})">
                    <span class="tf-icons bx bx-edit-alt bx-18px"></span>
                </button>
            `;
                            }

                            if (canDelete) {
                                if (buttons !== '') {
                                    buttons += ' ';
                                }
                                buttons += `
                <button type="button" class="btn btn-sm rounded-pill btn-icon btn-danger"
                    onclick="DeleteColorData(${row.color_id})">
                    <span class="tf-icons bx bx-trash bx-18px"></span>
                </button>
            `;
                            }

                            return buttons;
                        },
                        orderable: false,
                        searchable: false
                    }

                ]
            });



            // F Data Table Code
            $('#CouponCodeDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'coupon-code-action',
                    type: "POST",
                    data: function(d) {
                        d._token = '{{ csrf_token() }}'; // Required for POST in Laravel
                        d.flag = "List";
                    }
                },
                columns: [{
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'coupon_code'
                    },
                    {
                        data: 'discount_type',
                        render: function(data) {
                            return data.charAt(0).toUpperCase() + data.slice(1); // Capitalize
                        }
                    },
                    {
                        data: 'discount',
                        render: function(data, type, row) {
                            if (row.discount_type == 'percentage') {
                                return `${row.discount}% Off`;
                            } else if (row.discount_type == 'fixed') {
                                return `Flat ₹${parseFloat(row.discount).toFixed(2)} Off`;
                            } else {
                                return '-';
                            }
                        }
                    },
                    {
                        data: 'applicable_for',
                        render: function(data) {
                            let label = 'All Users';
                            if (data == '1') label = 'All Users';
                            else if (data == '2') label = 'New Users Only'
                            else if (data == '3') label = 'Second-Time Buyers';
                            else if (data == '4') label = 'First 5 Orders';

                            return `<span class="badge bg-dark">${label}</span>`;
                        },
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'total_usage_limit'
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            const canEdit = userPermissions.includes('Coupon-Code-Edit') ||
                                userRole ===
                                'Super-Admin';
                            const canDelete = userPermissions.includes('Coupon-Code-Delete') ||
                                userRole === 'Super-Admin';

                            let buttons = '';

                            if (canEdit) {
                                buttons += `
                    <button type="button" class="btn btn-sm rounded-pill btn-icon btn-warning"
                        onclick="EditCouponData(${row.code_id})">
                        <span class="tf-icons bx bx-edit-alt bx-18px"></span>
                    </button>
                `;
                            }

                            if (canDelete) {
                                if (buttons !== '') {
                                    buttons += ' ';
                                }
                                buttons += `
                    <button type="button" class="btn btn-sm rounded-pill btn-icon btn-danger"
                        onclick="DeleteCouponData(${row.code_id})">
                        <span class="tf-icons bx bx-trash bx-18px"></span>
                    </button>
                `;
                            }

                            return buttons;
                        },
                        orderable: false,
                        searchable: false
                    }
                ]

            });



            // Market Place Data Table Code
            $('#MarketPlaceModalDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'market-place-action',
                    type: "POST",
                    data: function(d) {
                        d._token = '{{ csrf_token() }}'; // Required for POST in Laravel
                        d.flag = "List";
                    }
                },
                columns: [{
                        data: null, // This column's data won't come directly from the server
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'place_nm'
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            const canEdit = userPermissions.includes('Market-Place-Edit') ||
                                userRole ===
                                'Super-Admin';
                            const canDelete = userPermissions.includes('Market-Place-Delete') ||
                                userRole ===
                                'Super-Admin';

                            let buttons = '';

                            if (canEdit) {
                                buttons += `
                <button type="button" class="btn btn-sm rounded-pill btn-icon btn-warning"
                    onclick="EditMarketPlaceData(${row.market_place_id})">
                    <span class="tf-icons bx bx-edit-alt bx-18px"></span>
                </button>
            `;
                            }

                            if (canDelete) {
                                if (buttons !== '') buttons += ' ';
                                buttons += `
                <button type="button" class="btn btn-sm rounded-pill btn-icon btn-danger"
                    onclick="DeleteMarketPlaceData(${row.market_place_id})">
                    <span class="tf-icons bx bx-trash bx-18px"></span>
                </button>
            `;
                            }

                            return buttons;
                        },
                        orderable: false,
                        searchable: false
                    }

                ]
            });

            // Role List Data Table Code
            $('#RoleListDatatable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'role-permission-action',
                    type: "POST",
                    data: function(d) {
                        d._token = '{{ csrf_token() }}'; // Required for POST in Laravel
                        d.flag = "List";
                    }
                },
                columns: [
                    // 1. Count Column (equivalent to $loop->iteration)
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'role_nm'
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            const encodedId = btoa(row.id);
                            const editUrl = `{{ config('app.url') }}admin/edit-role/${encodedId}`;


                            const canEdit = userPermissions.includes('Role-Edit') || userRole ===
                                'Super-Admin';
                            const canDelete = userPermissions.includes('Role-Delete') ||
                                userRole === 'Super-Admin';

                            let buttons = '';

                            if (canEdit) {
                                buttons += `
                <a href="${editUrl}" class="btn btn-sm rounded-pill btn-icon btn-warning">
                    <span class="tf-icons bx bx-edit-alt bx-18px"></span>
                </a>
            `;
                            }

                            if (canDelete) {
                                if (buttons !== '') buttons += ' ';
                                buttons += `
                <a href="javascript:void(0);" onclick="DeleteRole(${row.id})"
                    class="btn btn-sm rounded-pill btn-icon btn-danger">
                    <span class="tf-icons bx bx-trash bx-18px"></span>
                </a>
            `;
                            }

                            return buttons;
                        },
                        orderable: false,
                        searchable: false
                    }

                ]
            });


            // Role List Data Table Code
            $('#VenderListDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'vender-action',
                    type: "POST",
                    data: function(d) {
                        d._token = '{{ csrf_token() }}'; // Required for POST in Laravel
                        d.flag = "List";
                    }
                },
                columns: [
                    // 1. Count Column (equivalent to $loop->iteration)
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'vender_nm'
                    },
                    {
                        data: 'mobile_number'
                    },
                    {
                        data: 'address'
                    },
                    {
                        data: 'status',
                        render: function(data, type, row) {
                            if (data == 1) {
                                return '<span class="badge rounded-pill bg-success">Active</span>';
                            } else {
                                return '<span class="badge rounded-pill bg-danger">Deactive</span>';
                            }
                        },
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            const canEdit = userPermissions.includes('Vender-Edit') || userRole ===
                                'Super-Admin';
                            const canDelete = userPermissions.includes('Vender-Delete') ||
                                userRole === 'Super-Admin';

                            let buttons = '';

                            if (canEdit) {
                                buttons += `
                <button type="button" class="btn btn-sm rounded-pill btn-icon btn-warning"
                    onclick="EditVenderData(${row.vender_id})">
                    <span class="tf-icons bx bx-edit-alt bx-18px"></span>
                </button>
            `;
                            }

                            if (canDelete) {
                                if (buttons !== '') {
                                    buttons += ' ';
                                }
                                buttons += `
                <button type="button" class="btn btn-sm rounded-pill btn-icon btn-danger"
                    onclick="DeleteVenderData(${row.vender_id})">
                    <span class="tf-icons bx bx-trash bx-18px"></span>
                </button>
            `;
                            }

                            return buttons;
                        },
                        orderable: false,
                        searchable: false
                    }
                ]
            });


            // Product List DataTable
            $('#ProductListDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'product-add-action',
                    type: "POST",
                    data: function(d) {
                        d._token = '{{ csrf_token() }}'; // Laravel CSRF token
                        d.flag = "List";
                    }
                },
                columns: [{
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },

                    {
                        data: 'product_cd'
                    },
                    {
                        data: 'product_nm'
                    },
                    {
                        data: 'category_nm'
                    },
                    {
                        data: 'sub_category_nm'
                    },
                    {
                        data: 'remaining_qty'
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            const canEdit = userPermissions.includes('Purchase-Stock-Edit') ||
                                userRole === 'Super-Admin';
                            const canDelete = userPermissions.includes('Purchase-Stock-Delete') ||
                                userRole === 'Super-Admin';

                            let buttons = `
                    <a href="${base_url}product-more-info/${row.product_id}" class="btn btn-sm btn-secondary">
                        More Info
                    </a>
                    <a href="${base_url}add-stock/${row.product_id}" class="btn btn-sm btn-primary">
                        Add Stock
                    </a>
                    <a href="${base_url}stock-history/${row.product_id}" class="btn btn-sm btn-info">
                        Stock History
                    </a>
                `;

                            if (canEdit) {
                                buttons += `
                        <button type="button" class="btn btn-sm rounded-pill btn-icon btn-warning"
                            onclick="EditProductData(${row.product_id})">
                            <span class="tf-icons bx bx-edit-alt bx-18px"></span>
                        </button>
                    `;
                            }

                            if (canDelete) {
                                buttons += `
                        <button type="button" class="btn btn-sm rounded-pill btn-icon btn-danger"
                            onclick="DeleteProductData(${row.product_id})">
                            <span class="tf-icons bx bx-trash bx-18px"></span>
                        </button>
                    `;
                            }

                            return buttons;
                        }
                    }
                ]
            });


            // Manage Stock List DataTable
            $('#ManageStockListDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'manage-stock-action',
                    type: "POST",
                    data: function(d) {
                        d._token = '{{ csrf_token() }}'; // Laravel CSRF token
                        d.flag = "List";
                    }
                },
                columns: [{
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'product_nm'
                    },
                    {
                        data: 'category_nm'
                    },
                    {
                        data: 'total_qty'
                    },
                    {
                        data: 'sell_qty'
                    },
                    {
                        data: 'reserve_qty'
                    },
                    {
                        data: 'remaining_qty'
                    },
                    {
                        data: 'status',
                        render: function(data, type, row) {
                            if (data == 1) {
                                return `<span class="badge bg-success">Published</span>`;
                            } else {
                                return `<span class="badge bg-danger">Draft</span>`;
                            }
                        }
                    }, {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            const canPublished = userPermissions.includes(
                                'Manage-Stock-Published') || userRole === 'Super-Admin';
                            const canDraft = userPermissions.includes('Manage-Stock-Draft') ||
                                userRole === 'Super-Admin';
                            const canMarketPlace = userPermissions.includes(
                                'Manage-Stock-Market-Place') || userRole === 'Super-Admin';

                            let buttons = `
            
        `;
                            // <a href="#" data-bs-toggle="modal" data-bs-target="#ProductDetailsModal" class="btn btn-sm btn-secondary" title="View Product Details">
                            //                 <i class="bx bx-show"></i>&nbsp;View Product
                            //             </a>
                            // If current status is Published (1), show Draft button
                            if (row.status == 1 && canDraft) {
                                buttons += `
                <a href="${base_url}published-stock/${row.product_id}" class="btn btn-sm btn-danger" title="Move to Draft">
                    <i class="bx bx-x"></i>&nbsp;Draft
                </a>
            `;
                            }

                            // If current status is Draft (0), show Published button
                            if (row.status == 0 && canPublished) {
                                buttons += `
                <a href="${base_url}published-stock/${row.product_id}" class="btn btn-sm btn-success" title="Publish">
                    <i class="bx bx-check"></i>&nbsp;Published
                </a>
            `;
                            }

                            // Marketplace button
                            if (canMarketPlace) {
                                buttons += `
                <a href="${base_url}sell-product-market-place/${row.product_id}" class="btn btn-sm btn-dark" title="Sell On Market Place">
                    <i class="bx bx-store"></i>&nbsp;Sell On Market Place
                </a>
            `;
                            }

                            return buttons;
                        }
                    }

                ]
            });



            // $('#CancellationRequestsDataTable').DataTable({
            //     processing: true,
            //     serverSide: true,
            //     ajax: {
            //         url: base_url + 'cancellation-requests-action',
            //         type: "POST",
            //         data: function(d) {
            //             d._token = '{{ csrf_token() }}';
            //             d.flag = "List";
            //             console.log(d); // For debugging
            //         }
            //     },
            //     columns: [{
            //             data: 'cancel_id'
            //         },
            //         {
            //             data: 'order_no'
            //         },
            //         {
            //             data: 'name'
            //         },
            //         {
            //             data: 'cancel_date'
            //         },
            //         {
            //             data: 'final_amount',
            //             render: function(data) {
            //                 return '₹ ' + parseFloat(data).toFixed(2);
            //             }
            //         },
            //         {
            //             data: 'cancel_reason'
            //         },
            //         {
            //             data: 'order_activity',
            //             render: function(data) {
            //                 let badgeClass = 'bg-secondary';
            //                 let stsText = 'Unknown';

            //                 switch (parseInt(data)) {
            //                     case 6:
            //                         badgeClass = 'bg-info';
            //                         stsText = 'Requested';
            //                         break;
            //                     case 7:
            //                         badgeClass = 'bg-primary';
            //                         stsText = 'Approved';
            //                         break;
            //                     case 8:
            //                         badgeClass = 'bg-warning';
            //                         stsText = 'Initiated';
            //                         break;
            //                     case 9:
            //                         badgeClass = 'bg-orange';
            //                         stsText = 'Refund Credited';
            //                         break;
            //                     case 10:
            //                         badgeClass = 'bg-success';
            //                         stsText = 'Cancelled';
            //                         break;
            //                 }

            //                 return `<span class="badge ${badgeClass}">${stsText}</span>`;
            //             }
            //         },
            //         {
            //             data: 'order_id',
            //             orderable: false,
            //             searchable: false,
            //             render: function(data) {
            //                 var order_id = btoa(data);
            //                 var order_status = btoa(2);
            //                 return `
        //                     <a href="${base_url}view-order/${order_status}/${order_id}" class="btn btn-sm rounded-pill btn-icon btn-secondary">
        //                         <span class="tf-icons bx bx-show bx-18px"></span>
        //                     </a>
        //                 `;
            //             }
            //         }
            //     ]
            // });


            $('#CustomerListDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'customer-profile-action',
                    type: "POST",
                    data: function(d) {
                        d._token = '{{ csrf_token() }}';
                        d.flag = "List";
                    }
                },
                columns: [{
                        data: 'user_common_id'
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'email'
                    },
                    {
                        data: 'contact_no'
                    },
                    {
                        data: 'register_date'
                    },
                    {
                        data: 'TotalOrder'
                    },
                    {
                        data: 'active_sts',
                        render: function(data) {
                            let badgeClass = data == 1 ? 'bg-success' : 'bg-danger';
                            let stsText = data == 1 ? 'Active' : 'Deactive';
                            return `<span class="badge ${badgeClass}">${stsText}</span>`;
                        }
                    },
                    {
                        data: 'user_id',
                        orderable: false,
                        searchable: false,
                        render: function(data) {
                            var user_id = encodeAdminUrlSegment(data);
                            return `
                    <a href="${base_url}customer-profile/${user_id}" class="btn btn-sm rounded-pill btn-icon btn-secondary"><span class="tf-icons bx bx-show bx-18px"></span></a>
                            <a href="javascript:void(0);" onclick="DeleteCustomer(${data})" class="btn btn-sm rounded-pill btn-icon btn-danger"><span class="tf-icons bx bx-trash bx-18px"></span></a>
                `;
                        }
                    }
                ]
            });


            $('#CartProductDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'cart-action',
                    type: "POST",
                    data: function(d) {
                        d._token = '{{ csrf_token() }}';
                        d.flag = "List";
                    }
                },
                columns: [
                    { data: null, orderable: false, searchable: false, render: function(data, type, row, meta) { return meta.row + meta.settings._iDisplayStart + 1; } },
                    { data: 'name' },
                    { data: 'email' },
                    { data: 'contact_no' },
                    { data: 'total_items' },
                    { data: 'total_qty' },
                    {
                        data: 'user_id',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `<button class="btn btn-sm btn-primary rounded-pill" onclick="viewCartProducts(${data}, '${row.name}')"><i class="bx bx-show me-1"></i>View Product</button>`;
                        }
                    }
                ]
            });

            $('#ManageCustomerOrderDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'customer-profile-action',
                    type: "POST",
                    data: function(d) {
                        d._token = '{{ csrf_token() }}';
                        d.flag = "List";
                    }
                },
                columns: [{
                        data: 'order_no'
                    },
                    {
                        data: 'order_date'
                    },
                    {
                        data: 'order_activity',
                        render: function(data) {
                            let badgeClass = 'bg-secondary';
                            let stsText = 'Unknown';

                            switch (parseInt(data)) {
                                case 1:
                                    badgeClass = 'bg-info';
                                    stsText = 'Ready to Dispatch';
                                    break;
                                case 2:
                                    badgeClass = 'bg-primary';
                                    stsText = 'Dispatched';
                                    break;
                                case 3:
                                    badgeClass = 'bg-warning';
                                    stsText = 'In Transit';
                                    break;
                                case 4:
                                    badgeClass = 'bg-orange';
                                    stsText = 'Out for Delivery';
                                    break;
                                case 5:
                                    badgeClass = 'bg-success';
                                    stsText = 'Delivered';
                                    break;
                            }

                            return `<span class="badge ${badgeClass}">${stsText}</span>`;
                        }
                    },
                    {
                        data: 'total_amount',
                        render: function(data) {
                            return '₹ ' + parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        data: 'order_id',
                        orderable: false,
                        searchable: false,
                        render: function(data) {
                            var order_id = btoa(data);
                            var order_status = btoa(1);
                            return `
                                <a href="${base_url}view-order/${order_status}/${order_id}" class="btn btn-sm rounded-pill btn-icon btn-secondary">
                                    <span class="tf-icons bx bx-show bx-18px"></span>
                                </a>
                            `;
                        }
                    }
                ]
            });


            $('#StockPurchaseHistoryDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'stock-history-action',
                    type: "POST",
                    data: function(d) {
                        d._token = '{{ csrf_token() }}';
                        d.flag = "List";
                        console.log(d);
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'invoice_no'
                    },
                    {
                        data: 'purchase_date'
                    },
                    {
                        data: 'size_detail_html',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'total_qty'
                    },
                    {
                        data: 'total_amt'
                    },
                    {
                        data: 'invoice_no',
                        render: function(data) {
                            var invoice_no = btoa(data);
                            return `
                    
                    <a href="{{ config('app.url') }}admin/stock-history-details/${invoice_no}" class="btn btn-sm btn-secondary p-1">
                                <i class="bx bx-show"></i>
                            </a>
                `;
                        },
                        orderable: false,
                        searchable: false
                    }
                ]
            });






            $('#TestimonialListDataTable').DataTable();

            $('#MarketPlaceOrderIndexDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'market-place-order-action',
                    type: "POST",
                    data: function(d) {
                        d._token = $('meta[name="csrf-token"]').attr('content');
                        d.flag = "Market-place-order-List";
                    }
                },
                columns: [{
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'place_nm'
                    },
                    {
                        data: 'invoice_no'
                    },
                    {
                        data: 'contact_no'
                    },
                    {
                        data: 'email_id'
                    },
                    {
                        data: 'sell_date'
                    },
                    {
                        data: 'total_amt',
                        render: function(data) {
                            return '₹ ' + data;
                        }
                    },

                    {
                        data: 'order_status',
                        render: function(data) {
                            let badgeClass = 'bg-secondary';
                            let stsText = 'Unknown';

                            switch (parseInt(data)) {
                                case 0:
                                    badgeClass = 'bg-warning';
                                    stsText = 'Pending';
                                    break;
                                case 1:
                                    badgeClass = 'bg-success';
                                    stsText = 'Complete';
                                    break;
                                case 2:
                                    badgeClass = 'bg-danger';
                                    stsText = 'Cancel';
                                    break;
                            }

                            return `<span class="badge ${badgeClass}">${stsText}</span>`;
                        }
                    },
                    {
                        data: 'sell_id',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            const isDisabled = row.order_status == 1 ? 'disabled-btn' : '';
                            return `
                            <a href="javascript:void(0);" onclick="ViewOrderDetails(${data})" class="btn btn-sm rounded-pill btn-icon btn-secondary">
                            <span class="tf-icons bx bx-show bx-18px"></span>
                        </a>
            <button type="button" onclick="UpdateMarketPlaceOrderStatus(${data})" class="btn btn-primary btn-sm ${isDisabled}">
                Update Status
            </button>
        `;
                        }
                    }
                ]
            });


            $('#LowStockAlertDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'low-stock-alert-action',
                    type: "POST",
                    data: function(d) {
                        d._token = $('meta[name="csrf-token"]').attr('content');
                        d.flag = "List";
                    }
                },
                columns: [{
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'product_nm'
                    },
                    {
                        data: 'category_nm'
                    },
                    {
                        data: 'sub_category_nm'
                    },
                    {
                        data: 'remaining_qty'
                    },
                    {
                        data: 'product_id',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `
                            <a href="{{ config('app.url') }}admin/stock-purchases" class="btn btn-sm btn-secondary">View</a>
        `;
                        }
                    }
                ]
            });

            $('#IndexPurchaseReturnOrderDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'purchase-return-action',
                    type: "POST",
                    data: function(d) {
                        d._token = $('meta[name="csrf-token"]').attr('content');
                        d.flag = "Pending-Return-List";
                    }
                },
                columns: [{
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'invoice_no'
                    },
                    {
                        data: 'vender_nm'
                    },
                    {
                        data: 'return_date'
                    },
                    {
                        data: 'qty_return'
                    },
                    {
                        data: 'return_reason',
                    },
                    {
                        data: 'status',
                        render: function(data) {
                            let badgeClass = 'bg-secondary';
                            let stsText = 'Unknown';

                            switch (parseInt(data)) {
                                case 0:
                                    badgeClass = 'bg-warning';
                                    stsText = 'Pending';
                                    break;

                                case 1:
                                    badgeClass = 'bg-success';
                                    stsText = 'Completed';
                                    break;
                            }

                            return `<span class="badge ${badgeClass}">${stsText}</span>`;
                        }
                    },
                    {
                        data: 'return_id',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            // `row.status` contains the status value for this row
                            const disabledClass = row.status == 1 ? 'disabled-btn' : '';

                            return `
            <a href="javascript:void(0);" onclick="ViewReturnOrderData(${data})" class="btn btn-sm rounded-pill btn-icon btn-secondary">
                <span class="tf-icons bx bx-show bx-18px"></span>
            </a>
            <a href="javascript:void(0);" onclick="ViewUpdateReturnStatusModal(${data})" class="btn btn-sm btn-info ${disabledClass}">Update</a>
        `;
                        }
                    }
                ]
            });

        });


        let editorInstanceProject;

        ClassicEditor.create(document.querySelector('#full-editor'))
            .then(editor => {
                editorInstanceProject = editor; // Store the editor instance
                editor.ui.view.editable.element.style.height = '550px!important';
            })
            .catch(error => {
                console.error(error);
            });


        function UpdateAbout() {
            var aboutUsContent = editorInstanceProject.getData();

            var data = {
                'about_us': aboutUsContent,
                'flag': "Update-About"
            }

            loaderShow()

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + "setting-action",
                data: data,
                dataType: "json",
                success: function(response) {
                    loaderHide()
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');

                        setInterval(function() {
                            location.reload();
                        }, 500);
                    } else if (response.status == '0') {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
        }
    </script>

    <script>
        $(document).ready(function() {
            $('#processingOrdersDataTable').DataTable();
        });


        function AccountActiveDeactive(sts) {
            var msg = "";
            if (sts == 1) {
                msg = "Are you sure you want to activate the account?";
            } else {
                msg = "Are you sure you want to deactivate the account?";
            }
            Swal.fire({
                title: 'Are you sure?',
                text: msg,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, confirm!',
                customClass: {
                    confirmButton: 'btn btn-primary me-3',
                    cancelButton: 'btn btn-label-secondary'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    var user_id = document.getElementById("user_id").value;
                    var data = {
                        'sts': sts,
                        'user_id': user_id,
                        'flag': "Account-Active-Deactive"
                    }


                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        type: "POST",
                        url: base_url + 'customer-profile-action',
                        data: data,
                        dataType: "json",
                        success: function(response) {
                            console.log(response);
                            if (response.status == '1') {
                                toastr.success(response.message, 'Success');

                                location.reload();

                            } else {
                                toastr.error(response.message, 'Error');
                            }
                        }
                    });
                    return false;
                }
            });

        }
    </script>
<script>
        document.addEventListener('DOMContentLoaded', function () {
            var currentType = 'received'; // Default tab
            
            // Initialize datatable
            var table = $('#PaymentHistoryDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ config('app.url') }}admin/payment-history-action',
                    type: 'POST',
                    data: function (d) {
                        d._token = '{{ csrf_token() }}';
                        d.flag = 'List';
                        d.type = currentType;
                    }
                },
                columns: [
                    { data: 'order_no', name: 'order_no' },
                    { data: 'customer_name', name: 'customer_name' },
                    { data: 'contact', name: 'contact' },
                    { data: 'email', name: 'email' },
                    { data: 'amount', name: 'amount', render: function(data) { return '₹ ' + parseFloat(data).toFixed(2); } },
                    { data: 'payment_date', name: 'payment_date', render: function(data) { return formatDateToSimple(data); } },
                    { 
                        data: 'status', 
                        name: 'status', 
                        orderable: false, 
                        searchable: false,
                        render: function(data, type, row) {
                            // Return the status badge HTML
                            if (currentType === 'received') {
                                return '<span class="badge" style="background-color: #28a745; color: white;"><i class="fas fa-check-circle"></i> Received</span>';
                            } else {
                                return '<span class="badge" style="background-color: #ffc107; color: #000;"><i class="fas fa-undo"></i> Refunded</span>';
                            }
                        }
                    },
                    { 
                        data: 'actions', 
                        name: 'actions', 
                        orderable: false, 
                        searchable: false,
                        render: function(data, type, row) {
                            // Create the button with proper data attribute
                            var paymentData = JSON.stringify(row).replace(/"/g, '&quot;');
                            return '<button class="btn btn-sm btn-primary view-payment-details" data-payment="' + paymentData + '"><i class="fas fa-eye"></i> View</button>';
                        }
                    }
                ]
            });

            // Tab click handler
            $('#paymentTabs .nav-link').on('click', function(e) {
                e.preventDefault();
                
                // Update active tab
                $('#paymentTabs .nav-link').removeClass('active');
                $(this).addClass('active');
                
                // Update current type
                currentType = $(this).data('type');
                
                // Reload table
                table.ajax.reload();
            });

            // Helper: format Date to '12 Jan 2025' style
            function formatDateToSimple(input) {
                if (!input) return '-';
                try {
                    var d;
                    if (typeof input === 'number') {
                        d = new Date(input * 1000);
                    } else if (/^\d+$/.test(input)) {
                        d = new Date(parseInt(input, 10) * 1000);
                    } else {
                        d = new Date(input);
                    }
                    if (isNaN(d.getTime())) return input;
                    var day = d.getDate();
                    var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                    var mon = months[d.getMonth()];
                    var year = d.getFullYear();
                    return day + ' ' + mon + ' ' + year;
                } catch (e) {
                    return input;
                }
            }

            // View details click handler
            $(document).on('click', '.view-payment-details', function() {
                var dataAttr = $(this).attr('data-payment');
                var data;
                
                try {
                    // Decode HTML entities and parse JSON
                    var decoded = $('<textarea/>').html(dataAttr).text();
                    data = JSON.parse(decoded);
                } catch (e) {
                    console.error('Error parsing payment data:', e);
                    alert('Error loading payment details');
                    return;
                }
                
                $('#modal_order_no').text('Order #' + (data.order_no || '-'));
                $('#modal_customer_name').text(data.customer_name || '-');
                $('#modal_contact').text(data.contact || '-');
                $('#modal_email').text(data.email || '-');
                $('#modal_payment_date').text(formatDateToSimple(data.payment_date) || '-');
                $('#modal_amount').text('₹ ' + parseFloat(data.amount).toFixed(2));
                $('#modal_payment_method').text(data.payment_method || '-');
                $('#modal_payment_id').text(data.payment_id || '-');
                
                // Set status badge
                if (currentType === 'received') {
                    $('#modal_status').html('<span class="badge" style="background-color: #28a745; color: white;"><i class="fas fa-check-circle"></i> Received</span>');
                } else {
                    $('#modal_status').html('<span class="badge" style="background-color: #ffc107; color: #000;"><i class="fas fa-undo"></i> Refunded</span>');
                }
                
                $('#PaymentDetailsModal').modal('show');
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#BlogDataTable').DataTable();
        });


        if (page_active_id == "Return") {
            if ($('#ReplacementOrderDataTable').length && !window.replacementTableSelfManaged) {
                GetReplacementOrderRequest();
            }
            if ($('#ReturnOrderDataTable').length && !window.returnTableSelfManaged) {
                GetReturnOrderRequest();
            }
        }

        if (page_active_id == "Purchase-Return") {
            GetPurchaseReturnequest()
        }

        if (page_active_id == "Dashboard") {
            // initOrderTable();
            // Ensure SelectOrderStatusType exists (manage-order page may rely on it)
            if (typeof SelectOrderStatusType !== 'function') {
                window.SelectOrderStatusType = function(id) {
                    const map = {
                        2: 'Ready for Shipment',
                        3: 'Picked Up',
                        4: 'In Transit',
                        5: 'Out for Delivery',
                        6: 'Delivered',
                        7: 'Lost Order',
                        8: 'Return'
                    };

                    const status = map[id];
                    if (!status) return;

                    if (typeof window.initOrderStatusTable === 'function') {
                        try { window.initOrderStatusTable(status); return; } catch (e) {}
                    }

                    const $tabs = $('#orderStatusTabs .nav-link');
                    if ($tabs.length) {
                        const $match = $tabs.filter(function() { return $(this).data('status') === status; });
                        if ($match.length) { $match.trigger('click'); return; }
                    }
                };
            }
            SelectOrderStatusType(2);
        }

        $(document).ready(function() {
            if (page_active_id == "Manage-Stock") {
                var ProductImageUploadStatus = document.getElementById("ProductImageUploadStatus").value;
                if (ProductImageUploadStatus == 1) {
                    $("#ProductImageUploadAlert").modal('show');
                }
            }
        });



        
    (function(){
        if ($('#orderStatusTabs').length === 0) {
            return;
        }

        let deliveryTable;
        let returnTable;

        function isReturnTab(status) {
            return String(status || '').trim().toLowerCase() === 'return';
        }

        function destroyDataTable(selector) {
            if ($.fn.DataTable.isDataTable(selector)) {
                $(selector).DataTable().clear().destroy();
            }
        }

        function toggleReturnView(isReturn) {
            if ($('#returnOrderFilters').length) {
                $('#returnOrderFilters').toggleClass('d-none', !isReturn);
            }
            if ($('#deliveryOrderTableWrap').length) {
                if (isReturn) {
                    $('#deliveryOrderTableWrap').addClass('d-none');
                } else {
                    $('#deliveryOrderTableWrap').removeClass('d-none');
                }
            }
            if ($('#returnOrderTableWrap').length) {
                if (isReturn) {
                    $('#returnOrderTableWrap').removeClass('d-none');
                } else {
                    $('#returnOrderTableWrap').addClass('d-none');
                }
            }
        }

        function createDeliveryDataTable(status) {
            if (isReturnTab(status)) {
                createReturnDataTable();
                return;
            }

            toggleReturnView(false);
            destroyDataTable('#ManageOrderReturnDataTable');
            if (returnTable) {
                returnTable = null;
            }
            destroyDataTable('#ManageOrderDataTable');

            $('#ManageOrderDataTable tbody').empty();
            deliveryTable = $('#ManageOrderDataTable').DataTable({
                processing: true,
                serverSide: false,
                destroy: true,
                ajax: {
                    url: base_url + 'orders-by-tracking-action',
                    type: 'POST',
                    data: function(d) {
                        d._token = $('meta[name="csrf-token"]').attr('content');
                        d.flag = 'List';
                        d.status = status;
                    },
                    dataSrc: function(json) {
                        return (json && json.data) ? json.data : (Array.isArray(json) ? json : []);
                    }
                },
                columns: [
                    { data: 'order_id' },
                    { data: 'customer' },
                    { data: 'order_date' },
                    { data: 'total_amount' },
                    { data: 'discount_amount' },
                    { data: 'final_amount' },
                    { data: 'payment_mode' },
                    {
                        data: 'order_status_text',
                        render: function(data, type, row) {
                            var orderActivity = row.order_activity ? parseInt(row.order_activity) : 2;
                            var orderStatus = row.order_status ? parseInt(row.order_status) : 1;

                            if (orderStatus === 1) {
                                switch(orderActivity) {
                                    case 1:
                                    case 2: return '<span class="badge" style="background-color: #007bff; color: white;">Ready for Shipment</span>';
                                    case 3: return '<span class="badge" style="background-color: #fd7e14; color: white;">Picked Up</span>';
                                    case 4: return '<span class="badge" style="background-color: #6f42c1; color: white;">In Transit</span>';
                                    case 5: return '<span class="badge" style="background-color: #e83e8c; color: white;">Out for Delivery</span>';
                                    case 6: return '<span class="badge" style="background-color: #28a745; color: white;">Delivered</span>';
                                    case 7: return '<span class="badge" style="background-color: #dc3545; color: white;">Lost Order</span>';
                                    default: return '<span class="badge" style="background-color: #6c757d; color: white;">' + (data || 'Unknown') + '</span>';
                                }
                            } else if (orderStatus === 2) {
                                switch(orderActivity) {
                                    case 1: return '<span class="badge" style="background-color: #ffc107; color: #000;">Cancellation Requested</span>';
                                    case 2: return '<span class="badge" style="background-color: #17a2b8; color: white;">Refund Processing</span>';
                                    case 3: return '<span class="badge" style="background-color: #28a745; color: white;">Order Cancel & Refund Complete</span>';
                                    default: return '<span class="badge" style="background-color: #dc3545; color: white;">Cancelled</span>';
                                }
                            }
                            return '<span class="badge" style="background-color: #6c757d; color: white;">' + (data || 'Unknown') + '</span>';
                        }
                    },
                    { data: 'actions', orderable: false, searchable: false }
                ]
            });
        }

        function createReturnDataTable() {
            if ($('#ManageOrderReturnDataTable').length === 0) {
                return;
            }

            toggleReturnView(true);

            destroyDataTable('#ManageOrderDataTable');
            if (deliveryTable) {
                deliveryTable = null;
            }
            destroyDataTable('#ManageOrderReturnDataTable');

            $('#ManageOrderReturnDataTable tbody').empty();

            returnTable = $('#ManageOrderReturnDataTable').DataTable({
                processing: true,
                serverSide: true,
                destroy: true,
                ajax: {
                    url: base_url + 'return-orders-action',
                    type: 'POST',
                    data: function(d) {
                        d._token = $('meta[name="csrf-token"]').attr('content');
                        d.flag = 'List';
                        d.return_type = ($('#filterReturnType').length ? $('#filterReturnType').val() : '') || '';
                        d.return_status = ($('#filterReturnStatus').length ? $('#filterReturnStatus').val() : '') || '';
                        d.date_from = ($('#filterDateFrom').length ? $('#filterDateFrom').val() : '') || '';
                        d.date_to = ($('#filterDateTo').length ? $('#filterDateTo').val() : '') || '';
                    },
                    error: function(xhr) {
                        console.error('Return orders failed to load', xhr.status, xhr.responseText);
                    }
                },
                columns: [
                    { data: 'order_id' },
                    { data: 'customer' },
                    { data: 'mobile_number' },
                    { data: 'awb_no' },
                    { data: 'courier_name' },
                    { data: 'product_name' },
                    { data: 'order_amount' },
                    { data: 'return_type', orderable: false, searchable: false },
                    { data: 'return_status' },
                    {
                        data: 'actions',
                        orderable: false,
                        searchable: false,
                        render: function (data) { return data || ''; }
                    }
                ],
                order: [[0, 'desc']],
                drawCallback: function() {
                    try { returnTable.columns.adjust(); } catch (e) {}
                }
            });
        }

        function applyDashboardOrderCounts(counts) {
            if (!counts) return;
            if ($('#dashboardNewOrderCount').length) {
                $('#dashboardNewOrderCount').text(counts.new_orders ?? 0);
            }
            if ($('#dashboardCustomerReturnCount').length) {
                $('#dashboardCustomerReturnCount').text(counts.customer_returns ?? 0);
            }
            if ($('#dashboardRtoOrderCount').length) {
                $('#dashboardRtoOrderCount').text(counts.rto_orders ?? 0);
            }
        }

        function syncReturnInBackground() {
            if (typeof base_url === 'undefined') {
                return;
            }
            $.ajax({
                type: 'POST',
                url: base_url + 'sync-return-status',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                dataType: 'json',
                timeout: 120000,
                success: function() {
                    if (returnTable) {
                        returnTable.ajax.reload(null, false);
                    }
                },
                complete: function(xhr) {
                    try {
                        const res = xhr.responseJSON;
                        if (res && res.counts) {
                            applyDashboardOrderCounts(res.counts);
                        }
                    } catch (e) {}
                }
            });
        }

        window.initOrderStatusTable = function(status) {
            if (!status) return;
            if (isReturnTab(status)) {
                createReturnDataTable();
            } else {
                createDeliveryDataTable(status);
                if (String(status).trim().toLowerCase() === 'lost order') {
                    syncLostOrdersInBackground();
                }
            }
        };

        function syncLostOrdersInBackground() {
            if (typeof base_url === 'undefined') {
                return;
            }
            $.ajax({
                type: 'POST',
                url: base_url + 'sync-delivery-status',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                dataType: 'json',
                timeout: 120000,
                complete: function(xhr) {
                    try {
                        const res = xhr.responseJSON;
                        if (res && res.counts) {
                            applyDashboardOrderCounts(res.counts);
                        }
                    } catch (e) {}
                    if (deliveryTable) {
                        deliveryTable.ajax.reload(null, false);
                    }
                }
            });
        }

        window.initReturnOrderTable = function(skipBackgroundSync) {
            createReturnDataTable();
            if (!skipBackgroundSync) {
                syncReturnInBackground();
            }
        };

        window.reloadReturnOrderTable = function() {
            if (returnTable) {
                returnTable.ajax.reload(null, false);
            } else {
                createReturnDataTable();
            }
        };

        $(function() {
            const first = $('#orderStatusTabs .nav-link.active').data('status');
            if (first) {
                window.initOrderStatusTable(first);
            }

            $('#orderStatusTabs .nav-link').on('click', function(e) {
                e.preventDefault();
                $('#orderStatusTabs .nav-link').removeClass('active');
                $(this).addClass('active');
                const status = $(this).data('status');
                window.initOrderStatusTable(status);
                if (isReturnTab(status)) {
                    syncReturnInBackground();
                }
            });

            $('#applyReturnFilters').on('click', function() {
                if (returnTable) {
                    returnTable.ajax.reload();
                } else {
                    createReturnDataTable();
                }
            });

            $('#resetReturnFilters').on('click', function() {
                $('#filterReturnType, #filterReturnStatus, #filterDateFrom, #filterDateTo').val('');
                if (returnTable) {
                    returnTable.ajax.reload();
                }
            });
        });
    })();

        // orderTable = $('#ManageOrderDataTable').DataTable({
        //     processing: true,
        //     serverSide: true,
        //     ajax: {
        //         url: base_url + 'order-action',
        //         type: "POST",
        //         data: function(d) {
        //             d._token = '{{ csrf_token() }}';
        //             d.flag = "List";
        //         },
        //         dataSrc: function(json) {
        //             if (json.status_counts) {
        //                 setOrderStatusCounts(json.status_counts);
        //             }
        //             return json.data;
        //         }
        //     },
        //     columns: [{
        //             data: 'order_no'
        //         },
        //         {
        //             data: 'name'
        //         },
        //         {
        //             data: 'order_date'
        //         },
        //         {
        //             data: 'total_amount',
        //             render: d => '₹ ' + (+d).toFixed(2)
        //         },
        //         {
        //             data: 'discount_amount',
        //             render: d => '₹ ' + (+d).toFixed(2)
        //         },
        //         {
        //             data: 'final_amount',
        //             render: d => '₹ ' + (+d).toFixed(2)
        //         },
        //         {
        //             data: 'payment_mode'
        //         },
        //         {
        //             data: 'order_activity',
        //             render: d => {
        //                 const map = {
        //                     1: ['bg-info', 'Ready to Dispatch'],
        //                     2: ['bg-primary', 'Dispatched'],
        //                     3: ['bg-warning', 'In Transit'],
        //                     4: ['bg-orange', 'Out for Delivery'],
        //                     5: ['bg-success', 'Delivered']
        //                 };
        //                 const c = map[d] || ['bg-secondary', 'Unknown'];
        //                 return `<span class="badge ${c[0]}">${c[1]}</span>`;
        //             }
        //         },
        //         {
        //             data: 'order_id',
        //             orderable: false,
        //             searchable: false,
        //             render: function(data) {
        //                 var order_id = btoa(data);
        //                 var order_status = btoa(1);
        //                 return `
    //                         <button type="button" class="btn btn-primary btn-sm" onclick="LoadGenerateInvoice(${data})">
    //                             Invoice
    //                         </button>
    //                         <a href="${base_url}view-order/${order_status}/${order_id}" class="btn btn-sm rounded-pill btn-icon btn-secondary">
    //                             <span class="tf-icons bx bx-show bx-18px"></span>
    //                         </a>
    //                     `;
        //             }
        //         }
        //     ]
        // });


        function LoadGenerateInvoice(order_id) {

            $.ajax({
                type: "POST",
                url: base_url + "order-action",
                data: {
                    order_id: order_id,
                    flag: "Get-Generate-Order-Invoice",
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                dataType: "json",
                success: function(res) {

                    if (res.status == 1) {

                        toastr.success(res.message);

                        setInvoiceData(res);

                        $("#ViewInvoiceModal").modal("show");

                    } else {
                        toastr.error(res.message);
                    }
                },
                error: function() {
                    toastr.error("Something went wrong");
                }
            });
        }


        function setInvoiceData(data) {
            console.log(data);

            $("#inv_customer_name").text(data.user.name ?? '-');
            $("#inv_customer_email").text(data.user.email ?? '-');
            $("#inv_customer_phone").text(data.user.contact_no ?? '-');

            let productHtml = '';
            let grandTotal = 0;

            $.each(data.products, function(i, item) {

                let qty = parseFloat(item.sell_qty) || 0;
                let price = parseFloat(item.total_amt) || 0;
                let rowTotal = qty * price;

                grandTotal += rowTotal;

                productHtml += `
        <tr>
            <td style="width:36%; border-bottom:1px solid #eee;">
                ${item.product_nm} (${item.color_nm})
            </td>

            <td style="width:10%; text-align:center; border-bottom:1px solid #eee;">
                ${qty}
            </td>

            <td style="width:10%; text-align:center; border-bottom:1px solid #eee;">
                ${item.size}
            </td>

            <td style="width:17%; text-align:right; border-bottom:1px solid #eee;">
                ₹ ${price.toFixed(2)}
            </td>

            <td style="width:17%; text-align:right; border-bottom:1px solid #eee;">
                ₹ ${rowTotal.toFixed(2)}
            </td>
        </tr>`;
            });

            $("#invoiceProducts").html(productHtml);
            $("#invoiceTotalAmount").text("₹ " + grandTotal.toFixed(2));
        }



        function setOrderStatusCounts(counts) {
            for (let i = 1; i <= 5; i++) {
                $('#OrderStatus' + i + ' span.badge').text(counts[i] ?? 0);
            }
        }





        function GetPurchaseReturnequest() {
            const invoice_no = document.getElementById("InvoiceNo").value;
            const vender_name = document.getElementById("VenderName").value;
            const return_status = document.getElementById("ReturnStatus").value;

            // Destroy existing DataTable instance (if exists)
            if ($.fn.DataTable.isDataTable('#PurchaseReturnOrderDataTable')) {
                $('#PurchaseReturnOrderDataTable').DataTable().destroy();
            }

            $('#PurchaseReturnOrderDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'purchase-return-action',
                    type: "POST",
                    data: function(d) {
                        d._token = $('meta[name="csrf-token"]').attr('content');
                        d.flag = "List";
                        d.invoice_no = invoice_no;
                        d.vender_name = vender_name;
                        d.return_status = return_status;
                    }
                },
                columns: [{
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'invoice_no'
                    },
                    {
                        data: 'vender_nm'
                    },
                    {
                        data: 'return_date'
                    },
                    {
                        data: 'qty_return'
                    },
                    {
                        data: 'return_reason',
                    },
                    {
                        data: 'status',
                        render: function(data) {
                            let badgeClass = 'bg-secondary';
                            let stsText = 'Unknown';

                            switch (parseInt(data)) {
                                case 0:
                                    badgeClass = 'bg-warning';
                                    stsText = 'Pending';
                                    break;

                                case 1:
                                    badgeClass = 'bg-success';
                                    stsText = 'Completed';
                                    break;
                            }

                            return `<span class="badge ${badgeClass}">${stsText}</span>`;
                        }
                    },
                    {
                        data: 'return_id',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            // `row.status` contains the status value for this row
                            const disabledClass = row.status == 1 ? 'disabled-btn' : '';

                            return `
            <a href="javascript:void(0);" onclick="ViewReturnOrderData(${data})" class="btn btn-sm rounded-pill btn-icon btn-secondary">
                <span class="tf-icons bx bx-show bx-18px"></span>
            </a>
            <a href="javascript:void(0);" onclick="ViewUpdateReturnStatusModal(${data})" class="btn btn-sm btn-info ${disabledClass}">Update</a>
        `;
                        }
                    }
                ]
            });
        }



        function ViewUpdateReturnStatusModal(id) {
            $("#PurchaseReturnStatusModal").modal('show');
            document.getElementById("return_id").value = id;
        }


        function ViewReturnOrderData(id) {
            var data = {
                'id': id,
                'flag': "Get-Return-View-Data"
            }


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + 'purchase-return-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');
                        var return_data = response.return_data
                        var return_items = response.return_items

                        var HtmlTitle = `Purchase Return Details <span
                                class="badge bg-secondary" style="font-size:13px;">Return ID -: ${return_data.invoice_no}
                            </span> `;

                        let loopHtml = '';

                        return_items.forEach(val => {
                            const qty = parseFloat(val.return_qty) || 0;
                            const price = parseFloat(val.purchase_price) || 0;
                            const total = qty * price;

                            loopHtml += `
        <tr>
            <td>${val.product_nm ?? '-'}</td>
            <td>${qty}</td>
            <td>₹ ${price.toFixed(2)}</td>
            <td>₹ ${total.toFixed(2)}</td>
        </tr>
    `;
                        });


                        var TableData = `<div class="product-details-section">
                            <div class="purchase-return-vender-info">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <label for="" style="font-weight:600;">Vendor Name</label>
                                        <p>${return_data.vender_nm}</p>
                                    </div>

                                    <div class="col-lg-6">
                                        <label for="" style="font-weight:600;">Contact Number</label>
                                        <p>${return_data.mobile_number}</p>
                                    </div>

                                    <div class="col-lg-6">
                                        <label for="" style="font-weight:600;">Email</label>
                                        <p>${return_data.email_address}</p>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="" style="font-weight:600;">Return Date</label>
                                        <p>${return_data.return_date}</p>
                                    </div>

                                    <div class="col-lg-12">
                                        <label for="" style="font-weight:600;">Address</label>
                                        <p>${return_data.address}</p>
                                    </div>

                                </div>
                            </div>
                            <hr>

                            <div class="row">
                                <div class="col-lg-12">
                                    <label class="mb-2"><b>Product Details</b></label>
                                    <table class="table table-striped table-hover table-bordered">
                                        <thead>
                                            <tr>
                                                <th scope="col">Product</th>
                                                <th scope="col">Qty</th>
                                                <th scope="col">Price</th>
                                                <th scope="col">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        ${loopHtml}

                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="row mt-5">
                                <div class="col-lg-6">
                            ${return_data.mobile_number == 1 
    ? `<span class="badge bg-success" style="font-size:13px;">Status -: Complete</span>` 
    : '<span class="badge bg-warning" style="font-size:13px;">Status -: Pending</span>'
}
                                </div>
                                <div class="col-lg-6" style="text-align: right;">
                                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                                        Close
                                    </button>
                                </div>
                            </div>


                        </div>`;

                        $("#PurchaseReturnViewTitle").html(HtmlTitle)
                        $("#PurchaseReturnOrderDetails").html(TableData)

                        $("#ViewPurchaseReturnDetails").modal('show');
                    } else {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
            return false;

        }



        function GetReturnOrderRequest() {
            if (window.returnTableSelfManaged) {
                if (typeof returnTable !== 'undefined' && returnTable) {
                    returnTable.ajax.reload();
                }
                return;
            }
            if (!$('#ReturnOrderDataTable').length) {
                return;
            }
            if (!document.getElementById("order_no") || !document.getElementById("customer_name") || !document.getElementById("return_status")) {
                return;
            }

            const return_id = document.getElementById("return_id").value;
            const order_no = document.getElementById("order_no").value;
            const customer_name = document.getElementById("customer_name").value;
            const return_status = document.getElementById("return_status").value;

            // Destroy existing DataTable instance (if exists)
            if ($.fn.DataTable.isDataTable('#ReturnOrderDataTable')) {
                $('#ReturnOrderDataTable').DataTable().destroy();
            }

            $('#ReturnOrderDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'order-return-request-action',
                    type: "POST",
                    data: function(d) {
                        d._token = $('meta[name="csrf-token"]').attr('content');
                        d.flag = "List";
                        d.return_id = return_id;
                        d.order_no = order_no;
                        d.customer_name = customer_name;
                        d.return_status = return_status;
                    }
                },
                columns: [{
                        data: 'return_id'
                    },
                    {
                        data: 'order_no'
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'return_date'
                    },
                    {
                        data: 'final_amount',
                        render: function(data) {
                            return '₹ ' + parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        data: 'return_reason'
                    },
                    {
                        data: 'order_activity',
                        render: function(data) {
                            let badgeClass = 'bg-secondary';
                            let stsText = 'Unknown';

                            switch (parseInt(data)) {
                                case 19:
                                    badgeClass = 'bg-info';
                                    stsText = 'Requested';
                                    break;
                                case 20:
                                    badgeClass = 'bg-primary';
                                    stsText = 'Request Under Review';
                                    break;
                                case 21:
                                    badgeClass = 'bg-warning';
                                    stsText = 'Return Approved';
                                    break;
                                case 22:
                                    badgeClass = 'bg-orange';
                                    stsText = 'Pickup Scheduled';
                                    break;
                                case 23:
                                    badgeClass = 'bg-info';
                                    stsText = 'Item Picked Up';
                                    break;
                                case 24:
                                    badgeClass = 'bg-primary';
                                    stsText = 'Refund Initiated';
                                    break;
                                case 25:
                                    badgeClass = 'bg-success';
                                    stsText = 'Refund Credited';
                                    break;
                            }

                            return `<span class="badge ${badgeClass}">${stsText}</span>`;
                        }
                    },
                    {
                        data: 'order_id',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            const order_id = btoa(data);
                            const order_status = btoa(4); // Fixed to return
                            let html = `<a href="${base_url}view-order/${order_status}/${order_id}" class="btn btn-sm rounded-pill btn-icon btn-secondary me-1">
                                <span class="tf-icons bx bx-show bx-18px"></span>
                            </a>`;

                            // Show Approve button only when status is Requested (19) and not yet approved
                            if (parseInt(row.order_activity) === 19 || parseInt(row.order_activity) === 20) {
                                html += `<button type="button" class="btn btn-sm btn-success" onclick="ApproveReturnRequest(${data})">
                                    <span class="bx bx-check"></span> Approve
                                </button>`;
                            }

                            return html;
                        }
                    }
                ]
            });
        }

        function ApproveReturnRequest(order_id) {
            if (!confirm('Approve this return request? A pickup will be scheduled with the courier.')) return;

            LoaderShow();

            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

            $.ajax({
                type: 'POST',
                url: base_url + 'order-return-request-action',
                data: { flag: 'Approve-Return', order_id: order_id },
                dataType: 'json',
                success: function(response) {
                    LoaderHide();
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');
                        GetReturnOrderRequest();
                    } else {
                        toastr.error(response.message, 'Error');
                    }
                },
                error: function() {
                    LoaderHide();
                    toastr.error('Something went wrong!', 'Error');
                }
            });
        }

        function SelectMarketPlace(element, marketPlaceId) {
            // Remove active class from all
            document.querySelectorAll('.market-place-nav').forEach(el => {
                el.classList.remove('active');
            });

            // Add active class to clicked
            element.classList.add('active');

            document.getElementById("MarketPlaceId").value = marketPlaceId;

            // const order_no = document.getElementById("order_no").value;
            // const customer_name = document.getElementById("customer_name").value;
            // const return_status = document.getElementById("return_status").value;

            // Destroy existing DataTable instance (if exists)
            if ($.fn.DataTable.isDataTable('#MarketPlaceOrderDataTable')) {
                $('#MarketPlaceOrderDataTable').DataTable().destroy();
            }

            $('#MarketPlaceOrderDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'market-place-order-action',
                    type: "POST",
                    data: function(d) {
                        d._token = $('meta[name="csrf-token"]').attr('content');
                        d.flag = "Place-Wise-List";
                        d.market_place_id = marketPlaceId
                    }
                },
                columns: [{
                        data: 'invoice_no'
                    },
                    {
                        data: 'customer_nm'
                    },
                    {
                        data: 'contact_no'
                    },
                    {
                        data: 'email_id'
                    },
                    {
                        data: 'sell_date'
                    },
                    {
                        data: 'total_amt',
                        render: function(data) {
                            return '₹ ' + data;
                        }
                    },

                    {
                        data: 'order_status',
                        render: function(data) {
                            let badgeClass = 'bg-secondary';
                            let stsText = 'Unknown';

                            switch (parseInt(data)) {
                                case 0:
                                    badgeClass = 'bg-warning';
                                    stsText = 'Pending';
                                    break;
                                case 1:
                                    badgeClass = 'bg-success';
                                    stsText = 'Complete';
                                    break;
                                case 2:
                                    badgeClass = 'bg-danger';
                                    stsText = 'Cancel';
                                    break;
                            }

                            return `<span class="badge ${badgeClass}">${stsText}</span>`;
                        }
                    },
                    {
                        data: 'sell_id',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            const isDisabled = row.order_status == 1 ? 'disabled-btn' : '';
                            return `
                            <a href="javascript:void(0);" onclick="ViewOrderDetails(${data})" class="btn btn-sm rounded-pill btn-icon btn-secondary">
                            <span class="tf-icons bx bx-show bx-18px"></span>
                        </a>
            <button type="button" onclick="UpdateMarketPlaceOrderStatus(${data})" class="btn btn-primary btn-sm ${isDisabled}">
                Update Status
            </button>
        `;
                        }
                    }
                ]
            });
        }


        function FilterMarketPlaceOrder() {

            var market_place_id = document.getElementById("MarketPlaceId").value;
            var invoice_no = document.getElementById("InvoiceNo").value;
            var customer_name = document.getElementById("CustomerName").value;
            var order_status = document.getElementById("OrderStatus").value;
            var start_date = document.getElementById("StartDate").value;
            var end_date = document.getElementById("EndDate").value;



            // Destroy existing DataTable instance (if exists)
            if ($.fn.DataTable.isDataTable('#MarketPlaceOrderDataTable')) {
                $('#MarketPlaceOrderDataTable').DataTable().destroy();
            }

            $('#MarketPlaceOrderDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'market-place-order-action',
                    type: "POST",
                    data: function(d) {
                        d._token = $('meta[name="csrf-token"]').attr('content');
                        d.flag = "Filter-Place-Wise-List";
                        d.market_place_id = market_place_id
                        d.invoice_no = invoice_no
                        d.customer_name = customer_name
                        d.order_status = order_status
                        d.start_date = start_date
                        d.end_date = end_date
                    }
                },
                columns: [{
                        data: 'invoice_no'
                    },
                    {
                        data: 'customer_nm'
                    },
                    {
                        data: 'contact_no'
                    },
                    {
                        data: 'email_id'
                    },
                    {
                        data: 'sell_date'
                    },
                    {
                        data: 'total_amt',
                        render: function(data) {
                            return '₹ ' + data;
                        }
                    },

                    {
                        data: 'order_status',
                        render: function(data) {
                            let badgeClass = 'bg-secondary';
                            let stsText = 'Unknown';

                            switch (parseInt(data)) {
                                case 0:
                                    badgeClass = 'bg-warning';
                                    stsText = 'Pending';
                                    break;
                                case 1:
                                    badgeClass = 'bg-success';
                                    stsText = 'Complete';
                                    break;
                                case 2:
                                    badgeClass = 'bg-danger';
                                    stsText = 'Cancel';
                                    break;
                            }

                            return `<span class="badge ${badgeClass}">${stsText}</span>`;
                        }
                    },
                    {
                        data: 'sell_id',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            const isDisabled = row.order_status == 1 ? 'disabled-btn' : '';
                            return `
                            <a href="javascript:void(0);" onclick="ViewOrderDetails(${data})" class="btn btn-sm rounded-pill btn-icon btn-secondary">
                            <span class="tf-icons bx bx-show bx-18px"></span>
                        </a>
            <button type="button" onclick="UpdateMarketPlaceOrderStatus(${data})" class="btn btn-primary btn-sm ${isDisabled}" >
                Update Status
            </button>
            
        `;
                        }
                    }
                ]
            });
        }

        function UpdateMarketPlaceOrderStatus(id) {
            $("#MarketPlaceStatusModal").modal('show');
            document.getElementById("sell_row_id").value = id;
        }




        function GetReplacementOrderRequest() {
            if (window.replacementTableSelfManaged) {
                if (typeof replacementTable !== 'undefined' && replacementTable) {
                    replacementTable.ajax.reload();
                }
                return;
            }
            if (!$('#ReplacementOrderDataTable').length) {
                return;
            }
            if (!document.getElementById("order_no") || !document.getElementById("customer_name") || !document.getElementById("return_status")) {
                return;
            }

            const order_no = document.getElementById("order_no").value;
            const customer_name = document.getElementById("customer_name").value;
            const return_status = document.getElementById("return_status").value;

            // Destroy existing DataTable instance (if exists)
            if ($.fn.DataTable.isDataTable('#ReplacementOrderDataTable')) {
                $('#ReplacementOrderDataTable').DataTable().destroy();
            }

            $('#ReplacementOrderDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'order-replacment-request-action',
                    type: "POST",
                    data: function(d) {
                        d._token = $('meta[name="csrf-token"]').attr('content');
                        d.flag = "List";
                        d.order_no = order_no;
                        d.customer_name = customer_name;
                        d.return_status = return_status;
                    }
                },
                columns: [{
                        data: 'order_no'
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'replace_date'
                    },
                    {
                        data: 'final_amount',
                        render: function(data) {
                            return '₹ ' + parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        data: 'replacement_reason'
                    },
                    {
                        data: 'order_activity',
                        render: function(data) {
                            let badgeClass = 'bg-secondary';
                            let stsText = 'Unknown';

                            switch (parseInt(data)) {
                                case 11:
                                    badgeClass = 'bg-info';
                                    stsText = 'Requested';
                                    break;
                                case 12:
                                    badgeClass = 'bg-primary';
                                    stsText = 'Approved';
                                    break;
                                case 13:
                                    badgeClass = 'bg-warning';
                                    stsText = 'Pickup Scheduled';
                                    break;
                                case 14:
                                    badgeClass = 'bg-orange';
                                    stsText = 'Pickup Scheduled';
                                    break;
                                case 15:
                                    badgeClass = 'bg-info';
                                    stsText = 'Dispatched';
                                    break;
                                case 16:
                                    badgeClass = 'bg-primary';
                                    stsText = 'In Transit';
                                    break;
                                case 17:
                                    badgeClass = 'bg-orange';
                                    stsText = 'Out for Delivery';
                                    break;
                                case 18:
                                    badgeClass = 'bg-success';
                                    stsText = 'Delivered';
                                    break;
                            }

                            return `<span class="badge ${badgeClass}">${stsText}</span>`;
                        }
                    },
                    {
                        data: 'order_id',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            const order_id = btoa(data);
                            const order_status = btoa(3); // Fixed to replacement
                            let html = `<a href="${base_url}view-order/${order_status}/${order_id}" class="btn btn-sm rounded-pill btn-icon btn-secondary me-1">
                                <span class="tf-icons bx bx-show bx-18px"></span>
                            </a>`;

                            // Show Approve button only when status is Requested (11) and not yet approved
                            if (parseInt(row.order_activity) === 11 && !row.replacement_new_order_id) {
                                html += `<button type="button" class="btn btn-sm btn-success" onclick="ApproveReplacementRequest(${data})">
                                    <span class="bx bx-check"></span> Approve
                                </button>`;
                            }

                            // Show new order link if replacement was approved
                            if (row.replacement_new_order_id) {
                                html += `<span class="badge bg-success ms-1">Approved</span>`;
                            }

                            return html;
                        }
                    }
                ]
            });
        }

        function ApproveReplacementRequest(order_id) {
            if (!confirm('Approve this replacement request? A new order will be created for the customer.')) return;

            LoaderShow();

            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

            $.ajax({
                type: 'POST',
                url: base_url + 'order-replacment-request-action',
                data: { flag: 'Approve-Replacement', order_id: order_id },
                dataType: 'json',
                success: function(response) {
                    LoaderHide();
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');
                        GetReplacementOrderRequest();
                    } else {
                        toastr.error(response.message, 'Error');
                    }
                },
                error: function() {
                    LoaderHide();
                    toastr.error('Something went wrong!', 'Error');
                }
            });
        }

        if (page_active_id == "Purchase-Stock-History") {
            GetInvoiceWiseStockHistoryData();
        }

        function GetInvoiceWiseStockHistoryData() {
            var invoice_no = document.getElementById("invoice_no").value;

            $('#InvoicePurchaseHistoryDataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: base_url + 'stock-history-action',
                    type: "POST",
                    data: function(d) {
                        d._token = '{{ csrf_token() }}';
                        d.flag = "List-Invoice-Wise";
                        d.invoice_no = invoice_no
                    },
                    dataSrc: function(json) {

                        // 🔥 UPDATE GRAND TOTAL HERE
                        if (json.grand_total !== undefined) {
                            $('#grandTotal').text(
                                '₹ ' + Number(json.grand_total).toLocaleString('en-IN', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                })
                            );
                        }

                        return json.data;
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'purchase_date'
                    },
                    {
                        data: 'size_detail_html',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'total_qty'
                    },
                    {
                        data: 'total_amt'
                    },
                ]
            });
        }



    </script>

    <script>
        const suggestions = ['Frontend Developer', 'Backend Developer', 'UI/UX Designer', 'Laravel Developer',
            'Project Manager'
        ];

        function handleSearch() {
            const input = document.getElementById('nameBackdrop');
            const dropdown = document.getElementById('searchDropdown');
            const clearIcon = document.getElementById('clearIcon');
            const query = input.value.trim().toLowerCase();

            clearIcon.style.display = query ? 'block' : 'none';
            dropdown.innerHTML = '';

            if (query === '') {
                dropdown.style.display = 'none';
                return;
            }

            const filtered = suggestions.filter(item => item.toLowerCase().includes(query));

            if (filtered.length === 0) {
                dropdown.innerHTML = `<li class="dropdown-item disabled">No results found</li>`;
            } else {
                filtered.forEach(item => {
                    dropdown.innerHTML += `<li class="dropdown-item">${item}</li>`;
                });
            }

            dropdown.style.display = 'block';
        }

        function clearSearch() {
            const input = document.getElementById('nameBackdrop');
            const dropdown = document.getElementById('searchDropdown');
            const clearIcon = document.getElementById('clearIcon');

            input.value = '';
            clearIcon.style.display = 'none';
            dropdown.style.display = 'none';
        }

        // Optional: Hide dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const isClickInside = document.querySelector('.position-relative').contains(event.target);
            if (!isClickInside) {
                document.getElementById('searchDropdown').style.display = 'none';
            }
        });


        function toggleClearIcon() {
            const input = document.getElementById('nameBackdrop');
            const icon = document.getElementById('clearIcon');
            icon.style.display = input.value ? 'block' : 'none';
        }

        if (page_active_id == "Role") {
            var roleScreenFlag = document.getElementById("roleScreenFlag").value;

            if (roleScreenFlag == "Edit-Role") {
                EditRoleData()
            }
        }



        function EditRoleData() {
            var row_id = document.getElementById("row_id").value;

            var data = {
                'row_id': row_id,
                'flag': "Get-Role-Edit-Data"
            }


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + 'role-permission-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');

                        var roleNm = response.data.role_nm;
                        var permissions = response.data.permission_nm;

                        $("#RoleName").val(roleNm);

                        const permissionArray = permissions.split(',');

                        document.querySelectorAll('input[type="checkbox"]').forEach((checkbox) => {
                            if (permissionArray.includes(checkbox.value)) {
                                checkbox.checked = true;
                            }
                        });
                    } else {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
            return false;
        }

        function loaderShow() {
            document.getElementById("Loader").style.display = "block";
        }

        function loaderHide() {
            document.getElementById("Loader").style.display = "none";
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
        // Set active menu item based on current URL
        $(document).ready(function() {
            var currentUrl = window.location.href;
            var currentPath = window.location.pathname;
            
            // Remove active class from all menu items
            $('.menu-item').removeClass('active open');
            
            // Check each menu link
            $('.menu-item a.menu-link').each(function() {
                var linkHref = $(this).attr('href');
                
                // Skip javascript:void(0) links
                if (linkHref && linkHref !== 'javascript:void(0);') {
                    // Normalize URLs for comparison
                    var normalizedLinkHref = linkHref.replace(/\/$/, ''); // Remove trailing slash
                    var normalizedCurrentUrl = currentUrl.replace(/\/$/, ''); // Remove trailing slash
                    
                    // Check for exact match or if current URL starts with link href followed by / or ?
                    var isExactMatch = normalizedCurrentUrl === normalizedLinkHref;
                    var isSubPath = normalizedCurrentUrl.startsWith(normalizedLinkHref + '/') || 
                                   normalizedCurrentUrl.startsWith(normalizedLinkHref + '?');
                    
                    if (isExactMatch || isSubPath) {
                        $(this).closest('.menu-item').addClass('active');
                        
                        // If it's a submenu item, also open the parent
                        $(this).closest('.menu-item').parents('.menu-item').addClass('active open');
                    }
                }
            });

            // Reliable fallback: activate menu item directly by page_active_id
            // (covers cases where URL-based matching fails due to config differences)
            if (typeof page_active_id !== 'undefined' && page_active_id !== 'dashboard') {
                var $pageMenuItem = $('#' + page_active_id);
                if ($pageMenuItem.length && $pageMenuItem.hasClass('menu-item')) {
                    $pageMenuItem.addClass('active');
                    $pageMenuItem.parents('.menu-item').addClass('active open');
                }
            }
        });
    </script>

    @stack('scripts')

    </body>

</html>
