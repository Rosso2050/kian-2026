@extends('layouts.system.master')
@section('title', __('lang.support_dashboard'))

@section('content')
    <div class="row page-titles">
        <div class="col-md-12">
            <h4 class="text-themecolor">{{ __('lang.support_dashboard') }}</h4>
        </div>
    </div>

    <div class="row">
        @foreach([
            ['label' => __('lang.support_total_tickets'), 'value' => $stats['total'], 'class' => 'info'],
            ['label' => __('lang.support_status_new'), 'value' => $stats['new'], 'class' => 'primary'],
            ['label' => __('lang.support_status_open'), 'value' => $stats['open'], 'class' => 'warning'],
            ['label' => __('lang.support_waiting_support'), 'value' => $stats['waiting_support'], 'class' => 'warning'],
            ['label' => __('lang.support_waiting_customer'), 'value' => $stats['waiting_customer'], 'class' => 'primary'],
            ['label' => __('lang.support_escalated'), 'value' => $stats['escalated'], 'class' => 'danger'],
            ['label' => __('lang.support_status_resolved'), 'value' => $stats['resolved'], 'class' => 'success'],
            ['label' => __('lang.support_status_closed'), 'value' => $stats['closed'], 'class' => 'default'],
        ] as $card)
            <div class="col-md-3 col-sm-6">
                <div class="card card-body">
                    <h3 class="text-{{ $card['class'] }}">{{ $card['value'] }}</h3>
                    <p class="text-muted">{{ $card['label'] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="card-title">{{ __('lang.support_performance') }}</h4>
                            <p class="card-subtitle">{{ __('lang.support_performance_hint') }}</p>
                        </div>
                    </div>
                    <div class="row m-t-20">
                        <div class="col-md-4">
                            <div class="well">
                                <strong>{{ __('lang.support_average_rating') }}</strong>
                                <div style="font-size: 28px;">{{ number_format((float) $ratings, 2) }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('admin.support.index') }}" class="btn btn-primary btn-block">{{ __('lang.support_open_ticket_list') }}</a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('admin.support.legacy') }}" class="btn btn-default btn-block">{{ __('lang.support_legacy_archive') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
