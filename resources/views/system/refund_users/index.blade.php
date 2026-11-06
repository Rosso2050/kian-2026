@extends('layouts.system.master')
@section('title', __('lang.refund_users'))

@section('content')
    <section class="content">
        @include('layouts.system.alert')

        <div class="card mb-4">
            <div class="card-header">
                <h3 class="mb-0">{{ __('lang.refund_users') }}</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.refund_users.index') }}" class="form-inline flex-wrap">
                    <div class="form-group mr-2 mb-2">
                        <input type="text" name="q" class="form-control" value="{{ $search }}"
                               placeholder="{{ __('lang.refund_users_search_placeholder') }}">
                    </div>
                    <div class="form-group mr-2 mb-2">
                        <select name="has_voice" class="form-control">
                            <option value="">{{ __('lang.refund_users_voice_filter') }}</option>
                            <option value="1" {{ request('has_voice') === '1' ? 'selected' : '' }}>{{ __('lang.yes') }}</option>
                            <option value="0" {{ request('has_voice') === '0' ? 'selected' : '' }}>{{ __('lang.no') }}</option>
                        </select>
                    </div>
                    <div class="form-group mr-2 mb-2">
                        <select name="has_image" class="form-control">
                            <option value="">{{ __('lang.refund_users_image_filter') }}</option>
                            <option value="1" {{ request('has_image') === '1' ? 'selected' : '' }}>{{ __('lang.yes') }}</option>
                            <option value="0" {{ request('has_image') === '0' ? 'selected' : '' }}>{{ __('lang.no') }}</option>
                        </select>
                    </div>
                    <div class="form-group mr-2 mb-2">
                        <select name="has_signed" class="form-control">
                            <option value="">{{ __('lang.refund_users_signed_filter') }}</option>
                            <option value="1" {{ request('has_signed') === '1' ? 'selected' : '' }}>{{ __('lang.yes') }}</option>
                            <option value="0" {{ request('has_signed') === '0' ? 'selected' : '' }}>{{ __('lang.no') }}</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary mb-2">{{ __('lang.search') }}</button>
                    <a href="{{ route('admin.refund_users.index') }}" class="btn btn-secondary mb-2 ml-2">{{ __('lang.reset') }}</a>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    {{ __('lang.refund_users_list') }}
                    <span class="text-muted">({{ $users->total() }})</span>
                </h4>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>{{ __('lang.name') }}</th>
                        <th>{{ __('lang.ref_id') }}</th>
                        <th>{{ __('lang.national_id') }}</th>
                        <th>{{ __('lang.mobile') }}</th>
                        <th>{{ __('lang.refund_users_orders_count') }}</th>
                        <th>{{ __('lang.refund_users_last_refund') }}</th>
                        <th>{{ __('lang.refund_users_voice') }}</th>
                        <th>{{ __('lang.refund_users_transfer_image') }}</th>
                        <th>{{ __('lang.refund_users_signed') }}</th>
                        <th>{{ __('lang.actions') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->fullname }}</td>
                            <td>{{ $user->ref_id }}</td>
                            <td>{{ $user->national_id }}</td>
                            <td>{{ $user->mobile }}</td>
                            <td>{{ $user->refund_orders_count }}</td>
                            <td>
                                {{ $user->last_refund_date ? \Carbon\Carbon::parse($user->last_refund_date)->format('Y-m-d H:i') : '-' }}
                            </td>
                            <td>
                                @if($user->voice_recording)
                                    <span class="badge badge-success">{{ __('lang.yes') }}</span>
                                @else
                                    <span class="badge badge-secondary">{{ __('lang.no') }}</span>
                                @endif
                            </td>
                            <td>
                                @if($user->transfer_image)
                                    <span class="badge badge-success">{{ __('lang.yes') }}</span>
                                @else
                                    <span class="badge badge-secondary">{{ __('lang.no') }}</span>
                                @endif
                            </td>
                            <td>
                                @if($user->signed_acknowledgment)
                                    <span class="badge badge-success">{{ __('lang.yes') }}</span>
                                @else
                                    <span class="badge badge-secondary">{{ __('lang.no') }}</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.refund_users.show', $user->id) }}" class="btn btn-sm btn-info">
                                    {{ __('lang.manage') }}
                                </a>
                                <a href="{{ route('admin.refund_users.print', $user->id) }}"
                                   class="btn btn-sm btn-primary" target="_blank">
                                    {{ __('lang.refund_users_print') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">{{ __('lang.no_data') }}</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>

                {{ $users->links() }}
            </div>
        </div>
    </section>
@endsection
