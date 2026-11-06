@extends('layouts.system.master')
@section('title', $transfer ? __('lang.transfer_edit') : __('lang.transfer_add'))

@section('content')
    <section class="content">
        @include('layouts.system.alert')

        <div class="mb-3">
            <a href="{{ route('admin.transfers.index') }}" class="btn btn-secondary btn-sm">&larr; {{ __('lang.back') }}</a>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">{{ $transfer ? __('lang.transfer_edit') : __('lang.transfer_add') }}</h3>
            </div>
            <div class="card-body">
                <form method="POST"
                      action="{{ $transfer ? route('admin.transfers.update', $transfer->id) : route('admin.transfers.store') }}">
                    @csrf

                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="fromId">{{ __('lang.transfer_from') }} <span class="text-danger">*</span></label>
                            <select name="fromId" id="fromId" class="form-control transfer-user-select" required
                                    data-placeholder="{{ __('lang.transfer_user_placeholder') }}">
                                @php
                                    $selectedFromId = old('fromId', isset($transfer) ? $transfer->fromId : null);
                                    $selectedFromUser = ($selectedFromId !== null && $selectedFromId !== '' && (int)$selectedFromId > 0)
                                        ? \App\Entities\User::find((int)$selectedFromId)
                                        : null;
                                @endphp
                                @if($selectedFromId !== null && $selectedFromId !== '')
                                    @if($selectedFromUser)
                                        <option value="{{ $selectedFromUser->id }}" selected>
                                            {{ $selectedFromUser->ref_id }} — {{ $selectedFromUser->mobile }} — {{ $selectedFromUser->fullname }}
                                        </option>
                                    @elseif((int)$selectedFromId === 0)
                                        <option value="0" selected>0 — System — النظام</option>
                                    @else
                                        <option value="{{ $selectedFromId }}" selected>#{{ $selectedFromId }}</option>
                                    @endif
                                @endif
                            </select>
                            @error('fromId')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group col-md-6">
                            <label for="toId">{{ __('lang.transfer_to') }} <span class="text-danger">*</span></label>
                            <select name="toId" id="toId" class="form-control transfer-user-select" required
                                    data-placeholder="{{ __('lang.transfer_user_placeholder') }}">
                                @php
                                    $selectedToId = old('toId', isset($transfer) ? $transfer->toId : null);
                                    $selectedToUser = ($selectedToId !== null && $selectedToId !== '' && (int)$selectedToId > 0)
                                        ? \App\Entities\User::find((int)$selectedToId)
                                        : null;
                                @endphp
                                @if($selectedToId !== null && $selectedToId !== '')
                                    @if($selectedToUser)
                                        <option value="{{ $selectedToUser->id }}" selected>
                                            {{ $selectedToUser->ref_id }} — {{ $selectedToUser->mobile }} — {{ $selectedToUser->fullname }}
                                        </option>
                                    @elseif((int)$selectedToId === 0)
                                        <option value="0" selected>0 — System — النظام</option>
                                    @else
                                        <option value="{{ $selectedToId }}" selected>#{{ $selectedToId }}</option>
                                    @endif
                                @endif
                            </select>
                            @error('toId')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group col-md-4">
                            <label for="cashAmount">{{ __('lang.amount') }} <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="cashAmount" id="cashAmount" class="form-control"
                                   value="{{ old('cashAmount', $transfer->cashAmount ?? '') }}" required>
                            @error('cashAmount')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group col-md-4">
                            <label for="BvAmount">BV</label>
                            <input type="number" step="0.01" name="BvAmount" id="BvAmount" class="form-control"
                                   value="{{ old('BvAmount', $transfer->BvAmount ?? 0) }}">
                        </div>

                        <div class="form-group col-md-4">
                            <label for="hide">Hide</label>
                            <select name="hide" id="hide" class="form-control">
                                @foreach([0,1,2] as $h)
                                    <option value="{{ $h }}" {{ (string) old('hide', $transfer->hide ?? 0) === (string)$h ? 'selected' : '' }}>{{ $h }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group col-md-12">
                            <label for="affecting">{{ __('lang.affecting') }} / {{ __('lang.description') }}</label>
                            <input type="text" name="affecting" id="affecting" class="form-control" maxlength="255"
                                   value="{{ old('affecting', $transfer->affecting ?? '') }}">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        {{ $transfer ? __('lang.save') : __('lang.transfer_add') }}
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        (function () {
            var searchUrl = @json(route('admin.transfers.search_users'));

            function initUserSelect($el) {
                $el.select2({
                    width: '100%',
                    allowClear: true,
                    placeholder: $el.data('placeholder') || 'IR / Mobile',
                    ajax: {
                        url: searchUrl,
                        dataType: 'json',
                        delay: 250,
                        data: function (params) {
                            return {q: params.term || ''};
                        },
                        processResults: function (data) {
                            return {results: data.results || []};
                        },
                        cache: true
                    },
                    minimumInputLength: 1
                });
            }

            initUserSelect($('#fromId'));
            initUserSelect($('#toId'));
        })();
    </script>
@endsection
