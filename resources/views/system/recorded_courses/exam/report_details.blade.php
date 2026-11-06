@extends('layouts.system.master')
@section('title', __('lang.exam_report_details'))
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">@lang('lang.exam_report_details')</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <a href="{{ route('admin.recorded_courses.exam.reports', $course->id) }}" class="btn btn-secondary">@lang('lang.back')</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h4 class="card-title m-b-0">@lang('lang.user_info')</h4>
                </div>
                <div class="card-body">
                    <p><strong>@lang('lang.name'):</strong> {{ $exam->user->fullname }}</p>
                    <p><strong>@lang('lang.email'):</strong> {{ $exam->user->email }}</p>
                    <p><strong>@lang('lang.mobile'):</strong> {{ $exam->user->mobile }}</p>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title m-b-0">@lang('lang.exam_info')</h4>
                </div>
                <div class="card-body">
                    <p><strong>@lang('lang.course'):</strong> {{ getDataOfLang($course->title) }}</p>
                    <p><strong>@lang('lang.attempt'):</strong> {{ $exam->attempt_number }}</p>
                    <p><strong>@lang('lang.status'):</strong> 
                        @if($exam->is_completed)
                            <span class="badge badge-success">@lang('lang.completed')</span>
                        @else
                            <span class="badge badge-warning">@lang('lang.in_progress')</span>
                        @endif
                    </p>
                    <p><strong>@lang('lang.score'):</strong> {{ $exam->score }} / {{ $exam->total_questions }} ({{ $exam->total_questions > 0 ? number_format(($exam->score / $exam->total_questions) * 100, 1) : 0 }}%)</p>
                    <p><strong>@lang('lang.started_at'):</strong> {{ $exam->created_at }}</p>
                    <p><strong>@lang('lang.completed_at'):</strong> {{ $exam->completed_at ?? '-' }}</p>
                    
                    @if($exam->violations_log)
                    <hr>
                    <h5 class="text-danger">@lang('lang.violations_log')</h5>
                    <ul>
                        @foreach($exam->violations_log as $log)
                            <li>
                                <span class="text-danger">{{ $log['type'] }}</span> 
                                <small class="text-muted">({{ $log['time'] }})</small>
                            </li>
                        @endforeach
                    </ul>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">@lang('lang.answers_details')</h4>
                </div>
                <div class="card-body">
                    @foreach($exam->details as $index => $detail)
                        <div class="card border mb-3">
                            <div class="card-header {{ $detail->is_correct ? 'bg-success text-white' : ($detail->answer_id ? 'bg-danger text-white' : 'bg-warning') }}">
                                <h5 class="mb-0">
                                    @lang('lang.question') {{ $index + 1 }}
                                    @if($detail->is_correct)
                                        <span class="float-right"><i class="fa fa-check"></i> @lang('lang.correct')</span>
                                    @elseif($detail->answer_id)
                                        <span class="float-right"><i class="fa fa-times"></i> @lang('lang.wrong')</span>
                                    @else
                                        <span class="float-right"><i class="fa fa-minus"></i> @lang('lang.not_answered')</span>
                                    @endif
                                </h5>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">{{ $detail->question->title }}</h5>
                                <p class="text-muted"><small>@lang('lang.time_spent'): {{ $detail->time_spent_seconds }} @lang('lang.seconds')</small></p>
                                <ul class="list-group">
                                    @foreach($detail->question->answers as $answer)
                                        @php
                                            $isUserChoice = $detail->answer_id == $answer->id;
                                            $isCorrectAnswer = $answer->is_correct;
                                            $class = '';
                                            if ($isUserChoice && $isCorrectAnswer) {
                                                $class = 'list-group-item-success';
                                            } elseif ($isUserChoice && !$isCorrectAnswer) {
                                                $class = 'list-group-item-danger';
                                            } elseif (!$isUserChoice && $isCorrectAnswer) {
                                                $class = 'list-group-item-success'; // Highlight correct answer even if user missed it
                                            }
                                        @endphp
                                        <li class="list-group-item {{ $class }}">
                                            {{ $answer->title }}
                                            @if($isUserChoice)
                                                <span class="badge badge-info ml-2">@lang('lang.user_answer')</span>
                                            @endif
                                            @if($isCorrectAnswer)
                                                <span class="badge badge-success float-right">@lang('lang.correct_answer')</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
