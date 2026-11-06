@extends('layouts.system.wallet_management')

@section('content')
<div class="mb-4">
    <h2 class="wm-page-title">{{ __('lang.wm_report') }}</h2>
    <p class="wm-subtitle">{{ __('lang.wm_report_subtitle') }}</p>
</div>

<div class="card wm-card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.wallets.report') }}" class="row g-3 align-items-end">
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

<div class="wm-report-total mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <small class="opacity-75">{{ __('lang.wm_grand_total') }}</small>
            <div class="wm-balance-display">{{ number_format($grandTotal, 2) }}</div>
        </div>
        <div class="text-end opacity-75">
            {{ $wallets->count() }} {{ __('lang.wm_wallets') }}
        </div>
    </div>
</div>

@if($wallets->isEmpty())
    <div class="wm-empty-state">
        <i class="fa-solid fa-chart-pie"></i>
        <p>{{ __('lang.wm_no_wallets') }}</p>
    </div>
@else
    <div class="row g-3">
        @foreach($wallets as $wallet)
            <div class="col-md-6 col-xl-4">
                <div class="card wm-card wm-wallet-card wm-type-{{ $wallet->type }}">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <h5 class="card-title mb-0">{{ $wallet->title }}</h5>
                            <span class="badge rounded-pill wm-type-badge-{{ $wallet->type }}">{{ $wallet->type_label }}</span>
                        </div>
                        <div class="wm-balance-display mb-2">{{ number_format($wallet->balance, 2) }}</div>
                        <div class="d-flex justify-content-between text-muted small mb-2">
                            <span>{{ __('lang.wm_in') }}: <strong class="text-success">{{ number_format($wallet->total_in, 2) }}</strong></span>
                            <span>{{ __('lang.wm_out') }}: <strong class="text-danger">{{ number_format($wallet->total_out, 2) }}</strong></span>
                        </div>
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
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.wallets.show', $wallet->id) }}" class="btn btn-sm btn-outline-primary wm-action-btn flex-grow-1">
                                <i class="fa-solid fa-eye"></i> {{ __('lang.wm_view') }}
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-warning wm-action-btn flex-grow-1 wm-reconcile-btn"
                                    data-wallet-id="{{ $wallet->id }}"
                                    data-wallet-title="{{ $wallet->title }}"
                                    data-system-balance="{{ $wallet->balance }}">
                                <i class="fa-solid fa-scale-balanced"></i> {{ __('lang.wm_reconcile') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif

<div class="modal fade" id="wmReconcileModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="wm-reconcile-form" action="">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('lang.wm_reconcile') }} — <span id="wm-modal-wallet-title"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">{{ __('lang.wm_system_balance') }}</label>
                        <input type="text" class="form-control" id="wm-system-balance" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('lang.wm_actual_balance') }} *</label>
                        <input type="number" name="actual_balance" id="wm-actual-balance" step="0.01" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('lang.wm_difference') }}</label>
                        <input type="text" class="form-control fw-bold" id="wm-difference" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('lang.wm_notes') }}</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="{{ __('lang.wm_reconcile_default_note') }}"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('lang.wm_cancel') }}</button>
                    <button type="submit" class="btn btn-warning">{{ __('lang.wm_reconcile_submit') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var reconcileUrlTemplate = @json(route('admin.wallets.reconcile', ['id' => '__ID__']));
    var modal = new bootstrap.Modal(document.getElementById('wmReconcileModal'));
    var systemBalance = 0;

    $('.wm-reconcile-btn').on('click', function () {
        var walletId = $(this).data('wallet-id');
        systemBalance = parseFloat($(this).data('system-balance')) || 0;
        $('#wm-modal-wallet-title').text($(this).data('wallet-title'));
        $('#wm-system-balance').val(systemBalance.toFixed(2));
        $('#wm-actual-balance').val('');
        $('#wm-difference').val('');
        $('#wm-reconcile-form').attr('action', reconcileUrlTemplate.replace('__ID__', walletId));
        modal.show();
    });

    $('#wm-actual-balance').on('input', function () {
        var actual = parseFloat($(this).val()) || 0;
        var diff = actual - systemBalance;
        var $diff = $('#wm-difference');
        $diff.val(diff.toFixed(2));
        $diff.removeClass('text-success text-danger text-muted');
        if (diff > 0) {
            $diff.addClass('text-success');
        } else if (diff < 0) {
            $diff.addClass('text-danger');
        } else {
            $diff.addClass('text-muted');
        }
    });
})();
</script>
@endpush
