@extends('layouts.system.master')
@section('title', __('lang.refund_users') . ' — ' . $user->fullname)

@section('content')
    <section class="content">
        @include('layouts.system.alert')

        <div class="row page-titles">
            <div class="col-md-6 align-self-center">
                <h4 class="text-themecolor">{{ __('lang.refund_users') }}</h4>
            </div>
            <div class="col-md-6 align-self-center text-right">
                <a href="{{ route('admin.refund_users.print', $user->id) }}" class="btn btn-primary" target="_blank">
                    <i class="fa fa-print"></i> {{ __('lang.refund_users_print') }}
                </a>
                <a href="{{ route('admin.refund_users.index') }}" class="btn btn-secondary">{{ __('lang.back') }}</a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-header"><strong>{{ __('lang.user_info') }}</strong></div>
                    <div class="card-body">
                        <table class="table table-sm table-bordered mb-0">
                            <tr>
                                <th>{{ __('lang.name') }}</th>
                                <td>{{ $user->fullname }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('lang.ref_id') }}</th>
                                <td>{{ $user->ref_id }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('lang.national_id') }}</th>
                                <td>{{ $user->national_id }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('lang.mobile') }}</th>
                                <td>{{ $user->mobile }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('lang.address') }}</th>
                                <td>{{ $user->address }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card">
                    <div class="card-header"><strong>{{ __('lang.refund_users_voice') }}</strong></div>
                    <div class="card-body">
                        @if($acknowledgment->voice_recording)
                            <audio controls class="w-100 mb-3" src="{{ $acknowledgment->voiceUrl() }}"></audio>
                            <div class="mb-3">
                                <a href="{{ $acknowledgment->voiceUrl() }}" target="_blank">{{ __('lang.download') }}</a>
                            </div>
                        @else
                            <p class="text-muted">{{ __('lang.refund_users_no_voice') }}</p>
                        @endif

                        <form method="POST" action="{{ route('admin.refund_users.upload_voice', $user->id) }}"
                              enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <input type="file" name="voice_recording" class="form-control" accept="audio/*" required>
                            </div>
                            <button type="submit" class="btn btn-success btn-block">
                                {{ __('lang.refund_users_upload_voice') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card">
                    <div class="card-header"><strong>{{ __('lang.refund_users_transfer_image') }}</strong></div>
                    <div class="card-body">
                        @if($acknowledgment->transfer_image)
                            <a href="{{ $acknowledgment->transferImageUrl() }}" target="_blank">
                                <img src="{{ $acknowledgment->transferImageUrl() }}" alt="transfer"
                                     class="img-fluid mb-3 border" style="max-height: 220px;">
                            </a>
                        @else
                            <p class="text-muted">{{ __('lang.refund_users_no_image') }}</p>
                        @endif

                        <form method="POST" action="{{ route('admin.refund_users.upload_image', $user->id) }}"
                              enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <input type="file" name="transfer_image" class="form-control" accept="image/*" required>
                            </div>
                            <button type="submit" class="btn btn-success btn-block">
                                {{ __('lang.refund_users_upload_image') }}
                            </button>
                        </form>
                        <small class="text-muted d-block mt-2">{{ __('lang.refund_users_image_hint') }}</small>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card">
                    <div class="card-header"><strong>{{ __('lang.refund_users_signed') }}</strong></div>
                    <div class="card-body">
                        @if($acknowledgment->signed_acknowledgment)
                            @if($acknowledgment->signedAcknowledgmentIsImage())
                                <a href="{{ $acknowledgment->signedAcknowledgmentUrl() }}" target="_blank">
                                    <img src="{{ $acknowledgment->signedAcknowledgmentUrl() }}" alt="signed"
                                         class="img-fluid mb-3 border" style="max-height: 220px;">
                                </a>
                            @else
                                <div class="mb-3">
                                    <a href="{{ $acknowledgment->signedAcknowledgmentUrl() }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                        {{ __('lang.download') }} (PDF)
                                    </a>
                                </div>
                            @endif
                        @else
                            <p class="text-muted">{{ __('lang.refund_users_no_signed') }}</p>
                        @endif

                        <form method="POST" action="{{ route('admin.refund_users.upload_signed', $user->id) }}"
                              enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <input type="file" name="signed_acknowledgment" class="form-control"
                                       accept="image/*,application/pdf,.pdf" required>
                            </div>
                            <button type="submit" class="btn btn-success btn-block">
                                {{ __('lang.refund_users_upload_signed') }}
                            </button>
                        </form>
                        <small class="text-muted d-block mt-2">{{ __('lang.refund_users_signed_hint') }}</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><strong>{{ __('lang.refund_users_orders') }}</strong></div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped mb-0">
                    <thead>
                    <tr>
                        <th>{{ __('lang.order') }}</th>
                        <th>{{ __('lang.date') }}</th>
                        <th>{{ __('lang.refund_users_last_refund') }}</th>
                        <th>{{ __('lang.amount') }}</th>
                        <th>{{ __('lang.actions') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($orders as $order)
                        @php $summary = $refundSummaries->get($order->id); @endphp
                        <tr>
                            <td>
                                <a href="{{ route('site.orders.show', $order->id) }}">
                                    #{{ $order->public_id ?? $order->id }}
                                </a>
                            </td>
                            <td>{{ optional($order->timestamp)->format('Y-m-d H:i') ?? $order->timestamp }}</td>
                            <td>
                                {{ $summary && $summary->last_refund_date
                                    ? \Carbon\Carbon::parse($summary->last_refund_date)->format('Y-m-d H:i')
                                    : '-' }}
                            </td>
                            <td>{{ $summary ? number_format((float) $summary->total_amount, 2) : '-' }}</td>
                            <td>
                                <a href="{{ route('admin.refunds.details', $order->id) }}" class="btn btn-sm btn-info">
                                    {{ __('lang.details') }}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
