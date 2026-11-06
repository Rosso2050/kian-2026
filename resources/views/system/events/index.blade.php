@extends('layouts.system.master')
@section('title', 'Events')

@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Events</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <a href="{{ route('admin.events.create') }}" class="btn btn-success text-white">
                <i class="fa fa-plus-square"></i> @lang('lang.Add_New')
            </a>
            <a href="{{ route('admin.events.registrations') }}" class="btn btn-info text-white">
                <i class="fa fa-list"></i> @lang('lang.subscribers')
            </a>
            <a href="{{ route('admin.events.reports.tshirt') }}" class="btn btn-warning text-white">
                <i class="fa fa-shirt"></i> @lang('lang.tshirt_report')
            </a>
            <a href="{{ route('admin.events.reports.late_payments') }}" class="btn btn-danger text-white">
                <i class="fa fa-clock-o"></i> @lang('lang.late_payments_report')
            </a>
        </div>
    </div>

    <div class="card">
        @include('layouts.system.alert')
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                    <tr>
                        <th>@lang('lang.ID')</th>
                        <th>@lang('lang.Name')</th>
                        <th>@lang('lang.Dates')</th>
                        <th>@lang('lang.Registrations')</th>
                        <th>@lang('lang.Real Income')</th>
                        <th>@lang('lang.Credit Remaining')</th>
                        <th>@lang('lang.total')</th>
                        <th>@lang('lang.Actions')</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($events as $event)
                        <tr>
                            <td>{{ $event->id }}</td>
                            <td>
                                <strong>
                                    {{ $event->name_en }}
                                    <br>
                                    {{ $event->name_ar }}
                                </strong>
                            </td>
                            <td>
                                {{ $event->start_date->format('Y-m-d') }} <br>
                                to {{ $event->end_date->format('Y-m-d') }}
                            </td>
                            <td>
                                {{ $event->registrations->count() }}
                            </td>
                            <td>
                                {{ $event->registrations->sum('paid_amount') }}
                            </td>
                            <td>
                                {{ $event->registrations->sum('remaining_amount') }}
                            </td>
                            <td>
                                {{ $event->registrations->sum('paid_amount')+$event->registrations->sum('remaining_amount') }}
                            </td>
                            <td>
                                <a href="{{ route('admin.events.edit', $event->id) }}"
                                   class="btn btn-sm btn-primary">@lang('lang.edit')</a>
                                <a href="{{ route('admin.events.registrations', ['event_id' => $event->id]) }}"
                                   class="btn btn-sm btn-info">
                                    <i class="fa fa-users"></i> @lang('lang.subscribers')
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
