@extends('layouts.system.master')
@section('title', __('lang.recorded_courses') . ' - ' . __('lang.exam'))
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">@lang('lang.recorded_courses') - @lang('lang.exam_management')</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <a href="{{ route('admin.recorded_courses.exam.preview', $course->id) }}" class="btn btn-warning" target="_blank">@lang('lang.preview')</a>
            <a href="{{ route('admin.recorded_courses.exam.reports', $course->id) }}" class="btn btn-info">@lang('lang.reports')</a>
            <a href="{{ route('admin.recorded_courses.index') }}" class="btn btn-secondary">@lang('lang.back')</a>
        </div>
    </div>

    <!-- Exam Settings -->
    <div class="card">
        <div class="card-header">
            <h4>@lang('lang.exam_settings')</h4>
        </div>
        <div class="card-body">
            @include('layouts.system.alert')
            <form method="post" action="{{ route('admin.recorded_courses.exam.update_settings', $course->id) }}">
                {{ csrf_field() }}
                <div class="form-group row">
                    <div class="col-md-4">
                        <label>@lang('lang.exam_duration_minutes')</label>
                        <input type="number" name="exam_duration_minutes" class="form-control" value="{{ $course->exam_duration_minutes }}" required min="1">
                    </div>
                    <div class="col-md-4">
                        <label>@lang('lang.exam_questions_count')</label>
                        <input type="number" name="exam_questions_count" class="form-control" value="{{ $course->exam_questions_count }}" required min="1">
                        <small class="text-muted">@lang('lang.questions_count_note') (Total available: {{ $course->questions->count() }})</small>
                    </div>
                    <div class="col-md-4">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-primary btn-block">@lang('lang.save_settings')</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Add New Question -->
    <div class="card">
        <div class="card-header">
            <h4>@lang('lang.add_new_question')</h4>
        </div>
        <div class="card-body">
            <form method="post" action="{{ route('admin.recorded_courses.exam.questions.store', $course->id) }}">
                {{ csrf_field() }}
                <div class="form-group">
                    <label>@lang('lang.question_title')</label>
                    <textarea name="title" class="form-control" required rows="2"></textarea>
                </div>

                <label>@lang('lang.answers')</label>
                <div id="answers-container">
                    @for($i = 0; $i < 4; $i++)
                    <div class="input-group mb-2">
                        <div class="input-group-prepend">
                            <div class="input-group-text">
                                <input type="radio" name="correct_answer_index" value="{{ $i }}" required {{ $i == 0 ? 'checked' : '' }}>
                            </div>
                        </div>
                        <input type="text" name="answers[{{ $i }}][title]" class="form-control" placeholder="@lang('lang.answer') {{ $i + 1 }}" required>
                    </div>
                    @endfor
                </div>
                
                <button type="submit" class="btn btn-success mt-3">@lang('lang.add_question')</button>
            </form>
        </div>
    </div>

    <!-- Questions List -->
    <div class="card">
        <div class="card-header">
            <h4>@lang('lang.questions_list') ({{ $course->questions->count() }})</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>@lang('lang.question')</th>
                            <th>@lang('lang.answers')</th>
                            <th>@lang('lang.actions')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($course->questions as $index => $question)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $question->title }}</td>
                            <td>
                                <ul class="list-unstyled">
                                    @foreach($question->answers as $answer)
                                        <li class="{{ $answer->is_correct ? 'text-success font-weight-bold' : '' }}">
                                            {{ $answer->title }}
                                            @if($answer->is_correct) <i class="fa fa-check"></i> @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td>
                                <button type="button" class="btn btn-primary btn-sm" onclick='editQuestion(@json($question))'>
                                    <i class="fa fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.recorded_courses.exam.questions.delete', $course->id) }}" method="POST" onsubmit="return confirm('@lang('lang.are_you_sure')');" style="display:inline;">
                                    {{ csrf_field() }}
                                    <input type="hidden" name="question_id" value="{{ $question->id }}">
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Edit Question Modal -->
    <div class="modal fade" id="editQuestionModal" tabindex="-1" role="dialog" aria-labelledby="editQuestionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form method="post" action="{{ route('admin.recorded_courses.exam.questions.update', $course->id) }}" id="editQuestionForm">
                    {{ csrf_field() }}
                    <input type="hidden" name="question_id" id="edit_question_id">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editQuestionModalLabel">@lang('lang.edit_question')</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('lang.question_title')</label>
                            <textarea name="title" id="edit_title" class="form-control" required rows="2"></textarea>
                        </div>
                        <div class="form-group">
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" name="is_active" id="edit_is_active" value="1"> @lang('lang.active')
                                </label>
                            </div>
                        </div>

                        <label>@lang('lang.answers')</label>
                        <div id="edit_answers_container">
                            <!-- Populated by JS -->
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">@lang('lang.close')</button>
                        <button type="submit" class="btn btn-primary">@lang('lang.save_changes')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    function editQuestion(question) {
        $('#edit_question_id').val(question.id);
        $('#edit_title').val(question.title);
        $('#edit_is_active').prop('checked', question.is_active == 1);
        
        var answersHtml = '';
        question.answers.forEach(function(answer) {
            answersHtml += `
                <div class="input-group mb-2">
                    <div class="input-group-prepend">
                        <div class="input-group-text">
                            <input type="radio" name="correct_answer_id" value="${answer.id}" required ${answer.is_correct ? 'checked' : ''}>
                        </div>
                    </div>
                    <input type="text" name="answers[${answer.id}]" class="form-control" value="${answer.title}" required>
                </div>
            `;
        });
        
        $('#edit_answers_container').html(answersHtml);
        $('#editQuestionModal').modal('show');
    }
</script>
@endsection
