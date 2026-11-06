@extends('layouts.system.master')
@section('title', __('lang.reports').' | '.__('lang.holding_balances'))

@section('styles')
    <style>
        .dataTables_paginate, .dataTables_info, .dataTables_length, .dataTables_filter {
            display: block !important;
        }
    </style>
@endsection

@section('content')
    @include('layouts.system.alert')
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h3 class="text-themecolor">{{ __('lang.holding_balances') }} ({{ $total ?? 0 }} {{ __('lang.egp') }})</h3>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="get" class="mb-3">
                <div class="row">
                    <div class="col-md-3">
                        <label>@lang('lang.ir')</label>
                        <input type="text" name="ref_id" class="form-control" value="{{ $refId ?? '' }}">
                    </div>
                    <div class="col-md-3">
                        <label>@lang('lang.date_from')</label>
                        <input type="date" name="date_from" class="form-control" value="{{ $dateFrom ?? '' }}">
                    </div>
                    <div class="col-md-3">
                        <label>@lang('lang.date_to')</label>
                        <input type="date" name="date_to" class="form-control" value="{{ $dateTo ?? '' }}">
                    </div>
                    @if(!empty($dueDate))
                        <input type="hidden" name="due_date" value="{{ $dueDate }}">
                    @endif
                    <div class="col-md-3" style="padding-top: 30px;">
                        <button class="btn btn-primary">@lang('lang.filter')</button>
                        @if(!empty($dueDate))
                            <a class="btn btn-secondary" href="{{ route('admin.reports.holding_balances', request()->except('due_date','page')) }}">@lang('lang.back')</a>
                        @endif
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                @if(empty($dueDate))
                    <table class="table table-striped table-bordered" id="example">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>@lang('lang.release_date')</th>
                            <th>@lang('lang.users')</th>
                            <th>@lang('lang.transactions')</th>
                            <th>@lang('lang.amount')</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach(($groups ?? []) as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <a href="{{ route('admin.reports.holding_balances', array_merge(request()->query(), ['due_date' => $row->due_date])) }}">
                                        {{ $row->due_date }}
                                    </a>
                                </td>
                                <td>{{ $row->users_count }}</td>
                                <td>{{ $row->tx_count }}</td>
                                <td>{{ $row->total_amount }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @else
                    <table class="table table-striped table-bordered" id="example">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>@lang('lang.ir')</th>
                            <th>@lang('lang.fullname')</th>
                            <th>@lang('lang.mobile')</th>
                            <th>@lang('lang.amount')</th>
                            <th>@lang('lang.release_date')</th>
                            <th>@lang('lang.datetime')</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($data as $row)
                            <tr>
                                <td>{{ ($data->firstItem() ?? 0) + $loop->index }}</td>
                                <td>
                                    @if(!empty($row->user_ref_id))
                                        <a target="_blank" href="{{ route('users_admin.show', $row->user_ref_id) }}">{{ $row->user_ref_id }}</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $row->user_fullname ?? '-' }}</td>
                                <td>{{ $row->user_mobile ?? '-' }}</td>
                                <td>{{ $row->cashAmount }}</td>
                                <td>{{ $row->affecting }}</td>
                                <td>{{ $row->timestamp }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            @if(!empty($dueDate))
                {{ $data->links() }}
            @endif
        </div>
    </div>
@endsection

@section('scripts')
    @include('layouts.system.modals.partials.dt_script')
    <script>
        $(document).ready(function () {
            $('#example').dataTable({
                sort: true,
                dom: 'Bfrtip',
                "pageLength": 100,
                "bSort": false,
            });
        });
    </script>
@endsection
