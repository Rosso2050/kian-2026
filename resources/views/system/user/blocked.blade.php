@extends('layouts.system.master')
@section('title', __('lang.blocked_users_manage'))
@section('content')
    <div class="row page-titles">
        <div class="col-md-7 align-self-center">
            <h4 class="text-themecolor">@lang('lang.blocked_users_manage')</h4>
            <small class="text-muted">@lang('lang.blocked_users_manage_help')</small>
        </div>
        <div class="col-md-5 align-self-center text-right">
            <a href="{{ route('users_admin.index') }}" class="btn btn-outline-primary">
                <i class="fa fa-users"></i> @lang('lang.users')
            </a>
        </div>
    </div>

    <div class="card">
        @include('layouts.system.alert')
        <div class="card-body">
            <h5 class="card-title">@lang('lang.search_filters')</h5>
            <form method="get" action="{{ route('users_admin.blocked') }}">
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>IR / @lang('lang.ref_id')</label>
                            <input type="text" name="ref_id" class="form-control" value="{{ request('ref_id') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>@lang('lang.fullname')</label>
                            <input type="text" name="fullname" class="form-control" value="{{ request('fullname') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>@lang('lang.mobile')</label>
                            <input type="text" name="mobile" class="form-control" value="{{ request('mobile') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>@lang('lang.national_id')</label>
                            <input type="text" name="national_id" class="form-control" value="{{ request('national_id') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>@lang('lang.email')</label>
                            <input type="text" name="email" class="form-control" value="{{ request('email') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-search"></i> @lang('lang.search')
                                </button>
                                <a href="{{ route('users_admin.blocked') }}" class="btn btn-secondary">
                                    @lang('lang.reset_filters')
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                    <tr>
                        <th>@lang('lang.team') / IR</th>
                        <th>@lang('lang.fullname') / NID</th>
                        <th>@lang('lang.mobile') / @lang('lang.email')</th>
                        <th>@lang('lang.join_date')</th>
                        <th>Upline</th>
                        <th>@lang('lang.actions')</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($users as $user)
                        <tr style="background-color:#f8d7da;">
                            <td>
                                <b>{{ optional($user->team)->title ?? '-' }}</b>
                                <br>{{ $user->ref_id }}
                            </td>
                            <td>
                                {{ \Illuminate\Support\Str::limit($user->fullname, 30, '..') }}
                                <br><small>{{ $user->national_id }}</small>
                            </td>
                            <td>
                                <b>{{ $user->mobile }}</b>
                                <br><small>{{ $user->email }}</small>
                            </td>
                            <td><small>{{ $user->timestamp ?? $user->created_at }}</small></td>
                            <td>
                                {{ optional($user->referrer)->ref_id }}
                                <br>{{ \Illuminate\Support\Str::limit(optional($user->referrer)->fullname ?? '', 20, '..') }}
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-primary dropdown-toggle" type="button" data-toggle="dropdown">
                                        <i class="fa fa-cog"></i> @lang('lang.actions')
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-right">
                                        @if($user->ref_id)
                                            <li>
                                                <a target="_blank" href="{{ route('users_admin.show', $user->ref_id) }}">
                                                    User Admin
                                                </a>
                                            </li>
                                        @endif
                                        <li>
                                            <a target="_blank" href="{{ route('users_admin.profile', $user->id) }}">
                                                @lang('lang.profile')
                                            </a>
                                        </li>
                                        <li>
                                            <a class="text-success"
                                               onclick="return confirm('Confirm ?')"
                                               href="{{ route('users_admin.block', [$user->id, 0]) }}">
                                                @lang('lang.Unblock')
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">@lang('lang.no_data')</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            {{ $users->links() }}
        </div>
    </div>
@endsection
