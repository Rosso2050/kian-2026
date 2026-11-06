@extends('layouts.system.master')
@section('title', __('lang.annual_expired_users_report'))

@section('content')
    <section class="content">
        @include('layouts.system.alert')

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                <h3 class="card-title mb-0">{{ __('lang.annual_expired_users_report') }}</h3>
                <div class="d-flex flex-wrap mt-2 mt-md-0">
                    <span class="badge badge-warning px-3 py-2 mr-2 mb-1" style="font-size:0.95rem;">
                        {{ __('lang.users_need_renew_count') }}: {{ number_format((int) $totalUsersNeedRenew) }}
                    </span>
                    <span class="badge badge-danger px-3 py-2 mb-1" style="font-size:0.95rem;">
                        {{ __('lang.annual_renew_due_amount_total') }}: {{ number_format($totalDueAmount, 2) }} @lang('lang.egp')
                    </span>
                </div>
            </div>
            <div class="card-body">
                <form method="get" class="mb-3">
                    <div class="row">
                        <div class="col-md-3">
                            <label>{{ __('lang.ref_id') }}</label>
                            <input type="text" name="ref_id" value="{{ $filters['ref_id'] ?? '' }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label>{{ __('lang.fullname') }}</label>
                            <input type="text" name="fullname" value="{{ $filters['fullname'] ?? '' }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label>{{ __('lang.mobile') }}</label>
                            <input type="text" name="mobile" value="{{ $filters['mobile'] ?? '' }}" class="form-control">
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button class="btn btn-primary btn-block" type="submit">
                                <i class="fa fa-search"></i> {{ __('lang.search') }}
                            </button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('lang.fullname') }}</th>
                            <th>{{ __('lang.ref_id') }}</th>
                            <th>{{ __('lang.mobile') }}</th>
                            <th class="text-center">{{ __('lang.years_need_renew') }}</th>
                            <th class="text-right">{{ __('lang.annual_renew_due_amount') }}</th>
                            <th>{{ __('lang.actions') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($users as $index => $user)
                            <tr>
                                <td>{{ ($users->currentPage() - 1) * $users->perPage() + $index + 1 }}</td>
                                <td>{{ $user->fullname }}</td>
                                <td>{{ $user->ref_id }}</td>
                                <td>{{ $user->mobile }}</td>
                                <td class="text-center">
                                    <span class="badge badge-warning px-3 py-2" style="font-size:0.9rem;font-weight:600;">
                                        {{ (int) ($user->years_need_renew ?? 0) }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <span class="badge badge-pill badge-danger px-3 py-2" style="font-size:0.9rem;font-weight:600;">
                                        {{ number_format((float) ($user->due_amount ?? 0), 2) }}
                                    </span>
                                    <div class="text-muted small mt-1">
                                        @if((float) ($user->renewal_fee_per_year ?? 0) > 0 && (int) ($user->years_need_renew ?? 0) > 0)
                                            ({{ number_format((float) $user->renewal_fee_per_year, 2) }} @lang('lang.egp') × {{ (int) $user->years_need_renew }})
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($user->ref_id)
                                        <a class="btn btn-sm btn-dark" target="_blank"
                                           href="{{ route('users_admin.show', $user->ref_id) }}">
                                            {{ __('lang.view') }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">{{ __('lang.no_data') }}</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </section>
@endsection
