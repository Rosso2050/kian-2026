@extends('layouts.site.master')
@section('title', __('lang.support_legacy_archive'))

@section('styles')
    @include('site.support.partials.styles')
@endsection

@section('content')
    <section id="content" class="ksc-wrap">
        <div class="container">
            <div class="ksc-hero">
                <div class="row">
                    <div class="col-md-8">
                        <h2><i class="fa fa-archive"></i> {{ __('lang.support_legacy_archive') }}</h2>
                    </div>
                    <div class="col-md-4 text-right">
                        <div class="ksc-hero-actions">
                            <a href="{{ route('site.support.index') }}" class="btn ksc-btn ksc-btn-light">{{ __('lang.support_back_to_dashboard') }}</a>
                        </div>
                    </div>
                </div>
            </div>

            @foreach($questions as $question)
                <div class="ksc-card ksc-legacy" style="height:auto;">
                    <strong>#{{ $question->id }}</strong>
                    <div class="text-muted">{{ $question->created_at->format('Y-m-d H:i') }}</div>
                    <p style="margin-top:10px;">{{ $question->message }}</p>
                    <div class="ksc-empty" style="margin-top:12px;">
                        <strong>{{ __('lang.answer') }}:</strong>
                        {{ $question->answer ?: __('lang.support_pending_answer') }}
                    </div>
                </div>
            @endforeach

            <div class="text-center">
                {{ $questions->links() }}
            </div>
        </div>
    </section>
@endsection
