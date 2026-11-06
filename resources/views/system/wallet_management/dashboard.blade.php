@extends('layouts.system.wallet_management')

@section('content')
<div class="mb-4">
    <h2 class="wm-page-title">{{ __('lang.wm_dashboard') }}</h2>
    <p class="wm-subtitle">{{ __('lang.wm_dashboard_subtitle') }}</p>
</div>

{{-- Quick summary --}}
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl">
        <div class="wm-stat-card wm-stat-primary">
            <div class="wm-stat-label">{{ __('lang.wm_grand_total') }}</div>
            <div class="wm-stat-value">{{ number_format($summary['grand_total'], 2) }}</div>
        </div>
    </div>
    <div class="col-md-6 col-xl">
        <div class="wm-stat-card wm-stat-success">
            <div class="wm-stat-label">{{ __('lang.wm_today_in') }}</div>
            <div class="wm-stat-value">{{ number_format($summary['today_in'], 2) }}</div>
        </div>
    </div>
    <div class="col-md-6 col-xl">
        <div class="wm-stat-card wm-stat-danger">
            <div class="wm-stat-label">{{ __('lang.wm_today_out') }}</div>
            <div class="wm-stat-value">{{ number_format($summary['today_out'], 2) }}</div>
        </div>
    </div>
    <div class="col-md-6 col-xl">
        <div class="wm-stat-card wm-stat-info">
            <div class="wm-stat-label">{{ __('lang.wm_today_net') }}</div>
            <div class="wm-stat-value">{{ number_format($summary['today_net'], 2) }}</div>
        </div>
    </div>
    <div class="col-md-6 col-xl">
        <div class="wm-stat-card wm-stat-secondary">
            <div class="wm-stat-label">{{ __('lang.wm_active_count') }}</div>
            <div class="wm-stat-value">{{ $summary['active_count'] }}</div>
        </div>
    </div>
</div>

{{-- Totals by type --}}
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card wm-card h-100">
            <div class="card-body">
                <div class="wm-stat-label">{{ __('lang.wm_total_wallets') }}</div>
                <div class="wm-stat-value text-dark">{{ $summary['active_count'] }}</div>
            </div>
        </div>
    </div>
    @foreach(\App\Entities\Wallet::types() as $type)
        <div class="col-md-6 col-xl-3">
            <div class="card wm-card wm-wallet-card wm-type-{{ $type }} h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge rounded-pill wm-type-badge-{{ $type }}">{{ __('lang.wm_type_' . $type) }}</span>
                        <span class="text-muted small">{{ $summary['by_type'][$type]['count'] }}</span>
                    </div>
                    <div class="wm-balance-display">{{ number_format($summary['by_type'][$type]['balance'], 2) }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<h4 class="mb-3">{{ __('lang.wm_active_wallets') }}</h4>

@if($summary['wallets']->isEmpty())
    <div class="wm-empty-state">
        <i class="fa-solid fa-wallet"></i>
        <p>{{ __('lang.wm_no_wallets') }}</p>
        <a href="{{ route('admin.wallets.create') }}" class="btn btn-wm-primary">{{ __('lang.wm_wallet_create') }}</a>
    </div>
@else
    <div class="row g-3">
        @foreach($summary['wallets'] as $wallet)
            <div class="col-md-6 col-xl-4">
                <a href="{{ route('admin.wallets.show', $wallet->id) }}" class="text-decoration-none text-reset">
                    <div class="card wm-card wm-wallet-card wm-type-{{ $wallet->type }} h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <h5 class="card-title mb-0">{{ $wallet->title }}</h5>
                                <span class="badge rounded-pill wm-type-badge-{{ $wallet->type }}">{{ $wallet->type_label }}</span>
                            </div>
                            <div class="wm-balance-display mb-2">{{ number_format($wallet->balance, 2) }}</div>
                            <div class="text-muted small mb-3">
                                {{ __('lang.wm_last_transaction') }}:
                                @if($wallet->last_transaction_date)
                                    {{ $wallet->last_transaction_date }}
                                    —
                                    @if($wallet->last_transaction_type === 'IN')
                                        <span class="text-success">⬆️ {{ number_format($wallet->last_transaction_amount, 2) }}</span>
                                    @else
                                        <span class="text-danger">⬇️ {{ number_format($wallet->last_transaction_amount, 2) }}</span>
                                    @endif
                                @else
                                    —
                                @endif
                            </div>
                            <div class="d-flex gap-2" onclick="event.preventDefault();">
                                <a href="{{ route('admin.wallets.show', $wallet->id) }}" class="btn btn-sm btn-outline-primary wm-action-btn">
                                    <i class="fa-solid fa-eye"></i> {{ __('lang.wm_view') }}
                                </a>
                                <a href="{{ route('admin.wallets.income.create') }}?wallet_id={{ $wallet->id }}" class="btn btn-sm btn-outline-success wm-action-btn">
                                    <i class="fa-solid fa-arrow-up"></i> {{ __('lang.wm_income') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
@endif
@endsection
