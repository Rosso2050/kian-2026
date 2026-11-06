@extends('layouts.system.wallet_management')

@section('content')
<div class="mb-4">
    <h2 class="wm-page-title">{{ __('lang.wm_wallet_edit') }}</h2>
</div>

<div class="card wm-card wm-form-card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.wallets.update', $wallet->id) }}">
            @csrf
            @method('PUT')
            @include('system.wallet_management.wallets._form', ['wallet' => $wallet])
            <div class="mt-4">
                <button type="submit" class="btn btn-wm-primary">
                    <i class="fa-solid fa-save me-1"></i>{{ __('lang.wm_save') }}
                </button>
                <a href="{{ route('admin.wallets.list') }}" class="btn btn-outline-secondary ms-2">{{ __('lang.wm_cancel') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection
