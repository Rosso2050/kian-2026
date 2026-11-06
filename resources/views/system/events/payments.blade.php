@extends('layouts.system.master')
@section('title', __('lang.view_payments'))

@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@lang('lang.payments_for_reg'){{ $registration->id }}</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
             <a href="{{ route('admin.events.registrations') }}" class="btn btn-warning">@lang('lang.back_to_registrations')</a>
        </div>
    </div>

    <div class="card">
        @include('layouts.system.alert')
        <div class="card-body">
            <h5>@lang('lang.user'): {{ $registration->user->fullname }} ({{ $registration->user->ref_id }})</h5>
            <p>@lang('lang.event'): {{ $registration->event->name_en }} | @lang('lang.rate'): {{ $registration->rate->name_en }} ({{ $registration->total_amount }})</p>
            <p>@lang('lang.paid_amount'): {{ $registration->paid_amount }} | @lang('lang.remaining_amount'): {{ $registration->remaining_amount }}</p>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>@lang('lang.id')</th>
                            <th>@lang('lang.date')</th>
                            <th>@lang('lang.amount')</th>
                            <th>@lang('lang.wallet_number')</th>
                            <th>@lang('lang.proof')</th>
                            <th>@lang('lang.status')</th>
                            <th>@lang('lang.actions')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($registration->payments as $payment)
                            <tr>
                                <td>{{ $payment->id }}</td>
                                <td>{{ $payment->created_at }}</td>
                                <td>{{ $payment->amount }}</td>
                                <td>{{ $payment->wallet_number }}</td>
                                <td>
                                    @if($payment->proof_image)
                                    <a href="{{ asset('/' . $payment->proof_image) }}" target="_blank">
                                        <img src="{{ asset('/' . $payment->proof_image) }}" width="50" alt="Proof">
                                    </a>
                                    @else
                                    N/A
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-{{ $payment->status == 'approved' ? 'success' : ($payment->status == 'rejected' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($payment->status == 'pending')
                                        <form action="{{ route('admin.events.payments.approve', $payment->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button class="btn btn-xs btn-success">@lang('lang.approve')</button>
                                        </form>
                                        <form action="{{ route('admin.events.payments.reject', $payment->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button class="btn btn-xs btn-danger">@lang('lang.reject')</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
