<div id="wm-balance-card" class="wm-balance-card mb-4" style="{{ empty($selectedWalletId) ? 'display:none;' : '' }}">
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h5 class="mb-1" id="wm-card-title">{{ $walletTitle ?? '' }}</h5>
            <span class="badge rounded-pill wm-type-badge-{{ $walletType ?? 'bank' }}" id="wm-card-type">{{ $walletTypeLabel ?? '' }}</span>
        </div>
        <i class="fa-solid fa-wallet fa-2x text-secondary opacity-50"></i>
    </div>
    <div class="row g-3">
        <div class="col-md-4">
            <small class="text-muted d-block">{{ __('lang.wm_current_balance') }}</small>
            <span class="wm-balance-display" id="wm-card-balance">{{ number_format($balance ?? 0, 2) }}</span>
        </div>
        <div class="col-md-4">
            <small class="text-muted d-block">{{ __('lang.wm_total_in') }}</small>
            <span class="text-success fw-semibold" id="wm-card-in">{{ number_format($totalIn ?? 0, 2) }}</span>
        </div>
        <div class="col-md-4">
            <small class="text-muted d-block">{{ __('lang.wm_total_out') }}</small>
            <span class="text-danger fw-semibold" id="wm-card-out">{{ number_format($totalOut ?? 0, 2) }}</span>
        </div>
    </div>
    <div class="mt-3" id="wm-card-last-wrap">
        <small class="text-muted">{{ __('lang.wm_last_transaction') }}: <span id="wm-card-last">{{ $lastTransaction ?? '—' }}</span></small>
    </div>
</div>
