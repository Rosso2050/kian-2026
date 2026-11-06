@extends('layouts.system.master')
@section('title', __('lang.quality_assurance'))

@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">{{ __('lang.quality_assurance') }}</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            @can('ضمان الجودة')
                <a href="{{ route('admin.qa.settings.index') }}" class="btn btn-info">
                    {{ __('lang.qa_settings') }}
                </a>
                <a href="{{ route('admin.qa.reports') }}" class="btn btn-dark">
                    {{ __('lang.qa_reports') }}
                </a>
            @endcan
        </div>
    </div>

    <div class="card">
        @include('layouts.system.alert')

        <div class="card-body">
            <style>
                .qa-status-tabs {
                    display: flex;
                    gap: 12px;
                    flex-wrap: wrap;
                    margin-bottom: 20px;
                }
                .qa-status-tab {
                    padding: 10px 16px;
                    border-radius: 999px;
                    font-weight: 800;
                    text-decoration: none !important;
                    color: #0f172a;
                    background: #f1f5f9;
                    border: 1px solid rgba(15, 23, 42, 0.08);
                }
                .qa-status-tab.is-active {
                    color: #fff;
                    background: linear-gradient(135deg, #0ea5e9, #6366f1);
                    box-shadow: 0 8px 24px rgba(99, 102, 241, 0.25);
                }
                .qa-filter-card {
                    border: 1px solid rgba(15, 23, 42, 0.08);
                    border-radius: 14px;
                    background: #f8fafc;
                    margin-bottom: 20px;
                }
                .qa-badge {
                    display: inline-block;
                    padding: 6px 10px;
                    border-radius: 999px;
                    font-size: 12px;
                    font-weight: 800;
                }
                .qa-badge--score {
                    background: rgba(14, 165, 233, 0.12);
                    color: #075985;
                }
                .qa-badge--status {
                    background: rgba(245, 158, 11, 0.14);
                    color: #92400e;
                }
            </style>

            <div class="qa-status-tabs">
                @foreach($statuses as $statusKey => $statusLabel)
                    <a href="{{ route('admin.qa.status', ['status' => $statusKey]) }}"
                       class="qa-status-tab {{ $status === $statusKey ? 'is-active' : '' }}">
                        {{ $statusLabel }}
                    </a>
                @endforeach
            </div>

            <div class="card qa-filter-card">
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.qa.status', ['status' => $status]) }}">
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <label>{{ __('lang.qa_full_name') }}</label>
                                <input type="text" name="fullname" class="form-control" value="{{ request('fullname') }}">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label>{{ __('lang.qa_ref_id') }}</label>
                                <input type="text" name="ref_id" class="form-control" value="{{ request('ref_id') }}">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label>{{ __('lang.qa_mobile') }}</label>
                                <input type="text" name="mobile" class="form-control" value="{{ request('mobile') }}">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label>{{ __('lang.qa_sponsor') }}</label>
                                <input type="text" name="sponsor" class="form-control" value="{{ request('sponsor') }}">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label>{{ __('lang.qa_purchase_date') }} - {{ __('lang.date_from') }}</label>
                                <input type="date" name="purchase_date_from" class="form-control" value="{{ request('purchase_date_from') }}">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label>{{ __('lang.qa_purchase_date') }} - {{ __('lang.date_to') }}</label>
                                <input type="date" name="purchase_date_to" class="form-control" value="{{ request('purchase_date_to') }}">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label>{{ __('lang.qa_customer_score') }} - {{ __('lang.date_from') }}</label>
                                <input type="number" step="0.01" name="score_from" class="form-control" value="{{ request('score_from') }}">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label>{{ __('lang.qa_customer_score') }} - {{ __('lang.date_to') }}</label>
                                <input type="number" step="0.01" name="score_to" class="form-control" value="{{ request('score_to') }}">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label>{{ __('lang.qa_created_date') }} - {{ __('lang.date_from') }}</label>
                                <input type="date" name="created_date_from" class="form-control" value="{{ request('created_date_from') }}">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label>{{ __('lang.qa_created_date') }} - {{ __('lang.date_to') }}</label>
                                <input type="date" name="created_date_to" class="form-control" value="{{ request('created_date_to') }}">
                            </div>
                            <div class="col-md-3 mb-2 align-self-end">
                                <button type="submit" class="btn btn-success btn-block">{{ __('lang.qa_search') }}</button>
                            </div>
                            <div class="col-md-3 mb-2 align-self-end">
                                <a href="{{ route('admin.qa.status', ['status' => $status]) }}" class="btn btn-secondary btn-block">{{ __('lang.reset') }}</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('lang.qa_full_name') }}</th>
                        <th>{{ __('lang.qa_ref_id') }}</th>
                        <th>{{ __('lang.qa_mobile') }}</th>
                        <th>{{ __('lang.qa_purchase_date') }}</th>
                        <th>{{ __('lang.qa_sponsor') }}</th>
                        <th>{{ __('lang.qa_status') }}</th>
                        <th>{{ __('lang.qa_customer_score') }}</th>
                        <th>{{ __('lang.actions') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($customers as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->fullname }}</td>
                            <td>{{ $item->ref_id }}</td>
                            <td>{{ $item->mobile }}</td>
                            <td>{{ $item->purchase_date ? \Carbon\Carbon::parse($item->purchase_date)->format('Y-m-d') : '-' }}</td>
                            <td>{{ $item->sponsor_name ? $item->sponsor_name . ' [' . $item->sponsor_ref_id . ']' : '-' }}</td>
                            <td><span class="qa-badge qa-badge--status">{{ $statuses[$item->qa_status] ?? $item->qa_status }}</span></td>
                            <td><span class="qa-badge qa-badge--score">{{ number_format((float)($item->client_score_value ?? 0), 2) }}</span></td>
                            <td>
                                <a href="{{ route('admin.qa.show', ['userId' => $item->id]) }}" class="btn btn-sm btn-primary">
                                    {{ __('lang.qa_open') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">{{ __('lang.no_data') }}</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $customers->links() }}
            </div>
        </div>
    </div>
@endsection
