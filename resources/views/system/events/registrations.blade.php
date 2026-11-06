@extends('layouts.system.master')
@section('title', __('lang.event_registrations'))

@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@lang('lang.event_registrations')</h4>
        </div>
    </div>
    
    <div class="card">
        @include('layouts.system.alert')
        <div class="card-body">
            <form action="" method="GET">
                <div class="row">
                    <div class="col-md-4">
                        <select name="event_id" class="form-control">
                            <option value="">@lang('lang.all_events')</option>
                            @foreach($events as $ev)
                                <option value="{{ $ev->id }}" {{ request('event_id') == $ev->id ? 'selected' : '' }}>{{ $ev->name_en }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select name="status" class="form-control">
                            <option value="">@lang('lang.all_statuses')</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>@lang('lang.pending')</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>@lang('lang.approved')</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>@lang('lang.rejected')</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary">@lang('lang.filter')</button>
                    </div>
                </div>
            </form>
            
            <div class="table-responsive mt-3">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>@lang('lang.id')</th>
                            <th>@lang('lang.user')</th>
                            <th>@lang('lang.event')</th>
                            <th>@lang('lang.rate')</th>
                            <th>@lang('lang.type')</th>
                            <th>@lang('lang.status')</th>
                            <th>@lang('lang.payment')</th>
                            <th>@lang('lang.tshirt')</th>
                            <th>@lang('lang.actions')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($registrations as $reg)
                            <tr>
                                <td>{{ $reg->id }}</td>
                                <td>{{ $reg->user->fullname ?? 'N/A' }} <br> <small>{{ $reg->user->ref_id ?? '' }}</small></td>
                                <td>{{ $reg->event->name_en }}</td>
                                <td>{{ $reg->rate->name_en ?? 'N/A' }} <br> {{ $reg->rate->price ?? 0 }}</td>
                                <td>
                                    @if($reg->is_installment)
                                        <span class="badge badge-warning">@lang('lang.installment')</span>
                                    @else
                                        <span class="badge badge-success">@lang('lang.full_payment')</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-{{ $reg->status == 'approved' ? 'success' : ($reg->status == 'rejected' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($reg->status) }}
                                    </span>
                                </td>
                                <td>
                                    @lang('lang.paid'): {{ $reg->paid_amount }} <br>
                                    @lang('lang.remaining'): {{ $reg->remaining_amount }} <br>
                                    <a href="{{ route('admin.events.registrations.payments', $reg->id) }}" class="btn btn-xs btn-info">@lang('lang.view_payments')</a>
                                </td>
                                <td>{{ $reg->tshirt_size ?? '-' }}</td>
                                <td>
                                    @if($reg->status == 'pending')
                                        <form action="{{ route('admin.events.registrations.approve', $reg->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button class="btn btn-xs btn-success">@lang('lang.approve')</button>
                                        </form>
                                        <form action="{{ route('admin.events.registrations.reject', $reg->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button class="btn btn-xs btn-danger">@lang('lang.reject')</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $registrations->appends(request()->except('page'))->links() }}
            </div>
        </div>
    </div>
@endsection
