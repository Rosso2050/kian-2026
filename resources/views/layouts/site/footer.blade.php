@php
    $cats = \App\Entities\Category::where('status', 1)->whereHas('products')->get(['id', 'name']);
    $user = \Illuminate\Support\Facades\Auth::user();
    if (is_null($user)) {
        $cats = $cats->where('id', '!=', 8);
    }
@endphp

<footer class="kian-footer">
    <div class="container">
        {{-- Trust Highlights Row --}}
        <div class="row mb-5 pb-4" style="border-bottom: 1px solid var(--kian-footer-border);">
            <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                <div class="d-flex align-items-center" style="gap: 14px;">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background: rgba(197, 155, 39, 0.12); display: flex; align-items: center; justify-content: center; color: var(--kian-gold); font-size: 20px; flex-shrink: 0;">
                        <i class="fa fa-shield-alt"></i>
                    </div>
                    <div>
                        <h6 class="mb-1 font-weight-bold" style="color: var(--kian-footer-heading); font-size: 14px;">@lang('lang.footer_feat_1_title')</h6>
                        <p class="mb-0 text-muted" style="font-size: 12px;">@lang('lang.footer_feat_1_desc')</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                <div class="d-flex align-items-center" style="gap: 14px;">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background: rgba(197, 155, 39, 0.12); display: flex; align-items: center; justify-content: center; color: var(--kian-gold); font-size: 20px; flex-shrink: 0;">
                        <i class="fa fa-truck-fast fa-truck"></i>
                    </div>
                    <div>
                        <h6 class="mb-1 font-weight-bold" style="color: var(--kian-footer-heading); font-size: 14px;">@lang('lang.footer_feat_2_title')</h6>
                        <p class="mb-0 text-muted" style="font-size: 12px;">@lang('lang.footer_feat_2_desc')</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                <div class="d-flex align-items-center" style="gap: 14px;">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background: rgba(197, 155, 39, 0.12); display: flex; align-items: center; justify-content: center; color: var(--kian-gold); font-size: 20px; flex-shrink: 0;">
                        <i class="fa fa-lock"></i>
                    </div>
                    <div>
                        <h6 class="mb-1 font-weight-bold" style="color: var(--kian-footer-heading); font-size: 14px;">@lang('lang.footer_feat_3_title')</h6>
                        <p class="mb-0 text-muted" style="font-size: 12px;">@lang('lang.footer_feat_3_desc')</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                <div class="d-flex align-items-center" style="gap: 14px;">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background: rgba(197, 155, 39, 0.12); display: flex; align-items: center; justify-content: center; color: var(--kian-gold); font-size: 20px; flex-shrink: 0;">
                        <i class="fa fa-headset"></i>
                    </div>
                    <div>
                        <h6 class="mb-1 font-weight-bold" style="color: var(--kian-footer-heading); font-size: 14px;">@lang('lang.footer_feat_4_title')</h6>
                        <p class="mb-0 text-muted" style="font-size: 12px;">@lang('lang.footer_feat_4_desc')</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Footer Columns --}}
        <div class="row">
            {{-- Brand info --}}
            <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                <a href="{{ route('home') }}" class="d-inline-block mb-3">
                    <img src="{{ url('site/images/logo-white.png') }}" alt="KIAN" style="width: 160px; height: auto;">
                </a>
                <p class="mb-3" style="font-size: 14px; line-height: 1.7; color: var(--kian-footer-text);">
                    @lang('lang.footer_about_text')
                </p>
                <div class="d-flex align-items-center" style="gap: 10px;">
                    <a href="https://www.facebook.com/kian.organization1" target="_blank" class="kian-theme-toggle" style="background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.12); color: #fff;" title="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://www.instagram.com/" target="_blank" class="kian-theme-toggle" style="background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.12); color: #fff;" title="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>

            {{-- Categories --}}
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <h4>@lang('lang.categories')</h4>
                <ul class="kian-footer-links">
                    <li><a href="{{ route('shop.index') }}"><i class="fa fa-angle-left ml-2 text-warning"></i> @lang('lang.shop') (@lang('lang.all_products'))</a></li>
                    @foreach($cats->take(5) as $cat)
                        <li><a href="{{ route('category.show', $cat->id) }}"><i class="fa fa-angle-left ml-2 text-warning"></i> {{ getDataOfLang($cat->name) }}</a></li>
                    @endforeach
                    @if(count($cats) > 5)
                        <li><a href="{{ route('category.show', $cats->last()->id) }}"><i class="fa fa-angle-left ml-2 text-warning"></i> {{ getDataOfLang($cats->last()->name) }}</a></li>
                    @endif
                </ul>
            </div>

            {{-- Quick Links --}}
            <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                <h4>@lang('lang.quick_links')</h4>
                <ul class="kian-footer-links">
                    <li><a href="{{ route('about') }}"><i class="fa fa-angle-left ml-2 text-warning"></i> @lang('lang.About Us')</a></li>
                    <li><a href="{{ route('followers.create') }}"><i class="fa fa-angle-left ml-2 text-warning"></i> @lang('lang.start_with_us')</a></li>
                    <li><a href="{{ route('contact') }}"><i class="fa fa-angle-left ml-2 text-warning"></i> @lang('lang.support_center')</a></li>
                    <li><a href="{{ route('privacy_policy') }}" target="_blank"><i class="fa fa-angle-left ml-2 text-warning"></i> @lang('lang.privacy_policy')</a></li>
                    @if(is_null($user))
                        <li><a href="{{ route('login') }}"><i class="fa fa-angle-left ml-2 text-warning"></i> @lang('lang.login')</a></li>
                    @endif
                </ul>
            </div>

            {{-- Contact info --}}
            <div class="col-lg-3 col-md-6">
                <h4>@lang('lang.contact_us')</h4>
                <ul class="kian-footer-links">
                    <li class="d-flex align-items-center" style="gap: 10px;">
                        <i class="fa fa-envelope text-warning"></i>
                        <a href="mailto:info@kianorg.com">info@kianorg.com</a>
                    </li>
                    <li class="d-flex align-items-center" style="gap: 10px;">
                        <i class="fa fa-globe text-warning"></i>
                        <span>www.kianorg.com</span>
                    </li>
                    <li class="d-flex align-items-center" style="gap: 10px;">
                        <i class="fa fa-map-marker-alt text-warning"></i>
                        <span>@lang('lang.footer_coverage_region')</span>
                    </li>
                </ul>
                <div class="mt-3 pt-2">
                    <span class="d-block mb-2 text-muted" style="font-size: 12px;">@lang('lang.accepted_payment_methods')</span>
                    <img src="{{ url('site-new/assets/images/white-banks.png') }}" alt="Payment Gateways" style="max-height: 40px; opacity: 0.85;">
                </div>
            </div>
        </div>

        {{-- Bottom Copyright --}}
        <div class="kian-footer-bottom">
            <div>
                © {{ date('Y') }} <strong>KIAN Ltd.</strong> Creed Organization. @lang('lang.all_rights_reserved')
            </div>
            <div class="d-flex align-items-center" style="gap: 16px;">
                <span class="text-muted">@lang('lang.financial_zone') <strong style="color:var(--kian-accent);">{{ current_currency_code() }}</strong></span>
                <span class="text-muted">|</span>
                <a href="{{ route('privacy_policy') }}" class="text-muted">@lang('lang.terms_and_conditions')</a>
            </div>
        </div>
    </div>
</footer>
