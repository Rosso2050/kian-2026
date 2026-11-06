@extends('layouts.site.master')
@section('title', __('lang.exam_result'))
@section('content')
    <section id="content">
        <div class="container" style="margin-top: 50px; margin-bottom: 50px;">
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <div class="card text-center">
                        <div class="card-header">
                            <h3>@lang('lang.exam_result')</h3>
                        </div>
                        <div class="card-body">
                            @php
                                $percentage = ($exam->total_questions > 0) ? ($exam->score / $exam->total_questions) * 100 : 0;
                                $isPass = $percentage >= 50;
                            @endphp

                            <div class="result-circle" style="
                                width: 150px;
                                height: 150px;
                                border-radius: 50%;
                                background: {{ $isPass ? '#2ecc71' : '#e74c3c' }};
                                color: #fff;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                margin: 0 auto 30px;
                                font-size: 36px;
                                font-weight: bold;
                            ">
                                {{ number_format($percentage, 1) }}%
                            </div>

                            <h2>{{ $isPass ? __('lang.congratulations') : __('lang.good_luck_next_time') }}</h2>
                            
                            <div class="row mt-4">
                                <div class="col-md-4">
                                    <div class="panel panel-default">
                                        <div class="panel-body">
                                            <h4>@lang('lang.total_questions')</h4>
                                            <span class="lead">{{ $exam->total_questions }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="panel panel-success">
                                        <div class="panel-body">
                                            <h4 class="text-success">@lang('lang.correct_answers')</h4>
                                            <span class="lead text-success">{{ $exam->correct_answers_count }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="panel panel-danger">
                                        <div class="panel-body">
                                            <h4 class="text-danger">@lang('lang.wrong_answers')</h4>
                                            <span class="lead text-danger">{{ $exam->total_questions - $exam->correct_answers_count }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr>
                            <a href="{{ route('site.my_courses.exam.show', $exam->recorded_course_id) }}" class="btn btn-primary btn-lg">
                                @lang('lang.back_to_exam_page')
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
