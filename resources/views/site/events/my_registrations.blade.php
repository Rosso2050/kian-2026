@extends('layouts.site.master')
@section('title', app()->getLocale() == 'ar' ? 'تسجيلاتي' : 'My Registrations')
@section('content')
<section class="container" id="content">
    @include('layouts.system.alert')
    
    <div class="card">
        <div class="card-header">
            <h3>@lang('lang.my_registrations')</h3>
        </div>
        <div class="card-body">
            @if($registrations->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>@lang('lang.event')</th>
                                <th>@lang('lang.location')</th>
                                <th>@lang('lang.rate')</th>
                                <th>@lang('lang.amount')</th>
                                <th>@lang('lang.status')</th>
                                <th>@lang('lang.date')</th>
                                <th>@lang('lang.actions')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($registrations as $reg)
                                <tr>
                                    <td>{{ app()->getLocale() == 'ar' ? $reg->event->name_ar : $reg->event->name_en }}</td>
                                    <td>{{ app()->getLocale() == 'ar' ? $reg->event->location_ar : $reg->event->location_en }}</td>
                                    <td>{{ app()->getLocale() == 'ar' ? $reg->rate->name_ar : $reg->rate->name_en }}</td>
                                    <td>{{ $reg->rate->price }} @lang('lang.currency')</td>
                                    <td>
                                        <span class="badge badge-{{ $reg->status == 'approved' ? 'success' : ($reg->status == 'rejected' ? 'danger' : 'warning') }}">
                                            @lang('lang.status_' . strtolower($reg->status))
                                        </span>
                                    </td>
                                    <td>{{ $reg->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        @if($reg->status == 'pending')
                                            @if($reg->payments()->where('status', 'pending')->count() > 0)
                                                 <span class="text-info">@lang('lang.payment_pending_approval')</span>
                                            @else
                                                <a href="{{ route('site.events.payment', $reg->id) }}" class="btn btn-sm btn-primary">@lang('lang.pay_now')</a>
                                            @endif
                                        @elseif($reg->status == 'approved')
                                            <span class="text-success"><i class="fa fa-check"></i> @lang('lang.confirmed')</span>
                                            @php
                                                $eligible = (!$reg->event->refund_eligibilty_period || $reg->event->refund_eligibilty_period >= now()) && $reg->payments()->where('status','approved')->sum('amount') > 0;
                                            @endphp
                                            @if($eligible)
                                                <form action="{{ route('site.events.refund', $reg->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Request refund?')">@lang('lang.request_refund')</button>
                                                </form>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-center">@lang('lang.no_registrations_found')</p>
                <div class="text-center">
                    <a href="{{ route('site.events.index') }}" class="btn btn-primary">@lang('lang.browse_events')</a>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
