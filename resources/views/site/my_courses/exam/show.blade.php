@extends('layouts.site.master')
@section('title', __('lang.exam') . ' - ' . getDataOfLang($course->title))
@section('content')
    @include('layouts.site.modals.general')

    <section id="content">
        <div id="breadcrumb-container">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{route('home')}}">@lang('lang.home')</a></li>
                    <li><a href="{{route('site.user.user_courses')}}">@lang('lang.my_courses')</a></li>
                    <li class="active">@lang('lang.exam')</li>
                </ul>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <div class="card">
                        <div class="card-header text-center">
                            <h3>{{ getDataOfLang($course->title) }} - @lang('lang.final_exam')</h3>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <h4><i class="fa fa-info-circle"></i> @lang('lang.exam_instructions')</h4>
                                <ul>
                                    <li><strong>@lang('lang.duration'):</strong> {{ $course->exam_duration_minutes }} @lang('lang.minutes')</li>
                                    <li><strong>@lang('lang.questions_count'):</strong> {{ $course->exam_questions_count }}</li>
                                    <li><strong>@lang('lang.attempts_allowed'):</strong> 2 (@lang('lang.attempts_left'): {{ 2 - $attempts->count() }})</li>
                                </ul>
                            </div>

                            @if(session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif

                            <div class="text-center mt-4 mb-4">
                                @if($attempts->count() < 2)
                                    <form action="{{ route('site.my_courses.exam.start', $course->id) }}" method="POST">
                                        {{ csrf_field() }}
                                        <button type="submit" class="btn btn-success btn-lg btn-block" onclick="return confirm('@lang('lang.are_you_ready_to_start')')">
                                            <i class="fa fa-play"></i> @lang('lang.start_exam_now')
                                        </button>
                                    </form>
                                @else
                                    <div class="alert alert-warning">
                                        @lang('lang.you_have_used_all_attempts')
                                    </div>
                                @endif
                            </div>

                            @if($attempts->count() > 0)
                                <hr>
                                <h4>@lang('lang.previous_attempts')</h4>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>@lang('lang.date')</th>
                                            <th>@lang('lang.score')</th>
                                            <th>@lang('lang.status')</th>
                                            <th>@lang('lang.details')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($attempts as $attempt)
                                            <tr>
                                                <td>{{ $attempt->attempt_number }}</td>
                                                <td>{{ $attempt->created_at->format('Y-m-d H:i') }}</td>
                                                <td>
                                                    @if($attempt->completed_at)
                                                        {{ $attempt->score }} / {{ $attempt->total_questions }}
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($attempt->completed_at)
                                                        <span class="label label-success">@lang('lang.completed')</span>
                                                    @else
                                                        <span class="label label-warning">@lang('lang.in_progress')</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($attempt->completed_at)
                                                        <a href="{{ route('site.my_courses.exam.result', [$course->id, $attempt->id]) }}" class="btn btn-sm btn-info">@lang('lang.view_result')</a>
                                                    @else
                                                        <a href="{{ route('site.my_courses.exam.runner', [$course->id, $attempt->id]) }}" class="btn btn-sm btn-primary">@lang('lang.continue')</a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
