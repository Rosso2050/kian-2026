@php
    $user = \Illuminate\Support\Facades\Auth::user();
    $activeGroups = app(\App\Services\CountryGroupService::class)->getActiveGroups();
    $currentGroup = current_country_group();
    $cats = \App\Entities\Category::where('status', 1)->whereHas('products')->get(['id', 'name']);
    if (is_null($user)) {
        $cats = $cats->where('id', '!=', 8);
    }
@endphp

<header class="header kian-header" style="position: relative; z-index: 1000;">
    {{-- ================= 1. Top Notice & Quick Settings Bar (GoLearn Style) ================= --}}
    <div class="gl-top-bar">
        {{-- Creed Org Tagline (Desktop & Mobile) --}}
        <div class="gl-notice-text">
            <span style="color: #F59E0B; font-size: 13px;">✦</span>
            <span>ادعم نجاحك بخطة واضحة وفرص نمو لا محدودة</span>
            <span class="d-none d-md-inline" style="opacity: 0.5;">|</span>
            <span class="d-none d-md-inline">CREED ORGANIZATION • KIAN OFFICIAL STORE</span>
        </div>

        {{-- Actions (Country, Language, Theme) - Desktop Only --}}
        <div class="d-none d-lg-flex align-items-center" style="gap: 8px;">
            {{-- Country & Currency Selector --}}
            <div class="dropdown d-inline-block">
                <button class="kian-pill-select dropdown-toggle" type="button" id="kianCountryDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-globe mr-1"></i>
                    <span>{{ $currentGroup ? (app()->getLocale() == 'ar' ? $currentGroup->name_ar : $currentGroup->name_en) : 'Egypt' }}</span>
                    <strong class="ml-1" style="color: #FBBF24;">({{ current_currency_code() }})</strong>
                </button>
                <div class="dropdown-menu dropdown-menu-right kian-dropdown-menu" aria-labelledby="kianCountryDropdown" style="min-width: 200px;">
                    <h6 class="dropdown-header text-muted font-weight-bold" style="font-size: 11px;">@lang('lang.country') / @lang('lang.currency')</h6>
                    @foreach($activeGroups as $grp)
                        <a class="dropdown-item kian-dropdown-link {{ ($currentGroup && $currentGroup->id == $grp->id) ? 'font-weight-bold text-warning' : '' }}" href="{{ route('set.country_group', $grp->id) }}">
                            <span>{{ app()->getLocale() == 'ar' ? $grp->name_ar : $grp->name_en }}</span>
                            <span class="badge badge-secondary ml-2">{{ $grp->currency_code }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Language Switcher (AR / EN) --}}
            <div class="dropdown d-inline-block">
                <button class="kian-pill-select dropdown-toggle" type="button" id="kianLangDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    @if(app()->getLocale() == 'ar')
                        <i class="flag-eg flag mr-1"></i> <span>العربية</span>
                    @else
                        <i class="flag-us flag mr-1"></i> <span>English</span>
                    @endif
                </button>
                <div class="dropdown-menu dropdown-menu-right kian-dropdown-menu" aria-labelledby="kianLangDropdown" style="min-width: 140px;">
                    @if(app()->getLocale() == 'en')
                        <a class="dropdown-item kian-dropdown-link" href="{{ LaravelLocalization::getLocalizedURL('ar') }}">
                            <i class="flag-eg flag mr-2"></i> العربية
                        </a>
                    @else
                        <a class="dropdown-item kian-dropdown-link" href="{{ LaravelLocalization::getLocalizedURL('en') }}">
                            <i class="flag-us flag mr-2"></i> English
                        </a>
                    @endif
                </div>
            </div>

            {{-- Light / Dark Mode Toggle Button --}}
            <button class="kian-theme-toggle" type="button" id="kianThemeToggle" title="تبديل المظهر / Toggle Theme" aria-label="Toggle Theme">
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
        </div>
    </div>

    {{-- ================= 2. Unified Navigation Bar (GoLearn Navbar) ================= --}}
    <nav class="gl-navbar">
        {{-- Right Column (RTL): Brand Logo Tile --}}
        <a href="{{ route('home') }}" class="gl-brand-group">
            <div class="gl-brand-tile">
                <img src="{{ url('site/images/logo-white.png') }}" alt="KIAN" onerror="this.onerror=null; this.src='{{ asset('site/images/icon.png') }}';">
            </div>
            <div class="gl-brand-text">
                <span class="gl-brand-name">KIAN STORE</span>
                <span class="gl-brand-sub d-none d-sm-inline">CREED ORGANIZATION</span>
            </div>
        </a>

        {{-- Center Column (Desktop): Floating GoLearn Capsule Navigation --}}
        <div class="d-none d-lg-flex align-items-center justify-content-center flex-grow-1">
            <div class="gl-capsule-nav">
                {{-- Home --}}
                <div class="gl-capsule-item {{ request()->routeIs('home') ? 'active' : '' }}">
                    <a href="{{ route('home') }}" class="gl-capsule-btn">
                        <span class="gl-nav-badge-icon"><i class="fa fa-home"></i></span>
                        <span>@lang('lang.home')</span>
                    </a>
                </div>

                {{-- Shop --}}
                <div class="gl-capsule-item {{ request()->routeIs('shop.index') ? 'active' : '' }}">
                    <a href="{{ route('shop.index') }}" class="gl-capsule-btn">
                        <span class="gl-nav-badge-icon"><i class="fa fa-th-large"></i></span>
                        <span>@lang('lang.shop')</span>
                    </a>
                </div>

                {{-- Categories Dropdown --}}
                <div class="gl-capsule-item dropdown">
                    <a href="#" class="gl-capsule-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="gl-nav-badge-icon"><i class="fa fa-layer-group"></i></span>
                        <span>@lang('lang.categories')</span>
                        <i class="fa fa-chevron-down" style="font-size: 9px; margin-inline-start: 4px; opacity: 0.7;"></i>
                    </a>
                    <ul class="dropdown-menu kian-dropdown-menu">
                        @foreach($cats as $cat)
                            <li>
                                <a href="{{ route('category.show', $cat->id) }}" class="kian-dropdown-link">
                                    <span>{{ getDataOfLang($cat->name) }}</span>
                                    <i class="fa fa-arrow-left text-muted" style="font-size: 10px;"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Packages Spotlight (Category 8) --}}
                <div class="gl-capsule-item {{ request()->is('*products/category/8*') ? 'active' : '' }}">
                    <a href="{{ route('category.show', 8) }}" class="gl-capsule-btn is-packages">
                        <span class="gl-nav-badge-icon"><i class="fa fa-gem"></i></span>
                        <span>باقات كيان</span>
                    </a>
                </div>

                {{-- New Start / Join --}}
                <div class="gl-capsule-item {{ request()->routeIs('followers.create') ? 'active' : '' }}">
                    <a href="{{ route('followers.create') }}" class="gl-capsule-btn">
                        <span class="gl-nav-badge-icon"><i class="fa fa-rocket"></i></span>
                        <span>@lang('lang.New Start')</span>
                    </a>
                </div>

                {{-- About Us --}}
                <div class="gl-capsule-item {{ request()->routeIs('about') ? 'active' : '' }}">
                    <a href="{{ route('about') }}" class="gl-capsule-btn">
                        <span class="gl-nav-badge-icon"><i class="fa fa-info-circle"></i></span>
                        <span>@lang('lang.About Us')</span>
                    </a>
                </div>

                {{-- Support --}}
                <div class="gl-capsule-item {{ request()->routeIs('contact', 'site.support.*') ? 'active' : '' }}">
                    <a href="{{ route('contact') }}" class="gl-capsule-btn">
                        <span class="gl-nav-badge-icon"><i class="fa fa-headset"></i></span>
                        <span>@lang('lang.support_center')</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Left Column (RTL): Tools, Cart & Auth Buttons --}}
        <div class="d-flex align-items-center gl-nav-actions" style="gap: 8px; flex-shrink: 0;">
            {{-- Cart Button & Dropdown --}}
            <div class="dropdown cart-dropdown">
                @csrf
                <a href="#" title="Cart" class="gl-btn-pill-subtle dropdown-toggle cart-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-display="static">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="kian-cart-svg">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                    <span class="d-none d-md-inline">@lang('lang.my_cart')</span>
                    <span class="cart-count kian-cart-badge badge-circle">0</span>
                </a>

                <div class="cart-overlay"></div>

                <div class="dropdown-menu mobile-cart dropdown-menu-right" style="border-radius: 20px; border: 1px solid var(--kian-border); box-shadow: var(--kian-shadow-xl); background: var(--kian-surface); min-width: 320px;">
                    <div class="dropdownmenu-wrapper custom-scrollbar dropdown-cart-menu p-3">
                        <div class="dropdown-cart-header font-weight-bold mb-3 d-flex align-items-center justify-content-between" style="font-size: 15px; color: var(--kian-text-main); border-bottom: 1px solid var(--kian-border); padding-bottom: 8px;">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--kian-gold); vertical-align: -2px; margin-inline-end: 6px;">
                                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                    <line x1="3" y1="6" x2="21" y2="6"></line>
                                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                                </svg>
                                @lang('lang.my_cart')
                            </span>
                            <a href="#" title="Close" class="btn-close text-muted">&times;</a>
                        </div>

                        <div class="dropdown-cart-products">
                            {{-- Populated dynamically by load_cart() --}}
                        </div>

                        <div class="dropdown-cart-total d-flex justify-content-between my-3 font-weight-bold" style="font-size: 15px; color: var(--kian-text-main);">
                            <span>الإجمالي / SUBTOTAL:</span>
                            <span class="cart-total-price" style="color: var(--kian-gold);">00.00</span>
                        </div>

                        <div class="dropdown-cart-action mt-2">
                            <a href="{{ route('cart.products.list') }}" class="gl-btn-pill-gradient btn-block text-center py-2 view-cart" style="border-radius: 999px;">
                                <i class="fa fa-shopping-cart mr-1"></i> @lang('lang.checkout') / متابعة الطلب
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Auth Section (GoLearn Style Pill Buttons) --}}
            @if(!is_null($user))
                {{-- Logged in user dropdown --}}
                <div class="dropdown d-inline-block">
                    <button class="gl-btn-pill-subtle dropdown-toggle" type="button" id="kianUserMenuDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border-color: rgba(99, 102, 241, 0.4); background: rgba(99, 102, 241, 0.08);">
                        <i class="fa fa-user-circle" style="color: var(--kian-indigo);"></i>
                        <span class="d-none d-md-inline">{{ mb_strtoupper(\Illuminate\Support\Str::limit($user->fullname, 12, '..')) }}</span>
                        <span class="badge badge-warning text-dark ml-1 click_to_copy" data-clipboard-text="{{ $user->ref_id }}" title="Click to copy IR">{{ $user->ref_id }}</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-right kian-dropdown-menu" aria-labelledby="kianUserMenuDropdown" style="min-width: 220px;">
                        @if($user->type == 3)
                            <a class="dropdown-item kian-dropdown-link text-info" href="{{ route('admin.dashboard') }}"><i class="fa fa-cogs mr-2"></i> @lang('lang.super_admin')</a>
                            <a class="dropdown-item kian-dropdown-link text-info" href="{{ route('admin.reports.weekly') }}"><i class="fa fa-chart-line mr-2"></i> @lang('lang.Weekly Report')</a>
                            <div class="dropdown-divider"></div>
                        @endif
                        <a class="dropdown-item kian-dropdown-link" href="{{ route('site.user.dashboard') }}"><i class="fa fa-tachometer-alt mr-2 text-warning"></i> @lang('lang.account_admin')</a>
                        <a class="dropdown-item kian-dropdown-link" href="{{ route('site.bank') }}"><i class="fa fa-wallet mr-2 text-success"></i> @lang('lang.bank')</a>
                        <a class="dropdown-item kian-dropdown-link" href="{{ route('auth.network.tree') }}"><i class="fa fa-sitemap mr-2 text-info"></i> @lang('lang.my_team')</a>
                        <a class="dropdown-item kian-dropdown-link" href="{{ route('site.orders') }}"><i class="fa fa-box mr-2 text-primary"></i> @lang('lang.my_orders')</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item kian-dropdown-link text-danger" href="{{ url('logout') }}"><i class="fa fa-sign-out-alt mr-2"></i> @lang('lang.logout')</a>
                    </div>
                </div>
            @else
                <div class="d-none d-sm-flex align-items-center" style="gap: 8px;">
                    <a href="{{ route('login') }}" class="gl-btn-pill-subtle">
                        <span>@lang('lang.login')</span>
                    </a>
                    <a href="{{ route('register') }}" class="gl-btn-pill-gradient">
                        <span>@lang('lang.signup')</span>
                    </a>
                </div>
            @endif

            {{-- Hamburger Button for Mobile / Tablet --}}
            <button class="mobile-menu-toggler d-lg-none" type="button" aria-label="Toggle Menu" title="قائمة الموقع">
                <i class="fa fa-bars"></i>
            </button>
        </div>
    </nav>

    {{-- ================= 3. Search Bar Row (Desktop & Mobile with GoLearn Pill Shape) ================= --}}
    <div class="kian-search-strip">
        <div class="container d-flex align-items-center justify-content-between">
            <form action="{{ route('shop.index') }}" method="GET" class="kian-search-form flex-grow-1">
                @if(count($cats) > 0)
                    <select name="cat" class="d-none d-md-block" style="border: none; background: transparent; font-size: 12.5px; font-weight: 700; color: var(--kian-text-secondary); outline: none; padding-inline-end: 10px; cursor: pointer; max-width: 160px;">
                        <option value="">@lang('lang.categories') (الكل)</option>
                        @foreach($cats as $cat)
                            <option value="{{ $cat->id }}" {{ request('cat') == $cat->id ? 'selected' : '' }}>{{ getDataOfLang($cat->name) }}</option>
                        @endforeach
                    </select>
                    <span class="d-none d-md-block" style="color: var(--kian-border); margin: 0 6px;">|</span>
                @endif
                <input type="search" name="q" class="kian-search-input" placeholder="ابحث في المتجر عن منتجات، كود، أو فئة..." value="{{ request('q') }}" autocomplete="off">
                <button type="submit" class="kian-search-btn" title="Search" aria-label="Search">
                    <i class="fa fa-search"></i>
                </button>
            </form>
        </div>
    </div>
</header>
