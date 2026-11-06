@extends('layouts.system.wallet_management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="wm-page-title mb-0">{{ __('lang.wm_wallets') }}</h2>
        <p class="wm-subtitle mb-0">{{ __('lang.wm_wallets_list_subtitle') }}</p>
    </div>
    <a href="{{ route('admin.wallets.create') }}" class="btn btn-wm-primary">
        <i class="fa-solid fa-plus me-1"></i>{{ __('lang.wm_wallet_create') }}
    </a>
</div>

<div class="card wm-card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.wallets.list') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">{{ __('lang.wm_search') }}</label>
                <input type="text" name="search" class="form-control" value="{{ $filters['search'] ?? '' }}" placeholder="{{ __('lang.wm_search_placeholder') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ __('lang.wm_type') }}</label>
                <select name="type" class="form-select">
                    <option value="">{{ __('lang.wm_all_types') }}</option>
                    @foreach(\App\Entities\Wallet::types() as $type)
                        <option value="{{ $type }}" {{ ($filters['type'] ?? '') === $type ? 'selected' : '' }}>{{ __('lang.wm_type_' . $type) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ __('lang.wm_status') }}</label>
                <select name="status" class="form-select">
                    <option value="">{{ __('lang.wm_all_statuses') }}</option>
                    @foreach(\App\Entities\Wallet::statuses() as $status)
                        <option value="{{ $status }}" {{ ($filters['status'] ?? '') === $status ? 'selected' : '' }}>{{ __('lang.wm_status_' . $status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-wm-primary w-100">
                    <i class="fa-solid fa-filter me-1"></i>{{ __('lang.wm_filter') }}
                </button>
            </div>
        </form>
    </div>
</div>

@if($wallets->isEmpty())
    <div class="wm-empty-state">
        <i class="fa-solid fa-wallet"></i>
        <p>{{ __('lang.wm_no_wallets') }}</p>
    </div>
@else
    <div class="card wm-card">
        <div class="table-responsive">
            <table class="table wm-table mb-0">
                <thead>
                <tr>
                    <th>{{ __('lang.wm_title') }}</th>
                    <th>{{ __('lang.wm_type') }}</th>
                    <th>{{ __('lang.wm_account_number') }}</th>
                    <th>{{ __('lang.wm_status') }}</th>
                    <th>{{ __('lang.wm_balance') }}</th>
                    <th>{{ __('lang.wm_actions') }}</th>
                </tr>
                </thead>
                <tbody>
                @foreach($wallets as $wallet)
                    <tr>
                        <td>
                            <a href="{{ route('admin.wallets.show', $wallet->id) }}" class="text-decoration-none fw-semibold">{{ $wallet->title }}</a>
                        </td>
                        <td><span class="badge rounded-pill wm-type-badge-{{ $wallet->type }}">{{ $wallet->type_label }}</span></td>
                        <td>{{ $wallet->account_number ?: '—' }}</td>
                        <td>
                            @if($wallet->current_status === \App\Entities\Wallet::STATUS_ACTIVE)
                                <span class="badge bg-success">{{ $wallet->status_label }}</span>
                            @else
                                <span class="badge bg-secondary">{{ $wallet->status_label }}</span>
                            @endif
                        </td>
                        <td class="fw-bold">{{ number_format($wallet->balance, 2) }}</td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <a href="{{ route('admin.wallets.show', $wallet->id) }}" class="btn btn-sm btn-outline-primary wm-action-btn"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ route('admin.wallets.edit', $wallet->id) }}" class="btn btn-sm btn-outline-secondary wm-action-btn"><i class="fa-solid fa-pen"></i></a>
                                @if($wallet->current_status === \App\Entities\Wallet::STATUS_ACTIVE)
                                    <form method="POST" action="{{ route('admin.wallets.deactivate', $wallet->id) }}" class="d-inline">@csrf<button type="submit" class="btn btn-sm btn-outline-warning wm-action-btn"><i class="fa-solid fa-pause"></i></button></form>
                                @else
                                    <form method="POST" action="{{ route('admin.wallets.activate', $wallet->id) }}" class="d-inline">@csrf<button type="submit" class="btn btn-sm btn-outline-success wm-action-btn"><i class="fa-solid fa-play"></i></button></form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
