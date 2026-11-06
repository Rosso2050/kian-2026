@extends('layouts.site.master')
@section('title', __('lang.support_center'))

@section('styles')
    @include('site.support.partials.styles')
@endsection

@section('content')
    <section id="content" class="support-center ksc-wrap">
        <div id="breadcrumb-container">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{ route('home') }}">@lang('lang.home')</a></li>
                    <li class="active">@lang('lang.support_center')</li>
                </ul>
            </div>
        </div>

        <div class="container">
            @include('layouts.system.alert')

            <div class="ksc-hero">
                <div class="row">
                    <div class="col-md-8">
                        <h2><i class="fa fa-headphones"></i> {{ __('lang.support_center') }}</h2>
                        <p>{{ __('lang.support_center_intro') }}</p>
                    </div>
                    <div class="col-md-4">
                        <div class="ksc-hero-actions text-right">
                            <a href="{{ route('site.support.create') }}" class="btn ksc-btn ksc-btn-gold">
                                <i class="fa fa-plus"></i> {{ __('lang.new_support_request') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                @foreach([
                    ['label' => __('lang.support_open_tickets'), 'value' => $counts['open'], 'class' => 'info'],
                    ['label' => __('lang.support_waiting_support'), 'value' => $counts['waiting_support'], 'class' => 'warning'],
                    ['label' => __('lang.support_waiting_customer'), 'value' => $counts['waiting_customer'], 'class' => 'primary'],
                    ['label' => __('lang.support_resolved_tickets'), 'value' => $counts['resolved'], 'class' => 'success'],
                    ['label' => __('lang.support_closed_tickets'), 'value' => $counts['closed'], 'class' => 'muted'],
                ] as $card)
                    <div class="col-md-2 col-sm-4 col-xs-6">
                        <div class="ksc-stat ksc-stat-{{ $card['class'] }}">
                            <small>{{ $card['label'] }}</small>
                            <strong>{{ $card['value'] }}</strong>
                        </div>
                    </div>
                @endforeach
            </div>

            <h3 class="ksc-section-title">{{ __('lang.support_my_tickets') }}</h3>
            <div class="row">
                @forelse($tickets as $ticket)
                    @php
                        $latestMessage = $ticket->messages->first();
                        $tone = in_array($ticket->status, ['resolved', 'closed']) ? 'success' : (in_array($ticket->status, ['waiting_for_support', 'escalated']) ? 'warning' : (in_array($ticket->status, ['waiting_for_customer']) ? 'info' : 'primary'));
                    @endphp
                    <div class="col-md-6">
                        <div class="ksc-card ksc-ticket is-{{ $tone === 'primary' ? 'info' : $tone }}">
                            <div class="clearfix">
                                <div class="pull-left">
                                    <strong>{{ $ticket->ticket_no }}</strong>
                                    <div class="text-muted">{{ $ticket->subject }}</div>
                                </div>
                                <div class="pull-right">
                                    <span class="ksc-chip ksc-chip-{{ $tone === 'primary' ? 'info' : $tone }}">
                                        {{ __('lang.support_status_' . $ticket->status) }}
                                    </span>
                                </div>
                            </div>
                            <div style="margin-top:12px;">
                                <small class="text-muted">
                                    {{ optional($ticket->department)->displayName() }}
                                    @if($ticket->subdepartment) &rarr; {{ $ticket->subdepartment->displayName() }} @endif
                                    @if($ticket->week) | {{ __('lang.support_week') }} {{ $ticket->week->id }} @endif
                                </small>
                            </div>
                            <p style="margin-top:10px; min-height:40px;">
                                {{ \Illuminate\Support\Str::limit(optional($latestMessage)->message, 120) }}
                            </p>
                            <div class="text-muted" style="font-size: 12px;">
                                {{ $ticket->last_message_at ? $ticket->last_message_at->format('Y-m-d H:i') : $ticket->created_at->format('Y-m-d H:i') }}
                            </div>
                            <div style="margin-top: 12px;">
                                <a href="{{ route('site.support.show', $ticket->id) }}" class="btn ksc-btn ksc-btn-primary btn-sm">{{ __('lang.open_conversation') }}</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-md-12">
                        <div class="ksc-empty">{{ __('lang.support_no_tickets_yet') }}</div>
                    </div>
                @endforelse
            </div>

            <div class="text-center">
                {{ $tickets->links() }}
            </div>

            <div class="clearfix" style="margin-top:10px;">
                <h3 class="ksc-section-title pull-left">{{ __('lang.support_legacy_conversations') }}</h3>
                <a href="{{ route('site.support.legacy') }}" class="btn ksc-btn ksc-btn-soft pull-right">{{ __('lang.support_open_archive') }}</a>
            </div>
            <div class="row">
                @forelse($legacyQuestions as $legacy)
                    <div class="col-md-4">
                        <div class="ksc-card ksc-legacy">
                            <strong>{{ $legacy->category_id ? __('lang.' . (QuestionCategories[$legacy->category_id] ?? 'messages')) : __('lang.messages') }}</strong>
                            <p style="margin-top:8px;">{{ \Illuminate\Support\Str::limit($legacy->message, 120) }}</p>
                            <small class="text-muted">{{ $legacy->created_at->format('Y-m-d H:i') }}</small>
                        </div>
                    </div>
                @empty
                    <div class="col-md-12">
                        <div class="ksc-empty">{{ __('lang.support_no_legacy') }}</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
