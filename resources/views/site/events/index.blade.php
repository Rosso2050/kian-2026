@extends('layouts.site.master')
@section('title', __('lang.events'))
@section('content')
<section class="container" id="content">
    @include('layouts.system.alert')
    
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="card-title mb-0">@lang('lang.events')</h2>
        <a href="{{ route('site.events.my_registrations') }}" class="btn btn-info text-white">@lang('lang.my_registrations')</a>
    </div>

    <div class="card">
        <div class="card-body">
            @if($events->count() > 0)
                <div class="row">
                    @foreach($events as $event)
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 border">
                                <div class="card-body">
                                    <h5 class="card-title">{{ app()->getLocale() == 'ar' ? $event->name_ar : $event->name_en }}</h5>
                                    <p class="card-text">
                                        <i class="fa fa-calendar"></i> {{ $event->start_date->format('Y-m-d') }}<br>
                                        <i class="fa fa-map-marker"></i> {{ app()->getLocale() == 'ar' ? $event->location_ar : $event->location_en }}
                                    </p>
                                    <a href="{{ route('site.events.show', $event->id) }}" class="btn btn-primary btn-block">@lang('lang.view_details')</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-center">@lang('lang.no_events_available')</p>
            @endif
        </div>
    </div>
</section>
@endsection
