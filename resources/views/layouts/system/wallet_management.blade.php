<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? __('lang.wallet_management') }} — {{ __('lang.wallet_management') }}</title>

    @if(app()->getLocale() === 'ar')
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css" rel="stylesheet">
    <link href="{{ asset('system/css/wallet-management.css') }}" rel="stylesheet">
</head>
<body>
<div class="wm-wrap">
    <nav class="navbar navbar-expand-lg wm-navbar px-3 py-2">
        <div class="container-fluid">
            <a class="navbar-brand wm-brand" href="{{ route('admin.wallets.dashboard') }}">
                <i class="fa-solid fa-wallet me-2"></i>{{ __('lang.wallet_management') }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#wmNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="wmNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link wm-nav-link {{ request()->routeIs('admin.wallets.dashboard') ? 'active' : '' }}" href="{{ route('admin.wallets.dashboard') }}">
                            <i class="fa-solid fa-gauge-high me-1"></i>{{ __('lang.wm_dashboard') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link wm-nav-link {{ request()->routeIs('admin.wallets.list') || request()->routeIs('admin.wallets.show') || request()->routeIs('admin.wallets.edit') || request()->routeIs('admin.wallets.create') ? 'active' : '' }}" href="{{ route('admin.wallets.list') }}">
                            <i class="fa-solid fa-list me-1"></i>{{ __('lang.wm_wallets') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link wm-nav-link {{ request()->routeIs('admin.wallets.income.*') ? 'active' : '' }}" href="{{ route('admin.wallets.income.create') }}">
                            <i class="fa-solid fa-arrow-down me-1"></i>{{ __('lang.wm_income') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link wm-nav-link {{ request()->routeIs('admin.wallets.outcome.*') ? 'active' : '' }}" href="{{ route('admin.wallets.outcome.create') }}">
                            <i class="fa-solid fa-arrow-up me-1"></i>{{ __('lang.wm_outcome') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link wm-nav-link {{ request()->routeIs('admin.wallets.report') ? 'active' : '' }}" href="{{ route('admin.wallets.report') }}">
                            <i class="fa-solid fa-chart-pie me-1"></i>{{ __('lang.wm_report') }}
                        </a>
                    </li>
                </ul>
                <a href="{{ route('admin.dashboard') }}" class="wm-back-link">
                    <i class="fa-solid fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }} me-1"></i>
                    {{ __('lang.wm_back_to_admin') }}
                </a>
            </div>
        </div>
    </nav>

    <main class="container-fluid py-4 px-3 px-lg-4">
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>
</div>

@include('system.wallet_management.partials.toast')

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
@stack('scripts')
</body>
</html>
