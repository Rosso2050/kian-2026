@extends('layouts.site.master')
@section('title', app()->getLocale() == 'ar' ? $reg->event->name_ar : $reg->event->name_en)

@section('content')
<section class="container" id="content">
    @include('layouts.system.alert')

    <div class="card">
        <div class="card-header">
            <h3>@lang('lang.payment_for'): {{ app()->getLocale() == 'ar' ? $reg->event->name_ar : $reg->event->name_en }}</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="alert alert-info">
                        <p><strong>@lang('lang.total_amount'):</strong> {{ $reg->total_amount }} @lang('lang.currency')</p>
                        <p><strong>@lang('lang.paid_amount'):</strong> {{ $reg->paid_amount }} @lang('lang.currency')</p>
                        <p><strong>@lang('lang.remaining_amount'):</strong> {{ $reg->remaining_amount }} @lang('lang.currency')</p>
                        <hr>
                        <h4>@lang('lang.amount_required'): {{ $amountToPay }} @lang('lang.currency')</h4>
                    </div>
                </div>

                <div class="col-md-6">
                    @if($pendingPayment)
                        <div class="alert alert-warning">
                            <h4>@lang('lang.payment_pending_approval')</h4>
                            <p>@lang('lang.amount_transferred'): {{ $pendingPayment->amount }} USD</p>
                            <p>@lang('lang.please_wait_approval')</p>
                        </div>
                    @else
                        @if($amountToPay > 0)
                            <div class="card border-success">
                                <div class="card-header bg-success text-white">@lang('lang.make_payment')</div>
                                <div class="card-body">
                                    <p>@lang('lang.please_transfer') <strong>{{ $amountToPay }} @lang('lang.currency')</strong><br> @lang('lang.to_wallet_and_upload') </p>

                                    @if($reg->event->phone_wallet_number)
                                    <div class="alert alert-warning">
                                        <strong>@lang('lang.wallet_number'):</strong> {{ $reg->event->phone_wallet_number }}
                                    </div>
                                    @endif

                                    <form action="{{ route('site.events.payment.store', $reg->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="amount" value="{{ $amountToPay }}">

                                        <div class="form-group">
                                            <label>@lang('lang.wallet_number_used')</label>
                                            <input type="text" name="wallet_number" class="form-control" required>
                                        </div>

                                        <div class="form-group">
                                            <label>@lang('lang.payment_proof')</label>
                                            <input type="file" name="proof_image" class="form-control" accept="image/*" required>
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-block">@lang('lang.submit_payment')</button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-success">
                                <h4>@lang('lang.fully_paid')</h4>
                                <p>@lang('lang.registration_approved')</p>
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            <div class="mt-4">
                <h4>@lang('lang.payment_history')</h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>@lang('lang.date')</th>
                            <th>@lang('lang.amount')</th>
                            <th>@lang('lang.status')</th>
                            <th>@lang('lang.proof')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reg->payments as $payment)
                        <tr>
                            <td>{{ $payment->created_at->format('Y-m-d H:i') }}</td>
                            <td>{{ $payment->amount }} @lang('lang.currency')</td>
                            <td>
                                @if($payment->status == 'approved')
                                    <span class="badge badge-success">@lang('lang.approved')</span>
                                @elseif($payment->status == 'rejected')
                                    <span class="badge badge-danger">@lang('lang.rejected')</span>
                                @else
                                    <span class="badge badge-warning">@lang('lang.pending')</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ asset('storage/' . $payment->proof_image) }}" target="_blank">@lang('lang.view')</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
