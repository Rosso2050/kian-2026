@extends('layouts.system.master')
@section('title', __('lang.recorded_courses') . ' - ' . __('lang.users'))
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">@lang('lang.recorded_courses') - @lang('lang.users')</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <a href="{{ route('admin.recorded_courses.index') }}" class="btn btn-secondary">@lang('lang.back')</a>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <form action="{{ route('admin.recorded_courses.users') }}" method="GET" class="form-inline">
                <div class="form-group mr-2 mb-2">
                    <select name="recorded_course_id" class="form-control select2">
                        <option value="">@lang('lang.all_courses')</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ request('recorded_course_id') == $course->id ? 'selected' : '' }}>
                                {{ getDataOfLang($course->title) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mr-2 mb-2">
                    <input type="text" name="search" class="form-control" placeholder="@lang('lang.name') / @lang('lang.mobile') / @lang('lang.ref_id')" value="{{ request('search') }}" style="width: 250px;">
                </div>
                <div class="form-group mr-2 mb-2">
                    <input type="date" name="date_from" class="form-control" placeholder="@lang('lang.date_from')" value="{{ request('date_from') }}" title="@lang('lang.date_from')">
                </div>
                <div class="form-group mr-2 mb-2">
                    <input type="date" name="date_to" class="form-control" placeholder="@lang('lang.date_to')" value="{{ request('date_to') }}" title="@lang('lang.date_to')">
                </div>
                <button type="submit" class="btn btn-primary mb-2">@lang('lang.search')</button>
                <a href="{{ route('admin.recorded_courses.users') }}" class="btn btn-warning mb-2 ml-2">@lang('lang.reset')</a>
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
                        <th>@lang('lang.course')</th>
                        <th>@lang('lang.date')</th>
                        <th>@lang('lang.contact_attempt_proof')</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($users as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                {{ $item->user->fullname }}<br>
                                <small>{{ $item->user->mobile }}</small><br>
                                <small>Ref: {{ $item->user->ref_id }}</small>
                            </td>
                            <td>{{ getDataOfLang($item->recordedCourse->title) }}</td>
                            <td>{{ $item->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                @php
                                    $proofsCount = $item->contactProofs ? $item->contactProofs->count() : 0;
                                @endphp
                                <a href="javascript:void(0);"
                                   id="proof-btn-{{ $item->id }}"
                                   onclick="recorded_course_contact_proof_draw({{ $item->id }})"
                                   class="btn btn-sm {{ $proofsCount > 0 ? 'btn-danger' : 'btn-info' }}" style="white-space: nowrap;">
                                    <i class="fa fa-camera"></i> @lang('lang.contact_attempt_proof')
                                    <span class="badge badge-light" id="proof-count-{{ $item->id }}" style="font-size: 11px;">{{ $proofsCount }}</span>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                {{ $users->appends(request()->except('page'))->links() }}
            </div>
        </div>
    </div>
@endsection
