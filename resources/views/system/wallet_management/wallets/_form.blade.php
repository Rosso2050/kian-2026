<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">{{ __('lang.wm_title') }} *</label>
        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $wallet->title ?? '') }}" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('lang.wm_type') }} *</label>
        <select name="type" class="form-select @error('type') is-invalid @enderror" required>
            @foreach(\App\Entities\Wallet::types() as $type)
                <option value="{{ $type }}" {{ old('type', $wallet->type ?? '') === $type ? 'selected' : '' }}>{{ __('lang.wm_type_' . $type) }}</option>
            @endforeach
        </select>
        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('lang.wm_account_number') }}</label>
        <input type="text" name="account_number" class="form-control @error('account_number') is-invalid @enderror" value="{{ old('account_number', $wallet->account_number ?? '') }}">
        @error('account_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    @if(!isset($wallet))
    <div class="col-md-6">
        <label class="form-label">{{ __('lang.wm_status') }}</label>
        <select name="current_status" class="form-select">
            @foreach(\App\Entities\Wallet::statuses() as $status)
                <option value="{{ $status }}" {{ old('current_status', \App\Entities\Wallet::STATUS_ACTIVE) === $status ? 'selected' : '' }}>{{ __('lang.wm_status_' . $status) }}</option>
            @endforeach
        </select>
    </div>
    @endif
    <div class="col-12">
        <label class="form-label">{{ __('lang.wm_notes') }}</label>
        <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3">{{ old('notes', $wallet->notes ?? '') }}</textarea>
        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
