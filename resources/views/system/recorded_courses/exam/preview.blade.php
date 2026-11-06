@extends('layouts.system.master')
@section('title', __('lang.preview_exam'))
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">@lang('lang.preview_exam') - {{ getDataOfLang($course->title) }}</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <a href="{{ route('admin.recorded_courses.exam.index', $course->id) }}" class="btn btn-secondary">@lang('lang.back')</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@lang('lang.exam_settings')</h4>
            <p class="mb-0">@lang('lang.exam_duration_minutes'): <strong>{{ $course->exam_duration_minutes }}</strong></p>
            <p class="mb-0">@lang('lang.exam_questions_count'): <strong>{{ $course->exam_questions_count }}</strong></p>
        </div>
        <div class="card-body">
            @if($questions->count() > 0)
                @foreach($questions as $index => $question)
                    <div class="card border mb-3">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">@lang('lang.question') {{ $index + 1 }}: {{ $question->title }}</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group">
                                @foreach($question->answers as $answer)
                                    <li class="list-group-item {{ $answer->is_correct ? 'list-group-item-success' : '' }}">
                                        {{ $answer->title }}
                                        @if($answer->is_correct)
                                            <span class="badge badge-success float-right">@lang('lang.correct_answer')</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="alert alert-warning">
                    @lang('lang.no_questions_found')
                </div>
            @endif
        </div>
    </div>
@endsection
