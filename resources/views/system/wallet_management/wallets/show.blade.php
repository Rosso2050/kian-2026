@extends('layouts.system.wallet_management')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h2 class="wm-page-title mb-1">{{ $wallet->title }}</h2>
        <span class="badge rounded-pill wm-type-badge-{{ $wallet->type }}">{{ $wallet->type_label }}</span>
        @if($wallet->current_status === \App\Entities\Wallet::STATUS_ACTIVE)
            <span class="badge bg-success ms-1">{{ $wallet->status_label }}</span>
        @else
            <span class="badge bg-secondary ms-1">{{ $wallet->status_label }}</span>
        @endif
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.wallets.income.create') }}?wallet_id={{ $wallet->id }}" class="btn btn-sm btn-success wm-action-btn"><i class="fa-solid fa-arrow-down"></i> {{ __('lang.wm_income') }}</a>
        <a href="{{ route('admin.wallets.outcome.create') }}?wallet_id={{ $wallet->id }}" class="btn btn-sm btn-danger wm-action-btn"><i class="fa-solid fa-arrow-up"></i> {{ __('lang.wm_outcome') }}</a>
        <a href="{{ route('admin.wallets.edit', $wallet->id) }}" class="btn btn-sm btn-outline-secondary wm-action-btn"><i class="fa-solid fa-pen"></i> {{ __('lang.wm_edit') }}</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card wm-card wm-wallet-card wm-type-{{ $wallet->type }}">
            <div class="card-body text-center">
                <small class="text-muted">{{ __('lang.wm_current_balance') }}</small>
                <div class="wm-balance-display">{{ number_format($totals['balance'], 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card wm-card">
            <div class="card-body text-center">
                <small class="text-muted">{{ __('lang.wm_total_in') }}</small>
                <div class="fs-4 fw-bold text-success">{{ number_format($totals['total_in'], 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card wm-card">
            <div class="card-body text-center">
                <small class="text-muted">{{ __('lang.wm_total_out') }}</small>
                <div class="fs-4 fw-bold text-danger">{{ number_format($totals['total_out'], 2) }}</div>
            </div>
        </div>
    </div>
</div>

@if($wallet->account_number || $wallet->notes)
<div class="card wm-card mb-4">
    <div class="card-body">
        @if($wallet->account_number)
            <p class="mb-1"><strong>{{ __('lang.wm_account_number') }}:</strong> {{ $wallet->account_number }}</p>
        @endif
        @if($wallet->notes)
            <p class="mb-0"><strong>{{ __('lang.wm_notes') }}:</strong> {{ $wallet->notes }}</p>
        @endif
    </div>
</div>
@endif

<h4 class="mb-3">{{ __('lang.wm_statement') }}</h4>

@if($statement->isEmpty())
    <div class="wm-empty-state">
        <i class="fa-solid fa-receipt"></i>
        <p>{{ __('lang.wm_no_transactions') }}</p>
    </div>
@else
    <div class="card wm-card">
        <div class="table-responsive">
            <table class="table wm-table mb-0">
                <thead>
                <tr>
                    <th>{{ __('lang.wm_date') }}</th>
                    <th>{{ __('lang.wm_type') }}</th>
                    <th>{{ __('lang.wm_amount') }}</th>
                    <th>{{ __('lang.wm_notes') }}</th>
                    <th>{{ __('lang.wm_running_balance') }}</th>
                </tr>
                </thead>
                <tbody>
                @foreach($statement as $tx)
                    <tr>
                        <td>{{ $tx->transaction_date->format('Y-m-d') }}</td>
                        <td>
                            @if($tx->is_adjustment)
                                <span class="badge wm-badge-adjustment">⚖️ {{ __('lang.wm_adjustment') }}</span>
                            @elseif($tx->isIn())
                                <span class="badge wm-badge-in">⬆️ {{ __('lang.wm_in') }}</span>
                            @else
                                <span class="badge wm-badge-out">⬇️ {{ __('lang.wm_out') }}</span>
                            @endif
                        </td>
                        <td class="{{ $tx->isIn() ? 'text-success' : 'text-danger' }} fw-semibold">
                            {{ $tx->isIn() ? '+' : '-' }}{{ number_format($tx->amount, 2) }}
                        </td>
                        <td>{{ $tx->notes ?: '—' }}</td>
                        <td class="wm-running-balance">{{ number_format($tx->running_balance, 2) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

<div class="mt-4">
    <form method="POST" action="{{ route('admin.wallets.destroy', $wallet->id) }}" onsubmit="return confirm(@json(__('lang.wm_confirm_delete')))">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-outline-danger btn-sm">
            <i class="fa-solid fa-trash"></i> {{ __('lang.wm_delete') }}
        </button>
    </form>
</div>
@endsection
