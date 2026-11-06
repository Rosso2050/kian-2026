@extends('layouts.system.master')
@section('title', __('lang.fawaterk_payments'))

@section('content')
    <section class="content">
        @include('layouts.system.alert')

        <div class="card mb-4">
            <div class="card-header">
                <h3 class="mb-0">{{ __('lang.fawaterk_payments') }}</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.fawaterk.index') }}" method="GET" class="row">
                    <div class="form-group col-md-2">
                        <label>{{ __('lang.status') }}</label>
                        <select name="status" class="form-control">
                            <option value="">{{ __('lang.all') }}</option>
                            @foreach(['pending','paid','failed','expired'] as $st)
                                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ __('lang.fawaterk_status_' . $st) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-2">
                        <label>{{ __('lang.user') }}</label>
                        <input type="text" name="user" class="form-control" value="{{ request('user') }}" placeholder="IR / name / mobile">
                    </div>
                    <div class="form-group col-md-2">
                        <label>Invoice ID</label>
                        <input type="text" name="invoice_id" class="form-control" value="{{ request('invoice_id') }}">
                    </div>
                    <div class="form-group col-md-2">
                        <label>Intent Key</label>
                        <input type="text" name="intent_key" class="form-control" value="{{ request('intent_key') }}">
                    </div>
                    <div class="form-group col-md-2">
                        <label>From</label>
                        <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                    </div>
                    <div class="form-group col-md-2">
                        <label>To</label>
                        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                    </div>
                    <div class="form-group col-md-2">
                        <label>{{ __('lang.amount') }} Min</label>
                        <input type="number" step="0.01" name="amount_min" class="form-control" value="{{ request('amount_min') }}">
                    </div>
                    <div class="form-group col-md-2">
                        <label>{{ __('lang.amount') }} Max</label>
                        <input type="number" step="0.01" name="amount_max" class="form-control" value="{{ request('amount_max') }}">
                    </div>
                    <div class="form-group col-md-2">
                        <label>Reference</label>
                        <input type="text" name="reference_number" class="form-control" value="{{ request('reference_number') }}">
                    </div>
                    <div class="form-group col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary mr-2">{{ __('lang.filter') }}</button>
                        <a href="{{ route('admin.fawaterk.index') }}" class="btn btn-secondary">{{ __('lang.reset') }}</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <div class="card"><div class="card-body">
                    <strong>{{ __('lang.total') }}:</strong> {{ number_format($totals['count']) }}
                </div></div>
            </div>
            <div class="col-md-4">
                <div class="card"><div class="card-body">
                    <strong>{{ __('lang.amount') }}:</strong> {{ number_format($totals['amount'], 2) }}
                </div></div>
            </div>
            <div class="col-md-4">
                <div class="card"><div class="card-body">
                    <strong>{{ __('lang.fawaterk_paid_total') }}:</strong> {{ number_format($totals['paid_amount'], 2) }}
                </div></div>
            </div>
        </div>

        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('lang.user') }}</th>
                        <th>{{ __('lang.amount') }}</th>
                        <th>{{ __('lang.status') }}</th>
                        <th>Intent</th>
                        <th>Invoice</th>
                        <th>{{ __('lang.payment_method') }}</th>
                        <th>{{ __('lang.order') }}</th>
                        <th>{{ __('lang.date') }}</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>{{ $payment->id }}</td>
                            <td>
                                @if($payment->user)
                                    {{ $payment->user->fullname }}<br>
                                    <small>{{ $payment->user->ref_id }} / {{ $payment->user->mobile }}</small>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ number_format($payment->amount, 2) }} {{ $payment->currency }}</td>
                            <td>
                                <span class="badge badge-{{ $payment->status === 'paid' ? 'success' : ($payment->status === 'pending' ? 'warning' : 'danger') }}">
                                    {{ __('lang.fawaterk_status_' . $payment->status) }}
                                </span>
                            </td>
                            <td><small>{{ $payment->intent_key ?: '—' }}</small></td>
                            <td>
                                <small>
                                    {{ $payment->invoice_id ?: '—' }}
                                    @if($payment->invoice_key)<br>{{ $payment->invoice_key }}@endif
                                </small>
                            </td>
                            <td>{{ $payment->payment_method ?: '—' }}</td>
                            <td>
                                @if($payment->order_id)
                                    #{{ $payment->order->public_id ?? $payment->order_id }}
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ optional($payment->created_at)->format('Y-m-d H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.fawaterk.show', $payment->id) }}" class="btn btn-sm btn-info">
                                    {{ __('lang.details') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">{{ __('lang.no_data') }}</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
                {{ $payments->links() }}
            </div>
        </div>
    </section>
@endsection
