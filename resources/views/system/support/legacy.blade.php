@extends('layouts.system.master')
@section('title', __('lang.support_legacy_archive'))

@section('content')
    <div class="row page-titles">
        <div class="col-md-8">
            <h4 class="text-themecolor">{{ __('lang.support_legacy_archive') }}</h4>
            <p class="text-muted">{{ __('lang.support_legacy_hint') }}</p>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('admin.support.dashboard') }}" class="btn btn-primary">{{ __('lang.support_center') }}</a>
            <a href="{{ route('admin.support.index') }}" class="btn btn-default">{{ __('lang.support_tickets') }}</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('lang.support_customer') }}</th>
                    <th>{{ __('lang.message') }}</th>
                    <th>{{ __('lang.answer') }}</th>
                    <th>{{ __('lang.support_date') }}</th>
                </tr>
                </thead>
                <tbody>
                @foreach($messages as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>
                            {{ optional($item->User)->fullname ?: __('lang.guest') }}<br>
                            <small>{{ optional($item->User)->ref_id }}</small>
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($item->message, 100) }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($item->answer ?: __('lang.support_pending'), 100) }}</td>
                        <td>{{ $item->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body text-center">
            {{ $messages->links() }}
        </div>
    </div>
@endsection
