@extends('layouts.site.master')
@section('title', $ticket->ticket_no)

@section('styles')
    @include('site.support.partials.styles')
@endsection

@section('content')
    <section id="content" class="ksc-wrap">
        <div class="container">
            @include('layouts.system.alert')

            @php
                $tone = in_array($ticket->status, ['resolved', 'closed']) ? 'success' : (in_array($ticket->status, ['waiting_for_support', 'escalated']) ? 'warning' : (in_array($ticket->status, ['waiting_for_customer']) ? 'info' : 'primary'));
            @endphp

            <div class="ksc-hero">
                <div class="row">
                    <div class="col-md-8">
                        <h2>{{ $ticket->ticket_no }}</h2>
                        <p>{{ $ticket->subject }}</p>
                        <p style="margin-top:8px;">
                            {{ optional($ticket->department)->displayName() }}
                            @if($ticket->subdepartment) &rarr; {{ $ticket->subdepartment->displayName() }} @endif
                            @if($ticket->week) | {{ __('lang.support_week') }} {{ $ticket->week->id }} @endif
                        </p>
                    </div>
                    <div class="col-md-4 text-right">
                        <span class="ksc-chip ksc-chip-{{ $tone === 'primary' ? 'info' : $tone }}">
                            {{ __('lang.support_status_' . $ticket->status) }}
                        </span>
                        <div class="ksc-hero-actions">
                            <a href="{{ route('site.support.index') }}" class="btn ksc-btn ksc-btn-light">{{ __('lang.support_back_to_dashboard') }}</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="ksc-thread">
                @foreach($ticket->messages->where('is_internal', 0) as $message)
                    <div class="ksc-msg ksc-msg--{{ $message->type }}">
                        <div class="ksc-msg-meta">
                            <strong>{{ __('lang.support_msg_' . $message->type) }}</strong>
                            <span>{{ $message->created_at->format('Y-m-d H:i') }}</span>
                        </div>
                        <p>{{ $message->message }}</p>
                        @if($message->attachments->count())
                            <div class="row" style="margin-top:10px;">
                                @foreach($message->attachments as $attachment)
                                    <div class="col-md-3 col-sm-4 col-xs-6" style="margin-bottom: 10px;">
                                        <a href="{{ route('site.support.attachment', $attachment->id) }}" target="_blank">
                                            <img src="{{ route('site.support.attachment', $attachment->id) }}" class="img-responsive img-thumbnail" alt="{{ $attachment->original_name }}">
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            @if(!in_array($ticket->status, ['closed']))
                <div class="ksc-card ksc-form" style="height:auto; max-width:920px;">
                    <form method="post" action="{{ route('site.support.reply', $ticket->id) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label>{{ __('lang.support_your_reply') }}</label>
                            <textarea name="message" rows="5" class="form-control" required></textarea>
                        </div>
                        <div class="form-group">
                            <input type="file" name="attachments[]" class="form-control" multiple accept="image/jpeg,image/png,image/webp">
                        </div>
                        <button class="btn ksc-btn ksc-btn-primary">{{ __('lang.support_send_reply') }}</button>
                        <button type="submit" form="close-ticket-form" class="btn ksc-btn ksc-btn-soft">{{ __('lang.close_ticket') }}</button>
                    </form>
                    <form id="close-ticket-form" method="post" action="{{ route('site.support.close', $ticket->id) }}" style="display:none;">
                        @csrf
                    </form>
                </div>
            @endif

            @if($ticket->status === 'closed' && !$ticket->rating)
                <div class="ksc-card ksc-rate" style="height:auto; max-width:920px;">
                    <strong>{{ __('lang.rate_your_experience') }}</strong>
                    <form method="post" action="{{ route('site.support.rate', $ticket->id) }}" style="margin-top:15px;">
                        @csrf
                        <div class="ksc-stars" role="radiogroup" aria-label="{{ __('lang.rate_your_experience') }}">
                            @for($i = 5; $i >= 1; $i--)
                                <input type="radio" name="rating" id="ksc-star-{{ $i }}" value="{{ $i }}" required>
                                <label for="ksc-star-{{ $i }}" title="{{ __('lang.support_stars_count', ['count' => $i]) }}">
                                    <i class="fa fa-star"></i>
                                </label>
                            @endfor
                        </div>
                        <div class="row form-group">
                            <div class="col-md-9">
                                <input type="text" name="comment" class="form-control" placeholder="{{ __('lang.support_optional_comment') }}">
                            </div>
                            <div class="col-md-3">
                                <button class="btn ksc-btn ksc-btn-gold btn-block">{{ __('lang.save') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </section>
@endsection
