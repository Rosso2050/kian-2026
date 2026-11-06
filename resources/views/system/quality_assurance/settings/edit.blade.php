@extends('layouts.system.master')
@section('title', __('lang.qa_edit_question'))

@section('content')
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">{{ __('lang.qa_edit_question') }}</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <a href="{{ route('admin.qa.settings.index') }}" class="btn btn-secondary">{{ __('lang.back') }}</a>
        </div>
    </div>

    <div class="card">
        @include('layouts.system.alert')
        <div class="card-body">
            <form method="POST" action="{{ route('admin.qa.settings.update', ['id' => $question->id]) }}">
                @csrf
                <div class="form-group">
                    <label>{{ __('lang.qa_question') }}</label>
                    <textarea name="question_text" class="form-control" rows="3" required>{{ old('question_text', $question->question_text) }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>{{ __('lang.qa_answer_type') }}</label>
                            <select name="answer_type" class="form-control" id="qa-answer-type">
                                @foreach($answerTypes as $typeKey => $typeLabel)
                                    <option value="{{ $typeKey }}" {{ old('answer_type', $question->answer_type ?: 'multiple_choice') === $typeKey ? 'selected' : '' }}>{{ $typeLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>{{ __('lang.qa_place_to_show') }}</label>
                            <select name="show_on" class="form-control">
                                @foreach($showOnOptions as $showKey => $showLabel)
                                    <option value="{{ $showKey }}" {{ old('show_on', $question->show_on ?: 'new') === $showKey ? 'selected' : '' }}>{{ $showLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>{{ __('lang.qa_sort_order') }}</label>
                            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $question->sort_order) }}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>{{ __('lang.qa_status') }}</label>
                            <select name="is_active" class="form-control">
                                <option value="1" {{ (int)old('is_active', $question->is_active) === 1 ? 'selected' : '' }}>{{ __('lang.qa_active') }}</option>
                                <option value="0" {{ (int)old('is_active', $question->is_active) === 0 ? 'selected' : '' }}>{{ __('lang.qa_inactive') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group" id="qa-max-score-group">
                            <label>{{ __('lang.qa_max_score') }} / 10</label>
                            <input type="number" step="0.01" min="0" max="10" name="max_score" class="form-control" value="{{ old('max_score', $question->max_score ?: 10) }}">
                        </div>
                    </div>
                </div>

                <div id="qa-options-block">
                    @for($i = 0; $i < 4; $i++)
                        @php $option = $question->options[$i] ?? null; @endphp
                        <div class="border rounded p-3 mb-2">
                            <input type="hidden" name="options[{{ $i }}][id]" value="{{ $option->id ?? '' }}">
                            <div class="form-group">
                                <label>{{ __('lang.qa_option') }} {{ $i + 1 }}</label>
                                <input type="text" name="options[{{ $i }}][option_text]" class="form-control qa-option-input" value="{{ old('options.' . $i . '.option_text', $option->option_text ?? '') }}" {{ $i === 0 ? 'required' : '' }}>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label>{{ __('lang.qa_score') }}</label>
                                    <input type="number" step="0.01" name="options[{{ $i }}][score]" class="form-control" value="{{ old('options.' . $i . '.score', $option->score ?? 0) }}" {{ $i === 0 ? 'required' : '' }}>
                                </div>
                                <div class="col-md-6">
                                    <label>{{ __('lang.qa_sort_order') }}</label>
                                    <input type="number" name="options[{{ $i }}][sort_order]" class="form-control" value="{{ old('options.' . $i . '.sort_order', $option->sort_order ?? ($i + 1)) }}">
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>

                <button type="submit" class="btn btn-success">{{ __('lang.save') }}</button>
            </form>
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
