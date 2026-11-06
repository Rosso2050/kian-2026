@extends('layouts.system.master')
@section('title', __('lang.tshirt_report'))

@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@lang('lang.tshirt_report')</h4>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="" method="GET">
                <div class="row">
                    <div class="col-md-4">
                        <select name="event_id" class="form-control" onchange="this.form.submit()">
                            <option value="">@lang('lang.select_event')</option>
                            @foreach($events as $ev)
                                <option value="{{ $ev->id }}" {{ request('event_id') == $ev->id ? 'selected' : '' }}>{{ $ev->name_en }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </form>

            @if(request('event_id'))
                <div class="table-responsive mt-3">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>@lang('lang.size')</th>
                                <th>@lang('lang.count')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($report as $row)
                                <tr>
                                    <td>{{ $row->tshirt_size }}</td>
                                    <td>{{ $row->count }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>@lang('lang.total')</th>
                                <th>{{ $report->sum('count') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @else
                <div class="alert alert-info mt-3">@lang('lang.select_event_msg')</div>
            @endif
        </div>
    </div>
@endsection
