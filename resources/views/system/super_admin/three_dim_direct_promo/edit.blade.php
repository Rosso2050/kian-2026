@extends('layouts.system.master')
@section('title', $title)

@section('content')
    <section class="content">
        @include('layouts.system.alert')
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ $title }}</h3>
            </div>
            <div class="card-body">
                <form method="post" action="{{ route('admin.three_dim_direct_promo.update') }}">
                    @csrf

                    <div class="row form-group">
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <label><strong>@lang('lang.three_dim_bonus_level_1')</strong></label>
                            <input type="number" step="0.01" min="0" max="100" name="bonus_level_1_percent"
                                   value="{{ old('bonus_level_1_percent', $promo->bonus_level_1_percent) }}"
                                   class="form-control @error('bonus_level_1_percent') is-invalid @enderror" required>
                            @error('bonus_level_1_percent')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <label><strong>@lang('lang.three_dim_bonus_level_2')</strong></label>
                            <input type="number" step="0.01" min="0" max="100" name="bonus_level_2_percent"
                                   value="{{ old('bonus_level_2_percent', $promo->bonus_level_2_percent) }}"
                                   class="form-control @error('bonus_level_2_percent') is-invalid @enderror" required>
                            @error('bonus_level_2_percent')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <label><strong>@lang('lang.three_dim_bonus_level_3')</strong></label>
                            <input type="number" step="0.01" min="0" max="100" name="bonus_level_3_percent"
                                   value="{{ old('bonus_level_3_percent', $promo->bonus_level_3_percent) }}"
                                   class="form-control @error('bonus_level_3_percent') is-invalid @enderror" required>
                            @error('bonus_level_3_percent')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row form-group">
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <label><strong>@lang('lang.three_dim_start_date')</strong></label>
                            <input type="date" name="start_date"
                                   value="{{ old('start_date', optional($promo->start_date)->format('Y-m-d')) }}"
                                   class="form-control @error('start_date') is-invalid @enderror" required>
                            @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <label><strong>@lang('lang.three_dim_end_date')</strong></label>
                            <input type="date" name="end_date"
                                   value="{{ old('end_date', optional($promo->end_date)->format('Y-m-d')) }}"
                                   class="form-control @error('end_date') is-invalid @enderror" required>
                            @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <label><strong>@lang('lang.status')</strong></label>
                            <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                                <option value="1" {{ (string) old('status', (int) $promo->status) === '1' ? 'selected' : '' }}>ON</option>
                                <option value="0" {{ (string) old('status', (int) $promo->status) === '0' ? 'selected' : '' }}>OFF</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row form-group">
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <label><strong>@lang('lang.three_dim_grant_immediately')</strong></label>
                            <select name="grant_immediately" class="form-control" required>
                                <option value="1" {{ (string) old('grant_immediately', (int) $promo->grant_immediately) === '1' ? 'selected' : '' }}>ON</option>
                                <option value="0" {{ (string) old('grant_immediately', (int) $promo->grant_immediately) === '0' ? 'selected' : '' }}>OFF</option>
                            </select>
                            <small class="text-muted">@lang('lang.three_dim_grant_immediately_help')</small>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <label><strong>@lang('lang.three_dim_bonus_calculation_type')</strong></label>
                            <div class="mt-2">
                                <label class="mr-3">
                                    <input type="radio" name="bonus_calculation_type" value="direct_commission"
                                        {{ old('bonus_calculation_type', $promo->bonus_calculation_type) === 'direct_commission' ? 'checked' : '' }}>
                                    @lang('lang.three_dim_calc_direct_commission')
                                </label>
                                <label>
                                    <input type="radio" name="bonus_calculation_type" value="package_price"
                                        {{ old('bonus_calculation_type', $promo->bonus_calculation_type) === 'package_price' ? 'checked' : '' }}>
                                    @lang('lang.three_dim_calc_package_price')
                                </label>
                            </div>
                            @error('bonus_calculation_type')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div>
                        <button type="submit" class="btn btn-primary">@lang('lang.update')</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title">@lang('lang.three_dim_promo_logs')</h3>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>@lang('lang.order')</th>
                        <th>@lang('lang.buyer')</th>
                        <th>@lang('lang.receiver')</th>
                        <th>@lang('lang.level')</th>
                        <th>%</th>
                        <th>@lang('lang.three_dim_calc_base')</th>
                        <th>@lang('lang.amount')</th>
                        <th>@lang('lang.three_dim_wallet_type')</th>
                        <th>@lang('lang.datetime')</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->id }}</td>
                            <td>{{ $log->order_id }}</td>
                            <td>{{ optional($log->buyer)->ref_id }} — {{ optional($log->buyer)->fullname }}</td>
                            <td>{{ optional($log->receiver)->ref_id }} — {{ optional($log->receiver)->fullname }}</td>
                            <td>L{{ $log->bonus_level }}</td>
                            <td>{{ $log->bonus_percent }}</td>
                            <td>{{ number_format($log->calculation_base, 2) }} ({{ $log->calculation_type }})</td>
                            <td>{{ number_format($log->bonus_amount, 2) }}</td>
                            <td>{{ $log->wallet_type }}</td>
                            <td>{{ optional($log->executed_at)->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">@lang('lang.no_data')</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
