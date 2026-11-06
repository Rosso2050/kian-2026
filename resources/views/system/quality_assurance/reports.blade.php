@extends('layouts.system.master')
@section('title', __('lang.qa_reports'))

@section('content')
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">{{ __('lang.qa_reports') }}</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <a href="{{ route('admin.qa.index') }}" class="btn btn-secondary">{{ __('lang.back') }}</a>
        </div>
    </div>

    <div class="card">
        @include('layouts.system.alert')
        <div class="card-body">
            <form method="GET" class="mb-3">
                <div class="row">
                    <div class="col-md-4">
                        <label>{{ __('lang.qa_search') }}</label>
                        <input type="text" name="search" class="form-control" value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <label>{{ __('lang.qa_customer_score') }} - {{ __('lang.date_from') }}</label>
                        <input type="number" step="0.01" name="score_from" class="form-control" value="{{ request('score_from') }}">
                    </div>
                    <div class="col-md-3">
                        <label>{{ __('lang.qa_customer_score') }} - {{ __('lang.date_to') }}</label>
                        <input type="number" step="0.01" name="score_to" class="form-control" value="{{ request('score_to') }}">
                    </div>
                    <div class="col-md-2 align-self-end">
                        <button class="btn btn-success btn-block">{{ __('lang.qa_search') }}</button>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('lang.qa_full_name') }}</th>
                        <th>{{ __('lang.qa_ref_id') }}</th>
                        <th>{{ __('lang.qa_mobile') }}</th>
                        <th>{{ __('lang.qa_customers_count') }}</th>
                        <th>{{ __('lang.qa_sponsor_score') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td>{{ $row->sponsor_user_id }}</td>
                            <td>{{ $row->fullname }}</td>
                            <td>{{ $row->ref_id }}</td>
                            <td>{{ $row->mobile }}</td>
                            <td>{{ $row->customers_count }}</td>
                            <td>{{ number_format((float)$row->sponsor_quality_score, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">{{ __('lang.no_data') }}</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            {{ $rows->links() }}
        </div>
    </div>
@endsection
