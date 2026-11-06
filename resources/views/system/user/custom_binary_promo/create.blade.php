@extends('layouts.system.master')
@section('title', $title)

@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">{{ $title }}</h4>
        </div>
    </div>
    <div class="card">
        @include('layouts.system.alert')
        <div class="card-body">
            <p>
                <strong>User:</strong> {{ $targetUser->fullname }}
                (ref {{ $targetUser->ref_id }}, id {{ $targetUser->id }})
            </p>
            <form method="post" action="{{ route('users_admin.custom_binary_promo.store') }}">
                @csrf
                <input type="hidden" name="user_id" value="{{ $targetUser->id }}">

                <div class="form-group">
                    <label for="expiry_date"><strong>Expiry date</strong></label>
                    <input type="date" name="expiry_date" id="expiry_date" class="form-control @error('expiry_date') is-invalid @enderror"
                           value="{{ old('expiry_date') }}" required>
                    @error('expiry_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="check_amount"><strong>Check amount</strong></label>
                    <input type="number" step="0.01" min="0" name="check_amount" id="check_amount"
                           class="form-control @error('check_amount') is-invalid @enderror"
                           value="{{ old('check_amount') }}" required>
                    @error('check_amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">@lang('lang.save')</button>
                <a href="{{ route('users_admin.index') }}" class="btn btn-secondary">@lang('lang.cancel')</a>
            </form>

            <hr>

            <h5 class="mt-3">Recent custom binary promos</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Expiry date</th>
                        <th>Check amount</th>
                        <th>Created</th>
                        <th style="width: 1%">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse(($recentPromos ?? []) as $index => $promo)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $promo->expiry_date }}</td>
                            <td>{{ format_binary_check_amount($promo->check_amount) }} EGP</td>
                            <td>{{ $promo->created_at }}</td>
                            <td class="text-nowrap">
                                <form method="post"
                                      action="{{ route('users_admin.custom_binary_promo.destroy', ['id' => $promo->id]) }}"
                                      class="confirm"
                                      style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">No records.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
