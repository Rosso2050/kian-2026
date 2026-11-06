@extends('layouts.system.master')
@section('title', __('lang.support_settings'))

@section('content')
    <div class="row page-titles">
        <div class="col-md-8">
            <h4 class="text-themecolor">{{ __('lang.support_settings') }}</h4>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('admin.support.index') }}" class="btn btn-default">{{ __('lang.support_tickets') }}</a>
            <form method="post" action="{{ route('admin.support.knowledge_base.rebuild') }}" style="display:inline-block;">
                @csrf
                <button class="btn btn-info">{{ __('lang.support_rebuild_kb') }}</button>
            </form>
        </div>
    </div>

    <form method="post" action="{{ route('admin.support.settings.update') }}">
        @csrf

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <label>{{ __('lang.support_first_response_sla') }}</label>
                        <input type="number" class="form-control" name="settings[first_response_sla_minutes]" value="{{ $setting->first_response_sla_minutes }}">
                    </div>
                    <div class="col-md-3">
                        <label>{{ __('lang.support_resolution_sla') }}</label>
                        <input type="number" class="form-control" name="settings[resolution_sla_minutes]" value="{{ $setting->resolution_sla_minutes }}">
                    </div>
                    <div class="col-md-2">
                        <label>{{ __('lang.support_auto_response') }}</label><br>
                        <label><input type="checkbox" name="settings[auto_response_enabled]" value="1" {{ $setting->auto_response_enabled ? 'checked' : '' }}> {{ __('lang.support_on') }}</label>
                    </div>
                    <div class="col-md-2">
                        <label>{{ __('lang.support_legacy_archive') }}</label><br>
                        <label><input type="checkbox" name="settings[legacy_archive_enabled]" value="1" {{ $setting->legacy_archive_enabled ? 'checked' : '' }}> {{ __('lang.support_on') }}</label>
                    </div>
                    <div class="col-md-2">
                        <label>{{ __('lang.support_default_priority') }}</label>
                        <select name="settings[default_priority]" class="form-control">
                            @foreach(['low','normal','high','urgent'] as $priority)
                                <option value="{{ $priority }}" {{ $setting->default_priority === $priority ? 'selected' : '' }}>{{ __('lang.support_priority_' . $priority) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body table-responsive">
                <h4>{{ __('lang.support_departments') }}</h4>
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>{{ __('lang.support_name_ar') }}</th>
                        <th>{{ __('lang.support_name_en') }}</th>
                        <th>{{ __('lang.support_order') }}</th>
                        <th>{{ __('lang.support_active_flag') }}</th>
                        <th>{{ __('lang.support_requires_week') }}</th>
                        <th>{{ __('lang.support_auto_response') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($departments as $department)
                        <tr>
                            <td><input class="form-control" name="departments[{{ $department->id }}][name_ar]" value="{{ $department->name_ar }}"></td>
                            <td><input class="form-control" name="departments[{{ $department->id }}][name_en]" value="{{ $department->name_en }}"></td>
                            <td style="width:100px;"><input class="form-control" type="number" name="departments[{{ $department->id }}][sort_order]" value="{{ $department->sort_order }}"></td>
                            <td style="width:90px;"><input type="checkbox" name="departments[{{ $department->id }}][is_active]" value="1" {{ $department->is_active ? 'checked' : '' }}></td>
                            <td style="width:120px;"><input type="checkbox" name="departments[{{ $department->id }}][requires_week]" value="1" {{ $department->requires_week ? 'checked' : '' }}></td>
                            <td style="width:120px;"><input type="checkbox" name="departments[{{ $department->id }}][automatic_response_enabled]" value="1" {{ $department->automatic_response_enabled ? 'checked' : '' }}></td>
                        </tr>
                        @foreach($department->subdepartments as $subdepartment)
                            <tr style="background:#fafafa;">
                                <td style="padding-left:30px;">↳ <input class="form-control" name="subdepartments[{{ $subdepartment->id }}][name_ar]" value="{{ $subdepartment->name_ar }}"></td>
                                <td><input class="form-control" name="subdepartments[{{ $subdepartment->id }}][name_en]" value="{{ $subdepartment->name_en }}"></td>
                                <td><input class="form-control" type="number" name="subdepartments[{{ $subdepartment->id }}][sort_order]" value="{{ $subdepartment->sort_order }}"></td>
                                <td><input type="checkbox" name="subdepartments[{{ $subdepartment->id }}][is_active]" value="1" {{ $subdepartment->is_active ? 'checked' : '' }}></td>
                                <td><input type="checkbox" name="subdepartments[{{ $subdepartment->id }}][requires_week]" value="1" {{ $subdepartment->requires_week ? 'checked' : '' }}></td>
                                <td><input type="checkbox" name="subdepartments[{{ $subdepartment->id }}][automatic_response_enabled]" value="1" {{ $subdepartment->automatic_response_enabled ? 'checked' : '' }}></td>
                            </tr>
                        @endforeach
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <button class="btn btn-primary">{{ __('lang.support_save_settings') }}</button>
    </form>
@endsection
