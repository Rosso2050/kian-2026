@extends('layouts.system.master')
@section('title', __('lang.late_payments_report'))

@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@lang('lang.late_payments_report')</h4>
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
                                <th>@lang('lang.user')</th>
                                <th>@lang('lang.rate')</th>
                                <th>@lang('lang.paid_amount')</th>
                                <th>@lang('lang.remaining_amount')</th>
                                <th>@lang('lang.deadline')</th>
                                <th>@lang('lang.actions')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latePayments as $reg)
                                <tr>
                                    <td>{{ $reg->user->fullname ?? 'N/A' }} <br> <small>{{ $reg->user->ref_id ?? '' }}</small></td>
                                    <td>{{ $reg->rate->name_en ?? 'N/A' }}</td>
                                    <td>{{ $reg->paid_amount }}</td>
                                    <td>{{ $reg->remaining_amount }}</td>
                                    <td class="text-danger">{{ $reg->rate->remaining_deadline ? $reg->rate->remaining_deadline->format('Y-m-d H:i') : 'N/A' }}</td>
                                    <td>
                                        <a href="{{ route('admin.events.registrations.payments', $reg->id) }}" class="btn btn-xs btn-info">@lang('lang.view_payments')</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">@lang('lang.no_late_payments')</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info mt-3">@lang('lang.select_event_msg')</div>
            @endif
        </div>
    </div>
@endsection
