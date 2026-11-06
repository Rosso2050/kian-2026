@extends('layouts.site.master')
@section('title', __('lang.support_center'))

@section('styles')
    @include('site.support.partials.styles')
@endsection

@section('content')
    <section id="content" class="support-center ksc-wrap">
        <div id="breadcrumb-container">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{ route('home') }}">@lang('lang.home')</a></li>
                    <li class="active">@lang('lang.support_center')</li>
                </ul>
            </div>
        </div>

        <div class="container">
            <div class="ksc-hero">
                <h2><i class="fa fa-headphones"></i> {{ __('lang.support_center') }}</h2>
                <p>{{ __('lang.support_guest_intro') }}</p>
                <div class="ksc-hero-actions">
                    <a href="{{ route('login') }}" class="btn ksc-btn ksc-btn-gold">{{ __('lang.support_login_to_continue') }}</a>
                    <a href="{{ route('register') }}" class="btn ksc-btn ksc-btn-light">{{ __('lang.SignUp') }}</a>
                </div>
            </div>

            <div class="row">
                @forelse($departments as $department)
                    @php
                        $introKey = 'lang.support_dept_intro_' . str_replace('-', '_', $department->slug);
                        $icons = [
                            'account-balance' => 'fa-money',
                            'commissions' => 'fa-line-chart',
                            'packages' => 'fa-cubes',
                            'promotions' => 'fa-gift',
                            'payments' => 'fa-credit-card',
                            'technical-support' => 'fa-headphones',
                            'other' => 'fa-comments',
                        ];
                    @endphp
                    <div class="col-md-4 col-sm-6">
                        <div class="ksc-card ksc-dept ksc-tone-{{ $loop->iteration % 7 }}">
                            <div class="ksc-dept-icon"><i class="fa {{ $icons[$department->slug] ?? 'fa-support' }}"></i></div>
                            <h4>{{ $department->displayName() }}</h4>
                            <p>{{ \Illuminate\Support\Facades\Lang::has($introKey) ? __($introKey) : ($department->description ?: '') }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-md-4 col-sm-6">
                        <div class="ksc-card ksc-dept ksc-tone-1">
                            <div class="ksc-dept-icon"><i class="fa fa-money"></i></div>
                            <h4>{{ __('lang.support_guest_card_account') }}</h4>
                            <p>{{ __('lang.support_guest_balance_help') }}</p>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="ksc-card ksc-dept ksc-tone-2">
                            <div class="ksc-dept-icon"><i class="fa fa-line-chart"></i></div>
                            <h4>{{ __('lang.support_guest_card_commissions') }}</h4>
                            <p>{{ __('lang.support_guest_commission_help') }}</p>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="ksc-card ksc-dept ksc-tone-3">
                            <div class="ksc-dept-icon"><i class="fa fa-cubes"></i></div>
                            <h4>{{ __('lang.support_guest_card_packages') }}</h4>
                            <p>{{ __('lang.support_guest_package_help') }}</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
