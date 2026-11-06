@extends('layouts.system.master')
@section('title', __('lang.fawaterk_payment_details'))

@section('content')
    <section class="content">
        @include('layouts.system.alert')

        <div class="mb-3">
            <a href="{{ route('admin.fawaterk.index') }}" class="btn btn-secondary btn-sm">&larr; {{ __('lang.back') }}</a>
        </div>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between">
                <h3 class="mb-0">{{ __('lang.fawaterk_payment_details') }} #{{ $payment->id }}</h3>
                <span class="badge badge-{{ $payment->status === 'paid' ? 'success' : ($payment->status === 'pending' ? 'warning' : 'danger') }}">
                    {{ __('lang.fawaterk_status_' . $payment->status) }}
                </span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm table-bordered">
                            <tr><th>{{ __('lang.user') }}</th>
                                <td>
                                    @if($payment->user)
                                        {{ $payment->user->fullname }} ({{ $payment->user->ref_id }})
                                        <br>{{ $payment->user->mobile }} / {{ $payment->user->email }}
                                    @else — @endif
                                </td>
                            </tr>
                            <tr><th>{{ __('lang.amount') }}</th><td>{{ number_format($payment->amount, 2) }} {{ $payment->currency }}</td></tr>
                            <tr><th>{{ __('lang.status') }}</th><td>{{ __('lang.fawaterk_status_' . $payment->status) }}</td></tr>
                            <tr><th>Intent Key</th><td>{{ $payment->intent_key ?: '—' }}</td></tr>
                            <tr><th>Invoice ID</th><td>{{ $payment->invoice_id ?: '—' }}</td></tr>
                            <tr><th>Invoice Key</th><td>{{ $payment->invoice_key ?: '—' }}</td></tr>
                            <tr><th>{{ __('lang.payment_method') }}</th><td>{{ $payment->payment_method ?: '—' }}</td></tr>
                            <tr><th>Reference</th><td>{{ $payment->reference_number ?: '—' }}</td></tr>
                            <tr><th>{{ __('lang.order') }}</th>
                                <td>
                                    @if($payment->order_id)
                                        #{{ $payment->order->public_id ?? $payment->order_id }}
                                    @else — @endif
                                </td>
                            </tr>
                            <tr><th>{{ __('lang.created_at') }}</th><td>{{ optional($payment->created_at)->format('Y-m-d H:i:s') }}</td></tr>
                            <tr><th>{{ __('lang.fawaterk_paid_at') }}</th><td>{{ optional($payment->paid_at)->format('Y-m-d H:i:s') ?: '—' }}</td></tr>
                            <tr><th>{{ __('lang.fawaterk_failed_at') }}</th><td>{{ optional($payment->failed_at)->format('Y-m-d H:i:s') ?: '—' }}</td></tr>
                            <tr><th>Payment URL</th>
                                <td>
                                    @if($payment->payment_url)
                                        <a href="{{ $payment->payment_url }}" target="_blank" rel="noopener">{{ $payment->payment_url }}</a>
                                    @else — @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5>{{ __('lang.cart_items') }}</h5>
                        <table class="table table-sm table-bordered">
                            <thead>
                            <tr>
                                <th>{{ __('lang.product') }}</th>
                                <th>{{ __('lang.quantity') }}</th>
                                <th>{{ __('lang.price') }}</th>
                                <th>CV</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse(($payment->cart_snapshot['items'] ?? []) as $item)
                                <tr>
                                    <td>{{ $item['name'] ?? ('#' . ($item['product_id'] ?? '')) }}</td>
                                    <td>{{ $item['quantity'] ?? 0 }}</td>
                                    <td>{{ number_format((float) ($item['price'] ?? 0), 2) }}</td>
                                    <td>{{ $item['bv'] ?? 0 }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4">—</td></tr>
                            @endforelse
                            </tbody>
                        </table>

                        <h5 class="mt-3">{{ __('lang.shipping_details') }}</h5>
                        <pre class="bg-light p-2" style="white-space:pre-wrap;">{{ json_encode($payment->cart_snapshot['shipping'] ?? [], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) }}</pre>
                    </div>
                </div>

                <hr>
                <div class="row">
                    <div class="col-md-4">
                        <h5>Request</h5>
                        <pre class="bg-light p-2" style="max-height:320px;overflow:auto;white-space:pre-wrap;">{{ json_encode($payment->request_payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) }}</pre>
                    </div>
                    <div class="col-md-4">
                        <h5>Response</h5>
                        <pre class="bg-light p-2" style="max-height:320px;overflow:auto;white-space:pre-wrap;">{{ json_encode($payment->response_payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) }}</pre>
                    </div>
                    <div class="col-md-4">
                        <h5>Webhook</h5>
                        <pre class="bg-light p-2" style="max-height:320px;overflow:auto;white-space:pre-wrap;">{{ json_encode($payment->webhook_payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) }}</pre>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
