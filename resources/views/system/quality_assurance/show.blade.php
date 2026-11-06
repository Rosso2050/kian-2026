@extends('layouts.system.master')
@section('title', __('lang.qa_customer_details'))

@section('content')
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">{{ __('lang.qa_customer_details') }}</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <a href="{{ url()->previous() }}" class="btn btn-secondary">{{ __('lang.back') }}</a>
        </div>
    </div>

    <div class="card">
        @include('layouts.system.alert')
        <div class="card-body">
            <style>
                .qa-hero {
                    border-radius: 16px;
                    overflow: hidden;
                    border: 1px solid rgba(15, 23, 42, 0.08);
                    box-shadow: 0 14px 42px rgba(15, 23, 42, 0.08);
                    margin-bottom: 20px;
                }
                .qa-hero-top {
                    height: 7px;
                    background: linear-gradient(90deg, #0ea5e9, #6366f1, #f59e0b);
                }
                .qa-stat-card {
                    border-radius: 14px;
                    border: 1px solid rgba(15, 23, 42, 0.08);
                    background: #f8fafc;
                    height: 100%;
                }
                .qa-section {
                    border: 1px solid rgba(15, 23, 42, 0.08);
                    border-radius: 14px;
                    margin-bottom: 20px;
                }
                .qa-section .card-header {
                    font-weight: 900;
                }
            </style>

            <div class="qa-hero">
                <div class="qa-hero-top"></div>
                <div class="p-4">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="qa-stat-card p-3">
                                <div class="text-muted">{{ __('lang.qa_status') }}</div>
                                <div class="h4 mb-0">{{ $statuses[$status] ?? $status }}</div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="qa-stat-card p-3">
                                <div class="text-muted">{{ __('lang.qa_customer_score') }}</div>
                                <div class="h4 mb-0">{{ number_format((float)(optional($record)->client_score ?? 0), 2) }}</div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="qa-stat-card p-3">
                                <div class="text-muted">{{ __('lang.qa_sponsor_score') }}</div>
                                <div class="h4 mb-0">{{ number_format((float)$sponsorQualityScore, 2) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="card qa-section">
                        <div class="card-header">{{ __('lang.qa_customer_information') }}</div>
                        <div class="card-body">
                            <table class="table table-sm table-bordered mb-0">
                                <tr>
                                    <th>{{ __('lang.qa_full_name') }}</th>
                                    <td>{{ $user->fullname }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('lang.qa_ref_id') }}</th>
                                    <td>{{ $user->ref_id }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('lang.qa_mobile') }}</th>
                                    <td>{{ $user->mobile }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card qa-section">
                        <div class="card-header">{{ __('lang.qa_purchase_information') }}</div>
                        <div class="card-body">
                            <table class="table table-sm table-bordered mb-0">
                                <tr>
                                    <th>{{ __('lang.qa_purchase_date') }}</th>
                                    <td>{{ $customer->purchase_date ? \Carbon\Carbon::parse($customer->purchase_date)->format('Y-m-d') : '-' }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('lang.qa_order_id') }}</th>
                                    <td>{{ $customer->order_id ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('lang.products') }}</th>
                                    <td>
                                        @if($order && $order->items->count())
                                            @foreach($order->items as $item)
                                                @if($item->product && (int)($item->product->product_cat ?? 0) === 8)
                                                    <div>{{ getDataOfLang($item->product->name) }}</div>
                                                @endif
                                            @endforeach
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card qa-section">
                        <div class="card-header">{{ __('lang.qa_sponsor_information') }}</div>
                        <div class="card-body">
                            <table class="table table-sm table-bordered mb-0">
                                <tr>
                                    <th>{{ __('lang.qa_full_name') }}</th>
                                    <td>{{ optional($user->referrer)->fullname ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('lang.qa_ref_id') }}</th>
                                    <td>{{ optional($user->referrer)->ref_id ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('lang.qa_mobile') }}</th>
                                    <td>{{ optional($user->referrer)->mobile ?: '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card qa-section">
                <div class="card-header">{{ __('lang.qa_recordings') }}</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3 h-100">
                                <h5>{{ __('lang.qa_initial_recording') }}</h5>
                                @if($record && $record->initial_voice_record)
                                    <audio controls src="{{ asset('uploads/voice_recordings/' . $record->initial_voice_record) }}" class="w-100 mb-2"></audio>
                                    <div class="text-muted">{{ __('lang.qa_call_date') }}: {{ optional(optional($record)->initial_call_date)->format('Y-m-d') ?: optional($record)->initial_call_date }}</div>
                                    <div class="text-muted">{{ __('lang.qa_uploaded_by') }}: {{ optional($record->initialUploadedByAdmin)->fullname ?: '-' }}</div>
                                @else
                                    <div class="alert alert-light">{{ __('lang.qa_no_recording') }}</div>
                                @endif

                                @can('ضمان الجودة')
                                    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.qa.upload', ['userId' => $user->id, 'type' => 'initial']) }}">
                                        @csrf
                                        <div class="form-group">
                                            <label>{{ __('lang.qa_call_date') }}</label>
                                            <input type="date" name="call_date" class="form-control" required value="{{ optional(optional($record)->initial_call_date)->format('Y-m-d') }}">
                                        </div>
                                        <div class="form-group">
                                            <label>{{ __('lang.qa_upload_recording') }}</label>
                                            <input type="file" name="recording" class="form-control" required>
                                        </div>
                                        <button class="btn btn-info">{{ __('lang.qa_upload_recording') }}</button>
                                    </form>
                                @endcan
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3 h-100">
                                <h5>{{ __('lang.qa_followup_recording') }}</h5>
                                @if($record && $record->followup_voice_record)
                                    <audio controls src="{{ asset('uploads/voice_recordings/' . $record->followup_voice_record) }}" class="w-100 mb-2"></audio>
                                    <div class="text-muted">{{ __('lang.qa_call_date') }}: {{ optional(optional($record)->followup_call_date)->format('Y-m-d') ?: optional($record)->followup_call_date }}</div>
                                    <div class="text-muted">{{ __('lang.qa_uploaded_by') }}: {{ optional($record->followupUploadedByAdmin)->fullname ?: '-' }}</div>
                                @else
                                    <div class="alert alert-light">{{ __('lang.qa_no_recording') }}</div>
                                @endif

                                @can('ضمان الجودة')
                                    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.qa.upload', ['userId' => $user->id, 'type' => 'followup']) }}">
                                        @csrf
                                        <div class="form-group">
                                            <label>{{ __('lang.qa_call_date') }}</label>
                                            <input type="date" name="call_date" class="form-control" required value="{{ optional(optional($record)->followup_call_date)->format('Y-m-d') }}">
                                        </div>
                                        <div class="form-group">
                                            <label>{{ __('lang.qa_upload_recording') }}</label>
                                            <input type="file" name="recording" class="form-control" required>
                                        </div>
                                        <button class="btn btn-warning text-dark">{{ __('lang.qa_upload_recording') }}</button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card qa-section">
                <div class="card-header">{{ __('lang.qa_note') }}</div>
                <div class="card-body">
                    @can('ضمان الجودة')
                        <form method="POST" action="{{ route('admin.qa.note.save', ['userId' => $user->id]) }}">
                            @csrf
                            <div class="form-group">
                                <textarea name="note" class="form-control" rows="4" placeholder="{{ __('lang.qa_note_placeholder') }}">{{ old('note', optional($record)->note) }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-info">{{ __('lang.qa_save_note') }}</button>
                        </form>
                    @else
                        <div class="text-muted">{{ optional($record)->note ?: '-' }}</div>
                    @endcan
                </div>
            </div>

            <div class="card qa-section">
                <div class="card-header">{{ __('lang.qa_evaluation') }}</div>
                <div class="card-body">
                    @if($allQuestions->count() === 0)
                        <div class="alert alert-info">{{ __('lang.qa_no_questions_notice') }}</div>
                    @elseif($questions->count() === 0 && $allowsPartial)
                        <div class="alert alert-success">{{ __('lang.qa_all_questions_answered') }}</div>
                    @elseif(auth()->user()->can('ضمان الجودة') && $questions->count() > 0)
                        <form method="POST" action="{{ route('admin.qa.evaluation.save', ['userId' => $user->id]) }}">
                            @csrf
                            @foreach($questions as $question)
                                <div class="border rounded p-3 mb-3">
                                    <div class="font-weight-bold mb-2">
                                        {{ $question->sort_order }}. {{ $question->question_text }}
                                        <span class="badge badge-secondary">{{ $showOnOptions[$question->show_on ?? 'new'] ?? $question->show_on }}</span>
                                    </div>

                                    @if($question->isFreeText())
                                        <div class="form-group">
                                            <label>{{ __('lang.qa_free_text_answer') }}</label>
                                            <textarea name="free_text_answers[{{ $question->id }}][text]" class="form-control" rows="3" required>{{ old('free_text_answers.' . $question->id . '.text', $freeTextAnswers[$question->id]['text'] ?? '') }}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label>{{ __('lang.qa_score') }} / {{ number_format((float)($question->max_score ?: 10), 2) }}</label>
                                            <input type="number"
                                                   step="0.01"
                                                   min="0"
                                                   max="{{ (float)($question->max_score ?: 10) }}"
                                                   name="free_text_answers[{{ $question->id }}][score]"
                                                   class="form-control"
                                                   required
                                                   value="{{ old('free_text_answers.' . $question->id . '.score', $freeTextAnswers[$question->id]['score'] ?? '') }}">
                                        </div>
                                    @else
                                        <div class="row">
                                            @foreach($question->options as $option)
                                                <div class="col-md-6 mb-2">
                                                    <label class="d-block border rounded p-2">
                                                        <input type="radio"
                                                               name="answers[{{ $question->id }}]"
                                                               value="{{ $option->id }}"
                                                               {{ (int)($selectedAnswers[$question->id] ?? 0) === (int)$option->id ? 'checked' : '' }}
                                                               required>
                                                        {{ $option->option_text }}
                                                        <span class="badge badge-info">{{ number_format((float)$option->score, 2) }}</span>
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                            <button type="submit" class="btn btn-success">{{ __('lang.qa_save_evaluation') }}</button>
                        </form>
                    @endif

                    @if($record && $record->answers->count())
                        <div class="table-responsive mt-4">
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th>{{ __('lang.qa_question') }}</th>
                                    <th>{{ __('lang.qa_answer') }}</th>
                                    <th>{{ __('lang.qa_score') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($record->answers as $answer)
                                    <tr>
                                        <td>{{ optional($answer->question)->question_text }}</td>
                                        <td>
                                            @if($answer->answer_text)
                                                {{ $answer->answer_text }}
                                            @else
                                                {{ optional($answer->selectedOption)->option_text }}
                                            @endif
                                        </td>
                                        <td>{{ number_format((float)$answer->score, 2) }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
