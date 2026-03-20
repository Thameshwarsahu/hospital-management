<!DOCTYPE html>
<html lang="en">
<!-- begin::Head -->

<head>
    <meta charset="utf-8" />

    <title>Hospital Management System</title>
    <meta name="description" content="Page with empty content">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">



    <!--begin::Fonts -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700|Roboto:300,400,500,600,700">
    <!--end::Fonts -->

    <!--begin::Page Vendors Styles(used by this page) -->
    <link href="{{ url('/adminpanel') }}/assets/vendors/custom/fullcalendar/fullcalendar.bundle.css" rel="stylesheet"
        type="text/css" />
    <!--end::Page Vendors Styles -->


    <!--begin:: Global Mandatory Vendors -->
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/perfect-scrollbar/css/perfect-scrollbar.css"
        rel="stylesheet" type="text/css" />
    <!--end:: Global Mandatory Vendors -->

    <!--begin:: Global Optional Vendors -->
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/tether/dist/css/tether.css" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/bootstrap-datepicker/dist/css/bootstrap-datepicker3.css"
        rel="stylesheet" type="text/css" />
    <link
        href="{{ url('/adminpanel') }}/assets/vendors/general/bootstrap-datetime-picker/css/bootstrap-datetimepicker.css"
        rel="stylesheet" type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/bootstrap-timepicker/css/bootstrap-timepicker.css"
        rel="stylesheet" type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/bootstrap-daterangepicker/daterangepicker.css"
        rel="stylesheet" type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.css"
        rel="stylesheet" type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/bootstrap-select/dist/css/bootstrap-select.css"
        rel="stylesheet" type="text/css" />
    <link
        href="{{ url('/adminpanel') }}/assets/vendors/general/bootstrap-switch/dist/css/bootstrap3/bootstrap-switch.css"
        rel="stylesheet" type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/select2/dist/css/select2.css" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/ion-rangeslider/css/ion.rangeSlider.css"
        rel="stylesheet" type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/nouislider/distribute/nouislider.css" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/owl.carousel/dist/assets/owl.carousel.css"
        rel="stylesheet" type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/owl.carousel/dist/assets/owl.theme.default.css"
        rel="stylesheet" type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/dropzone/dist/dropzone.css" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/quill/dist/quill.snow.css" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/@yaireo/tagify/dist/tagify.css" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/summernote/dist/summernote.css" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/bootstrap-markdown/css/bootstrap-markdown.min.css"
        rel="stylesheet" type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/animate.css/animate.css" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/toastr/build/toastr.css" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/dual-listbox/dist/dual-listbox.css" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/morris.js/morris.css" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/sweetalert2/dist/sweetalert2.css" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/socicon/css/socicon.css" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/custom/vendors/line-awesome/css/line-awesome.css"
        rel="stylesheet" type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/custom/vendors/flaticon/flaticon.css" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/custom/vendors/flaticon2/flaticon.css" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('/adminpanel') }}/assets/vendors/general/@fortawesome/fontawesome-free/css/all.min.css"
        rel="stylesheet" type="text/css" />
    <!--end:: Global Optional Vendors -->

    <!--begin::Global Theme Styles(used by all pages) -->
    <link href="{{ url('/adminpanel') }}/assets/css/demo12/style.bundle.css" rel="stylesheet" type="text/css" />

    <!--end::Global Theme Styles -->

    <!--begin::Custom Styles -->
    @yield('styles')
    <!--end::Custom Styles -->

    <link rel="shortcut icon" href="{{ url('/adminpanel') }}/assets/media/logos/favicon.ico" />
</head>
<!-- end::Head -->

<!-- begin::Body -->

<body
    class="kt-quick-panel--right kt-demo-panel--right kt-offcanvas-panel--right kt-header--fixed kt-header-mobile--fixed kt-subheader--fixed kt-subheader--enabled kt-subheader--solid kt-aside--enabled kt-aside--fixed kt-page--loading">


    <!-- begin:: Page -->

    <!-- begin:: Header Mobile -->
    <div>
        <!-- <div class="kt-header-mobile__logo">
        <a href="{{ url('/adminpanel') }}">
            <img alt="Logo" src="{{ url('/adminpanel') }}/assets/media/logos/logo-12.png"/>
        </a>
    </div> -->
        <div class="kt-header-mobile__toolbar">
            <button class="kt-header-mobile__toolbar-toggler kt-header-mobile__toolbar-toggler--left"
                id="kt_aside_mobile_toggler"><span></span></button>

            <button class="kt-header-mobile__toolbar-toggler" id="kt_header_mobile_toggler"><span></span></button>

            <button class="kt-header-mobile__toolbar-topbar-toggler" id="kt_header_mobile_topbar_toggler"><i
                    class="flaticon-more"></i></button>
        </div>
    </div>
    <!-- end:: Header Mobile -->
    <div class="kt-grid kt-grid--hor kt-grid--root">
        <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--ver kt-page">
            <!-- begin:: Aside -->
            @include('users.admin.layouts.sidebar')
            <!-- end:: Aside -->
            <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor kt-wrapper" id="kt_wrapper">
                <!-- begin:: Header -->
                <div id="kt_header" class="kt-header kt-grid__item  kt-header--fixed ">
                    <!-- begin: Header Menu -->
                    <button class="kt-header-menu-wrapper-close" id="kt_header_menu_mobile_close_btn"><i
                            class="la la-close"></i></button>
                    <div class="kt-header-menu-wrapper" id="kt_header_menu_wrapper">
                        <div id="kt_header_menu"
                            class="kt-header-menu kt-header-menu-mobile  kt-header-menu--layout-tab ">
                            <ul class="kt-menu__nav ">
                                <li class="kt-menu__item " aria-haspopup="true"><a
                                        href="{{ route('admin-dashboard') }}" class="kt-menu__link "><span
                                            class="kt-menu__link-text">Dashboard</span></a></li>

                            </ul>
                        </div>
                    </div>
                    <!-- end: Header Menu --> <!-- begin:: Header Topbar -->
                    <div class="kt-header__topbar">
                        <!--begin: Search -->
                        <div class="kt-header__topbar-item kt-header__topbar-item--search dropdown"
                            id="kt_quick_search_toggle">
                            <div class="kt-header__topbar-wrapper" data-toggle="dropdown" data-offset="10px,0px">
                                <span class="kt-header__topbar-icon"><i class="flaticon2-search-1"></i></span>
                            </div>
                        </div>
                        <!--end: Search -->

                        <!--begin: Notifications -->
                        <div class="kt-header__topbar-item dropdown">
                            <div aria-expanded="true" class="kt-header__topbar-wrapper" data-offset="10px,0px"
                                data-toggle="dropdown">
                                <span class="kt-header__topbar-icon"><i
                                        class="flaticon2-bell-alarm-symbol"></i></span>
                                <span class="kt-hidden kt-badge kt-badge--dot kt-badge--notify kt-badge--sm"></span>
                            </div>
                        </div>
                        <!--end: Notifications -->
                        <!-- User Bar -->
                        <div class="kt-header__topbar-item kt-header__topbar-item--user dropdown">

                            <!-- Trigger -->
                            <div class="kt-header__topbar-wrapper" data-toggle="dropdown">
                                <div class="kt-header__topbar-user">

                                    <span class="kt-header__topbar-welcome d-none d-md-inline">Hi,</span>

                                    <span class="kt-header__topbar-username d-none d-md-inline">
                                        {{ auth()->user()->first_name ?? 'Admin' }}
                                    </span>

                                    <!-- Avatar / Initial -->
                                    <span
                                        class="kt-badge kt-badge--username kt-badge--unified-success kt-badge--lg kt-badge--rounded">
                                        {{ strtoupper(substr(auth()->user()->first_name ?? 'A', 0, 1)) }}
                                    </span>

                                </div>
                            </div>

                            <!-- Dropdown -->
                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-xl">

                                <!-- User Info -->
                                <div class="p-3 text-center border-bottom">

                                    <div class="mb-2">
                                        <span class="kt-badge kt-badge--lg kt-badge--rounded kt-badge--success">
                                            {{ strtoupper(substr(auth()->user()->first_name ?? 'A', 0, 1)) }}
                                        </span>
                                    </div>

                                    <strong>{{ auth()->user()->first_name ?? 'Admin' }}</strong><br>
                                    <small>{{ auth()->user()->email ?? '' }}</small>

                                </div>

                                <div class="kt-notification">

                                    <a href="#" class="dropdown-item">
                                        <i class="fa fa-user mr-2"></i> My Profile
                                    </a>

                                </div>

                                <div class="p-2 border-top">

                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="btn btn-danger btn-sm btn-block">
                                            Logout
                                        </button>
                                    </form>

                                </div>

                            </div>

                        </div>
                    </div>
                    <!-- end:: Header Topbar -->
                </div>
                <!-- end:: Header -->
