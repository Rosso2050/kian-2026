@extends('layouts.system.master')
@section('title', __('lang.qa_settings'))

@section('content')
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">{{ __('lang.qa_settings') }}</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <a href="{{ route('admin.qa.index') }}" class="btn btn-secondary">{{ __('lang.back') }}</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-5">
            <div class="card">
                @include('layouts.system.alert')
                <div class="card-header">
                    <h5 class="mb-0">{{ __('lang.qa_add_question') }}</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.qa.settings.store') }}" id="qa-add-question-form">
                        @csrf
                        <div class="form-group">
                            <label>{{ __('lang.qa_question') }}</label>
                            <textarea name="question_text" class="form-control" rows="3" required>{{ old('question_text') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>{{ __('lang.qa_answer_type') }}</label>
                            <select name="answer_type" class="form-control" id="qa-answer-type">
                                @foreach($answerTypes as $typeKey => $typeLabel)
                                    <option value="{{ $typeKey }}" {{ old('answer_type', 'multiple_choice') === $typeKey ? 'selected' : '' }}>{{ $typeLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>{{ __('lang.qa_place_to_show') }}</label>
                            <select name="show_on" class="form-control">
                                @foreach($showOnOptions as $showKey => $showLabel)
                                    <option value="{{ $showKey }}" {{ old('show_on', 'new') === $showKey ? 'selected' : '' }}>{{ $showLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group" id="qa-max-score-group" style="display:none;">
                            <label>{{ __('lang.qa_max_score') }} / 10</label>
                            <input type="number" step="0.01" min="0" max="10" name="max_score" class="form-control" value="{{ old('max_score', 10) }}">
                        </div>
                        <div class="form-group">
                            <label>{{ __('lang.qa_sort_order') }}</label>
                            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}">
                        </div>
                        <div class="form-group">
                            <label>{{ __('lang.qa_status') }}</label>
                            <select name="is_active" class="form-control">
                                <option value="1">{{ __('lang.qa_active') }}</option>
                                <option value="0">{{ __('lang.qa_inactive') }}</option>
                            </select>
                        </div>

                        <div id="qa-options-block">
                            @for($i = 0; $i < 4; $i++)
                                <div class="border rounded p-3 mb-2">
                                    <div class="form-group">
                                        <label>{{ __('lang.qa_option') }} {{ $i + 1 }}</label>
                                        <input type="text" name="options[{{ $i }}][option_text]" class="form-control qa-option-input" value="{{ old('options.' . $i . '.option_text') }}" {{ $i === 0 ? 'required' : '' }}>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label>{{ __('lang.qa_score') }}</label>
                                            <input type="number" step="0.01" name="options[{{ $i }}][score]" class="form-control" value="{{ old('options.' . $i . '.score', 0) }}" {{ $i === 0 ? 'required' : '' }}>
                                        </div>
                                        <div class="col-md-6">
                                            <label>{{ __('lang.qa_sort_order') }}</label>
                                            <input type="number" name="options[{{ $i }}][sort_order]" class="form-control" value="{{ old('options.' . $i . '.sort_order', $i + 1) }}">
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </div>

                        <button type="submit" class="btn btn-success">{{ __('lang.save') }}</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">{{ __('lang.qa_questions') }}</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('lang.qa_question') }}</th>
                                <th>{{ __('lang.qa_answer_type') }}</th>
                                <th>{{ __('lang.qa_place_to_show') }}</th>
                                <th>{{ __('lang.qa_status') }}</th>
                                <th>{{ __('lang.qa_sort_order') }}</th>
                                <th>{{ __('lang.actions') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($questions as $question)
                                <tr>
                                    <td>{{ $question->id }}</td>
                                    <td>
                                        <div class="font-weight-bold">{{ $question->question_text }}</div>
                                        @if($question->isFreeText())
                                            <small class="text-muted">{{ __('lang.qa_max_score') }}: {{ number_format((float)($question->max_score ?: 10), 2) }} / 10</small>
                                        @else
                                            <small class="text-muted">
                                                @foreach($question->options as $option)
                                                    <span class="badge badge-light">{{ $option->option_text }} = {{ number_format((float)$option->score, 2) }}</span>
                                                @endforeach
                                            </small>
                                        @endif
                                    </td>
                                    <td>{{ $answerTypes[$question->answer_type] ?? $question->answer_type }}</td>
                                    <td>{{ $showOnOptions[$question->show_on] ?? $question->show_on }}</td>
                                    <td>
                                        <span class="badge badge-{{ $question->is_active ? 'success' : 'secondary' }}">
                                            {{ $question->is_active ? __('lang.qa_active') : __('lang.qa_inactive') }}
                                        </span>
                                    </td>
                                    <td>{{ $question->sort_order }}</td>
                                    <td>
                                        <a href="{{ route('admin.qa.settings.edit', ['id' => $question->id]) }}" class="btn btn-sm btn-primary">
                                            {{ __('lang.edit') }}
                                        </a>
                                        <form method="POST" action="{{ route('admin.qa.settings.toggle', ['id' => $question->id]) }}" class="d-inline">
                                            @csrf
                                            <button class="btn btn-sm btn-warning">
                                                {{ $question->is_active ? __('lang.qa_disable_question') : __('lang.qa_enable_question') }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.qa.settings.destroy', ['id' => $question->id]) }}" class="d-inline" onsubmit="return confirm('{{ __('lang.are_you_sure') }}');">
                                            @csrf
                                            <button class="btn btn-sm btn-danger">{{ __('lang.delete') }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">{{ __('lang.no_data') }}</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $questions->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    (function () {
        var answerType = document.getElementById('qa-answer-type');
        var optionsBlock = document.getElementById('qa-options-block');
        var maxScoreGroup = document.getElementById('qa-max-score-group');
        var optionInputs = document.querySelectorAll('.qa-option-input');

        function toggleQuestionTypeFields() {
            var isFreeText = answerType.value === 'free_text';
            optionsBlock.style.display = isFreeText ? 'none' : 'block';
            maxScoreGroup.style.display = isFreeText ? 'block' : 'none';
            optionInputs.forEach(function (input, index) {
                input.required = !isFreeText && index === 0;
            });
        }

        answerType.addEventListener('change', toggleQuestionTypeFields);
        toggleQuestionTypeFields();
    })();
</script>
@endsection
