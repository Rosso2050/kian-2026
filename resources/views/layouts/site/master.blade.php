<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ getDir() }}" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Zero-Flicker Instant Theme Script -->
    <script>
        (function () {
            try {
                var stored = localStorage.getItem('kian_theme');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                var theme = stored ? stored : (prefersDark ? 'dark' : 'light');
                document.documentElement.setAttribute('data-theme', theme);
                if (theme === 'dark') {
                    document.documentElement.classList.add('dark-mode');
                }
            } catch (e) {}
        })();
    </script>

    <title>KIAN - @yield('title')</title>

    <meta name="keywords" content="KIAN - كيان, E-Commerce, Creed Organization">
    <meta name="description" content="KIAN E-Commerce - Creed Organization">
    <meta name="author" content="KIAN">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{url('site')}}/images/icon.png">

    <!-- Google Fonts: Alexandria, Cairo (Arabic) & Plus Jakarta Sans (English) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@400;500;600;700;800;900&family=Cairo:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Plugins CSS File -->
    <link rel="stylesheet" href="{{asset('site-new')}}/assets/css/bootstrap.min.css">

    <!-- Main Theme CSS & KIAN Central Design System -->
    <link rel="stylesheet" href="{{asset('site-new')}}/assets/css/demo4.min.css?v1.0">
    <link rel="stylesheet" type="text/css" href="{{asset('site-new')}}/assets/vendor/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="{{url('site')}}/css/sweetalert2.css"/>
    <link rel="stylesheet" type="text/css" href="{{asset('site/css/auth.css').'?'.VERSION}}">
    <link rel="stylesheet" href="{{url('site')}}/css/font-awesome.min.css">
    <link rel="stylesheet" href="{{asset('site/css/kian-design-system.css')}}?v={{VERSION}}.8">

    <style>
        .item-image-hover {
            opacity: 0;
            visibility: hidden;
            position: absolute;
            left: 0;
            top: 0
        }

        .swal2-container {
            z-index: 2010 !important;
        }

        @if(\Illuminate\Support\Facades\Auth::check() &&\Illuminate\Support\Facades\Auth::user()->block==1)
        body {
            background-image: url("{{asset('site-new/assets/images/blocked_pattern.jpg')}}") !important;
        }
        @endif
    </style>
    @yield('styles')
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-L4WPCKBPB5"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }

        gtag('js', new Date());

        gtag('config', 'G-L4WPCKBPB5');
    </script>
</head>

<body>
<?php $user = \Illuminate\Support\Facades\Auth::user() ?>
<?php $content = \App\Entities\SiteContent::find(1); ?>
@if(!is_null($user))
    <!--Start of Tawk.to Script-->
    <script type="text/javascript">
        var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();
        (function () {
            var s1 = document.createElement("script"), s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/67af653a7aa8c6190f55ad33/1ik2i6ruc';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>

    <!--End of Tawk.to Script-->

@endif
<div class="page-wrapper">


    @include('layouts.site.header')
    @if(\Illuminate\Support\Facades\Auth::check())
        @php $remain = pc_expire_remain($user); @endphp
        @if($remain != 0)
            <div class="container my-2">
                {!! $remain !!}
            </div>
        @endif
    @endif
    @yield('content')
    @include('layouts.site.modals.general')
    @include('layouts.site.footer')
    <!-- End .main -->


</div>
<!-- End .page-wrapper -->

<div class="loading-overlay kian-page-preloader" id="kianPagePreloader">
    <div class="kian-loading-card">
        <div class="kian-loader-orbit">
            <div class="kian-loader-ring"></div>
            <div class="kian-loader-ring-inner"></div>
            <div class="kian-loader-core">
                <img src="{{ url('site/images/icon.png') }}" alt="KIAN" onerror="this.onerror=null; this.src='{{ asset('site/images/logo5.png') }}';">
            </div>
        </div>
        <h4 class="kian-loading-title">@lang('lang.support_loading')</h4>
        <p class="kian-loading-text">@lang('lang.Please wait')</p>
        <div class="kian-loader-progress">
            <div class="kian-loader-progress-bar"></div>
        </div>
    </div>
</div>

<div class="mobile-menu-overlay"></div>
<!-- End .mobil-menu-overlay -->

<div class="mobile-menu-container" style="background: var(--kian-surface); color: var(--kian-text-main);">
    <div class="mobile-menu-wrapper" style="background: var(--kian-surface);">
        <span class="mobile-menu-close"><i class="fa fa-times"></i></span>

        {{-- Mobile Header: Theme Switch & Language --}}
        <div class="d-flex align-items-center justify-content-between p-3 mb-2" style="background: var(--kian-surface-soft); border-radius: var(--kian-radius-md); border: 1px solid var(--kian-border);">
            <div class="d-flex align-items-center" style="gap: 8px;">
                <button class="kian-theme-toggle" type="button" title="Toggle Theme" aria-label="Toggle Theme">
                    <svg class="icon-moon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#F5D379" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                    </svg>
                    <svg class="icon-sun" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="5"></circle>
                        <line x1="12" y1="1" x2="12" y2="3"></line>
                        <line x1="12" y1="21" x2="12" y2="23"></line>
                        <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                        <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                        <line x1="1" y1="12" x2="3" y2="12"></line>
                        <line x1="21" y1="12" x2="23" y2="12"></line>
                        <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                        <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                    </svg>
                </button>
                <span class="font-weight-bold" style="font-size: 13px;">@lang('lang.appearance')</span>
            </div>
            @if(app()->getLocale() == 'ar')
                <a href="{{ LaravelLocalization::getLocalizedURL('en') }}" class="kian-pill-select" style="font-size: 11px;">English</a>
            @else
                <a href="{{ LaravelLocalization::getLocalizedURL('ar') }}" class="kian-pill-select" style="font-size: 11px;">العربية</a>
            @endif
        </div>

        {{-- Mobile Country & Currency Selector --}}
        @php
            $mActiveGroups = app(\App\Services\CountryGroupService::class)->getActiveGroups();
            $mCurrentGroup = current_country_group();
        @endphp
        <div class="d-flex align-items-center justify-content-between p-2 px-3 mb-3" style="background: var(--kian-surface-soft); border-radius: var(--kian-radius-md); border: 1px solid var(--kian-border);">
            <span class="font-weight-bold" style="font-size: 12.5px;"><i class="fa fa-globe mr-1" style="color: var(--kian-gold);"></i> @lang('lang.country'):</span>
            <div class="dropdown d-inline-block">
                <button class="kian-pill-select dropdown-toggle" type="button" id="mobileDrawerCountryDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-size: 11.5px; padding: 4px 10px;">
                    <span style="font-size: 13px; margin-inline-end: 2px;">{{ country_group_flag($mCurrentGroup) }}</span>
                    <span>{{ $mCurrentGroup ? (app()->getLocale() == 'ar' ? $mCurrentGroup->name_ar : $mCurrentGroup->name_en) : 'Egypt' }}</span>
                    <strong class="ml-1" style="color: #FBBF24;">({{ current_currency_code() }})</strong>
                </button>
                <div class="dropdown-menu dropdown-menu-right kian-dropdown-menu" aria-labelledby="mobileDrawerCountryDropdown" style="min-width: 220px; max-height: 320px; overflow-y: auto;">
                    @foreach($mActiveGroups as $grp)
                        @php $mIsSelected = ($mCurrentGroup && $mCurrentGroup->id == $grp->id); @endphp
                        <a class="dropdown-item kian-dropdown-link d-flex align-items-center justify-content-between {{ $mIsSelected ? 'font-weight-bold text-warning' : '' }}" href="{{ route('set.country_group', $grp->id) }}" style="padding: 8px 12px;">
                            <span class="d-flex align-items-center" style="gap: 6px;">
                                <span style="font-size: 15px;">{{ country_group_flag($grp) }}</span>
                                <span>{{ app()->getLocale() == 'ar' ? $grp->name_ar : $grp->name_en }}</span>
                            </span>
                            <span class="badge {{ $mIsSelected ? 'badge-warning text-dark font-weight-bold' : 'badge-secondary' }}" style="font-size: 10px;">{{ $grp->currency_code }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        @if(!is_null($user))
            <div class="p-3 mb-3 text-center" style="background: var(--kian-surface-soft); border: 1px solid var(--kian-border); border-radius: var(--kian-radius-md);">
                <div class="font-weight-bold mb-1" style="color: var(--kian-text-main); font-size: 15px;">
                    {{ mb_strtoupper(\Illuminate\Support\Str::limit($user->fullname, 18, '..')) }}
                </div>
                <button type="button" class="btn btn-sm click_to_copy kian-btn-gold" data-clipboard-text="{{ $user->ref_id }}" style="border-radius: var(--kian-radius-full); font-size: 12px; padding: 3px 12px; border: none;">
                    <i class="fa fa-copy mr-1"></i> IR: {{ $user->ref_id }}
                </button>
            </div>
        @else
            <div class="d-flex mb-3" style="gap: 8px;">
                <a href="{{ route('login') }}" class="btn btn-block font-weight-bold py-2" style="background: var(--kian-surface-soft); border: 1px solid var(--kian-border); color: var(--kian-text-main); border-radius: var(--kian-radius-md); font-size: 13px;">
                    <i class="fa fa-sign-in-alt mr-1"></i> @lang('lang.login')
                </a>
                <a href="{{ route('register') }}" class="btn btn-block font-weight-bold py-2 mt-0 kian-btn-gold" style="border-radius: var(--kian-radius-md); font-size: 13px;">
                    <i class="fa fa-user-plus mr-1"></i> @lang('lang.SignUp')
                </a>
            </div>
        @endif

        <nav class="mobile-nav">
            <ul class="mobile-menu">
                <li><a href="{{ route('home') }}"><i class="fa fa-home mr-2 text-warning"></i> @lang('lang.home')</a></li>
                <li><a href="{{ route('shop.index') }}"><i class="fa fa-th mr-2 text-warning"></i> @lang('lang.shop') (@lang('lang.all_products'))</a></li>
                <li>
                    <?php
                    $mobileCatsQuery = \App\Entities\Category::where('status', 1)->whereHas('products');
                    if (is_null($user)) {
                        $mobileCatsQuery->where('id', '!=', 8);
                    }
                    $mobileCats = $mobileCatsQuery->get(['id', 'name']);
                    ?>
                    <a href="#"><i class="fa fa-layer-group mr-2 text-warning"></i> @lang('lang.categories')</a>
                    <ul>
                        @foreach($mobileCats as $mCat)
                            <li><a href="{{ route('category.show', $mCat->id) }}">{{ getDataOfLang($mCat->name) }}</a></li>
                        @endforeach
                    </ul>
                </li>
                <li><a href="{{ route('followers.create') }}"><i class="fa fa-rocket mr-2 text-warning"></i> @lang('lang.start_with_us')</a></li>
                <li><a href="{{ route('about') }}"><i class="fa fa-info-circle mr-2 text-warning"></i> @lang('lang.About Us')</a></li>
                <li><a href="{{ route('contact') }}"><i class="fa fa-headset mr-2 text-warning"></i> @lang('lang.support_center')</a></li>

                @if(!is_null($user))
                    <li class="border-top my-2 pt-2"></li>
                    @if($user->type == 3)
                        <li><a href="{{ route('admin.dashboard') }}" class="text-info"><i class="fa fa-cogs mr-2"></i> @lang('lang.super_admin')</a></li>
                    @endif
                    <li><a href="{{ route('site.user.dashboard') }}"><i class="fa fa-tachometer-alt mr-2 text-warning"></i> @lang('lang.account_admin')</a></li>
                    <li><a href="{{ route('auth.network.tree') }}"><i class="fa fa-sitemap mr-2 text-info"></i> @lang('lang.my_team')</a></li>
                    <li><a href="{{ route('site.bank') }}"><i class="fa fa-wallet mr-2 text-success"></i> @lang('lang.bank')</a></li>
                    <li><a href="{{ route('site.orders') }}"><i class="fa fa-box mr-2 text-primary"></i> @lang('lang.my_orders')</a></li>
                    <li><a href="{{ url('logout') }}" class="text-danger"><i class="fa fa-sign-out-alt mr-2"></i> @lang('lang.logout')</a></li>
                @endif
            </ul>
        </nav>
        <!-- End .mobile-nav -->

        {{--<form class="search-wrapper mb-2" action="#">--}}
        {{--<input type="text" class="form-control mb-0" placeholder="Search..." required="">--}}
        {{--<button class="btn icon-search text-white bg-transparent p-0" type="submit"></button>--}}
        {{--</form>--}}

        <div class="social-icons">
            <a href="https://www.facebook.com/kian.organization1" class="social-icon social-facebook icon-facebook"
               target="_blank">
            </a>
            <a href="#" class="social-icon social-instagram icon-instagram" target="_blank">
            </a>

        </div>
    </div>
    <!-- End .mobile-menu-wrapper -->
</div>
<!-- End .mobile-menu-container -->

<div class="sticky-navbar">
    @if(!is_null($user))
        <div class="sticky-info">
            <a href="{{route('site.user.dashboard')}}">
                <i class="fa fa-dashboard"></i>@lang('lang.dashboard')
            </a>
        </div>
        <div class="sticky-info">
            <a href="{{route('site.user.user_courses')}}">
                <i class="fa fa-graduation-cap"></i>@lang('lang.courses')
            </a>
        </div>
        <div class="sticky-info">
            <a href="#" class="">
                <span id="count_area" class="cart-count badge-circle">0</span>
                <i class="fa fa-bell"></i>@lang('lang.notifications')
            </a>
        </div>
        <div class="sticky-info">
            <a href="{{route('site.bank')}}" class="">
                <i class="fa fa-money"></i>@lang('lang.bank')
            </a>
        </div>
        <div class="sticky-info">
            <a href="{{route('auth.network.tree')}}" class="">
                <i class="fa fa-users"></i>@lang('lang.my_team')
            </a>
        </div>
        <div class="sticky-info">
            <a href="{{url('logout')}}" class="">
                <i class="fa fa-sign-out"></i>@lang('lang.logout')
            </a>
        </div>

    @else
        <div class="sticky-info">
            <a href="{{route('home')}}">
                <i class="fa fa-home"></i>@lang('lang.Home')
            </a>
        </div>
        <div class="sticky-info">
            <a href="{{route('about')}}" class="">
                <i class="fa fa-question-circle"></i>@lang('lang.About Us')
            </a>
        </div>
        <div class="sticky-info">
            <a href="#" class="">
                <i class="fa fa-bars"></i>@lang('lang.shop')
            </a>
        </div>
        <div class="sticky-info">
            <a href="{{route('followers.create')}}" class="">
                <i class="fa fa-check-square"></i>@lang('lang.followers')
            </a>
        </div>
        <div class="sticky-info">
            <a href="{{route('contact')}}" class="">
                <i class="fa fa-envelope"></i>@lang('lang.support_center')
            </a>
        </div>

        {{--<div class="sticky-info">--}}
        {{--<a href="cart.html" class="">--}}
        {{--<i class="icon-shopping-cart position-relative">--}}
        {{--<span class="cart-count badge-circle">3</span>--}}
        {{--</i>Cart--}}
        {{--</a>--}}
        {{--</div>--}}
    @endif

</div>


<a href="https://wa.me/201034451326" class="floating-whatsapp" target="_blank" rel="noopener noreferrer" title="WhatsApp" aria-label="WhatsApp">
    <img src="{{ asset('WhatsApp_icon.png') }}" alt="WhatsApp">
</a>

<a id="scroll-top" href="#top" title="Top" role="button"><i class="icon-angle-up"></i></a>

<style>
    .floating-whatsapp {
        position: fixed;
        bottom: 90px;
        left: 20px;
        z-index: 9999;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: transparent;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 18px rgba(37, 211, 102, 0.45);
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .floating-whatsapp img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .floating-whatsapp:hover {
        transform: scale(1.08);
        box-shadow: 0 8px 22px rgba(37, 211, 102, 0.55);
        text-decoration: none;
    }
    [dir="rtl"] .floating-whatsapp,
    html[lang="ar"] .floating-whatsapp {
        left: auto;
        right: 20px;
    }
    @media (max-width: 767px) {
        .floating-whatsapp {
            bottom: 80px;
            width: 52px;
            height: 52px;
        }
    }
</style>

<!-- Plugins JS File -->

<script src="{{asset('site-new')}}/assets/js/jquery.min.js"></script>
<script src="{{asset('site-new')}}/assets/js/bootstrap.bundle.min.js"></script>
<script src="{{asset('site-new')}}/assets/js/optional/isotope.pkgd.min.js"></script>
<script src="{{asset('site-new')}}/assets/js/plugins.min.js"></script>
<script src="{{asset('site-new')}}/assets/js/jquery.appear.min.js"></script>
<script src="{{url('site')}}/js/plugins/wow.js"></script>
<!-- Main JS File -->
<script src="{{asset('site-new')}}/assets/js/main.min.js"></script>
<script src="{{url('site')}}/js/sweetalert2.all.min.js"></script>
<script src="{{url('site')}}/js/plugins/select2.min.js"></script>
<script src="{{url('site')}}/custom.js?v=2.51"></script>
@yield('scripts')
<script>


    $(window).on('load', function () {
        loading_off();
    });
    window.addEventListener('pageshow', function (e) {
        loading_off();
    });

    $(window).bind('beforeunload', function () {
        loading_on();
    });

    function select_change(parent, child, url) {
        if ($(parent).val() !== "" && $(parent).val() !== null) {
            $(child).empty();
            $.ajax({
                url: url + '?id=' + $(parent).val(),
                type: 'get',
                dataType: 'json',
                success: function (response) {
                    console.log(response);
                    var out = '';
                    for (var i = 0; i < response.length; i++) {
                        out += '<option value="' + response[i]['id'] + '">' + response[i]['name_{{app()->getLocale()}}'] + ' </option>'
                    }
                    $(child).html(out);
                    $(child).change();
                }
            });
        } else {
            $(child).empty();
        }
    }

    $(document).ready(function () {


        @if(\Illuminate\Support\Facades\Auth::check())
        @if(!verify_pin_exist())
        show_pin_creation_form();
        $('#pinCode, #pinCode_confirmation').on('keyup', function () {
            if ($('#pinCode').val() != '' && $('#pinCode_confirmation').val() != '') {
                if ($('#pinCode').val() == $('#pinCode_confirmation').val()) {
                    $('#pinCode_confirmation, #pinCode').css('color', 'green');
                    $('#pinCode_submit').css('display', 'block');
                } else {
                    $('#pinCode_confirmation, #pinCode').css('color', 'red');
                    $('#pinCode_submit').css('display', 'none');
                }
            } else {
                $('#pinCode_confirmation, #pinCode').css('color', 'red');
                $('#pinCode_submit').css('display', 'none');
            }
        });
        @endif
        @endif

        @if(\Illuminate\Support\Facades\Auth::check())
        load_cart();
        //notifications_reload();
        //setInterval(notifications_reload, 5000);
        @endif
        $('.click_to_copy').on('click', function () {
            // finds data-clipboard-test for content p class "click"
            value = $(this).data('clipboard-text');
            // Temporary input tag to store text
            var $temp = $("<input>");
            $("body").append($temp);
            // Selects text value
            $temp.val(value).select();
            // Copies text, removes temporary tag
            document.execCommand("copy");
            $temp.remove();

        })

    });
</script>


@if(0)
@endif

<script src="{{url('site')}}/js/app.js"></script>
<script src="{{asset('site/js/kian-theme.js')}}?v={{VERSION}}.6"></script>

</body>

</html>
