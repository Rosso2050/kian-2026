@extends('layouts.site.master')
@section('title', __('lang.exam') . ' - ' . getDataOfLang($exam->course->title))
@section('styles')
    <style>
        .exam-timer {
            position: fixed;
            top: 70px; /* Adjust based on header height */
            right: 20px;
            background: #fff;
            padding: 10px 20px;
            border: 2px solid #e74c3c;
            border-radius: 5px;
            font-size: 24px;
            font-weight: bold;
            color: #e74c3c;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .question-card {
            display: none;
        }
        .question-card.active {
            display: block;
        }
        .question-navigator {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-bottom: 20px;
        }
        .nav-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid #ccc;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-weight: bold;
        }
        .nav-btn.active {
            background: #3498db;
            color: #fff;
            border-color: #3498db;
        }
        .nav-btn.answered {
            background: #2ecc71;
            color: #fff;
            border-color: #2ecc71;
        }
        .nav-btn.active.answered {
            background: #27ae60;
        }
        .unselectable {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
    </style>
@endsection
@section('content')
    <div id="exam-timer" class="exam-timer">
        <i class="fa fa-clock-o"></i> <span id="timer-display">00:00</span>
    </div>

    <section id="content" class="unselectable">
        <div class="container" style="margin-top: 50px;">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center" data-toggle="collapse" data-target="#navigatorCollapse" style="cursor: pointer;">
                            <h4 class="mb-0">@lang('lang.questions_navigator')</h4>
                            <i class="fa fa-chevron-down d-md-none"></i>
                        </div>
                        <div class="collapse d-md-block" id="navigatorCollapse">
                            <div class="card-body">
                                <div class="question-navigator">
                                    @foreach($exam->details as $index => $detail)
                                        <div class="nav-btn {{ $index == 0 ? 'active' : '' }}" onclick="showQuestion({{ $index }})" id="nav-btn-{{ $index }}">
                                            {{ $index + 1 }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-9">
                    <form id="exam-form" action="{{ route('site.my_courses.exam.submit', [$exam->recorded_course_id, $exam->id]) }}" method="POST">
                        {{ csrf_field() }}
                        
                        @foreach($exam->details as $index => $detail)
                            <div class="card question-card {{ $index == 0 ? 'active' : '' }}" id="question-{{ $index }}" data-question-id="{{ $detail->question_id }}">
                                <div class="card-header">
                                    <h4>@lang('lang.question') {{ $index + 1 }} / {{ $exam->total_questions }}</h4>
                                </div>
                                <div class="card-body">
                                    <h3 class="mb-4">{{ $detail->question->title }}</h3>
                                    
                                    <input type="hidden" name="time_spent[{{ $detail->question_id }}]" id="time-spent-{{ $detail->question_id }}" value="0">

                                    <div class="answers-list">
                                        @foreach($detail->question->answers as $ansIndex => $answer)
                                            <div class="radio mb-3">
                                                <label style="font-size: 18px; cursor: pointer;">
                                                    <input type="radio" 
                                                           name="answers[{{ $detail->question_id }}]" 
                                                           value="{{ $answer->id }}" 
                                                           onchange="markAnswered({{ $index }})"
                                                           {{ $detail->answer_id == $answer->id ? 'checked' : '' }}>
                                                    <span class="cr"><i class="cr-icon fa fa-circle"></i></span>
                                                    {{ $answer->title }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="card-footer text-right">
                                    @if($index > 0)
                                        <button type="button" class="btn btn-secondary" onclick="showQuestion({{ $index - 1 }})">@lang('lang.previous')</button>
                                    @endif
                                    
                                    @if($index < $exam->total_questions - 1)
                                        <button type="button" class="btn btn-primary" onclick="showQuestion({{ $index + 1 }})">@lang('lang.next')</button>
                                    @else
                                        <button type="button" class="btn btn-success" onclick="confirmSubmit()">@lang('lang.finish_exam')</button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Warnings Modal -->
    <div class="modal fade" id="warningModal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog" role="document">
            <div class="modal-content panel-warning">
                <div class="modal-header panel-heading">
                    <h4 class="modal-title">@lang('lang.warning')!</h4>
                </div>
                <div class="modal-body">
                    <p class="text-danger font-bold">@lang('lang.exam_security_warning')</p>
                    <p>@lang('lang.do_not_leave_page')</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-warning" data-dismiss="modal">@lang('lang.i_understand')</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    // Time Tracking per Question
    let timeSpent = {};
    
    @foreach($exam->details as $detail)
        timeSpent[{{ $detail->question_id }}] = {{ $detail->time_spent_seconds ?? 0 }};
    @endforeach

    function trackTime() {
        const activeCard = document.querySelector('.question-card.active');
        if (activeCard && !document.hidden) {
            const questionId = activeCard.getAttribute('data-question-id');
            if (questionId) {
                timeSpent[questionId] = (timeSpent[questionId] || 0) + 1;
                document.getElementById('time-spent-' + questionId).value = timeSpent[questionId];
            }
        }
    }
    
    setInterval(trackTime, 1000);

    // Timer Logic
    let remainingSeconds = {{ $remainingSeconds }};
    const timerDisplay = document.getElementById('timer-display');
    
    function updateTimer() {
        if (remainingSeconds <= 0) {
            submitExam();
            return;
        }
        
        const minutes = Math.floor(remainingSeconds / 60);
        const seconds = remainingSeconds % 60;
        
        timerDisplay.textContent = 
            (minutes < 10 ? '0' : '') + minutes + ':' + 
            (seconds < 10 ? '0' : '') + seconds;
            
        remainingSeconds--;
    }
    
    setInterval(updateTimer, 1000);
    updateTimer(); // Initial call

    // Navigation Logic
    function showQuestion(index) {
        // Hide all
        $('.question-card').removeClass('active');
        // Show target
        $('#question-' + index).addClass('active');
        
        // Update nav buttons
        $('.nav-btn').removeClass('active');
        $('#nav-btn-' + index).addClass('active');
    }

    function markAnswered(index) {
        $('#nav-btn-' + index).addClass('answered');
    }

    function confirmSubmit() {
        if(confirm("@lang('lang.are_you_sure_submit_exam')")) {
            submitExam();
        }
    }

    function submitExam() {
        window.onbeforeunload = null; // Disable warning
        document.getElementById('exam-form').submit();
    }

    // Security Features
    // 1. Prevent Right Click
    document.addEventListener('contextmenu', event => event.preventDefault());

    // 2. Prevent Refresh/Back Warning
    window.onbeforeunload = function() {
        return "@lang('lang.exam_leave_warning')";
    };

    // 3. Tab Switching Detection
    function logViolation(type) {
        $.ajax({
            url: "{{ route('site.my_courses.exam.log_violation', [$exam->recorded_course_id]) }}",
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                attempt_id: {{ $exam->id }},
                type: type
            },
            success: function(response) {
                console.log('Violation logged');
            }
        });
    }

    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            $('#warningModal').modal('show');
            logViolation('tab_switch_or_minimize');
        }
    });

    // Check initial answers (if resuming)
    $(document).ready(function() {
        $('input[type=radio]:checked').each(function() {
            // Extract index from name or traverse up
            // simpler:
        });
        // We can just loop through details count in php and check if answer_id is set
        @foreach($exam->details as $index => $detail)
            @if($detail->answer_id)
                markAnswered({{ $index }});
            @endif
        @endforeach
    });

</script>
@endsection
