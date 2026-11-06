@extends('layouts.system.master')
@section('title', __('lang.recorded_courses') . ' - ' . __('lang.reports'))
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">@lang('lang.exam_reports') - {{ getDataOfLang($course->title) }}</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <a href="{{ route('admin.recorded_courses.index') }}" class="btn btn-secondary">@lang('lang.back')</a>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <form action="{{ route('admin.recorded_courses.exam.reports', $course->id) }}" method="GET" class="form-inline">
                <div class="form-group mr-2 mb-2">
                    <input type="text" name="user_name" class="form-control" placeholder="@lang('lang.user_name') / @lang('lang.mobile')" value="{{ request('user_name') }}">
                </div>
                <div class="form-group mr-2 mb-2">
                    <select name="status" class="form-control">
                        <option value="">@lang('lang.all_statuses')</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>@lang('lang.completed')</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>@lang('lang.in_progress')</option>
                        <option value="timeout" {{ request('status') == 'timeout' ? 'selected' : '' }}>@lang('lang.timeout')</option>
                    </select>
                </div>
                <div class="form-group mr-2 mb-2">
                    <input type="date" name="date_from" class="form-control" placeholder="@lang('lang.date_from')" value="{{ request('date_from') }}" title="@lang('lang.date_from')">
                </div>
                <div class="form-group mr-2 mb-2">
                    <input type="date" name="date_to" class="form-control" placeholder="@lang('lang.date_to')" value="{{ request('date_to') }}" title="@lang('lang.date_to')">
                </div>
                <div class="form-group mr-2 mb-2">
                    <input type="number" name="min_score" class="form-control" placeholder="@lang('lang.min_score')" value="{{ request('min_score') }}" style="width: 100px;">
                </div>
                <div class="form-group mr-2 mb-2">
                    <input type="number" name="max_score" class="form-control" placeholder="@lang('lang.max_score')" value="{{ request('max_score') }}" style="width: 100px;">
                </div>
                <button type="submit" class="btn btn-primary mb-2">@lang('lang.search')</button>
                <a href="{{ route('admin.recorded_courses.exam.reports', $course->id) }}" class="btn btn-warning mb-2 ml-2">@lang('lang.reset')</a>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>@lang('lang.user')</th>
                        <th>@lang('lang.score')</th>
                        <th>@lang('lang.status')</th>
                        <th>@lang('lang.date')</th>
                        <th>@lang('lang.actions')</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($exams as $index => $exam)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                {{ $exam->user->fullname }}<br>
                                <small>{{ $exam->user->mobile }}</small>
                            </td>
                            <td>
                                {{ $exam->score }} / {{ $exam->total_questions }}
                                <br>
                                <small>({{ number_format(($exam->score / $exam->total_questions) * 100, 1) }}%)</small>
                            </td>
                            <td>
                                @if($exam->is_completed)
                                    <span class="badge badge-success">@lang('lang.completed')</span>
                                @else
                                    <span class="badge badge-warning">@lang('lang.in_progress')</span>
                                @endif
                            </td>
                            <td>{{ $exam->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.recorded_courses.exam.report_details', [$course->id, $exam->id]) }}" class="btn btn-sm btn-primary">
                                    @lang('lang.details')
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                {{ $exams->links() }}
            </div>
        </div>
    </div>
@endsection
