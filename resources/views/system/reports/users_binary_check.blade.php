@extends('layouts.system.master')
@section('title', __('lang.users_binary_check_report'))

@section('content')
    <section class="content">
        @include('layouts.system.alert')

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('lang.users_binary_check_report') }}</h3>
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
                        <div class="col-md-3">
                            <label>{{ __('lang.binary_check_amount') }}</label>
                            <div class="d-flex">
                                <input type="number" step="0.01" min="0" name="check_amount_min"
                                       value="{{ $filters['check_amount_min'] ?? '' }}" class="form-control" placeholder="{{ __('lang.min') }}">
                                <span class="px-2 d-flex align-items-center">-</span>
                                <input type="number" step="0.01" min="0" name="check_amount_max"
                                       value="{{ $filters['check_amount_max'] ?? '' }}" class="form-control" placeholder="{{ __('lang.max') }}">
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-3 ml-auto d-flex align-items-end">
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
                            <th>{{ __('lang.mobile') }}</th>
                            <th>{{ __('lang.ref_id') }}</th>
                            <th class="text-right">{{ __('lang.binary_check_amount') }}</th>
                            <th>{{ __('lang.actions') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($users as $index => $user)
                            @php($amount = get_user_binary_check_amount($user))
                            <tr>
                                <td>{{ ($users->currentPage() - 1) * $users->perPage() + $index + 1 }}</td>
                                <td>{{ $user->fullname }}</td>
                                <td>{{ $user->mobile }}</td>
                                <td>{{ $user->ref_id }}</td>
                                <td class="text-right">
                                    <span class="badge badge-pill badge-info px-3 py-2" style="font-size:0.9rem;font-weight:600;">
                                        {{ format_binary_check_amount($amount) }}
                                    </span>
                                    <div class="text-muted small mt-1">@lang('lang.egp')</div>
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
                                <td colspan="6" class="text-center text-muted">{{ __('lang.no_data') }}</td>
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

