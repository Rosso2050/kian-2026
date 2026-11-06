@extends('layouts.system.master')
@section('title', __('lang.binary_extra_checks_report'))

@section('content')
    <div class="row page-titles">
        <div class="col-md-8 align-self-center">
            <h4 class="text-themecolor">{{ __('lang.binary_extra_checks_report') }}</h4>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            @include('layouts.system.alert')

            <form method="GET" action="{{ route('admin.reports.commission.binary_extra') }}" class="mb-3">
                <div class="row">
                    <div class="col-md-3">
                        <label>{{ __('lang.date_from') }}</label>
                        <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}">
                    </div>
                    <div class="col-md-3">
                        <label>{{ __('lang.date_to') }}</label>
                        <input type="date" name="date_to" class="form-control" value="{{ $dateTo }}">
                    </div>
                    <div class="col-md-3">
                        <label>{{ __('lang.ref_id') }}</label>
                        <input type="text" name="ref_id" class="form-control" value="{{ $refId }}" placeholder="{{ __('lang.ref_id') }}">
                    </div>
                    <div class="col-md-3" style="padding-top: 25px;">
                        <button type="submit" class="btn btn-primary">{{ __('lang.filter') }}</button>
                        <button type="submit" name="export" value="csv" class="btn btn-success">{{ __('lang.export') }}</button>
                    </div>
                </div>
            </form>

            <p class="text-muted">{{ __('lang.binary_extra_checks_help') }}</p>

            @if($refId)
            <div class="alert alert-warning">
                <strong>{{ __('lang.ref_id') }}:</strong> {{ $refId }}
                |
                <strong>{{ __('lang.date_from') }}:</strong> {{ $dateFrom }}
                |
                <strong>{{ __('lang.date_to') }}:</strong> {{ $dateTo }}
                <br>
                <strong>{{ __('lang.binary_paid_checks') }}:</strong>
                {{ number_format($totals['paid_checks'] ?? 0) }}
                ({{ number_format($totals['paid_amount'] ?? 0, 2) }})
                |
                <strong>{{ __('lang.binary_extra_checks_total') }}:</strong>
                {{ number_format($totals['extra_checks']) }}
                |
                <strong>{{ __('lang.binary_extra_amount_total') }}:</strong>
                {{ number_format($totals['extra_amount'], 2) }}
            </div>
            @else
            <div class="alert alert-info">{{ __('lang.binary_extra_need_user') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped text-nowrap" id="example">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('lang.ref_id') }}</th>
                        <th>{{ __('lang.fullname') }}</th>
                        <th>{{ __('lang.week') }}</th>
                        <th>{{ __('lang.node_name') }}</th>
                        <th>{{ __('lang.binary_left_sales_bv') }}</th>
                        <th>{{ __('lang.binary_right_sales_bv') }}</th>
                        <th>{{ __('lang.binary_paid_checks') }}</th>
                        <th>{{ __('lang.binary_allowed_checks') }}</th>
                        <th>{{ __('lang.binary_extra_checks') }}</th>
                        <th>{{ __('lang.binary_extra_amount') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($rows as $index => $row)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $row['ref_id'] }}</td>
                            <td>{{ $row['fullname'] }}</td>
                            <td>{{ $row['week_name'] }}</td>
                            <td>{{ $row['node_name'] }}</td>
                            <td>{{ number_format($row['week_left_bv'], 2) }}</td>
                            <td>{{ number_format($row['week_right_bv'], 2) }}</td>
                            <td>{{ $row['paid_checks'] }}</td>
                            <td>{{ $row['allowed_checks'] }}</td>
                            <td class="text-danger font-weight-bold">{{ $row['extra_checks'] }}</td>
                            <td>{{ number_format($row['extra_amount'], 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center">{{ __('lang.no_data') }}</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    @include('layouts.system.modals.partials.dt_script')
@endsection
