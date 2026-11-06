@extends('layouts.system.master')
@section('title', __('lang.support_tickets'))

@section('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
@endsection

@section('content')
    <div class="row page-titles">
        <div class="col-md-8">
            <h4 class="text-themecolor">{{ __('lang.support_tickets') }}</h4>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('admin.support.dashboard') }}" class="btn btn-info">{{ __('lang.dashboard') }}</a>
            <a href="{{ route('admin.support.legacy') }}" class="btn btn-default">{{ __('lang.support_legacy_archive') }}</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="get" class="row">
                <div class="col-md-2">
                    <select name="status" class="form-control">
                        <option value="">{{ __('lang.support_status') }}</option>
                        @foreach(['new','open','waiting_for_support','waiting_for_customer','in_progress','escalated','resolved','closed'] as $status)
                            <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ __('lang.support_status_' . $status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="department_id" class="form-control">
                        <option value="">{{ __('lang.support_department') }}</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>{{ $department->displayName() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="week_id" class="form-control">
                        <option value="">{{ __('lang.support_week') }}</option>
                        @foreach($weeks as $week)
                            <option value="{{ $week->id }}" {{ request('week_id') == $week->id ? 'selected' : '' }}>{{ __('lang.support_week') }} {{ $week->id }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="priority" class="form-control">
                        <option value="">{{ __('lang.support_priority') }}</option>
                        @foreach(['low','normal','high','urgent'] as $priority)
                            <option value="{{ $priority }}" {{ request('priority') === $priority ? 'selected' : '' }}>{{ __('lang.support_priority_' . $priority) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="assigned_admin_id" class="form-control">
                        <option value="">{{ __('lang.support_assigned') }}</option>
                        @foreach($admins as $admin)
                            <option value="{{ $admin->id }}" {{ request('assigned_admin_id') == $admin->id ? 'selected' : '' }}>{{ $admin->fullname }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="{{ __('lang.support_search_placeholder') }}">
                </div>
                <div class="col-md-12 m-t-10">
                    <button class="btn btn-dark">{{ __('lang.filter') }}</button>
                    <a href="{{ route('admin.support.index') }}" class="btn btn-warning">{{ __('lang.support_reset') }}</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('lang.support_ticket') }}</th>
                    <th>{{ __('lang.support_customer') }}</th>
                    <th>{{ __('lang.support_department') }}</th>
                    <th>{{ __('lang.support_week') }}</th>
                    <th>{{ __('lang.support_status') }}</th>
                    <th>{{ __('lang.support_priority') }}</th>
                    <th>{{ __('lang.support_assigned') }}</th>
                    <th>{{ __('lang.support_last_message') }}</th>
                    <th>{{ __('lang.support_updated') }}</th>
                    <th>{{ __('lang.support_actions') }}</th>
                </tr>
                </thead>
                <tbody>
                @foreach($tickets as $ticket)
                    <tr>
                        <td>{{ $ticket->id }}</td>
                        <td>{{ $ticket->ticket_no }}</td>
                        <td>
                            {{ optional($ticket->customer)->fullname }}<br>
                            <small class="text-muted">{{ optional($ticket->customer)->ref_id }} | {{ optional($ticket->customer)->mobile }}</small>
                        </td>
                        <td>
                            {{ optional($ticket->department)->displayName() }}
                            @if($ticket->subdepartment) <br><small>{{ $ticket->subdepartment->displayName() }}</small> @endif
                        </td>
                        <td>{{ $ticket->week ? __('lang.support_week') . ' ' . $ticket->week->id : '-' }}</td>
                        <td>{{ __('lang.support_status_' . $ticket->status) }}</td>
                        <td>{{ __('lang.support_priority_' . $ticket->priority) }}</td>
                        <td>{{ optional($ticket->assignedAdmin)->fullname ?: '-' }}</td>
                        <td>{{ optional($ticket->messages->first())->message ? \Illuminate\Support\Str::limit(optional($ticket->messages->first())->message, 60) : '-' }}</td>
                        <td>{{ $ticket->updated_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.support.show', $ticket->id) }}" class="btn btn-info btn-sm">{{ __('lang.support_open') }}</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body text-center">
            {{ $tickets->links() }}
        </div>
    </div>
@endsection
