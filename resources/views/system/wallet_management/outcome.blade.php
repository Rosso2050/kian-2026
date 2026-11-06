@extends('layouts.system.wallet_management')

@section('content')
<div class="mb-4">
    <h2 class="wm-page-title">{{ __('lang.wm_outcome') }}</h2>
    <p class="wm-subtitle">{{ __('lang.wm_outcome_subtitle') }}</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div id="wm-balance-card-container">
            @include('system.wallet_management.partials.wallet_balance_card')
        </div>

        <div class="card wm-card wm-form-card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.wallets.outcome.store') }}" id="wm-outcome-form">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">{{ __('lang.wm_select_wallet') }} *</label>
                            <select name="wallet_id" id="wm-wallet-select" class="form-select @error('wallet_id') is-invalid @enderror" required>
                                <option value="">{{ __('lang.wm_select_wallet_placeholder') }}</option>
                                @foreach($wallets as $wallet)
                                    <option value="{{ $wallet->id }}" {{ (string) old('wallet_id', $selectedWalletId) === (string) $wallet->id ? 'selected' : '' }}>{{ $wallet->title }} ({{ $wallet->type_label }})</option>
                                @endforeach
                            </select>
                            @error('wallet_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('lang.wm_amount') }} *</label>
                            <input type="number" name="amount" id="wm-amount" step="0.01" min="0.01" class="form-control @error('amount') is-invalid @enderror" value="{{ session('wm_clear_amount') ? '' : old('amount') }}" required>
                            @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('lang.wm_date') }} *</label>
                            <input type="date" name="transaction_date" class="form-control @error('transaction_date') is-invalid @enderror" value="{{ old('transaction_date', date('Y-m-d')) }}" required>
                            @error('transaction_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ __('lang.wm_notes') }}</label>
                            <textarea name="notes" id="wm-notes" class="form-control @error('notes') is-invalid @enderror" rows="2">{{ session('wm_clear_amount') ? '' : old('notes') }}</textarea>
                            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-danger">
                            <i class="fa-solid fa-arrow-up me-1"></i>{{ __('lang.wm_record_outcome') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var summaryUrlTemplate = @json(route('admin.wallets.api.summary', ['id' => '__ID__']));
    var $select = $('#wm-wallet-select');
    var $card = $('#wm-balance-card');

    function loadSummary(walletId) {
        if (!walletId) {
            $card.hide();
            return;
        }
        var url = summaryUrlTemplate.replace('__ID__', walletId);
        $.getJSON(url, function (data) {
            $('#wm-card-title').text(data.wallet.title);
            $('#wm-card-type').text(data.wallet.type_label).attr('class', 'badge rounded-pill wm-type-badge-' + data.wallet.type);
            $('#wm-card-balance').text(Number(data.balance).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
            $('#wm-card-in').text(Number(data.total_in).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
            $('#wm-card-out').text(Number(data.total_out).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
            $('#wm-card-last').text(data.last_transaction || '—');
            $card.show();
        });
    }

    $select.on('change', function () {
        loadSummary($(this).val());
    });

    @if(session('wm_clear_amount'))
        $('#wm-amount').focus();
    @endif

    @if(old('wallet_id', $selectedWalletId))
        loadSummary(@json(old('wallet_id', $selectedWalletId)));
    @endif

    @if(request('wallet_id'))
        $select.val(@json(request('wallet_id'))).trigger('change');
    @endif
})();
</script>
@endpush
