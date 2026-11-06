@extends('layouts.system.master')
@section('title', __('lang.all_payments'))

@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@lang('lang.all_payments')</h4>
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
                            <th>@lang('lang.amount')</th>
                            <th>@lang('lang.proof')</th>
                            <th>@lang('lang.status')</th>
                            <th>@lang('lang.date')</th>
                            <th>@lang('lang.actions')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                            <tr>
                                <td>{{ $payment->id }}</td>
                                <td>{{ $payment->registration->user->fullname ?? 'N/A' }} <br> <small>{{ $payment->registration->user->ref_id ?? '' }}</small></td>
                                <td>{{ $payment->registration->event->name_en ?? 'N/A' }}</td>
                                <td>{{ $payment->amount }}</td>
                                <td>
                                    @if($payment->proof_image)
                                        <a href="{{ asset($payment->proof_image) }}" target="_blank">
                                            <img src="{{ asset($payment->proof_image) }}" style="width: 50px; height: 50px;">
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-{{ $payment->status == 'approved' ? 'success' : ($payment->status == 'rejected' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                                <td>{{ $payment->created_at->format('Y-m-d H:i') }}</td>
                                <td>
                                    @if($payment->status == 'pending')
                                        <form action="{{ route('admin.events.payments.approve', $payment->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button class="btn btn-xs btn-success" onclick="return confirm('@lang('lang.confirm_approve')')">@lang('lang.approve')</button>
                                        </form>
                                        <form action="{{ route('admin.events.payments.reject', $payment->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button class="btn btn-xs btn-danger" onclick="return confirm('@lang('lang.confirm_reject')')">@lang('lang.reject')</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $payments->appends(request()->except('page'))->links() }}
            </div>
        </div>
    </div>
@endsection
